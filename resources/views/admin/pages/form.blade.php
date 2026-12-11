@extends('admin.layouts.master')
@section('title',$page->exists?'Edit Page':'Add Page') @section('page-title',$page->exists?'Edit Page':'Add Page')
@section('content')
<div class="card"><div class="card-body">
<form method="POST" action="{{ $page->exists ? route('admin.pages.update',$page) : route('admin.pages.store') }}" enctype="multipart/form-data" class="js-ajax-form">
@csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div> @if($page->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input name="title" class="form-control rounded-0" value="{{ old('title',$page->title) }}" required></div>
<div class="col-md-6"><label class="form-label">Slug</label><input name="slug" class="form-control rounded-0" value="{{ old('slug',$page->slug) }}"></div>
<div class="col-12"><label class="form-label">Excerpt</label><textarea name="excerpt" class="form-control rounded-0" rows="2">{{ old('excerpt',$page->excerpt) }}</textarea></div>
<div class="col-12"><label class="form-label">Content (HTML allowed)</label><textarea name="content" class="form-control rounded-0" rows="10">{{ old('content',$page->content) }}</textarea></div>
<div class="col-md-6"><label class="form-label">Hero Image</label><input type="file" name="hero_image" class="form-control rounded-0" accept="image/*">@if($page->hero_image)<img src="{{ $page->hero_image }}" style="height:80px;margin-top:8px;object-fit:cover">@endif</div>
<div class="col-md-3"><label class="form-label">SEO Title</label><input name="seo_title" class="form-control rounded-0" value="{{ old('seo_title',$page->seo_title) }}"></div>
<div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$page->is_active ?? true)?'checked':'' }}><label for="is_active" class="form-check-label">Active</label></div></div>
<div class="col-12"><label class="form-label">SEO Description</label><input name="seo_description" class="form-control rounded-0" value="{{ old('seo_description',$page->seo_description) }}"></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-brand">Save Page</button><a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary rounded-0">Cancel</a></div>
</form></div></div>
@endsection
