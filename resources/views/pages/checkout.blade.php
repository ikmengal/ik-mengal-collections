@extends('layouts.app')
@section('title', 'Checkout — ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero" style="padding:4rem 0 3rem;">
        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1800&auto=format&fit=crop" alt="Checkout" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('cart.index') }}">Cart</a> / <span>Checkout</span></div>
            <h1>Checkout</h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            @if($errors->any())
                <div class="alert alert-danger mb-4" style="border-radius:0;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-7">
                        <div class="checkout-card">
                            <h3 class="mb-4" style="font-size:2rem;">Delivery Details</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>
                                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Country *</label>
                                    <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', 'Pakistan') }}" required>
                                    @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 1 *</label>
                                    <input type="text" name="address_line1" class="form-control @error('address_line1') is-invalid @enderror" value="{{ old('address_line1') }}" placeholder="House, street, area" required>
                                    @error('address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" name="address_line2" class="form-control @error('address_line2') is-invalid @enderror" value="{{ old('address_line2') }}" placeholder="Apartment, landmark (optional)">
                                    @error('address_line2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" required>
                                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State / Province</label>
                                    <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}">
                                    @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code') }}">
                                    @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Order Notes</label>
                                    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Notes about your order, delivery instructions, etc.">{{ old('notes') }}</textarea>
                                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <hr class="my-4" style="border-color:var(--line);">
                            <h4 class="mb-3" style="font-size:1.6rem;">Payment Method</h4>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cash_on_delivery" checked>
                                <label class="form-check-label" for="cod">
                                    <strong>Cash on Delivery</strong>
                                    <span class="d-block small text-muted">Pay when your order arrives.</span>
                                </label>
                            </div>
                            @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cart-summary">
                            <h4>Your Order</h4>
                            @foreach($items as $item)
                                <div class="d-flex justify-content-between gap-3 py-2" style="border-bottom:1px solid var(--line);">
                                    <div>
                                        <div class="fw-semibold" style="font-size:.92rem;">{{ $item['name'] }}</div>
                                        <div class="small text-muted">Qty: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="text-nowrap">PKR {{ number_format($item['price'] * $item['quantity']) }}</div>
                                </div>
                            @endforeach

                            @if(($shippingMethods ?? collect())->count())
                            <div class="mt-3 pt-3" style="border-top:1px solid var(--line);">
                                <label class="form-label mb-2">Delivery Method</label>
                                <select id="shippingMethodSelect" class="form-select">
                                    @foreach($shippingMethods as $method)
                                        <option value="{{ $method->id }}" {{ ($selectedShippingMethod?->id ?? null) == $method->id ? 'selected' : '' }}>
                                            {{ $method->name }}{{ $method->estimated_delivery ? ' ('.$method->estimated_delivery.')' : '' }} - PKR {{ number_format((float)$method->cost) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="shippingMethodMessage" class="small mt-2 text-muted"></div>
                            </div>
                            @endif

                            <div class="mt-3 pt-3" style="border-top:1px solid var(--line);">
                                <label class="form-label mb-2">Coupon Code</label>
                                <div class="d-flex gap-2">
                                    <input type="text" id="couponCodeInput" class="form-control" placeholder="Enter coupon code" value="{{ $coupon['code'] ?? '' }}">
                                    <button type="button" class="btn btn-outline-secondary" id="applyCouponBtn">Apply</button>
                                    <button type="button" class="btn btn-outline-danger {{ empty($coupon['code']) ? 'd-none' : '' }}" id="removeCouponBtn">Remove</button>
                                </div>
                                <div id="couponMessage" class="small mt-2 {{ !empty($coupon['code']) ? 'text-success' : 'text-muted' }}">
                                    {{ !empty($coupon['code']) ? 'Coupon applied: '.$coupon['code'] : '' }}
                                </div>
                            </div>

                            <div class="summary-row mt-2"><span>Subtotal</span><span id="summarySubtotal">PKR {{ number_format($subtotal) }}</span></div>
                            <div class="summary-row" id="discountRow" style="{{ ($discount ?? 0) > 0 ? '' : 'display:none;' }}">
                                <span>Discount</span><span id="summaryDiscount">- PKR {{ number_format($discount ?? 0) }}</span>
                            </div>
                            <div class="summary-row"><span>{{ $siteSettings['shipping_label'] ?? 'Shipping' }}</span><span id="summaryShipping">{{ $shipping > 0 ? 'PKR ' . number_format($shipping) : 'Free' }}</span></div>
                            <div class="summary-row total"><span>Total</span><span id="summaryTotal">PKR {{ number_format($total) }}</span></div>
                            <button type="submit" class="btn btn-brand w-100 mt-4">Place Order</button>
                            <p class="small text-muted mt-3 mb-0 text-center">By placing your order, you agree to our <a href="{{ route('policy.shipping') }}" class="text-decoration-underline">shipping</a> and <a href="{{ route('policy.return') }}" class="text-decoration-underline">return</a> policies.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  const codeInput = document.getElementById('couponCodeInput');
  const applyBtn = document.getElementById('applyCouponBtn');
  const removeBtn = document.getElementById('removeCouponBtn');
  const msg = document.getElementById('couponMessage');
  const discountRow = document.getElementById('discountRow');

  function money(n){ return 'PKR ' + Number(n || 0).toLocaleString(); }
  function setMsg(text, type){
    msg.textContent = text || '';
    msg.className = 'small mt-2 ' + (type === 'success' ? 'text-success' : (type === 'error' ? 'text-danger' : 'text-muted'));
  }
  function refreshSummary(res){
    document.getElementById('summarySubtotal').textContent = money(res.subtotal);
    document.getElementById('summaryShipping').textContent = Number(res.shipping) > 0 ? money(res.shipping) : 'Free';
    document.getElementById('summaryTotal').textContent = money(res.total);
    if (Number(res.discount) > 0) {
      discountRow.style.display = '';
      document.getElementById('summaryDiscount').textContent = '- ' + money(res.discount);
      removeBtn.classList.remove('d-none');
    } else {
      discountRow.style.display = 'none';
      document.getElementById('summaryDiscount').textContent = '- ' + money(0);
      removeBtn.classList.add('d-none');
    }
  }
  async function post(url, data){
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf || ''
      },
      body: JSON.stringify(data || {})
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw json;
    return json;
  }

  applyBtn?.addEventListener('click', async function(){
    const code = (codeInput.value || '').trim();
    if(!code){ setMsg('Please enter a coupon code.', 'error'); return; }
    applyBtn.disabled = true; applyBtn.textContent = 'Applying...';
    try {
      const res = await post(@json(route('checkout.apply-coupon')), { code });
      setMsg(res.message || 'Coupon applied.', 'success');
      refreshSummary(res);
    } catch (err) {
      setMsg(err.message || 'Invalid coupon.', 'error');
      if (err && typeof err.total !== 'undefined') refreshSummary(err);
    } finally {
      applyBtn.disabled = false; applyBtn.textContent = 'Apply';
    }
  });

  removeBtn?.addEventListener('click', async function(){
    removeBtn.disabled = true;
    try {
      const res = await post(@json(route('checkout.remove-coupon')), {});
      codeInput.value = '';
      setMsg(res.message || 'Coupon removed.', 'muted');
      refreshSummary(res);
    } finally {
      removeBtn.disabled = false;
    }
  });

  const shippingSelect = document.getElementById('shippingMethodSelect');
  const shippingMsg = document.getElementById('shippingMethodMessage');
  shippingSelect?.addEventListener('change', async function(){
    shippingSelect.disabled = true;
    try {
      const res = await post(@json(route('checkout.set-shipping-method')), { shipping_method_id: shippingSelect.value });
      if (shippingMsg) { shippingMsg.textContent = res.message || 'Shipping updated.'; shippingMsg.className = 'small mt-2 text-success'; }
      refreshSummary(res);
    } catch (err) {
      if (shippingMsg) { shippingMsg.textContent = err.message || 'Could not update shipping method.'; shippingMsg.className = 'small mt-2 text-danger'; }
    } finally {
      shippingSelect.disabled = false;
    }
  });
});
</script>
@endpush
