@extends('admin.layouts.master')
@section('title', 'Users')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Users</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Add User</a>
    </div>
    <div class="card-datatable table-responsive pt-0">
        <table class="table" id="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection
@push('js')
<script>
$(function(){
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('admin.users.index') }}',
        columns: [
            {data:'id', name:'id'},
            {data:'name', name:'name'},
            {data:'email', name:'email'},
            {data:'roles_list', name:'roles.name', orderable:false, searchable:false},
            {data:'created_at', name:'created_at'},
            {data:'actions', name:'actions', orderable:false, searchable:false}
        ]
    });
});
</script>
@endpush
