@extends('admin.layouts.master')
@section('title', $role->exists ? 'Edit Role' : 'Create Role')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ $role->exists ? 'Edit Role' : 'Create Role' }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="js-ajax-form">
            @csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
            @if($role->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label">Role Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Permissions</label>
                <div class="row">
                    @foreach($permissions as $perm)
                        <div class="col-md-4 col-lg-3 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm-{{ $perm->id }}" {{ in_array($perm->name, old('permissions', $selected)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="perm-{{ $perm->id }}">{{ $perm->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-label-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
