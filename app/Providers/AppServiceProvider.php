<?php

namespace App\Providers;

use App\Models\Hr\AttendanceCorrection;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\LeaveApplication;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrGeneratedDocument;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Payroll\SalaryStructure;
use App\Models\Projects\ErpProject;
use App\Models\Projects\ErpTask;
use App\Models\Security\Role;
use App\Models\User;
use App\Policies\AttendancePolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\DesignationPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\ErpProjectPolicy;
use App\Policies\ErpTaskPolicy;
use App\Policies\HrDocumentPolicy;
use App\Policies\HrDocumentTemplatePolicy;
use App\Policies\LeaveApplicationPolicy;
use App\Policies\PayrollPolicy;
use App\Policies\RolePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Employee::class, EmployeePolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(Designation::class, DesignationPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(AttendanceRecord::class, AttendancePolicy::class);
        Gate::policy(AttendanceCorrection::class, AttendancePolicy::class);
        Gate::policy(LeaveApplication::class, LeaveApplicationPolicy::class);
        Gate::policy(PayrollRun::class, PayrollPolicy::class);
        Gate::policy(PayrollItem::class, PayrollPolicy::class);
        Gate::policy(SalaryStructure::class, PayrollPolicy::class);
        Gate::policy(ErpProject::class, ErpProjectPolicy::class);
        Gate::policy(ErpTask::class, ErpTaskPolicy::class);
        Gate::policy(HrGeneratedDocument::class, HrDocumentPolicy::class);
        Gate::policy(HrDocumentTemplate::class, HrDocumentTemplatePolicy::class);

        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->isSuperAdmin()) {
                return true;
            }

            if (str_contains($ability, '.')) {
                return $user->hasPermission($ability);
            }

            return null;
        });
    }
}
