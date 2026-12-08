<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Designation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDesignationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Designation|null $designation */
        $designation = $this->route('designation');

        return $designation !== null && ($this->user()?->can('update', $designation) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Designation $designation */
        $designation = $this->route('designation');

        return [
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', Rule::unique('designations', 'code')->ignore($designation->id)],
            'level' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
