<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Department;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Department::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('departments', 'name')],
            'code' => ['required', 'string', 'max:40', Rule::unique('departments', 'code')],
            'description' => ['nullable', 'string', 'max:1000'],
            'head_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
