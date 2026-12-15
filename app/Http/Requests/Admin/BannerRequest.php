<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\HandlesImageUploadErrors;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    use HandlesImageUploadErrors;
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:160'],
            'subtitle' => ['nullable','string','max:160'],
            'description' => ['nullable','string','max:1000'],
            'button_text' => ['nullable','string','max:80'],
            'button_link' => ['nullable','string','max:255'],
            'image' => [$this->route('banner') ? 'nullable' : 'required','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'mobile_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'placement' => ['required','string','max:60'],
            'sort_order' => ['nullable','integer','min:0','max:9999'],
            'is_active' => ['nullable','boolean'],
        ];
    }

    public function messages(): array
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        return [
            'image.uploaded' => "Image upload fail hui. Server limit {$maxUpload} hai. 2MB se chhoti JPG/PNG/WEBP image upload karein.",
            'image.max' => "Image 2MB se chhoti honi chahiye.",
            'image.mimes' => "Sirf JPG, JPEG, PNG, WEBP allowed hain.",
            'mobile_image.uploaded' => "Mobile image upload fail hui. Server limit {$maxUpload} hai. 2MB se chhoti image upload karein.",
            'mobile_image.max' => "Mobile image 2MB se chhoti honi chahiye.",
            'mobile_image.mimes' => "Sirf JPG, JPEG, PNG, WEBP allowed hain.",
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->addImageUploadErrors($validator, 'image');
            $this->addImageUploadErrors($validator, 'mobile_image');
        });
    }
}
