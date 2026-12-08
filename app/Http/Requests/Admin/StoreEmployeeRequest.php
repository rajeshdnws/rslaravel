<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Employee;
use App\Models\User;
use App\Support\EmployeeKycRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEmployeeRequest extends FormRequest
{
    use ValidatesEmployeeDepartmentDesignation;
    public function authorize(): bool
    {
        return $this->user()?->can('create', Employee::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $financialKyc = ($this->user()?->can('editFinancial', Employee::class) ?? false)
            ? EmployeeKycRules::rules()
            : [
                'bank_account_number' => ['nullable', 'string', 'max:60'],
                'bank_ifsc' => ['nullable', 'string', 'max:30'],
                'pan_number' => ['nullable', 'string', 'max:30'],
                'aadhaar_number' => ['nullable', 'string', 'max:20'],
            ];

        return [
            'employee_code' => ['required', 'string', 'max:30', Rule::unique('employees', 'employee_code')],
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('employees', 'user_id')],
            'create_user_account' => ['nullable', 'boolean'],
            'user_role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'user_password' => ['nullable', 'string', 'min:8', 'max:100'],
            'use_default_password' => ['nullable', 'boolean'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:160', Rule::unique('employees', 'email')],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'joining_date' => ['required', 'date'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'designation_id' => ['nullable', 'integer', 'exists:designations,id'],
            'reporting_manager_id' => ['nullable', 'integer', 'exists:employees,id'],
            'employment_type' => ['required', Rule::in(array_keys(Employee::EMPLOYMENT_TYPES))],
            'employment_status' => ['required', Rule::in(array_keys(Employee::EMPLOYMENT_STATUSES))],
            'profile_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:40'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:60'],
            'salary_monthly' => ['nullable', 'numeric', 'min:0'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_holder' => ['nullable', 'string', 'max:160'],
            'bank_account_number' => $financialKyc['bank_account_number'],
            'bank_ifsc' => $financialKyc['bank_ifsc'],
            'pan_number' => $financialKyc['pan_number'],
            'aadhaar_number' => $financialKyc['aadhaar_number'],
            'uan_number' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return EmployeeKycRules::messages();
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->can('editFinancial', Employee::class)) {
            EmployeeKycRules::normalizeRequest($this);
        }
    }

    protected function validateEmployeeExtras(Validator $validator): void
    {
        if ($this->boolean('create_user_account') && $this->filled('email')) {
            if (User::where('email', (string) $this->input('email'))->exists()) {
                $validator->errors()->add('email', 'A user account with this email already exists. Select it under "Link Existing User Account" instead.');
            }
        }
    }
}
