<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\AttendanceCorrection;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Department;
use App\Models\Hr\Employee;
use App\Models\Hr\HrConfiguration;
use App\Models\User;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Hr\AttendanceService;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    public function myAttendance(Request $request): View|RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            return redirect()
                ->route($request->routeIs('employee.*') ? 'employee.dashboard' : 'admin.dashboard')
                ->with('alert', 'No employee profile is linked to your account yet.');
        }

        $monthParam = $request->string('month', now()->format('Y-m'))->toString();
        $monthDate = preg_match('/^\d{4}-\d{2}$/', $monthParam)
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : now()->startOfMonth();

        $todayRecord = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today()->toDateString())
            ->first();

        $records = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '>=', $monthDate->toDateString())
            ->whereDate('attendance_date', '<=', $monthDate->copy()->endOfMonth()->toDateString())
            ->orderByDesc('attendance_date')
            ->get();

        $corrections = AttendanceCorrection::where('employee_id', $employee->id)
            ->latest('id')
            ->limit(15)
            ->get();

        return view('admin.attendance.my', [
            'employee' => $employee,
            'config' => HrConfiguration::current(),
            'todayRecord' => $todayRecord,
            'records' => $records,
            'corrections' => $corrections,
            'selectedMonth' => $monthDate->format('Y-m'),
            'summary' => $this->attendanceService->monthlySummary($employee, $monthDate->year, $monthDate->month),
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            abort(403, 'Linked employee profile required.');
        }

        $validated = $request->validate([
            'work_mode' => ['required', Rule::in(array_keys(AttendanceRecord::WORK_MODES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $record = $this->attendanceService->checkIn(
                employee: $employee,
                workMode: $validated['work_mode'],
                ip: $request->ip(),
                notes: $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route($request->routeIs('employee.*') ? 'employee.attendance' : 'admin.attendance.my')
            ->with('status', 'Checked in at '.$record->check_in_at->format('H:i').' ('.AttendanceRecord::STATUSES[$record->status].').');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            abort(403, 'Linked employee profile required.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $record = $this->attendanceService->checkOut(
                employee: $employee,
                notes: $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route($request->routeIs('employee.*') ? 'employee.attendance' : 'admin.attendance.my')
            ->with('status', 'Checked out. Worked '.$record->formattedWorkedHours().'.');
    }

    public function requestCorrection(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            abort(403, 'Linked employee profile required.');
        }

        $validated = $request->validate([
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'requested_work_mode' => ['required', Rule::in(array_keys(AttendanceRecord::WORK_MODES))],
            'requested_status' => ['required', Rule::in(['present', 'late', 'half_day', 'absent'])],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $dateStr = $validated['attendance_date'];
        $existing = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $dateStr)
            ->first();

        $reqCheckIn = ! empty($validated['check_in_time'])
            ? Carbon::parse($dateStr.' '.$validated['check_in_time'])
            : null;
        $reqCheckOut = ! empty($validated['check_out_time'])
            ? Carbon::parse($dateStr.' '.$validated['check_out_time'])
            : null;

        if ($reqCheckIn && $reqCheckOut && $reqCheckOut->lt($reqCheckIn)) {
            return back()->withErrors(['check_out_time' => 'Requested check-out must be after check-in.'])->withInput();
        }

        $correction = AttendanceCorrection::create([
            'employee_id' => $employee->id,
            'attendance_record_id' => $existing?->id,
            'attendance_date' => $dateStr,
            'requested_check_in_at' => $reqCheckIn,
            'requested_check_out_at' => $reqCheckOut,
            'requested_work_mode' => $validated['requested_work_mode'],
            'requested_status' => $validated['requested_status'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        AuditLogger::log('attendance_correction_requested', $correction, "{$employee->employee_code} requested attendance correction for {$dateStr}");

        $employee->loadMissing('reportingManager.user');
        if ($employee->reportingManager?->user) {
            $employee->reportingManager->user->notify(new ErpWorkflowNotification(
                category: 'attendance',
                title: 'Attendance Correction Pending',
                message: "{$employee->fullName()} requested an attendance correction for {$correction->attendance_date->format('M j, Y')}.",
                actionUrl: route('admin.attendance.team')
            ));
        } else {
            $hrUsers = User::where('status', 'active')->with('erpRole.permissions')->get()
                ->filter(fn (User $u): bool => $u->hasPermission('attendance.manage'));
            foreach ($hrUsers as $hrUser) {
                $hrUser->notify(new ErpWorkflowNotification(
                    category: 'attendance',
                    title: 'Attendance Correction Pending',
                    message: "{$employee->fullName()} requested an attendance correction for {$correction->attendance_date->format('M j, Y')}.",
                    actionUrl: route('admin.attendance.team')
                ));
            }
        }

        return redirect()
            ->route($request->routeIs('employee.*') ? 'employee.attendance' : 'admin.attendance.my')
            ->with('status', 'Attendance correction request submitted for approval.');
    }

    public function team(Request $request): View
    {
        Gate::authorize('viewTeam', AttendanceRecord::class);

        $user = $request->user();
        $canViewAll = $user->hasPermission('attendance.view_all');
        $managerEmpId = $user->employee?->id;

        $date = $request->string('date', today()->toDateString())->toString();
        $status = $request->string('status')->trim()->toString();
        $departmentId = $request->integer('department_id') ?: null;

        $recordsQuery = AttendanceRecord::query()
            ->with(['employee.department', 'employee.designation'])
            ->whereDate('attendance_date', $date);

        $correctionsQuery = AttendanceCorrection::query()
            ->with(['employee.department', 'reviewer'])
            ->latest('id');

        if (! $canViewAll) {
            $recordsQuery->whereHas('employee', fn ($q) => $q->where('reporting_manager_id', $managerEmpId ?? -1));
            $correctionsQuery->whereHas('employee', fn ($q) => $q->where('reporting_manager_id', $managerEmpId ?? -1));
        }

        if ($status !== '' && array_key_exists($status, AttendanceRecord::STATUSES)) {
            $recordsQuery->where('status', $status);
        }

        if ($departmentId) {
            $recordsQuery->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $employeesForManual = $user->hasPermission('attendance.manage')
            ? Employee::whereIn('employment_status', ['active', 'probation'])->orderBy('first_name')->get()
            : collect();

        return view('admin.attendance.team', [
            'records' => $recordsQuery->orderByDesc('id')->paginate(20)->withQueryString(),
            'corrections' => $correctionsQuery->paginate(15, ['*'], 'corr_page')->withQueryString(),
            'departments' => Department::orderBy('name')->get(),
            'employees' => $employeesForManual,
            'selectedDate' => $date,
            'activeStatus' => $status,
            'departmentId' => $departmentId,
            'canManageAll' => $user->hasPermission('attendance.manage'),
        ]);
    }

    public function markManual(Request $request): RedirectResponse
    {
        if (! $request->user()->hasPermission('attendance.manage')) {
            abort(403);
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'attendance_date' => ['required', 'date'],
            'work_mode' => ['required', Rule::in(array_keys(AttendanceRecord::WORK_MODES))],
            'status' => ['required', Rule::in(array_keys(AttendanceRecord::STATUSES))],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $dateStr = $validated['attendance_date'];
        $checkIn = ! empty($validated['check_in_time']) ? Carbon::parse($dateStr.' '.$validated['check_in_time']) : null;
        $checkOut = ! empty($validated['check_out_time']) ? Carbon::parse($dateStr.' '.$validated['check_out_time']) : null;

        $workedMinutes = ($checkIn && $checkOut && $checkOut->gte($checkIn))
            ? (int) $checkIn->diffInMinutes($checkOut)
            : 0;

        $isLate = false;
        $lateMinutes = 0;
        if ($checkIn) {
            [$isLate, $lateMinutes] = $this->attendanceService->calculateLateness($checkIn, HrConfiguration::current());
        }

        $record = AttendanceRecord::updateOrCreate(
            ['employee_id' => $validated['employee_id'], 'attendance_date' => $dateStr],
            [
                'check_in_at' => $checkIn,
                'check_out_at' => $checkOut,
                'work_mode' => $validated['work_mode'],
                'status' => $validated['status'],
                'worked_minutes' => $workedMinutes,
                'late_minutes' => $lateMinutes,
                'is_late' => $isLate || $validated['status'] === 'late',
                'notes' => $validated['notes'] ?? null,
                'approved_by' => $request->user()->id,
            ]
        );

        AuditLogger::log('attendance_marked', $record, "HR marked attendance ({$validated['status']}) for employee #{$validated['employee_id']} on {$dateStr}");

        return redirect()
            ->route('admin.attendance.team', ['date' => $dateStr])
            ->with('status', 'Attendance record saved.');
    }

    public function reviewCorrection(Request $request, AttendanceCorrection $correction): RedirectResponse
    {
        Gate::authorize('reviewCorrection', $correction);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'review_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->attendanceService->reviewCorrection(
                $correction,
                $request->user(),
                $validated['decision'],
                $validated['review_remarks'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', 'Attendance correction '.$validated['decision'].'.');
    }

    public function reports(Request $request): View
    {
        Gate::authorize('viewTeam', AttendanceRecord::class);

        $user = $request->user();
        $canViewAll = $user->hasPermission('attendance.view_all');
        $managerEmpId = $user->employee?->id;

        $monthParam = $request->string('month', now()->format('Y-m'))->toString();
        $monthDate = preg_match('/^\d{4}-\d{2}$/', $monthParam)
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : now()->startOfMonth();
        $departmentId = $request->integer('department_id') ?: null;

        $empQuery = Employee::query()
            ->with(['department', 'designation'])
            ->whereNotIn('employment_status', ['terminated']);

        if (! $canViewAll) {
            $empQuery->where('reporting_manager_id', $managerEmpId ?? -1);
        }

        if ($departmentId) {
            $empQuery->where('department_id', $departmentId);
        }

        $rows = $empQuery->orderBy('first_name')->get()->map(function (Employee $emp) use ($monthDate): array {
            return [
                'employee' => $emp,
                'summary' => $this->attendanceService->monthlySummary($emp, $monthDate->year, $monthDate->month),
            ];
        });

        return view('admin.attendance.reports', [
            'rows' => $rows,
            'selectedMonth' => $monthDate->format('Y-m'),
            'monthLabel' => $monthDate->format('F Y'),
            'departments' => Department::orderBy('name')->get(),
            'departmentId' => $departmentId,
        ]);
    }
}
