@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title) . ' - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $page->seo_description ?: $page->excerpt)

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?: 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $page->title }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>{{ $page->title }}</span></div>
            <span class="section-eyebrow">{{ $siteSettings['policy_eyebrow'] ?? 'Policy' }}</span>
            <h1>{{ $page->title }}</h1>
            <p>{{ $page->excerpt ?: ($siteSettings['policy_subtitle'] ?? 'Please read this information carefully.') }}</p>
        </div>
    </section>

    <section class="section-pad" style="background:#f8f5f1;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="policy-card bg-white border" style="padding:2.25rem 2rem; box-shadow:0 8px 28px rgba(48,39,32,.04);">
                        @if($page->updated_at)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                                <div class="small text-muted">
                                    <span class="fw-semibold" style="color:#302720;">{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}</span>
                                    <span class="mx-2">|</span>
                                    <span>{{ $page->title }}</span>
                                </div>
                                <div class="small text-muted">Last updated: {{ $page->updated_at->format('d M Y') }}</div>
                            </div>
                        @endif

                        <div class="content-prose policy-content">
                            {!! $page->content !!}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                        <a href="{{ route('home') }}" class="btn btn-outline-brand">Back to Home</a>
                        <div class="d-flex flex-wrap gap-3 small">
                            <a href="{{ route('policy.shipping') }}" class="text-decoration-underline" style="color:#8C593C;">Shipping Policy</a>
                            <a href="{{ route('policy.return') }}" class="text-decoration-underline" style="color:#8C593C;">Return Policy</a>
                            <a href="{{ route('policy.privacy') }}" class="text-decoration-underline" style="color:#8C593C;">Privacy Policy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .policy-content { color:#4f473f; line-height:1.85; font-size:1rem; }
        .policy-content h2, .policy-content h3, .policy-content h4 { color:#302720; margin-top:1.75rem; margin-bottom:.75rem; font-family: 'Cormorant Garamond', serif; }
        .policy-content h2 { font-size:2rem; }
        .policy-content h3 { font-size:1.5rem; }
        .policy-content p { margin-bottom:1rem; }
        .policy-content ul, .policy-content ol { padding-left:1.25rem; margin-bottom:1rem; }
        .policy-content li { margin-bottom:.45rem; }
        .policy-content a { color:#8C593C; }
        .policy-content strong { color:#302720; }
        .policy-content hr { margin:1.5rem 0; opacity:.12; }
        @media (max-width: 767px){ .policy-card{ padding:1.25rem !important; } }
    </style>
@endsection
