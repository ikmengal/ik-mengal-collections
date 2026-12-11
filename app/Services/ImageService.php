<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');
        return '/storage/' . $path;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }
        $normalized = ltrim(str_replace('/storage/', '', $path), '/');
        if ($normalized && Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
