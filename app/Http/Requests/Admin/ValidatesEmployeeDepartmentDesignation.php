<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use Illuminate\Validation\Validator;

trait ValidatesEmployeeDepartmentDesignation
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $routeEmployee = $this->route('employee');
            if ($routeEmployee instanceof \App\Models\Hr\Employee && ! ($this->user()?->can('editEmployment', $routeEmployee) ?? false)) {
                return;
            }

            $departmentId = $this->input('department_id');
            $designationId = $this->input('designation_id');
            $employmentType = (string) $this->input('employment_type');

            $department = $departmentId ? Department::find((int) $departmentId) : null;
            $designation = $designationId ? Designation::with('department')->find((int) $designationId) : null;

            if ($department && ! $department->is_active) {
                $validator->errors()->add('department_id', 'The selected department is inactive.');
            }

            if ($designation && ! $designation->is_active) {
                $validator->errors()->add('designation_id', 'The selected designation is inactive.');
            }

            if ($department && $designation && $designation->department_id !== null && (int) $designation->department_id !== (int) $department->id) {
                $validator->errors()->add('designation_id', 'The selected designation does not belong to the chosen department.');
            }

            if ($employmentType === 'intern') {
                if (! $department) {
                    $validator->errors()->add('department_id', 'Department is required for an internship candidate.');
                }

                if (! $designation) {
                    $validator->errors()->add('designation_id', 'Designation is required for an internship candidate.');
                } elseif ($designation->level !== 'Intern' && $designation->department?->code !== 'INTERN') {
                    $validator->errors()->add('designation_id', 'Please select an Intern-level designation for an internship candidate.');
                }
            }

            if (method_exists($this, 'validateEmployeeExtras')) {
                $this->validateEmployeeExtras($validator);
            }
        });
    }
}
