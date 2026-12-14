<nav class="site-nav navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand brand-mark" href="{{ route('home') }}">
            @if(!empty($siteSettings['logo']))
                <img src="{{ $siteSettings['logo'] }}" alt="{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}" class="brand-logo">
            @else
                <span class="brand-name">{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}</span>
                <span class="brand-tagline">{{ $siteSettings['brand_tagline'] ?? 'Traditional Handmade Crafts' }}</span>
            @endif
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ $siteSettings['nav_home_label'] ?? 'Home' }}</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ $siteSettings['nav_shop_label'] ?? 'Shop' }}</a>
                    <ul class="dropdown-menu rounded-0 border-0 shadow-sm">
                        <li><a class="dropdown-item" href="{{ route('shop.index') }}">{{ $siteSettings['nav_all_products_label'] ?? 'All Products' }}</a></li>
                        @foreach($navCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ $siteSettings['nav_about_label'] ?? 'Our Brand' }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('craftsmanship') ? 'active' : '' }}" href="{{ route('craftsmanship') }}">{{ $siteSettings['nav_craftsmanship_label'] ?? 'Craftsmanship' }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ $siteSettings['nav_contact_label'] ?? 'Contact' }}</a></li>
            </ul>
            <div class="nav-actions d-flex align-items-center gap-3">
                <button class="btn btn-link nav-icon p-0" type="button" data-bs-toggle="collapse" data-bs-target="#navSearch" aria-expanded="false" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
                <a class="nav-icon position-relative" href="{{ route('cart.index') }}" aria-label="Cart">
                    <i class="bi bi-bag"></i>
                    <span class="cart-count-badge">{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </div>
    <div class="collapse nav-search-wrap" id="navSearch">
        <div class="container py-3">
            <form action="{{ route('shop.index') }}" method="GET" class="nav-search-form">
                <div class="input-group">
                    <input type="text" name="q" class="form-control rounded-0" placeholder="{{ $siteSettings['search_placeholder'] ?? 'Search for cushions, riliyan, bags...' }}" value="{{ request('q') }}">
                    <button class="btn btn-brand" type="submit">Search</button>
                </div>
            </form>
        </div>
    </div>
</nav>
