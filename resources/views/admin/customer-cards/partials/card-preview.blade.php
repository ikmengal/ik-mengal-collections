@php
    $brandName = $settings['brand_name'] ?? 'IK MENGAL';
    $tagline = $settings['brand_tagline'] ?? ($settings['tagline'] ?? 'Traditional Handmade Crafts');
    $subTagline = $settings['card_tagline'] ?? 'Tradition in Every Stitch.';
    $logo = $settings['logo'] ?? null;
    $website = $settings['website_url'] ?? url('/');
    $instagram = $settings['instagram_url'] ?? '';
    $facebook = $settings['facebook_url'] ?? '';
    $whatsapp = $settings['whatsapp_url'] ?? '';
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
    $qrUrl = $card->qr_image_url;
@endphp

<div class="ikm-membership-cards">
    {{-- FRONT SIDE --}}
    <div class="ikm-card ikm-card-front" id="ikmCardFront">
        @php $wmLogo = $settings['dark_logo'] ?? ($settings['logo_dark'] ?? ($settings['logo'] ?? null)); @endphp
        @if($wmLogo)
            <div class="ikm-watermark" aria-hidden="true"><img src="{{ $wmLogo }}" alt=""></div>
        @endif
        <div class="ikm-safe-frame"></div>
        <div class="ikm-pattern-top" aria-hidden="true">
            <svg viewBox="0 0 860 28" preserveAspectRatio="none"><defs><pattern id="p1t{{ $card->id }}" x="0" y="0" width="40" height="28" patternUnits="userSpaceOnUse"><path d="M20 3 L30 13 L20 23 L10 13 Z" fill="none" stroke="#B38A4A" stroke-width="1.2"/><path d="M20 9 L24 13 L20 17 L16 13 Z" fill="#651F28"/><circle cx="0" cy="13" r="1.5" fill="#B38A4A"/><circle cx="40" cy="13" r="1.5" fill="#B38A4A"/></pattern></defs><rect width="860" height="28" fill="url(#p1t{{ $card->id }})"/></svg>
        </div>

        <div class="ikm-front-inner">
            <div class="ikm-brand-section">
                @if($logo)
                    <img src="{{ $logo }}" alt="{{ $brandName }} logo" class="ikm-logo">
                @endif
                <div class="ikm-label ikm-label-center">Customer Name</div>
                <div class="ikm-customer-name">{{ $card->customer_name }}</div>
            </div>

            <div class="ikm-customer-section">

                <div class="ikm-meta-grid">
                    <div class="ikm-meta-item">
                        <div class="ikm-label">Customer ID</div>
                        <div class="ikm-meta-value">{{ $card->card_number }}</div>
                    </div>
                    <div class="ikm-meta-item ikm-meta-right">
                        <div class="ikm-label">Membership Level</div>
                        <div class="ikm-meta-value ikm-membership">{{ $membership }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ikm-pattern-bottom" aria-hidden="true">
            <svg viewBox="0 0 860 28" preserveAspectRatio="none"><defs><pattern id="p1b{{ $card->id }}" x="0" y="0" width="40" height="28" patternUnits="userSpaceOnUse"><path d="M20 3 L30 13 L20 23 L10 13 Z" fill="none" stroke="#B38A4A" stroke-width="1.2"/><path d="M20 9 L24 13 L20 17 L16 13 Z" fill="#651F28"/><circle cx="0" cy="13" r="1.5" fill="#B38A4A"/><circle cx="40" cy="13" r="1.5" fill="#B38A4A"/></pattern></defs><rect width="860" height="28" fill="url(#p1b{{ $card->id }})"/></svg>
        </div>
    </div>

    {{-- BACK SIDE --}}
    <div class="ikm-card ikm-card-back" id="ikmCardBack">
        @php $wmLogo = $settings['dark_logo'] ?? ($settings['logo_dark'] ?? ($settings['logo'] ?? null)); @endphp
        @if($wmLogo)
            <div class="ikm-watermark ikm-watermark-back" aria-hidden="true"><img src="{{ $wmLogo }}" alt=""></div>
        @endif
        <div class="ikm-safe-frame ikm-safe-frame-back"></div>
        <div class="ikm-pattern-top" aria-hidden="true">
            <svg viewBox="0 0 860 28" preserveAspectRatio="none"><defs><pattern id="p2t{{ $card->id }}" x="0" y="0" width="40" height="28" patternUnits="userSpaceOnUse"><path d="M20 3 L30 13 L20 23 L10 13 Z" fill="none" stroke="#B38A4A" stroke-width="1.2"/><path d="M20 9 L24 13 L20 17 L16 13 Z" fill="#F5EBDD" opacity=".45"/><circle cx="0" cy="13" r="1.5" fill="#B38A4A"/><circle cx="40" cy="13" r="1.5" fill="#B38A4A"/></pattern></defs><rect width="860" height="28" fill="url(#p2t{{ $card->id }})"/></svg>
        </div>

        <div class="ikm-back-inner">
            <div class="ikm-back-left">
                <div class="ikm-back-heading">Customer Loyalty Benefits</div>

                <div class="ikm-benefits-list">
                    <div class="ikm-benefit-item"><span class="ikm-benefit-mark">&#9830;</span><span>Exclusive Offers</span></div>
                    <div class="ikm-benefit-item"><span class="ikm-benefit-mark">&#9830;</span><span>Special Discounts</span></div>
                    <div class="ikm-benefit-item"><span class="ikm-benefit-mark">&#9830;</span><span>New Collection Updates</span></div>
                    <div class="ikm-benefit-item"><span class="ikm-benefit-mark">&#9830;</span><span>Priority Support</span></div>
                </div>

                <div class="ikm-thankyou">Thank you for being a valued member of our heritage community.</div>

                <div class="ikm-back-footer">
                    @if($websiteLabel)<div class="ikm-footer-item"><strong>WEB</strong> {{ $websiteLabel }}</div>@endif
                    @if($instagramHandle)<div class="ikm-footer-item"><strong>IG</strong> {{ $instagramHandle }}</div>@endif
                    @if($phone)<div class="ikm-footer-item"><strong>TEL</strong> {{ $phone }}</div>@endif
                </div>
            </div>

            <div class="ikm-back-right">
                <div class="ikm-qr-box">
                    <img src="{{ $qrUrl }}" alt="QR code for {{ $card->customer_name }}" class="ikm-qr">
                </div>
                <div class="ikm-scan-text">SCAN TO VERIFY MEMBERSHIP</div>
                <div class="ikm-back-id">{{ $card->card_number }}</div>
            </div>
        </div>

        <div class="ikm-pattern-bottom" aria-hidden="true">
            <svg viewBox="0 0 860 28" preserveAspectRatio="none"><defs><pattern id="p2b{{ $card->id }}" x="0" y="0" width="40" height="28" patternUnits="userSpaceOnUse"><path d="M20 3 L30 13 L20 23 L10 13 Z" fill="none" stroke="#B38A4A" stroke-width="1.2"/><path d="M20 9 L24 13 L20 17 L16 13 Z" fill="#F5EBDD" opacity=".45"/><circle cx="0" cy="13" r="1.5" fill="#B38A4A"/><circle cx="40" cy="13" r="1.5" fill="#B38A4A"/></pattern></defs><rect width="860" height="28" fill="url(#p2b{{ $card->id }})"/></svg>
        </div>
    </div>
</div>

<style>
.ikm-membership-cards{
    display:flex;
    gap:32px;
    justify-content:center;
    align-items:flex-start;
    flex-wrap:wrap;
}
.ikm-card{
    width:min(100%, 560px);
    aspect-ratio: 85.6 / 54;
    border-radius:20px;
    position:relative;
    overflow:hidden;
    box-shadow:0 24px 50px rgba(50,28,22,.22);
}
.ikm-card-front{
    background:#F5EBDD;
    color:#321C16;
}
.ikm-card-back{
    background:#321C16;
    color:#FFF4E5;
}
.ikm-safe-frame{
    position:absolute;
    inset:12px;
    border:1px solid rgba(179,138,74,.70);
    border-radius:12px;
    pointer-events:none;
    z-index:2;
}
.ikm-safe-frame::after{
    content:'';
    position:absolute;
    inset:5px;
    border:1px solid rgba(101,31,40,.14);
    border-radius:8px;
}
.ikm-safe-frame-back{
    border-color:rgba(179,138,74,.60);
}
.ikm-safe-frame-back::after{
    border-color:rgba(245,235,221,.10);
}
.ikm-pattern-top, .ikm-pattern-bottom{
    position:absolute;
    left:30px; right:30px;
    height:18px;
    z-index:3;
}
.ikm-pattern-top{ top:20px; }
.ikm-pattern-bottom{ bottom:20px; }
.ikm-pattern-top svg, .ikm-pattern-bottom svg{ width:100%; height:100%; display:block; }

.ikm-front-inner{
    position:relative;
    z-index:4;
    height:100%;
    padding:46px 42px 44px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    box-sizing:border-box;
}
.ikm-brand-section{
    text-align:center;
    padding-top:2px;
}
.ikm-logo{
    width:auto;
    max-width:68%;
    height:118px;
    object-fit:contain;
    display:block;
    margin:0 auto 12px;
}
.ikm-brand-name{
    font-family: "Cormorant Garamond", Georgia, "Times New Roman", serif;
    font-size:40px;
    line-height:0.95;
    font-weight:700;
    letter-spacing:2px;
    color:#321C16;
    margin:0;
}
.ikm-brand-tagline{
    margin-top:8px;
    font-family:"Montserrat", Arial, sans-serif;
    font-size:10px;
    font-weight:700;
    letter-spacing:2.4px;
    text-transform:uppercase;
    color:#651F28;
}
.ikm-brand-stitch{
    margin-top:5px;
    font-family:"Cormorant Garamond", Georgia, "Times New Roman", serif;
    font-size:16px;
    font-style:italic;
    color:#755D4D;
}
.ikm-customer-section{
    margin-top:0;
}
.ikm-customer-block{ margin-bottom:0; }
.ikm-label{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:8.5px;
    font-weight:700;
    letter-spacing:2px;
    text-transform:uppercase;
    color:#755D4D;
    margin-bottom:5px;
}
.ikm-customer-name{
    font-family:"Cormorant Garamond", Georgia, "Times New Roman", serif;
    font-size:46px;
    line-height:0.95;
    font-weight:700;
    color:#321C16;
    word-wrap:break-word;
    text-align:center;
    margin-top:4px;
}
.ikm-label-center{ text-align:center; }
.ikm-meta-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    align-items:end;
}
.ikm-meta-right{ text-align:right; }
.ikm-meta-value{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:14px;
    line-height:1.35;
    font-weight:600;
    letter-spacing:1px;
    color:#321C16;
}
.ikm-membership{ color:#651F28; }

.ikm-watermark{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:1;
    pointer-events:none;
}
.ikm-watermark img{
    width:58%;
    max-width:320px;
    opacity:.05;
    filter: grayscale(100%) contrast(90%);
}
.ikm-watermark-back img{
    opacity:.06;
    filter: brightness(0) invert(1);
}
.ikm-back-inner{
    position:relative;
    z-index:4;
    height:100%;
    padding:48px 38px 42px;
    display:grid;
    grid-template-columns: 1.25fr 0.85fr;
    gap:24px;
    box-sizing:border-box;
}
.ikm-back-left{
    min-width:0;
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.ikm-back-brand{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:10px;
    font-weight:700;
    letter-spacing:2.2px;
    text-transform:uppercase;
    color:#F5EBDD;
    margin-bottom:6px;
}
.ikm-back-heading{
    font-family:"Cormorant Garamond", Georgia, "Times New Roman", serif;
    font-size:30px;
    line-height:1.05;
    color:#FFF4E5;
    margin-bottom:16px;
    letter-spacing:.4px;
}
.ikm-benefits-list{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px 14px;
    margin-bottom:14px;
}
.ikm-benefit-item{
    display:flex;
    gap:8px;
    align-items:flex-start;
    font-family:"Montserrat", Arial, sans-serif;
    font-size:9.5px;
    line-height:1.6;
    color:#FFF4E5;
    letter-spacing:.2px;
}
.ikm-benefit-mark{
    color:#B38A4A;
    font-size:12px;
    line-height:1.2;
    flex-shrink:0;
}
.ikm-thankyou{
    font-family:"Cormorant Garamond", Georgia, "Times New Roman", serif;
    font-size:15px;
    line-height:1.45;
    color:#F5EBDD;
    margin-bottom:14px;
    max-width:92%;
    font-style:italic;
}
.ikm-back-footer{
    display:flex;
    flex-wrap:wrap;
    gap:8px 14px;
}
.ikm-footer-item{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:8.5px;
    line-height:1.4;
    color:#F5EBDD;
}
.ikm-footer-item strong{
    color:#B38A4A;
    margin-right:4px;
    letter-spacing:.5px;
}
.ikm-back-right{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
}
.ikm-qr-box{
    background:#F5EBDD;
    padding:10px;
    border-radius:10px;
    border:2px solid #B38A4A;
    margin-bottom:10px;
}
.ikm-qr{
    width:108px;
    height:108px;
    display:block;
}
.ikm-scan-text{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:9px;
    font-weight:700;
    letter-spacing:1.3px;
    line-height:1.5;
    color:#FFF4E5;
    margin-bottom:6px;
}
.ikm-back-id{
    font-family:"Montserrat", Arial, sans-serif;
    font-size:8.5px;
    color:#F5EBDD;
    letter-spacing:.8px;
}

@media (max-width: 1100px){
    .ikm-card{ width:min(100%, 520px); }
    .ikm-customer-name{ font-size:36px; }
}
@media (max-width: 700px){
    .ikm-card{
        width:100%;
        max-width:420px;
        aspect-ratio:auto;
        min-height:280px;
    }
    .ikm-front-inner{ padding:44px 24px 38px; }
    .ikm-back-inner{
        padding:44px 24px 38px;
        grid-template-columns:1fr;
    }
    .ikm-logo{ max-width:72%; height:90px; }
    .ikm-brand-name{ font-size:32px; }
    .ikm-customer-name{ font-size:38px; }
    .ikm-meta-grid{ grid-template-columns:1fr; gap:12px; }
    .ikm-meta-right{ text-align:left; }
    .ikm-benefits-list{ grid-template-columns:1fr; }
    .ikm-back-right{ align-items:flex-start; text-align:left; }
}
@media print{
    .ikm-card{ box-shadow:none; break-inside:avoid; page-break-inside:avoid; }
}
</style>