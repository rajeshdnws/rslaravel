<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeMovement;
use App\Models\Hr\EmployeeOnboardingTask;
use App\Models\Hr\EmployeeResignation;
use App\Models\Hr\ProbationReview;
use App\Models\User;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HrLifecycleController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->string('tab', 'onboarding')->toString();
        if (! in_array($tab, ['onboarding', 'probation', 'movements', 'resignations'], true)) {
            $tab = 'onboarding';
        }

        return view('admin.hr.lifecycle', [
            'activeTab' => $tab,
            'employees' => Employee::with(['department', 'designation', 'reportingManager'])->orderBy('first_name')->get(),
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'designations' => Designation::where('is_active', true)->orderBy('name')->get(),
            'users' => User::where('status', 'active')->orderBy('name')->get(),
            'onboardingTasks' => EmployeeOnboardingTask::with(['employee', 'assignee'])->latest('id')->paginate(15, ['*'], 'ob_page'),
            'probationReviews' => ProbationReview::with(['employee.department', 'reviewer'])->latest('id')->paginate(15, ['*'], 'pr_page'),
            'movements' => EmployeeMovement::with(['employee', 'fromDepartment', 'toDepartment', 'fromDesignation', 'toDesignation', 'approver'])->latest('effective_date')->latest('id')->paginate(15, ['*'], 'mv_page'),
            'resignations' => EmployeeResignation::with(['employee.department', 'employee.designation', 'processor'])->latest('id')->paginate(15, ['*'], 'rs_page'),
        ]);
    }

    public function initOnboarding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'due_date' => ['nullable', 'date'],
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        foreach (EmployeeOnboardingTask::DEFAULT_TASKS as $task) {
            EmployeeOnboardingTask::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'title' => $task['title'],
                ],
                [
                    'category' => $task['category'],
                    'due_date' => $validated['due_date'] ?? $employee->joining_date?->copy()->addDays(7)->toDateString(),
                    'status' => 'pending',
                ]
            );
        }

        AuditLogger::log('onboarding_initialized', $employee, "Initialized onboarding checklist for {$employee->employee_code}");

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'onboarding'])
            ->with('status', "Onboarding checklist initialized for {$employee->fullName()}.");
    }

    public function storeOnboardingTask(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::in(array_keys(EmployeeOnboardingTask::CATEGORIES))],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $task = EmployeeOnboardingTask::create([
            ...$validated,
            'status' => 'pending',
        ]);

        AuditLogger::log('onboarding_task_created', $task->employee, "Added onboarding task '{$task->title}'");

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'onboarding'])
            ->with('status', 'Onboarding task added.');
    }

    public function updateOnboardingTask(Request $request, EmployeeOnboardingTask $task): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(EmployeeOnboardingTask::STATUSES))],
        ]);

        $isCompleted = $validated['status'] === 'completed';
        $task->update([
            'status' => $validated['status'],
            'completed_at' => $isCompleted ? now() : null,
            'completed_by' => $isCompleted ? Auth::id() : null,
        ]);

        AuditLogger::log('onboarding_task_updated', $task->employee, "Onboarding task '{$task->title}' marked {$validated['status']}");

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'onboarding'])
            ->with('status', 'Onboarding task updated.');
    }

    public function storeProbationReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'probation_end_date' => ['required', 'date'],
            'review_date' => ['nullable', 'date'],
            'reviewer_id' => ['nullable', 'integer', 'exists:users,id'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $review = ProbationReview::create([
            ...$validated,
            'outcome' => 'pending',
        ]);

        AuditLogger::log('probation_review_created', $review->employee, "Scheduled probation review for {$review->employee->employee_code}");

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'probation'])
            ->with('status', 'Probation review scheduled.');
    }

    public function decideProbation(Request $request, ProbationReview $review): RedirectResponse
    {
        $validated = $request->validate([
            'outcome' => ['required', Rule::in(['confirmed', 'extended', 'terminated'])],
            'extended_until' => ['nullable', 'date', 'required_if:outcome,extended'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($review, $validated): void {
            $review->loadMissing('employee.user');

            $review->update([
                'outcome' => $validated['outcome'],
                'extended_until' => $validated['outcome'] === 'extended' ? $validated['extended_until'] : null,
                'rating' => $validated['rating'] ?? $review->rating,
                'feedback' => $validated['feedback'] ?? $review->feedback,
                'decided_by' => Auth::id(),
                'decided_at' => now(),
            ]);

            $newEmployeeStatus = match ($validated['outcome']) {
                'confirmed' => 'active',
                'extended' => 'probation',
                'terminated' => 'terminated',
            };

            $review->employee->update(['employment_status' => $newEmployeeStatus]);

            AuditLogger::log(
                'probation_'.$validated['outcome'],
                $review->employee,
                "Probation outcome '{$validated['outcome']}' applied to {$review->employee->employee_code}",
                newValues: ['employment_status' => $newEmployeeStatus]
            );

            if ($review->employee->user) {
                $review->employee->user->notify(new ErpWorkflowNotification(
                    category: 'hr_lifecycle',
                    title: 'Probation Review Decision',
                    message: "Your probation review outcome is: ".ProbationReview::OUTCOMES[$validated['outcome']].'.',
                    actionUrl: route('employee.profile')
                ));
            }
        });

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'probation'])
            ->with('status', 'Probation decision recorded and employee status updated.');
    }

    public function storeMovement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'movement_type' => ['required', Rule::in(array_keys(EmployeeMovement::TYPES))],
            'effective_date' => ['required', 'date'],
            'to_department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'to_designation_id' => ['nullable', 'integer', 'exists:designations,id'],
            'to_manager_id' => ['nullable', 'integer', 'exists:employees,id'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $employee = Employee::with(['department', 'designation', 'user'])->findOrFail($validated['employee_id']);

        if (! empty($validated['to_manager_id']) && (int) $validated['to_manager_id'] === $employee->id) {
            return back()->withErrors(['to_manager_id' => 'An employee cannot report to themselves.']);
        }

        DB::transaction(function () use ($employee, $validated): void {
            $movement = EmployeeMovement::create([
                'employee_id' => $employee->id,
                'movement_type' => $validated['movement_type'],
                'effective_date' => $validated['effective_date'],
                'from_department_id' => $employee->department_id,
                'to_department_id' => $validated['to_department_id'] ?: $employee->department_id,
                'from_designation_id' => $employee->designation_id,
                'to_designation_id' => $validated['to_designation_id'] ?: $employee->designation_id,
                'from_manager_id' => $employee->reporting_manager_id,
                'to_manager_id' => $validated['to_manager_id'] ?: $employee->reporting_manager_id,
                'reason' => $validated['reason'] ?? null,
                'approved_by' => Auth::id(),
                'created_by' => Auth::id(),
            ]);

            $employee->update([
                'department_id' => $movement->to_department_id,
                'designation_id' => $movement->to_designation_id,
                'reporting_manager_id' => $movement->to_manager_id,
            ]);

            AuditLogger::log(
                'employee_'.$validated['movement_type'],
                $employee,
                "Recorded {$validated['movement_type']} for {$employee->employee_code}",
                oldValues: [
                    'department_id' => $movement->from_department_id,
                    'designation_id' => $movement->from_designation_id,
                    'reporting_manager_id' => $movement->from_manager_id,
                ],
                newValues: [
                    'department_id' => $movement->to_department_id,
                    'designation_id' => $movement->to_designation_id,
                    'reporting_manager_id' => $movement->to_manager_id,
                ]
            );

            if ($employee->user) {
                $employee->user->notify(new ErpWorkflowNotification(
                    category: 'hr_lifecycle',
                    title: EmployeeMovement::TYPES[$validated['movement_type']],
                    message: "Your ".strtolower(EmployeeMovement::TYPES[$validated['movement_type']])." effective {$movement->effective_date->format('M j, Y')} has been processed.",
                    actionUrl: route('employee.profile')
                ));
            }
        });

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'movements'])
            ->with('status', 'Promotion / transfer recorded and employee profile updated.');
    }

    public function myResignation(Request $request): View|RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            return redirect()
                ->route($request->routeIs('employee.*') ? 'employee.dashboard' : 'admin.dashboard')
                ->with('alert', 'No employee profile linked to your account.');
        }

        return view('admin.hr.my-resignation', [
            'employee' => $employee,
            'resignations' => $employee->resignations()->latest('id')->get(),
        ]);
    }

    public function submitResignation(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            abort(403, 'Employee profile required.');
        }

        $validated = $request->validate([
            'resignation_date' => ['required', 'date'],
            'notice_period_days' => ['required', 'integer', 'min:0', 'max:180'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        $resignationDate = now()->parse($validated['resignation_date']);
        $lastWorkingDay = $resignationDate->copy()->addDays((int) $validated['notice_period_days']);

        $resignation = EmployeeResignation::create([
            'employee_id' => $employee->id,
            'resignation_date' => $resignationDate->toDateString(),
            'last_working_day' => $lastWorkingDay->toDateString(),
            'notice_period_days' => (int) $validated['notice_period_days'],
            'reason' => $validated['reason'],
            'status' => 'submitted',
        ]);

        AuditLogger::log('resignation_submitted', $employee, "{$employee->employee_code} submitted resignation");

        if ($employee->reportingManager?->user) {
            $employee->reportingManager->user->notify(new ErpWorkflowNotification(
                category: 'hr_lifecycle',
                title: 'Resignation Submitted',
                message: "{$employee->fullName()} submitted a resignation effective {$resignation->last_working_day->format('M j, Y')}.",
                actionUrl: route('admin.hr.lifecycle', ['tab' => 'resignations'])
            ));
        }

        return redirect()
            ->route($request->routeIs('employee.*') ? 'employee.resignation' : 'admin.hr.my-resignation')
            ->with('status', 'Resignation submitted.');
    }

    public function withdrawResignation(Request $request, EmployeeResignation $resignation): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee && $resignation->employee_id === $employee->id, 403);

        if (! in_array($resignation->status, ['submitted', 'accepted'], true)) {
            return back()->with('alert', 'This resignation can no longer be withdrawn.');
        }

        DB::transaction(function () use ($resignation, $employee): void {
            $resignation->update(['status' => 'withdrawn', 'processed_at' => now()]);
            if ($employee->employment_status === 'notice_period') {
                $employee->update(['employment_status' => 'active']);
            }
            AuditLogger::log('resignation_withdrawn', $employee, "{$employee->employee_code} withdrew resignation");
        });

        return back()->with('status', 'Resignation withdrawn.');
    }

    public function processResignation(Request $request, EmployeeResignation $resignation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'rejected', 'exit_completed'])],
            'last_working_day' => ['nullable', 'date'],
            'hr_remarks' => ['nullable', 'string', 'max:1000'],
            'exit_interview_notes' => ['nullable', 'string', 'max:2000'],
            'asset_clearance_done' => ['nullable', 'boolean'],
            'knowledge_transfer_done' => ['nullable', 'boolean'],
            'fnf_clearance_done' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $resignation, $validated): void {
            $resignation->loadMissing('employee.user');

            $resignation->update([
                'status' => $validated['status'],
                'last_working_day' => $validated['last_working_day'] ?? $resignation->last_working_day,
                'hr_remarks' => $validated['hr_remarks'] ?? $resignation->hr_remarks,
                'exit_interview_notes' => $validated['exit_interview_notes'] ?? $resignation->exit_interview_notes,
                'asset_clearance_done' => $request->boolean('asset_clearance_done'),
                'knowledge_transfer_done' => $request->boolean('knowledge_transfer_done'),
                'fnf_clearance_done' => $request->boolean('fnf_clearance_done'),
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);

            if ($validated['status'] === 'accepted') {
                $resignation->employee->update(['employment_status' => 'notice_period']);
            } elseif ($validated['status'] === 'exit_completed') {
                $resignation->employee->update(['employment_status' => 'resigned']);
            }

            AuditLogger::log(
                'resignation_'.$validated['status'],
                $resignation->employee,
                "Resignation #{$resignation->id} updated to {$validated['status']}",
                newValues: ['status' => $validated['status']]
            );

            if ($resignation->employee->user) {
                $resignation->employee->user->notify(new ErpWorkflowNotification(
                    category: 'hr_lifecycle',
                    title: 'Resignation Update: '.EmployeeResignation::STATUSES[$validated['status']],
                    message: "Your resignation status was updated to ".EmployeeResignation::STATUSES[$validated['status']].'.',
                    actionUrl: route('employee.resignation')
                ));
            }
        });

        return redirect()
            ->route('admin.hr.lifecycle', ['tab' => 'resignations'])
            ->with('status', 'Resignation and exit workflow updated.');
    }
}
