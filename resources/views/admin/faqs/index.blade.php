@extends('admin.layouts.master')
@section('title','FAQs') @section('page-title','FAQs')
@section('content')
<div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><h6 class="mb-0">FAQs</h6><a href="{{ route('admin.faqs.create') }}" class="btn btn-brand btn-sm">Add FAQ</a></div>
<div class="table-responsive"><table id="faqs-table" class="table table-striped align-middle w-100"><thead><tr><th>ID</th><th>Question</th><th>Sort</th><th>Active</th><th>Actions</th></tr></thead></table></div>
</div></div>
@endsection
@push('scripts')
<script>$(function(){ $('#faqs-table').DataTable({processing:true,serverSide:true,ajax:'{{ route('admin.faqs.index') }}',columns:[{data:'id',name:'id'},{data:'question',name:'question'},{data:'sort_order',name:'sort_order'},{data:'is_active',name:'is_active',orderable:false,searchable:false},{data:'actions',name:'actions',orderable:false,searchable:false}]});});</script>
@endpush
