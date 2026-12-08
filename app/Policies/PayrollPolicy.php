<?php

namespace App\Policies;

use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Payroll\SalaryStructure;
use App\Models\User;

class PayrollPolicy
{
    public function viewRun(User $user, PayrollRun $run): bool
    {
        return $user->hasPermission('payroll.view')
            || $user->hasPermission('payroll.process')
            || $user->hasPermission('payroll.approve')
            || $user->hasPermission('payroll.pay');
    }

    public function viewPayslip(User $user, PayrollItem $item): bool
    {
        if (
            $user->hasPermission('payroll.view')
            || $user->hasPermission('payroll.process')
            || $user->hasPermission('payroll.approve')
            || $user->hasPermission('payroll.pay')
        ) {
            return true;
        }

        return $user->hasPermission('payroll.view_own')
            && $item->employee?->user_id === $user->id
            && in_array($item->payrollRun?->status, [PayrollRun::STATUS_APPROVED, PayrollRun::STATUS_PAID], true);
    }

    public function manageStructure(User $user, ?SalaryStructure $structure = null): bool
    {
        return $user->hasPermission('payroll.manage_structures');
    }
}
