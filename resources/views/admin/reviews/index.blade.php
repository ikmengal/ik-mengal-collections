@extends('admin.layouts.master')

@section('title', 'Reviews')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Reviews / Ratings</h4>
            <p class="mb-0 text-muted">Manage customer product reviews and approvals.</p>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filters</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="filterStatus" class="form-select select2">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Rating</label>
                <select id="filterRating" class="form-select select2">
                    <option value="">All Ratings</option>
                    @for($i=5;$i>=1;$i--)
                        <option value="{{ $i }}">{{ $i }} Star{{ $i>1?'s':'' }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Product</label>
                <select id="filterProduct" class="form-select select2">
                    <option value="">All Products</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" id="filterSearch" class="form-control" placeholder="Name, email, comment...">
            </div>
            <div class="col-12 d-flex justify-content-end">
                <button type="button" id="resetFilters" class="btn btn-label-secondary">Reset</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive">
        <table class="table border-top data_table" id="reviewsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="reviewDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Review Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted small">Customer</div><div id="rvCustomer" class="fw-semibold"></div></div>
                    <div class="col-md-6"><div class="text-muted small">Email</div><div id="rvEmail"></div></div>
                    <div class="col-md-6"><div class="text-muted small">Product</div><div id="rvProduct"></div></div>
                    <div class="col-md-6"><div class="text-muted small">Rating</div><div id="rvRating"></div></div>
                    <div class="col-md-6"><div class="text-muted small">Status</div><div id="rvStatus"></div></div>
                    <div class="col-md-6"><div class="text-muted small">Date</div><div id="rvDate"></div></div>
                    <div class="col-12"><div class="text-muted small">Title</div><div id="rvTitle" class="fw-semibold"></div></div>
                    <div class="col-12"><div class="text-muted small">Comment</div><div id="rvComment" class="border rounded p-3 bg-light"></div></div>
                </div>
            </div>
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

    const table = $('#reviewsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.reviews.index')),
            data: function (d) {
                d.status = $('#filterStatus').val();
                d.rating = $('#filterRating').val();
                d.product_id = $('#filterProduct').val();
                d.search_term = $('#filterSearch').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'product_name', name: 'product.name', orderable: false },
            { data: 'rating_stars', name: 'rating', orderable: false, searchable: false },
            { data: 'comment', name: 'comment', orderable: false },
            { data: 'status_badge', name: 'is_approved', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[6, 'desc']]
    });

    $('#filterStatus, #filterRating, #filterProduct').on('change', function () { table.ajax.reload(); });
    let t;
    $('#filterSearch').on('keyup', function () { clearTimeout(t); t = setTimeout(() => table.ajax.reload(), 350); });
    $('#resetFilters').on('click', function () {
        $('#filterStatus, #filterRating, #filterProduct').val('').trigger('change');
        $('#filterSearch').val('');
        table.ajax.reload();
    });

    $(document).on('click', '.js-view-review', function () {
        const url = $(this).data('url');
        $.get(url, function (r) {
            $('#rvCustomer').text(r.customer_name || '-');
            $('#rvEmail').text(r.email || '-');
            $('#rvProduct').text(r.product || '-');
            $('#rvRating').text((r.rating || 0) + ' / 5');
            $('#rvStatus').html(r.is_approved ? '<span class="badge bg-label-success">Approved</span>' : '<span class="badge bg-label-warning">Pending</span>');
            $('#rvDate').text(r.created_at || '-');
            $('#rvTitle').text(r.title || '-');
            $('#rvComment').text(r.comment || '-');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('reviewDetailModal')).show();
        });
    });

    $(document).on('click', '.js-make-testimonial', function () {
        const btn = $(this);
        Swal.fire({
            title: 'Add to Testimonials?',
            text: 'This approved review will be copied to homepage testimonials.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, add it',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: btn.data('url'),
                method: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (res) {
                    toastr.success(res.message || 'Added to testimonials.');
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            });
        });
    });

    $(document).on('click', '.js-toggle-review', function () {
        const btn = $(this);
        $.ajax({
            url: btn.data('url'),
            method: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), _method: 'PUT' },
            success: function (res) {
                toastr.success(res.message || 'Updated.');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
            }
        });
    });
});
</script>
@endpush
