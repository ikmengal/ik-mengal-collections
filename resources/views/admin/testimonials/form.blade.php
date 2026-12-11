@extends('admin.layouts.master')
@section('title',$testimonial->exists?'Edit Testimonial':'Add Testimonial') @section('page-title',$testimonial->exists?'Edit Testimonial':'Add Testimonial')
@section('content')
<div class="card"><div class="card-body">
<form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update',$testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="js-ajax-form">
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div> @if($testimonial->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control rounded-0" value="{{ old('name',$testimonial->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Location</label><input name="location" class="form-control rounded-0" value="{{ old('location',$testimonial->location) }}"></div>
<div class="col-12"><label class="form-label">Quote *</label><textarea name="quote" class="form-control rounded-0" rows="4" required>{{ old('quote',$testimonial->quote) }}</textarea></div>
<div class="col-md-3"><label class="form-label">Rating (1-5)</label><input type="number" min="1" max="5" name="rating" class="form-control rounded-0" value="{{ old('rating',$testimonial->rating ?? 5) }}"></div>
<div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control rounded-0" value="{{ old('sort_order',$testimonial->sort_order ?? 0) }}"></div>
<div class="col-md-4"><label class="form-label">Avatar</label><input type="file" name="avatar" class="form-control rounded-0" accept="image/*">@if($testimonial->avatar)<img src="{{ $testimonial->avatar }}" style="height:50px;margin-top:8px">@endif</div>
<div class="col-md-2 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$testimonial->is_active ?? true)?'checked':'' }}><label for="is_active" class="form-check-label">Active</label></div></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-brand">Save Testimonial</button><a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary rounded-0">Cancel</a></div>
</form></div></div>
@endsection
