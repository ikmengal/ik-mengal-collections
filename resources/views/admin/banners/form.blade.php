@extends('admin.layouts.master')
@section('title',$banner->exists?'Edit Banner':'Add Banner') @section('page-title',$banner->exists?'Edit Banner':'Add Banner')
@section('content')
<div class="card"><div class="card-body">
<form method="POST" action="{{ $banner->exists ? route('admin.banners.update',$banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="js-ajax-form">
@csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div> @if($banner->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input name="title" class="form-control rounded-0" value="{{ old('title',$banner->title) }}" required>@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label">Subtitle</label><input name="subtitle" class="form-control rounded-0" value="{{ old('subtitle',$banner->subtitle) }}"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control rounded-0" rows="3">{{ old('description',$banner->description) }}</textarea></div>
<div class="col-md-4"><label class="form-label">Button Text</label><input name="button_text" class="form-control rounded-0" value="{{ old('button_text',$banner->button_text) }}"></div>
<div class="col-md-4"><label class="form-label">Button Link</label><input name="button_link" class="form-control rounded-0" value="{{ old('button_link',$banner->button_link) }}"></div>
<div class="col-md-4"><label class="form-label">Placement</label>
<select name="placement" class="form-select rounded-0">
@foreach(['home_hero'=>'Home Hero','instagram'=>'Instagram Gallery','promo'=>'Promo'] as $val=>$label)
<option value="{{ $val }}" @selected(old('placement',$banner->placement)==$val)>{{ $label }}</option>
@endforeach
</select></div>
<div class="col-md-6"><label class="form-label">Image {{ $banner->exists ? '(leave empty to keep)' : '*' }}</label><input type="file" name="image" class="form-control rounded-0" accept="image/*">@error('image')<div class="text-danger small">{{ $message }}</div>@enderror @if($banner->image)<img src="{{ $banner->image }}" class="mt-2" style="height:80px;object-fit:cover">@endif</div>
<div class="col-md-6"><label class="form-label">Mobile Image</label><input type="file" name="mobile_image" class="form-control rounded-0" accept="image/*">@if($banner->mobile_image)<img src="{{ $banner->mobile_image }}" class="mt-2" style="height:80px;object-fit:cover">@endif</div>
<div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control rounded-0" value="{{ old('sort_order',$banner->sort_order ?? 0) }}"></div>
<div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$banner->is_active ?? true)?'checked':'' }}><label class="form-check-label" for="is_active">Active</label></div></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-brand">{{ $banner->exists?'Update':'Create' }} Banner</button><a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary rounded-0">Cancel</a></div>
</form></div></div>
@endsection
