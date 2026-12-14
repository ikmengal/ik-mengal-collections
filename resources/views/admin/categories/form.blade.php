@extends('admin.layouts.master')
@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page-title', $category->exists ? 'Edit Category' : 'Add Category')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="js-ajax-form">
        @csrf
        <div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
        @if($category->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control rounded-0" value="{{ old('name',$category->name) }}" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Slug</label><input name="slug" class="form-control rounded-0" value="{{ old('slug',$category->slug) }}">@error('slug')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control rounded-0" rows="4">{{ old('description',$category->description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control rounded-0" accept="image/*">@error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                @if($category->image)<div class="mt-2"><img src="{{ $category->image }}" alt="" style="height:80px;object-fit:cover;border:1px solid #ddd;"></div>@endif
            </div>
            <div class="col-md-2"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control rounded-0" value="{{ old('sort_order',$category->sort_order ?? 0) }}"></div>
            <div class="col-md-2 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$category->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div></div>
            <div class="col-md-2 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured',$category->is_featured) ? 'checked' : '' }}><label class="form-check-label" for="is_featured">Featured</label></div></div>
            <div class="col-md-6"><label class="form-label">SEO Title</label><input name="seo_title" class="form-control rounded-0" value="{{ old('seo_title',$category->seo_title) }}"></div>
            <div class="col-md-6"><label class="form-label">SEO Description</label><input name="seo_description" class="form-control rounded-0" value="{{ old('seo_description',$category->seo_description) }}"></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-brand">{{ $category->exists ? 'Update Category' : 'Create Category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-0">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
