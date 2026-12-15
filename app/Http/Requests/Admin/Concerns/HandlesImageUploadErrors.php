<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Http\UploadedFile;

trait HandlesImageUploadErrors
{
    protected function addImageUploadErrors($validator, string $field = 'image'): void
    {
        $file = $this->file($field);

        $contentLength = (int) ($this->server('CONTENT_LENGTH') ?? 0);
        $postMax = $this->toBytes(ini_get('post_max_size') ?: '0');
        if (! $file && $contentLength > 0 && $postMax > 0 && $contentLength > $postMax) {
            if ($validator->errors()->has($field)) $validator->errors()->forget($field);
            $validator->errors()->add($field, $this->uploadErrorMessage(UPLOAD_ERR_INI_SIZE));
            return;
        }

        if ($file instanceof UploadedFile && ! $file->isValid()) {
            if ($validator->errors()->has($field)) $validator->errors()->forget($field);
            $validator->errors()->add($field, $this->uploadErrorMessage($file->getError()));
            return;
        }

        // Replace generic "failed to upload" if present
        foreach ((array) $validator->errors()->get($field) as $msg) {
            if (str_contains(strtolower((string)$msg), 'failed to upload')) {
                $validator->errors()->forget($field);
                $validator->errors()->add($field, $this->uploadErrorMessage(UPLOAD_ERR_INI_SIZE));
                break;
            }
        }
    }

    protected function addImagesArrayUploadErrors($validator, string $field = 'images'): void
    {
        $files = $this->file($field, []);
        if (!is_array($files)) $files = [];

        // When post_max_size is exceeded, PHP may empty $_FILES/$_POST.
        $contentLength = (int) ($this->server('CONTENT_LENGTH') ?? 0);
        $postMax = $this->toBytes(ini_get('post_max_size') ?: '0');
        if (empty($files) && $contentLength > 0 && $postMax > 0 && $contentLength > $postMax) {
            $key = "{$field}.0";
            if ($validator->errors()->has($key)) $validator->errors()->forget($key);
            $validator->errors()->add($key, $this->uploadErrorMessage(UPLOAD_ERR_INI_SIZE));
            return;
        }

        // Also inspect allFiles() in case files() missed them
        if (empty($files)) {
            $all = $this->allFiles();
            $files = $all[$field] ?? [];
            if (!is_array($files)) $files = [];
        }

        foreach ($files as $index => $file) {
            if (! $file instanceof UploadedFile) continue;
            if (! $file->isValid()) {
                $key = "{$field}.{$index}";
                if ($validator->errors()->has($key)) $validator->errors()->forget($key);
                $validator->errors()->add($key, $this->uploadErrorMessage($file->getError()));
            }
        }

        // If validator still has generic uploaded errors but we couldn't inspect files,
        // replace with a clearer message.
        foreach ($validator->errors()->keys() as $key) {
            if (str_starts_with($key, $field . '.')) {
                $messages = $validator->errors()->get($key);
                foreach ($messages as $msg) {
                    if (str_contains(strtolower($msg), 'failed to upload')) {
                        $validator->errors()->forget($key);
                        $validator->errors()->add($key, $this->uploadErrorMessage(UPLOAD_ERR_INI_SIZE));
                        break;
                    }
                }
            }
        }
    }

    protected function toBytes(string $value): int
    {
        $value = trim($value);
        $last = strtolower($value[strlen($value)-1] ?? '');
        $num = (int) $value;
        return match ($last) {
            'g' => $num * 1024 * 1024 * 1024,
            'm' => $num * 1024 * 1024,
            'k' => $num * 1024,
            default => (int) $value,
        };
    }

    protected function uploadErrorMessage(int $errorCode): string
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        $postMax = ini_get('post_max_size') ?: '8M';

        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE => "Image bohot bari hai. Server upload_max_filesize {$maxUpload} hai (post_max_size {$postMax}). 2MB se chhoti image upload karein, ya php.ini limit barhain.",
            UPLOAD_ERR_FORM_SIZE => "Image bohot bari hai (form limit). 2MB se chhoti image upload karein.",
            UPLOAD_ERR_PARTIAL => "Image sirf partially upload hui. Dobara try karein.",
            UPLOAD_ERR_NO_FILE => "Koi image file upload nahi hui.",
            UPLOAD_ERR_NO_TMP_DIR => "Server temp folder missing hai. Server admin se contact karein.",
            UPLOAD_ERR_CANT_WRITE => "Server image save nahi kar saka. Server admin se contact karein.",
            UPLOAD_ERR_EXTENSION => "PHP extension ne image upload block kar diya.",
            default => "Image upload fail hui (error code {$errorCode}). 2MB se chhoti JPG/PNG/WEBP image try karein. Server limit: {$maxUpload}.",
        };
    }
}
