@extends('admin.layouts.master')
@section('title','Testimonials') @section('page-title','Testimonials')
@section('content')
<div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><h6 class="mb-0">Testimonials</h6><a href="{{ route('admin.testimonials.create') }}" class="btn btn-brand btn-sm">Add Testimonial</a></div>
<div class="table-responsive"><table id="testimonials-table" class="table table-striped align-middle w-100"><thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Rating</th><th>Active</th><th>Actions</th></tr></thead></table></div>
</div></div>
@endsection
@push('scripts')
<script>$(function(){ $('#testimonials-table').DataTable({processing:true,serverSide:true,ajax:'{{ route('admin.testimonials.index') }}',columns:[{data:'id',name:'id'},{data:'name',name:'name'},{data:'location',name:'location'},{data:'rating',name:'rating'},{data:'is_active',name:'is_active',orderable:false,searchable:false},{data:'actions',name:'actions',orderable:false,searchable:false}]});});</script>
@endpush
