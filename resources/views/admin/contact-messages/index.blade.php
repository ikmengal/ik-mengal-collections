@extends('admin.layouts.master')
@section('title','Contact Messages')
@section('page-title','Contact Messages')
@section('content')
    <div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-1">Contact Messages</h5>
        <p class="mb-0 text-muted small">View and manage messages submitted from the contact form.</p>
    </div>
    </div>

    <div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0">Filters</h6>
    </div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
        <div class="col-12 col-md-4 col-lg-3">
            <label class="form-label">Status</label>
            <select id="filterStatus" class="form-select select2">
            <option value="">All Status</option>
            <option value="new">New</option>
            <option value="read">Read</option>
            <option value="replied">Replied</option>
            </select>
        </div>
        <div class="col-12 col-md-5 col-lg-5">
            <label class="form-label">Search</label>
            <input type="text" id="filterSearch" class="form-control" placeholder="Search name, email, subject...">
        </div>
        <div class="col-12 col-md-3 col-lg-2">
            <button type="button" id="resetFilters" class="btn btn-label-secondary w-100">
            <i class="ti ti-refresh me-1"></i>Reset
            </button>
        </div>
        </div>
    </div>
    </div>

    <div class="card">
    <div class="card-datatable table-responsive">
        <table class="table border-top data_table" id="contactMessagesTable" style="width:100%">
        <thead>
            <tr>
            <th>Customer</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date</th>
            <th width="90">Actions</th>
            </tr>
        </thead>
        </table>
    </div>
    </div>

    <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <div>
            <h5 class="modal-title mb-1">Contact Message</h5>
            <small class="text-muted" id="msgMeta"></small>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6"><small class="text-muted d-block">Name</small><div id="msgName" class="fw-medium"></div></div>
                <div class="col-md-6"><small class="text-muted d-block">Email</small><div id="msgEmail"></div></div>
                <div class="col-md-6"><small class="text-muted d-block">Phone</small><div id="msgPhone"></div></div>
                <div class="col-md-6"><small class="text-muted d-block">Subject</small><div id="msgSubject"></div></div>
                </div>
                <div class="mb-3">
                <small class="text-muted d-block mb-1">Message</small>
                <div id="msgBody" class="border rounded p-3 bg-light" style="white-space:pre-wrap;"></div>
                </div>
                <form id="messageUpdateForm">
                    <input type="hidden" id="msgUpdateUrl">
                    <div class="row g-3">
                        <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select id="msgStatus" class="form-select select2">
                            <option value="new">New</option>
                            <option value="read">Read</option>
                            <option value="replied">Replied</option>
                        </select>
                        </div>
                        <div class="col-md-8">
                        <label class="form-label">Admin Note</label>
                        <input type="text" id="msgAdminNote" class="form-control" placeholder="Optional note">
                        </div>
                    </div>
                </form>
        </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                @can('contact_messages.edit')
                <button type="button" class="btn btn-primary" id="saveMessageBtn">Save</button>
                @endcan
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(function () {
        const csrf = $('meta[name="csrf-token"]').attr('content');
        if ($.fn.select2) {
            $('.select2').each(function () {
            const parent = $(this).closest('.modal').length ? $(this).closest('.modal') : $(this).parent();
            $(this).select2({ width: '100%', dropdownParent: parent });
            });
        }

        const table = $('#contactMessagesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
            url: @json(route('admin.contact-messages.index')),
            data: function (d) {
                d.status = $('#filterStatus').val();
                d.search_text = $('#filterSearch').val();
            }
            },
            order: [[4,'desc']],
            columns: [
            { data: 'name', name: 'name' },
            { data: 'subject', name: 'subject' },
            { data: 'message', name: 'message', orderable:false },
            { data: 'status_badge', name: 'status', orderable:false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable:false, searchable:false, className:'text-center' }
            ]
        });

        $('#filterStatus').on('change', function () { table.ajax.reload(); });
        let t;
        $('#filterSearch').on('input', function () { clearTimeout(t); t = setTimeout(function(){ table.ajax.reload(); }, 350); });
        $('#resetFilters').on('click', function () {
            $('#filterStatus').val('').trigger('change');
            $('#filterSearch').val('');
            table.ajax.reload();
        });

        $(document).on('click', '.js-view-message', function () {
            const data = $(this).data('message') || {};
            $('#msgMeta').text(data.created_at || '');
            $('#msgName').text(data.name || '-');
            $('#msgEmail').text(data.email || '-');
            $('#msgPhone').text(data.phone || '-');
            $('#msgSubject').text(data.subject || '-');
            $('#msgBody').text(data.message || '-');
            $('#msgStatus').val(data.status || (data.is_read ? 'read' : 'new')).trigger('change');
            $('#msgAdminNote').val(data.admin_note || '');
            $('#msgUpdateUrl').val(data.update_url || '');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('messageModal')).show();
            if (data.show_url) {
            $.ajax({ url: data.show_url, method: 'GET', headers: { 'Accept': 'application/json' } });
            }
        });

        $('#saveMessageBtn').on('click', function () {
            const url = $('#msgUpdateUrl').val();
            if (!url) return;
            $.ajax({
            url: url, method: 'POST',
            data: { _method: 'PUT', _token: csrf, status: $('#msgStatus').val(), admin_note: $('#msgAdminNote').val() },
            success: function (res) {
                toastr.success(res.message || 'Updated.');
                bootstrap.Modal.getInstance(document.getElementById('messageModal'))?.hide();
                table.ajax.reload(null,false);
            },
            error: function (xhr) { toastr.error(xhr.responseJSON?.message || 'Update failed.'); }
            });
        });
        });
    </script>
@endpush
