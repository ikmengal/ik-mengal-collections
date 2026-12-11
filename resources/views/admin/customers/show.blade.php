@extends('admin.layouts.master')
@section('title','Customer Details') @section('page-title','Customer Details')
@section('content')
<div class="row g-4">
<div class="col-lg-4"><div class="card"><div class="card-body">
<h6 class="mb-3">Customer</h6>
<p class="mb-1"><strong>{{ $summary['name'] }}</strong></p>
<p class="mb-1">{{ $summary['email'] }}</p>
<p class="mb-1">{{ $summary['phone'] }}</p>
<p class="mb-1">Orders: {{ $summary['orders_count'] }}</p>
<p class="mb-0">Total spent: PKR {{ number_format($summary['total_spent']) }}</p>
</div></div></div>
<div class="col-lg-8"><div class="card"><div class="card-body">
<h6 class="mb-3">Order History</h6>
<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Order #</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
@foreach($orders as $order)
<tr><td>{{ $order->order_number }}</td><td>{{ $order->created_at->format('Y-m-d') }}</td><td>{{ $order->status_label }}</td><td>PKR {{ number_format($order->total) }}</td><td><a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm btn-outline-primary rounded-0">View</a></td></tr>
@endforeach
</tbody></table></div>
</div></div></div>
</div>
@endsection
