<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Employee;
use App\Support\EmployeeKycRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    use ValidatesEmployeeDepartmentDesignation;
    public function authorize(): bool
    {
        /** @var Employee|null $employee */
        $employee = $this->route('employee');

        return $employee !== null && ($this->user()?->can('update', $employee) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Employee $employee */
        $employee = $this->route('employee');
        $canEditEmployment = $this->user()?->can('editEmployment', $employee) ?? false;
        $canEditFinancial = $this->user()?->can('editFinancial', $employee) ?? false;

        $financialKyc = $canEditFinancial
            ? EmployeeKycRules::rules()
            : [
                'bank_account_number' => ['nullable', 'string', 'max:60'],
                'bank_ifsc' => ['nullable', 'string', 'max:30'],
                'pan_number' => ['nullable', 'string', 'max:30'],
                'aadhaar_number' => ['nullable', 'string', 'max:20'],
            ];

        return [
            'employee_code' => [$canEditEmployment ? 'required' : 'nullable', 'string', 'max:30', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employee->id)],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => [$canEditEmployment ? 'required' : 'nullable', 'email', 'max:160', Rule::unique('employees', 'email')->ignore($employee->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'joining_date' => [$canEditEmployment ? 'required' : 'nullable', 'date'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'designation_id' => ['nullable', 'integer', 'exists:designations,id'],
            'reporting_manager_id' => ['nullable', 'integer', 'exists:employees,id', Rule::notIn([$employee->id])],
            'employment_type' => [$canEditEmployment ? 'required' : 'nullable', Rule::in(array_keys(Employee::EMPLOYMENT_TYPES))],
            'employment_status' => [$canEditEmployment ? 'required' : 'nullable', Rule::in(array_keys(Employee::EMPLOYMENT_STATUSES))],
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
        /** @var Employee|null $employee */
        $employee = $this->route('employee');
        if ($employee && $this->user()?->can('editFinancial', $employee)) {
            EmployeeKycRules::normalizeRequest($this);
        }
    }
}
