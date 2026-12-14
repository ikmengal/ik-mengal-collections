@extends('admin.layouts.master')
@section('title','Customers')
@section('page-title','Customers')
@section('content')
    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-1">Customers</h5>
            <p class="mb-0 text-muted small">Customers derived from order history (real store data).</p>
        </div>
        <div class="card-datatable table-responsive">
            <table id="customers-table" class="table border-top align-middle w-100">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Last Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(function(){
            $('#customers-table').DataTable({
                processing:true,
                serverSide:true,
                ajax:
                '{{ route('admin.customers.index') }}',
                columns:[
                    {
                        data:'customer_name',
                        name:'customer_name'
                    },
                    {
                        data:'email',
                        name:'email'
                    },
                    {
                        data:'phone',
                        name:'phone'
                    },
                    {
                        data:'orders_count',
                        name:'orders_count',
                        searchable:false
                    },
                    {
                        data:'total_spent',
                        name:'total_spent',
                        searchable:false
                    },
                    {
                        data:'last_order_at',
                        name:'last_order_at',
                        searchable:false
                    },
                    {
                        data:'actions',
                        name:'actions',
                        orderable:false,
                        searchable:false
                    }
                ]
            });
        });
    </script>
@endpush
