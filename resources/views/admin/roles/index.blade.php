@extends('admin.layouts.master')
@section('title','Roles')
@section('page-title','Roles')
@section('content')
<div class="row g-4" id="rolesCardsRow">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:0;"><div class="card-body py-5 text-center text-muted">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div> Loading roles...
        </div></div>
    </div>
</div>

<!-- Add/Edit Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:0;">
      <div class="modal-header">
        <div>
            <h5 class="modal-title" id="roleModalTitle">Add New Role</h5>
            <div class="text-muted small">Set role name and permissions</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="roleForm" method="POST" action="{{ route('admin.roles.store') }}">
        @csrf
        <input type="hidden" name="_method" id="roleFormMethod" value="POST">
        <div class="modal-body" style="max-height:65vh;overflow-y:auto;">
            <div class="alert alert-danger rounded-0 d-none" id="roleFormErrors"></div>
            <div class="mb-4">
                <label class="form-label">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="roleName" class="form-control rounded-0" placeholder="Enter role name" required>
            </div>
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Role Permissions</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllPermissions">
                        <label class="form-check-label" for="selectAllPermissions">Select All</label>
                    </div>
                </div>
                <div class="table-responsive border">
                    <table class="table table-sm mb-0 align-middle">
                        <tbody>
                            @php
                                $grouped = $permissions->groupBy(function($p){
                                    $parts = explode('.', $p->name);
                                    return $parts[0] ?? 'general';
                                });
                            @endphp
                            @foreach($grouped as $group => $perms)
                                <tr>
                                    <td class="fw-semibold text-capitalize" style="width:180px;">{{ str_replace(['-','_'], ' ', $group) }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-3 py-1">
                                            @foreach($perms as $perm)
                                                <div class="form-check me-2">
                                                    <input class="form-check-input role-permission-checkbox" type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm-{{ $perm->id }}">
                                                    <label class="form-check-label" for="perm-{{ $perm->id }}">{{ $perm->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary rounded-0" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="roleSubmitBtn">Save Role</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const cardsRow = document.getElementById('rolesCardsRow');
    const modalEl = document.getElementById('roleModal');
    const modal = () => bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('roleForm');
    const title = document.getElementById('roleModalTitle');
    const methodInput = document.getElementById('roleFormMethod');
    const nameInput = document.getElementById('roleName');
    const errorsBox = document.getElementById('roleFormErrors');
    const submitBtn = document.getElementById('roleSubmitBtn');
    const selectAll = document.getElementById('selectAllPermissions');
    const storeUrl = @json(route('admin.roles.store'));

    function escapeHtml(str){ return String(str||'').replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[s])); }
    function clearForm(){
        form.reset();
        methodInput.value = 'POST';
        form.action = storeUrl;
        title.textContent = 'Add New Role';
        errorsBox.classList.add('d-none'); errorsBox.innerHTML='';
        document.querySelectorAll('.role-permission-checkbox').forEach(cb=>cb.checked=false);
        selectAll.checked = false;
    }
    function setLoading(loading){
        submitBtn.disabled = loading;
        submitBtn.innerHTML = loading ? '<span class="spinner-border spinner-border-sm me-1"></span>Saving...' : 'Save Role';
    }
    function showErrors(err){
        const messages = [];
        const errs = err?.errors || {};
        Object.keys(errs).forEach(k => (errs[k]||[]).forEach(m=>messages.push(m)));
        if (!messages.length && err?.message) messages.push(err.message);
        errorsBox.innerHTML = '<ul class="mb-0 ps-3">'+messages.map(m=>'<li>'+escapeHtml(m)+'</li>').join('')+'</ul>';
        errorsBox.classList.toggle('d-none', messages.length===0);
    }
    function syncSelectAll(){
        const boxes = Array.from(document.querySelectorAll('.role-permission-checkbox'));
        selectAll.checked = boxes.length > 0 && boxes.every(b=>b.checked);
    }
    selectAll?.addEventListener('change', function(){
        document.querySelectorAll('.role-permission-checkbox').forEach(cb=>cb.checked = selectAll.checked);
    });
    document.addEventListener('change', function(e){ if(e.target.classList?.contains('role-permission-checkbox')) syncSelectAll(); });

    function roleCard(role){
        const users = Number(role.users_count || 0);
        const avatarStack = Array.from({length: Math.min(users,4)}).map((_,i)=>`<span class="avatar avatar-sm rounded-circle bg-label-secondary d-inline-flex align-items-center justify-content-center border" style="width:34px;height:34px;margin-left:${i?'-10px':'0'};font-size:11px;">U</span>`).join('');
        const more = users > 4 ? `<span class="small text-muted ms-2">+${users-4}</span>` : '';
        const editBtn = `<a href="javascript:void(0)" class="text-primary js-edit-role" data-url="${escapeHtml(role.edit_url)}">Edit Role</a>`;
        const deleteBtn = role.is_super ? '' : `<a href="javascript:void(0)" class="text-danger js-delete-role ms-3" data-url="${escapeHtml(role.delete_url)}">Delete</a>`;
        return `<div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:0;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="text-muted small">Total ${users} user${users===1?'':'s'}</div>
                        <div class="d-flex align-items-center">${avatarStack}${more}</div>
                    </div>
                    <h5 class="mb-2" style="font-weight:700;color:#2f2a25;">${escapeHtml(role.name)}</h5>
                    <div class="text-muted small mb-3">${role.permissions_count} permission(s)</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>${editBtn}${deleteBtn}</div>
                        <span class="text-muted"><i class="ti ti-shield"></i></span>
                    </div>
                </div>
            </div>
        </div>`;
    }

    function addCard(){
        return `<div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:0;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="mb-2"><img src="{{ asset('admin/assets/img/illustrations/add-new-role-illustration.png') }}" alt="" style="max-height:90px;object-fit:contain" onerror="this.style.display='none'"></div>
                        <h5 class="mb-1">Add New Role</h5>
                        <p class="text-muted small mb-0">Add role, if it doesn't exist.</p>
                    </div>
                    <button class="btn btn-brand" id="openAddRoleModal">Add Role</button>
                </div>
            </div>
        </div>`;
    }

    async function loadRoles(){
        cardsRow.innerHTML = `<div class="col-12"><div class="card border-0 shadow-sm" style="border-radius:0;"><div class="card-body py-5 text-center text-muted"><div class="spinner-border spinner-border-sm me-2"></div> Loading roles...</div></div></div>`;
        try {
            const res = await fetch(@json(route('admin.roles.index')) + '?cards=1', { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }});
            const data = await res.json();
            const roles = data.roles || [];
            cardsRow.innerHTML = roles.map(roleCard).join('') + addCard();
        } catch (e) {
            cardsRow.innerHTML = `<div class="col-12"><div class="alert alert-danger rounded-0">Failed to load roles.</div></div>`;
        }
    }

    document.addEventListener('click', async function(e){
        if (e.target.closest('#openAddRoleModal')) {
            clearForm(); modal().show(); return;
        }
        const edit = e.target.closest('.js-edit-role');
        if (edit) {
            clearForm();
            title.textContent = 'Edit Role';
            try {
                const res = await fetch(edit.dataset.url, { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }});
                const data = await res.json();
                const role = data.role;
                nameInput.value = role.name || '';
                form.action = role.update_url;
                methodInput.value = 'PUT';
                const perms = role.permissions || [];
                document.querySelectorAll('.role-permission-checkbox').forEach(cb => { cb.checked = perms.includes(cb.value); });
                syncSelectAll();
                modal().show();
            } catch(err){ window.AdminAjax?.notify('error','Failed to load role.'); }
            return;
        }
        const del = e.target.closest('.js-delete-role');
        if (del) {
            const doDelete = async () => {
                try {
                    const fd = new FormData(); fd.append('_method','DELETE');
                    await window.AdminAjax.request(del.dataset.url, { method:'POST', body: fd });
                    window.AdminAjax.notify('success','Role deleted.');
                    loadRoles();
                } catch(err){ window.AdminAjax?.notify('error', err?.data?.message || 'Delete failed.'); }
            };
            if (window.Swal) {
                const r = await Swal.fire({title:'Are you sure?', text:'Delete this role?', icon:'warning', showCancelButton:true, confirmButtonText:'Yes'});
                if (r.isConfirmed) doDelete();
            } else if (confirm('Delete this role?')) doDelete();
        }
    });

    form.addEventListener('submit', async function(e){
        e.preventDefault();
        errorsBox.classList.add('d-none'); errorsBox.innerHTML='';
        setLoading(true);
        try {
            const fd = new FormData(form);
            const data = await window.AdminAjax.request(form.action, { method:'POST', body: fd });
            window.AdminAjax.notify('success', data.message || 'Saved.');
            modal().hide();
            loadRoles();
        } catch(err) {
            if (err.status === 422) showErrors(err.data || {});
            else window.AdminAjax?.notify('error', err?.data?.message || 'Save failed.');
        } finally { setLoading(false); }
    });

    loadRoles();
})();
</script>
@endpush
