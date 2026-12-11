@extends('admin.layouts.master')
@section('title', $user->exists ? 'Edit User' : 'Add User')
@section('page-title', $user->exists ? 'Edit User' : 'Add User')
@section('content')
@if(session('success'))<div class="alert alert-success rounded-0">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger rounded-0"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="card"><div class="card-body">
<form method="POST" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}" class="js-ajax-form">
@csrf @if($user->exists) @method('PUT') @endif
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
<div class="row g-3">
  <div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control rounded-0" value="{{ old('name',$user->name) }}" required></div>
  <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control rounded-0" value="{{ old('email',$user->email) }}" required></div>
  <div class="col-md-6"><label class="form-label">Password {{ $user->exists ? '(leave blank to keep)' : '*' }}</label><input type="password" name="password" class="form-control rounded-0" {{ $user->exists ? '' : 'required' }}></div>
  <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control rounded-0"></div>
  <div class="col-md-6">
    <input type="hidden" name="is_admin" value="0">
    <div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="is_admin" value="1" id="is_admin" {{ old('_token') ? (old('is_admin') ? 'checked':'') : ($user->is_admin ? 'checked':'') }}><label class="form-check-label" for="is_admin">Admin access</label></div>
  </div>
  <div class="col-12"><label class="form-label">Roles</label>
    <div class="row">@foreach($roles as $role)<div class="col-md-3 col-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role-{{ $role->id }}" {{ in_array($role->name, old('roles', $selectedRoles ?? [])) ? 'checked' : '' }}><label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label></div></div>@endforeach</div>
  </div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-brand" type="submit">{{ $user->exists ? 'Update User' : 'Create User' }}</button><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-0">Back</a></div>
</form>
</div></div>
@endsection
