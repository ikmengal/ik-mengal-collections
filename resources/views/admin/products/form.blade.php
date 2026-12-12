@extends('admin.layouts.master')
@section('title',$product->exists?'Edit Product':'Add Product')
@section('page-title',$product->exists?'Edit Product':'Add Product')
@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">Please fix the following issues:</div>
    <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif

<form method="POST" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="productForm">
@csrf @if($product->exists) @method('PUT') @endif
<div class="alert alert-danger js-form-errors d-none"></div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h4 class="mb-1">{{ $product->exists ? 'Edit Product' : 'Add New Product' }}</h4>
    <p class="text-muted mb-0">{{ $product->exists ? 'Update product details, pricing and images.' : 'Create a new product for your IK MENGAL store.' }}</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.products.index') }}" class="btn btn-label-secondary">Discard</a>
    <button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>{{ $product->exists ? 'Update Product' : 'Publish Product' }}</button>
  </div>
</div>

<div class="row g-4">
  <div class="col-xl-8 col-lg-7">
    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-1">Product Information</h5><small class="text-muted">Basic product details shown in admin and storefront.</small></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-8"><label class="form-label">Product Name <span class="text-danger">*</span></label><input name="name" class="form-control" value="{{ old('name',$product->name) }}" placeholder="Enter product name" required></div>
          <div class="col-md-4"><label class="form-label">SKU</label><input name="sku" class="form-control" value="{{ old('sku',$product->sku) }}" placeholder="SKU-001"></div>
          <div class="col-md-6"><label class="form-label">Slug</label><input name="slug" class="form-control" value="{{ old('slug',$product->slug) }}" placeholder="auto-from-name"></div>
          <div class="col-md-6"><label class="form-label">Category <span class="text-danger">*</span></label><select name="category_id" class="form-select" required><option value="">Select category</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected((string)old('category_id',$product->category_id)===(string)$cat->id)>{{ $cat->name }}</option>@endforeach</select></div>
          <div class="col-12"><label class="form-label">Short Description</label><textarea name="short_description" class="form-control" rows="3" placeholder="Short summary for product cards">{{ old('short_description',$product->short_description) }}</textarea></div>
          <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="8" placeholder="Full product description">{{ old('description',$product->description) }}</textarea></div>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div><h5 class="mb-1">Product Media</h5><small class="text-muted">Upload clear product images. JPG, PNG, WEBP up to 5MB each.</small></div>
        @if($product->exists)<span class="badge bg-label-primary"><span id="productImagesCount">{{ $product->images->count() }}</span> image(s)</span>@endif
      </div>
      <div class="card-body">
        <div class="border rounded p-4 mb-3" style="background:#faf8f6;border-style:dashed !important;">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
              <div class="fw-semibold mb-1"><i class="ti ti-photo-up me-1 text-primary"></i>Select product images</div>
              <div class="text-muted small">You can select multiple images at once.</div>
            </div>
            <div class="d-flex gap-2 flex-wrap align-items-center">
              <input type="file" id="newImagesInput" name="images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple style="max-width:320px;">
              @if($product->exists)
                <button type="button" class="btn btn-outline-primary" id="uploadImagesBtn"><i class="ti ti-upload me-1"></i>Upload Now</button>
              @endif
            </div>
          </div>
          <div class="form-text mt-2">
            @if($product->exists)
              Use <strong>Upload Now</strong> to upload images instantly (no page reload), or click <strong>Update Product</strong> to save everything together.
            @else
              Selected images will be uploaded when you click <strong>Publish Product</strong>.
            @endif
          </div>
          <div id="selectedImagesPreview" class="row g-2 mt-2"></div>
        </div>

        <div class="row g-3" id="productImagesGrid">
          @if($product->exists && $product->images->count())
            @foreach($product->images as $img)
              <div class="col-md-3 col-6 js-image-card" data-image-id="{{ $img->id }}">
                <div class="card h-100 border {{ $img->is_primary ? 'border-primary' : '' }}">
                  <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?? $product->name }}" style="width:100%;height:170px;object-fit:cover" class="card-img-top">
                  <div class="card-body p-2">
                    <div class="mb-2 js-primary-badge-wrap">
                      @if($img->is_primary)
                        <span class="badge bg-label-primary js-primary-badge">Primary</span>
                      @else
                        <span class="badge bg-label-secondary js-primary-badge">Gallery</span>
                      @endif
                    </div>
                    <div class="d-flex gap-1 flex-wrap">
                      <button type="button" class="btn btn-sm btn-label-secondary js-make-primary-btn {{ $img->is_primary ? 'd-none' : '' }}" data-url="{{ route('admin.products.images.primary', $img) }}">Set Primary</button>
                      <button type="button" class="btn btn-sm btn-label-danger js-delete-image-btn" data-url="{{ route('admin.products.images.destroy', $img) }}">Delete</button>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @endif
        </div>
        <div class="text-muted small mt-3 {{ ($product->exists && $product->images->count()) ? 'd-none' : '' }}" id="noImagesMessage">{{ $product->exists ? 'No images uploaded yet.' : 'No images selected yet.' }}</div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div><h5 class="mb-1">Product Variations</h5><small class="text-muted">Optional size/color/variant options.</small></div>
        <button type="button" class="btn btn-sm btn-label-primary" id="add-variation"><i class="ti ti-plus me-1"></i>Add Variation</button>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle" id="variations-table">
            <thead><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Sort</th><th>Active</th><th>Remove</th></tr></thead>
            <tbody>
              @foreach(old('variations', $product->exists ? $product->variations->map(fn($v)=>$v->toArray())->all() : []) as $i => $v)
              <tr>
                <td><input type="hidden" name="variations[{{ $i }}][id]" value="{{ $v['id'] ?? '' }}"><input name="variations[{{ $i }}][name]" class="form-control form-control-sm" value="{{ $v['name'] ?? '' }}" placeholder="e.g. Large / Maroon"></td>
                <td><input name="variations[{{ $i }}][sku]" class="form-control form-control-sm" value="{{ $v['sku'] ?? '' }}"></td>
                <td><input name="variations[{{ $i }}][price]" type="number" step="0.01" class="form-control form-control-sm" value="{{ $v['price'] ?? '' }}"></td>
                <td><input name="variations[{{ $i }}][stock]" type="number" class="form-control form-control-sm" value="{{ $v['stock'] ?? 0 }}"></td>
                <td><input name="variations[{{ $i }}][sort_order]" type="number" class="form-control form-control-sm" value="{{ $v['sort_order'] ?? 0 }}"></td>
                <td><input type="hidden" name="variations[{{ $i }}][is_active]" value="0"><input class="form-check-input" type="checkbox" name="variations[{{ $i }}][is_active]" value="1" {{ (string)($v['is_active'] ?? true) === '1' || ($v['is_active'] ?? true) === true ? 'checked' : '' }}></td>
                <td><input class="form-check-input" type="checkbox" name="variations[{{ $i }}][_delete]" value="1" {{ !empty($v['_delete']) ? 'checked' : '' }} title="Delete on save"></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-lg-5">
    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-1">Pricing</h5><small class="text-muted">Set product price and stock.</small></div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Price (PKR) <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price',$product->price) }}" required></div>
        <div class="mb-3"><label class="form-label">Compare at Price</label><input type="number" step="0.01" min="0" name="compare_at_price" class="form-control" value="{{ old('compare_at_price',$product->compare_at_price) }}"></div>
        <div class="mb-3"><label class="form-label">Stock Quantity</label><input type="number" min="0" name="stock" class="form-control" value="{{ old('stock',$product->stock ?? 0) }}"></div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-1">Status</h5><small class="text-muted">Visibility and listing flags.</small></div>
      <div class="card-body">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('_token') ? (old('is_active') ? 'checked' : '') : (($product->exists ? $product->is_active : true) ? 'checked' : '') }}><label class="form-check-label" for="is_active">Active</label></div>
        <input type="hidden" name="is_featured" value="0">
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('_token') ? (old('is_featured') ? 'checked' : '') : ($product->is_featured ? 'checked' : '') }}><label class="form-check-label" for="is_featured">Featured / Best Seller</label></div>
        <input type="hidden" name="is_new" value="0">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_new" value="1" id="is_new" {{ old('_token') ? (old('is_new') ? 'checked' : '') : ($product->is_new ? 'checked' : '') }}><label class="form-check-label" for="is_new">New Arrival</label></div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-1">Details & SEO</h5><small class="text-muted">Extra details for product page and search.</small></div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Material</label><input name="material" class="form-control" value="{{ old('material',$product->material) }}"></div>
        <div class="mb-3"><label class="form-label">Dimensions</label><input name="dimensions" class="form-control" value="{{ old('dimensions',$product->dimensions) }}"></div>
        <div class="mb-3"><label class="form-label">Care Instructions</label><input name="care_instructions" class="form-control" value="{{ old('care_instructions',$product->care_instructions) }}"></div>
        <div class="mb-3"><label class="form-label">SEO Title</label><input name="seo_title" class="form-control" value="{{ old('seo_title',$product->seo_title) }}"></div>
        <div class="mb-0"><label class="form-label">SEO Description</label><textarea name="seo_description" class="form-control" rows="3">{{ old('seo_description',$product->seo_description) }}</textarea></div>
      </div>
    </div>

    @if($product->exists)
      <a href="{{ route('admin.products.show', $product) }}" class="btn btn-label-primary w-100 mb-2">View Product Details</a>
    @endif
  </div>
