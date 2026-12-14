<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProductRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('product')?->id;
        return [
            'category_id'=>['required','exists:categories,id'],
            'name'=>['required','string','max:160'],
            'slug'=>['nullable','string','max:180', Rule::unique('products','slug')->ignore($id)],
            'sku'=>['nullable','string','max:80', Rule::unique('products','sku')->ignore($id)],
            'short_description'=>['nullable','string','max:500'],
            'description'=>['nullable','string'],
            'price'=>['required','numeric','min:0'],
            'compare_at_price'=>['nullable','numeric','min:0'],
            'stock'=>['nullable','integer','min:0'],
            'is_featured'=>['nullable','boolean'],
            'is_new'=>['nullable','boolean'],
            'is_active'=>['nullable','boolean'],
            'material'=>['nullable','string','max:160'],
            'dimensions'=>['nullable','string','max:160'],
            'care_instructions'=>['nullable','string','max:255'],
            'seo_title'=>['nullable','string','max:160'],
            'seo_description'=>['nullable','string','max:255'],
            'images'=>['nullable','array'],
            'images.*'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'variations'=>['nullable','array'],
            'variations.*.id'=>['nullable','integer','exists:product_variations,id'],
            'variations.*.name'=>['nullable','string','max:120'],
            'variations.*.sku'=>['nullable','string','max:80'],
            'variations.*.price'=>['nullable','numeric','min:0'],
            'variations.*.stock'=>['nullable','integer','min:0'],
            'variations.*.is_active'=>['nullable','boolean'],
            'variations.*.sort_order'=>['nullable','integer','min:0'],
            'variations.*._delete'=>['nullable','boolean'],
        ];
    }
}
