@extends('admin.layouts.master')
@section('title','Pages') @section('page-title','CMS Pages')
@section('content')
<div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><h6 class="mb-0">Pages</h6><a href="{{ route('admin.pages.create') }}" class="btn btn-brand btn-sm">Add Page</a></div>
<div class="table-responsive"><table id="pages-table" class="table table-striped align-middle w-100"><thead><tr><th>ID</th><th>Title</th><th>Slug</th><th>Active</th><th>Actions</th></tr></thead></table></div>
</div></div>
@endsection
@push('scripts')
<script>$(function(){ $('#pages-table').DataTable({processing:true,serverSide:true,ajax:'{{ route('admin.pages.index') }}',columns:[{data:'id',name:'id'},{data:'title',name:'title'},{data:'slug',name:'slug'},{data:'is_active',name:'is_active',orderable:false,searchable:false},{data:'actions',name:'actions',orderable:false,searchable:false}]});});</script>
@endpush
