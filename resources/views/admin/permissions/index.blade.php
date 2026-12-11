@extends('admin.layouts.master')
@section('title','Permissions')
@section('page-title','Permissions')
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:0;">
    <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-1">Permissions List</h5>
            <div class="text-muted small">Manage permissions and assign them to roles.</div>
        </div>
        <button class="btn btn-brand" id="openAddPermissionModal">Add Permission</button>
    </div>
    <div class="card-datatable table-responsive">
        <table class="table align-middle" id="permissions-table" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Assigned To</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Permission Modal -->
<div class="modal fade" id="permissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:0;">
      <div class="modal-header">
        <div>
            <h5 class="modal-title" id="permissionModalTitle">Add Permission</h5>
            <div class="text-muted small">Create or update a permission name.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="permissionForm" method="POST" action="{{ route('admin.permissions.store') }}">
        @csrf
        <input type="hidden" name="_method" id="permissionFormMethod" value="POST">
        <div class="modal-body">
            <div class="alert alert-danger rounded-0 d-none" id="permissionFormErrors"></div>
            <div class="mb-3">
                <label class="form-label">Permission Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="permissionName" class="form-control rounded-0" placeholder="e.g. products.view" required>
                <div class="form-text">Use a clear name like <code>module.action</code>.</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary rounded-0" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-brand" id="permissionSubmitBtn">Save Permission</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const modalEl = document.getElementById('permissionModal');
    const modal = () => bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('permissionForm');
    const title = document.getElementById('permissionModalTitle');
    const methodInput = document.getElementById('permissionFormMethod');
    const nameInput = document.getElementById('permissionName');
    const errorsBox = document.getElementById('permissionFormErrors');
    const submitBtn = document.getElementById('permissionSubmitBtn');
    const storeUrl = @json(route('admin.permissions.store'));

    function escapeHtml(str){ return String(str||'').replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[s])); }
    function clearForm(){ form.reset(); methodInput.value='POST'; form.action=storeUrl; title.textContent='Add Permission'; errorsBox.classList.add('d-none'); errorsBox.innerHTML=''; }
    function setLoading(loading){ submitBtn.disabled=loading; submitBtn.innerHTML = loading ? '<span class="spinner-border spinner-border-sm me-1"></span>Saving...' : 'Save Permission'; }
    function showErrors(err){ const messages=[]; const errs=err?.errors||{}; Object.keys(errs).forEach(k => (errs[k]||[]).forEach(m=>messages.push(m))); if(!messages.length && err?.message) messages.push(err.message); errorsBox.innerHTML='<ul class="mb-0 ps-3">'+messages.map(m=>'<li>'+escapeHtml(m)+'</li>').join('')+'</ul>'; errorsBox.classList.toggle('d-none', messages.length===0); }

    const table = $('#permissions-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: @json(route('admin.permissions.index')),
        columns: [
            {data:'id', name:'id', width:'70px'},
            {data:'name', name:'name'},
            {data:'assigned_to', name:'assigned_to', orderable:false, searchable:false},
            {data:'created_at', name:'created_at'},
            {data:'actions', name:'actions', orderable:false, searchable:false}
        ],
        order: [[1,'asc']]
    });

    document.getElementById('openAddPermissionModal').addEventListener('click', function(){ clearForm(); modal().show(); });

    document.addEventListener('click', async function(e){
        const edit = e.target.closest('.js-edit-permission');
        if (!edit) return;
        clearForm(); title.textContent='Edit Permission';
        try {
            const res = await fetch(edit.dataset.url, { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }});
            const data = await res.json();
            const p = data.permission;
            nameInput.value = p.name || '';
            form.action = p.update_url;
            methodInput.value = 'PUT';
            modal().show();
        } catch(err){ window.AdminAjax?.notify('error','Failed to load permission.'); }
    });

    form.addEventListener('submit', async function(e){
        e.preventDefault();
        errorsBox.classList.add('d-none'); errorsBox.innerHTML=''; setLoading(true);
        try {
            const fd = new FormData(form);
            const data = await window.AdminAjax.request(form.action, { method:'POST', body: fd });
            window.AdminAjax.notify('success', data.message || 'Saved.');
            modal().hide();
            table.ajax.reload(null,false);
        } catch(err){
            if (err.status === 422) showErrors(err.data || {});
            else window.AdminAjax?.notify('error', err?.data?.message || 'Save failed.');
        } finally { setLoading(false); }
    });
})();
</script>
@endpush
