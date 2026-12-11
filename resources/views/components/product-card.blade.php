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
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-brand">Add to Cart</button>
            </form>
        </div>
    </div>
    <div class="product-card-body">
        <span class="product-category">{{ $product->category->name ?? 'Handmade' }}</span>
        <h3 class="product-title"><a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a></h3>
        <div class="product-price">
            <span>PKR {{ number_format($product->price) }}</span>
            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                <span class="old-price">PKR {{ number_format($product->compare_at_price) }}</span>
            @endif
        </div>
    </div>
</div>
