<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
class TestimonialRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:120'],'location'=>['nullable','string','max:120'],'quote'=>['required','string','max:2000'],'avatar'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],'rating'=>['nullable','integer','min:1','max:5'],'sort_order'=>['nullable','integer','min:0'],'is_active'=>['nullable','boolean']]; }
}
