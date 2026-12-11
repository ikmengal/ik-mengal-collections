@extends('admin.layouts.master')
@section('title','Categories')
@section('page-title','Categories')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">All Categories</h6>
        @can('categories.create')
        <a href="{{ route('admin.categories.create') }}" class="btn btn-brand btn-sm">Add Category</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table id="cats-table" class="table table-striped align-middle w-100">
            <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Featured</th><th>Active</th><th>Sort</th><th>Actions</th></tr></thead>
        </table>
    </div>
</div></div>
@endsection
@push('scripts')
<script>
$(function(){
    $('#cats-table').DataTable({
        processing:true, serverSide:true, ajax:'{{ route('admin.categories.index') }}',
        columns:[
            {data:'id',name:'id'},
            {data:'name',name:'name'},
            {data:'slug',name:'slug'},
            {data:'is_featured',name:'is_featured'},
            {data:'is_active',name:'is_active',orderable:false,searchable:false},
            {data:'sort_order',name:'sort_order'},
            {data:'actions',name:'actions',orderable:false,searchable:false}
        ]
    });
});
</script>
@endpush
