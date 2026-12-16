@extends('admin.layouts.master')
@section('title','Permissions')
@section('page-title','Permissions')
@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Permissions List</h5>
                <p class="mb-0 text-muted small">Permissions grouped by module. Click a permission to edit, or use <strong>&times;</strong> to delete.</p>
            </div>
            <button class="btn btn-primary" id="openAddPermissionModal">
                <i class="ti ti-plus me-1"></i>Add Permission
            </button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">Filters</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5 col-lg-4">
                    <label class="form-label">Module</label>
                    <select id="permissionModuleFilter" class="form-select select2">
                        <option value="">All Modules</option>
                        @foreach(($modules ?? collect()) as $module)
                            <option value="{{ $module }}">{{ ucwords(str_replace(['-','_'], ' ', $module)) }} Management</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 col-lg-2">
                    <button type="button" id="resetPermissionFilters" class="btn btn-label-secondary w-100">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-datatable table-responsive">
            <table class="table border-top data_table" id="permissions-table" style="width:100%">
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
        $(function(){
            const csrf = $('meta[name="csrf-token"]').attr('content');
            if ($.fn.select2) {
                $('.select2').each(function () {
                    const parent = $(this).closest('.modal').length ? $(this).closest('.modal') : $(this).parent();
                    $(this).select2({ width: '100%', dropdownParent: parent });
                });
            }

            const modalEl = document.getElementById('permissionModal');
            const modal = () => bootstrap.Modal.getOrCreateInstance(modalEl);
            const storeUrl = @json(route('admin.permissions.store'));

            function actionCheckboxes(){ return $('.permission-action-checkbox').toArray(); }
            function syncCheckAll(){
                const boxes = actionCheckboxes();
                $('#checkAllPermissions').prop('checked', boxes.length > 0 && boxes.every(b => b.checked));
            }
            $('#checkAllPermissions').on('change', function(){ $('.permission-action-checkbox').prop('checked', this.checked); });
            $(document).on('change', '.permission-action-checkbox', function(){ syncCheckAll(); });

            function clearForm(mode='add'){
                $('#permissionForm')[0].reset();
                $('#permissionFormMethod').val('POST');
                $('#permissionForm').attr('action', storeUrl);
                $('#permissionModalTitle').text(mode === 'edit' ? 'Edit Permission' : 'Add New Permission');
                $('#permissionModalSubtitle').text(mode === 'edit' ? 'Edit permission name carefully.' : 'Permissions you may use and assign to your users.');
                $('#permissionSubmitBtn').text(mode === 'edit' ? 'Update' : 'Submit');
                $('#permissionFormErrors').addClass('d-none').html('');
                $('#permissionEditWarning').addClass('d-none');
                $('#permissionActionsWrap, #customPermissionWrap').toggleClass('d-none', mode === 'edit');
                if (mode === 'add') {
                    $('.permission-action-checkbox').each(function(){ $(this).prop('checked', $(this).val() === 'view'); });
                    $('#checkAllPermissions').prop('checked', false);
                }
            }
            function setLoading(loading){
                const label = $('#permissionFormMethod').val() === 'PUT' ? 'Update' : 'Submit';
                $('#permissionSubmitBtn').prop('disabled', loading).html(loading ? '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Loading...' : label);
            }
            function showErrors(err){
                const messages=[]; const errs=err?.errors||{};
                Object.keys(errs).forEach(k => (errs[k]||[]).forEach(m=>messages.push(m)));
                if(!messages.length && err?.message) messages.push(err.message);
                $('#permissionFormErrors').html('<ul class="mb-0 ps-3">'+messages.map(m=>'<li>'+m+'</li>').join('')+'</ul>').toggleClass('d-none', messages.length===0);
            }

            const table = $('#permissions-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.permissions.index')),
                    data: function (d) { d.module = $('#permissionModuleFilter').val(); }
                },
                columns: [
                    { data: 'module', name: 'module' },
                    { data: 'permissions', name: 'permissions', orderable:false, searchable:false },
                    { data: 'assigned_to', name: 'assigned_to', orderable:false, searchable:false },
                    { data: 'created_at', name: 'created_at' }
                ],
                order: [[0,'asc']]
            });

            $('#permissionModuleFilter').on('change', function () { table.ajax.reload(); });
            $('#resetPermissionFilters').on('click', function () { $('#permissionModuleFilter').val('').trigger('change'); table.ajax.reload(); });
            $('#openAddPermissionModal').on('click', function(){ clearForm('add'); modal().show(); });

            $(document).on('click', '.js-edit-permission', function(e){
                e.preventDefault();
                const url = $(this).data('url');
                clearForm('edit');
                $.ajax({
                    url:url, method:'GET', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},
                    success:function(data){
                        const p = data.permission || {};
                        $('#permissionName').val(p.name || '');
                        $('#permissionForm').attr('action', p.update_url);
                        $('#permissionFormMethod').val('PUT');
                        $('#permissionSubmitBtn').text('Update');
                        if ((p.roles_count || 0) > 0) {
                            $('#permissionEditWarning').removeClass('d-none').find('div div').html('<strong>Warning:</strong> This permission is assigned to ' + p.roles_count + ' role(s). Renaming it can affect system functionality and access checks.');
                        }
                        modal().show();
                    },
                    error:function(){ window.AdminAjax?.notify('error','Failed to load permission.'); }
                });
            });

            $('#permissionForm').on('submit', function(e){
                e.preventDefault();
                $('#permissionFormErrors').addClass('d-none').html('');
                setLoading(true);
                const fd = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'), method:'POST', data:fd, processData:false, contentType:false,
                    success:function(data){ window.AdminAjax.notify('success', data.message || 'Saved.'); modal().hide(); table.ajax.reload(null,false); },
                    error:function(xhr){ if(xhr.status===422) showErrors(xhr.responseJSON||{}); else window.AdminAjax?.notify('error', xhr.responseJSON?.message || 'Save failed.'); },
                    complete:function(){ setLoading(false); }
                });
            });
        });
    </script>
@endpush

