@extends('layouts.app')
@section('title', 'Track Order — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero" style="padding:4rem 0 3rem;">
        <img src="{{ $siteSettings['track_order_hero_image'] ?? 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $siteSettings['track_order_label'] ?? 'Track Order' }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">{{ $siteSettings['nav_home_label'] ?? 'Home' }}</a> / <span>{{ $siteSettings['track_order_label'] ?? 'Track Order' }}</span></div>
            <h1>Track Your Order</h1>
            <p>Enter your order number and email to check the status of your order.</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="checkout-card mb-4">
                        <form action="{{ route('track-order.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Order Number *</label>
                                <input type="text" name="order_number" class="form-control" value="{{ request('order_number') }}" placeholder="e.g. IKM-20261211-ABC123" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ request('email') }}" placeholder="Email used at checkout">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-brand w-100">Track</button>
                            </div>
                        </form>
                        @if($errors->any())
                            <div class="mt-3 text-danger small">{{ $errors->first() }}</div>
                        @endif
                    </div>

                    @if($order)
                        @php
                            $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                            $currentIndex = array_search($order->status, $steps);
                            $isCancelled = $order->status === 'cancelled';
                        @endphp
                        <div class="confirmation-card">
                            @if($order->status === 'delivered')
                                <div class="text-center mb-4 p-4 p-md-5" style="background:linear-gradient(180deg,#f7f3ee 0%,#fff 100%);border:1px solid #eadfd5;border-radius:10px;">
                                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width:68px;height:68px;border-radius:50%;background:#eaf6ef;color:#2f8f5b;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                        </svg>
                                    </div>
                                    <div class="small text-uppercase mb-2" style="letter-spacing:.14em;color:#8a6a55;font-weight:700;">Order Delivered</div>
                                    <h2 class="serif mb-2" style="font-size:2rem;color:#2f241d;">Thank You for Your Order!</h2>
                                    <p class="mb-0 mx-auto" style="max-width:560px;color:#5f564f;line-height:1.8;">
                                        Your order <strong>{{ $order->order_number }}</strong> has been delivered. We hope you love your handmade piece.
                                        Thank you for supporting {{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}.
                                    </p>
                                </div>
                            @endif
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <div class="small text-muted text-uppercase" style="letter-spacing:.1em;">Order Number</div>
                                    <div class="serif" style="font-size:1.8rem;">{{ $order->order_number }}</div>
                                </div>
                                <span class="order-status-badge">{{ $order->status_label }}</span>
                            </div>

                            @if($isCancelled)
                                <div class="alert alert-danger rounded-0">This order has been cancelled. Please contact us if you need assistance.</div>
                            @else
                                <div class="status-track">
                                    @foreach($steps as $i => $step)
                                        <div class="status-step {{ $currentIndex !== false && $i < $currentIndex ? 'done' : '' }} {{ $currentIndex !== false && $i === $currentIndex ? 'active' : '' }}">
                                            {{ ucfirst($step) }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="row g-4 mt-1">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                                    <p class="mb-1 text-muted">{{ $order->email }}</p>
                                    <p class="mb-0 text-muted">{{ $order->city }}, {{ $order->country }}</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <p class="mb-1 text-muted">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
                                    @if($order->shipping_method_name)
                                    <p class="mb-1 text-muted">Shipping: {{ $order->shipping_method_name }}</p>
                                    @endif
                                    @if((float)($order->discount_amount ?? 0) > 0)
                                    <p class="mb-1 text-success">Discount{{ $order->coupon_code ? ' ('.e($order->coupon_code).')' : '' }}: - PKR {{ number_format($order->discount_amount) }}</p>
                                    @endif
                                    <p class="mb-0"><strong>Total: PKR {{ number_format($order->total) }}</strong></p>
                                </div>
                            </div>

                            <hr style="border-color:var(--line);" class="my-4">
                            <h5 class="mb-3" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Items</h5>
                            @foreach($order->items as $item)
                                <div class="d-flex justify-content-between gap-3 py-2" style="border-bottom:1px solid var(--line);">
                                    <span>{{ $item->product_name }} <span class="text-muted">× {{ $item->quantity }}</span></span>
                                    <span>PKR {{ number_format($item->total) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
