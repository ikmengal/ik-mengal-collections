@extends('layouts.app')
@section('title', $product->name . ' — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $product->seo_description ?: $product->short_description)

@section('content')
    <section class="section-pad-sm" style="padding-top:2rem;">
        <div class="container">
            <div class="breadcrumb-wrap mb-4" style="color:#6d645b;"><a href="{{ route('home') }}" style="color:#6d645b;">Home</a> / <a href="{{ route('shop.index') }}" style="color:#6d645b;">Shop</a> / <a href="{{ route('shop.category', $product->category->slug) }}" style="color:#6d645b;">{{ $product->category->name }}</a> / <span>{{ $product->name }}</span></div>
            <div class="row g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="product-gallery-main mb-3">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" id="productMainImage">
                    </div>
                    @if($product->images->count() > 1)
                        <div class="row g-2">
                            @foreach($product->images as $img)
                                <div class="col-3">
                                    <div class="product-thumb {{ $loop->first ? 'active' : '' }}" data-gallery-thumb="{{ $img->image_path }}">
                                        <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?: $product->name }}" loading="lazy">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-lg-6">
                    <span class="section-eyebrow">{{ $product->category->name }}</span>
                    <h1 class="product-detail-title">{{ $product->name }}</h1>
                    <div class="product-detail-price">
                        PKR {{ number_format($product->price) }}
                        @if($product->compare_at_price && $product->compare_at_price > $product->price)
                            <span class="old-price">PKR {{ number_format($product->compare_at_price) }}</span>
                        @endif
                    </div>
                    <p class="mb-4" style="color:#5f564d; line-height:1.9;">{{ $product->short_description }}</p>

                    <form action="{{ route('cart.add') }}" method="POST" class="d-flex flex-wrap gap-3 align-items-end mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div>
                            <label class="form-label d-block">Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" max="99" class="form-control qty-input">
                        </div>
                        <div class="flex-grow-1">
                            <button type="submit" class="btn btn-brand w-100">Add to Cart</button>
                        </div>
                    </form>

                    <div class="product-meta">
                        @if($product->sku)
                            <div class="product-meta-row"><span>SKU</span><span>{{ $product->sku }}</span></div>
                        @endif
                        @if($product->material)
                            <div class="product-meta-row"><span>Material</span><span>{{ $product->material }}</span></div>
                        @endif
                        @if($product->dimensions)
                            <div class="product-meta-row"><span>Dimensions</span><span>{{ $product->dimensions }}</span></div>
                        @endif
                        <div class="product-meta-row"><span>Availability</span><span>{{ $product->stock > 0 ? 'In stock' : 'Made to order' }}</span></div>
                    </div>

                    @if($product->description)
                        <div class="mb-4">
                            <h5 class="mb-2" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Description</h5>
                            <div class="content-prose">{!! nl2br(e($product->description)) !!}</div>
                        </div>
                    @endif
                    @if($product->care_instructions)
                        <div>
                            <h5 class="mb-2" style="font-family:var(--sans);font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Care</h5>
                            <p style="color:#5f564d;">{{ $product->care_instructions }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad" style="padding-top:0;">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Customer Reviews</span>
                    <h2 class="section-title mb-3">What Customers Say</h2>
                    <div class="mb-4" style="color:#5f564d;">
                        @if(($reviews ?? collect())->count())
                            <strong>{{ $averageRating }}</strong> / 5
                            <span class="text-warning ms-2">
                                @for($i=1;$i<=5;$i++){{ $i <= round($averageRating) ? '★' : '☆' }}@endfor
                            </span>
                            <span class="ms-2">({{ $reviews->count() }} review{{ $reviews->count() > 1 ? 's' : '' }})</span>
                        @else
                            <span>No reviews yet. Be the first to review this product.</span>
                        @endif
                    </div>

                    @forelse(($reviews ?? collect()) as $review)
                        <div class="border rounded p-3 mb-3 bg-white">
                            <div class="d-flex justify-content-between gap-3 mb-1">
                                <div class="fw-semibold">{{ $review->customer_name }}</div>
                                <div class="small text-muted">{{ $review->created_at?->format('d M Y') }}</div>
                            </div>
                            <div class="text-warning mb-2" style="letter-spacing:1px;">
                                @for($i=1;$i<=5;$i++){{ $i <= (int)$review->rating ? '★' : '☆' }}@endfor
                            </div>
                            @if($review->title)
                                <div class="fw-semibold mb-1">{{ $review->title }}</div>
                            @endif
                            @if($review->comment)
                                <p class="mb-0" style="color:#5f564d;">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                    @endforelse
                </div>

                <div class="col-lg-5">
                    <div class="cart-summary" style="position:static;">
                        <h4>Write a Review</h4>
                        @if(session('success'))
                            <div class="alert alert-success py-2">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ route('shop.product.review', $product) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email (optional)</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating *</label>
                                <select name="rating" class="form-select" required>
                                    <option value="5" {{ old('rating','5')=='5' ? 'selected' : '' }}>5 - Excellent</option>
                                    <option value="4" {{ old('rating')=='4' ? 'selected' : '' }}>4 - Good</option>
                                    <option value="3" {{ old('rating')=='3' ? 'selected' : '' }}>3 - Average</option>
                                    <option value="2" {{ old('rating')=='2' ? 'selected' : '' }}>2 - Poor</option>
                                    <option value="1" {{ old('rating')=='1' ? 'selected' : '' }}>1 - Very Poor</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Title (optional)</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Review (optional)</label>
                                <textarea name="comment" class="form-control" rows="4">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-brand w-100">Submit Review</button>
                            <p class="small text-muted mt-2 mb-0">Reviews are published after admin approval.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($related->count())
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">You May Also Like</span>
                    <h2 class="section-title mb-0">More from This Collection</h2>
                </div>
            </div>
            <div class="row g-4">
                @foreach($related as $item)
                    <div class="col-6 col-lg-3">
                        <x-product-card :product="$item" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
