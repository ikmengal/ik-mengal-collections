@extends('admin.layouts.master')
@section('title','Pages')
@section('page-title','CMS Pages')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">CMS Pages</h5>
      <small class="text-muted">Manage website pages like About, Contact, Privacy Policy etc.</small>
    </div>
    <button type="button" class="btn btn-primary" id="btnAddPage">
      <i class="ti ti-plus me-1"></i>Add Page
    </button>
  </div>
  <div class="card-datatable table-responsive">
    <table id="pages-table" class="table align-middle w-100">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Slug</th>
          <th>Status</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Page Modal -->
<div class="modal fade" id="pageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="pageModalTitle">Add Page</h5>
          <small class="text-muted" id="pageModalSub">Create a new CMS page.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="pageForm" data-reload-table="1">
        @csrf
        <input type="hidden" name="_method" id="pageFormMethod" value="POST">
        <div class="modal-body">
          <div class="alert alert-danger js-form-errors d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Title <span class="text-danger">*</span></label>
              <input name="title" id="page_title" class="form-control" placeholder="Page title" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Slug</label>
              <input name="slug" id="page_slug" class="form-control" placeholder="auto-from-title">
              <small class="text-muted">Leave empty to auto-generate from title.</small>
            </div>
            <div class="col-12">
              <label class="form-label">Excerpt</label>
              <textarea name="excerpt" id="page_excerpt" class="form-control" rows="2" placeholder="Short summary (optional)"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Content</label>
              <textarea name="content" id="page_content" class="form-control" rows="8" placeholder="Page content (HTML allowed)"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Hero Image</label>
              <input type="file" name="hero_image" id="page_hero_image" class="form-control" accept="image/*">
              <div class="mt-2" id="pageHeroPreviewWrap" style="display:none;">
                <img id="pageHeroPreview" src="" alt="Preview" style="height:90px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">SEO Title</label>
              <input name="seo_title" id="page_seo_title" class="form-control" placeholder="SEO title (optional)">
              <label class="form-label mt-3">SEO Description</label>
              <input name="seo_description" id="page_seo_description" class="form-control" placeholder="SEO description (optional)">
              <div class="form-check form-switch mt-3">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="page_is_active" checked>
                <label class="form-check-label" for="page_is_active">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-device-floppy me-1"></i><span id="pageSubmitText">Save Page</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  const table = $('#pages-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('admin.pages.index') }}',
    order: [[0, 'desc']],
    columns: [
      { data: 'id', name: 'id', width: '60' },
      { data: 'title', name: 'title' },
      { data: 'slug', name: 'slug' },
      { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
    ]
  });

  const modalEl = document.getElementById('pageModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('pageForm');
  const storeUrl = @json(route('admin.pages.store'));

  function resetPageForm() {
    form.reset();
    form.action = storeUrl;
    document.getElementById('pageFormMethod').value = 'POST';
    document.getElementById('pageModalTitle').textContent = 'Add Page';
    document.getElementById('pageModalSub').textContent = 'Create a new CMS page.';
    document.getElementById('pageSubmitText').textContent = 'Save Page';
    document.getElementById('page_is_active').checked = true;
    document.getElementById('pageHeroPreviewWrap').style.display = 'none';
    document.getElementById('pageHeroPreview').src = '';
    window.AdminAjax && window.AdminAjax.clearErrors(form);
  }

  function setHeroPreview(url) {
    const wrap = document.getElementById('pageHeroPreviewWrap');
    const img = document.getElementById('pageHeroPreview');
    if (url) { img.src = url; wrap.style.display = ''; }
    else { img.src = ''; wrap.style.display = 'none'; }
  }

  document.getElementById('btnAddPage').addEventListener('click', function () {
    resetPageForm();
    modal.show();
  });

  document.getElementById('page_hero_image').addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    setHeroPreview(file ? URL.createObjectURL(file) : '');
  });

  $(document).on('click', '.js-edit-page', async function () {
    const url = this.dataset.url;
    try {
      const data = await window.AdminAjax.request(url, { method: 'GET' });
      const p = data.page;
      resetPageForm();
      form.action = data.update_url;
      document.getElementById('pageFormMethod').value = 'PUT';
      document.getElementById('pageModalTitle').textContent = 'Edit Page';
      document.getElementById('pageModalSub').textContent = 'Update page details and content.';
      document.getElementById('pageSubmitText').textContent = 'Update Page';

      document.getElementById('page_title').value = p.title || '';
      document.getElementById('page_slug').value = p.slug || '';
      document.getElementById('page_excerpt').value = p.excerpt || '';
      document.getElementById('page_content').value = p.content || '';
      document.getElementById('page_seo_title').value = p.seo_title || '';
      document.getElementById('page_seo_description').value = p.seo_description || '';
      document.getElementById('page_is_active').checked = !!p.is_active;
      setHeroPreview(p.hero_image || '');

      modal.show();
    } catch (err) {
      window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load page.');
    }
  });

  form.addEventListener('ajax:success', function () {
    modal.hide();
    table.ajax.reload(null, false);
    resetPageForm();
  });

  modalEl.addEventListener('hidden.bs.modal', function () {
    resetPageForm();
  });
});
</script>
@endpush
