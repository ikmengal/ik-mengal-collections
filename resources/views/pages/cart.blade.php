@extends('layouts.app')
@section('title', 'Shopping Cart — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero" style="padding:4rem 0 3rem;">
        <img src="https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop" alt="Cart" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>Shopping Cart</span></div>
            <h1>Shopping Cart</h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            @if(count($items) > 0)
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-8">
                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex gap-3 align-items-center">
                                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="cart-item-img">
                                                    <div>
                                                        <div class="cart-item-name"><a href="{{ route('shop.product', $item['slug']) }}">{{ $item['name'] }}</a></div>
                                                        <div class="small text-muted">Handmade craft</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>PKR {{ number_format($item['price']) }}</td>
                                            <td>
                                                <input type="number" name="quantities[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}" min="0" max="99" class="form-control qty-input">
                                            </td>
                                            <td class="fw-semibold">PKR {{ number_format($item['price'] * $item['quantity']) }}</td>
                                            <td class="text-end">
                                                <button type="submit" form="remove-{{ $item['product_id'] }}" class="btn btn-link text-muted p-0" aria-label="Remove"><i class="bi bi-x-lg"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex flex-wrap justify-content-between gap-3 mt-4">
                                <a href="{{ route('shop.index') }}" class="btn btn-outline-brand">Continue Shopping</a>
                                <button type="submit" class="btn btn-brand">Update Cart</button>
                            </div>
                        </form>
                        @foreach($items as $item)
                            <form id="remove-{{ $item['product_id'] }}" action="{{ route('cart.remove') }}" method="POST" class="d-none">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                            </form>
                        @endforeach
                    </div>
                    <div class="col-lg-4">
                        <div class="cart-summary">
                            <h4>Order Summary</h4>
                            <div class="mt-1 mb-3 pb-3" style="border-bottom:1px solid var(--line);">
                                <label class="form-label mb-2">Coupon Code</label>
                                <div class="d-flex gap-2">
                                    <input type="text" id="cartCouponCode" class="form-control" placeholder="Enter coupon code" value="{{ $coupon['code'] ?? '' }}">
                                    <button type="button" class="btn btn-outline-secondary" id="cartApplyCouponBtn">Apply</button>
                                </div>
                                <button type="button" class="btn btn-link btn-sm px-0 mt-1 {{ empty($coupon['code']) ? 'd-none' : '' }}" id="cartRemoveCouponBtn">Remove coupon</button>
                                <div id="cartCouponMessage" class="small mt-1 {{ !empty($coupon['code']) ? 'text-success' : 'text-muted' }}">{{ !empty($coupon['code']) ? 'Coupon applied: '.$coupon['code'] : '' }}</div>
                            </div>
                            <div class="summary-row"><span>Subtotal</span><span id="cartSubtotal">PKR {{ number_format($subtotal) }}</span></div>
                            <div class="summary-row" id="cartDiscountRow" style="{{ ($discount ?? 0) > 0 ? '' : 'display:none;' }}"><span>Discount</span><span id="cartDiscount">- PKR {{ number_format($discount ?? 0) }}</span></div>
                            <div class="summary-row"><span>{{ $siteSettings['shipping_label'] ?? 'Shipping' }}</span><span id="cartShipping">{{ $shipping > 0 ? 'PKR ' . number_format($shipping) : 'Free' }}</span></div>
                            <div class="summary-row total"><span>Total</span><span id="cartTotal">PKR {{ number_format($total) }}</span></div>
                            <p class="small text-muted mt-3 mb-4">Shipping and taxes calculated at checkout. Free shipping on orders over PKR {{ number_format((float)($siteSettings['free_shipping_threshold'] ?? 15000)) }}.</p>
                            <a href="{{ route('checkout.index') }}" class="btn btn-brand w-100">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-bag"></i>
                    <h3 class="serif" style="font-size:2rem;">Your cart is empty</h3>
                    <p class="mb-4">Discover something handmade and meaningful for your home.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand">Start Shopping</a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  const codeInput = document.getElementById('cartCouponCode');
  const applyBtn = document.getElementById('cartApplyCouponBtn');
  const removeBtn = document.getElementById('cartRemoveCouponBtn');
  const msg = document.getElementById('cartCouponMessage');
  const discountRow = document.getElementById('cartDiscountRow');
  function money(n){ return 'PKR ' + Number(n || 0).toLocaleString(); }
  function setMsg(text, type){ msg.textContent = text || ''; msg.className = 'small mt-1 ' + (type==='success'?'text-success':type==='error'?'text-danger':'text-muted'); }
  function refresh(res){
    document.getElementById('cartSubtotal').textContent = money(res.subtotal);
    document.getElementById('cartShipping').textContent = Number(res.shipping) > 0 ? money(res.shipping) : 'Free';
    document.getElementById('cartTotal').textContent = money(res.total);
    if(Number(res.discount) > 0){ discountRow.style.display=''; document.getElementById('cartDiscount').textContent='- '+money(res.discount); removeBtn.classList.remove('d-none'); }
    else { discountRow.style.display='none'; document.getElementById('cartDiscount').textContent='- '+money(0); removeBtn.classList.add('d-none'); }
  }
  async function post(url, data){
    const res = await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf||''},body:JSON.stringify(data||{})});
    const json = await res.json().catch(()=>({})); if(!res.ok) throw json; return json;
  }
  applyBtn?.addEventListener('click', async function(){
    const code=(codeInput.value||'').trim(); if(!code){ setMsg('Please enter a coupon code.','error'); return; }
    applyBtn.disabled=true; applyBtn.textContent='Applying...';
    try { const res = await post(@json(route('checkout.apply-coupon')), {code}); setMsg(res.message||'Coupon applied.','success'); refresh(res); }
    catch(err){ setMsg(err.message||'Invalid coupon.','error'); if(err && typeof err.total!=='undefined') refresh(err); }
    finally { applyBtn.disabled=false; applyBtn.textContent='Apply'; }
  });
  removeBtn?.addEventListener('click', async function(){
    removeBtn.disabled=true;
    try { const res = await post(@json(route('checkout.remove-coupon')), {}); codeInput.value=''; setMsg(res.message||'Coupon removed.','muted'); refresh(res); }
    finally { removeBtn.disabled=false; }
  });
});
</script>
@endpush
