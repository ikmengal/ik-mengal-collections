@extends('admin.layouts.master')
@section('title','Homepage CMS')
@section('page-title','Homepage Sections')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Homepage Sections</h4>
    <p class="text-muted mb-0">Manage homepage content, visibility, ordering, and images.</p>
  </div>
  <div class="d-flex gap-2">
    <span class="badge bg-label-primary align-self-center">{{ $sections->count() }} section(s)</span>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<form method="POST" action="{{ route('admin.homepage-sections.update') }}" enctype="multipart/form-data" class="js-ajax-form" id="homepageSectionsForm">
  @csrf
  @method('PUT')
  <div class="alert alert-danger js-form-errors d-none"></div>

  @forelse($sections as $i => $section)
    @php
      $label = ucwords(str_replace('_',' ', $section->key));
    @endphp
    <div class="card mb-4 section-card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
          <span class="avatar-initial rounded bg-label-primary p-2"><i class="ti ti-layout-grid"></i></span>
          <div>
            <h5 class="mb-0">{{ $label }}</h5>
            <small class="text-muted">Key: <code>{{ $section->key }}</code></small>
          </div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <span class="badge {{ $section->is_active ? 'bg-label-success' : 'bg-label-secondary' }}" id="sectionStatusBadge{{ $i }}">{{ $section->is_active ? 'Active' : 'Inactive' }}</span>
          <div class="form-check form-switch mb-0">
            <input type="hidden" name="sections[{{ $i }}][is_active]" value="0">
            <input class="form-check-input section-active-toggle" type="checkbox" name="sections[{{ $i }}][is_active]" value="1" id="section_active_{{ $i }}" data-badge="sectionStatusBadge{{ $i }}" {{ $section->is_active ? 'checked' : '' }}>
            <label class="form-check-label" for="section_active_{{ $i }}">Active</label>
          </div>
        </div>
      </div>
      <div class="card-body">
        <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $section->id }}">
        <div class="row g-3">
          <div class="col-md-5">
            <label class="form-label">Title</label>
            <input name="sections[{{ $i }}][title]" class="form-control" value="{{ old("sections.$i.title", $section->title) }}" placeholder="Section title">
          </div>
          <div class="col-md-5">
            <label class="form-label">Subtitle</label>
            <input name="sections[{{ $i }}][subtitle]" class="form-control" value="{{ old("sections.$i.subtitle", $section->subtitle) }}" placeholder="Optional subtitle">
          </div>
          <div class="col-md-2">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sections[{{ $i }}][sort_order]" class="form-control" value="{{ old("sections.$i.sort_order", $section->sort_order) }}" min="0">
          </div>

          <div class="col-md-8">
            <label class="form-label">Content</label>
            <textarea name="sections[{{ $i }}][content]" class="form-control" rows="3" placeholder="Section content / description">{{ old("sections.$i.content", $section->content) }}</textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Section Image</label>
            <input type="file" name="sections[{{ $i }}][image]" class="form-control js-section-image" data-preview="sectionPreview{{ $i }}" accept="image/*">
            <small class="text-muted">Leave empty to keep current image.</small>
            <div class="mt-2">
              @if($section->image)
                <img id="sectionPreview{{ $i }}" src="{{ $section->image }}" alt="{{ $label }}" style="height:80px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;">
              @else
                <img id="sectionPreview{{ $i }}" src="" alt="{{ $label }}" style="height:80px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;display:none;">
                <div class="text-muted small" id="sectionPreviewPlaceholder{{ $i }}">No image uploaded.</div>
              @endif
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Button Text</label>
            <input name="sections[{{ $i }}][button_text]" class="form-control" value="{{ old("sections.$i.button_text", $section->button_text) }}" placeholder="e.g. Shop Now">
          </div>
          <div class="col-md-6">
            <label class="form-label">Button Link</label>
            <input name="sections[{{ $i }}][button_link]" class="form-control" value="{{ old("sections.$i.button_link", $section->button_link) }}" placeholder="https://... or /shop">
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="card">
      <div class="card-body">
        <div class="alert alert-warning mb-0">
          <div class="fw-semibold mb-1">No homepage sections found.</div>
          <div class="small">Run the seeder or create homepage sections in the database, then refresh this page.</div>
        </div>
      </div>
    </div>
  @endforelse

  @if($sections->count())
    <div class="card">
      <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="text-muted small">Changes apply to the homepage after saving.</div>
        <button class="btn btn-primary" type="submit">
          <i class="ti ti-device-floppy me-1"></i>Save Homepage Sections
        </button>
      </div>
    </div>
  @endif
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('change', function (e) {
  const toggle = e.target.closest('.section-active-toggle');
  if (toggle) {
    const badge = document.getElementById(toggle.dataset.badge);
    if (badge) {
      badge.className = 'badge ' + (toggle.checked ? 'bg-label-success' : 'bg-label-secondary');
      badge.textContent = toggle.checked ? 'Active' : 'Inactive';
    }
  }

  const imgInput = e.target.closest('.js-section-image');
  if (imgInput && imgInput.files && imgInput.files[0]) {
    const preview = document.getElementById(imgInput.dataset.preview);
    if (preview) {
      preview.src = URL.createObjectURL(imgInput.files[0]);
      preview.style.display = '';
      const ph = document.getElementById(imgInput.dataset.preview.replace('sectionPreview','sectionPreviewPlaceholder'));
      if (ph) ph.style.display = 'none';
    }
  }
});
</script>
@endpush
