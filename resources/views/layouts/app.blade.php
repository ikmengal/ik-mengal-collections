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
    <meta property="og:title" content="@yield('title', ($siteSettings['brand_name'] ?? 'IK MENGAL') . ' - ' . ($siteSettings['tagline'] ?? 'Traditional Handmade Crafts'))">
    <meta property="og:description" content="@yield('meta_description', $siteSettings['meta_description'] ?? 'Discover premium traditional handmade crafts by IK MENGAL. Balochi cushions, dastarkhwan, riliyan, handmade pillows, bags and more.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:image" content="@yield('og_image', $siteSettings['logo'] ?? asset('favicon.ico'))">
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

    @php
        $wa = $siteSettings['whatsapp_url'] ?? '';
        $phoneLink = !empty($siteSettings['phone']) ? 'tel:'.preg_replace('/\s+/', '', $siteSettings['phone']) : '';
    @endphp
    <div class="floating-actions" aria-label="Quick actions">
        @if(!empty($wa))
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="floating-action floating-action-whatsapp" aria-label="WhatsApp" title="WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
        @endif
        @if(!empty($phoneLink))
            <a href="{{ $phoneLink }}" class="floating-action floating-action-phone" aria-label="Call" title="Call">
                <i class="bi bi-telephone"></i>
            </a>
        @endif
        <button type="button" class="floating-action floating-action-top" id="scrollTopBtn" aria-label="Scroll to top" title="Back to top">
            <i class="bi bi-arrow-up"></i>
        </button>
    </div>

    <style>
        .floating-actions{position:fixed;right:18px;bottom:18px;display:flex;flex-direction:column;gap:10px;z-index:1050}
        .floating-action{width:48px;height:48px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;border:0;box-shadow:0 10px 24px rgba(48,39,32,.18);text-decoration:none;cursor:pointer;transition:transform .2s ease,opacity .2s ease,background-color .2s ease}
        .floating-action:hover{transform:translateY(-2px)}
        .floating-action-whatsapp{background:#25D366;color:#fff;font-size:1.3rem}
        .floating-action-whatsapp:hover{color:#fff;background:#1fb858}
        .floating-action-phone{background:#35483B;color:#fff;font-size:1.15rem}
        .floating-action-phone:hover{color:#fff;background:#2a3a2f}
        .floating-action-top{background:#8C593C;color:#fff;font-size:1.1rem;opacity:0;visibility:hidden;pointer-events:none}
        .floating-action-top.show{opacity:1;visibility:visible;pointer-events:auto}
        .floating-action-top:hover{background:#744a32;color:#fff}
        @media (max-width: 767px){.floating-actions{right:14px;bottom:14px}.floating-action{width:44px;height:44px}}
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/site.js') }}"></script>
    <script>
        (function () {
            var btn = document.getElementById('scrollTopBtn');
            if (!btn) return;
            var toggle = function () {
                if (window.scrollY > 300) btn.classList.add('show');
                else btn.classList.remove('show');
            };
            window.addEventListener('scroll', toggle, { passive: true });
            toggle();
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
