@extends('admin.layouts.master')
@section('title', 'Customer Cards')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Customer Cards</h4>
            <p class="mb-0 text-muted">Issue branded customer cards with QR codes for identity, delivery, and future offers.</p>
        </div>
        @can('customers.edit')
        <button type="button" class="btn btn-primary" id="btnAddCard">
            <i class="ti ti-plus me-1"></i> Issue New Card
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
                <input type="text" id="filterSearch" class="form-control" placeholder="Name, email, phone, card number...">
            </div>
            <div class="col-md-3 d-flex align-items-end justify-content-end">
                <button type="button" id="resetFilters" class="btn btn-label-secondary w-100">Reset</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive">
        <table class="table border-top data_table" id="customerCardsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Card Number</th>
                    <th>Status</th>
                    <th>Issued</th>
                    <th>Expires</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="cardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cardModalTitle">Issue New Card</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cardForm">
                @csrf
                <input type="hidden" id="card_id">
                <input type="hidden" id="card_method" value="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Select Existing Customer</label>
                            <select id="card_customer_pick" class="form-select select2">
                                <option value="">Select customer (from orders)</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->email }}" data-name="{{ e($c->customer_name) }}" data-email="{{ e($c->email) }}" data-phone="{{ e($c->phone) }}">
                                        {{ $c->customer_name }} ({{ $c->email }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Customer select karte hi name/email/phone auto fill ho jayenge.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" id="card_customer_name" class="form-control" required readonly>
                            <div class="invalid-feedback" data-error="customer_name"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link User (optional)</label>
                            <select name="user_id" id="card_user_id" class="form-select select2">
                                <option value="">No linked user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="card_email" class="form-control" readonly>
                            <div class="invalid-feedback" data-error="email"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" id="card_phone" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" id="card_status" class="form-select select2">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Discount % (future)</label>
                            <input type="number" step="0.01" min="0" max="100" name="discount_percent" id="card_discount" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Expires At</label>
                            <input type="date" name="expires_at" id="card_expires_at" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" id="card_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveCardBtn">Save</button>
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
            const parent = $(this).closest('.modal').length ? $(this).closest('.modal')
                : ($(this).closest('.card-body').length ? $(this).closest('.card-body') : $(document.body));
            $(this).select2({ dropdownParent: parent, width: '100%' });
        });
    }

    const table = $('#customerCardsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.customer-cards.index')),
            data: function (d) {
                d.status = $('#filterStatus').val();
                d.search_term = $('#filterSearch').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'card_number', name: 'card_number' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'issued_at', name: 'issued_at' },
            { data: 'expires_at', name: 'expires_at', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[4, 'desc']]
    });

    $('#filterStatus').on('change', function(){ table.ajax.reload(); });
    let t; $('#filterSearch').on('keyup', function(){ clearTimeout(t); t=setTimeout(()=>table.ajax.reload(), 350); });
    $('#resetFilters').on('click', function(){ $('#filterStatus').val('').trigger('change'); $('#filterSearch').val(''); table.ajax.reload(); });

    function clearErrors(){ $('#cardForm .is-invalid').removeClass('is-invalid'); $('#cardForm [data-error]').text(''); }
    function clearForm(){
        clearErrors();
        $('#cardForm')[0].reset();
        $('#card_id').val('');
        $('#card_method').val('POST');
        $('#cardModalTitle').text('Issue New Card');
        $('#card_status').val('active').trigger('change');
        $('#card_user_id').val('').trigger('change');
        $('#card_customer_pick').val('').trigger('change');
    }

    $('#card_customer_pick').on('change', function(){
        const opt = $(this).find(':selected');
        if(!$(this).val()) return;
        $('#card_customer_name').val(opt.data('name') || '');
        $('#card_email').val(opt.data('email') || '');
        $('#card_phone').val(opt.data('phone') || '');
    });

    $('#btnAddCard').on('click', function(){ clearForm(); bootstrap.Modal.getOrCreateInstance(document.getElementById('cardModal')).show(); });

    const params = new URLSearchParams(window.location.search);
    if (params.get('prefill_name')) {
        clearForm();
        $('#card_customer_name').val(params.get('prefill_name') || '');
        $('#card_email').val(params.get('prefill_email') || '');
        $('#card_phone').val(params.get('prefill_phone') || '');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cardModal')).show();
    }

    $(document).on('click', '.js-edit-card', function(){
        clearErrors();
        $.get($(this).data('url'), function(res){
            const c = res.card || {};
            $('#cardModalTitle').text('Edit Customer Card');
            $('#card_id').val(c.id);
            $('#card_method').val('PUT');
            $('#card_customer_name').val(c.customer_name || '');
            $('#card_email').val(c.email || '');
            $('#card_phone').val(c.phone || '');
            $('#card_user_id').val(c.user_id || '').trigger('change');
            $('#card_status').val(c.status || 'active').trigger('change');
            $('#card_discount').val(c.discount_percent || '');
            $('#card_expires_at').val(c.expires_at ? String(c.expires_at).substring(0,10) : '');
            $('#card_notes').val(c.notes || '');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('cardModal')).show();
        });
    });

    $(document).on('click', '.js-toggle-card', function(){
        $.post($(this).data('url'), { _token: $('meta[name="csrf-token"]').attr('content') }, function(res){
            toastr.success(res.message || 'Updated.');
            table.ajax.reload(null,false);
        }).fail(function(xhr){ toastr.error(xhr.responseJSON?.message || 'Failed.'); });
    });

    $('#cardForm').on('submit', function(e){
        e.preventDefault();
        clearErrors();
        const id = $('#card_id').val();
        const method = $('#card_method').val();
        const url = id ? (@json(url('admin/customer-cards')) + '/' + id) : @json(route('admin.customer-cards.store'));
        const fd = new FormData(this);
        if(method === 'PUT') fd.append('_method','PUT');
        $('#saveCardBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url:url, method:'POST', data:fd, processData:false, contentType:false,
            success:function(res){
                bootstrap.Modal.getInstance(document.getElementById('cardModal')).hide();
                toastr.success(res.message || 'Saved.');
                table.ajax.reload(null,false);
            },
            error:function(xhr){
                if(xhr.status===422 && xhr.responseJSON?.errors){
                    $.each(xhr.responseJSON.errors, function(key,msgs){
                        $('[name="'+key+'"]').addClass('is-invalid');
                        $('[data-error="'+key+'"]').text(msgs[0]);
                    });
                    toastr.error('Please fix the highlighted fields.');
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Save failed.');
                }
            },
            complete:function(){ $('#saveCardBtn').prop('disabled', false).text('Save'); }
        });
    });
});
</script>
@endpush
