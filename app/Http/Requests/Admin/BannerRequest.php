<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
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
}
