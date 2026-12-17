@extends('admin.layouts.master')
@section('title','Customer Details')
@section('page-title','Customer Details')
@section('content')
    @php
        $initial = strtoupper(substr($summary['name'] ?: $summary['email'], 0, 1));
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar avatar-lg">
                <span class="avatar-initial rounded-circle bg-label-primary fs-4">{{ $initial }}</span>
            </div>
            <div>
                <h4 class="mb-1">{{ $summary['name'] ?: 'Customer' }}</h4>
                <div class="text-muted small">{{ $summary['email'] }}</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.customer-cards.index', ['prefill_name' => $summary['name'], 'prefill_email' => $summary['email'], 'prefill_phone' => $summary['phone']]) }}" class="btn btn-primary"><i class="ti ti-id-badge-2 me-1"></i>Issue Customer Card</a>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-label-secondary"><i class="ti ti-arrow-left me-1"></i>Back to Customers</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar-initial rounded bg-label-primary p-2"><i class="ti ti-shopping-cart"></i></span>
                        <div>
                            <div class="text-muted small">Total Orders</div>
                            <h5 class="mb-0">{{ $summary['orders_count'] }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar-initial rounded bg-label-success p-2"><i class="ti ti-currency-rupee"></i></span>
                        <div>
                            <div class="text-muted small">Total Spent</div>
                            <h5 class="mb-0">PKR {{ number_format((float)$summary['total_spent']) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar-initial rounded bg-label-info p-2"><i class="ti ti-receipt"></i></span>
                        <div>
                            <div class="text-muted small">Average Order</div>
                            <h5 class="mb-0">PKR {{ number_format($summary['orders_count'] ? ((float)$summary['total_spent'] / $summary['orders_count']) : 0) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-2"><i class="ti ti-calendar"></i></span>
                        <div>
                            <div class="text-muted small">Last Order</div>
                            <h5 class="mb-0">{{ optional($orders->first())->created_at?->format('d M Y') ?? '—' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Customer Information</h5>
                    <small class="text-muted">Contact and account details.</small>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="avatar-initial rounded bg-label-primary p-2"><i class="ti ti-user"></i></span>
                        <div>
                            <div class="text-muted small">Full Name</div>
                            <div class="fw-semibold">{{ $summary['name'] ?: '—' }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="avatar-initial rounded bg-label-info p-2"><i class="ti ti-mail"></i></span>
                        <div>
                            <div class="text-muted small">Email Address</div>
                            <div class="text-break">{{ $summary['email'] ?: '—' }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="avatar-initial rounded bg-label-success p-2"><i class="ti ti-phone"></i></span>
                        <div>
                            <div class="text-muted small">Phone Number</div>
                            <div>{{ $summary['phone'] ?: '—' }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="avatar-initial rounded bg-label-warning p-2"><i class="ti ti-map-pin"></i></span>
                        <div>
                            <div class="text-muted small">Latest Address</div>
                            @php $latest = $orders->first(); $addr = $latest->address ?? $latest->address_line1 ?? ''; @endphp
                            <div>
                            {{ $addr ?: '—' }}
                            @if($latest?->city)<div class="text-muted small">{{ $latest->city }}{{ $latest->country ? ', '.$latest->country : '' }}</div>@endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                    <h5 class="mb-1">Order History</h5>
                    <small class="text-muted">All orders placed by this customer.</small>
                    </div>
                    <span class="badge bg-label-primary">{{ $summary['orders_count'] }} order(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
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
                                    $payClass = match($p){ 'paid' => 'bg-label-success', 'pending','unpaid' => 'bg-label-warning', 'failed','refunded' => 'bg-label-danger', default => 'bg-label-secondary' };
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="fw-medium">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="text-muted">
                                        {{ $order->created_at?->format('d M Y') }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $order->status_label ?? ucfirst($s) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $payClass }}">{{ ucfirst($p) }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        PKR {{ number_format((float)$order->total, 2) }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-icon btn-label-primary" title="View Order"><i class="ti ti-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
