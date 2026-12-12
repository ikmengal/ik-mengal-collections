@extends('layouts.app')
@section('title', ($page->seo_title ?? 'FAQs') . ' - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?? 'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=1800&auto=format&fit=crop' }}" alt="FAQs" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>FAQs</span></div>
            <span class="section-eyebrow">{{ $page->subtitle ?? 'Help & Information' }}</span>
            <h1>{{ $page->title ?? 'Frequently Asked Questions' }}</h1>
            <p>{{ $page->excerpt ?? 'Answers to common questions about our handmade products, orders, and delivery.' }}</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="accordion" id="faqAccordion">
                        @forelse($faqs as $faq)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $faq->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="faq-{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">{!! nl2br(e($faq->answer)) !!}</div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><p class="mb-0">FAQs will appear here soon.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
