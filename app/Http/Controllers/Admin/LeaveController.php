<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Employee;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveBalance;
use App\Models\Hr\LeaveType;
use App\Services\Hr\LeaveService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class LeaveController extends Controller
{
    public function __construct(protected LeaveService $leaveService) {}

    public function myLeaves(Request $request): View|RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            return redirect()
                ->route($request->routeIs('employee.*') ? 'employee.dashboard' : 'admin.dashboard')
                ->with('alert', 'No employee profile is linked to your account yet.');
        }

        $year = $request->integer('year') ?: (int) now()->year;
        $leaveTypes = LeaveType::where('is_active', true)->orderBy('name')->get();

        $balances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->get()
            ->keyBy('leave_type_id');

        $applications = LeaveApplication::with(['leaveType', 'manager', 'hrUser'])
            ->where('employee_id', $employee->id)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.leaves.my', [
            'employee' => $employee,
            'year' => $year,
            'leaveTypes' => $leaveTypes,
            'balances' => $balances,
            'applications' => $applications,
            'holidays' => Holiday::whereYear('holiday_date', $year)->where('is_active', true)->orderBy('holiday_date')->get(),
            'config' => HrConfiguration::current(),
        ]);
    }

    public function apply(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            abort(403, 'Linked employee profile required.');
        }

        $validated = $request->validate([
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_half_day' => ['nullable', 'boolean'],
            'half_day_session' => ['nullable', Rule::in(['first_half', 'second_half'])],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        try {
            $application = $this->leaveService->apply($employee, [
                ...$validated,
                'is_half_day' => $request->boolean('is_half_day'),
            ]);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()
            ->route($request->routeIs('employee.*') ? 'employee.leaves' : 'admin.leaves.my')
            ->with('status', "Leave application submitted ({$application->total_days} working day(s) — {$application->statusLabel()}).");
    }

    public function cancel(Request $request, LeaveApplication $application): RedirectResponse
    {
        Gate::authorize('cancel', $application);

        $validated = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->leaveService->cancel($application, $request->user(), $validated['cancellation_reason'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Leave application cancelled.');
    }

    public function approvals(Request $request): View
    {
        $user = $request->user();
        $canViewAll = $user->hasPermission('leave.view_all') || $user->hasPermission('leave.approve_hr');
        $canApproveTeam = $user->hasPermission('leave.approve_team');

        if (! $canViewAll && ! $canApproveTeam) {
            abort(403);
        }

        $status = $request->string('status')->trim()->toString();
        $query = LeaveApplication::query()
            ->with(['employee.department', 'employee.reportingManager', 'leaveType', 'manager', 'hrUser'])
            ->latest('id');

        if (! $canViewAll) {
            $managerEmpId = $user->employee?->id ?? -1;
            $query->whereHas('employee', fn ($q) => $q->where('reporting_manager_id', $managerEmpId));
        }

        if ($status !== '' && array_key_exists($status, LeaveApplication::STATUSES)) {
            $query->where('status', $status);
        }

        return view('admin.leaves.approvals', [
            'applications' => $query->paginate(20)->withQueryString(),
            'activeStatus' => $status,
            'canApproveHr' => $user->hasPermission('leave.approve_hr'),
            'canApproveTeam' => $canApproveTeam,
        ]);
    }

    public function managerDecision(Request $request, LeaveApplication $application): RedirectResponse
    {
        Gate::authorize('approveAsManager', $application);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->leaveService->managerDecision($application, $request->user(), $validated['decision'], $validated['remarks'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Manager decision recorded.');
    }

    public function hrDecision(Request $request, LeaveApplication $application): RedirectResponse
    {
        Gate::authorize('approveAsHr', $application);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->leaveService->hrDecision($application, $request->user(), $validated['decision'], $validated['remarks'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'HR decision recorded.');
    }

    public function types(): View
    {
        return view('admin.leaves.types', [
            'leaveTypes' => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function storeType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'code' => ['required', 'string', 'max:20', Rule::unique('leave_types', 'code')],
            'annual_quota' => ['required', 'numeric', 'min:0', 'max:365'],
            'max_consecutive_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'is_paid' => ['nullable', 'boolean'],
            'requires_approval' => ['nullable', 'boolean'],
            'allow_half_day' => ['nullable', 'boolean'],
            'carry_forward' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $type = LeaveType::create([
            ...$validated,
            'code' => strtoupper(trim($validated['code'])),
            'is_paid' => $request->boolean('is_paid', true),
            'requires_approval' => $request->boolean('requires_approval', true),
            'allow_half_day' => $request->boolean('allow_half_day', true),
            'carry_forward' => $request->boolean('carry_forward'),
            'is_active' => true,
        ]);

        AuditLogger::log('leave_type_created', $type, "Created leave type {$type->name} ({$type->code})");

        return redirect()->route('admin.leaves.types')->with('status', "Leave type '{$type->name}' created.");
    }

    public function toggleType(LeaveType $leaveType): RedirectResponse
    {
        $leaveType->update(['is_active' => ! $leaveType->is_active]);

        return back()->with('status', "Leave type '{$leaveType->name}' status updated.");
    }

    public function allocations(Request $request): View
    {
        $year = $request->integer('year') ?: (int) now()->year;

        return view('admin.leaves.allocations', [
            'year' => $year,
            'employees' => Employee::whereNotIn('employment_status', ['terminated', 'resigned'])->orderBy('first_name')->get(),
            'leaveTypes' => LeaveType::where('is_active', true)->orderBy('name')->get(),
            'balances' => LeaveBalance::with(['employee', 'leaveType'])->where('year', $year)->orderBy('employee_id')->paginate(25)->withQueryString(),
        ]);
    }

    public function storeAllocation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'allocated_days' => ['required', 'numeric', 'min:0', 'max:365'],
            'carried_forward_days' => ['nullable', 'numeric', 'min:0', 'max:365'],
        ]);

        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);
        $carried = (float) ($validated['carried_forward_days'] ?? 0);

        if (! empty($validated['employee_id'])) {
            $employee = Employee::findOrFail($validated['employee_id']);
            $this->leaveService->allocateBalance($employee, $leaveType, (int) $validated['year'], (float) $validated['allocated_days'], $carried);
            $msg = "Leave balance allocated for {$employee->fullName()}.";
        } else {
            $employees = Employee::whereIn('employment_status', ['active', 'probation'])->get();
            foreach ($employees as $emp) {
                $this->leaveService->allocateBalance($emp, $leaveType, (int) $validated['year'], (float) $validated['allocated_days'], $carried);
            }
            $msg = "Leave balance allocated for {$employees->count()} active/probation employees.";
        }

        return redirect()
            ->route('admin.leaves.allocations', ['year' => $validated['year']])
            ->with('status', $msg);
    }
}
