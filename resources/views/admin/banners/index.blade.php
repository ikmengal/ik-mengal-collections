@extends('admin.layouts.master')
@section('title','Banners')
@section('page-title','Banners')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">Banners / Hero Slides</h5>
      <small class="text-muted">Manage homepage hero, promo, and gallery banners.</small>
    </div>
    @can('settings.manage')
      <button type="button" class="btn btn-primary" id="btnAddBanner">
        <i class="ti ti-plus me-1"></i>Add Banner
      </button>
    @endcan
  </div>
  <div class="card-datatable table-responsive">
    <table id="banners-table" class="table align-middle w-100">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Title</th>
          <th>Placement</th>
          <th>Status</th>
          <th>Sort</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Banner Modal -->
<div class="modal fade" id="bannerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="bannerModalTitle">Add Banner</h5>
          <small class="text-muted" id="bannerModalSub">Create a new banner/hero slide.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="bannerForm" data-reload-table="1">
        @csrf
        <input type="hidden" name="_method" id="bannerFormMethod" value="POST">
        <div class="modal-body">
          <div class="alert alert-danger js-form-errors d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Title <span class="text-danger">*</span></label>
              <input name="title" id="banner_title" class="form-control" placeholder="Banner title" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Subtitle</label>
              <input name="subtitle" id="banner_subtitle" class="form-control" placeholder="Optional subtitle">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" id="banner_description" class="form-control" rows="3" placeholder="Short description (optional)"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label">Button Text</label>
              <input name="button_text" id="banner_button_text" class="form-control" placeholder="e.g. Shop Now">
            </div>
            <div class="col-md-4">
              <label class="form-label">Button Link</label>
              <input name="button_link" id="banner_button_link" class="form-control" placeholder="https://... or /shop">
            </div>
            <div class="col-md-4">
              <label class="form-label">Placement</label>
              <select name="placement" id="banner_placement" class="form-select">
                <option value="home_hero">Home Hero</option>
                <option value="instagram">Instagram Gallery</option>
                <option value="promo">Promo</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Banner Image <span class="text-danger" id="bannerImageRequired">*</span></label>
              <input type="file" name="image" id="banner_image" class="form-control" accept="image/*">
              <small class="text-muted">JPG/PNG/WEBP. Recommended: wide hero image.</small>
              <div class="mt-2" id="bannerImagePreviewWrap" style="display:none;">
                <img id="bannerImagePreview" src="" alt="Preview" style="height:90px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mobile Image <span class="text-muted">(optional)</span></label>
              <input type="file" name="mobile_image" id="banner_mobile_image" class="form-control" accept="image/*">
              <small class="text-muted">Optional separate image for mobile.</small>
              <div class="mt-2" id="bannerMobilePreviewWrap" style="display:none;">
                <img id="bannerMobilePreview" src="" alt="Preview" style="height:90px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Sort Order</label>
              <input type="number" name="sort_order" id="banner_sort_order" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="banner_is_active" checked>
                <label class="form-check-label" for="banner_is_active">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="bannerSubmitBtn">
            <i class="ti ti-device-floppy me-1"></i><span id="bannerSubmitText">Save Banner</span>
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
  const table = $('#banners-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('admin.banners.index') }}',
    order: [[0, 'desc']],
    columns: [
      { data: 'id', name: 'id', width: '60' },
      { data: 'image', name: 'image', orderable: false, searchable: false },
      { data: 'title', name: 'title' },
      { data: 'placement', name: 'placement' },
      { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
      { data: 'sort_order', name: 'sort_order' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
    ]
  });

  const modalEl = document.getElementById('bannerModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('bannerForm');
  const storeUrl = @json(route('admin.banners.store'));

  function resetBannerForm() {
    form.reset();
    form.action = storeUrl;
    document.getElementById('bannerFormMethod').value = 'POST';
    document.getElementById('bannerModalTitle').textContent = 'Add Banner';
    document.getElementById('bannerModalSub').textContent = 'Create a new banner/hero slide.';
    document.getElementById('bannerSubmitText').textContent = 'Save Banner';
    document.getElementById('bannerImageRequired').style.display = '';
    document.getElementById('banner_is_active').checked = true;
    document.getElementById('banner_sort_order').value = 0;
    document.getElementById('bannerImagePreviewWrap').style.display = 'none';
    document.getElementById('bannerMobilePreviewWrap').style.display = 'none';
    document.getElementById('bannerImagePreview').src = '';
    document.getElementById('bannerMobilePreview').src = '';
    window.AdminAjax && window.AdminAjax.clearErrors(form);
  }

  function setPreview(inputId, imgId, wrapId, url) {
    const wrap = document.getElementById(wrapId);
    const img = document.getElementById(imgId);
    if (url) { img.src = url; wrap.style.display = ''; }
    else { img.src = ''; wrap.style.display = 'none'; }
  }

  document.getElementById('btnAddBanner')?.addEventListener('click', function () {
    resetBannerForm();
    modal.show();
  });

  document.getElementById('banner_image').addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    setPreview('banner_image', 'bannerImagePreview', 'bannerImagePreviewWrap', file ? URL.createObjectURL(file) : '');
  });
  document.getElementById('banner_mobile_image').addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    setPreview('banner_mobile_image', 'bannerMobilePreview', 'bannerMobilePreviewWrap', file ? URL.createObjectURL(file) : '');
  });

  $(document).on('click', '.js-edit-banner', async function () {
    const url = this.dataset.url;
    try {
      const data = await window.AdminAjax.request(url, { method: 'GET' });
      const b = data.banner;
      resetBannerForm();
      form.action = data.update_url;
      document.getElementById('bannerFormMethod').value = 'PUT';
      document.getElementById('bannerModalTitle').textContent = 'Edit Banner';
      document.getElementById('bannerModalSub').textContent = 'Update banner details and image.';
      document.getElementById('bannerSubmitText').textContent = 'Update Banner';
      document.getElementById('bannerImageRequired').style.display = 'none';

      document.getElementById('banner_title').value = b.title || '';
      document.getElementById('banner_subtitle').value = b.subtitle || '';
      document.getElementById('banner_description').value = b.description || '';
      document.getElementById('banner_button_text').value = b.button_text || '';
      document.getElementById('banner_button_link').value = b.button_link || '';
      document.getElementById('banner_placement').value = b.placement || 'home_hero';
      document.getElementById('banner_sort_order').value = b.sort_order ?? 0;
      document.getElementById('banner_is_active').checked = !!b.is_active;

      setPreview('banner_image', 'bannerImagePreview', 'bannerImagePreviewWrap', b.image || '');
      setPreview('banner_mobile_image', 'bannerMobilePreview', 'bannerMobilePreviewWrap', b.mobile_image || '');

      modal.show();
    } catch (err) {
      window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load banner.');
    }
  });

  form.addEventListener('ajax:success', function () {
    modal.hide();
    table.ajax.reload(null, false);
    resetBannerForm();
  });

  modalEl.addEventListener('hidden.bs.modal', function () {
    resetBannerForm();
  });
});
</script>
@endpush
