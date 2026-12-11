@extends('admin.layouts.master')
@section('title', $permission->exists ? 'Edit Permission' : 'Create Permission')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ $permission->exists ? 'Edit Permission' : 'Create Permission' }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $permission->exists ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}" class="js-ajax-form">
            @csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
            @if($permission->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label">Permission Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name) }}" placeholder="e.g. products.view" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-label-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
