@extends('admin.layouts.master')
@section('title','Reports') @section('page-title','Reports')
@section('content')
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Total Sales</div><div class="stat-value">PKR {{ number_format($stats['total_sales']) }}</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Total Orders</div><div class="stat-value">{{ $stats['total_orders'] }}</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Pending</div><div class="stat-value">{{ $stats['pending_orders'] }}</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Delivered</div><div class="stat-value">{{ $stats['delivered_orders'] }}</div></div></div></div>
</div>
<div class="row g-4">
<div class="col-lg-6"><div class="card"><div class="card-body"><h6 class="mb-3">Top Products</h6><table class="table table-sm"><thead><tr><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr></thead><tbody>@forelse($topProducts as $p)<tr><td>{{ $p->product_name }}</td><td>{{ $p->qty_sold }}</td><td>PKR {{ number_format($p->revenue) }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No sales data yet.</td></tr>@endforelse</tbody></table></div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-body"><h6 class="mb-3">Recent Orders</h6><table class="table table-sm"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead><tbody>@forelse($recentOrders as $o)<tr><td><a href="{{ route('admin.orders.show',$o) }}">{{ $o->order_number }}</a></td><td>{{ $o->customer_name }}</td><td>{{ $o->status_label }}</td><td>PKR {{ number_format($o->total) }}</td></tr>@empty<tr><td colspan="4" class="text-muted">No orders yet.</td></tr>@endforelse</tbody></table></div></div></div>
</div>
@endsection
