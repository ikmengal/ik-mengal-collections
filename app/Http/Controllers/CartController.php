<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        return view('pages.cart', [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'discount' => $this->cart->discount(),
            'coupon' => $this->cart->getCoupon(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);
        $this->cart->add($product, (int) ($data['quantity'] ?? 1));

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'count' => $this->cart->count(), 'message' => 'Added to cart.']);
        }

        return back()->with('success', $product->name . ' was added to your cart.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        foreach ($data['quantities'] as $productId => $qty) {
            $this->cart->update((int) $productId, (int) $qty);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $this->cart->remove((int) $data['product_id']);

        return back()->with('success', 'Item removed from cart.');
    }
}
