<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\HandlesImageUploadErrors;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    use HandlesImageUploadErrors;
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', Rule::unique('categories', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        return [
            'image.uploaded' => "Image upload fail hui. Server limit {$maxUpload} hai. 2MB se chhoti JPG/PNG/WEBP image upload karein.",
            'image.max' => "Image 2MB se chhoti honi chahiye.",
            'image.mimes' => "Sirf JPG, JPEG, PNG, WEBP allowed hain.",
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->addImageUploadErrors($validator, 'image');
        });
    }
}
