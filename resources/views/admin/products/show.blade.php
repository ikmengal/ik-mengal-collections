@extends('admin.layouts.master')
@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <h4 class="mb-0" style="font-weight:700; color:#2f2a25;">{{ $product->name }}</h4>
            @if($product->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-secondary">Inactive</span>
            @endif
            @if($product->is_featured)<span class="badge" style="background:#efe3d2;color:#8c593c;">Featured</span>@endif
            @if($product->is_new)<span class="badge" style="background:#e7efe9;color:#35483b;">New</span>@endif
        </div>
        <div class="text-muted small">SKU: {{ $product->sku ?: 'â€”' }} <span class="mx-2">|</span> Slug: {{ $product->slug }}</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @can('products.edit')
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-brand btn-sm">Edit Product</a>
        @endcan
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-0 btn-sm">Back to Products</a>
    </div>
</div>

@if(session('success'))<div class="alert alert-success rounded-0">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger rounded-0">{{ session('error') }}</div>@endif

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius:0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Product Gallery</h6>
                    <span class="text-muted small">{{ $product->images->count() }} image(s)</span>
                </div>
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $mainUrl = $primary?->image_path;
                @endphp
                <div class="bg-light border d-flex align-items-center justify-content-center mb-3" style="min-height:360px; overflow:hidden;">
                    @if($mainUrl)
                        <img id="productMainImage" src="{{ $mainUrl }}" alt="{{ $product->name }}" style="width:100%; max-height:420px; object-fit:cover;">
                    @else
                        <div class="text-center text-muted py-5">
                            <div style="font-size:2rem; line-height:1;">&#9634;</div>
                            <div class="mt-2">No product image</div>
                        </div>
                    @endif
                </div>
                @if($product->images->count())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->images as $img)
                            <button type="button" class="p-0 border bg-white product-thumb {{ $primary && $primary->id === $img->id ? 'thumb-active' : '' }}" data-src="{{ $img->image_path }}" data-primary="{{ $img->is_primary ? '1' : '0' }}" style="width:72px;height:72px;cursor:pointer;">
                                <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?? $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                            </button>
                        @endforeach
                    </div>
                    <div class="mt-3 small text-muted">
                        <span id="primaryImageNote">
                            @if($primary)
                                Primary image is highlighted. Click a thumbnail to preview.
                            @endif
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4" style="border-radius:0;">
            <div class="card-body">
                <h6 class="mb-3">Product Information</h6>
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted small">Product Name</div><div class="fw-semibold">{{ $product->name }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">SKU</div><div class="fw-semibold">{{ $product->sku ?: 'â€”' }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Slug</div><div>{{ $product->slug }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Category</div><div>{{ $product->category?->name ?? 'â€”' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Price</div><div class="fw-semibold">PKR {{ number_format((float)$product->price) }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Sale / Compare Price</div><div>{{ $product->compare_at_price ? 'PKR '.number_format((float)$product->compare_at_price) : 'â€”' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Stock Quantity</div><div><span class="badge {{ $product->stock > 0 ? 'bg-light text-dark border' : 'bg-danger' }}">{{ $product->stock }}</span></div></div>
                    <div class="col-md-4"><div class="text-muted small">Featured</div><div>{{ $product->is_featured ? 'Yes' : 'No' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Status</div><div>{{ $product->is_active ? 'Active' : 'Inactive' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">New Arrival</div><div>{{ $product->is_new ? 'Yes' : 'No' }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Material</div><div>{{ $product->material ?: 'â€”' }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Dimensions</div><div>{{ $product->dimensions ?: 'â€”' }}</div></div>
                    <div class="col-12"><div class="text-muted small">Care Instructions</div><div>{{ $product->care_instructions ?: 'â€”' }}</div></div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:0;">
            <div class="card-body">
                <h6 class="mb-3">Descriptions</h6>
                <div class="mb-3">
                    <div class="text-muted small mb-1">Short Description</div>
                    <div>{{ $product->short_description ?: 'â€”' }}</div>
                </div>
                <div>
                    <div class="text-muted small mb-1">Full Description</div>
                    <div style="white-space:pre-line;">{{ $product->description ?: 'â€”' }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:0;"><div class="card-body">
                    <h6 class="mb-3">SEO Information</h6>
                    <div class="mb-3"><div class="text-muted small mb-1">SEO Title</div><div>{{ $product->seo_title ?: 'â€”' }}</div></div>
                    <div><div class="text-muted small mb-1">SEO Description</div><div>{{ $product->seo_description ?: 'â€”' }}</div></div>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:0;"><div class="card-body">
                    <h6 class="mb-3">Timestamps</h6>
                    <div class="mb-3"><div class="text-muted small mb-1">Created</div><div>{{ $product->created_at?->format('M d, Y h:i A') ?: 'â€”' }}</div></div>
                    <div><div class="text-muted small mb-1">Last Updated</div><div>{{ $product->updated_at?->format('M d, Y h:i A') ?: 'â€”' }}</div></div>
                </div></div>
            </div>
        </div>
    </div>
</div>

@if($product->variations->count())
<div class="card border-0 shadow-sm mt-4" style="border-radius:0;">
    <div class="card-body">
        <h6 class="mb-3">Variations</h6>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Sort</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($product->variations as $v)
                        <tr>
                            <td>{{ $v->name }}</td>
                            <td>{{ $v->sku ?: 'â€”' }}</td>
                            <td>{{ $v->price !== null ? 'PKR '.number_format((float)$v->price) : 'â€”' }}</td>
                            <td>{{ $v->stock }}</td>
                            <td>{{ $v->sort_order }}</td>
                            <td>{!! $v->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

@push('css')
<style>
    .product-thumb { opacity: .75; transition: .15s ease; }
    .product-thumb:hover, .product-thumb.thumb-active { opacity: 1; border-color: #8C593C !important; box-shadow: 0 0 0 1px #8C593C; }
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
        if (note) { note.textContent = this.getAttribute('data-primary') === '1' ? 'This is the primary image.' : 'Previewing gallery image. Primary image is marked in the edit screen.'; }
    });
});
</script>
@endpush

