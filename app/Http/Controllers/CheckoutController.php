<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders) {}

    public function index()
    {
        $items = $this->cart->items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('pages.checkout', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(StoreCheckoutRequest $request)
    {
        $items = $this->cart->items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = $this->orders->placeOrder(
            $request->validated(),
            $items,
            $this->cart->subtotal(),
            $this->cart->shipping()
        );

        $this->cart->clear();

        return redirect()->route('order.confirmation', $order->order_number)
            ->with('success', 'Your order has been placed successfully.');
    }
}