</div>

<div class="card mt-2">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="text-muted small">Review details before saving. Image limit: JPG/PNG/WEBP, max 2MB each (server limit).</div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.products.index') }}" class="btn btn-label-secondary">Cancel</a>
      <button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>{{ $product->exists ? 'Update Product' : 'Publish Product' }}</button>
    </div>
  </div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('add-variation')?.addEventListener('click', function(){
    const tbody = document.querySelector('#variations-table tbody');
    const i = tbody.querySelectorAll('tr').length + Date.now();
    tbody.insertAdjacentHTML('beforeend', `<tr>
        <td><input type="hidden" name="variations[${i}][id]" value=""><input name="variations[${i}][name]" class="form-control form-control-sm" placeholder="e.g. Large / Maroon"></td>
        <td><input name="variations[${i}][sku]" class="form-control form-control-sm"></td>
        <td><input name="variations[${i}][price]" type="number" step="0.01" class="form-control form-control-sm"></td>
        <td><input name="variations[${i}][stock]" type="number" class="form-control form-control-sm" value="0"></td>
        <td><input name="variations[${i}][sort_order]" type="number" class="form-control form-control-sm" value="0"></td>
        <td><input type="hidden" name="variations[${i}][is_active]" value="0"><input class="form-check-input" type="checkbox" name="variations[${i}][is_active]" value="1" checked></td>
        <td><input class="form-check-input" type="checkbox" name="variations[${i}][_delete]" value="1"></td>
    </tr>`);
});

