@extends('admin.layouts.master')
@section('title','Testimonials')
@section('page-title','Testimonials')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">Testimonials</h5>
      <small class="text-muted">Manage customer reviews shown on the website.</small>
    </div>
    @can('testimonials.create')
      <button type="button" class="btn btn-primary" id="btnAddTestimonial">
        <i class="ti ti-plus me-1"></i>Add Testimonial
      </button>
    @endcan
  </div>
  <div class="card-datatable table-responsive">
    <table id="testimonials-table" class="table align-middle w-100">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Location</th>
          <th>Rating</th>
          <th>Status</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="testimonialModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="testimonialModalTitle">Add Testimonial</h5>
          <small class="text-muted" id="testimonialModalSub">Add a customer testimonial.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="testimonialForm" data-reload-table="1">
        @csrf
        <input type="hidden" name="_method" id="testimonialFormMethod" value="POST">
        <div class="modal-body">
          <div class="alert alert-danger js-form-errors d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Customer Name <span class="text-danger">*</span></label>
              <input name="name" id="t_name" class="form-control" required placeholder="Customer name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Location</label>
              <input name="location" id="t_location" class="form-control" placeholder="City / Country">
            </div>
            <div class="col-12">
              <label class="form-label">Quote <span class="text-danger">*</span></label>
              <textarea name="quote" id="t_quote" class="form-control" rows="4" required placeholder="Customer review..."></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Rating (1-5)</label>
              <select name="rating" id="t_rating" class="form-select">
                @for($r=5;$r>=1;$r--)
                  <option value="{{ $r }}">{{ $r }} Star{{ $r>1?'s':'' }}</option>
                @endfor
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Sort Order</label>
              <input type="number" name="sort_order" id="t_sort_order" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Avatar (optional)</label>
              <input type="file" name="avatar" id="t_avatar" class="form-control" accept="image/*">
              <div class="mt-2" id="tAvatarPreviewWrap" style="display:none;">
                <img id="tAvatarPreview" src="" alt="Avatar" style="height:64px;width:64px;object-fit:cover;border-radius:50%;border:1px solid #e9ecef;">
              </div>
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="t_is_active" checked>
                <label class="form-check-label" for="t_is_active">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i><span id="testimonialSubmitText">Save Testimonial</span></button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  const table = $('#testimonials-table').DataTable({
    processing: true, serverSide: true, ajax: '{{ route('admin.testimonials.index') }}', order: [[0,'desc']],
    columns: [
      { data:'id', name:'id', width:'60' },
      { data:'name', name:'name' },
      { data:'location', name:'location' },
      { data:'rating', name:'rating' },
      { data:'is_active', name:'is_active', orderable:false, searchable:false },
      { data:'actions', name:'actions', orderable:false, searchable:false, className:'text-end' }
    ]
  });

  const modalEl = document.getElementById('testimonialModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('testimonialForm');
  const storeUrl = @json(route('admin.testimonials.store'));

  function resetForm() {
    form.reset(); form.action = storeUrl;
    document.getElementById('testimonialFormMethod').value = 'POST';
    document.getElementById('testimonialModalTitle').textContent = 'Add Testimonial';
    document.getElementById('testimonialModalSub').textContent = 'Add a customer testimonial.';
    document.getElementById('testimonialSubmitText').textContent = 'Save Testimonial';
    document.getElementById('t_is_active').checked = true;
    document.getElementById('t_rating').value = '5';
    document.getElementById('t_sort_order').value = 0;
    document.getElementById('tAvatarPreviewWrap').style.display = 'none';
    document.getElementById('tAvatarPreview').src = '';
    window.AdminAjax && window.AdminAjax.clearErrors(form);
  }
  function setAvatar(url){ const w=document.getElementById('tAvatarPreviewWrap'), i=document.getElementById('tAvatarPreview'); if(url){i.src=url; w.style.display='';} else {i.src=''; w.style.display='none';} }

  document.getElementById('btnAddTestimonial')?.addEventListener('click', function(){ resetForm(); modal.show(); });
  document.getElementById('t_avatar').addEventListener('change', function(e){ const f=e.target.files&&e.target.files[0]; setAvatar(f?URL.createObjectURL(f):''); });

  $(document).on('click', '.js-edit-testimonial', async function(){
    try {
      const data = await window.AdminAjax.request(this.dataset.url, { method:'GET' });
      const t = data.testimonial;
      resetForm();
      form.action = data.update_url;
      document.getElementById('testimonialFormMethod').value = 'PUT';
      document.getElementById('testimonialModalTitle').textContent = 'Edit Testimonial';
      document.getElementById('testimonialModalSub').textContent = 'Update testimonial details.';
      document.getElementById('testimonialSubmitText').textContent = 'Update Testimonial';
      document.getElementById('t_name').value = t.name || '';
      document.getElementById('t_location').value = t.location || '';
      document.getElementById('t_quote').value = t.quote || '';
      document.getElementById('t_rating').value = String(t.rating ?? 5);
      document.getElementById('t_sort_order').value = t.sort_order ?? 0;
      document.getElementById('t_is_active').checked = !!t.is_active;
      setAvatar(t.avatar || '');
      modal.show();
    } catch(err) { window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load testimonial.'); }
  });

  form.addEventListener('ajax:success', function(){ modal.hide(); table.ajax.reload(null,false); resetForm(); });
  modalEl.addEventListener('hidden.bs.modal', resetForm);
});
</script>
@endpush
