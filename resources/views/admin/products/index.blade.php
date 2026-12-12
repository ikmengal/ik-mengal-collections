@extends('admin.layouts.master')
@section('title','Products')
@section('page-title','Products')
@section('content')
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><p class="mb-1 text-muted">Total Products</p><h4 class="mb-0">{{ number_format($stats['total'] ?? 0) }}</h4></div><div class="avatar"><span class="avatar-initial rounded bg-label-primary"><i class="ti ti-package ti-28px"></i></span></div></div></div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><p class="mb-1 text-muted">Active</p><h4 class="mb-0">{{ number_format($stats['active'] ?? 0) }}</h4></div><div class="avatar"><span class="avatar-initial rounded bg-label-success"><i class="ti ti-check ti-28px"></i></span></div></div></div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><p class="mb-1 text-muted">Inactive</p><h4 class="mb-0">{{ number_format($stats['inactive'] ?? 0) }}</h4></div><div class="avatar"><span class="avatar-initial rounded bg-label-secondary"><i class="ti ti-eye-off ti-28px"></i></span></div></div></div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><p class="mb-1 text-muted">Featured</p><h4 class="mb-0">{{ number_format($stats['featured'] ?? 0) }}</h4></div><div class="avatar"><span class="avatar-initial rounded bg-label-warning"><i class="ti ti-star ti-28px"></i></span></div></div></div></div>
  </div>
</div>

<div class="card">
  <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <h5 class="card-title mb-1">Product List</h5>
      <p class="mb-0 text-muted small">Manage catalog products, pricing, stock, status and images.</p>
    </div>
    <div class="d-flex gap-2">
      @can('products.create')
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Add Product</a>
      @endcan
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table id="products-table" class="table border-top align-middle w-100">
      <thead>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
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
  $('#products-table').DataTable({
    processing:true,
    serverSide:true,
    ajax:'{{ route('admin.products.index') }}',
    columns:[
      {data:'id',name:'id',width:'70px'},
      {data:'name',name:'name'},
      {data:'category_name',name:'category.name',orderable:false},
      {data:'price',name:'price'},
      {data:'stock',name:'stock'},
      {data:'is_active',name:'is_active',orderable:false,searchable:false},
      {data:'actions',name:'actions',orderable:false,searchable:false}
    ],
    order:[[0,'desc']],
    pageLength:10
  });
});
</script>
@endpush
