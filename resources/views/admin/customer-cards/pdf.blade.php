<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Customer Card - {{ $card->card_number }}</title>
<style>
@page { size: 85.6mm 54mm; margin: 0; }
body { margin:0; padding:0; font-family: DejaVu Sans, sans-serif; }
.page { width:85.6mm; height:54mm; position:relative; overflow:hidden; }
.front { background:#F5EBDD; color:#321C16; }
.back { background:#321C16; color:#FFF4E5; page-break-before:always; }
.frame { position:absolute; top:3.2mm; left:3.2mm; right:3.2mm; bottom:3.2mm; border:0.35mm solid #B38A4A; border-radius:3mm; z-index:2; }
.pattern-line { position:absolute; left:7mm; right:7mm; height:0.8mm; background:#C79A5B; opacity:.45; z-index:2; }
.pattern-line.top { top:5.6mm; }
.pattern-line.bottom { bottom:5.6mm; }
.watermark { position:absolute; top:16mm; left:20mm; width:45mm; opacity:0.06; z-index:1; }
.watermark img { width:45mm; }
.inner { position:absolute; top:6.5mm; left:6.8mm; right:6.8mm; bottom:6.5mm; }
.center { text-align:center; }
.logo img { width:34mm; height:16mm; object-fit:contain; display:block; margin:0 auto 1mm; }
.brand { font-size:14pt; font-weight:bold; letter-spacing:1.2px; color:#321C16; }
.tag { font-size:4.3pt; font-weight:bold; letter-spacing:1px; color:#651F28; margin-top:1mm; text-transform:uppercase; }
.stitch { font-size:6pt; color:#755D4D; margin-top:0.8mm; font-style:italic; }
.label { font-size:4.2pt; font-weight:bold; letter-spacing:0.8px; text-transform:uppercase; color:#755D4D; margin-bottom:0.8mm; }
.name { font-size:15pt; font-weight:bold; line-height:1; color:#321C16; margin-bottom:3.2mm; }
.row { width:100%; }
.col { float:left; width:50%; }
.col.r { text-align:right; }
.clear { clear:both; }
.value { font-size:6.2pt; font-weight:bold; color:#321C16; letter-spacing:0.4px; }
.value.m { color:#651F28; }
.kicker { font-size:4.3pt; font-weight:bold; letter-spacing:1px; text-transform:uppercase; color:#F5EBDD; margin-bottom:1mm; }
.heading { font-size:11pt; color:#FFF4E5; margin-bottom:2.5mm; }
.benefits { font-size:4.8pt; line-height:1.9; color:#FFF4E5; }
.thanks { font-size:5.5pt; line-height:1.4; color:#F5EBDD; margin-top:2mm; margin-bottom:2mm; }
.footer { font-size:3.8pt; color:#F5EBDD; line-height:1.7; }
.qr { background:#F5EBDD; padding:1.5mm; border:0.4mm solid #B38A4A; display:inline-block; }
.qr img { width:15mm; height:15mm; display:block; }
.scan { font-size:3.8pt; font-weight:bold; letter-spacing:0.5px; color:#FFF4E5; margin-top:1.2mm; line-height:1.5; }
.id { font-size:4pt; color:#F5EBDD; margin-top:1mm; }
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
    @php $wmLogo = $settings['dark_logo'] ?? ($settings['logo_dark'] ?? ($settings['logo'] ?? null)); @endphp
    @if($logo)<div class="watermark"><img src="{{ $logo }}" alt=""></div>@endif
    <div class="frame"></div>
    <div class="pattern-line top"></div>
    <div class="pattern-line bottom"></div>
    <div class="pattern-line top"></div>
    <div class="pattern-line bottom"></div>
    <div class="inner">
        <div class="center logo">
            @if($logo)<img src="{{ $logo }}" alt="logo">@endif
            <div class="label" style="margin-top:1mm;">Customer Name</div>
            <div class="name" style="text-align:center; font-size:16pt; margin-bottom:2mm;">{{ $card->customer_name }}</div>
        </div>

        <div class="row">
            <div class="col">
                <div class="label">Customer ID</div>
                <div class="value">{{ $card->card_number }}</div>
            </div>
            <div class="col r">
                <div class="label">Membership Level</div>
                <div class="value m">{{ $membership }}</div>
            </div>
            <div class="clear"></div>
        </div>
    </div>
</div>

<div class="page back">
    @php $wmLogo = $settings['dark_logo'] ?? ($settings['logo_dark'] ?? ($settings['logo'] ?? null)); @endphp
    @if($logo)<div class="watermark"><img src="{{ $logo }}" alt=""></div>@endif
    <div class="frame"></div>
    <div class="inner">
        <div class="row">
            <div class="col" style="width:62%;">
                <div class="heading">Customer Loyalty Benefits</div>
                <div class="benefits">
                    &#9830; Exclusive Offers<br>
                    &#9830; Special Discounts<br>
                    &#9830; New Collection Updates<br>
                    &#9830; Priority Support
                </div>
                <div class="thanks">Thank you for being a valued member of our heritage community.</div>
                <div class="footer">
                    @if($websiteLabel)WEB: {{ $websiteLabel }}<br>@endif
                    @if($instagramHandle)IG: {{ $instagramHandle }}<br>@endif
                    @if($phone)TEL: {{ $phone }}@endif
                </div>
            </div>
            <div class="col r" style="width:36%; text-align:center; padding-top:1mm;">
                <div class="qr"><img src="{{ $qr }}" alt="QR"></div>
                <div class="scan">SCAN TO VERIFY<br>MEMBERSHIP</div>
                <div class="id">{{ $card->card_number }}</div>
            </div>
            <div class="clear"></div>
        </div>
    </div>
</div>
</body>
</html>