@extends('layouts.app')
@section('title', 'Customer Card - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
@media print {
    @page { margin: 10mm; }
    body *{visibility:hidden!important;}
    #cardCaptureArea,#cardCaptureArea *{visibility:visible!important;}
    #cardCaptureArea{position:absolute;left:0;top:0;width:100%;background:#fff!important;padding:0!important;margin:0!important;}
    nav, header, footer, .btn, .no-print { display:none !important; }
}
</style>
@endpush

@section('content')
<section class="section-pad bg-cream">
    <div class="container">
        <div class="text-center mb-4 no-print">
            <span class="section-eyebrow">{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}</span>
            <h1 class="section-title mb-2">Customer Loyalty Card</h1>
            <p class="section-lead mx-auto">Your premium customer identity card for exclusive service and future benefits.</p>
        </div>

        <div class="bg-white border p-3 p-md-4 mb-4" style="border-color:var(--line) !important;">
            <div id="cardCaptureArea" class="p-2 p-md-3" style="background:#f7f4ef;">
                @include('admin.customer-cards.partials.card-preview', ['card' => $card, 'settings' => $siteSettings ?? []])
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 no-print">
                <button type="button" class="btn btn-outline-secondary js-download-card" data-format="png">Download PNG</button>
                <button type="button" class="btn btn-outline-secondary js-download-card" data-format="jpg">Download JPG</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>

            <div class="text-center mt-4">
                @if($card->is_active)
                    <div class="alert alert-success d-inline-block mb-0">This card is active and verified.</div>
                @else
                    <div class="alert alert-warning d-inline-block mb-0">This card is currently inactive or expired. Please contact {{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}.</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
document.querySelectorAll('.js-download-card').forEach(function(btn){
    btn.addEventListener('click', async function () {
        const area = document.getElementById('cardCaptureArea');
        if (!area || typeof html2canvas === 'undefined') return;
        const format = this.dataset.format === 'jpg' ? 'jpg' : 'png';
        const original = this.textContent;
        this.disabled = true;
        this.textContent = 'Generating...';
        try {
            const canvas = await html2canvas(area, { scale: 3, useCORS: true, backgroundColor: '#f7f4ef', logging: false });
            const link = document.createElement('a');
            link.download = 'customer-card-{{ $card->card_number }}.' + format;
            link.href = format === 'jpg' ? canvas.toDataURL('image/jpeg', 0.96) : canvas.toDataURL('image/png');
            link.click();
        } catch (e) { alert('Could not generate image. Please try Print.'); }
        finally { this.disabled = false; this.textContent = original; }
    });
});
</script>
@endpush