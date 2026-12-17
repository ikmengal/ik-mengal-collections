@extends('admin.layouts.master')
@section('title','Coupons')
@section('page-title','Coupons')

@section('content')
<div class="card mb-4">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1">Coupons</h5>
      <p class="mb-0 text-muted small">Create and manage discount coupons.</p>
    </div>
    @can('coupons.create')
    <button class="btn btn-primary" id="btnAddCoupon"><i class="ti ti-plus me-1"></i>Add Coupon</button>
    @endcan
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
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
          <option value="expired">Expired</option>
        </select>
      </div>
      <div class="col-12 col-md-4 col-lg-3">
        <label class="form-label">Type</label>
        <select id="filterType" class="form-select select2">
          <option value="">All Types</option>
          <option value="fixed">Fixed</option>
          <option value="percent">Percent</option>
        </select>
      </div>
      <div class="col-12 col-md-4 col-lg-2">
        <button type="button" id="resetCouponFilters" class="btn btn-label-secondary w-100">
          <i class="ti ti-refresh me-1"></i>Reset
        </button>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="table border-top data_table" id="couponsTable" style="width:100%">
      <thead>
        <tr>
          <th>Code</th>
          <th>Type</th>
          <th>Discount</th>
          <th>Usage</th>
          <th>Validity</th>
          <th>Status</th>
          <th width="90">Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="couponModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="couponModalTitle">Add Coupon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="couponForm">
        @csrf
        <input type="hidden" id="couponFormMethod" value="POST">
        <input type="hidden" id="couponUpdateUrl" value="">
        <div class="modal-body">
          <div class="alert alert-danger d-none" id="couponErrors"></div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Code *</label>
              <input type="text" name="code" id="couponCode" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Type *</label>
              <select name="type" id="couponType" class="form-select select2">
                <option value="fixed">Fixed (PKR)</option>
                <option value="percent">Percent (%)</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Value *</label>
              <input type="number" step="0.01" min="0" name="value" id="couponValue" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Min Order Amount</label>
              <input type="number" step="0.01" min="0" name="min_order_amount" id="couponMinOrder" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Max Discount</label>
              <input type="number" step="0.01" min="0" name="max_discount_amount" id="couponMaxDiscount" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Usage Limit</label>
              <input type="number" min="1" name="usage_limit" id="couponUsageLimit" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Starts At</label>
              <input type="datetime-local" name="starts_at" id="couponStartsAt" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Expires At</label>
              <input type="datetime-local" name="expires_at" id="couponExpiresAt" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" id="couponDescription" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="couponIsActive" checked>
                <label class="form-check-label" for="couponIsActive">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="couponSubmitBtn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

<!-- View Coupon Modal -->
<div class="modal fade" id="couponViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Coupon Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-6"><div class="text-muted small">Code</div><div class="fw-semibold" id="vCouponCode"></div></div>
          <div class="col-6"><div class="text-muted small">Status</div><div id="vCouponStatus"></div></div>
          <div class="col-6"><div class="text-muted small">Type</div><div id="vCouponType"></div></div>
          <div class="col-6"><div class="text-muted small">Value</div><div id="vCouponValue"></div></div>
          <div class="col-6"><div class="text-muted small">Min Order</div><div id="vCouponMin"></div></div>
          <div class="col-6"><div class="text-muted small">Max Discount</div><div id="vCouponMax"></div></div>
          <div class="col-6"><div class="text-muted small">Usage Limit</div><div id="vCouponUsage"></div></div>
          <div class="col-6"><div class="text-muted small">Used</div><div id="vCouponUsed"></div></div>
          <div class="col-6"><div class="text-muted small">Starts At</div><div id="vCouponStart"></div></div>
          <div class="col-6"><div class="text-muted small">Expires At</div><div id="vCouponEnd"></div></div>
          <div class="col-12"><div class="text-muted small">Description</div><div id="vCouponDesc"></div></div>
        </div>
      </div>
    </div>
  </div>
