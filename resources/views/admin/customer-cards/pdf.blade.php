<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Customer Card - {{ $card->card_number }}</title>
<style>
@page { size: 85.6mm 54mm; margin: 0; }
* { box-sizing: border-box; }
body { margin:0; padding:0; font-family: DejaVu Sans, sans-serif; color:#321C16; }
.page { width:85.6mm; height:54mm; position:relative; overflow:hidden; }
.front { background:#F5EBDD; color:#321C16; }
.back { background:#321C16; color:#FFF4E5; page-break-before:always; }

/* Safe frame */
.frame { position:absolute; top:3.2mm; left:3.2mm; right:3.2mm; bottom:3.2mm; border:0.35mm solid #B38A4A; border-radius:3mm; }
.frame-inner { position:absolute; top:4.5mm; left:4.5mm; right:4.5mm; bottom:4.5mm; border:0.2mm solid rgba(101,31,40,0.14); border-radius:2.2mm; }
.frame-back-inner { position:absolute; top:4.5mm; left:4.5mm; right:4.5mm; bottom:4.5mm; border:0.2mm solid rgba(245,235,221,0.10); border-radius:2.2mm; }

/* Decorative pattern lines (DomPDF-safe substitute for SVG diamond pattern) */
.pattern { position:absolute; left:8mm; right:8mm; height:0; border-top:0.35mm solid #B38A4A; border-bottom:0.35mm solid #B38A4A; }
.pattern span { display:none; }
.pattern-top { top:5.6mm; }
.pattern-bottom { bottom:5.6mm; }
.pattern-diamond { position:absolute; left:50%; margin-left:-1mm; width:2mm; height:2mm; background:#B38A4A; transform: rotate(45deg); }
.pattern-top .pattern-diamond { top:-1.1mm; }
.pattern-bottom .pattern-diamond { top:-1.1mm; }
.pattern-dot-l, .pattern-dot-r { position:absolute; top:-0.5mm; width:1mm; height:1mm; background:#B38A4A; border-radius:1mm; }
.pattern-dot-l { left:0; }
.pattern-dot-r { right:0; }

/* Watermark */
.watermark { position:absolute; top:0; left:0; right:0; bottom:0; text-align:center; z-index:1; }
.watermark img { width:46mm; margin-top:14mm; opacity:0.05; }
.back .watermark img { opacity:0.07; }

/* Front content */
.front-inner { position:absolute; top:9mm; left:9mm; right:9mm; bottom:9mm; z-index:2; }
.brand-section { text-align:center; padding-top:1mm; }
.logo img { width:auto; height:20mm; max-width:58mm; object-fit:contain; display:block; margin:0 auto 2mm; }
.label { font-family: DejaVu Sans, sans-serif; font-size:4.2pt; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase; color:#755D4D; margin-bottom:1mm; }
.label-center { text-align:center; }
.customer-name { font-family: DejaVu Serif, serif; font-size:20pt; line-height:1.0; font-weight:bold; color:#321C16; text-align:center; margin-top:1mm; }

/* Meta row pinned to bottom */
.meta { position:absolute; left:0; right:0; bottom:0; }
.meta-table { width:100%; border-collapse:collapse; }
.meta-table td { vertical-align:bottom; padding:0; }
.meta-right { text-align:right; }
.meta-value { font-family: DejaVu Sans, sans-serif; font-size:7pt; line-height:1.35; font-weight:bold; letter-spacing:0.6px; color:#321C16; }
.meta-value.membership { color:#651F28; }

/* Back content */
.back-inner { position:absolute; top:9mm; left:9mm; right:9mm; bottom:9mm; z-index:2; }
.back-table { width:100%; height:100%; border-collapse:collapse; }
.back-table td { vertical-align:middle; }
.back-left { width:62%; padding-right:3mm; }
.back-right { width:38%; text-align:center; }
.back-heading { font-family: DejaVu Serif, serif; font-size:13pt; line-height:1.1; color:#FFF4E5; margin-bottom:3mm; letter-spacing:0.2px; }
.benefits { width:100%; border-collapse:collapse; margin-bottom:2.5mm; }
.benefits td { font-family: DejaVu Sans, sans-serif; font-size:4.8pt; line-height:1.7; color:#FFF4E5; padding:0.6mm 0; vertical-align:top; }
.benefit-mark { color:#B38A4A; font-size:6pt; padding-right:1.2mm; width:3mm; }
.thankyou { font-family: DejaVu Serif, serif; font-size:6.2pt; line-height:1.45; color:#F5EBDD; margin-bottom:2.5mm; font-style:italic; }
.footer { font-family: DejaVu Sans, sans-serif; font-size:4.2pt; line-height:1.7; color:#F5EBDD; }
.footer strong { color:#B38A4A; letter-spacing:0.3px; }
.footer-item { display:inline-block; margin-right:3mm; }
.qr-box { background:#F5EBDD; padding:1.8mm; border:0.5mm solid #B38A4A; display:inline-block; margin-bottom:1.8mm; }
.qr-box img { width:16mm; height:16mm; display:block; }
.scan { font-family: DejaVu Sans, sans-serif; font-size:4.2pt; font-weight:bold; letter-spacing:0.6px; line-height:1.5; color:#FFF4E5; margin-bottom:1mm; text-transform:uppercase; }
.back-id { font-family: DejaVu Sans, sans-serif; font-size:4.2pt; color:#F5EBDD; letter-spacing:0.5px; }
</style>
</head>
<body>
@php
    $brandName = $settings['brand_name'] ?? 'IK MENGAL';
    $tagline = $settings['brand_tagline'] ?? ($settings['tagline'] ?? 'Traditional Handmade Crafts');
    $subTagline = $settings['card_tagline'] ?? 'Tradition in Every Stitch.';
    $logo = $logoSrc ?? ($settings['logo'] ?? null);
    $qr = $qrSrc ?? $card->qr_image_url;
    $website = $settings['website_url'] ?? url('/');
    $instagram = $settings['instagram_url'] ?? '';
    $phone = $settings['phone'] ?? '';
    $instagramHandle = $settings['instagram_handle'] ?? '';
    if (!$instagramHandle && $instagram) {
        $path = trim((string) parse_url($instagram, PHP_URL_PATH), '/');
        $instagramHandle = $path ? '@' . $path : '';
    }
    $websiteLabel = preg_replace('#^https?://(www\.)?#', '', rtrim((string)$website, '/'));
    $membership = 'Classic Member';
    if ($card->discount_percent !== null && (float)$card->discount_percent >= 15) $membership = 'Gold Member';
    elseif ($card->discount_percent !== null && (float)$card->discount_percent >= 8) $membership = 'Silver Member';
    elseif ($card->discount_percent !== null && (float)$card->discount_percent > 0) $membership = 'Privilege Member';
@endphp

<div class="page front">
    @if($logo)
        <div class="watermark"><img src="{{ $logo }}" alt=""></div>
    @endif
    <div class="frame"></div>
    <div class="frame-inner"></div>
    <div class="pattern pattern-top"><span class="pattern-dot-l"></span><span class="pattern-dot-r"></span></div>
    <div class="pattern pattern-bottom"><span class="pattern-dot-l"></span><span class="pattern-dot-r"></span></div>

    <div class="front-inner">
        <div class="brand-section">
            @if($logo)
                <div class="logo"><img src="{{ $logo }}" alt="logo"></div>
            @endif
            <div class="label label-center">Customer Name</div>
            <div class="customer-name">{{ $card->customer_name }}</div>
        </div>

        <div class="meta">
            <table class="meta-table">
                <tr>
                    <td style="width:50%;">
                        <div class="label">Customer ID</div>
                        <div class="meta-value">{{ $card->card_number }}</div>
                    </td>
                    <td style="width:50%;" class="meta-right">
                        <div class="label">Membership Level</div>
                        <div class="meta-value membership">{{ $membership }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<div class="page back">
    @if($logo)
        <div class="watermark"><img src="{{ $logo }}" alt=""></div>
    @endif
    <div class="frame"></div>
    <div class="frame-back-inner"></div>
    <div class="pattern pattern-top"><span class="pattern-dot-l"></span><span class="pattern-dot-r"></span></div>
    <div class="pattern pattern-bottom"><span class="pattern-dot-l"></span><span class="pattern-dot-r"></span></div>

    <div class="back-inner">
        <table class="back-table">
            <tr>
                <td class="back-left">
                    <div class="back-heading">Customer Loyalty Benefits</div>
                    <table class="benefits">
                        <tr>
                            <td class="benefit-mark">&#9830;</td>
                            <td>Exclusive Offers</td>
                            <td class="benefit-mark">&#9830;</td>
                            <td>Special Discounts</td>
                        </tr>
                        <tr>
                            <td class="benefit-mark">&#9830;</td>
                            <td>New Collection Updates</td>
                            <td class="benefit-mark">&#9830;</td>
                            <td>Priority Support</td>
                        </tr>
                    </table>
                    <div class="thankyou">Thank you for being a valued member of our heritage community.</div>
                    <div class="footer">
                        @if($websiteLabel)<span class="footer-item"><strong>WEB</strong> {{ $websiteLabel }}</span>@endif
                        @if($instagramHandle)<span class="footer-item"><strong>IG</strong> {{ $instagramHandle }}</span>@endif
                        @if($phone)<span class="footer-item"><strong>TEL</strong> {{ $phone }}</span>@endif
                    </div>
                </td>
                <td class="back-right">
                    <div class="qr-box"><img src="{{ $qr }}" alt="QR"></div>
                    <div class="scan">SCAN TO VERIFY<br>MEMBERSHIP</div>
                    <div class="back-id">{{ $card->card_number }}</div>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