function escapeHtml(str){ return String(str||'').replace(/[&<>"]/g,function(s){return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[s];}); }
function imageCardHtml(img){
    const primary = !!img.is_primary;
    return `<div class="col-md-3 col-6 js-image-card" data-image-id="${img.id}">
      <div class="card h-100 border ${primary ? 'border-primary' : ''}">
        <img src="${escapeHtml(img.url)}" alt="Product image" style="width:100%;height:170px;object-fit:cover" class="card-img-top">
        <div class="card-body p-2">
          <div class="mb-2 js-primary-badge-wrap">${primary ? '<span class="badge bg-label-primary js-primary-badge">Primary</span>' : '<span class="badge bg-label-secondary js-primary-badge">Gallery</span>'}</div>
          <div class="d-flex gap-1 flex-wrap">
            <button type="button" class="btn btn-sm btn-label-secondary js-make-primary-btn ${primary ? 'd-none' : ''}" data-url="${escapeHtml(img.primary_url)}">Set Primary</button>
            <button type="button" class="btn btn-sm btn-label-danger js-delete-image-btn" data-url="${escapeHtml(img.delete_url)}">Delete</button>
          </div>
        </div>
      </div>
    </div>`;
}
function refreshImageCount(){
    const count = document.querySelectorAll('#productImagesGrid .js-image-card').length;
    const el = document.getElementById('productImagesCount'); if(el) el.textContent = count;
    const empty = document.getElementById('noImagesMessage'); if(empty) empty.classList.toggle('d-none', count > 0);
}
function markPrimary(imageId){
    document.querySelectorAll('.js-image-card').forEach(function(card){
        const isPrimary = String(card.dataset.imageId) === String(imageId);
        card.querySelector('.card')?.classList.toggle('border-primary', isPrimary);
        const wrap = card.querySelector('.js-primary-badge-wrap');
        if (wrap) wrap.innerHTML = isPrimary ? '<span class="badge bg-label-primary js-primary-badge">Primary</span>' : '<span class="badge bg-label-secondary js-primary-badge">Gallery</span>';
        const btn = card.querySelector('.js-make-primary-btn');
        if (btn) btn.classList.toggle('d-none', isPrimary);
    });
}

document.getElementById('newImagesInput')?.addEventListener('change', function(){
    const preview = document.getElementById('selectedImagesPreview');
    if (!preview) return;
    preview.innerHTML = '';
    Array.from(this.files || []).slice(0,8).forEach(function(file){
        const url = URL.createObjectURL(file);
        const col = document.createElement('div');
        col.className = 'col-auto';
        col.innerHTML = `<div class="border rounded p-1 bg-white"><img src="${url}" style="width:72px;height:72px;object-fit:cover" class="rounded d-block"><div class="small text-muted mt-1" style="max-width:72px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(file.name)}</div></div>`;
        preview.appendChild(col);
    });
});

document.getElementById('uploadImagesBtn')?.addEventListener('click', async function(){
    const input = document.getElementById('newImagesInput');
    if (!input || !input.files.length) { window.AdminAjax?.notify('error','Please select image(s) first.'); return; }
    const btn = this; const original = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Uploading...';
    try {
        const fd = new FormData();
        Array.from(input.files).forEach(function(f){ fd.append('images[]', f); });
        const data = await window.AdminAjax.request("{{ $product->exists ? route('admin.products.images.store', $product) : '' }}", { method:'POST', body: fd });
        (data.images || []).forEach(function(img){ document.getElementById('productImagesGrid').insertAdjacentHTML('beforeend', imageCardHtml(img)); });
        input.value = '';
        document.getElementById('selectedImagesPreview').innerHTML = '';
        refreshImageCount();
        window.AdminAjax.notify('success', data.message || 'Images uploaded.');
    } catch (err) {
        const msg = err?.data?.message || err.message || 'Upload failed.';
        window.AdminAjax.notify('error', msg);
    } finally {
        btn.disabled = false; btn.innerHTML = original;
    }
});

document.addEventListener('click', async function(e){
    const delBtn = e.target.closest('.js-delete-image-btn');
    const primaryBtn = e.target.closest('.js-make-primary-btn');
    if (!delBtn && !primaryBtn) return;
    const btn = delBtn || primaryBtn;
    const isDelete = !!delBtn;
    const confirmMsg = isDelete ? 'Delete this image?' : null;
    const doIt = async function(){
        btn.disabled = true;
        try {
            const fd = new FormData();
            fd.append('_method', isDelete ? 'DELETE' : 'PATCH');
            const data = await window.AdminAjax.request(btn.dataset.url, { method:'POST', body: fd });
            if (isDelete) {
                const card = btn.closest('.js-image-card');
                if (card) card.remove();
                if (data.new_primary_id) markPrimary(data.new_primary_id);
                refreshImageCount();
            } else {
                if (data.primary_id) markPrimary(data.primary_id);
            }
            window.AdminAjax.notify('success', data.message || 'Done.');
        } catch (err) {
            window.AdminAjax.notify('error', err?.data?.message || err.message || 'Action failed.');
            btn.disabled = false;
        }
    };
    if (confirmMsg && window.Swal) {
        const r = await Swal.fire({title:'Are you sure?', text:confirmMsg, icon:'warning', showCancelButton:true, confirmButtonText:'Yes'});
        if (r.isConfirmed) await doIt(); else btn.disabled = false;
    } else {
        await doIt();
    }
});
</script>
@endpush
