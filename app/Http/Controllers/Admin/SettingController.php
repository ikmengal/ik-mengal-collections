<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SettingController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array { return [new Middleware('permission:settings.manage')]; }

    public function edit()
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->toArray();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.brand_name' => ['nullable', 'string', 'max:120'],
            'settings.brand_tagline' => ['nullable', 'string', 'max:160'],
            'settings.meta_title' => ['nullable', 'string', 'max:160'],
            'settings.meta_description' => ['nullable', 'string', 'max:255'],
            'settings.announcement_text' => ['nullable', 'string', 'max:255'],
            'settings.phone' => ['nullable', 'string', 'max:60'],
            'settings.phone_secondary' => ['nullable', 'string', 'max:60'],
            'settings.email' => ['nullable', 'email', 'max:120'],
            'settings.support_email' => ['nullable', 'email', 'max:120'],
            'settings.address' => ['nullable', 'string', 'max:255'],
            'settings.city' => ['nullable', 'string', 'max:120'],
            'settings.country' => ['nullable', 'string', 'max:120'],
            'settings.business_hours' => ['nullable', 'string', 'max:255'],
            'settings.whatsapp_url' => ['nullable', 'string', 'max:255'],
            'settings.instagram_url' => ['nullable', 'string', 'max:255'],
            'settings.facebook_url' => ['nullable', 'string', 'max:255'],
            'settings.tiktok_url' => ['nullable', 'string', 'max:255'],
            'settings.youtube_url' => ['nullable', 'string', 'max:255'],
            'settings.footer_about' => ['nullable', 'string', 'max:1000'],
            'settings.footer_note' => ['nullable', 'string', 'max:255'],
            'settings.currency_code' => ['nullable', 'string', 'max:10'],
            'settings.currency_symbol' => ['nullable', 'string', 'max:10'],
            'settings.theme_mode' => ['nullable', 'in:light,dark,system'],
            'settings.free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'settings.flat_shipping_rate' => ['nullable', 'numeric', 'min:0'],
            'settings.color_ivory' => ['nullable', 'string', 'max:20'],
            'settings.color_terracotta' => ['nullable', 'string', 'max:20'],
            'settings.color_forest' => ['nullable', 'string', 'max:20'],
            'settings.color_gold' => ['nullable', 'string', 'max:20'],
            'settings.color_brown' => ['nullable', 'string', 'max:20'],
            'settings.custom_head_scripts' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'logo_dark' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,webp,svg', 'max:1024'],
            'stamp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        foreach (($data['settings'] ?? []) as $key => $value) {
            SiteSetting::set($key, is_string($value) ? $value : $value, 'general');
        }

        if ($request->hasFile('logo')) {
            $old = SiteSetting::get('logo');
            $this->images->delete($old);
            SiteSetting::set('logo', $this->images->store($request->file('logo'), 'settings'), 'branding');
        }
        if ($request->hasFile('logo_dark')) {
            $old = SiteSetting::get('logo_dark');
            $this->images->delete($old);
            SiteSetting::set('logo_dark', $this->images->store($request->file('logo_dark'), 'settings'), 'branding');
        }
        if ($request->hasFile('favicon')) {
            $old = SiteSetting::get('favicon');
            $this->images->delete($old);
            SiteSetting::set('favicon', $this->images->store($request->file('favicon'), 'settings'), 'branding');
        }
        if ($request->hasFile('stamp')) {
            $old = SiteSetting::get('stamp');
            $this->images->delete($old);
            SiteSetting::set('stamp', $this->images->store($request->file('stamp'), 'settings'), 'branding');
        }

        activity()->causedBy($request->user())->log('Website settings updated');

        if ($request->expectsJson()) return response()->json(['message' => 'Settings updated.', 'redirect' => route('admin.settings.edit')]);
        return back()->with('success', 'Settings updated.');
    }
}
