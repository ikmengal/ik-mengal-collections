<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class UserRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('user')?->id;
        $rules = [
            'name'=>['required','string','max:120'],
            'email'=>['required','email','max:120', Rule::unique('users','email')->ignore($id)],
            'is_admin'=>['nullable','boolean'],
            'roles'=>['nullable','array'],
            'roles.*'=>['string','exists:roles,name'],
        ];
        if($this->isMethod('post')) $rules['password']=['required','string','min:8','confirmed'];
        else $rules['password']=['nullable','string','min:8','confirmed'];
        return $rules;
    }
}
