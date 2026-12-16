@extends('admin.layouts.master')
@section('title','Low Stock / Inventory')
@section('page-title','Inventory')

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-1">Low Stock Products</h5>
    <p class="mb-0 text-muted small">Products at or below the stock threshold. Use filters to review inventory quickly.</p>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header">
    <h6 class="mb-0">Filters</h6>
  </div>
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-12 col-md-4 col-lg-3">
        <label class="form-label">Category</label>
        <select id="filterCategory" class="form-select select2">
          <option value="">All Categories</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12 col-md-4 col-lg-3">
        <label class="form-label">Stock Status</label>
        <select id="filterStockStatus" class="form-select select2">
          <option value="">Low + Out</option>
          <option value="low">Low Stock</option>
          <option value="out">Out of Stock</option>
        </select>
      </div>
      <div class="col-12 col-md-4 col-lg-2">
        <label class="form-label">Threshold</label>
        <input type="number" id="filterThreshold" class="form-control" value="{{ $threshold }}" min="0">
      </div>
      <div class="col-12 col-md-4 col-lg-2">
        <button type="button" id="resetInventoryFilters" class="btn btn-label-secondary w-100">
          <i class="ti ti-refresh me-1"></i>Reset
        </button>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="table border-top data_table" id="inventoryTable" style="width:100%">
      <thead>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Category</th>
          <th>Stock</th>
          <th>Status</th>
          <th>Price</th>
          <th>Active</th>
          <th width="120">Action</th>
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
            const parent = $(this).closest('.modal').length ? $(this).closest('.modal') : $(this).parent();
            $(this).select2({ width: '100%', dropdownParent: parent });
            });
        }

        const table = $('#inventoryTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
            url: @json(route('admin.inventory.index')),
            data: function (d) {
                d.category_id = $('#filterCategory').val();
                d.stock_status = $('#filterStockStatus').val();
                d.threshold = $('#filterThreshold').val();
            }
            },
            order: [[3,'asc']],
            columns: [
            { data: 'id', name: 'id', width:'70px' },
            { data: 'name', name: 'name' },
            { data: 'category_name', name: 'category.name', orderable:false },
            { data: 'stock', name: 'stock' },
            { data: 'stock_badge', name: 'stock_badge', orderable:false, searchable:false },
            { data: 'price', name: 'price' },
            { data: 'is_active', name: 'is_active', orderable:false, searchable:false },
            { data: 'actions', name: 'actions', orderable:false, searchable:false }
            ]
        });

        $('#filterCategory, #filterStockStatus').on('change', function () { table.ajax.reload(); });
        let t;
        $('#filterThreshold').on('input', function () { clearTimeout(t); t = setTimeout(function(){ table.ajax.reload(); }, 350); });
        $('#resetInventoryFilters').on('click', function () {
            $('#filterCategory').val('').trigger('change');
            $('#filterStockStatus').val('').trigger('change');
            $('#filterThreshold').val('5');
            table.ajax.reload();
        });
        });
    </script>
@endpush
