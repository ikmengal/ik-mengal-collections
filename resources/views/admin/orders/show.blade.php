@extends('admin.layouts.master')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('content')
@php
    $s = $order->status ?? 'pending';
    $statusClass = match($s){
        'delivered','completed' => 'bg-label-success',
        'pending' => 'bg-label-warning',
        'cancelled','failed' => 'bg-label-danger',
        'shipped','processing','confirmed' => 'bg-label-info',
        default => 'bg-label-secondary'
    };
    $p = strtolower($order->payment_status ?? 'unpaid');
    $paymentClass = match($p){
        'paid' => 'bg-label-success',
        'pending','unpaid' => 'bg-label-warning',
        'failed','refunded' => 'bg-label-danger',
        default => 'bg-label-secondary'
    };
    $addr = $order->address ?? $order->address_line1 ?? '';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
  <div>
    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
      <h4 class="mb-0">Order {{ $order->order_number }}</h4>
      <span class="badge {{ $statusClass }}">{{ $order->status_label ?? ucfirst($s) }}</span>
      <span class="badge {{ $paymentClass }}">{{ ucfirst($p) }}</span>
    </div>
    <div class="text-muted small">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-primary"><i class="ti ti-file-download me-1"></i>Download Invoice PDF</a>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-label-secondary">Back to Orders</a>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="row g-4">
  <div class="col-xl-8">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div><h5 class="mb-1">Order Items</h5><small class="text-muted">Products in this order.</small></div>
        <span class="badge bg-label-primary">{{ $order->items->count() }} item(s)</span>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>SKU</th>
              <th class="text-end">Price</th>
              <th class="text-end">Qty</th>
              <th class="text-end">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
              <tr>
                <td>
                  <div class="fw-medium">{{ $item->product_name }}</div>
                </td>
                <td class="text-muted">{{ $item->product_sku ?: '—' }}</td>
                <td class="text-end">PKR {{ number_format((float)$item->price, 2) }}</td>
                <td class="text-end">{{ $item->quantity }}</td>
                <td class="text-end fw-semibold">PKR {{ number_format((float)$item->total, 2) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="card-body border-top">
        <div class="row justify-content-end">
          <div class="col-md-5">
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span>PKR {{ number_format((float)$order->subtotal, 2) }}</span></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Shipping{{ $order->shipping_method_name ? ' ('.e($order->shipping_method_name).')' : '' }}</span><span>PKR {{ number_format((float)$order->shipping_cost, 2) }}</span></div>
                        @if((float)($order->discount_amount ?? 0) > 0)
                        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Discount{{ $order->coupon_code ? ' ('.e($order->coupon_code).')' : '' }}</span><span class="text-success">- PKR {{ number_format((float)$order->discount_amount, 2) }}</span></div>
                        @endif
            <hr class="my-2">
            <div class="d-flex justify-content-between"><span class="fw-semibold">Grand Total</span><span class="fw-bold text-primary fs-5">PKR {{ number_format((float)$order->total, 2) }}</span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h5 class="mb-1">Customer Details</h5><small class="text-muted">Billing and contact information.</small></div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 mb-3">
              <span class="avatar-initial rounded bg-label-primary p-2"><i class="ti ti-user"></i></span>
              <div>
                <div class="text-muted small">Customer Name</div>
                <div class="fw-semibold">{{ $order->customer_name }}</div>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 mb-3">
              <span class="avatar-initial rounded bg-label-info p-2"><i class="ti ti-mail"></i></span>
              <div>
                <div class="text-muted small">Email</div>
                <div>{{ $order->email ?: '—' }}</div>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3">
              <span class="avatar-initial rounded bg-label-success p-2"><i class="ti ti-phone"></i></span>
              <div>
                <div class="text-muted small">Phone</div>
                <div>{{ $order->phone ?: '—' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start gap-3 mb-3">
              <span class="avatar-initial rounded bg-label-warning p-2"><i class="ti ti-map-pin"></i></span>
              <div>
                <div class="text-muted small">Address</div>
                <div>{{ $addr ?: '—' }}</div>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 mb-3">
              <span class="avatar-initial rounded bg-label-secondary p-2"><i class="ti ti-building"></i></span>
              <div>
                <div class="text-muted small">City / Postal Code</div>
                <div>{{ $order->city ?: '—' }} {{ $order->postal_code ? ' - ' . $order->postal_code : '' }}</div>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3">
              <span class="avatar-initial rounded bg-label-danger p-2"><i class="ti ti-world"></i></span>
              <div>
                <div class="text-muted small">Country</div>
                <div>{{ $order->country ?: '—' }}</div>
              </div>
            </div>
          </div>
          @if($order->notes)
          <div class="col-12">
            <div class="alert alert-warning mb-0"><strong>Order Notes:</strong> {{ $order->notes }}</div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-1">Order Summary</h5><small class="text-muted">Quick order status overview.</small></div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted">Order Status</span>
          <span class="badge {{ $statusClass }}">{{ $order->status_label ?? ucfirst($s) }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted">Payment Status</span>
          <span class="badge {{ $paymentClass }}">{{ ucfirst($p) }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted">Payment Method</span>
          <span class="fw-medium">{{ $order->payment_method ? strtoupper(str_replace('_',' ',$order->payment_method)) : '—' }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <span class="text-muted">Order Date</span>
          <span class="fw-medium">{{ $order->created_at?->format('d M Y') }}</span>
        </div>

        @php
          $waPhone = preg_replace('/[^0-9]/', '', (string)($order->phone ?? ''));
          if (str_starts_with($waPhone, '0')) $waPhone = '92' . substr($waPhone, 1);
          $waMsg = rawurlencode("Hello {$order->customer_name}, your IK MENGAL order {$order->order_number} status is: " . ($order->status_label ?? ucfirst($order->status)) . ". Thank you for shopping with us.");
          $waLink = $waPhone ? "https://wa.me/{$waPhone}?text={$waMsg}" : null;
        @endphp
        @if($waLink)
          <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-success w-100 mt-4">
            <i class="ti ti-brand-whatsapp me-1"></i>Send WhatsApp Update
          </a>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h5 class="mb-1">Update Order</h5><small class="text-muted">Change order and payment status.</small></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="js-ajax-form">
          @csrf
          <div class="alert alert-danger js-form-errors d-none"></div>
          @method('PATCH')
          <div class="mb-3">
            <label class="form-label">Order Status</label>
            <select name="status" class="form-select">
              @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $status)
                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Payment Status</label>
            <select name="payment_status" class="form-select">
              @foreach(['unpaid','paid','refunded'] as $ps)
                <option value="{{ $ps }}" @selected($order->payment_status === $ps)>{{ ucfirst($ps) }}</option>
              @endforeach
            </select>
          </div>
          <button class="btn btn-primary w-100" type="submit"><i class="ti ti-check me-1"></i>Update Order</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
