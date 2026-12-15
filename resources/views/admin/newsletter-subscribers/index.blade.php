@extends('admin.layouts.master')
@section('title','Newsletter Subscribers')
@section('page-title','Newsletter Subscribers')

@section('content')
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card h-100"><div class="card-body"><div class="text-muted small">Total Subscribers</div><h4 class="mb-0 mt-1">{{ $stats['total'] }}</h4></div></div>
  </div>
  <div class="col-md-4">
    <div class="card h-100"><div class="card-body"><div class="text-muted small">Active</div><h4 class="mb-0 mt-1 text-success">{{ $stats['active'] }}</h4></div></div>
  </div>
  <div class="col-md-4">
    <div class="card h-100"><div class="card-body"><div class="text-muted small">Inactive</div><h4 class="mb-0 mt-1 text-secondary">{{ $stats['inactive'] }}</h4></div></div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <h6 class="mb-2">Ye kya hai?</h6>
    <p class="text-muted mb-0 small">
      Jab koi user frontend par newsletter form me apna email submit karta hai (footer/home section), wo email yahan save hota hai.
      Iska use aap future me offers, new arrivals, aur updates bhejne ke liye kar sakte hain.
    </p>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">Subscribers List</h5>
      <small class="text-muted">Manage newsletter subscriber emails.</small>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table id="subscribers-table" class="table align-middle w-100">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>Status</th>
          <th>Subscribed At</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  $('#subscribers-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: @json(route('admin.newsletter-subscribers.index')),
    order: [[0, 'desc']],
    columns: [
      { data: 'id', name: 'id', width: '70' },
      { data: 'email', name: 'email' },
      { data: 'is_active', name: 'is_active', orderable: false, searchable: false, width: '120' },
      { data: 'created_at', name: 'created_at', width: '180' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end', width: '100' }
    ]
  });
});
</script>
@endpush
