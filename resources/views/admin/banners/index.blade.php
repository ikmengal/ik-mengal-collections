@extends('admin.layouts.master')
@section('title','Banners') @section('page-title','Banners')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">All Banners / Hero Slides</h6>
        @can('settings.manage')<a href="{{ route('admin.banners.create') }}" class="btn btn-brand btn-sm">Add Banner</a>@endcan
    </div>
    <div class="table-responsive">
        <table id="banners-table" class="table table-striped align-middle w-100">
            <thead><tr><th>ID</th><th>Image</th><th>Title</th><th>Placement</th><th>Active</th><th>Sort</th><th>Actions</th></tr></thead>
        </table>
    </div>
</div></div>
@endsection
@push('scripts')
<script>$(function(){ $('#banners-table').DataTable({processing:true,serverSide:true,ajax:'{{ route('admin.banners.index') }}',columns:[
{data:'id',name:'id'},{data:'image',name:'image',orderable:false,searchable:false},{data:'title',name:'title'},{data:'placement',name:'placement'},{data:'is_active',name:'is_active',orderable:false,searchable:false},{data:'sort_order',name:'sort_order'},{data:'actions',name:'actions',orderable:false,searchable:false}
]});});</script>
@endpush
