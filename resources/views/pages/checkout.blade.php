@extends('layouts.app')
@section('title', 'Checkout — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero" style="padding:4rem 0 3rem;">
        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1800&auto=format&fit=crop" alt="Checkout" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('cart.index') }}">Cart</a> / <span>Checkout</span></div>
            <h1>Checkout</h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            @if($errors->any())
                <div class="alert alert-danger mb-4" style="border-radius:0;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-7">
                        <div class="checkout-card">
                            <h3 class="mb-4" style="font-size:2rem;">Delivery Details</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>
                                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Country *</label>
                                    <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', 'Pakistan') }}" required>
                                    @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 1 *</label>
                                    <input type="text" name="address_line1" class="form-control @error('address_line1') is-invalid @enderror" value="{{ old('address_line1') }}" placeholder="House, street, area" required>
                                    @error('address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" name="address_line2" class="form-control @error('address_line2') is-invalid @enderror" value="{{ old('address_line2') }}" placeholder="Apartment, landmark (optional)">
                                    @error('address_line2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" required>
                                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State / Province</label>
                                    <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}">
                                    @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code') }}">
                                    @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Order Notes</label>
                                    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Notes about your order, delivery instructions, etc.">{{ old('notes') }}</textarea>
                                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <hr class="my-4" style="border-color:var(--line);">
                            <h4 class="mb-3" style="font-size:1.6rem;">Payment Method</h4>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cash_on_delivery" checked>
                                <label class="form-check-label" for="cod">
                                    <strong>Cash on Delivery</strong>
                                    <span class="d-block small text-muted">Pay when your order arrives.</span>
                                </label>
                            </div>
                            @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cart-summary">
                            <h4>Your Order</h4>
                            @foreach($items as $item)
                                <div class="d-flex justify-content-between gap-3 py-2" style="border-bottom:1px solid var(--line);">
                                    <div>
                                        <div class="fw-semibold" style="font-size:.92rem;">{{ $item['name'] }}</div>
                                        <div class="small text-muted">Qty: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="text-nowrap">PKR {{ number_format($item['price'] * $item['quantity']) }}</div>
                                </div>
                            @endforeach
                            <div class="summary-row mt-2"><span>Subtotal</span><span>PKR {{ number_format($subtotal) }}</span></div>
                            <div class="summary-row"><span>{{ $siteSettings['shipping_label'] ?? 'Shipping' }}</span><span>{{ $shipping > 0 ? 'PKR ' . number_format($shipping) : 'Free' }}</span></div>
                            <div class="summary-row total"><span>Total</span><span>PKR {{ number_format($total) }}</span></div>
                            <button type="submit" class="btn btn-brand w-100 mt-4">Place Order</button>
                            <p class="small text-muted mt-3 mb-0 text-center">By placing your order, you agree to our <a href="{{ route('policy.shipping') }}" class="text-decoration-underline">shipping</a> and <a href="{{ route('policy.return') }}" class="text-decoration-underline">return</a> policies.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
