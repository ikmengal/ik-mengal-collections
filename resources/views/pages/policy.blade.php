@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title) . ' — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $page->seo_description ?: $page->excerpt)

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?: 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=1800&auto=format&fit=crop' }}" alt="{{ $page->title }}" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>{{ $page->title }}</span></div>
            <span class="section-eyebrow">Policy</span>
            <h1>{{ $page->title }}</h1>
            <p>{{ $page->excerpt }}</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="policy-card content-prose">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
