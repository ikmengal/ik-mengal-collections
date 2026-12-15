<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SettingController extends Controller implements HasMiddleware
{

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
            'settings.*' => ['nullable', 'string', 'max:5000'],
            'settings.email' => ['nullable', 'email', 'max:120'],
            'settings.support_email' => ['nullable', 'email', 'max:120'],
            'settings.theme_mode' => ['nullable', 'in:light,dark,system'],
            'settings.free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'settings.flat_shipping_rate' => ['nullable', 'numeric', 'min:0'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'logo_dark' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,webp,svg', 'max:1024'],
            'stamp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'signature' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        foreach (($data['settings'] ?? []) as $key => $value) {
            SiteSetting::set($key, is_string($value) ? $value : $value, 'general');
        }

        if ($request->hasFile('logo')) {
            $old = SiteSetting::get('logo');
            delete_image($old);
            SiteSetting::set('logo', upload_image($request->file('logo'), 'settings'), 'branding');
        }
        if ($request->hasFile('logo_dark')) {
            $old = SiteSetting::get('logo_dark');
            delete_image($old);
            SiteSetting::set('logo_dark', upload_image($request->file('logo_dark'), 'settings'), 'branding');
        }
        if ($request->hasFile('favicon')) {
            $old = SiteSetting::get('favicon');
            delete_image($old);
            SiteSetting::set('favicon', upload_image($request->file('favicon'), 'settings'), 'branding');
        }
        if ($request->hasFile('stamp')) {
            $old = SiteSetting::get('stamp');
            delete_image($old);
            SiteSetting::set('stamp', upload_image($request->file('stamp'), 'settings'), 'branding');
        }

        if ($request->hasFile('signature')) {
            $old = SiteSetting::get('signature');
            delete_image($old);
            SiteSetting::set('signature', upload_image($request->file('signature'), 'settings'), 'branding');
        }

        if ($request->hasFile('craftsmanship_image_1')) {
            $old = SiteSetting::get('craftsmanship_image_1');
            delete_image($old);
            SiteSetting::set('craftsmanship_image_1', upload_image($request->file('craftsmanship_image_1'), 'settings'), 'frontend');
        }
        if ($request->hasFile('craftsmanship_image_2')) {
            $old = SiteSetting::get('craftsmanship_image_2');
            delete_image($old);
            SiteSetting::set('craftsmanship_image_2', upload_image($request->file('craftsmanship_image_2'), 'settings'), 'frontend');
        }

        activity()->causedBy($request->user())->log('Website settings updated');

        if ($request->expectsJson()) return response()->json(['message' => 'Settings updated.', 'redirect' => route('admin.settings.edit')]);
        return back()->with('success', 'Settings updated.');
    }
}
