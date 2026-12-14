<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($siteSettings['brand_name'] ?? 'IK MENGAL') . ' - ' . ($siteSettings['tagline'] ?? 'Traditional Handmade Crafts'))</title>
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ $siteSettings['favicon'] }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ $siteSettings['favicon'] }}">
    @endif
    <meta name="description" content="@yield('meta_description', $siteSettings['meta_description'] ?? 'Discover premium traditional handmade crafts by IK MENGAL. Balochi cushions, dastarkhwan, riliyan, handmade pillows, bags and more.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
    <style>
        :root {
            --ivory: {{ $siteSettings['color_ivory'] ?? '#F5EFE5' }};
            --terracotta: {{ $siteSettings['color_terracotta'] ?? '#8C593C' }};
            --forest: {{ $siteSettings['color_forest'] ?? '#35483B' }};
            --gold: {{ $siteSettings['color_gold'] ?? '#B58A53' }};
            --brown: {{ $siteSettings['color_brown'] ?? '#302720' }};
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="announcement-bar">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <span class="announcement-text">{{ $siteSettings['announcement_text'] ?? 'Handcrafted with heritage • Free shipping on orders over PKR 15,000' }}</span>
            <div class="announcement-links d-none d-md-flex gap-3">
                @if(!empty($siteSettings['phone']))
                    <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone']) }}"><i class="bi bi-telephone me-1"></i>{{ $siteSettings['phone'] }}</a>
                @endif
                <a href="{{ route('track-order.index') }}"><i class="bi bi-truck me-1"></i>{{ $siteSettings['track_order_label'] ?? 'Track Order' }}</a>
            </div>
        </div>
    </div>

    @include('partials.nav')

    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show rounded-0 border-0 shadow-sm site-alert" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show rounded-0 border-0 shadow-sm site-alert" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/site.js') }}"></script>
    @stack('scripts')
</body>
</html>
