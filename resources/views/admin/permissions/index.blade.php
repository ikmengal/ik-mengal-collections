@extends('admin.layouts.master')
@section('title','Permissions')
@section('page-title','Permissions')
@section('content')
    <div class="card mb-4">
        <div class="card-header border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Permissions List</h5>
                    <p class="mb-0 text-muted small">Permissions grouped by module. Click a permission to edit, or use <strong>&times;</strong> to delete.</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 ms-md-auto">
                    <select id="permissionModuleFilter" class="form-select form-select-sm" style="min-width:220px;">
                        <option value="">All Modules</option>
                        @foreach(($modules ?? collect()) as $module)
                            <option value="{{ $module }}">{{ ucwords(str_replace(['-','_'], ' ', $module)) }} Management</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" id="openAddPermissionModal">
                        <i class="ti ti-plus me-1"></i>Add Permission
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
                <div class="card-datatable table-responsive">
            <table class="table border-top" id="permissions-table" style="width:100%">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Permissions</th>
                        <th>Assigned To</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Add/Edit Permission Modal -->
    <div class="modal fade" id="permissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3 p-md-5">
                <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h3 class="mb-2" id="permissionModalTitle">Add New Permission</h3>
                        <p class="text-muted" id="permissionModalSubtitle">Permissions you may use and assign to your users.</p>
                    </div>

                    <div class="alert alert-warning d-none" id="permissionEditWarning">
                        <div class="d-flex gap-2">
                            <i class="ti ti-alert-triangle mt-1"></i>
                            <div>Renaming an existing permission can affect system functionality.</div>
                        </div>
                    </div>
                    <div class="alert alert-danger d-none" id="permissionFormErrors"></div>

                    <form id="permissionForm" class="row" method="POST" action="{{ route('admin.permissions.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="permissionFormMethod" value="POST">

                        <div class="col-12 mb-3">
                            <label class="form-label" for="permissionName">Permission Name <span class="text-danger">*</span></label>
                            <input type="text" id="permissionName" name="name" class="form-control" placeholder="Permission Name" autofocus />
                            <div class="form-text">Base module name (example: <code>category</code>). Actions will be saved like <code>category.list</code>.</div>
                        </div>

                        <div class="col-12 mb-3" id="customPermissionWrap">
                            <label class="form-label" for="permissionCustom">Custom Permission <small class="text-muted">(If needed)</small></label>
                            <input type="text" id="permissionCustom" name="custom" class="form-control" placeholder="Custom action (e.g. approve)" />
                        </div>

                        <div class="col-12 mb-2" id="permissionActionsWrap">
                            <div class="border-top pt-3">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="all" id="checkAllPermissions"/>
                                                <label class="form-check-label" for="checkAllPermissions"><strong>All</strong></label>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-column gap-2">
                                            <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="view" id="perm_action_view" checked/>
                                            <label class="form-check-label" for="perm_action_view"><strong>View</strong></label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="list" id="perm_action_list"/>
                                                <label class="form-check-label" for="perm_action_list"><strong>List</strong></label>
                                            </div>
                                            <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="create" id="perm_action_create"/>
                                                <label class="form-check-label" for="perm_action_create"><strong>Create</strong></label>
                                            </div>
                                            <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="edit" id="perm_action_edit"/>
                                                <label class="form-check-label" for="perm_action_edit"><strong>Edit</strong></label>
                                            </div>
                                            <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="delete" id="perm_action_delete"/>
                                                <label class="form-check-label" for="perm_action_delete"><strong>Delete</strong></label>
                                            </div>
                                            <div class="form-check">
                                            <input class="form-check-input permission-action-checkbox" name="permissions[]" type="checkbox" value="status" id="perm_action_status"/>
                                                <label class="form-check-label" for="perm_action_status"><strong>Status</strong></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 action-btn">
                            <div class="demo-inline-spacing sub-btn">
                                <button type="submit" class="btn btn-primary me-sm-3 me-1" id="permissionSubmitBtn">Submit</button>
                                <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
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
            const subtitle = document.getElementById('permissionModalSubtitle');
            const methodInput = document.getElementById('permissionFormMethod');
            const nameInput = document.getElementById('permissionName');
            const customInput = document.getElementById('permissionCustom');
            const errorsBox = document.getElementById('permissionFormErrors');
            const warningBox = document.getElementById('permissionEditWarning');
            const submitBtn = document.getElementById('permissionSubmitBtn');
            const actionsWrap = document.getElementById('permissionActionsWrap');
            const customWrap = document.getElementById('customPermissionWrap');
            const checkAll = document.getElementById('checkAllPermissions');
            const storeUrl = @json(route('admin.permissions.store'));
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            function escapeHtml(str){ return String(str||'').replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[s])); }
            function actionCheckboxes(){ return Array.from(document.querySelectorAll('.permission-action-checkbox')); }
            function syncCheckAll(){
                const boxes = actionCheckboxes();
                if (checkAll) checkAll.checked = boxes.length > 0 && boxes.every(b => b.checked);
            }
            checkAll?.addEventListener('change', function(){ actionCheckboxes().forEach(cb => cb.checked = checkAll.checked); });
    document.getElementById('selectStandardCrud')?.addEventListener('click', function(){
        const standard = ['view','create','edit','delete'];
        actionCheckboxes().forEach(cb => { cb.checked = standard.includes(cb.value); });
        syncCheckAll();
    });
            document.addEventListener('change', function(e){ if(e.target.classList?.contains('permission-action-checkbox')) syncCheckAll(); });

            function clearForm(mode='add'){
                form.reset();
                methodInput.value='POST';
                form.action=storeUrl;
                title.textContent = mode === 'edit' ? 'Edit Permission' : 'Add New Permission';
                subtitle.textContent = mode === 'edit' ? 'Edit permission name carefully.' : 'Permissions you may use and assign to your users.';
                submitBtn.textContent = mode === 'edit' ? 'Update' : 'Submit';
                errorsBox.classList.add('d-none'); errorsBox.innerHTML='';
                warningBox.classList.add('d-none');
                actionsWrap.classList.toggle('d-none', mode === 'edit');
                customWrap.classList.toggle('d-none', mode === 'edit');
                if (mode === 'add') {
                    actionCheckboxes().forEach(cb => { cb.checked = cb.value === 'view'; });
                    if (checkAll) checkAll.checked = false;
                }
            }
            function setLoading(loading){
                submitBtn.disabled = loading;
                const label = methodInput.value === 'PUT' ? 'Update' : 'Submit';
                submitBtn.innerHTML = loading ? '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Loading...' : label;
            }
            function showErrors(err){
                const messages=[];
                const errs=err?.errors||{};
                Object.keys(errs).forEach(k => (errs[k]||[]).forEach(m=>messages.push(m)));
                if(!messages.length && err?.message) messages.push(err.message);
                errorsBox.innerHTML='<ul class="mb-0 ps-3">'+messages.map(m=>'<li>'+escapeHtml(m)+'</li>').join('')+'</ul>';
                errorsBox.classList.toggle('d-none', messages.length===0);
            }

            const table = $('#permissions-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.permissions.index')),
            data: function (d) {
                d.module = document.getElementById('permissionModuleFilter')?.value || '';
            }
        },
        columns: [
            { data: 'module', name: 'module' },
            { data: 'permissions', name: 'permissions', orderable:false, searchable:false },
            { data: 'assigned_to', name: 'assigned_to', orderable:false, searchable:false },
            { data: 'created_at', name: 'created_at' }
        ],
        order: [[0,'asc']]
    });

    document.getElementById('permissionModuleFilter')?.addEventListener('change', function () {
        table.ajax.reload();
    });

    document.getElementById('openAddPermissionModal').addEventListener('click', function(){ clearForm('add'); modal().show(); });

            document.addEventListener('click', async function(e){
                const del = e.target.closest('.js-delete-permission');
                if (del) {
                    e.preventDefault(); e.stopPropagation();
                    const name = del.dataset.name || 'this permission';
                    const result = await Swal.fire({ title: 'Delete permission?', text: '"' + name + '" will be deleted.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#d33' });
                    if (!result.isConfirmed) return;
                    try {
                        const res = await fetch(del.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: new URLSearchParams({ _method: 'DELETE' }) });
                        const json = await res.json().catch(() => ({}));
                        if (!res.ok) throw json;
                        window.AdminAjax?.notify('success', json.message || 'Permission deleted.');
                        table.ajax.reload(null, false);
                    } catch(err) { window.AdminAjax?.notify('error', err?.message || 'Delete failed.'); }
                    return;
                }

                const edit = e.target.closest('.js-edit-permission');
                if (edit) {
                    e.preventDefault();
                    clearForm('edit');
                    try {
                        const res = await fetch(edit.dataset.url, { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }});
                        const data = await res.json();
                        const p = data.permission;
                        nameInput.value = p.name || '';
                        form.action = p.update_url;
                        methodInput.value = 'PUT';
                        submitBtn.textContent = 'Update';
                        if ((p.roles_count || 0) > 0) {
                            warningBox.classList.remove('d-none');
                            warningBox.querySelector('div div').innerHTML = '<strong>Warning:</strong> This permission is assigned to ' + p.roles_count + ' role(s). Renaming it can affect system functionality and access checks.';
                        }
                        modal().show();
                    } catch(err){ window.AdminAjax?.notify('error','Failed to load permission.'); }
                }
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

