@extends('admin.layouts.master')
@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">Users</h5>
      <small class="text-muted">Manage admin users, roles, and access.</small>
    </div>
    <button type="button" class="btn btn-primary" id="btnAddUser">
      <i class="ti ti-plus me-1"></i>Add User
    </button>
  </div>
  <div class="card-datatable table-responsive">
    <table class="table align-middle w-100" id="users-table">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Roles</th>
          <th>Admin</th>
          <th>Created</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="userModalTitle">Add User</h5>
          <small class="text-muted" id="userModalSub">Create a new admin user and assign roles.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.users.store') }}" class="js-ajax-form" id="userForm" data-reload-table="1">
        @csrf
        <input type="hidden" name="_method" id="userFormMethod" value="POST">
        <div class="modal-body">
          <div class="alert alert-danger js-form-errors d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name <span class="text-danger">*</span></label>
              <input name="name" id="user_name" class="form-control" required placeholder="Full name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" id="user_email" class="form-control" required placeholder="email@example.com">
            </div>
            <div class="col-md-6">
              <label class="form-label">Password <span class="text-danger" id="passwordRequired">*</span></label>
              <input type="password" name="password" id="user_password" class="form-control" placeholder="Password">
              <small class="text-muted" id="passwordHelp">Minimum 8 characters recommended.</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="password_confirmation" id="user_password_confirmation" class="form-control" placeholder="Confirm password">
            </div>

            <div class="col-12">
              <div class="border rounded p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                  <div>
                    <div class="fw-semibold">Access</div>
                    <small class="text-muted">Admin users should have Super Admin role (all permissions).</small>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input type="hidden" name="is_admin" value="0">
                    <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="user_is_admin">
                    <label class="form-check-label" for="user_is_admin">Admin access</label>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0">Roles</label>
                <button type="button" class="btn btn-sm btn-label-secondary" id="btnSelectAllRoles">Select all</button>
              </div>
              <div class="row g-2">
                @foreach($roles as $role)
                  <div class="col-md-4 col-sm-6">
                    <div class="form-check">
                      <input class="form-check-input user-role-checkbox" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}" data-role-name="{{ $role->name }}">
                      <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
                    </div>
                  </div>
                @endforeach
              </div>
              <small class="text-muted d-block mt-2">Tip: “Super Admin” gets full access to all admin modules.</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i><span id="userSubmitText">Save User</span></button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  const table = $('#users-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('admin.users.index') }}',
    order: [[0, 'desc']],
    columns: [
      { data: 'id', name: 'id', width: '60' },
      { data: 'name', name: 'name' },
      { data: 'email', name: 'email' },
      { data: 'roles_list', name: 'roles.name', orderable: false, searchable: false },
      { data: 'is_admin', name: 'is_admin', width: '80' },
      { data: 'created_at', name: 'created_at' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
    ]
  });

  const modalEl = document.getElementById('userModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('userForm');
  const storeUrl = @json(route('admin.users.store'));

  function resetUserForm() {
    form.reset();
    form.action = storeUrl;
    document.getElementById('userFormMethod').value = 'POST';
    document.getElementById('userModalTitle').textContent = 'Add User';
    document.getElementById('userModalSub').textContent = 'Create a new admin user and assign roles.';
    document.getElementById('userSubmitText').textContent = 'Save User';
    document.getElementById('passwordRequired').style.display = '';
    document.getElementById('passwordHelp').textContent = 'Minimum 8 characters recommended.';
    document.getElementById('user_password').required = true;
    document.getElementById('user_password').value = '';
    document.getElementById('user_password_confirmation').value = '';
    document.querySelectorAll('.user-role-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('user_is_admin').checked = false;
    window.AdminAjax && window.AdminAjax.clearErrors(form);
  }

  function setRoles(roleNames) {
    const set = new Set(roleNames || []);
    document.querySelectorAll('.user-role-checkbox').forEach(cb => {
      cb.checked = set.has(cb.value);
    });
  }

  document.getElementById('btnAddUser').addEventListener('click', function () {
    resetUserForm();
    modal.show();
  });

  document.getElementById('btnSelectAllRoles').addEventListener('click', function () {
    const boxes = document.querySelectorAll('.user-role-checkbox');
    const allChecked = Array.from(boxes).length > 0 && Array.from(boxes).every(cb => cb.checked);
    boxes.forEach(cb => cb.checked = !allChecked);
    this.textContent = allChecked ? 'Select all' : 'Unselect all';
  });

  document.getElementById('user_is_admin').addEventListener('change', function () {
    if (this.checked) {
      // Admin users: select all roles/permissions access (Super Admin included)
      document.querySelectorAll('.user-role-checkbox').forEach(cb => { cb.checked = true; });
      document.getElementById('btnSelectAllRoles').textContent = 'Unselect all';
    }
  });

  $(document).on('click', '.js-edit-user', async function () {
    try {
      const data = await window.AdminAjax.request(this.dataset.url, { method: 'GET' });
      const u = data.user;
      resetUserForm();
      form.action = data.update_url;
      document.getElementById('userFormMethod').value = 'PUT';
      document.getElementById('userModalTitle').textContent = 'Edit User';
      document.getElementById('userModalSub').textContent = 'Update user details and role assignments.';
      document.getElementById('userSubmitText').textContent = 'Update User';
      document.getElementById('passwordRequired').style.display = 'none';
      document.getElementById('passwordHelp').textContent = 'Leave blank to keep current password.';
      document.getElementById('user_password').required = false;

      document.getElementById('user_name').value = u.name || '';
      document.getElementById('user_email').value = u.email || '';
      document.getElementById('user_is_admin').checked = !!u.is_admin;
      setRoles(u.roles || []);
      modal.show();
    } catch (err) {
      window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load user.');
    }
  });

  form.addEventListener('ajax:success', function () {
    modal.hide();
    table.ajax.reload(null, false);
    resetUserForm();
  });

  modalEl.addEventListener('hidden.bs.modal', resetUserForm);
});
</script>
@endpush
