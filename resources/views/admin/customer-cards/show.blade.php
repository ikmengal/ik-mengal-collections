@extends('admin.layouts.master')
@section('title', 'Customer Card')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
@media print {
    @page { margin: 10mm; }
    body * { visibility: hidden !important; }
    #cardCaptureArea, #cardCaptureArea * { visibility: visible !important; }
    #cardCaptureArea { position: absolute; left: 0; top: 0; width: 100%; background: #fff !important; padding: 0 !important; margin: 0 !important; }
    .layout-navbar, .layout-menu, .layout-overlay, .content-footer, .drag-target,
    nav, aside, footer, .navbar, .menu, .btn, .no-print { display: none !important; }
}
</style>
@endpush

@section('content')
<div class="card mb-4 no-print">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4 class="mb-1">Customer Card</h4>
            <p class="mb-0 text-muted">Premium double-sided loyalty card preview for {{ $card->customer_name }}.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 no-print">
            <a href="{{ route('admin.customer-cards.index') }}" class="btn btn-label-secondary">Back</a>
            <button type="button" class="btn btn-primary js-download-card" data-format="png"><i class="ti ti-photo me-1"></i>PNG</button>
            <button type="button" class="btn btn-label-primary js-download-card" data-format="jpg"><i class="ti ti-photo me-1"></i>JPG</button>
            <button type="button" class="btn btn-label-secondary" onclick="window.print()"><i class="ti ti-printer me-1"></i>Print</button>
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

<div class="card no-print">
    <div class="card-header"><h5 class="mb-0">Card Details</h5></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">Public Card URL</div><a href="{{ $card->public_url }}" target="_blank">{{ $card->public_url }}</a></div>
            <div class="col-md-2"><div class="text-muted small">Status</div><span class="badge {{ $card->is_active ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $card->is_active ? 'Active' : ($card->status === 'active' ? 'Expired' : 'Inactive') }}</span></div>
            <div class="col-md-2"><div class="text-muted small">Discount</div><div>{{ $card->discount_percent !== null ? $card->discount_percent.'%' : '-' }}</div></div>
            <div class="col-md-2"><div class="text-muted small">Customer Since</div><div>{{ optional($card->issued_at ?? $card->created_at)->format('F Y') ?: '-' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">Linked User</div><div>{{ $card->user?->name ? $card->user->name.' ('.$card->user->email.')' : '-' }}</div></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
document.querySelectorAll('.js-download-card').forEach(function(btn){
    btn.addEventListener('click', async function () {
        const area = document.getElementById('cardCaptureArea');
        if (!area || typeof html2canvas === 'undefined') return;
        const format = this.dataset.format === 'jpg' ? 'jpg' : 'png';
        const original = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating...';
        try {
            const canvas = await html2canvas(area, { scale: 3, useCORS: true, backgroundColor: '#f7f4ef', logging: false });
            const link = document.createElement('a');
            link.download = 'customer-card-{{ $card->card_number }}.' + format;
            link.href = format === 'jpg' ? canvas.toDataURL('image/jpeg', 0.96) : canvas.toDataURL('image/png');
            link.click();
        } catch (e) {
            alert('Could not generate image. Please try Download PDF.');
        } finally {
            this.disabled = false;
            this.innerHTML = original;
        }
    });
});
</script>
@endpush