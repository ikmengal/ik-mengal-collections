@extends('admin.layouts.master')

@section('title', 'Payments')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h4 class="mb-1">Payments / Transactions</h4>
        <p class="mb-0 text-muted">Track order payment amounts, methods, and payment status.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total Amount</div>
            <h4 class="mb-0" id="statTotalAmount">PKR 0</h4>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Paid Amount</div>
            <h4 class="mb-0 text-success" id="statPaidAmount">PKR 0</h4>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Unpaid Amount</div>
            <h4 class="mb-0 text-warning" id="statUnpaidAmount">PKR 0</h4>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Paid Orders</div>
            <h4 class="mb-0" id="statPaidCount">0</h4>
        </div></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Filters</h5></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Payment Status</label>
                <select id="filterPaymentStatus" class="form-select select2">
                    <option value="">All</option>
                    <option value="paid">Paid</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="failed">Failed</option>
                    <option value="refunded">Refunded</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select id="filterPaymentMethod" class="form-select select2">
                    <option value="">All</option>
                    <option value="cod">COD</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="online">Online</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Order Status</label>
                <select id="filterOrderStatus" class="form-select select2">
                    <option value="">All</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" id="filterDateFrom" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" id="filterDateTo" class="form-control">
            </div>
            <div class="col-md-9">
                <label class="form-label">Search</label>
                <input type="text" id="filterSearch" class="form-control" placeholder="Order #, customer, email, phone...">
            </div>
            <div class="col-md-3 d-flex align-items-end justify-content-end">
                <button type="button" id="resetFilters" class="btn btn-label-secondary w-100">Reset</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive">
        <table class="table border-top data_table" id="paymentsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Method</th>
                    <th>Payment Status</th>
                    <th>Order Status</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
        </table>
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

    function loadStats() {
        $.get(@json(route('admin.payments.index')), { stats: 1 }, function (r) {
            const money = (n) => 'PKR ' + Number(n || 0).toLocaleString();
            $('#statTotalAmount').text(money(r.total_amount));
            $('#statPaidAmount').text(money(r.paid_amount));
            $('#statUnpaidAmount').text(money(r.unpaid_amount));
            $('#statPaidCount').text(Number(r.paid_count || 0).toLocaleString());
        });
    }

    const table = $('#paymentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.payments.index')),
            data: function (d) {
                d.payment_status = $('#filterPaymentStatus').val();
                d.payment_method = $('#filterPaymentMethod').val();
                d.status = $('#filterOrderStatus').val();
                d.date_from = $('#filterDateFrom').val();
                d.date_to = $('#filterDateTo').val();
                d.search_term = $('#filterSearch').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'order_number', name: 'order_number' },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'payment_method', name: 'payment_method' },
            { data: 'payment_status', name: 'payment_status', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'total', name: 'total' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[7, 'desc']]
    });

    $('#filterPaymentStatus, #filterPaymentMethod, #filterOrderStatus, #filterDateFrom, #filterDateTo').on('change', function () {
        table.ajax.reload(); loadStats();
    });
    let t; $('#filterSearch').on('keyup', function(){ clearTimeout(t); t=setTimeout(()=>{ table.ajax.reload(); }, 350); });
    $('#resetFilters').on('click', function () {
        $('#filterPaymentStatus, #filterPaymentMethod, #filterOrderStatus').val('').trigger('change');
        $('#filterDateFrom, #filterDateTo, #filterSearch').val('');
        table.ajax.reload(); loadStats();
    });

    loadStats();
});
</script>
@endpush
