@extends('admin.layouts.master')
@section('title','Roles')
@section('page-title','Roles')
@section('content')
    <div class="card mb-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card-header">
                    <h4 class="fw-bold pb-4 border-bottom"> Roles List </h4>
                    <p class="mt-2 mb-0">
                        A role provided access to predefined menus and features so that depending on <br /> assigned role an administrator can have access to what user needs.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4" id="rolesCardsRow">
        <div class="col-12">
            <div class="card">
                <div class="card-body py-5 text-center text-muted">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div> Loading roles...
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Role Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
            <div class="modal-content p-3 p-md-4">
                <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h3 class="role-title mb-2" id="roleModalTitle">Add New Role</h3>
                        <p class="text-muted">Set role permissions</p>
                    </div>

                    <div class="alert alert-danger d-none" id="roleFormErrors"></div>

                    <!-- Add role form -->
                    <form id="roleForm" class="pt-0" method="POST" action="{{ route('admin.roles.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="roleFormMethod" value="POST">

                        <span id="edit-content">
                            <div class="col-12 mb-4">
                                <label class="form-label" for="roleName">Role Name <span class="text-danger">*</span></label>
                                <input type="text" id="roleName" name="name" class="form-control" placeholder="Enter a role name" tabindex="-1" />
                            </div>

                            <div class="col-12">
                            <h5>Role Permissions</h5>
                                <!-- Permission table -->
                                    <div class="table-responsive">
                                        <table class="table table-flush-spacing">
                                            <tbody>
                                                <tr>
                                                <td class="text-nowrap fw-semibold">
                                                    Administrator Access
                                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system"></i>
                                                </td>
                                                <td>
                                                    <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="selectAllPermissions" />
                                                    <label class="form-check-label" for="selectAllPermissions">Select All</label>
                                                    </div>
                                                </td>
                                                </tr>
                                                @php
                                                    $grouped = $permissions->groupBy(function($p){
                                                        $parts = explode('.', $p->name);
                                                        return $parts[0] ?? 'general';
                                                    });

                                                @endphp
                                                @foreach ($grouped as $group => $perms)
                                                <tr>
                                                    <td class="text-nowrap fw-semibold text-capitalize">{{ str_replace(['-','_'], ' ', $group) }} Management</td>
                                                    <td>
                                                    <div class="d-flex flex-wrap">
                                                        @foreach ($perms as $perm)
                                                        @php
                                                            $parts = explode('.', $perm->name);
                                                            $label = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : $perm->name;
                                                        @endphp
                                                        <div class="form-check me-3 me-lg-5 mb-2 mt-1">
                                                            <input class="form-check-input role-permission-checkbox" name="permissions[]" value="{{ $perm->name }}" type="checkbox" id="perm-{{ $perm->id }}" />
                                                            <label class="form-check-label text-capitalize" for="perm-{{ $perm->id }}">{{ str_replace(['-','_','.'], ' ', $label) }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                <!-- Permission table -->
                            </div>
                        </span>

                        <div class="col-12 mt-4 action-btn">
                            <div class="demo-inline-spacing sub-btn">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1" id="roleSubmitBtn">Submit</button>
                            <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                            </div>
                        </div>
                    </form>
                    <!--/ Add role form -->
                </div>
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
                if (selectAll) selectAll.checked = false;
            }
            function setLoading(loading){
                submitBtn.disabled = loading;
                submitBtn.innerHTML = loading ? '<span class="spinner-border spinner-border-sm me-1"></span>Saving...' : 'Submit';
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
                if (selectAll) selectAll.checked = boxes.length > 0 && boxes.every(b=>b.checked);
            }
            selectAll?.addEventListener('change', function(){
                document.querySelectorAll('.role-permission-checkbox').forEach(cb=>cb.checked = selectAll.checked);
            });
            document.addEventListener('change', function(e){ if(e.target.classList?.contains('role-permission-checkbox')) syncSelectAll(); });

            function avatarHtml(user, index){
                const initials = escapeHtml(user.initials || 'U');
                const colors = ['primary','success','warning','info','danger','secondary'];
                const color = colors[index % colors.length];
                return `<li data-bs-toggle="tooltip" data-bs-placement="top" title="${escapeHtml(user.name || '')}" class="avatar avatar-sm pull-up" style="margin-left:${index?'-0.65rem':'0'}">
                    <span class="avatar-initial rounded-circle bg-label-${color}">${initials}</span>
                </li>`;
            }

            function roleCard(role){
                const users = Number(role.users_count || 0);
                const list = Array.isArray(role.users) ? role.users : [];
                const avatars = list.slice(0,5).map((u,i)=>avatarHtml(u,i)).join('');
                const more = users > list.length ? `<li class="avatar avatar-sm" style="margin-left:-0.65rem;"><span class="avatar-initial rounded-circle bg-label-secondary">+${users - list.length}</span></li>` : '';
                const editBtn = `<a href="javascript:void(0)" class="role-edit-modal js-edit-role" data-url="${escapeHtml(role.edit_url)}"><span>Edit Role</span></a>`;
                const deleteBtn = role.is_super ? '' : `<a href="javascript:void(0)" class="text-danger ms-2 js-delete-role" data-url="${escapeHtml(role.delete_url)}" title="Delete"><i class="ti ti-trash"></i></a>`;
                return `<div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-normal mb-0 text-body">Total ${users} user${users===1?'':'s'}</h6>
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">${avatars}${more}</ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-3">
                                <div class="role-heading">
                                    <h5 class="mb-1">${escapeHtml(role.name)}</h5>
                                    <div class="d-flex align-items-center gap-2">
                                        ${editBtn}
                                        ${deleteBtn}
                                    </div>
                                </div>
                                <a href="javascript:void(0);" class="text-muted js-edit-role" data-url="${escapeHtml(role.edit_url)}" aria-label="Edit role"><i class="ti ti-copy ti-md"></i></a>
                            </div>
                        </div>
                    </div>
                </div>`;
            }

            function addCard(){
                return `<div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card h-100">
                        <div class="row h-100 g-0">
                            <div class="col-5">
                                <div class="d-flex align-items-end h-100 justify-content-center">
                                    <img src="{{ asset('admin/assets/img/illustrations/add-new-role-illustration.png') }}" class="img-fluid" alt="Add Role" width="83" onerror="this.style.display='none'">
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="card-body text-sm-end text-center ps-sm-0">
                                    <button type="button" class="btn btn-primary mb-2 text-nowrap" id="openAddRoleModal">Add New Role</button>
                                    <p class="mb-0 small">Add role, if it doesn't exist</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            }

            async function loadRoles(){
                cardsRow.innerHTML = `<div class="col-12"><div class="card"><div class="card-body py-5 text-center text-muted"><div class="spinner-border spinner-border-sm me-2"></div> Loading roles...</div></div></div>`;
                try {
                    const res = await fetch(@json(route('admin.roles.index')) + '?cards=1', { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }});
                    const data = await res.json();
                    const roles = data.roles || [];
                    cardsRow.innerHTML = roles.map(roleCard).join('') + addCard();
                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => { try { new bootstrap.Tooltip(el); } catch(e){} });
                } catch (e) {
                    cardsRow.innerHTML = `<div class="col-12"><div class="alert alert-danger">Failed to load roles.</div></div>`;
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
                    e.preventDefault();
                    const doDelete = async () => {
                        try {
                            const fd = new FormData(); fd.append('_method','DELETE');
                            await window.AdminAjax.request(del.dataset.url, { method:'POST', body: fd });
                            window.AdminAjax.notify('success','Role deleted.');
                            loadRoles();
                        } catch(err){ window.AdminAjax?.notify('error', err?.data?.message || 'Delete failed.'); }
                    };
                    if (window.Swal) {
                        const r = await Swal.fire({title:'Delete role?', text:'This action cannot be undone.', icon:'warning', showCancelButton:true, confirmButtonText:'Yes, delete', confirmButtonColor:'#d33'});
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

