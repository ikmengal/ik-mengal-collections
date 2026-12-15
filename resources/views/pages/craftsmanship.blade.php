@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title) . ' - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $page->seo_description ?: $page->excerpt)

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?: 'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $page->title }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>{{ $page->title }}</span></div>
            <span class="section-eyebrow">{{ $page->subtitle ?? 'The Making' }}</span>
            <h1>{{ $page->title }}</h1>
            <p>{{ $page->excerpt }}</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <span class="section-eyebrow">{{ $page->subtitle ?? 'Handmade Process' }}</span>
                    <h2 class="section-title">{{ $page->title ?? 'The Beauty of Slow Craft' }}</h2>
                    <div class="content-prose">{!! $page->content !!}</div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="story-media" style="min-height:320px;"><img src="{{ $siteSettings['craftsmanship_image_1'] ?? 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?q=80&w=900&auto=format&fit=crop' }}" alt="{{ $siteSettings['craftsmanship_image_1_alt'] ?? 'Handmade texture' }}" loading="lazy"></div>
                        </div>
                        <div class="col-6">
                            <div class="story-media" style="min-height:320px; margin-top:2rem;"><img src="{{ $siteSettings['craftsmanship_image_2'] ?? 'https://images.unsplash.com/photo-1579656381226-5fc0f0100c3b?q=80&w=900&auto=format&fit=crop' }}" alt="{{ $siteSettings['craftsmanship_image_2_alt'] ?? 'Craft detail' }}" loading="lazy"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-cream">
        <div class="container">
            <div class="text-center mb-4 mb-lg-5">
                <span class="section-eyebrow">What Makes It Special</span>
                <h2 class="section-title">Crafted with Intention</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-3">
                        <i class="bi bi-scissors" style="font-size:1.8rem;color:var(--terracotta);"></i>
                        <h5 class="mt-3" style="font-family:var(--sans);font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Hand-Cut & Stitched</h5>
                        <p class="small text-muted mb-0">Every piece is shaped and stitched by hand, not by mass production.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-3">
                        <i class="bi bi-palette" style="font-size:1.8rem;color:var(--terracotta);"></i>
                        <h5 class="mt-3" style="font-family:var(--sans);font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Cultural Motifs</h5>
                        <p class="small text-muted mb-0">Patterns inspired by Balochi identity, landscape, and tradition.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-3">
                        <i class="bi bi-hourglass-split" style="font-size:1.8rem;color:var(--terracotta);"></i>
                        <h5 class="mt-3" style="font-family:var(--sans);font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Patient Making</h5>
                        <p class="small text-muted mb-0">We value the time it takes to make something truly meaningful.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-3">
                        <i class="bi bi-house-heart" style="font-size:1.8rem;color:var(--terracotta);"></i>
                        <h5 class="mt-3" style="font-family:var(--sans);font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Made for Living</h5>
                        <p class="small text-muted mb-0">Beautiful pieces designed to be used, loved, and kept.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
