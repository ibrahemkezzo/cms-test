<?php

namespace App\Http\Requests\RBAC;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-_\.]+$/',
                Rule::unique('permissions')->ignore($this->permission->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => __('This permission name is already in use.'),
            'name.regex'  => __('Permission name may only contain letters, numbers, dashes, underscores, and dots.'),
        ];
    }
}
