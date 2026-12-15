<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    private const KEY = 'ikm_cart';

    public function items(): array
    {
        return session()->get(self::KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->items();
        $id = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'quantity' => $quantity,
                'image' => $product->primary_image_url,
            ];
        }

        $max = max(0, (int) ($product->stock ?? 99));
        if ($max <= 0) {
            unset($cart[$id]);
            session()->put(self::KEY, $cart);
            return;
        }
        $cart[$id]['quantity'] = max(1, min($max, $cart[$id]['quantity']));
        session()->put(self::KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->items();
        if (! isset($cart[$productId])) {
            return;
        }
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $product = \App\Models\Product::find($productId);
            $max = $product ? max(0, (int) ($product->stock ?? 99)) : 99;
            if ($max <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = max(1, min($max, $quantity));
            }
        }
        session()->put(self::KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->items();
        unset($cart[$productId]);
        session()->put(self::KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return collect($this->items())->sum('quantity');
    }

    public function subtotal(): float
    {
        return collect($this->items())->sum(fn ($item) => $item['price'] * $item['quantity']);
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();
        if ($subtotal <= 0) {
            return 0.0;
        }
        $freeAbove = (float) (\App\Models\SiteSetting::get('free_shipping_threshold', 15000));
        if ($freeAbove > 0 && $subtotal >= $freeAbove) {
            return 0.0;
        }
        return (float) (\App\Models\SiteSetting::get('flat_shipping_rate', 500));
    }

    public function total(): float
    {
        return $this->subtotal() + $this->shipping();
    }
}
