<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class RoleRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('role')?->id;
        return ['name'=>['required','string','max:80', Rule::unique('roles','name')->ignore($id)], 'permissions'=>['nullable','array'], 'permissions.*'=>['string','exists:permissions,name']];
    }
}
