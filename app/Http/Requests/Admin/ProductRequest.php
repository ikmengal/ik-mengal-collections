<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\HandlesImageUploadErrors;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    use HandlesImageUploadErrors;
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('products', 'slug')->ignore($id)],
            'sku' => ['nullable', 'string', 'max:80'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'material' => ['nullable', 'string', 'max:120'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'care_instructions' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:255'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_image' => ['nullable', 'integer', 'min:0'],
            'variations' => ['nullable', 'array'],
            'variations.*.sku' => ['nullable', 'string', 'max:80'],
            'variations.*.size' => ['nullable', 'string', 'max:60'],
            'variations.*.color' => ['nullable', 'string', 'max:60'],
            'variations.*.price' => ['nullable', 'numeric', 'min:0'],
            'variations.*.stock' => ['nullable', 'integer', 'min:0'],
            'variations.*.is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        $postMax = ini_get('post_max_size') ?: '8M';

        return [
            'images.*.uploaded' => "Image upload failed. File is too large or server rejected it. Server limit: upload_max_filesize={$maxUpload}, post_max_size={$postMax}. Please upload image under 2MB.",
            'images.*.image' => 'Each file must be a valid image.',
            'images.*.mimes' => 'Only JPG, JPEG, PNG, WEBP images are allowed.',
            'images.*.max' => 'Each image must be 2MB or smaller.',
            'images.*.file' => 'Invalid image file. Please select a valid JPG/PNG/WEBP image under 2MB.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->addImagesArrayUploadErrors($validator, 'images');
        });
    }
}
