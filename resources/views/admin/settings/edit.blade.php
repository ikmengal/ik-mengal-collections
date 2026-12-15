@extends('admin.layouts.master')
@section('title','Website Settings')
@section('page-title','Website Settings')
@section('content')
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><div class="fw-semibold mb-1">Please fix the following issues:</div><ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="row">
    <div class="col-12">
        <div class="card mb-4">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="mb-1">Website Settings</h4>
                <p class="mb-0 text-muted">Manage branding, contact details, social links, shipping, SEO and appearance for IK MENGAL.</p>
            </div>
            <span class="badge bg-label-primary">IK MENGAL Store</span>
            </div>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-4 col-md-5">
        <div class="card mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills flex-column gap-1" role="tablist">
            <li class="nav-item"><button class="nav-link active w-100 text-start" data-bs-toggle="tab" data-bs-target="#tab-branding" type="button" role="tab"><i class="ti ti-photo me-2"></i>Branding</button></li>
            <li class="nav-item"><button class="nav-link w-100 text-start" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab"><i class="ti ti-address-book me-2"></i>Contact & Social</button></li>
            <li class="nav-item"><button class="nav-link w-100 text-start" data-bs-toggle="tab" data-bs-target="#tab-shipping" type="button" role="tab"><i class="ti ti-truck me-2"></i>Shipping & SEO</button></li>
            <li class="nav-item"><button class="nav-link w-100 text-start" data-bs-toggle="tab" data-bs-target="#tab-appearance" type="button" role="tab"><i class="ti ti-palette me-2"></i>Appearance</button></li>
            <li class="nav-item"><button class="nav-link w-100 text-start" data-bs-toggle="tab" data-bs-target="#tab-frontend" type="button" role="tab"><i class="ti ti-layout me-2"></i>Frontend Content</button></li>
            </ul>
        </div>
        </div>

        <div class="card">
        <div class="card-body">
            <h6 class="mb-3">Current Branding</h6>
            <div class="mb-3">
            <div class="text-muted small mb-1">Logo</div>
            @if(!empty($settings['logo']))
                <div class="border rounded p-2 bg-light text-center"><img src="{{ $settings['logo'] }}" alt="Logo" style="max-height:56px;max-width:100%;object-fit:contain"></div>
            @else
                <div class="text-muted small">No logo uploaded</div>
            @endif
            </div>
            <div class="mb-3">
            <div class="text-muted small mb-1">Favicon</div>
            @if(!empty($settings['favicon']))
                <img src="{{ $settings['favicon'] }}" alt="Favicon" style="height:40px;width:40px;object-fit:contain" class="border rounded p-1 bg-light">
            @else
                <div class="text-muted small">No favicon uploaded</div>
            @endif
            </div>
            <div>
            <div class="text-muted small mb-1">Stamp</div>
            @if(!empty($settings['stamp']))
                <div class="border rounded p-2 bg-light d-inline-block"><img src="{{ $settings['stamp'] }}" alt="Stamp" style="max-height:70px;max-width:140px;object-fit:contain"></div>
            @else
                <div class="text-muted small">No stamp uploaded</div>
            @endif
            </div>

            <div class="mt-3">
            <div class="text-muted small mb-1">Signature</div>
            @if(!empty($settings['signature']))
                <div class="border rounded p-2 bg-light d-inline-block"><img src="{{ $settings['signature'] }}" alt="Signature" style="max-height:60px;max-width:160px;object-fit:contain"></div>
            @else
                <div class="text-muted small">No signature uploaded</div>
            @endif
            </div>
        </div>
        </div>
    </div>

    <div class="col-xl-9 col-lg-8 col-md-7">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="js-ajax-form">
        @csrf
        @method('PUT')
        <div class="alert alert-danger js-form-errors d-none"></div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="text-muted small">Apni required tab/section update karein aur save karein.</div>
            <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Save Settings</button>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab-branding" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Brand Identity</h5><small class="text-muted">Logo, favicon, stamp and basic brand details.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Brand Name</label><input name="settings[brand_name]" class="form-control" value="{{ old('settings.brand_name', $settings['brand_name'] ?? 'IK MENGAL') }}"></div>
                    <div class="col-md-6"><label class="form-label">Tagline</label><input name="settings[brand_tagline]" class="form-control" value="{{ old('settings.brand_tagline', $settings['brand_tagline'] ?? '') }}"></div>
                    <div class="col-12"><label class="form-label">Announcement Bar Text</label><input name="settings[announcement_text]" class="form-control" value="{{ old('settings.announcement_text', $settings['announcement_text'] ?? '') }}" placeholder="Free shipping, handmade quality, etc."></div>
                </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Brand Assets</h5><small class="text-muted">Upload logo, dark logo, favicon and company stamp.</small></div>
                <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                    <label class="form-label">Logo (Light)</label>
                    <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                    @if(!empty($settings['logo']))<div class="mt-2 border rounded p-3 bg-light text-center"><img src="{{ $settings['logo'] }}" alt="Logo" style="max-height:70px;max-width:100%;object-fit:contain"></div>@endif
                    </div>
                    <div class="col-md-6">
                    <label class="form-label">Logo (Dark)</label>
                    <input type="file" name="logo_dark" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                    @if(!empty($settings['logo_dark']))<div class="mt-2 border rounded p-3 bg-dark text-center"><img src="{{ $settings['logo_dark'] }}" alt="Dark Logo" style="max-height:70px;max-width:100%;object-fit:contain"></div>@endif
                    </div>
                    <div class="col-md-6">
                    <label class="form-label">Favicon</label>
                    <input type="file" name="favicon" class="form-control" accept=".png,.jpg,.jpeg,.ico,.webp,.svg">
                    @if(!empty($settings['favicon']))<div class="mt-2"><img src="{{ $settings['favicon'] }}" alt="Favicon" style="height:44px;width:44px;object-fit:contain" class="border rounded p-1 bg-light"></div>@endif
                    <div class="form-text">Recommended: square PNG/ICO/WEBP.</div>
                    </div>
                    <div class="col-md-6">
                    <label class="form-label">Company Stamp (Invoice)</label>
                    <input type="file" name="stamp" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                    @if(!empty($settings['stamp']))<div class="mt-2 border rounded p-3 bg-light d-inline-block"><img src="{{ $settings['stamp'] }}" alt="Company Stamp" style="max-height:90px;max-width:180px;object-fit:contain"></div>@endif
                    <div class="form-text">Used on PDF invoices.</div>
                    </div>
                    <div class="col-md-6">
                    <label class="form-label">Authorized Signature (Invoice)</label>
                    <input type="file" name="signature" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                    @if(!empty($settings['signature']))<div class="mt-2 border rounded p-3 bg-light d-inline-block"><img src="{{ $settings['signature'] }}" alt="Authorized Signature" style="max-height:80px;max-width:180px;object-fit:contain"></div>@endif
                    <div class="form-text">Used on PDF invoices as authorized signature.</div>
                    </div>
                </div>
                </div>
            </div>
            </div>

            <div class="tab-pane fade" id="tab-contact" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Contact Information</h5><small class="text-muted">Store contact details shown on website/invoice.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Primary Phone</label><input name="settings[phone]" class="form-control" value="{{ old('settings.phone', $settings['phone'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">Secondary Phone</label><input name="settings[phone_secondary]" class="form-control" value="{{ old('settings.phone_secondary', $settings['phone_secondary'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="settings[email]" class="form-control" value="{{ old('settings.email', $settings['email'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">Support Email</label><input type="email" name="settings[support_email]" class="form-control" value="{{ old('settings.support_email', $settings['support_email'] ?? '') }}"></div>
                    <div class="col-12"><label class="form-label">Address</label><input name="settings[address]" class="form-control" value="{{ old('settings.address', $settings['address'] ?? '') }}"></div>
                    <div class="col-md-4"><label class="form-label">City</label><input name="settings[city]" class="form-control" value="{{ old('settings.city', $settings['city'] ?? '') }}"></div>
                    <div class="col-md-4"><label class="form-label">Country</label><input name="settings[country]" class="form-control" value="{{ old('settings.country', $settings['country'] ?? 'Pakistan') }}"></div>
                    <div class="col-md-4"><label class="form-label">Business Hours</label><input name="settings[business_hours]" class="form-control" value="{{ old('settings.business_hours', $settings['business_hours'] ?? '') }}" placeholder="Mon-Sat, 10:00 AM - 7:00 PM"></div>
                </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Social Links</h5><small class="text-muted">Links for your storefront footer and contact sections.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">WhatsApp URL</label><input name="settings[whatsapp_url]" class="form-control" value="{{ old('settings.whatsapp_url', $settings['whatsapp_url'] ?? '') }}" placeholder="https://wa.me/..."></div>
                    <div class="col-md-6"><label class="form-label">Instagram URL</label><input name="settings[instagram_url]" class="form-control" value="{{ old('settings.instagram_url', $settings['instagram_url'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">Facebook URL</label><input name="settings[facebook_url]" class="form-control" value="{{ old('settings.facebook_url', $settings['facebook_url'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">TikTok URL</label><input name="settings[tiktok_url]" class="form-control" value="{{ old('settings.tiktok_url', $settings['tiktok_url'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">YouTube URL</label><input name="settings[youtube_url]" class="form-control" value="{{ old('settings.youtube_url', $settings['youtube_url'] ?? '') }}"></div>
                </div>
                </div>
            </div>
            </div>

            <div class="tab-pane fade" id="tab-shipping" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Shipping & Currency</h5><small class="text-muted">Checkout and shipping configuration.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Currency Code</label><input name="settings[currency_code]" class="form-control" value="{{ old('settings.currency_code', $settings['currency_code'] ?? 'PKR') }}"></div>
                    <div class="col-md-6"><label class="form-label">Currency Symbol</label><input name="settings[currency_symbol]" class="form-control" value="{{ old('settings.currency_symbol', $settings['currency_symbol'] ?? 'PKR') }}"></div>
                    <div class="col-md-6"><label class="form-label">Free Shipping Threshold</label><input type="number" step="0.01" min="0" name="settings[free_shipping_threshold]" class="form-control" value="{{ old('settings.free_shipping_threshold', $settings['free_shipping_threshold'] ?? '') }}"></div>
                    <div class="col-md-6"><label class="form-label">Flat Shipping Rate</label><input type="number" step="0.01" min="0" name="settings[flat_shipping_rate]" class="form-control" value="{{ old('settings.flat_shipping_rate', $settings['flat_shipping_rate'] ?? '') }}"></div>
                </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">SEO & Footer</h5><small class="text-muted">Default metadata and footer content.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Default Meta Title</label><input name="settings[meta_title]" class="form-control" value="{{ old('settings.meta_title', $settings['meta_title'] ?? '') }}"></div>
                    <div class="col-12"><label class="form-label">Default Meta Description</label><textarea name="settings[meta_description]" class="form-control" rows="3">{{ old('settings.meta_description', $settings['meta_description'] ?? '') }}</textarea></div>
                    <div class="col-12"><label class="form-label">Footer About</label><textarea name="settings[footer_about]" class="form-control" rows="4">{{ old('settings.footer_about', $settings['footer_about'] ?? '') }}</textarea></div>
                    <div class="col-12"><label class="form-label">Footer Note</label><input name="settings[footer_note]" class="form-control" value="{{ old('settings.footer_note', $settings['footer_note'] ?? '') }}" placeholder="© IK MENGAL. All rights reserved."></div>
                </div>
                </div>
            </div>
            </div>

            <div class="tab-pane fade" id="tab-appearance" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Theme Appearance</h5><small class="text-muted">Default mode and brand colors.</small></div>
                <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                    <label class="form-label">Default Theme Mode</label>
                    <select name="settings[theme_mode]" class="form-select">
                        @php $mode = old('settings.theme_mode', $settings['theme_mode'] ?? 'light'); @endphp
                        <option value="light" @selected($mode==='light')>Light</option>
                        <option value="dark" @selected($mode==='dark')>Dark</option>
                        <option value="system" @selected($mode==='system')>System</option>
                    </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Custom Head Scripts (optional)</label><input name="settings[custom_head_scripts]" class="form-control" value="{{ old('settings.custom_head_scripts', $settings['custom_head_scripts'] ?? '') }}" placeholder="Analytics / meta scripts (optional)"></div>
                    <div class="col-md-4"><label class="form-label">Ivory</label><input name="settings[color_ivory]" class="form-control" value="{{ old('settings.color_ivory', $settings['color_ivory'] ?? '#F5EFE5') }}"></div>
                    <div class="col-md-4"><label class="form-label">Terracotta</label><input name="settings[color_terracotta]" class="form-control" value="{{ old('settings.color_terracotta', $settings['color_terracotta'] ?? '#8C593C') }}"></div>
                    <div class="col-md-4"><label class="form-label">Forest</label><input name="settings[color_forest]" class="form-control" value="{{ old('settings.color_forest', $settings['color_forest'] ?? '#35483B') }}"></div>
                    <div class="col-md-4"><label class="form-label">Gold</label><input name="settings[color_gold]" class="form-control" value="{{ old('settings.color_gold', $settings['color_gold'] ?? '#B58A53') }}"></div>
                    <div class="col-md-4"><label class="form-label">Brown</label><input name="settings[color_brown]" class="form-control" value="{{ old('settings.color_brown', $settings['color_brown'] ?? '#302720') }}"></div>
                </div>
                </div>
            </div>
            </div>
        </div>


            <div class="tab-pane fade" id="tab-frontend" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-1">Frontend Content</h5><small class="text-muted">Homepage hero fallback, trust strip, footer labels, and social handle.</small></div>
                <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Hero Eyebrow</label><input name="settings[hero_eyebrow]" class="form-control" value="{{ $settings['hero_eyebrow'] ?? '' }}" placeholder="Handmade in Balochistan"></div>
                <div class="col-md-4"><label class="form-label">Hero Button Text</label><input name="settings[hero_button_text]" class="form-control" value="{{ $settings['hero_button_text'] ?? '' }}" placeholder="Shop the Collection"></div>
                <div class="col-md-4"><label class="form-label">Hero Secondary Button Text</label><input name="settings[hero_secondary_button_text]" class="form-control" value="{{ $settings['hero_secondary_button_text'] ?? '' }}" placeholder="Our Story"></div>
                <div class="col-md-4"><label class="form-label">Hero Secondary Button Link</label><input name="settings[hero_button_link]" class="form-control" value="{{ $settings['hero_button_link'] ?? '' }}" placeholder="/about-our-brand"></div>
                <div class="col-md-4"><label class="form-label">Instagram Handle</label><input name="settings[instagram_handle]" class="form-control" value="{{ $settings['instagram_handle'] ?? '' }}" placeholder="@ikmengal"></div>
                <div class="col-md-4"><label class="form-label">Footer Copyright</label><input name="settings[footer_copyright]" class="form-control" value="{{ $settings['footer_copyright'] ?? '' }}" placeholder="© 2026 IK MENGAL. All rights reserved."></div>

                <div class="col-12"><hr class="my-2"><h6 class="mb-0">Trust Strip</h6></div>
                @for($i=1;$i<=4;$i++)
                <div class="col-md-4"><label class="form-label">Trust {{ $i }} Icon (Bootstrap Icon class)</label><input name="settings[trust_{{ $i }}_icon]" class="form-control" value="{{ $settings['trust_'.$i.'_icon'] ?? '' }}" placeholder="bi-hand-thumbs-up"></div>
                <div class="col-md-4"><label class="form-label">Trust {{ $i }} Title</label><input name="settings[trust_{{ $i }}_title]" class="form-control" value="{{ $settings['trust_'.$i.'_title'] ?? '' }}"></div>
                <div class="col-md-4"><label class="form-label">Trust {{ $i }} Text</label><input name="settings[trust_{{ $i }}_text]" class="form-control" value="{{ $settings['trust_'.$i.'_text'] ?? '' }}"></div>
                @endfor

                <div class="col-12"><hr class="my-2"><h6 class="mb-0">Craftsmanship Page Images</h6><small class="text-muted">Ye images /our-craftsmanship page ke beech wale 2 image blocks me show hoti hain.</small></div>
                <div class="col-md-6">
                <label class="form-label">Craftsmanship Image 1</label>
                <input type="file" name="craftsmanship_image_1" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                @if(!empty($settings['craftsmanship_image_1']))<div class="mt-2 border rounded p-2 bg-light"><img src="{{ $settings['craftsmanship_image_1'] }}" alt="Craftsmanship 1" style="max-height:90px;max-width:100%;object-fit:cover"></div>@endif
                </div>
                <div class="col-md-6">
                <label class="form-label">Craftsmanship Image 2</label>
                <input type="file" name="craftsmanship_image_2" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                @if(!empty($settings['craftsmanship_image_2']))<div class="mt-2 border rounded p-2 bg-light"><img src="{{ $settings['craftsmanship_image_2'] }}" alt="Craftsmanship 2" style="max-height:90px;max-width:100%;object-fit:cover"></div>@endif
                </div>

                <div class="col-12"><hr class="my-2"><h6 class="mb-0">Footer Labels</h6></div>
                <div class="col-md-4"><label class="form-label">Footer Shop Title</label><input name="settings[footer_shop_title]" class="form-control" value="{{ $settings['footer_shop_title'] ?? '' }}" placeholder="Shop"></div>
                <div class="col-md-4"><label class="form-label">Footer Links Title</label><input name="settings[footer_links_title]" class="form-control" value="{{ $settings['footer_links_title'] ?? '' }}" placeholder="Our World"></div>
                <div class="col-md-4"><label class="form-label">Footer Newsletter Title</label><input name="settings[footer_newsletter_title]" class="form-control" value="{{ $settings['footer_newsletter_title'] ?? '' }}" placeholder="Join Our Story"></div>
                <div class="col-12"><label class="form-label">Footer Newsletter Text</label><input name="settings[footer_newsletter_text]" class="form-control" value="{{ $settings['footer_newsletter_text'] ?? '' }}" placeholder="Receive stories of craft, new arrivals, and exclusive offers..."></div>
                </div>
            </div>
            </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-2 border-top">
            <div class="text-muted small">Save all settings. Uploaded logo/favicon/stamp previews refresh after save.</div>
            <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Save Settings</button>
        </div>
        </form>

    </div>
    </div>
@endsection
