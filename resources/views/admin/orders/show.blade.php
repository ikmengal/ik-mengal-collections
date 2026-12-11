@extends('admin.layouts.master')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div><h5 class="mb-0">Order {{ $order->order_number }}</h5><small class="text-muted">View order details and download invoice.</small></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-primary"><i class="ti ti-file-download me-1"></i>Download Invoice PDF</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Order {{ $order->order_number }}</h6>
                <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                <p class="mb-1"><strong>Phone:</strong> {{ $order->phone }}</p>
                <p class="mb-0"><strong>Address:</strong> {{ $order->address_line1 }}, {{ $order->city }}, {{ $order->country }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Items</h6>
                <table class="table table-sm">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>PKR {{ number_format($item->price) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>PKR {{ number_format($item->total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="text-end">
                    <div>Subtotal: PKR {{ number_format($order->subtotal) }}</div>
                    <div>Shipping: PKR {{ number_format($order->shipping_cost) }}</div>
                    <div class="fw-bold">Total: PKR {{ number_format($order->total) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Update Status</h6>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="js-ajax-form">
                    @csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select name="status" class="form-select rounded-0">
                            @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select rounded-0">
                            @foreach(['unpaid','paid','refunded'] as $ps)
                                <option value="{{ $ps }}" @selected($order->payment_status === $ps)>{{ ucfirst($ps) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-brand w-100">Update Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
