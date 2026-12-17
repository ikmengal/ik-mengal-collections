@props(['product'])
<div class="product-card">
    <div class="product-media">
        <a href="{{ route('shop.product', $product->slug) }}">
            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        @if($product->is_new)
            <span class="product-badge">New</span>
        @elseif($product->discount_percent)
            <span class="product-badge badge-sale">-{{ $product->discount_percent }}%</span>
        @endif
        <div class="product-actions">
            @if((int)($product->stock ?? 0) > 0)
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-brand">Add to Cart</button>
            </form>
            @else
            <button type="button" class="btn btn-brand" disabled style="opacity:.7;cursor:not-allowed;">Out of Stock</button>
            @endif
        </div>
    </div>
    <div class="product-card-body">
        <span class="product-category">{{ $product->category->name ?? 'Handmade' }}</span>
        <h3 class="product-title"><a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a></h3>
        @php($ratingCount = (int) ($product->approved_reviews_count ?? 0))
        @php($ratingAvg = (float) ($product->approved_avg_rating ?? 0))
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:.85rem;">
            <span style="color:#d4a017;letter-spacing:1px;">
                @for($i=1;$i<=5;$i++){{ $i <= round($ratingAvg) ? '★' : '☆' }}@endfor
            </span>
            <span class="text-muted" style="font-size:.78rem;">
                {{ $ratingCount > 0 ? number_format($ratingAvg,1).' ('.$ratingCount.')' : 'No reviews yet' }}
            </span>
        </div>
        <div class="mb-2" style="font-size:.78rem;">
            @if((int)($product->stock ?? 0) <= 0)
                <span class="text-danger">Out of stock</span>
            @elseif((int)$product->stock <= 5)
                <span class="text-warning">Only {{ (int)$product->stock }} left</span>
            @else
                <span class="text-success">In stock</span>
            @endif
        </div>
        <div class="product-price">
            <span>PKR {{ number_format($product->price) }}</span>
            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                <span class="old-price">PKR {{ number_format($product->compare_at_price) }}</span>
            @endif
        </div>
    </div>
</div>
