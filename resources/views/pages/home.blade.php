@extends('layouts.app')

@section('title', ($siteSettings['brand_name'] ?? 'IK MENGAL') . ' â€” Traditional Handmade Crafts')

@section('content')
@php
    $heroSection = $sections['hero'] ?? null;
    $featuredSection = $sections['featured_collections'] ?? null;
    $bestSection = $sections['best_sellers'] ?? null;
    $storySection = $sections['brand_story'] ?? null;
    $newSection = $sections['new_arrivals'] ?? null;
    $craftSection = $sections['craftsmanship'] ?? null;
    $testSection = $sections['testimonials'] ?? null;
    $instaSection = $sections['instagram'] ?? null;
    $newsSection = $sections['newsletter'] ?? null;
@endphp
    {{-- Hero --}}
    <section class="hero-section">
        @if($hero->count() > 0)
            <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="5500">
                @if($hero->count() > 1)
                    <div class="carousel-indicators">
                        @foreach($hero as $i => $slide)
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
                <div class="carousel-inner">
                    @foreach($hero as $i => $slide)
                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            <div class="hero-slide">
                                <img src="{{ $slide->image }}" alt="{{ $slide->title }}" class="hero-slide-bg">
                                <div class="hero-overlay"></div>
                                <div class="container">
                                    <div class="hero-content">
                                        <span class="hero-eyebrow">{{ $slide->subtitle ?: ($siteSettings['hero_eyebrow'] ?? 'Handmade in Balochistan') }}</span>
                                        <h1 class="hero-title">{{ $slide->title }}</h1>
                                        <p class="hero-text">{{ $slide->description }}</p>
                                        <div class="d-flex gap-3 flex-wrap">
                                            <a href="{{ $slide->button_link ?: route('shop.index') }}" class="btn btn-brand">{{ $slide->button_text ?: ($siteSettings['hero_button_text'] ?? 'Shop the Collection') }}</a>
                                            <a href="{{ route('about') }}" class="btn btn-outline-light-brand">{{ $siteSettings['hero_secondary_button_text'] ?? 'Our Story' }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($hero->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
                @endif
            </div>
        @else
            <div class="hero-slide">
                <img src="https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop" alt="IK MENGAL handmade crafts" class="hero-slide-bg">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <span class="hero-eyebrow">{{ $siteSettings['hero_eyebrow'] ?? 'Handmade in Balochistan' }}</span>
                        <h1 class="hero-title">{{ $siteSettings['hero_heading'] ?? 'Where Heritage Meets Handcraft' }}</h1>
                        <p class="hero-text">{{ $siteSettings['hero_subheading'] ?? 'Discover timeless Balochi textiles, hand-stitched by artisans who carry generations of tradition in every thread.' }}</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('shop.index') }}" class="btn btn-brand">{{ $siteSettings['hero_button_text'] ?? 'Shop the Collection' }}</a>
                            <a href="{{ $siteSettings['hero_button_link'] ?? route('about') }}" class="btn btn-outline-light-brand">{{ $siteSettings['hero_secondary_button_text'] ?? 'Our Story' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- Trust strip --}}
    <section class="trust-strip">
        <div class="container">
            <div class="row g-0">
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi {{ $siteSettings['trust_1_icon'] ?? 'bi-hand-thumbs-up' }}"></i><h6>{{ $siteSettings['trust_1_title'] ?? 'Handmade' }}</h6><p>{{ $siteSettings['trust_1_text'] ?? 'Crafted by skilled artisans' }}</p></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi {{ $siteSettings['trust_2_icon'] ?? 'bi-gem' }}"></i><h6>{{ $siteSettings['trust_2_title'] ?? 'Authentic' }}</h6><p>{{ $siteSettings['trust_2_text'] ?? 'Rooted in Balochi tradition' }}</p></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi {{ $siteSettings['trust_3_icon'] ?? 'bi-truck' }}"></i><h6>{{ $siteSettings['trust_3_title'] ?? 'Nationwide Delivery' }}</h6><p>{{ $siteSettings['trust_3_text'] ?? 'Shipping across Pakistan' }}</p></div></div>
                <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi {{ $siteSettings['trust_4_icon'] ?? 'bi-heart' }}"></i><h6>{{ $siteSettings['trust_4_title'] ?? 'Made with Care' }}</h6><p>{{ $siteSettings['trust_4_text'] ?? 'Quality you can feel' }}</p></div></div>
            </div>
        </div>
    </section>

    @if($featuredSection?->is_active ?? true)
    {{-- Featured Collections --}}
    <section class="section-pad">
        <div class="container">
            <div class="row align-items-end mb-4 mb-lg-5">
                <div class="col-lg-7">
                    <span class="section-eyebrow">{{ $featuredSection->subtitle ?? 'Featured Collections' }}</span>
                    <h2 class="section-title">{!! nl2br(e($featuredSection->title ?? "Crafted for the Home,
Rooted in Culture")) !!}</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="section-lead ms-lg-auto">{{ $featuredSection->content ?? 'Explore our signature categories, each one carrying the texture, color, and spirit of Balochi craftsmanship.' }}</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach($featuredCategories as $category)
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('shop.category', $category->slug) }}" class="category-card">
                            <img src="{{ $category->image ?: 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1200&auto=format&fit=crop' }}" alt="{{ $category->name }}" loading="lazy">
                            <div class="category-card-overlay">
                                <span class="cat-eyebrow">Collection</span>
                                <h3>{{ $category->name }}</h3>
                                <span class="cat-link"><span>Explore</span> <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @endif

    @if($bestSection?->is_active ?? true)
    {{-- Best Sellers --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 mb-lg-5">
                <div>
                    <span class="section-eyebrow">{{ $bestSection->subtitle ?? 'Best Sellers' }}</span>
                    <h2 class="section-title mb-0">{{ $bestSection->title ?? 'Loved for Their Story' }}</h2>
                </div>
                <a href="{{ $bestSection->button_link ?? route('shop.index') }}" class="btn btn-outline-brand">{{ $bestSection->button_text ?? 'View All Products' }}</a>
            </div>
            <div class="row g-4">
                @forelse($bestSellers as $product)
                    <div class="col-6 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12"><div class="empty-state"><i class="bi bi-bag"></i><p class="mb-0">Products will appear here once added.</p></div></div>
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if($storySection?->is_active ?? true)
    {{-- Brand Story --}}
    <section class="section-pad">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="story-media">
                        <img src="{{ $storySection->image ?: ($brandStory->hero_image ?? 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=1200&auto=format&fit=crop') }}" alt="{{ $storySection->title ?? ($brandStory->title ?? 'IK MENGAL brand story') }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="story-content ps-lg-4">
                        <div class="story-stamp">Hand<br>Made</div>
                        <span class="section-eyebrow">Our Brand</span>
                        <h2 class="section-title">{{ $brandStory->title ?? 'A Story Woven by Hand' }}</h2>
                        <p class="section-lead mb-4">{{ $brandStory->excerpt ?? 'IK MENGAL celebrates the living craft traditions of Balochistan. We work with artisans whose hands carry generations of knowledge â€” creating pieces that bring warmth, culture, and meaning into modern homes.' }}</p>
                        <div class="content-prose mb-4">
                            {!! \Illuminate\Support\Str::limit(strip_tags($brandStory->content ?? ''), 280) !!}
                        </div>
                        <a href="{{ $storySection->button_link ?? route('about') }}" class="btn btn-outline-brand">{{ $storySection->button_text ?? 'Discover Our Story' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @endif

    @if($newSection?->is_active ?? true)
    {{-- New Arrivals --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="text-center mb-4 mb-lg-5">
                <span class="section-eyebrow">{{ $newSection->subtitle ?? 'New Arrivals' }}</span>
                <h2 class="section-title">{{ $newSection->title ?? "Fresh from the Artisan's Hands" }}</h2>
                <p class="section-lead mx-auto">{{ $newSection->content ?? 'New pieces, same devotion to craft. Discover the latest additions to our handmade collection.' }}</p>
            </div>
            <div class="row g-4">
                @forelse($newArrivals as $product)
                    <div class="col-6 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    @foreach($bestSellers->take(4) as $product)
                        <div class="col-6 col-lg-3">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if($craftSection?->is_active ?? true)
    {{-- Craftsmanship --}}
    <section class="section-pad">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5 order-lg-2">
                    <div class="story-media">
                        <img src="{{ $craftSection->image ?: ($craftsmanship->hero_image ?? 'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1200&auto=format&fit=crop') }}" alt="{{ $craftSection->title ?? 'Traditional craftsmanship' }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-7 order-lg-1">
                    <span class="section-eyebrow">{{ $craftSection->subtitle ?? 'Traditional Craftsmanship' }}</span>
                    <h2 class="section-title">{!! nl2br(e($craftSection->title ?? "Made Slowly.
Made Beautifully.")) !!}</h2>
                    <p class="section-lead mb-4">{{ $craftSection->content ?? ($craftsmanship->excerpt ?? 'Every IK MENGAL piece passes through patient hands. We honor traditional techniques that give each textile its character, texture, and soul.') }}</p>
                    <div class="row g-0">
                        <div class="col-md-6 pe-md-4">
                            <div class="craft-feature">
                                <h5>Hand Embroidery</h5>
                                <p>Intricate motifs stitched by artisans using time-honored Balochi techniques.</p>
                            </div>
                        </div>
                        <div class="col-md-6 pe-md-4">
                            <div class="craft-feature">
                                <h5>Natural Materials</h5>
                                <p>Carefully chosen fabrics and threads that feel honest, durable, and beautiful.</p>
                            </div>
                        </div>
                        <div class="col-md-6 pe-md-4">
                            <div class="craft-feature">
                                <h5>Cultural Heritage</h5>
                                <p>Designs inspired by the colors, landscapes, and stories of Balochistan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 pe-md-4">
                            <div class="craft-feature">
                                <h5>Made to Last</h5>
                                <p>Thoughtful construction that brings lasting beauty to everyday living.</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ $craftSection->button_link ?? route('craftsmanship') }}" class="btn btn-outline-brand mt-4">{{ $craftSection->button_text ?? 'Learn More' }}</a>
                </div>
            </div>
        </div>
    </section>

    @endif

    @if($testSection?->is_active ?? true)
    {{-- Testimonials --}}
    <section class="section-pad bg-cream overflow-hidden">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 mb-lg-5">
                <div class="text-center text-md-start">
                    <span class="section-eyebrow">{{ $testSection->subtitle ?? 'Customer Love' }}</span>
                    <h2 class="section-title mb-2">{{ $testSection->title ?? 'Words from Our Community' }}</h2>
                    <p class="section-lead mb-0">Trusted by customers who love handmade quality and traditional craftsmanship.</p>
                </div>
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <button type="button" class="testimonial-nav-btn testimonial-prev" aria-label="Previous">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button type="button" class="testimonial-nav-btn testimonial-next" aria-label="Next">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="swiper testimonial-swiper">
                <div class="swiper-wrapper">
                    @foreach($testimonials as $testimonial)
                        <div class="swiper-slide h-auto">
                            <div class="testimonial-card h-100">
                                <div class="testimonial-stars mb-3">
                                    @for($s = 0; $s < 5; $s++)
                                        <i class="bi {{ $s < $testimonial->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </div>
                                <p class="testimonial-quote mb-4">"{{ $testimonial->quote }}"</p>
                                <div class="d-flex align-items-center gap-3 mt-auto">
                                    @if(!empty($testimonial->avatar))
                                        <img src="{{ $testimonial->avatar }}" alt="{{ $testimonial->name }}" class="rounded-circle flex-shrink-0" style="width:52px;height:52px;object-fit:cover;border:2px solid #efe6d8;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-semibold flex-shrink-0" style="width:52px;height:52px;background:#efe6d8;color:#5f564d;">
                                            {{ strtoupper(substr($testimonial->name,0,1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="testimonial-author mb-0">{{ $testimonial->name }}</p>
                                        <p class="testimonial-location mb-0">{{ $testimonial->location ?: 'Verified Customer' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="testimonial-pagination mt-4"></div>
            </div>
        </div>
    </section>

    @endif

    @if($instaSection?->is_active ?? true)
    {{-- Instagram / Gallery --}}
    <section class="section-pad pb-0">
        <div class="container">
            <div class="text-center mb-4 mb-lg-5">
                <span class="section-eyebrow">{{ $instaSection->subtitle ?? 'Follow the Craft' }}</span>
                <h2 class="section-title">{{ $instaSection->title ?? ($siteSettings['instagram_handle'] ?? '@ikmengal') }}</h2>
                <p class="section-lead mx-auto">{{ $instaSection->content ?? 'A glimpse into our world of handmade beauty, tradition, and everyday craft.' }}</p>
            </div>
        </div>
        <div class="container-fluid px-2 px-md-3">
            <div class="row g-2 g-md-3">
                @forelse($instagramPosts as $post)
                    <div class="col-4 col-md-2">
                        <a href="{{ $siteSettings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener" class="gallery-tile">
                            <img src="{{ $post->image }}" alt="IK MENGAL on Instagram" loading="lazy">
                            <div class="gallery-overlay"><i class="bi bi-instagram"></i></div>
                        </a>
                    </div>
                @empty
                    @for($i=0;$i<6;$i++)
                        <div class="col-4 col-md-2"><div class="gallery-tile"></div></div>
                    @endfor
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if($newsSection?->is_active ?? true)
    {{-- Newsletter --}}
    <section class="section-pad newsletter-band mt-4 mt-md-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="section-eyebrow" style="color:#e6d3b4;">{{ $newsSection->subtitle ?? 'Join Our Story' }}</span>
                    <h2 class="section-title">{{ $newsSection->title ?? 'Receive the Beauty of Handmade' }}</h2>
                    <p class="mb-0">{{ $newsSection->content ?? 'Be the first to know about new arrivals, artisan stories, and exclusive offers.' }}</p>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <form action="{{ route('newsletter.store') }}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                            <button class="btn btn-brand" type="submit" style="background:var(--gold);border-color:var(--gold);color:#302720;">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<style>
.testimonial-swiper { padding: 8px 4px 10px; }
.testimonial-swiper .swiper-slide { height: auto; }
.testimonial-swiper .testimonial-card{
    height:100%;
    display:flex;
    flex-direction:column;
    background:#fff;
    border:1px solid var(--line, #e8e1d8);
    padding:28px;
    box-shadow:0 10px 28px rgba(0,0,0,0.04);
}
.testimonial-nav-btn{
    width:46px;height:46px;border-radius:999px;
    border:1px solid var(--line, #d8cdc0);
    background:#fff;color:var(--charcoal,#2f2a25);
    display:inline-flex;align-items:center;justify-content:center;
    transition:all .2s ease;
}
.testimonial-nav-btn:hover{ background:var(--charcoal,#2f2a25); color:#fff; border-color:var(--charcoal,#2f2a25); }
.testimonial-pagination{ display:flex; justify-content:center; gap:8px; }
.testimonial-pagination .swiper-pagination-bullet{
    width:10px;height:10px;background:#cfc3b3;opacity:1;transition:all .2s ease;
}
.testimonial-pagination .swiper-pagination-bullet-active{
    width:28px;border-radius:999px;background:var(--charcoal,#2f2a25);
}

/* hero-content-position-tweak (revertible) */
.hero-carousel .hero-content{ transform: translateY(-18px); }
@media (max-width: 575px){ .hero-carousel .hero-content{ transform: translateY(-8px); } }

/* hero-eyebrow-line */
.hero-carousel .hero-eyebrow{
    display:inline-flex;
    align-items:center;
    gap:14px;
}
.hero-carousel .hero-eyebrow::before{
    content:'';
    display:inline-block;
    width:42px;
    height:1px;
    background:currentColor;
    opacity:.85;
    vertical-align:middle;
}

</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') return;
    new Swiper('.testimonial-swiper', {
        loop: true,
        speed: 700,
        spaceBetween: 24,
        grabCursor: true,
        watchOverflow: true,
        autoplay: {
            delay: 2800,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
        },
        navigation: {
            nextEl: '.testimonial-next',
            prevEl: '.testimonial-prev'
        },
        pagination: {
            el: '.testimonial-pagination',
            clickable: true
        },
        breakpoints: {
            0: { slidesPerView: 1 },
            768: { slidesPerView: {{ $testimonials->count() > 1 ? 2 : 1 }} },
            1200: { slidesPerView: {{ $testimonials->count() > 3 ? 3 : ($testimonials->count() > 1 ? 2 : 1) }} }
        }
    });
});
</script>
@endpush
