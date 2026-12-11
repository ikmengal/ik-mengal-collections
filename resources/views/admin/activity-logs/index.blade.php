@extends('admin.layouts.master')
@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">System Activity Logs</h6>
        </div>
        <div class="table-responsive">
            <table id="activity-table" class="table table-striped align-middle w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Causer</th>
                        <th>Action</th>
                        <th>Subject</th>
                        <th>Properties</th>
                    </tr>
                </thead>
            </table>
        </div>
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
            { data: 'id', name: 'id' },
            { data: 'created_at', name: 'created_at' },
            { data: 'causer_name', name: 'causer.name', orderable: false },
            { data: 'description', name: 'description' },
            { data: 'subject_type_short', name: 'subject_type', orderable: false },
            { data: 'properties', name: 'properties', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
