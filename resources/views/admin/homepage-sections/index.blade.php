@extends('admin.layouts.master')
@section('title','Homepage CMS') @section('page-title','Homepage Sections')
@section('content')
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.homepage-sections.update') }}" enctype="multipart/form-data" class="js-ajax-form">
@csrf
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div> @method('PUT')
<p class="text-muted">Enable/disable sections, change ordering, and edit content/images used on the homepage.</p>
@forelse($sections as $i => $section)
<div class="border rounded-0 p-3 mb-3 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>{{ ucwords(str_replace('_',' ',$section->key)) }}</strong>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="sections[{{ $i }}][is_active]" value="1" {{ $section->is_active?'checked':'' }}><label class="form-check-label">Active</label></div>
    </div>
    <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $section->id }}">
    <div class="row g-2">
        <div class="col-md-4"><label class="form-label">Title</label><input name="sections[{{ $i }}][title]" class="form-control rounded-0" value="{{ $section->title }}"></div>
        <div class="col-md-4"><label class="form-label">Subtitle</label><input name="sections[{{ $i }}][subtitle]" class="form-control rounded-0" value="{{ $section->subtitle }}"></div>
        <div class="col-md-2"><label class="form-label">Sort</label><input type="number" name="sections[{{ $i }}][sort_order]" class="form-control rounded-0" value="{{ $section->sort_order }}"></div>
        <div class="col-md-2"><label class="form-label">Image</label><input type="file" name="sections[{{ $i }}][image]" class="form-control rounded-0" accept="image/*"></div>
        <div class="col-md-6"><label class="form-label">Content</label><textarea name="sections[{{ $i }}][content]" class="form-control rounded-0" rows="2">{{ $section->content }}</textarea></div>
        <div class="col-md-3"><label class="form-label">Button Text</label><input name="sections[{{ $i }}][button_text]" class="form-control rounded-0" value="{{ $section->button_text }}"></div>
        <div class="col-md-3"><label class="form-label">Button Link</label><input name="sections[{{ $i }}][button_link]" class="form-control rounded-0" value="{{ $section->button_link }}"></div>
    </div>
    @if($section->image)<img src="{{ $section->image }}" style="height:60px;margin-top:8px;object-fit:cover">@endif
</div>
@empty
<div class="alert alert-warning rounded-0">No homepage sections found. Run seeder or create sections.</div>
@endforelse
<button class="btn btn-brand">Save Homepage Sections</button>
</form>
</div></div>
@endsection
