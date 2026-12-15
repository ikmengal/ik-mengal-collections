@extends('admin.layouts.master')
@section('title','Notifications')
@section('page-title','Notifications')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">All Notifications</h5>
      <small class="text-muted">Order and system notifications. Order notifications open the order page; general notifications open details.</small>
    </div>
    <div class="d-flex gap-2">
      <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm" disabled>
        <i class="ti ti-trash me-1"></i>Delete Selected
      </button>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="table border-top" id="notificationsTable" style="width:100%">
      <thead>
        <tr>
          <th width="40" class="text-center">
            <input type="checkbox" class="form-check-input" id="selectAllNotifications">
          </th>
          <th>Notification</th>
          <th>Customer</th>
          <th>Type</th>
          <th>Date</th>
          <th>Status</th>
          <th width="100">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Notification Detail Modal -->
<div class="modal fade" id="notificationDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Notification Detail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <small class="text-muted d-block">Message</small>
          <div id="ndMessage" class="fw-medium"></div>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <small class="text-muted d-block">Type</small>
            <div id="ndType"></div>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Date</small>
            <div id="ndDate"></div>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Customer</small>
            <div id="ndCustomer">-</div>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Order Total</small>
            <div id="ndTotal">-</div>
          </div>
          <div class="col-12">
            <small class="text-muted d-block">Read At</small>
            <div id="ndReadAt">-</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const tableEl = $('#notificationsTable');
  const bulkBtn = document.getElementById('bulkDeleteBtn');
  const selectAll = document.getElementById('selectAllNotifications');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  const table = tableEl.DataTable({
    processing: true,
    serverSide: true,
    ajax: '{{ route('admin.notifications.index') }}',
    order: [[4, 'desc']],
    columns: [
      { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center' },
      { data: 'message', name: 'data->message' },
      { data: 'customer', name: 'customer', orderable: false, searchable: false },
      { data: 'type', name: 'type', orderable: false, searchable: false },
      { data: 'created_at', name: 'created_at' },
      { data: 'status', name: 'status', orderable: false, searchable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  function selectedIds() {
    return Array.from(document.querySelectorAll('.row-select:checked')).map(el => el.value);
  }

  function syncBulkBtn() {
    const count = selectedIds().length;
    bulkBtn.disabled = count === 0;
    bulkBtn.innerHTML = '<i class="ti ti-trash me-1"></i>Delete Selected' + (count ? ' (' + count + ')' : '');
    const rows = document.querySelectorAll('.row-select');
    const checked = document.querySelectorAll('.row-select:checked');
    selectAll.checked = rows.length > 0 && rows.length === checked.length;
    selectAll.indeterminate = checked.length > 0 && rows.length !== checked.length;
  }

  selectAll.addEventListener('change', function () {
    document.querySelectorAll('.row-select').forEach(cb => cb.checked = selectAll.checked);
    syncBulkBtn();
  });

  document.addEventListener('change', function (e) {
    if (e.target.classList && e.target.classList.contains('row-select')) syncBulkBtn();
  });
  table.on('draw', function () { selectAll.checked = false; selectAll.indeterminate = false; syncBulkBtn(); });

  // View modal (normal notifications)
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-view-notification');
    if (!btn) return;
    const data = JSON.parse(btn.getAttribute('data-notification') || '{}');
    document.getElementById('ndMessage').textContent = data.message || '-';
    document.getElementById('ndType').textContent = data.type || '-';
    document.getElementById('ndDate').textContent = data.created_at || '-';
    document.getElementById('ndCustomer').textContent = data.customer_name || '-';
    document.getElementById('ndTotal').textContent = data.total ? ('PKR ' + Number(data.total).toLocaleString()) : '-';
    document.getElementById('ndReadAt').textContent = data.read_at || 'Unread';
    new bootstrap.Modal(document.getElementById('notificationDetailModal')).show();
  });

  async function deleteByIds(ids) {
    const isBulk = ids.length > 1;
    const url = isBulk ? '{{ route('admin.notifications.bulkDestroy') }}' : ('{{ url('admin/notifications') }}/' + ids[0]);
    const options = {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: isBulk ? JSON.stringify({ ids: ids }) : null
    };
    const res = await fetch(url, options);
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.message || 'Delete failed.');
    return json;
  }

  async function confirmAndDelete(ids) {
    const result = await Swal.fire({
      title: 'Delete notification' + (ids.length > 1 ? 's' : '') + '?',
      text: ids.length > 1 ? (ids.length + ' selected notifications will be deleted.') : 'This notification will be deleted.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete',
      confirmButtonColor: '#d33'
    });
    if (!result.isConfirmed) return;
    try {
      const json = await deleteByIds(ids);
      toastr.success(json.message || 'Deleted.');
      table.ajax.reload(null, false);
      selectAll.checked = false;
      selectAll.indeterminate = false;
      syncBulkBtn();
    } catch (err) {
      toastr.error(err.message || 'Delete failed.');
    }
  }

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-delete-notification');
    if (!btn) return;
    confirmAndDelete([btn.getAttribute('data-id')]);
  });

  bulkBtn.addEventListener('click', function () {
    const ids = selectedIds();
    if (!ids.length) return;
    confirmAndDelete(ids);
  });
});
</script>
@endpush
