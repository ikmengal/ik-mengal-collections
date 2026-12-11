@extends('admin.layouts.master')
@section('title',$faq->exists?'Edit FAQ':'Add FAQ') @section('page-title',$faq->exists?'Edit FAQ':'Add FAQ')
@section('content')
<div class="card"><div class="card-body">
<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update',$faq) : route('admin.faqs.store') }}" class="js-ajax-form">
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div> @if($faq->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-12"><label class="form-label">Question *</label><input name="question" class="form-control rounded-0" value="{{ old('question',$faq->question) }}" required></div>
<div class="col-12"><label class="form-label">Answer *</label><textarea name="answer" class="form-control rounded-0" rows="5" required>{{ old('answer',$faq->answer) }}</textarea></div>
<div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control rounded-0" value="{{ old('sort_order',$faq->sort_order ?? 0) }}"></div>
<div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$faq->is_active ?? true)?'checked':'' }}><label for="is_active" class="form-check-label">Active</label></div></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-brand">Save FAQ</button><a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary rounded-0">Cancel</a></div>
</form></div></div>
@endsection
