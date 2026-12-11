@extends('admin.layouts.master')
@section('title', 'Orders')
@section('page-title', 'Orders')
@section('content')
<div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="card-title mb-1">Orders</h5>
            <p class="mb-0 text-muted small">Track and manage IK MENGAL customer orders.</p>
        </div>
    </div>
    <div class="card-datatable table-responsive">
        <table id="orders-table" class="table border-top align-middle w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#orders-table').DataTable({
        processing: true, serverSide: true, ajax: '{{ route('admin.orders.index') }}', order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id' },
            { data: 'order_number', name: 'order_number' },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'total', name: 'total' },
            { data: 'status', name: 'status' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
