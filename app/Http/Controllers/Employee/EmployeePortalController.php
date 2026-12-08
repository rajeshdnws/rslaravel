<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Hr\Announcement;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\EmployeeDocument;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveBalance;
use App\Models\Hr\LeaveType;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Projects\ErpProject;
use App\Models\Projects\ErpTask;
use App\Models\Projects\ErpTaskComment;
use App\Services\Hr\AttendanceService;
use App\Services\Hr\LeaveService;
use App\Services\Payroll\SimplePdfPayslipGenerator;
use App\Services\Security\AuditLogger;
use App\Support\EmployeeKycRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeePortalController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LeaveService $leaveService,
        protected SimplePdfPayslipGenerator $pdfGenerator
    ) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $employee = $user->employee?->load(['department', 'designation', 'reportingManager']);
        $year = (int) now()->year;

        if (! $employee) {
            return view('employee.dashboard', [
                'employee' => null,
                'hrConfig' => HrConfiguration::current(),
                'todayRecord' => null,
                'attendanceSummary' => null,
                'leaveTypes' => collect(),
                'leaveBalances' => collect(),
                'leaveHistory' => collect(),
                'payslips' => collect(),
                'assignedProjects' => collect(),
                'assignedTasks' => collect(),
                'announcements' => Announcement::visibleForEmployee(null)->latest('id')->limit(5)->get(),
                'holidays' => Holiday::where('is_active', true)->whereDate('holiday_date', '>=', today()->toDateString())->orderBy('holiday_date')->limit(5)->get(),
                'documents' => collect(),
            ]);
        }

        $todayRecord = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today()->toDateString())
            ->first();

        $attendanceSummary = $this->attendanceService->monthlySummary($employee, $year, (int) now()->month);

        $leaveTypes = LeaveType::where('is_active', true)->orderBy('name')->get();
        $leaveBalances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->get()
            ->keyBy('leave_type_id');

        $leaveHistory = LeaveApplication::with(['leaveType'])
            ->where('employee_id', $employee->id)
            ->latest('id')
            ->limit(10)
            ->get();

        $payslips = PayrollItem::with('payrollRun')
            ->where('employee_id', $employee->id)
            ->whereHas('payrollRun', fn ($q) => $q->whereIn('status', [PayrollRun::STATUS_APPROVED, PayrollRun::STATUS_PAID]))
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->limit(6)
            ->get();

        $assignedProjects = ErpProject::query()
            ->with('manager')
            ->where(function ($q) use ($employee): void {
                $q->where('project_manager_id', $employee->id)
                    ->orWhereHas('members', fn ($mq) => $mq->where('employees.id', $employee->id))
                    ->orWhereHas('tasks', fn ($tq) => $tq->where('assigned_to', $employee->id));
            })
            ->latest('id')
            ->get();

        $assignedTasks = ErpTask::with('project')
            ->where('assigned_to', $employee->id)
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->latest('id')
            ->get();

        $announcements = Announcement::visibleForEmployee($employee)->latest('id')->limit(5)->get();
        $holidays = Holiday::where('is_active', true)
            ->whereDate('holiday_date', '>=', today()->toDateString())
            ->orderBy('holiday_date')
            ->limit(5)
            ->get();

        $documents = EmployeeDocument::where('employee_id', $employee->id)->latest()->get();

        return view('employee.dashboard', [
            'employee' => $employee,
            'hrConfig' => HrConfiguration::current(),
            'todayRecord' => $todayRecord,
            'attendanceSummary' => $attendanceSummary,
            'leaveTypes' => $leaveTypes,
            'leaveBalances' => $leaveBalances,
            'leaveHistory' => $leaveHistory,
            'payslips' => $payslips,
            'assignedProjects' => $assignedProjects,
            'assignedTasks' => $assignedTasks,
            'announcements' => $announcements,
            'holidays' => $holidays,
            'documents' => $documents,
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee !== null, 403, 'Linked employee profile required.');

        $validated = $request->validate([
            'work_mode' => ['required', Rule::in(array_keys(AttendanceRecord::WORK_MODES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $record = $this->attendanceService->checkIn($employee, $validated['work_mode'], null, $request->ip(), $validated['notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Checked in at '.$record->check_in_at->format('H:i').'.');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee !== null, 403, 'Linked employee profile required.');

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $record = $this->attendanceService->checkOut($employee, null, $validated['notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Checked out. Worked '.$record->formattedWorkedHours().'.');
    }

    public function applyLeave(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee !== null, 403, 'Linked employee profile required.');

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

        return back()->with('status', "Leave submitted ({$application->total_days} working day(s)).");
    }

    public function cancelLeave(Request $request, LeaveApplication $application): RedirectResponse
    {
        Gate::authorize('cancel', $application);

        try {
            $this->leaveService->cancel($application, $request->user(), $request->string('cancellation_reason')->toString() ?: null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Leave application cancelled.');
    }

    public function downloadPayslip(Request $request, PayrollItem $item): Response
    {
        Gate::authorize('viewPayslip', $item);

        if ($request->string('format')->toString() === 'html') {
            $item->loadMissing(['employee.department', 'employee.designation', 'payrollRun']);

            return response(view('admin.payroll.payslip-print', ['item' => $item])->render(), 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        $pdf = $this->pdfGenerator->generate($item);
        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '-', $item->payslip_number).'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function profile(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $employee = $user->employee;

        if (! $employee) {
            return redirect()
                ->route('employee.dashboard')
                ->with('alert', 'No employee profile is linked to your account yet.');
        }

        $tab = $request->string('tab', 'overview')->toString();
        $allowedTabs = ['overview', 'personal', 'employment', 'documents', 'history'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'overview';
        }

        $employee->load([
            'department',
            'designation',
            'reportingManager',
            'subordinates.designation',
            'user.erpRole',
            'documents.uploader',
            'auditLogs.user',
        ]);

        $visibleDocuments = $employee->documents->filter(
            fn (EmployeeDocument $doc): bool => $user->can('viewDocument', [$employee, $doc])
        );

        return view('admin.employees.show', [
            'employee' => $employee,
            'activeTab' => $tab,
            'canViewFinancial' => $user->can('viewFinancial', $employee),
            'canManageDocuments' => $user->can('manageDocuments', $employee),
            'canUpdateStatus' => $user->can('updateStatus', $employee),
            'canLinkUser' => $user->can('linkUser', $employee),
            'canViewHistory' => $user->can('viewHistory', $employee),
            'visibleDocuments' => $visibleDocuments,
            'availableUsers' => collect(),
            'roles' => collect(),
        ]);
    }

    public function photo(Request $request): StreamedResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee && $employee->profile_photo_path && Storage::disk('local')->exists($employee->profile_photo_path), 404);

        return Storage::disk('local')->response($employee->profile_photo_path);
    }

    public function editProfile(Request $request): View|RedirectResponse
    {
        $employee = $request->user()->employee?->load(['department', 'designation', 'reportingManager']);
        if (! $employee) {
            return redirect()
                ->route('employee.dashboard')
                ->with('alert', 'No employee profile is linked to your account yet.');
        }

        Gate::authorize('updateOwnProfile', $employee);

        return view('admin.employees.form', [
            'employee' => $employee,
            'departments' => $employee->department ? collect([$employee->department]) : collect(),
            'designations' => $employee->designation ? collect([$employee->designation]) : collect(),
            'managers' => $employee->reportingManager ? collect([$employee->reportingManager]) : collect(),
            'availableUsers' => collect(),
            'roles' => collect(),
            'canEditFinancial' => false,
            'canEditEmployment' => false,
            'canLinkUser' => false,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $employee = $user->employee;
        abort_unless($employee !== null, 403, 'Linked employee profile required.');

        Gate::authorize('updateOwnProfile', $employee);

        // Strictly restrict self-service update to personal, emergency contact, bank, PAN & Aadhaar fields;
        // Salary (salary_monthly) and Employment & Organization fields cannot be modified here.
        EmployeeKycRules::normalizeRequest($request);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'profile_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:40'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:60'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_holder' => ['nullable', 'string', 'max:160'],
            'bank_account_number' => EmployeeKycRules::rules()['bank_account_number'],
            'bank_ifsc' => EmployeeKycRules::rules()['bank_ifsc'],
            'pan_number' => EmployeeKycRules::rules()['pan_number'],
            'aadhaar_number' => EmployeeKycRules::rules()['aadhaar_number'],
        ], EmployeeKycRules::messages());

        if (! empty($validated['bank_ifsc'])) {
            $validated['bank_ifsc'] = strtoupper(trim($validated['bank_ifsc']));
        }
        if (! empty($validated['pan_number'])) {
            $validated['pan_number'] = strtoupper(trim($validated['pan_number']));
        }

        if ($request->hasFile('profile_photo')) {
            if ($employee->profile_photo_path) {
                Storage::disk('local')->delete($employee->profile_photo_path);
            }
            $validated['profile_photo_path'] = $request->file('profile_photo')->store('employee-photos', 'local');
        }
        unset($validated['profile_photo']);

        $employee->update($validated);

        AuditLogger::log(
            action: 'self_profile_updated',
            auditable: $employee,
            summary: "Employee {$employee->employee_code} updated personal, bank, or PAN details via portal"
        );

        return redirect()
            ->route('employee.profile')
            ->with('status', 'Your profile, bank account, and PAN details have been updated.');
    }

    public function uploadDocument(Request $request): RedirectResponse
    {
        $user = $request->user();
        $employee = $user->employee;
        abort_unless($employee !== null, 403, 'Linked employee profile required.');

        Gate::authorize('uploadOwnDocument', $employee);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'document_type' => ['required', Rule::in(array_keys(EmployeeDocument::DOCUMENT_TYPES))],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:5120'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('document');
        $path = $file->store('employee-documents/'.$employee->id, 'local');

        $document = $employee->documents()->create([
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize() ?: 0,
            'issue_date' => $validated['issue_date'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'is_verified' => false,
            'notes' => $validated['notes'] ?? null,
            'uploaded_by' => $user->id,
        ]);

        AuditLogger::log(
            action: 'self_document_uploaded',
            auditable: $employee,
            summary: "Employee {$employee->employee_code} uploaded '{$document->title}' ({$document->typeLabel()}) via portal",
            newValues: ['document_id' => $document->id, 'document_type' => $document->document_type]
        );

        return redirect()
            ->route('employee.profile', ['tab' => 'documents'])
            ->with('status', "Document '{$document->title}' uploaded for HR verification.");
    }

    public function destroyDocument(Request $request, EmployeeDocument $document): RedirectResponse
    {
        $user = $request->user();
        $employee = $user->employee;
        abort_unless($employee && $document->employee_id === $employee->id, 403, 'Unauthorized document access.');

        Gate::authorize('uploadOwnDocument', $employee);

        if ($document->is_verified) {
            return back()->with('alert', 'Verified documents cannot be deleted. Contact HR for updates.');
        }

        if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $title = $document->title;
        $document->delete();

        AuditLogger::log(
            action: 'self_document_deleted',
            auditable: $employee,
            summary: "Employee {$employee->employee_code} removed unverified document '{$title}' via portal"
        );

        return redirect()
            ->route('employee.profile', ['tab' => 'documents'])
            ->with('status', "Document '{$title}' deleted.");
    }

    public function editPassword(): View
    {
        return view('employee.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different' => 'New password must be different from your current password.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLogger::log(
            action: 'self_password_changed',
            auditable: $user->employee ?? $user,
            summary: "Employee {$user->email} changed portal login password"
        );

        return redirect()
            ->route('employee.password.edit')
            ->with('status', 'Your password has been updated successfully.');
    }

    public function downloadDocument(Request $request, EmployeeDocument $document): StreamedResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee && $document->employee_id === $employee->id, 403, 'Unauthorized document access.');
        Gate::authorize('viewDocument', [$employee, $document]);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file missing.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_filename);
    }

    public function projects(Request $request): View
    {
        $employee = $request->user()->employee;
        $projects = $employee
            ? ErpProject::with(['manager', 'tasks' => fn ($q) => $q->where('assigned_to', $employee->id)])
                ->where(function ($q) use ($employee): void {
                    $q->where('project_manager_id', $employee->id)
                        ->orWhereHas('members', fn ($mq) => $mq->where('employees.id', $employee->id))
                        ->orWhereHas('tasks', fn ($tq) => $tq->where('assigned_to', $employee->id));
                })
                ->latest('id')
                ->get()
            : collect();

        $tasks = $employee
            ? ErpTask::with('project')->where('assigned_to', $employee->id)->latest('id')->get()
            : collect();

        return view('employee.projects', [
            'employee' => $employee,
            'projects' => $projects,
            'tasks' => $tasks,
        ]);
    }

    public function showTask(ErpTask $task): View
    {
        Gate::authorize('view', $task);
        $task->load(['project.manager', 'assignee', 'comments.user', 'comments.employee']);

        return view('employee.task-show', [
            'task' => $task,
        ]);
    }

    public function updateTaskStatus(Request $request, ErpTask $task): RedirectResponse
    {
        Gate::authorize('updateStatus', $task);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ErpTask::STATUSES))],
            'actual_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $status = $validated['status'];
        $progress = $task->defaultProgressForStatus($status);

        $task->update([
            'status' => $status,
            'actual_hours' => $validated['actual_hours'] ?? $task->actual_hours,
            'progress_percent' => $progress,
            'completed_at' => $status === 'completed' ? now() : null,
        ]);

        $task->project->recalculateProgress();
        AuditLogger::log('erp_task_updated', $task, "Employee updated task {$task->task_code} to {$status}");

        return back()->with('status', "Task {$task->task_code} marked as ".ErpTask::STATUSES[$status].'.');
    }

    public function addTaskComment(Request $request, ErpTask $task): RedirectResponse
    {
        Gate::authorize('comment', $task);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        ErpTaskComment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'employee_id' => $request->user()->employee?->id,
            'comment' => $validated['comment'],
        ]);

        AuditLogger::log('erp_task_comment_added', $task, "Commented on task {$task->task_code}");

        return back()->with('status', 'Comment posted.');
    }
}
