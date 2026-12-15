<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\HandlesImageUploadErrors;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class PageRequest extends FormRequest {
    use HandlesImageUploadErrors;
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('page')?->id;
        return [
            'title'=>['required','string','max:160'],
            'slug'=>['nullable','string','max:160', Rule::unique('pages','slug')->ignore($id)],
            'excerpt'=>['nullable','string','max:500'],
            'content'=>['nullable','string'],
            'hero_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'seo_title'=>['nullable','string','max:160'],
            'seo_description'=>['nullable','string','max:255'],
            'is_active'=>['nullable','boolean'],
        ];
    }

    public function messages(): array
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        return [
            'hero_image.uploaded' => "Hero image upload fail hui. Server limit {$maxUpload} hai. 2MB se chhoti image upload karein.",
            'hero_image.max' => "Hero image 2MB se chhoti honi chahiye.",
            'hero_image.mimes' => "Sirf JPG, JPEG, PNG, WEBP allowed hain.",
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->addImageUploadErrors($validator, 'hero_image');
        });
    }
}
