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



    public function count(): int
    {
        return collect($this->items())->sum('quantity');
    }

    public function subtotal(): float
    {
        return collect($this->items())->sum(fn ($item) => $item['price'] * $item['quantity']);
    }

    public function availableShippingMethods()
    {
        return \App\Models\ShippingMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getShippingMethod(): ?\App\Models\ShippingMethod
    {
        $methods = $this->availableShippingMethods();
        if ($methods->isEmpty()) return null;

        $selectedId = (int) session('ikm_shipping_method_id', 0);
        if ($selectedId > 0) {
            $match = $methods->firstWhere('id', $selectedId);
            if ($match) return $match;
        }

        $default = $methods->first();
        session(['ikm_shipping_method_id' => $default->id]);
        return $default;
    }

    public function setShippingMethod(int $id): bool
    {
        $method = \App\Models\ShippingMethod::query()->where('id', $id)->where('is_active', true)->first();
        if (! $method) return false;
        session(['ikm_shipping_method_id' => $method->id]);
        return true;
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();
        if ($subtotal <= 0) {
            return 0.0;
        }

        $method = $this->getShippingMethod();
        if ($method) {
            $min = $method->free_shipping_min;
            if ($min !== null && $subtotal >= (float) $min) {
                return 0.0;
            }
            return round(max(0, (float) $method->cost), 2);
        }

        $freeAbove = (float) (\App\Models\SiteSetting::get('free_shipping_threshold', 15000));
        if ($freeAbove > 0 && $subtotal >= $freeAbove) {
            return 0.0;
        }
        return (float) (\App\Models\SiteSetting::get('flat_shipping_rate', 500));
    }

    public function total(): float
    {
        return max(0, $this->subtotal() - $this->discount()) + $this->shipping();
    }

    public function getCoupon(): ?array
    {
        $coupon = session()->get('ikm_coupon');
        return is_array($coupon) ? $coupon : null;
    }

    public function discount(): float
    {
        $coupon = $this->getCoupon();
        if (! $coupon) return 0.0;

        $code = (string) ($coupon['code'] ?? '');
        if ($code === '') return 0.0;

        $model = \App\Models\Coupon::where('code', $code)->where('is_active', true)->first();
        if (! $model) return 0.0;

        $now = now();
        if ($model->starts_at && $model->starts_at->isFuture()) return 0.0;
        if ($model->expires_at && $model->expires_at->isPast()) return 0.0;
        if ($model->usage_limit && $model->used_count >= $model->usage_limit) return 0.0;

        $subtotal = $this->subtotal();
        $min = (float) ($model->min_order_amount ?? 0);
        if ($min > 0 && $subtotal < $min) return 0.0;

        $discount = 0.0;
        if ($model->type === 'percent') {
            $discount = ($subtotal * ((float) $model->value)) / 100;
            $maxDiscount = (float) ($model->max_discount_amount ?? 0);
            if ($maxDiscount > 0) $discount = min($discount, $maxDiscount);
        } else {
            $discount = (float) $model->value;
        }

        return round(max(0, min($discount, $subtotal)), 2);
    }

    public function applyCoupon(string $code): array
    {
        $code = strtoupper(trim($code));
        $coupon = \App\Models\Coupon::where('code', $code)->where('is_active', true)->first();
        if (! $coupon) {
            return ['ok' => false, 'message' => 'Invalid coupon code.'];
        }

        $now = now();
        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return ['ok' => false, 'message' => 'This coupon is not active yet.'];
        }
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return ['ok' => false, 'message' => 'This coupon has expired.'];
        }
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return ['ok' => false, 'message' => 'This coupon usage limit has been reached.'];
        }

        $subtotal = $this->subtotal();
        $min = (float) ($coupon->min_order_amount ?? 0);
        if ($min > 0 && $subtotal < $min) {
            return ['ok' => false, 'message' => 'Minimum order amount for this coupon is PKR ' . number_format($min) . '.'];
        }

        session()->put('ikm_coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => (float) $coupon->value,
        ]);

        return ['ok' => true, 'message' => 'Coupon applied successfully.', 'discount' => $this->discount(), 'total' => $this->total()];
    }

    public function removeCoupon(): void
    {
        session()->forget('ikm_coupon');
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
        session()->forget('ikm_coupon');
        session()->forget('ikm_shipping_method_id');
    }
}
