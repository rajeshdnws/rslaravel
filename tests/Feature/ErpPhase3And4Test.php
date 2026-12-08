<?php

namespace Tests\Feature;

use App\Models\Hr\AttendanceCorrection;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeMovement;
use App\Models\Hr\EmployeeOnboardingTask;
use App\Models\Hr\EmployeeResignation;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveBalance;
use App\Models\Hr\LeaveType;
use App\Models\Hr\ProbationReview;
use App\Models\Security\AuditLog;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Hr\AttendanceService;
use App\Services\Hr\LeaveService;
use Carbon\Carbon;
use Database\Seeders\LeaveTypeSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ErpPhase3And4Test extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $hrUser;

    private Employee $hrEmployee;

    private User $managerAUser;

    private Employee $managerA;

    private User $managerBUser;

    private Employee $managerB;

    private User $empAUser;

    private Employee $empA;

    private User $empBUser;

    private Employee $empB;

    private Department $engDept;

    private Department $salesDept;

    private Designation $devDesig;

    private Designation $leadDesig;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(LeaveTypeSeeder::class);

        $this->engDept = Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
            'is_active' => true,
        ]);

        $this->salesDept = Department::create([
            'name' => 'Sales',
            'code' => 'SLS',
            'is_active' => true,
        ]);

        $this->devDesig = Designation::create([
            'department_id' => $this->engDept->id,
            'name' => 'Software Engineer',
            'code' => 'SWE',
            'level' => 2,
            'is_active' => true,
        ]);

        $this->leadDesig = Designation::create([
            'department_id' => $this->engDept->id,
            'name' => 'Tech Lead',
            'code' => 'TL',
            'level' => 4,
            'is_active' => true,
        ]);

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $hrRole = Role::where('slug', 'hr-manager')->firstOrFail();
        $managerRole = Role::where('slug', 'manager')->firstOrFail();
        $employeeRole = Role::where('slug', 'employee')->firstOrFail();

        $this->superAdmin = $this->makeUser('super@rsorangetech.test', $superRole);
        $this->hrUser = $this->makeUser('hr@rsorangetech.test', $hrRole);
        $this->managerAUser = $this->makeUser('manager.a@rsorangetech.test', $managerRole);
        $this->managerBUser = $this->makeUser('manager.b@rsorangetech.test', $managerRole);
        $this->empAUser = $this->makeUser('emp.a@rsorangetech.test', $employeeRole);
        $this->empBUser = $this->makeUser('emp.b@rsorangetech.test', $employeeRole);

        $this->hrEmployee = $this->makeEmployee($this->hrUser, 'RS-EMP-9001', 'Priya', 'HR', $this->engDept->id, $this->leadDesig->id);
        $this->managerA = $this->makeEmployee($this->managerAUser, 'RS-EMP-9002', 'Arjun', 'ManagerA', $this->engDept->id, $this->leadDesig->id);
        $this->managerB = $this->makeEmployee($this->managerBUser, 'RS-EMP-9003', 'Vikram', 'ManagerB', $this->salesDept->id, $this->leadDesig->id);
        $this->empA = $this->makeEmployee($this->empAUser, 'RS-EMP-9004', 'Rohan', 'EmpA', $this->engDept->id, $this->devDesig->id, $this->managerA->id, 'probation');
        $this->empB = $this->makeEmployee($this->empBUser, 'RS-EMP-9005', 'Neha', 'EmpB', $this->salesDept->id, $this->devDesig->id, $this->managerB->id, 'active');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_hr_onboarding_probation_movements_and_resignation_exit_workflow(): void
    {
        // 1. Initialize onboarding checklist + add custom task + complete task
        $this->actingAs($this->hrUser)
            ->post(route('admin.hr.onboarding.init'), ['employee_id' => $this->empA->id])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'onboarding']));

        $this->assertSame(
            count(EmployeeOnboardingTask::DEFAULT_TASKS),
            EmployeeOnboardingTask::where('employee_id', $this->empA->id)->count()
        );

        $this->actingAs($this->hrUser)
            ->post(route('admin.hr.onboarding.tasks.store'), [
                'employee_id' => $this->empA->id,
                'title' => 'Configure GitHub 2FA',
                'category' => 'it_setup',
                'assigned_to' => $this->hrUser->id,
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'onboarding']));

        $customTask = EmployeeOnboardingTask::where('title', 'Configure GitHub 2FA')->firstOrFail();

        $this->actingAs($this->hrUser)
            ->patch(route('admin.hr.onboarding.tasks.update', $customTask), ['status' => 'completed'])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'onboarding']));

        $customTask->refresh();
        $this->assertSame('completed', $customTask->status);
        $this->assertSame($this->hrUser->id, $customTask->completed_by);

        // 2. Probation scheduling + confirmation updates employee status & sends notification
        $this->actingAs($this->hrUser)
            ->post(route('admin.hr.probation.store'), [
                'employee_id' => $this->empA->id,
                'probation_end_date' => now()->addMonth()->toDateString(),
                'reviewer_id' => $this->managerAUser->id,
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'probation']));

        $review = ProbationReview::where('employee_id', $this->empA->id)->firstOrFail();

        $this->actingAs($this->hrUser)
            ->patch(route('admin.hr.probation.decide', $review), [
                'outcome' => 'confirmed',
                'rating' => 5,
                'feedback' => 'Strong delivery during probation.',
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'probation']));

        $this->assertSame('active', $this->empA->fresh()->employment_status);
        $this->assertSame(1, $this->empAUser->fresh()->unreadNotifications()->count());

        // 3. Promotion & transfer updates department, designation, manager and logs history
        $this->actingAs($this->hrUser)
            ->post(route('admin.hr.movements.store'), [
                'employee_id' => $this->empA->id,
                'movement_type' => 'promotion_and_transfer',
                'effective_date' => now()->toDateString(),
                'to_department_id' => $this->salesDept->id,
                'to_designation_id' => $this->leadDesig->id,
                'to_manager_id' => $this->managerB->id,
                'reason' => 'Promoted to lead Sales Engineering',
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'movements']));

        $this->empA->refresh();
        $this->assertSame($this->salesDept->id, $this->empA->department_id);
        $this->assertSame($this->leadDesig->id, $this->empA->designation_id);
        $this->assertSame($this->managerB->id, $this->empA->reporting_manager_id);
        $this->assertDatabaseHas('employee_movements', [
            'employee_id' => $this->empA->id,
            'from_department_id' => $this->engDept->id,
            'to_department_id' => $this->salesDept->id,
        ]);

        // 4. Resignation & Exit workflow: submit -> manager notified -> HR accept -> exit completed
        $this->actingAs($this->empAUser)
            ->post(route('admin.hr.my-resignation.store'), [
                'resignation_date' => now()->toDateString(),
                'notice_period_days' => 30,
                'reason' => 'Pursuing higher studies.',
            ])
            ->assertRedirect(route('admin.hr.my-resignation'));

        $resignation = EmployeeResignation::where('employee_id', $this->empA->id)->firstOrFail();
        $this->assertSame('submitted', $resignation->status);
        $this->assertGreaterThanOrEqual(1, $this->managerBUser->fresh()->unreadNotifications()->count());

        $this->actingAs($this->hrUser)
            ->patch(route('admin.hr.resignations.process', $resignation), [
                'status' => 'accepted',
                'hr_remarks' => 'Notice period started.',
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'resignations']));

        $this->assertSame('notice_period', $this->empA->fresh()->employment_status);

        $this->actingAs($this->hrUser)
            ->patch(route('admin.hr.resignations.process', $resignation), [
                'status' => 'exit_completed',
                'asset_clearance_done' => 1,
                'knowledge_transfer_done' => 1,
                'fnf_clearance_done' => 1,
                'exit_interview_notes' => 'All assets returned.',
            ])
            ->assertRedirect(route('admin.hr.lifecycle', ['tab' => 'resignations']));

        $this->assertSame('resigned', $this->empA->fresh()->employment_status);
        $this->assertTrue((bool) $resignation->fresh()->asset_clearance_done);
        $this->assertTrue(AuditLog::where('action', 'resignation_exit_completed')->exists());
    }

    public function test_announcements_holidays_and_hr_configuration_rules(): void
    {
        // All-company announcement + Engineering-only announcement
        $this->actingAs($this->hrUser)
            ->post(route('admin.announcements.store'), [
                'title' => 'Quarterly All-Hands',
                'content' => 'Friday 4 PM.',
                'priority' => 'important',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.announcements'));

        $this->actingAs($this->hrUser)
            ->post(route('admin.announcements.store'), [
                'title' => 'Engineering Deploy Freeze',
                'content' => 'Production release cutoff.',
                'priority' => 'urgent',
                'target_department_id' => $this->engDept->id,
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.announcements'));

        // Engineering employee sees both; Sales employee sees only All-Hands
        $this->actingAs($this->empAUser)
            ->get(route('admin.announcements'))
            ->assertOk()
            ->assertSee('Quarterly All-Hands')
            ->assertSee('Engineering Deploy Freeze');

        $this->actingAs($this->empBUser)
            ->get(route('admin.announcements'))
            ->assertOk()
            ->assertSee('Quarterly All-Hands')
            ->assertDontSee('Engineering Deploy Freeze');

        // Employee cannot create or manage announcements
        $this->actingAs($this->empAUser)
            ->post(route('admin.announcements.store'), [
                'title' => 'Unauthorized',
                'content' => 'No',
                'priority' => 'normal',
            ])
            ->assertForbidden();

        // Holiday management
        $this->actingAs($this->hrUser)
            ->post(route('admin.holidays.store'), [
                'name' => 'Founders Day',
                'holiday_date' => '2026-09-15',
                'holiday_type' => 'company',
            ])
            ->assertRedirect(route('admin.holidays', ['year' => 2026]));

        $this->assertDatabaseHas('holidays', ['name' => 'Founders Day']);

        // HR Configuration rules update
        $this->actingAs($this->hrUser)
            ->put(route('admin.hr.settings.update'), [
                'work_start_time' => '10:00',
                'work_end_time' => '19:00',
                'grace_minutes' => 10,
                'half_day_hours' => 4,
                'full_day_hours' => 8,
                'weekly_off_days' => ['sunday'],
                'allow_wfh' => 0,
                'require_manager_approval_for_leave' => 1,
                'require_hr_approval_for_leave' => 1,
            ])
            ->assertRedirect(route('admin.hr.settings'));

        $config = HrConfiguration::current();
        $this->assertSame('10:00', $config->work_start_time);
        $this->assertFalse($config->allow_wfh);
        $this->assertSame(['sunday'], $config->weekly_off_days);

        // WFH check-in fails when allow_wfh = false
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.check-in'), ['work_mode' => 'wfh'])
            ->assertRedirect();

        $this->assertSame(0, AttendanceRecord::where('employee_id', $this->empA->id)->count());
    }

    public function test_attendance_checkin_checkout_lateness_half_day_wfh_corrections_and_reports(): void
    {
        // Configure standard 09:30 start, 15m grace, 4h half-day, WFH enabled
        HrConfiguration::current()->update([
            'work_start_time' => '09:30',
            'work_end_time' => '18:30',
            'grace_minutes' => 15,
            'half_day_hours' => 4.0,
            'full_day_hours' => 8.0,
            'allow_wfh' => true,
        ]);

        // Day 1 (Monday 2026-08-03): On-time WFH check-in at 09:40 -> check-out at 18:10 (510 mins = present)
        Carbon::setTestNow(Carbon::parse('2026-08-03 09:40:00'));
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.check-in'), ['work_mode' => 'wfh', 'notes' => 'Working remotely'])
            ->assertRedirect(route('admin.attendance.my'));

        Carbon::setTestNow(Carbon::parse('2026-08-03 18:10:00'));
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.check-out'))
            ->assertRedirect(route('admin.attendance.my'));

        $day1 = AttendanceRecord::where('employee_id', $this->empA->id)
            ->whereDate('attendance_date', '2026-08-03')
            ->firstOrFail();

        $this->assertSame('present', $day1->status);
        $this->assertSame('wfh', $day1->work_mode);
        $this->assertFalse($day1->is_late);
        $this->assertSame(510, $day1->worked_minutes);

        // Day 2 (Tuesday 2026-08-04): Late check-in at 10:05 (35m late) -> check-out after 2h (half_day)
        Carbon::setTestNow(Carbon::parse('2026-08-04 10:05:00'));
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.check-in'), ['work_mode' => 'office'])
            ->assertRedirect(route('admin.attendance.my'));

        $day2 = AttendanceRecord::where('employee_id', $this->empA->id)
            ->whereDate('attendance_date', '2026-08-04')
            ->firstOrFail();
        $this->assertSame('late', $day2->status);
        $this->assertTrue($day2->is_late);
        $this->assertSame(35, $day2->late_minutes);

        Carbon::setTestNow(Carbon::parse('2026-08-04 12:05:00'));
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.check-out'))
            ->assertRedirect(route('admin.attendance.my'));

        $this->assertSame('half_day', $day2->fresh()->status);
        $this->assertSame(120, $day2->fresh()->worked_minutes);

        // Day 3 (Wednesday 2026-08-05): Attendance correction request -> notifies managerA
        Carbon::setTestNow(Carbon::parse('2026-08-06 10:00:00'));
        $this->actingAs($this->empAUser)
            ->post(route('admin.attendance.corrections.store'), [
                'attendance_date' => '2026-08-05',
                'check_in_time' => '09:20',
                'check_out_time' => '18:20',
                'requested_work_mode' => 'office',
                'requested_status' => 'present',
                'reason' => 'Biometric terminal offline in morning.',
            ])
            ->assertRedirect(route('admin.attendance.my'));

        $correction = AttendanceCorrection::where('employee_id', $this->empA->id)->firstOrFail();
        $this->assertSame('pending', $correction->status);
        $this->assertGreaterThanOrEqual(1, $this->managerAUser->fresh()->unreadNotifications()->count());

        // Non-reporting Manager B gets 403 trying to review Emp A's correction!
        $this->actingAs($this->managerBUser)
            ->patch(route('admin.attendance.corrections.review', $correction), [
                'decision' => 'approved',
                'review_remarks' => 'Cross team attempt',
            ])
            ->assertForbidden();

        // Employee gets 403 accessing team attendance & reports
        $this->actingAs($this->empAUser)->get(route('admin.attendance.team'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.attendance.reports'))->assertForbidden();

        // Direct Reporting Manager A approves the correction -> creates AttendanceRecord & notifies Emp A
        $this->actingAs($this->managerAUser)
            ->patch(route('admin.attendance.corrections.review', $correction), [
                'decision' => 'approved',
                'review_remarks' => 'Verified with client call log.',
            ])
            ->assertRedirect();

        $this->assertSame('approved', $correction->fresh()->status);
        $day3 = AttendanceRecord::where('employee_id', $this->empA->id)
            ->whereDate('attendance_date', '2026-08-05')
            ->firstOrFail();
        $this->assertSame('present', $day3->status);
        $this->assertSame(540, $day3->worked_minutes);
        $this->assertGreaterThanOrEqual(1, $this->empAUser->fresh()->unreadNotifications()->count());

        // Monthly attendance summary & manager report scope (Manager A sees Emp A, not Emp B)
        $summary = app(AttendanceService::class)->monthlySummary($this->empA, 2026, 8);
        $this->assertSame(2, $summary['present_days']);
        $this->assertSame(1, $summary['half_days']);
        $this->assertSame(1, $summary['wfh_days']);
        $this->assertSame(1170, $summary['total_worked_minutes']);

        $this->actingAs($this->managerAUser)
            ->get(route('admin.attendance.reports', ['month' => '2026-08']))
            ->assertOk()
            ->assertSee('Rohan EmpA')
            ->assertDontSee('Neha EmpB');
    }

    public function test_leave_workflow_working_days_holiday_exclusion_two_tier_approvals_rejection_cancellation_and_isolation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-01 10:00:00'));

        // Configure Sat/Sun weekly off + create a Holiday on Monday 2026-09-07
        HrConfiguration::current()->update([
            'weekly_off_days' => ['saturday', 'sunday'],
            'require_manager_approval_for_leave' => true,
            'require_hr_approval_for_leave' => true,
        ]);

        Holiday::create([
            'name' => 'Ganesh Chaturthi / Special Holiday',
            'holiday_date' => '2026-09-07',
            'holiday_type' => 'company',
            'is_active' => true,
        ]);

        // Range Fri 2026-09-04 .. Tue 2026-09-08 spans Sat (5), Sun (6), Holiday Mon (7) -> only 2 working days (Fri 4, Tue 8)!
        $leaveService = app(LeaveService::class);
        $days = $leaveService->calculateWorkingDays(Carbon::parse('2026-09-04'), Carbon::parse('2026-09-08'));
        $this->assertSame(2.0, $days);

        // HR creates a custom leave type and allocates balance to Emp A
        $this->actingAs($this->hrUser)
            ->post(route('admin.leaves.types.store'), [
                'name' => 'Wellness Leave',
                'code' => 'WL',
                'annual_quota' => 5,
                'is_paid' => 1,
                'requires_approval' => 1,
                'allow_half_day' => 1,
            ])
            ->assertRedirect(route('admin.leaves.types'));

        $wlType = LeaveType::where('code', 'WL')->firstOrFail();

        $this->actingAs($this->hrUser)
            ->post(route('admin.leaves.allocations.store'), [
                'employee_id' => $this->empA->id,
                'leave_type_id' => $wlType->id,
                'year' => 2026,
                'allocated_days' => 5,
                'carried_forward_days' => 1,
            ])
            ->assertRedirect(route('admin.leaves.allocations', ['year' => 2026]));

        // Emp A applies for 2026-09-04..2026-09-08 (2 working days)
        $this->actingAs($this->empAUser)
            ->post(route('admin.leaves.apply'), [
                'leave_type_id' => $wlType->id,
                'start_date' => '2026-09-04',
                'end_date' => '2026-09-08',
                'reason' => 'Family travel over long weekend.',
            ])
            ->assertRedirect(route('admin.leaves.my'));

        $app1 = LeaveApplication::where('employee_id', $this->empA->id)->firstOrFail();
        $this->assertSame(2.0, (float) $app1->total_days);
        $this->assertSame('pending_manager', $app1->status);
        $this->assertGreaterThanOrEqual(1, $this->managerAUser->fresh()->unreadNotifications()->count());

        $balance = LeaveBalance::where('employee_id', $this->empA->id)
            ->where('leave_type_id', $wlType->id)
            ->where('year', 2026)
            ->firstOrFail();
        $this->assertSame(2.0, (float) $balance->pending_days);
        $this->assertSame(4.0, $balance->remainingDays());

        // Non-team Manager B gets 403 on Emp A's leave approval; Emp B gets 403 cancelling Emp A's leave
        $this->actingAs($this->managerBUser)
            ->patch(route('admin.leaves.manager', $app1), ['decision' => 'approved'])
            ->assertForbidden();

        $this->actingAs($this->empBUser)
            ->patch(route('admin.leaves.cancel', $app1))
            ->assertForbidden();

        // Manager A approves -> moves to pending_hr + notifies HR & Emp A
        $this->actingAs($this->managerAUser)
            ->patch(route('admin.leaves.manager', $app1), [
                'decision' => 'approved',
                'remarks' => 'Handover done.',
            ])
            ->assertRedirect();

        $this->assertSame('pending_hr', $app1->fresh()->status);
        $this->assertGreaterThanOrEqual(1, $this->hrUser->fresh()->unreadNotifications()->count());

        // Manager A cannot perform HR approval (403)
        $this->actingAs($this->managerAUser)
            ->patch(route('admin.leaves.hr', $app1), ['decision' => 'approved'])
            ->assertForbidden();

        // HR approves -> finalizes balance (used_days=2, pending_days=0) & creates on_leave attendance for working days only (Fri 4, Tue 8)
        $this->actingAs($this->hrUser)
            ->patch(route('admin.leaves.hr', $app1), [
                'decision' => 'approved',
                'remarks' => 'Approved by HR.',
            ])
            ->assertRedirect();

        $app1->refresh();
        $balance->refresh();
        $this->assertSame('approved', $app1->status);
        $this->assertSame(2.0, (float) $balance->used_days);
        $this->assertSame(0.0, (float) $balance->pending_days);
        $this->assertSame(4.0, $balance->remainingDays());

        $this->assertTrue(
            AttendanceRecord::where('employee_id', $this->empA->id)
                ->whereDate('attendance_date', '2026-09-04')
                ->where('status', 'on_leave')
                ->exists()
        );
        $this->assertTrue(
            AttendanceRecord::where('employee_id', $this->empA->id)
                ->whereDate('attendance_date', '2026-09-08')
                ->where('status', 'on_leave')
                ->exists()
        );
        // Weekly off / holiday dates should NOT be marked on_leave
        $this->assertFalse(
            AttendanceRecord::where('employee_id', $this->empA->id)
                ->whereDate('attendance_date', '2026-09-07')
                ->exists()
        );

        // Emp A applies for another leave -> Manager A rejects with reason -> pending balance released
        $this->actingAs($this->empAUser)
            ->post(route('admin.leaves.apply'), [
                'leave_type_id' => $wlType->id,
                'start_date' => '2026-09-10',
                'end_date' => '2026-09-10',
                'is_half_day' => 1,
                'half_day_session' => 'first_half',
                'reason' => 'Doctor checkup.',
            ])
            ->assertRedirect(route('admin.leaves.my'));

        $app2 = LeaveApplication::where('employee_id', $this->empA->id)->latest('id')->firstOrFail();
        $this->assertSame(0.5, (float) $app2->total_days);

        // Rejection without remarks fails cleanly without releasing/mutating status
        $this->actingAs($this->managerAUser)
            ->patch(route('admin.leaves.manager', $app2), ['decision' => 'rejected', 'remarks' => ''])
            ->assertRedirect();
        $this->assertSame('pending_manager', $app2->fresh()->status);

        // Rejection with reason updates status and releases 0.5 pending_days
        $this->actingAs($this->managerAUser)
            ->patch(route('admin.leaves.manager', $app2), [
                'decision' => 'rejected',
                'remarks' => 'Critical release scheduled on Sept 10.',
            ])
            ->assertRedirect();

        $app2->refresh();
        $balance->refresh();
        $this->assertSame('rejected', $app2->status);
        $this->assertSame('Critical release scheduled on Sept 10.', $app2->rejection_reason);
        $this->assertSame(0.0, (float) $balance->pending_days);

        // Emp A cancels the earlier approved leave app1 -> restores 2.0 days & removes on_leave attendance
        $this->actingAs($this->empAUser)
            ->patch(route('admin.leaves.cancel', $app1), [
                'cancellation_reason' => 'Plans postponed.',
            ])
            ->assertRedirect();

        $this->assertSame('cancelled', $app1->fresh()->status);
        $this->assertSame(0.0, (float) $balance->fresh()->used_days);
        $this->assertSame(6.0, $balance->fresh()->remainingDays());
        $this->assertFalse(
            AttendanceRecord::where('employee_id', $this->empA->id)
                ->whereDate('attendance_date', '2026-09-04')
                ->where('status', 'on_leave')
                ->exists()
        );

        // Notification read endpoints work cleanly
        $this->actingAs($this->empAUser)
            ->get(route('admin.notifications'))
            ->assertOk();
        $this->actingAs($this->empAUser)
            ->post(route('admin.notifications.read-all'))
            ->assertRedirect();
        $this->assertSame(0, $this->empAUser->fresh()->unreadNotifications()->count());
    }

    public function test_all_phase3_and_4_blade_pages_render_without_errors(): void
    {
        $this->actingAs($this->hrUser)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->empAUser)->get(route('admin.dashboard'))->assertOk();

        foreach (['onboarding', 'probation', 'movements', 'resignations'] as $tab) {
            $this->actingAs($this->hrUser)->get(route('admin.hr.lifecycle', ['tab' => $tab]))->assertOk();
        }

        $this->actingAs($this->empAUser)->get(route('admin.hr.my-resignation'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.hr.settings'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.announcements'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.announcements.create'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.holidays'))->assertOk();
        $this->actingAs($this->empAUser)->get(route('admin.notifications'))->assertOk();

        $this->actingAs($this->empAUser)->get(route('admin.attendance.my'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.attendance.team'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.attendance.reports'))->assertOk();

        $this->actingAs($this->empAUser)->get(route('admin.leaves.my'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.leaves.approvals'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.leaves.types'))->assertOk();
        $this->actingAs($this->hrUser)->get(route('admin.leaves.allocations'))->assertOk();

        // Authorization check on HR-only configuration / admin routes
        $this->actingAs($this->empAUser)->get(route('admin.hr.lifecycle'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.hr.settings'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.leaves.types'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.leaves.allocations'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.leaves.approvals'))->assertForbidden();
    }

    private function makeUser(string $email, Role $role): User
    {
        return User::create([
            'name' => strstr($email, '@', true),
            'email' => $email,
            'password' => Hash::make('Password@123'),
            'role' => $role->slug === 'employee' ? 'user' : 'admin',
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }

    private function makeEmployee(
        User $user,
        string $code,
        string $firstName,
        string $lastName,
        int $departmentId,
        int $designationId,
        ?int $managerId = null,
        string $status = 'active'
    ): Employee {
        return Employee::create([
            'employee_code' => $code,
            'user_id' => $user->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'joining_date' => '2026-01-01',
            'department_id' => $departmentId,
            'designation_id' => $designationId,
            'reporting_manager_id' => $managerId,
            'employment_type' => 'full_time',
            'employment_status' => $status,
        ]);
    }
}
