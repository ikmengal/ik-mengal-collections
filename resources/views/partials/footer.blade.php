<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="footer-brand mb-3">
                        @if(!empty($siteSettings['logo_dark']) || !empty($siteSettings['logo']))
                            <a href="{{ route('home') }}" class="d-inline-block mb-3">
                                <img src="{{ $siteSettings['logo_dark'] ?: $siteSettings['logo'] }}" alt="{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}" style="max-height:72px; width:auto; display:block;">
                            </a>
                            <span class="brand-tagline d-block">{{ $siteSettings['brand_tagline'] ?? 'Traditional Handmade Crafts' }}</span>
                        @else
                            <span class="brand-name">{{ $siteSettings['brand_name'] ?? 'IK MENGAL' }}</span>
                            <span class="brand-tagline d-block mb-3">{{ $siteSettings['brand_tagline'] ?? 'Traditional Handmade Crafts' }}</span>
                        @endif
                    </div>
                    <p class="footer-about">{{ $siteSettings['footer_about'] ?? 'Celebrating the heritage of Balochistan through handcrafted textiles, made with patience, skill, and soul. Each piece carries a story of tradition passed through generations.' }}</p>
                    <div class="footer-socials d-flex gap-3 mt-3">
                        @if(!empty($siteSettings['instagram_url']))
                            <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if(!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if(!empty($siteSettings['whatsapp_url']))
                            <a href="{{ $siteSettings['whatsapp_url'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        @endif
                        @if(!empty($siteSettings['tiktok_url']))
                            <a href="{{ $siteSettings['tiktok_url'] }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        @endif
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">{{ $siteSettings['footer_shop_title'] ?? 'Shop' }}</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('shop.index') }}">{{ $siteSettings['footer_all_products_label'] ?? 'All Products' }}</a></li>
                        @foreach($navCategories->take(6) as $cat)
                            <li><a href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">{{ $siteSettings['footer_links_title'] ?? 'Our World' }}</h6>
                    <ul class="footer-links">
                        @php
                            $cmsLinks = collect($footerPages ?? [])->filter(function($p){
                                return in_array($p->slug, ['about-our-brand','our-craftsmanship','contact-us','faqs','shipping-policy','return-policy','privacy-policy']);
                            });
                            $labelMap = [
                                'about-our-brand' => route('about'),
                                'our-craftsmanship' => route('craftsmanship'),
                                'contact-us' => route('contact'),
                                'faqs' => route('faqs'),
                                'shipping-policy' => route('policy.shipping'),
                                'return-policy' => route('policy.return'),
                                'privacy-policy' => route('policy.privacy'),
                            ];
                        @endphp
                        @forelse($cmsLinks->whereIn('slug', ['about-our-brand','our-craftsmanship','contact-us','faqs']) as $p)
                            <li><a href="{{ $labelMap[$p->slug] ?? '#' }}">{{ $p->title }}</a></li>
                        @empty
                            <li><a href="{{ route('about') }}">About Our Brand</a></li>
                            <li><a href="{{ route('craftsmanship') }}">Our Craftsmanship</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li><a href="{{ route('faqs') }}">FAQs</a></li>
                        @endforelse
                        <li><a href="{{ route('track-order.index') }}">{{ $siteSettings['track_order_label'] ?? 'Track Order' }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="footer-title">{{ $siteSettings['footer_newsletter_title'] ?? 'Join Our Story' }}</h6>
                    <p class="footer-newsletter-text">{{ $siteSettings['footer_newsletter_text'] ?? 'Receive stories of craft, new arrivals, and exclusive offers from IK MENGAL.' }}</p>
                    <form action="{{ route('newsletter.store') }}" method="POST" class="footer-newsletter">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control rounded-0" placeholder="Your email address" required>
                            <button class="btn btn-brand" type="submit">Subscribe</button>
                        </div>
                        @error('email')<div class="small text-warning mt-1">{{ $message }}</div>@enderror
                    </form>
                    <div class="footer-contact mt-4">
                        @if(!empty($siteSettings['email']))
                            <p><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $siteSettings['email'] }}">{{ $siteSettings['email'] }}</a></p>
                        @endif
                        @if(!empty($siteSettings['phone']))
                            <p><i class="bi bi-telephone me-2"></i><a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone']) }}">{{ $siteSettings['phone'] }}</a></p>
                        @endif
                        @if(!empty($siteSettings['address']))
                            <p><i class="bi bi-geo-alt me-2"></i>{{ $siteSettings['address'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0">{{ $siteSettings['footer_copyright'] ?? ('© '.date('Y').' '.($siteSettings['brand_name'] ?? 'IK MENGAL').'. All rights reserved.') }}</p>
            <div class="footer-bottom-links d-flex gap-3">
                @php
                    $policyPages = collect($footerPages ?? [])->whereIn('slug', ['shipping-policy','return-policy','privacy-policy']);
                    $policyRoutes = ['shipping-policy'=>route('policy.shipping'),'return-policy'=>route('policy.return'),'privacy-policy'=>route('policy.privacy')];
                @endphp
                @forelse($policyPages as $p)
                    <a href="{{ $policyRoutes[$p->slug] ?? '#' }}">{{ $p->title }}</a>
                @empty
                    <a href="{{ route('policy.shipping') }}">Shipping</a>
                    <a href="{{ route('policy.return') }}">Returns</a>
                    <a href="{{ route('policy.privacy') }}">Privacy</a>
                @endforelse
            </div>
        </div>
    </div>
</footer>
