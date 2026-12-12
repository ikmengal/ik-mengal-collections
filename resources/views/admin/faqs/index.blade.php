@extends('admin.layouts.master')
@section('title','FAQs')
@section('page-title','FAQs')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">FAQs</h5>
      <small class="text-muted">Manage frequently asked questions shown on the website.</small>
    </div>
    @can('faqs.create')
      <button type="button" class="btn btn-primary" id="btnAddFaq">
        <i class="ti ti-plus me-1"></i>Add FAQ
      </button>
    @endcan
  </div>
  <div class="card-datatable table-responsive">
    <table id="faqs-table" class="table align-middle w-100">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Question</th>
          <th>Sort</th>
          <th>Status</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="faqModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="faqModalTitle">Add FAQ</h5>
          <small class="text-muted" id="faqModalSub">Create a new frequently asked question.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.faqs.store') }}" class="js-ajax-form" id="faqForm" data-reload-table="1">
        @csrf
        <input type="hidden" name="_method" id="faqFormMethod" value="POST">
        <div class="modal-body">
          <div class="alert alert-danger js-form-errors d-none"></div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Question <span class="text-danger">*</span></label>
              <input name="question" id="faq_question" class="form-control" required placeholder="Enter question">
            </div>
            <div class="col-12">
              <label class="form-label">Answer <span class="text-danger">*</span></label>
              <textarea name="answer" id="faq_answer" class="form-control" rows="5" required placeholder="Enter answer"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label">Sort Order</label>
              <input type="number" name="sort_order" id="faq_sort_order" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="faq_is_active" checked>
                <label class="form-check-label" for="faq_is_active">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i><span id="faqSubmitText">Save FAQ</span></button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  const table = $('#faqs-table').DataTable({
    processing: true, serverSide: true, ajax: '{{ route('admin.faqs.index') }}', order: [[0,'desc']],
    columns: [
      { data:'id', name:'id', width:'60' },
      { data:'question', name:'question' },
      { data:'sort_order', name:'sort_order', width:'90' },
      { data:'is_active', name:'is_active', orderable:false, searchable:false, width:'100' },
      { data:'actions', name:'actions', orderable:false, searchable:false, className:'text-end', width:'100' }
    ]
  });

  const modalEl = document.getElementById('faqModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('faqForm');
  const storeUrl = @json(route('admin.faqs.store'));

  function resetForm() {
    form.reset(); form.action = storeUrl;
    document.getElementById('faqFormMethod').value = 'POST';
    document.getElementById('faqModalTitle').textContent = 'Add FAQ';
    document.getElementById('faqModalSub').textContent = 'Create a new frequently asked question.';
    document.getElementById('faqSubmitText').textContent = 'Save FAQ';
    document.getElementById('faq_is_active').checked = true;
    document.getElementById('faq_sort_order').value = 0;
    window.AdminAjax && window.AdminAjax.clearErrors(form);
  }

  document.getElementById('btnAddFaq')?.addEventListener('click', function(){ resetForm(); modal.show(); });

  $(document).on('click', '.js-edit-faq', async function(){
    try {
      const data = await window.AdminAjax.request(this.dataset.url, { method:'GET' });
      const f = data.faq;
      resetForm();
      form.action = data.update_url;
      document.getElementById('faqFormMethod').value = 'PUT';
      document.getElementById('faqModalTitle').textContent = 'Edit FAQ';
      document.getElementById('faqModalSub').textContent = 'Update FAQ details.';
      document.getElementById('faqSubmitText').textContent = 'Update FAQ';
      document.getElementById('faq_question').value = f.question || '';
      document.getElementById('faq_answer').value = f.answer || '';
      document.getElementById('faq_sort_order').value = f.sort_order ?? 0;
      document.getElementById('faq_is_active').checked = !!f.is_active;
      modal.show();
    } catch(err) { window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load FAQ.'); }
  });

  form.addEventListener('ajax:success', function(){ modal.hide(); table.ajax.reload(null,false); resetForm(); });
  modalEl.addEventListener('hidden.bs.modal', resetForm);
});
</script>
@endpush
