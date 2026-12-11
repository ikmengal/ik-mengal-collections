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
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                    'product_image' => $item['image'] ?? null,
                ]);
            }

            activity()
                ->performedOn($order)
                ->causedBy(auth()->user())
                ->withProperties(['order_number' => $order->order_number, 'total' => $order->total])
                ->log('Order placed');

            return $order;
        });
    }
}
