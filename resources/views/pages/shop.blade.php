@extends('layouts.app')
@section('title', ($activeCategory->name ?? 'Shop') . ' — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $activeCategory->description ?? 'Shop traditional handmade Balochi crafts by IK MENGAL.')

@section('content')
    <section class="page-hero">
        <img src="{{ $activeCategory->image ?? 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $activeCategory->name ?? 'Shop' }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>{{ $activeCategory->name ?? 'Shop' }}</span></div>
            <span class="section-eyebrow">The Collection</span>
            <h1>@if(!empty($searchQuery))Search results for "{{ $searchQuery }}"@else{{ $activeCategory->name ?? ($siteSettings['shop_page_title'] ?? 'Shop All Products') }}@endif</h1>
            <p>@if(!empty($searchQuery))Showing products matching "{{ $searchQuery }}".@else{{ $activeCategory->description ?? 'Explore our collection of traditional handmade crafts, created with heritage and heart.' }}@endif</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="filter-bar d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('shop.index') }}" class="category-pill {{ !isset($activeCategory) ? 'active' : '' }}">All</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('shop.category', $cat->slug) }}" class="category-pill {{ isset($activeCategory) && $activeCategory->id === $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
                <form method="GET" action="{{ route('shop.index') }}" class="d-flex gap-2 align-items-center">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    <label class="small text-muted text-nowrap">Sort by</label>
                    <select name="sort" class="form-select" style="min-width:180px;" onchange="this.form.submit()">
                        <option value="latest" {{ ($sort ?? '') === 'latest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ ($sort ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ ($sort ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ ($sort ?? '') === 'name' ? 'selected' : '' }}>Name</option>
                    </select>
                </form>
            </div>

            @if($products->count())
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-6 col-lg-3">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h4 class="serif">No products found</h4>
                    <p class="mb-3">Try browsing another category or view the full collection.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand">{{ $siteSettings['all_products_label'] ?? 'View All Products' }}</a>
                </div>
            @endif
        </div>
    </section>
@endsection
