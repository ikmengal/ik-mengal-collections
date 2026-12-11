@extends('admin.layouts.master')
@section('title','Products')
@section('page-title','Products')
@section('content')
<div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="card-title mb-1">Products</h5>
            <p class="mb-0 text-muted small">Manage IK MENGAL catalog products, pricing, stock and images.</p>
        </div>
        @can('products.create')
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Add Product</a>
        @endcan
    </div>
    <div class="card-datatable table-responsive">
        <table id="products-table" class="table border-top align-middle w-100">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>$(function(){ $('#products-table').DataTable({processing:true,serverSide:true,ajax:'{{ route('admin.products.index') }}',columns:[
{data:'id',name:'id'},{data:'name',name:'name'},{data:'category_name',name:'category.name',orderable:false},{data:'price',name:'price'},{data:'stock',name:'stock'},{data:'is_active',name:'is_active',orderable:false,searchable:false},{data:'actions',name:'actions',orderable:false,searchable:false}
],order:[[0,'desc']]});});</script>
@endpush
