@extends('admin.layouts.master')
@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')
@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-1">System Activity Logs</h5>
            <small class="text-muted">Track who changed what, when, and review old vs new values.</small>
        </div>
    </div>
    <div class="card-datatable table-responsive">
        <table id="activity-table" class="table border-top align-middle w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Subject</th>
                    <th>Changed Fields</th>
                    <th width="80">View</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#activity-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('admin.activity-logs.index') }}',
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id', width: '70px' },
            { data: 'created_at', name: 'created_at' },
            { data: 'causer_name', name: 'causer.name', orderable: false },
            { data: 'description', name: 'description' },
            { data: 'subject_label', name: 'subject_type', orderable: false },
            { data: 'changes_summary', name: 'changes_summary', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ]
    });
});
</script>
@endpush