</div>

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

        const table = $('#couponsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
            url: @json(route('admin.coupons.index')),
            data: function (d) {
                d.status = $('#filterStatus').val();
                d.type = $('#filterType').val();
            }
            },
            order: [[0,'desc']],
            columns: [
            { data: 'code', name: 'code' },
            { data: 'type', name: 'type' },
            { data: 'discount', name: 'value', orderable:false },
            { data: 'usage', name: 'used_count', orderable:false },
            { data: 'validity', name: 'expires_at', orderable:false },
            { data: 'status_badge', name: 'is_active', orderable:false },
            { data: 'actions', name: 'actions', orderable:false, searchable:false, className:'text-center' }
            ]
        });

        $('#filterStatus, #filterType').on('change', function () { table.ajax.reload(); });
        $('#resetCouponFilters').on('click', function () {
            $('#filterStatus').val('').trigger('change');
            $('#filterType').val('').trigger('change');
            table.ajax.reload();
        });

        function clearForm() {
            $('#couponForm')[0].reset();
            $('#couponFormMethod').val('POST');
            $('#couponUpdateUrl').val('');
            $('#couponModalTitle').text('Add Coupon');
            $('#couponIsActive').prop('checked', true);
            $('#couponType').val('fixed').trigger('change');
            $('#couponErrors').addClass('d-none').html('');
        }
        function showErrors(err) {
            const messages=[]; const errs=err?.errors||{};
            Object.keys(errs).forEach(k => (errs[k]||[]).forEach(m=>messages.push(m)));
            if(!messages.length && err?.message) messages.push(err.message);
            $('#couponErrors').html('<ul class="mb-0 ps-3">'+messages.map(m=>'<li>'+m+'</li>').join('')+'</ul>').toggleClass('d-none', messages.length===0);
        }

        $('#btnAddCoupon').on('click', function(){ clearForm(); bootstrap.Modal.getOrCreateInstance(document.getElementById('couponModal')).show(); });

        $(document).on('click', '.js-view-coupon', function(){
            const url = $(this).data('url');
            $.get(url, function(res){
                const cpn = res.coupon || {};
                $('#vCouponCode').text(cpn.code || '-');
                $('#vCouponStatus').html(cpn.is_active ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-secondary">Inactive</span>');
                $('#vCouponType').text((cpn.type || '-').toString().toUpperCase());
                $('#vCouponValue').text(cpn.value ?? '-');
                $('#vCouponMin').text(cpn.min_order_amount ?? '-');
                $('#vCouponMax').text(cpn.max_discount_amount ?? '-');
                $('#vCouponUsage').text(cpn.usage_limit ?? 'Unlimited');
                $('#vCouponUsed').text(cpn.used_count ?? 0);
                $('#vCouponStart').text(cpn.starts_at || '-');
                $('#vCouponEnd').text(cpn.expires_at || '-');
                $('#vCouponDesc').text(cpn.description || '-');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('couponViewModal')).show();
            }).fail(function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Failed to load coupon.');
            });
        });

        $(document).on('click', '.js-edit-coupon', function(){
            const cpn = $(this).data('coupon') || {};
            clearForm();
            $('#couponModalTitle').text('Edit Coupon');
            $('#couponFormMethod').val('PUT');
            $('#couponUpdateUrl').val(cpn.update_url || '');
            $('#couponCode').val(cpn.code || '');
            $('#couponType').val(cpn.type || 'fixed').trigger('change');
            $('#couponValue').val(cpn.value ?? '');
            $('#couponMinOrder').val(cpn.min_order_amount ?? '');
            $('#couponMaxDiscount').val(cpn.max_discount_amount ?? '');
            $('#couponUsageLimit').val(cpn.usage_limit ?? '');
            $('#couponStartsAt').val(cpn.starts_at || '');
            $('#couponExpiresAt').val(cpn.expires_at || '');
            $('#couponDescription').val(cpn.description || '');
            $('#couponIsActive').prop('checked', !!cpn.is_active);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('couponModal')).show();
        });

        $('#couponForm').on('submit', function(e){
            e.preventDefault();
            $('#couponErrors').addClass('d-none').html('');
            $('#couponSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
            const method = $('#couponFormMethod').val();
            const url = method === 'PUT' ? $('#couponUpdateUrl').val() : @json(route('admin.coupons.store'));
            const fd = new FormData(this);
            if (method === 'PUT') fd.append('_method','PUT');
            if (!$('#couponIsActive').is(':checked')) fd.set('is_active','0');
            $.ajax({
            url:url, method:'POST', data:fd, processData:false, contentType:false,
            success:function(res){ toastr.success(res.message || 'Saved.'); bootstrap.Modal.getInstance(document.getElementById('couponModal'))?.hide(); table.ajax.reload(null,false); },
            error:function(xhr){ if(xhr.status===422) showErrors(xhr.responseJSON||{}); else toastr.error(xhr.responseJSON?.message || 'Save failed.'); },
            complete:function(){ $('#couponSubmitBtn').prop('disabled', false).text('Save'); }
            });
        });
        });
    </script>
@endpush
