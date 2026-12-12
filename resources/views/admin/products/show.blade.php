@extends('admin.layouts.master')
@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <h4 class="mb-0">{{ $product->name }}</h4>
            @if($product->is_active)
                <span class="badge bg-label-success">Active</span>
            @else
                <span class="badge bg-label-secondary">Inactive</span>
            @endif
            @if($product->is_featured)<span class="badge bg-label-warning">Featured</span>@endif
            @if($product->is_new)<span class="badge bg-label-info">New Arrival</span>@endif
        </div>
        <div class="text-muted small">
            <span class="me-3"><strong>SKU:</strong> {{ $product->sku ?: '—' }}</span>
            <span><strong>Slug:</strong> {{ $product->slug }}</span>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @can('products.edit')
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary"><i class="ti ti-edit me-1"></i>Edit Product</a>
        @endcan
        <a href="{{ route('admin.products.index') }}" class="btn btn-label-secondary">Back to Products</a>
    </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="row g-4">
    <div class="col-xl-5 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Product Gallery</h5>
                    <small class="text-muted">Primary image and gallery preview</small>
                </div>
                <span class="badge bg-label-primary">{{ $product->images->count() }} image(s)</span>
            </div>
            <div class="card-body">
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $mainUrl = $primary?->image_path;
                @endphp
                <div class="border rounded bg-light d-flex align-items-center justify-content-center mb-3" style="min-height:360px; overflow:hidden;">
                    @if($mainUrl)
                        <img id="productMainImage" src="{{ $mainUrl }}" alt="{{ $product->name }}" style="width:100%; max-height:420px; object-fit:cover;">
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="ti ti-photo-off" style="font-size:48px;"></i>
                            <div class="mt-2">No product image</div>
                        </div>
                    @endif
                </div>

                @if($product->images->count())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->images as $img)
                            <button type="button" class="p-0 border rounded bg-white product-thumb {{ $primary && $primary->id === $img->id ? 'thumb-active' : '' }}" data-src="{{ $img->image_path }}" data-primary="{{ $img->is_primary ? '1' : '0' }}" style="width:72px;height:72px;cursor:pointer;overflow:hidden;">
                                <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?? $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                            </button>
                        @endforeach
                    </div>
                    <div class="mt-3 small text-muted" id="primaryImageNote">
                        {{ $primary ? 'Primary image is highlighted. Click a thumbnail to preview.' : 'Click a thumbnail to preview.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-7 col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-1">Product Information</h5><small class="text-muted">Core details and inventory.</small></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr><td class="text-muted" style="width:35%;">Product Name</td><td class="fw-semibold">{{ $product->name }}</td></tr>
                            <tr><td class="text-muted">Category</td><td>{{ $product->category?->name ?? '—' }}</td></tr>
                            <tr><td class="text-muted">SKU</td><td>{{ $product->sku ?: '—' }}</td></tr>
                            <tr><td class="text-muted">Slug</td><td class="text-break">{{ $product->slug }}</td></tr>
                            <tr><td class="text-muted">Price</td><td class="fw-semibold text-primary">PKR {{ number_format((float)$product->price) }}</td></tr>
                            <tr><td class="text-muted">Compare Price</td><td>{{ $product->compare_at_price ? 'PKR '.number_format((float)$product->compare_at_price) : '—' }}</td></tr>
                            <tr><td class="text-muted">Stock</td><td><span class="badge {{ $product->stock > 0 ? 'bg-label-success' : 'bg-label-danger' }}">{{ $product->stock }}</span></td></tr>
                            <tr><td class="text-muted">Status</td><td>@if($product->is_active)<span class="badge bg-label-success">Active</span>@else<span class="badge bg-label-secondary">Inactive</span>@endif</td></tr>
                            <tr><td class="text-muted">Featured</td><td>@if($product->is_featured)<span class="badge bg-label-warning">Yes</span>@else<span class="text-muted">No</span>@endif</td></tr>
                            <tr><td class="text-muted">New Arrival</td><td>@if($product->is_new)<span class="badge bg-label-info">Yes</span>@else<span class="text-muted">No</span>@endif</td></tr>
                            <tr><td class="text-muted">Material</td><td>{{ $product->material ?: '—' }}</td></tr>
                            <tr><td class="text-muted">Dimensions</td><td>{{ $product->dimensions ?: '—' }}</td></tr>
                            <tr><td class="text-muted">Care Instructions</td><td>{{ $product->care_instructions ?: '—' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-1">Description</h5><small class="text-muted">Storefront product content.</small></div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="text-muted small mb-1">Short Description</div>
                    <div>{{ $product->short_description ?: '—' }}</div>
                </div>
                <div>
                    <div class="text-muted small mb-1">Full Description</div>
                    <div style="white-space:pre-line;">{{ $product->description ?: '—' }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-1">SEO</h5><small class="text-muted">Search metadata.</small></div>
                    <div class="card-body">
                        <div class="mb-3"><div class="text-muted small mb-1">SEO Title</div><div>{{ $product->seo_title ?: '—' }}</div></div>
                        <div><div class="text-muted small mb-1">SEO Description</div><div>{{ $product->seo_description ?: '—' }}</div></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-1">Timestamps</h5><small class="text-muted">Record history.</small></div>
                    <div class="card-body">
                        <div class="mb-3"><div class="text-muted small mb-1">Created</div><div>{{ $product->created_at?->format('d M Y, h:i A') ?: '—' }}</div></div>
                        <div><div class="text-muted small mb-1">Last Updated</div><div>{{ $product->updated_at?->format('d M Y, h:i A') ?: '—' }}</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($product->variations->count())
<div class="card mt-4">
    <div class="card-header"><h5 class="mb-1">Variations</h5><small class="text-muted">Available product variants.</small></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Sort</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($product->variations as $v)
                    <tr>
                        <td class="fw-medium">{{ $v->name }}</td>
                        <td>{{ $v->sku ?: '—' }}</td>
                        <td>{{ $v->price !== null ? 'PKR '.number_format((float)$v->price) : '—' }}</td>
                        <td>{{ $v->stock }}</td>
                        <td>{{ $v->sort_order }}</td>
                        <td>{!! $v->is_active ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-secondary">Inactive</span>' !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('css')
<style>
.product-thumb{opacity:.7;transition:.15s ease;}
.product-thumb:hover,.product-thumb.thumb-active{opacity:1;border-color:#7367f0 !important;box-shadow:0 0 0 2px rgba(115,103,240,.18);}
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('.product-thumb').forEach(function(btn){
    btn.addEventListener('click', function(){
        var src = this.getAttribute('data-src');
        var main = document.getElementById('productMainImage');
        if (main && src) { main.src = src; }
        document.querySelectorAll('.product-thumb').forEach(function(b){ b.classList.remove('thumb-active'); });
        this.classList.add('thumb-active');
        var note = document.getElementById('primaryImageNote');
        if (note) { note.textContent = this.getAttribute('data-primary') === '1' ? 'This is the primary image.' : 'Previewing gallery image. Primary image is set from the edit page.'; }
    });
});
</script>
@endpush
