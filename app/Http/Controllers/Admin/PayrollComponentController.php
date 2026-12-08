<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Employee;
use App\Models\Payroll\PayrollAdjustment;
use App\Models\Payroll\SalaryAdvance;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayrollComponentController extends Controller
{
    public function adjustments(Request $request): View
    {
        $year = $request->integer('year') ?: (int) now()->year;
        $month = $request->integer('month') ?: (int) now()->month;

        $adjustments = PayrollAdjustment::query()
            ->with(['employee.department', 'creator'])
            ->where('year', $year)
            ->where('month', $month)
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.payroll.adjustments', [
            'adjustments' => $adjustments,
            'employees' => Employee::whereNotIn('employment_status', ['terminated'])->orderBy('first_name')->get(),
            'selectedYear' => $year,
            'selectedMonth' => $month,
        ]);
    }

    public function storeAdjustment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'adjustment_type' => ['required', Rule::in(array_keys(PayrollAdjustment::TYPES))],
            'category' => ['required', Rule::in(array_keys(PayrollAdjustment::CATEGORIES))],
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'is_taxable' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $adj = PayrollAdjustment::create([
            ...$validated,
            'is_taxable' => $request->boolean('is_taxable', true),
            'status' => 'pending',
            'created_by' => $request->user()->id,
        ]);

        AuditLogger::log('payroll_adjustment_created', $adj, "Added {$adj->category} ({$adj->title}: {$adj->amount}) for employee #{$adj->employee_id}");

        return redirect()
            ->route('admin.payroll.adjustments', ['year' => $adj->year, 'month' => $adj->month])
            ->with('status', "Adjustment '{$adj->title}' added for payroll calculation.");
    }

    public function destroyAdjustment(PayrollAdjustment $adjustment): RedirectResponse
    {
        if ($adjustment->status === 'applied') {
            return back()->with('alert', 'Applied payroll adjustments cannot be deleted.');
        }

        AuditLogger::log('payroll_adjustment_deleted', $adjustment, "Removed pending adjustment '{$adjustment->title}'");
        $adjustment->delete();

        return back()->with('status', 'Pending adjustment removed.');
    }

    public function advances(Request $request): View
    {
        return view('admin.payroll.advances', [
            'advances' => SalaryAdvance::with(['employee.department', 'approver'])->latest('id')->paginate(20),
            'employees' => Employee::whereNotIn('employment_status', ['terminated'])->orderBy('first_name')->get(),
        ]);
    }

    public function storeAdvance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'principal_amount' => ['required', 'numeric', 'gt:0'],
            'monthly_installment' => ['required', 'numeric', 'gt:0'],
            'issued_date' => ['required', 'date'],
            'recovery_start_year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'recovery_start_month' => ['required', 'integer', 'min:1', 'max:12'],
            'reason' => ['required', 'string', 'max:1000'],
            'auto_approve' => ['nullable', 'boolean'],
        ]);

        if ((float) $validated['monthly_installment'] > (float) $validated['principal_amount']) {
            $validated['monthly_installment'] = $validated['principal_amount'];
        }

        $autoApprove = $request->boolean('auto_approve');

        $advance = SalaryAdvance::create([
            'advance_number' => SalaryAdvance::generateNextNumber(),
            'employee_id' => $validated['employee_id'],
            'principal_amount' => $validated['principal_amount'],
            'monthly_installment' => $validated['monthly_installment'],
            'recovered_amount' => 0,
            'remaining_amount' => $validated['principal_amount'],
            'issued_date' => $validated['issued_date'],
            'recovery_start_year' => $validated['recovery_start_year'],
            'recovery_start_month' => $validated['recovery_start_month'],
            'status' => $autoApprove ? 'approved' : 'pending',
            'reason' => $validated['reason'],
            'approved_by' => $autoApprove ? $request->user()->id : null,
            'approved_at' => $autoApprove ? now() : null,
            'created_by' => $request->user()->id,
        ]);

        AuditLogger::log('salary_advance_created', $advance, "Recorded salary advance {$advance->advance_number} ({$advance->principal_amount})");

        return redirect()
            ->route('admin.payroll.advances')
            ->with('status', "Salary advance {$advance->advance_number} saved.");
    }

    public function decideAdvance(Request $request, SalaryAdvance $advance): RedirectResponse
    {
        if (! in_array($advance->status, ['pending', 'approved'], true)) {
            return back()->with('alert', 'Advance status can no longer be changed.');
        }

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected', 'cancelled'])],
        ]);

        $advance->update([
            'status' => $validated['decision'],
            'approved_by' => $validated['decision'] === 'approved' ? $request->user()->id : $advance->approved_by,
            'approved_at' => $validated['decision'] === 'approved' ? now() : $advance->approved_at,
        ]);

        AuditLogger::log('salary_advance_'.$validated['decision'], $advance, "Salary advance {$advance->advance_number} {$validated['decision']}");

        if ($advance->employee?->user) {
            $advance->employee->user->notify(new ErpWorkflowNotification(
                category: 'payroll',
                title: "Salary Advance {$advance->advance_number}",
                message: 'Your salary advance status has been updated to '.ucfirst($validated['decision']).'.',
                actionUrl: route('employee.payslips')
            ));
        }

        return back()->with('status', "Salary advance {$advance->advance_number} marked {$validated['decision']}.");
    }
}
