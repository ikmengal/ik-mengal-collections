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


if (! function_exists('upload_image')) {
    /**
     * Upload a single image and return public storage path.
     */
    function upload_image(?\Illuminate\Http\UploadedFile $file, string $folder = 'uploads'): ?string
    {
        if (! $file) return null;
        $path = $file->store($folder, 'public');
        return '/storage/' . $path;
    }
}

if (! function_exists('upload_images')) {
    /**
     * Upload multiple images and return array of public storage paths.
     *
     * @param iterable<\Illuminate\Http\UploadedFile>|null $files
     * @return array<int, string>
     */
    function upload_images($files, string $folder = 'uploads'): array
    {
        $paths = [];
        foreach (($files ?? []) as $file) {
            if ($file instanceof \Illuminate\Http\UploadedFile) {
                $path = upload_image($file, $folder);
                if ($path) $paths[] = $path;
            }
        }
        return $paths;
    }
}

if (! function_exists('delete_image')) {
    /**
     * Delete an image from public storage.
     */
    function delete_image(?string $path): void
    {
        if (! $path) return;

        $normalized = ltrim(str_replace('/storage/', '', $path), '/');
        if ($normalized && \Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($normalized);
        }
    }
}
