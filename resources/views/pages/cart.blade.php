@extends('layouts.app')
@section('title', 'Shopping Cart — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero" style="padding:4rem 0 3rem;">
        <img src="https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop" alt="Cart" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>Shopping Cart</span></div>
            <h1>Shopping Cart</h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            @if(count($items) > 0)
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-8">
                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex gap-3 align-items-center">
                                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="cart-item-img">
                                                    <div>
                                                        <div class="cart-item-name"><a href="{{ route('shop.product', $item['slug']) }}">{{ $item['name'] }}</a></div>
                                                        <div class="small text-muted">Handmade craft</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>PKR {{ number_format($item['price']) }}</td>
                                            <td>
                                                <input type="number" name="quantities[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}" min="0" max="99" class="form-control qty-input">
                                            </td>
                                            <td class="fw-semibold">PKR {{ number_format($item['price'] * $item['quantity']) }}</td>
                                            <td class="text-end">
                                                <button type="submit" form="remove-{{ $item['product_id'] }}" class="btn btn-link text-muted p-0" aria-label="Remove"><i class="bi bi-x-lg"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex flex-wrap justify-content-between gap-3 mt-4">
                                <a href="{{ route('shop.index') }}" class="btn btn-outline-brand">Continue Shopping</a>
                                <button type="submit" class="btn btn-brand">Update Cart</button>
                            </div>
                        </form>
                        @foreach($items as $item)
                            <form id="remove-{{ $item['product_id'] }}" action="{{ route('cart.remove') }}" method="POST" class="d-none">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                            </form>
                        @endforeach
                    </div>
                    <div class="col-lg-4">
                        <div class="cart-summary">
                            <h4>Order Summary</h4>
                            <div class="summary-row"><span>Subtotal</span><span>PKR {{ number_format($subtotal) }}</span></div>
                            <div class="summary-row"><span>{{ $siteSettings['shipping_label'] ?? 'Shipping' }}</span><span>{{ $shipping > 0 ? 'PKR ' . number_format($shipping) : 'Free' }}</span></div>
                            <div class="summary-row total"><span>Total</span><span>PKR {{ number_format($total) }}</span></div>
                            <p class="small text-muted mt-3 mb-4">Shipping and taxes calculated at checkout. Free shipping on orders over PKR {{ number_format((float)($siteSettings['free_shipping_threshold'] ?? 15000)) }}.</p>
                            <a href="{{ route('checkout.index') }}" class="btn btn-brand w-100">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-bag"></i>
                    <h3 class="serif" style="font-size:2rem;">Your cart is empty</h3>
                    <p class="mb-4">Discover something handmade and meaningful for your home.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand">Start Shopping</a>
                </div>
            @endif
        </div>
    </section>
@endsection
