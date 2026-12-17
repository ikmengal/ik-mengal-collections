@extends('layouts.app')
@section('title', $product->name . ' — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))
@section('meta_description', $product->seo_description ?: $product->short_description)
@section('og_type', 'product')
@section('og_image', $product->primary_image_url)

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
                    <div class="d-flex align-items-center gap-2 mb-3" style="font-size:.92rem;">
                        <span style="color:#d4a017;letter-spacing:1px;">
                            @for($i=1;$i<=5;$i++){{ $i <= round((float)($averageRating ?? 0)) ? '★' : '☆' }}@endfor
                        </span>
                        <span class="text-muted">
                            {{ ($reviews ?? collect())->count() > 0 ? number_format((float)$averageRating,1).' / 5 ('.($reviews ?? collect())->count().' reviews)' : 'No reviews yet' }}
                        </span>
                    </div>
                    <p class="mb-4" style="color:#5f564d; line-height:1.9;">{{ $product->short_description }}</p>

                    <div class="mb-3" style="font-size:.9rem;">
                        @if((int)($product->stock ?? 0) <= 0)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">Out of Stock</span>
                        @elseif((int)$product->stock <= 5)
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">Only {{ (int)$product->stock }} left in stock</span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">In Stock</span>
                        @endif
                    </div>

                    @if((int)($product->stock ?? 0) > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="d-flex flex-wrap gap-3 align-items-end mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div>
                            <label class="form-label d-block">Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ (int)$product->stock }}" class="form-control qty-input">
                        </div>
                        <div class="flex-grow-1">
                            <button type="submit" class="btn btn-brand w-100">Add to Cart</button>
                        </div>
                    </form>
                    @else
                    <div class="mb-4">
                        <button type="button" class="btn btn-brand w-100" disabled style="opacity:.65;cursor:not-allowed;">Out of Stock</button>
                    </div>
                    @endif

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

    <section class="section-pad bg-cream" id="reviews">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Customer Reviews</span>
                    <h2 class="section-title mb-2">Reviews & Ratings</h2>
                    <p class="mb-4" style="color:#6b6258;">Real feedback from customers who purchased this product.</p>

                    <div class="p-4 bg-white border mb-4" style="border-color:var(--line) !important;">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div>
                                <div style="font-family:var(--serif);font-size:3rem;line-height:1;color:var(--charcoal);">{{ $averageRating ?: '0.0' }}</div>
                                <div class="small text-muted">out of 5</div>
                            </div>
                            <div>
                                <div class="mb-1" style="color:#d4a017;font-size:1.3rem;letter-spacing:2px;">
                                    @for($i=1;$i<=5;$i++){{ $i <= round($averageRating) ? '★' : '☆' }}@endfor
                                </div>
                                <div class="small text-muted">{{ ($reviews ?? collect())->count() }} {{ ($reviews ?? collect())->count() == 1 ? 'review' : 'reviews' }}</div>
                            </div>
                        </div>
                    </div>

                    <div id="reviewsList">
                        @forelse(($reviews ?? collect()) as $review)
                            <div class="bg-white border p-4 mb-3" style="border-color:var(--line) !important;">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-semibold" style="width:42px;height:42px;background:#f3ede6;color:var(--charcoal);">
                                            {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color:var(--charcoal);">{{ $review->customer_name }}</div>
                                            <div class="small text-muted">{{ $review->created_at?->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                    <div style="color:#d4a017;letter-spacing:1px;font-size:1rem;">
                                        @for($i=1;$i<=5;$i++){{ $i <= (int)$review->rating ? '★' : '☆' }}@endfor
                                    </div>
                                </div>
                                @if($review->title)
                                    <h6 class="mb-2" style="font-family:var(--sans);font-weight:700;color:var(--charcoal);">{{ $review->title }}</h6>
                                @endif
                                @if($review->comment)
                                    <p class="mb-0" style="color:#5f564d;line-height:1.8;">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="bg-white border p-4 text-center" style="border-color:var(--line) !important;">
                                <div style="color:#d4a017;font-size:1.5rem;" class="mb-2">★★★★★</div>
                                <h6 class="mb-1" style="font-family:var(--sans);font-weight:700;">No reviews yet</h6>
                                <p class="mb-0 text-muted">Be the first to share your experience with this product.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white border p-4 p-lg-4" style="border-color:var(--line) !important; position:sticky; top:100px;">
                        <span class="section-eyebrow mb-2">Write a Review</span>
                        <h4 class="mb-3" style="font-family:var(--serif);font-size:2rem;color:var(--charcoal);">Share Your Experience</h4>
                        <p class="small text-muted mb-4">Your review will be published after admin approval.</p>

                        <div id="reviewAlert" class="alert d-none mb-3" role="alert"></div>

                        <form id="reviewForm" action="{{ route('shop.product.review', $product) }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Enter your name" required>
                                <div class="invalid-feedback" data-error="customer_name"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email (optional)</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email">
                                <div class="invalid-feedback" data-error="email"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating <span class="text-danger">*</span></label>
                                <div class="rating-stars" id="ratingStars">
                                    @for($i=5;$i>=1;$i--)
                                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ $i===5 ? 'checked' : '' }}>
                                        <label for="star{{ $i }}" title="{{ $i }} star{{ $i>1?'s':'' }}">★</label>
                                    @endfor
                                </div>
                                <div class="small text-danger d-none" data-error="rating"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Title (optional)</label>
                                <input type="text" name="title" class="form-control" placeholder="Summarize your experience">
                                <div class="invalid-feedback" data-error="title"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Review (optional)</label>
                                <textarea name="comment" class="form-control" rows="4" placeholder="Tell others about the quality, design, etc."></textarea>
                                <div class="invalid-feedback" data-error="comment"></div>
                            </div>
                            <button type="submit" class="btn btn-brand w-100" id="submitReviewBtn">
                                <span class="btn-text">Submit Review</span>
                            </button>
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

@push('styles')
<style>
    .rating-stars {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 4px;
    }
    .rating-stars input { display: none; }
    .rating-stars label {
        font-size: 1.8rem;
        color: #d8d2cb;
        cursor: pointer;
        transition: color .15s ease;
        line-height: 1;
        margin: 0;
    }
    .rating-stars label:hover,
    .rating-stars label:hover ~ label,
    .rating-stars input:checked ~ label {
        color: #d4a017;
    }
</style>
@endpush

@push('scripts')
<script>
$(function () {
    $('#reviewForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const btn = $('#submitReviewBtn');
        const alertBox = $('#reviewAlert');
        const url = form.attr('action');

        form.find('.is-invalid').removeClass('is-invalid');
        form.find('[data-error]').text('').addClass('d-none').removeClass('d-block');
        alertBox.addClass('d-none').removeClass('alert-success alert-danger').text('');

        btn.prop('disabled', true);
        btn.find('.btn-text').text('Submitting...');

        $.ajax({
            url: url,
            method: 'POST',
            data: form.serialize(),
            headers: { 'Accept': 'application/json' },
            success: function (res) {
                alertBox.removeClass('d-none alert-danger').addClass('alert-success')
                    .text(res.message || 'Thank you! Your review has been submitted and will appear after approval.');
                $('html, body').animate({ scrollTop: alertBox.offset().top - 140 }, 250);
                form[0].reset();
                $('#star5').prop('checked', true);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, messages) {
                        const input = form.find('[name="' + key + '"]');
                        if (input.length) {
                            input.addClass('is-invalid');
                            const err = form.find('[data-error="' + key + '"]');
                            err.text(messages[0]).removeClass('d-none').addClass('d-block');
                        }
                    });
                    alertBox.removeClass('d-none alert-success').addClass('alert-danger')
                        .text('Please fix the highlighted fields and try again.');
                } else {
                    alertBox.removeClass('d-none alert-success').addClass('alert-danger')
                        .text((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong. Please try again.');
                }
            },
            complete: function () {
                btn.prop('disabled', false);
                btn.find('.btn-text').text('Submit Review');
            }
        });
    });
});
</script>
@endpush