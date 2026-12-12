@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title) . ' - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $page->seo_description ?: $page->excerpt)

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?: 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $page->title }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>{{ $page->title }}</span></div>
            <span class="section-eyebrow">{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}</span>
            <h1>{{ $page->title }}</h1>
            <p>{{ $page->excerpt }}</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-6">
                    <div class="story-media" style="min-height:560px;">
                        <img src="{{ $page->hero_image ?: 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=1200&auto=format&fit=crop' }}" alt="{{ $page->title }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="section-eyebrow">{{ $page->subtitle ?? 'Our Story' }}</span>
                    <h2 class="section-title">{{ $page->title ?? 'Heritage, Woven with Purpose' }}</h2>
                    <div class="content-prose">
                        {!! $page->content !!}
                    </div>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand mt-3">Explore the Collection</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-cream">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 h-100" style="background:var(--ivory); border:1px solid var(--line);">
                        <i class="bi bi-heart" style="font-size:1.5rem;color:var(--terracotta);"></i>
                        <h4 class="mt-3 mb-2" style="font-size:1.7rem;">Made with Soul</h4>
                        <p class="mb-0" style="color:#5f564d;">Every piece carries the patience, pride, and personal touch of the artisan who made it.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100" style="background:var(--ivory); border:1px solid var(--line);">
                        <i class="bi bi-globe2" style="font-size:1.5rem;color:var(--terracotta);"></i>
                        <h4 class="mt-3 mb-2" style="font-size:1.7rem;">Rooted in Culture</h4>
                        <p class="mb-0" style="color:#5f564d;">Our designs honor Balochi traditions while fitting beautifully into modern homes.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100" style="background:var(--ivory); border:1px solid var(--line);">
                        <i class="bi bi-star" style="font-size:1.5rem;color:var(--terracotta);"></i>
                        <h4 class="mt-3 mb-2" style="font-size:1.7rem;">Built to Last</h4>
                        <p class="mb-0" style="color:#5f564d;">We focus on quality materials and thoughtful construction so your pieces can be treasured for years.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
