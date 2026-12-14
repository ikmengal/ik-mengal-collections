<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class PageRequest extends FormRequest {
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
}
