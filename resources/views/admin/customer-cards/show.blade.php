@extends('admin.layouts.master')
@section('title', 'Customer Card')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4 class="mb-1">Customer Card</h4>
            <p class="mb-0 text-muted">Premium double-sided loyalty card preview for {{ $card->customer_name }}.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.customer-cards.index') }}" class="btn btn-label-secondary">Back</a>
            <a href="{{ route('admin.customer-cards.pdf', $card) }}" class="btn btn-label-primary"><i class="ti ti-file-type-pdf me-1"></i>Download PDF</a>
            <button type="button" class="btn btn-primary" id="downloadCardImage"><i class="ti ti-photo me-1"></i>Download Image</button>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div id="cardCaptureArea" class="p-2 p-md-3" style="background:#f7f4ef;">
            @include('admin.customer-cards.partials.card-preview', ['card' => $card, 'settings' => $siteSettings ?? []])
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h5 class="mb-0">Card Details</h5></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">Public Card URL</div><a href="{{ $card->public_url }}" target="_blank">{{ $card->public_url }}</a></div>
            <div class="col-md-2"><div class="text-muted small">Status</div><span class="badge {{ $card->is_active ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $card->is_active ? 'Active' : ($card->status === 'active' ? 'Expired' : 'Inactive') }}</span></div>
            <div class="col-md-2"><div class="text-muted small">Discount</div><div>{{ $card->discount_percent !== null ? $card->discount_percent.'%' : '-' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">Linked User</div><div>{{ $card->user?->name ? $card->user->name.' ('.$card->user->email.')' : '-' }}</div></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
document.getElementById('downloadCardImage')?.addEventListener('click', async function () {
    const btn = this;
    const area = document.getElementById('cardCaptureArea');
    if (!area || typeof html2canvas === 'undefined') return;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating...';
    try {
        const canvas = await html2canvas(area, { scale: 3, useCORS: true, backgroundColor: '#f7f4ef', logging: false });
        const link = document.createElement('a');
        link.download = 'customer-card-{{ $card->card_number }}.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    } catch (e) {
        alert('Could not generate image. Please try Download PDF.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-photo me-1"></i>Download Image';
    }
});
</script>
@endpush
