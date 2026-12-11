@extends('admin.layouts.master')
@section('title',$product->exists?'Edit Product':'Add Product') @section('page-title',$product->exists?'Edit Product':'Add Product')
@section('content')
@if(session('success'))<div class="alert alert-success rounded-0">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger rounded-0">{{ session('error') }}</div>@endif

<form method="POST" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="productForm">
@csrf @if($product->exists) @method('PUT') @endif
<div class="alert alert-danger rounded-0 js-form-errors d-none"></div>
<div class="row g-4">
<div class="col-lg-8">
    <div class="card mb-4"><div class="card-body">
        <h6 class="mb-3">Product Information</h6>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Name *</label><input name="name" class="form-control rounded-0" value="{{ old('name',$product->name) }}" required></div>
            <div class="col-md-4"><label class="form-label">Category *</label><select name="category_id" class="form-select rounded-0" required><option value="">Select</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected((string)old('category_id',$product->category_id)===(string)$cat->id)>{{ $cat->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Slug</label><input name="slug" class="form-control rounded-0" value="{{ old('slug',$product->slug) }}" placeholder="Auto from name if left blank"></div>
            <div class="col-md-6"><label class="form-label">SKU</label><input name="sku" class="form-control rounded-0" value="{{ old('sku',$product->sku) }}"></div>
            <div class="col-12"><label class="form-label">Short Description</label><textarea name="short_description" class="form-control rounded-0" rows="2">{{ old('short_description',$product->short_description) }}</textarea></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control rounded-0" rows="8">{{ old('description',$product->description) }}</textarea></div>
        </div>
    </div></div>

    <div class="card mb-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Product Images</h6>
            @if($product->exists)<span class="text-muted small"><span id="productImagesCount">{{ $product->images->count() }}</span> image(s)</span>@endif
        </div>

                <div class="border rounded-0 p-3 mb-3 bg-light">
            <label class="form-label mb-2">Upload New Images</label>
            <div class="d-flex gap-2 flex-wrap align-items-start">
                <input type="file" id="newImagesInput" name="images[]" class="form-control rounded-0" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple style="max-width:420px;">
                @if($product->exists)
                <button type="button" class="btn btn-outline-primary rounded-0" id="uploadImagesBtn">Upload Images (AJAX)</button>
                @endif
            </div>
            <div class="form-text">
                @if($product->exists)
                    Select images then click <strong>Upload Images (AJAX)</strong> (no page reload), or click <strong>Update Product</strong> to save fields + images together.
                @else
                    You can select multiple images now (they will be uploaded when you create the product).
                @endif
            </div>
        </div>

        <div class="row g-3 mt-1" id="productImagesGrid">
            @if($product->exists && $product->images->count())
                @foreach($product->images as $img)
                <div class="col-md-3 col-6 js-image-card" data-image-id="{{ $img->id }}">
                    <div class="border h-100 {{ $img->is_primary ? 'border-success' : '' }}">
                        <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?? $product->name }}" style="width:100%;height:150px;object-fit:cover" class="d-block">
                        <div class="p-2">
                            <div class="mb-2 js-primary-badge-wrap">
                                @if($img->is_primary)
                                    <span class="badge bg-success js-primary-badge">Primary</span>
                                @else
                                    <span class="badge bg-light text-dark border js-primary-badge">Gallery</span>
                                @endif
                            </div>
                            <div class="d-flex gap-1 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-0 js-make-primary-btn {{ $img->is_primary ? 'd-none' : '' }}" data-url="{{ route('admin.products.images.primary', $img) }}">Make Primary</button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-delete-image-btn" data-url="{{ route('admin.products.images.destroy', $img) }}">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
        <div class="text-muted small mt-3 {{ ($product->exists && $product->images->count()) ? 'd-none' : '' }}" id="noImagesMessage">{{ $product->exists ? 'No images uploaded yet.' : 'Images can be added after creation too.' }}</div>
    </div></div>

    <div class="card mb-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3"><h6 class="mb-0">Variations</h6><button type="button" class="btn btn-sm btn-outline-secondary rounded-0" id="add-variation">Add Variation</button></div>
        <div class="table-responsive">
            <table class="table table-sm align-middle" id="variations-table">
                <thead><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Sort</th><th>Active</th><th>Remove</th></tr></thead>
                <tbody>
                    @foreach(old('variations', $product->exists ? $product->variations->map(fn($v)=>$v->toArray())->all() : []) as $i => $v)
                    <tr>
                        <td><input type="hidden" name="variations[{{ $i }}][id]" value="{{ $v['id'] ?? '' }}"><input name="variations[{{ $i }}][name]" class="form-control form-control-sm rounded-0" value="{{ $v['name'] ?? '' }}" placeholder="e.g. Large / Maroon"></td>
                        <td><input name="variations[{{ $i }}][sku]" class="form-control form-control-sm rounded-0" value="{{ $v['sku'] ?? '' }}"></td>
                        <td><input name="variations[{{ $i }}][price]" type="number" step="0.01" class="form-control form-control-sm rounded-0" value="{{ $v['price'] ?? '' }}"></td>
                        <td><input name="variations[{{ $i }}][stock]" type="number" class="form-control form-control-sm rounded-0" value="{{ $v['stock'] ?? 0 }}"></td>
                        <td><input name="variations[{{ $i }}][sort_order]" type="number" class="form-control form-control-sm rounded-0" value="{{ $v['sort_order'] ?? 0 }}"></td>
                        <td><input type="hidden" name="variations[{{ $i }}][is_active]" value="0"><input type="checkbox" name="variations[{{ $i }}][is_active]" value="1" {{ (string)($v['is_active'] ?? true) === '1' || ($v['is_active'] ?? true) === true ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="variations[{{ $i }}][_delete]" value="1" {{ !empty($v['_delete']) ? 'checked' : '' }} title="Delete on save"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="form-text">Leave name empty to ignore a row. Check "Remove" to delete an existing variation on save.</div>
    </div></div>
</div>
<div class="col-lg-4">
    <div class="card mb-4"><div class="card-body">
        <h6 class="mb-3">Pricing & Stock</h6>
        <div class="mb-3"><label class="form-label">Price (PKR) *</label><input type="number" step="0.01" min="0" name="price" class="form-control rounded-0" value="{{ old('price',$product->price) }}" required></div>
        <div class="mb-3"><label class="form-label">Compare at Price</label><input type="number" step="0.01" min="0" name="compare_at_price" class="form-control rounded-0" value="{{ old('compare_at_price',$product->compare_at_price) }}"></div>
        <div class="mb-3"><label class="form-label">Stock</label><input type="number" min="0" name="stock" class="form-control rounded-0" value="{{ old('stock',$product->stock ?? 0) }}"></div>
        <input type="hidden" name="is_active" value="0">
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('_token') ? (old('is_active') ? 'checked' : '') : (($product->exists ? $product->is_active : true) ? 'checked' : '') }}><label class="form-check-label" for="is_active">Active</label></div>
        <input type="hidden" name="is_featured" value="0">
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('_token') ? (old('is_featured') ? 'checked' : '') : ($product->is_featured ? 'checked' : '') }}><label class="form-check-label" for="is_featured">Featured / Best Seller</label></div>
        <input type="hidden" name="is_new" value="0">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_new" value="1" id="is_new" {{ old('_token') ? (old('is_new') ? 'checked' : '') : ($product->is_new ? 'checked' : '') }}><label class="form-check-label" for="is_new">New Arrival</label></div>
    </div></div>
    <div class="card mb-4"><div class="card-body">
        <h6 class="mb-3">Details & SEO</h6>
        <div class="mb-3"><label class="form-label">Material</label><input name="material" class="form-control rounded-0" value="{{ old('material',$product->material) }}"></div>
        <div class="mb-3"><label class="form-label">Dimensions</label><input name="dimensions" class="form-control rounded-0" value="{{ old('dimensions',$product->dimensions) }}"></div>
        <div class="mb-3"><label class="form-label">Care Instructions</label><input name="care_instructions" class="form-control rounded-0" value="{{ old('care_instructions',$product->care_instructions) }}"></div>
        <div class="mb-3"><label class="form-label">SEO Title</label><input name="seo_title" class="form-control rounded-0" value="{{ old('seo_title',$product->seo_title) }}"></div>
        <div class="mb-0"><label class="form-label">SEO Description</label><textarea name="seo_description" class="form-control rounded-0" rows="3">{{ old('seo_description',$product->seo_description) }}</textarea></div>
    </div></div>
    <button class="btn btn-brand w-100" type="submit">{{ $product->exists ? 'Update Product' : 'Create Product' }}</button>
    @if($product->exists)<a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-primary rounded-0 w-100 mt-2">View Product Details</a>@endif
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-0 w-100 mt-2">Back to Products</a>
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
        <td><input type="hidden" name="variations[${i}][id]" value=""><input name="variations[${i}][name]" class="form-control form-control-sm rounded-0" placeholder="e.g. Large / Maroon"></td>
        <td><input name="variations[${i}][sku]" class="form-control form-control-sm rounded-0"></td>
        <td><input name="variations[${i}][price]" type="number" step="0.01" class="form-control form-control-sm rounded-0"></td>
        <td><input name="variations[${i}][stock]" type="number" class="form-control form-control-sm rounded-0" value="0"></td>
        <td><input name="variations[${i}][sort_order]" type="number" class="form-control form-control-sm rounded-0" value="0"></td>
        <td><input type="hidden" name="variations[${i}][is_active]" value="0"><input type="checkbox" name="variations[${i}][is_active]" value="1" checked></td>
        <td><input type="checkbox" name="variations[${i}][_delete]" value="1"></td>
    </tr>`);
});

function escapeHtml(str){ return String(str||'').replace(/[&<>"]/g,function(s){return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[s];}); }
function imageCardHtml(img){
    const primary = !!img.is_primary;
    return `<div class="col-md-3 col-6 js-image-card" data-image-id="${img.id}">
      <div class="border h-100 ${primary ? 'border-success' : ''}">
        <img src="${escapeHtml(img.url)}" alt="Product image" style="width:100%;height:150px;object-fit:cover" class="d-block">
        <div class="p-2">
          <div class="mb-2 js-primary-badge-wrap">${primary ? '<span class="badge bg-success js-primary-badge">Primary</span>' : '<span class="badge bg-light text-dark border js-primary-badge">Gallery</span>'}</div>
          <div class="d-flex gap-1 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-0 js-make-primary-btn ${primary ? 'd-none' : ''}" data-url="${escapeHtml(img.primary_url)}">Make Primary</button>
            <button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-delete-image-btn" data-url="${escapeHtml(img.delete_url)}">Delete</button>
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
        card.querySelector('.border')?.classList.toggle('border-success', isPrimary);
        const wrap = card.querySelector('.js-primary-badge-wrap');
        if (wrap) wrap.innerHTML = isPrimary ? '<span class="badge bg-success js-primary-badge">Primary</span>' : '<span class="badge bg-light text-dark border js-primary-badge">Gallery</span>';
        const btn = card.querySelector('.js-make-primary-btn');
        if (btn) btn.classList.toggle('d-none', isPrimary);
    });
}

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
