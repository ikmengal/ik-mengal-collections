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
    public function placeOrder(array $customerData, array $items, float $subtotal, float $shipping): Order
    {
        return DB::transaction(function () use ($customerData, $items, $subtotal, $shipping) {
            $order = Order::create([
                ...$customerData,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $subtotal + $shipping,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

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
