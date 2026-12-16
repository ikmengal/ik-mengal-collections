<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders) {}

    public function index()
    {
        $items = $this->cart->items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $coupon = $this->cart->getCoupon();
        return view('pages.checkout', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'discount' => $this->cart->discount(),
            'coupon' => $coupon,
            'shippingMethods' => $this->cart->availableShippingMethods(),
            'selectedShippingMethod' => $this->cart->getShippingMethod(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(StoreCheckoutRequest $request)
    {
        $items = $this->cart->items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $shippingMethod = $this->cart->getShippingMethod();
        $order = $this->orders->placeOrder(
            $request->validated(),
            $items,
            $this->cart->subtotal(),
            $this->cart->shipping(),
            $this->cart->discount(),
            $this->cart->getCoupon()['code'] ?? null,
            $shippingMethod?->id,
            $shippingMethod?->name
        );

        $this->cart->clear();

        return redirect()->route('order.confirmation', $order->order_number)
            ->with('success', 'Your order has been placed successfully.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:50']]);
        $result = $this->cart->applyCoupon($request->string('code')->toString());

        return response()->json([
            'ok' => $result['ok'],
            'message' => $result['message'],
            'discount' => $this->cart->discount(),
            'shipping' => $this->cart->shipping(),
            'subtotal' => $this->cart->subtotal(),
            'total' => $this->cart->total(),
            'coupon' => $this->cart->getCoupon(),
        ], $result['ok'] ? 200 : 422);
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();

        return response()->json([
            'ok' => true,
            'message' => 'Coupon removed.',
            'discount' => $this->cart->discount(),
            'shipping' => $this->cart->shipping(),
            'subtotal' => $this->cart->subtotal(),
            'total' => $this->cart->total(),
            'coupon' => null,
        ]);
    }

    public function setShippingMethod(Request $request)
    {
        $request->validate(['shipping_method_id' => ['required', 'integer']]);
        $ok = $this->cart->setShippingMethod((int) $request->input('shipping_method_id'));
        if (! $ok) {
            return response()->json(['ok' => false, 'message' => 'Invalid shipping method.'], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Shipping method updated.',
            'discount' => $this->cart->discount(),
            'shipping' => $this->cart->shipping(),
            'subtotal' => $this->cart->subtotal(),
            'total' => $this->cart->total(),
            'coupon' => $this->cart->getCoupon(),
            'shipping_method_id' => $this->cart->getShippingMethod()?->id,
        ]);
    }
}
