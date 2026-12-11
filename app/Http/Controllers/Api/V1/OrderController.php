<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function store(StoreOrderRequest $request)
    {
        $cartItems = [];
        $subtotal = 0;

        foreach ($request->validated('items') as $item) {
            $product = Product::active()->findOrFail($item['product_id']);
            $qty = max(1, min(99, (int) ($item['quantity'] ?? 1)));
            $cartItems[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'quantity' => $qty,
                'image' => $product->primary_image_url,
            ];
            $subtotal += (float) $product->price * $qty;
        }

        $freeAbove = (float) SiteSetting::get('free_shipping_threshold', 15000);
        $shipping = ($freeAbove > 0 && $subtotal >= $freeAbove) ? 0.0 : (float) SiteSetting::get('flat_shipping_rate', 500);

        $order = $this->orders->placeOrder($request->safe()->except('items'), $cartItems, $subtotal, $shipping);
        $order->load('items');

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $orderNumber)
    {
        $query = Order::where('order_number', $orderNumber);
        if ($request->filled('email')) {
            $query->where('email', $request->string('email'));
        }
        $order = $query->with('items')->firstOrFail();

        return new OrderResource($order);
    }
}
