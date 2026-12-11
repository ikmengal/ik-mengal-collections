<?php

use App\Models\SiteSetting;

if (! function_exists('setting')) {
    function setting($key = null, $default = null)
    {
        static $settingsObject = null;

        if ($settingsObject === null) {
            $data = [];
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                    $data = SiteSetting::query()->pluck('value', 'key')->toArray();
                }
            } catch (\Throwable $e) {
                $data = [];
            }

            // Aliases for theme compatibility
            $data['name'] = $data['name'] ?? ($data['brand_name'] ?? config('app.name', 'IK MENGAL'));
            $data['black_logo'] = $data['black_logo'] ?? ($data['logo'] ?? null);
            $data['white_logo'] = $data['white_logo'] ?? ($data['logo'] ?? null);
            $data['black_name'] = $data['black_name'] ?? ($data['brand_name'] ?? 'IK MENGAL');
            $data['white_name'] = $data['white_name'] ?? ($data['brand_name'] ?? 'IK MENGAL');

            $settingsObject = (object) $data;
        }

        if ($key === null) {
            return $settingsObject;
        }

        return $settingsObject->{$key} ?? $default;
    }
}

if (! function_exists('appName')) {
    function appName(): string
    {
        return (string) (setting('brand_name') ?? config('app.name', 'IK MENGAL'));
    }
}
