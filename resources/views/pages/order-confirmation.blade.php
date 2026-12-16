@extends('layouts.app')
@section('title', 'Order Confirmed — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="section-pad">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="confirmation-card text-center mb-4">
                        <div style="font-size:2.5rem; color:var(--terracotta); margin-bottom:.5rem;"><i class="bi bi-check2-circle"></i></div>
                        <span class="section-eyebrow">Thank You</span>
                        <h1 class="section-title mb-3">Your Order Has Been Placed</h1>
                        <p class="section-lead mx-auto mb-4">We have received your order and will begin preparing it with care. A confirmation summary is shown below.</p>
                        <div class="d-inline-block px-4 py-3" style="background:var(--ivory); border:1px solid var(--line);">
                            <div class="small text-muted text-uppercase" style="letter-spacing:.1em;">Order Number</div>
                            <div class="serif" style="font-size:1.8rem; color:var(--brown);">{{ $order->order_number }}</div>
                        </div>
                    </div>

                    <div class="confirmation-card">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="mb-3" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Customer Details</h5>
                                <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                                <p class="mb-1">{{ $order->email }}</p>
                                <p class="mb-1">{{ $order->phone }}</p>
                                <p class="mb-0">{{ $order->address_line1 }}@if($order->address_line2), {{ $order->address_line2 }}@endif<br>{{ $order->city }}@if($order->state), {{ $order->state }}@endif @if($order->postal_code) {{ $order->postal_code }}@endif<br>{{ $order->country }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Order Info</h5>
                                <p class="mb-1"><span class="text-muted">Status:</span> <span class="order-status-badge">{{ $order->status_label }}</span></p>
                                <p class="mb-1"><span class="text-muted">Payment:</span> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
                                <p class="mb-0"><span class="text-muted">Date:</span> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        <hr style="border-color:var(--line);" class="my-4">
                        <h5 class="mb-3" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Items Ordered</h5>
                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between gap-3 py-2" style="border-bottom:1px solid var(--line);">
                                <div>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    <div class="small text-muted">Qty: {{ $item->quantity }} × PKR {{ number_format($item->price) }}</div>
                                </div>
                                <div>PKR {{ number_format($item->total) }}</div>
                            </div>
                        @endforeach
                        <div class="summary-row mt-3"><span>Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></div>
                        <div class="summary-row"><span>{{ $order->shipping_method_name ?: ($siteSettings['shipping_label'] ?? 'Shipping') }}</span><span>{{ $order->shipping_cost > 0 ? 'PKR ' . number_format($order->shipping_cost) : 'Free' }}</span></div>
                    @if((float)($order->discount_amount ?? 0) > 0)
                    <div class="summary-row"><span>Discount{{ $order->coupon_code ? ' ('.e($order->coupon_code).')' : '' }}</span><span class="text-success">- PKR {{ number_format($order->discount_amount) }}</span></div>
                    @endif
                        <div class="summary-row total"><span>Total</span><span>PKR {{ number_format($order->total) }}</span></div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center">
                        <a href="{{ route('track-order.index', ['order_number' => $order->order_number, 'email' => $order->email]) }}" class="btn btn-brand">Track This Order</a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-brand">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
