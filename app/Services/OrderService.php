<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * @param  array<string, mixed>  $customerData
     * @param  array<int, array<string, mixed>>  $items
     */
    public function placeOrder(array $customerData, array $items, float $subtotal, float $shipping, float $discount = 0.0, ?string $couponCode = null, ?int $shippingMethodId = null, ?string $shippingMethodName = null): Order
    {
        return DB::transaction(function () use ($customerData, $items, $subtotal, $shipping, $discount, $couponCode, $shippingMethodId, $shippingMethodName) {
            $discount = 0.0;
            $appliedCouponCode = null;
            $coupon = null;
            if (!empty($couponCode)) {
                $coupon = \App\Models\Coupon::where('code', strtoupper(trim($couponCode)))->lockForUpdate()->first();
                if ($coupon && $coupon->is_active) {
                    $now = now();
                    $valid = true;
                    if ($coupon->starts_at && $coupon->starts_at->isFuture()) $valid = false;
                    if ($coupon->expires_at && $coupon->expires_at->isPast()) $valid = false;
                    if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) $valid = false;
                    $min = (float) ($coupon->min_order_amount ?? 0);
                    if ($min > 0 && $subtotal < $min) $valid = false;
                    if ($valid) {
                        if ($coupon->type === 'percent') {
                            $discount = ($subtotal * ((float) $coupon->value)) / 100;
                            $maxDiscount = (float) ($coupon->max_discount_amount ?? 0);
                            if ($maxDiscount > 0) $discount = min($discount, $maxDiscount);
                        } else {
                            $discount = (float) $coupon->value;
                        }
                        $discount = round(max(0, min($discount, $subtotal)), 2);
                        $appliedCouponCode = $coupon->code;
                    }
                }
            }
            $total = max(0, $subtotal - $discount) + $shipping;

            $order = Order::create([
                ...$customerData,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'shipping_method_id' => $shippingMethodId,
                'shipping_method_name' => $shippingMethodName,
                'coupon_code' => $appliedCouponCode,
                'discount_amount' => $discount,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            if ($coupon && $appliedCouponCode) {
                $coupon->increment('used_count');
            }

            foreach ($items as $item) {
                $product = \App\Models\Product::whereKey($item['product_id'])->lockForUpdate()->first();
                if (! $product) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cart' => 'One of the products in your cart is no longer available.',
                    ]);
                }

                $qty = (int) ($item['quantity'] ?? 1);
                $available = (int) ($product->stock ?? 0);
                if ($qty < 1 || $available < $qty) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cart' => $product->name . ' has only ' . max(0, $available) . ' item(s) left in stock.',
                    ]);
                }

                $product->decrement('stock', $qty);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $qty,
                    'total' => ((float) $item['price']) * $qty,
                    'product_image' => $item['image'] ?? null,
                ]);
            }

            activity()
                ->performedOn($order)
                ->causedBy(auth()->user())
                ->withProperties(['order_number' => $order->order_number, 'total' => $order->total])
                ->log('Order placed');

            // Notify admin users about new order
            try {
                $admins = \App\Models\User::where('is_admin', true)->get();
                foreach ($admins as $admin) {
                    $admin->notify(new \App\Notifications\NewOrderPlaced($order));
                }
            } catch (\Throwable $e) {
                // Do not break checkout if notification fails.
            }

            // Email customer (order placed)
            try {
                if (!empty($order->email)) {
                    \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderStatusMail($order, 'placed'));
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Order placed email failed: ' . $e->getMessage(), ['order_id' => $order->id]);
            }

            return $order;
        });
    }
}
