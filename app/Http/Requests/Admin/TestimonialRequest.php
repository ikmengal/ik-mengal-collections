<?php
namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\HandlesImageUploadErrors;
use Illuminate\Foundation\Http\FormRequest;
class TestimonialRequest extends FormRequest {
    use HandlesImageUploadErrors;
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:120'],'location'=>['nullable','string','max:120'],'quote'=>['required','string','max:2000'],'avatar'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],'rating'=>['nullable','integer','min:1','max:5'],'sort_order'=>['nullable','integer','min:0'],'is_active'=>['nullable','boolean']]; }

    public function messages(): array
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        return [
            'avatar.uploaded' => "Avatar upload fail hui. Server limit {$maxUpload} hai. 2MB se chhoti image upload karein.",
            'avatar.max' => "Avatar 2MB se chhoti honi chahiye.",
            'avatar.mimes' => "Sirf JPG, JPEG, PNG, WEBP allowed hain.",
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->addImageUploadErrors($validator, 'avatar');
        });
    }
}
