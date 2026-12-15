<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageService
{
    public function store(UploadedFile $file, string $directory): string
    {
        return (string) upload_image($file, $directory);
    }

    public function delete(?string $path): void
    {
        delete_image($path);
    }
}
