@extends('admin.layouts.master')

@section('title', 'Shipping Methods')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Shipping Methods</h4>
            <p class="mb-0 text-muted">Manage delivery methods, costs, and availability.</p>
        </div>
        @can('shipping_methods.create')
        <button type="button" class="btn btn-primary" id="addShippingBtn">
            <i class="ti ti-plus me-1"></i> Add Shipping Method
        </button>
        @endcan
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Filters</h5></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select id="filterStatus" class="form-select select2">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" id="filterSearch" class="form-control" placeholder="Name, code, description...">
            </div>
            <div class="col-md-3 d-flex align-items-end justify-content-end">
                <button type="button" id="resetFilters" class="btn btn-label-secondary w-100">Reset</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive">
        <table class="table border-top data_table" id="shippingMethodsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Cost</th>
                    <th>Free Shipping Min</th>
                    <th>Delivery</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="shippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shippingModalTitle">Add Shipping Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="shippingForm">
                @csrf
                <input type="hidden" id="shipping_id">
                <input type="hidden" id="shipping_method_field" value="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="shipping_name" class="form-control" required>
                            <div class="invalid-feedback" data-error="name"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="shipping_code" class="form-control" placeholder="e.g. FLAT_RATE" required>
                            <div class="invalid-feedback" data-error="code"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cost (PKR) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="cost" id="shipping_cost" class="form-control" required>
                            <div class="invalid-feedback" data-error="cost"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Free Shipping Min (PKR)</label>
                            <input type="number" step="0.01" min="0" name="free_shipping_min" id="shipping_free_min" class="form-control">
                            <div class="invalid-feedback" data-error="free_shipping_min"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sort Order</label>
                            <input type="number" min="0" name="sort_order" id="shipping_sort" class="form-control" value="0">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Estimated Delivery</label>
                            <input type="text" name="estimated_delivery" id="shipping_eta" class="form-control" placeholder="e.g. 2-4 business days">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="shipping_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="shipping_active">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="shipping_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveShippingBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    if ($.fn.select2) {
        $('.select2').each(function () {
            $(this).select2({ dropdownParent: $(this).closest('.card-body').length ? $(this).closest('.card-body') : $(document.body), width: '100%' });
        });
    }

    const table = $('#shippingMethodsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.shipping-methods.index')),
            data: function (d) {
                d.status = $('#filterStatus').val();
                d.search_term = $('#filterSearch').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'code', name: 'code' },
            { data: 'cost', name: 'cost' },
            { data: 'free_shipping_min', name: 'free_shipping_min', orderable: false },
            { data: 'estimated_delivery', name: 'estimated_delivery', orderable: false },
            { data: 'status_badge', name: 'is_active', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[1, 'asc']]
    });

    $('#filterStatus').on('change', function () { table.ajax.reload(); });
    let t; $('#filterSearch').on('keyup', function(){ clearTimeout(t); t=setTimeout(()=>table.ajax.reload(), 350); });
    $('#resetFilters').on('click', function(){ $('#filterStatus').val('').trigger('change'); $('#filterSearch').val(''); table.ajax.reload(); });

    function clearErrors() {
        $('#shippingForm .is-invalid').removeClass('is-invalid');
        $('#shippingForm [data-error]').text('');
    }

    $('#addShippingBtn').on('click', function () {
        clearErrors();
        $('#shippingModalTitle').text('Add Shipping Method');
        $('#shippingForm')[0].reset();
        $('#shipping_id').val('');
        $('#shipping_method_field').val('POST');
        $('#shipping_active').prop('checked', true);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('shippingModal')).show();
    });

    $(document).on('click', '.js-edit-shipping', function () {
        clearErrors();
        $.get($(this).data('url'), function (r) {
            $('#shippingModalTitle').text('Edit Shipping Method');
            $('#shipping_id').val(r.id);
            $('#shipping_method_field').val('PUT');
            $('#shipping_name').val(r.name);
            $('#shipping_code').val(r.code);
            $('#shipping_cost').val(r.cost);
            $('#shipping_free_min').val(r.free_shipping_min);
            $('#shipping_sort').val(r.sort_order ?? 0);
            $('#shipping_eta').val(r.estimated_delivery);
            $('#shipping_description').val(r.description);
            $('#shipping_active').prop('checked', !!r.is_active);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('shippingModal')).show();
        });
    });

    $('#shippingForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors();
        const id = $('#shipping_id').val();
        const method = $('#shipping_method_field').val();
        const url = id ? (@json(url('admin/shipping-methods')) + '/' + id) : @json(route('admin.shipping-methods.store'));
        const fd = new FormData(this);
        if (method === 'PUT') fd.append('_method', 'PUT');
        if (!$('#shipping_active').is(':checked')) fd.set('is_active', '0');

        $('#saveShippingBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url: url,
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                bootstrap.Modal.getInstance(document.getElementById('shippingModal')).hide();
                toastr.success(res.message || 'Saved.');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (key, msgs) {
                        const input = $('[name="'+key+'"]');
                        input.addClass('is-invalid');
                        $('[data-error="'+key+'"]').text(msgs[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            },
            complete: function () { $('#saveShippingBtn').prop('disabled', false).text('Save'); }
        });
    });
});
</script>
@endpush
