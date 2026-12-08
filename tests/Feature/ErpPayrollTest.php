<?php

namespace Tests\Feature;

use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveType;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Models\Payroll\PayrollConfiguration;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Payroll\SalaryAdvance;
use App\Models\Payroll\SalaryStructure;
use App\Models\Security\AuditLog;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Payroll\PayrollAccountingService;
use App\Services\Payroll\PayrollRunService;
use Carbon\Carbon;
use Database\Seeders\LeaveTypeSeeder;
use Database\Seeders\PayrollConfigurationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Tests\TestCase;

class ErpPayrollTest extends TestCase
{
    use RefreshDatabase;

    private User $hrUser;

    private User $financeUser;

    private User $empAUser;

    private Employee $empA;

    private User $empBUser;

    private Employee $empB;

    private Department $engDept;

    private Designation $devDesig;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(LeaveTypeSeeder::class);
        $this->seed(PayrollConfigurationSeeder::class);

        $this->engDept = Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
            'is_active' => true,
        ]);

        $this->devDesig = Designation::create([
            'department_id' => $this->engDept->id,
            'name' => 'Software Engineer',
            'code' => 'SWE',
            'level' => 2,
            'is_active' => true,
        ]);

        $hrRole = Role::where('slug', 'hr-manager')->firstOrFail();
        $financeRole = Role::where('slug', 'finance-manager')->firstOrFail();
        $empRole = Role::where('slug', 'employee')->firstOrFail();

        $this->hrUser = $this->makeUser('hr.payroll@rsorangetech.test', $hrRole);
        $this->financeUser = $this->makeUser('finance.payroll@rsorangetech.test', $financeRole);
        $this->empAUser = $this->makeUser('emp.a.payroll@rsorangetech.test', $empRole);
        $this->empBUser = $this->makeUser('emp.b.payroll@rsorangetech.test', $empRole);

        $this->empA = $this->makeEmployee($this->empAUser, 'RS-EMP-8001', 'Aarav', 'Sharma', 'HDFC0001234', 'ABCDE1234F', '100900800100');
        $this->empB = $this->makeEmployee($this->empBUser, 'RS-EMP-8002', 'Kiran', 'Verma', 'ICIC0005678', 'FGHIJ5678K', '100900800200');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_salary_structure_revisions_preserve_history_and_resolve_by_effective_date(): void
    {
        // Revision #1 effective from 2026-06-01 (Gross: 30,000)
        $this->actingAs($this->hrUser)
            ->post(route('admin.payroll.structures.store'), [
                'employee_id' => $this->empA->id,
                'structure_name' => 'Initial Joining CTC',
                'effective_from' => '2026-06-01',
                'basic_salary' => 15000,
                'hra' => 6000,
                'conveyance_allowance' => 2000,
                'medical_allowance' => 1500,
                'special_allowance' => 5500,
                'pf_applicable' => 1,
                'esi_applicable' => 0,
                'pt_applicable' => 1,
                'tds_applicable' => 1,
            ])
            ->assertRedirect(route('admin.payroll.structures', ['employee_id' => $this->empA->id]));

        // Revision #2 effective from 2026-08-01 (Gross: 80,000 + Custom Allowance 2,000 = 82,000)
        $this->actingAs($this->hrUser)
            ->post(route('admin.payroll.structures.store'), [
                'employee_id' => $this->empA->id,
                'structure_name' => 'Annual Appraisal Revision',
                'effective_from' => '2026-08-01',
                'basic_salary' => 40000,
                'hra' => 20000,
                'conveyance_allowance' => 5000,
                'medical_allowance' => 2500,
                'special_allowance' => 12500,
                'custom_allowance_names' => ['Broadband Reimbursement'],
                'custom_allowance_amounts' => [2000],
                'custom_deduction_names' => ['Meal Coupon'],
                'custom_deduction_amounts' => [500],
                'pf_applicable' => 1,
                'esi_applicable' => 1,
                'pt_applicable' => 1,
                'tds_applicable' => 1,
            ])
            ->assertRedirect(route('admin.payroll.structures', ['employee_id' => $this->empA->id]));

        $rev1 = SalaryStructure::where('employee_id', $this->empA->id)->where('revision_number', 1)->firstOrFail();
        $rev2 = SalaryStructure::where('employee_id', $this->empA->id)->where('revision_number', 2)->firstOrFail();

        $this->assertFalse($rev1->is_current);
        $this->assertSame('2026-07-31', $rev1->effective_to?->toDateString());
        $this->assertTrue($rev2->is_current);
        $this->assertNull($rev2->effective_to);
        $this->assertSame(82000.0, (float) $rev2->gross_monthly_salary);
        $this->assertSame(82000.0, (float) $this->empA->fresh()->salary_monthly);

        // Generating July 2026 payroll resolves Revision #1 (Gross 30,000), not #2!
        Carbon::setTestNow(Carbon::parse('2026-07-01 10:00:00'));
        $this->actingAs($this->hrUser)
            ->post(route('admin.payroll.store'), [
                'year' => 2026,
                'month' => 7,
                'calculate_immediately' => 1,
            ])
            ->assertRedirect();

        $julyItem = PayrollItem::where('employee_id', $this->empA->id)
            ->where('year', 2026)
            ->where('month', 7)
            ->firstOrFail();

        $this->assertSame($rev1->id, $julyItem->salary_structure_id);
        $this->assertSame(15000.0, (float) $julyItem->basic_salary);
        $this->assertSame(30000.0, (float) $julyItem->gross_earnings);
    }

    public function test_attendance_leave_bonuses_advances_and_configurable_indian_statutory_calculations(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-01 09:00:00'));

        HrConfiguration::current()->update([
            'weekly_off_days' => ['saturday', 'sunday'],
        ]);

        // Emp A: Higher earner (Gross 60,000/mo, Basic 30,000 -> PF capped at 15,000 ceiling, ESI exempt > 21,000, PT 200, TDS > 0)
        $this->actingAs($this->hrUser)->post(route('admin.payroll.structures.store'), [
            'employee_id' => $this->empA->id,
            'structure_name' => 'Senior Grade',
            'effective_from' => '2026-10-01',
            'basic_salary' => 30000,
            'hra' => 15000,
            'conveyance_allowance' => 3000,
            'medical_allowance' => 2000,
            'special_allowance' => 10000,
            'pf_applicable' => 1,
            'esi_applicable' => 1,
            'pt_applicable' => 1,
            'tds_applicable' => 1,
        ]);

        // Emp B: ESI eligible (Gross 18,000/mo -> Basic 10,000 -> PF 12% of 10,000 = 1200, ESI 0.75% of 18000 = 135, PT = 150)
        $this->actingAs($this->hrUser)->post(route('admin.payroll.structures.store'), [
            'employee_id' => $this->empB->id,
            'structure_name' => 'Junior Grade',
            'effective_from' => '2026-10-01',
            'basic_salary' => 10000,
            'hra' => 4000,
            'conveyance_allowance' => 1500,
            'medical_allowance' => 1000,
            'special_allowance' => 1500,
            'pf_applicable' => 1,
            'esi_applicable' => 1,
            'pt_applicable' => 1,
            'tds_applicable' => 1,
        ]);

        // Leave & Attendance for Emp A in October 2026 (31 calendar days):
        // - 2026-10-05: 1 Paid Leave (CL) -> 0 LOP
        // - 2026-10-06..2026-10-07: 2 Unpaid LWP days -> 2.0 LOP
        // - 2026-10-08: Explicit 'absent' AttendanceRecord -> 1.0 LOP
        // Total LOP days = 3.0 -> Payable days = 28.0 / 31.0
        $clType = LeaveType::where('code', 'CL')->firstOrFail();
        $lwpType = LeaveType::where('code', 'LWP')->firstOrFail();

        LeaveApplication::create([
            'employee_id' => $this->empA->id,
            'leave_type_id' => $clType->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-05',
            'total_days' => 1.0,
            'reason' => 'Personal work',
            'status' => 'approved',
        ]);

        LeaveApplication::create([
            'employee_id' => $this->empA->id,
            'leave_type_id' => $lwpType->id,
            'start_date' => '2026-10-06',
            'end_date' => '2026-10-07',
            'total_days' => 2.0,
            'reason' => 'Unpaid leave',
            'status' => 'approved',
        ]);

        AttendanceRecord::create([
            'employee_id' => $this->empA->id,
            'attendance_date' => '2026-10-08',
            'work_mode' => 'office',
            'status' => 'absent',
        ]);

        // Bonus + Performance Incentive + Deduction for Emp A in Oct 2026
        $this->actingAs($this->hrUser)->post(route('admin.payroll.adjustments.store'), [
            'employee_id' => $this->empA->id,
            'year' => 2026,
            'month' => 10,
            'adjustment_type' => 'earning',
            'category' => 'bonus',
            'title' => 'Festival Bonus',
            'amount' => 5000,
            'is_taxable' => 1,
        ])->assertRedirect();

        $this->actingAs($this->hrUser)->post(route('admin.payroll.adjustments.store'), [
            'employee_id' => $this->empA->id,
            'year' => 2026,
            'month' => 10,
            'adjustment_type' => 'deduction',
            'category' => 'deduction',
            'title' => 'Canteen Recovery',
            'amount' => 400,
        ])->assertRedirect();

        // Salary Advance for Emp A: 10,000 principal, 2,500 monthly EMI starting Oct 2026
        $this->actingAs($this->hrUser)->post(route('admin.payroll.advances.store'), [
            'employee_id' => $this->empA->id,
            'principal_amount' => 10000,
            'monthly_installment' => 2500,
            'issued_date' => '2026-10-01',
            'recovery_start_year' => 2026,
            'recovery_start_month' => 10,
            'reason' => 'Laptop emergency purchase',
            'auto_approve' => 1,
        ])->assertRedirect();

        $advance = SalaryAdvance::where('employee_id', $this->empA->id)->firstOrFail();

        // Update configurable statutory settings via UI (verify zero hardcoding!)
        $this->actingAs($this->hrUser)->put(route('admin.payroll.settings.update'), [
            'company_state' => 'Uttar Pradesh',
            'proration_basis' => 'calendar_days',
            'pf_enabled' => 1,
            'pf_employee_rate' => 12.0,
            'pf_employer_rate' => 12.0,
            'pf_wage_ceiling' => 15000.0,
            'pf_cap_at_ceiling' => 1,
            'esi_enabled' => 1,
            'esi_employee_rate' => 0.75,
            'esi_employer_rate' => 3.25,
            'esi_gross_ceiling' => 21000.0,
            'pt_enabled' => 1,
            'pt_slabs_json' => json_encode([
                ['min_gross' => 0, 'max_gross' => 15000, 'tax_amount' => 0],
                ['min_gross' => 15000.01, 'max_gross' => 25000, 'tax_amount' => 150],
                ['min_gross' => 25000.01, 'max_gross' => null, 'tax_amount' => 200],
            ]),
            'tds_enabled' => 1,
            'tds_standard_deduction' => 75000,
            'tds_cess_rate' => 4,
            'tds_slabs_json' => json_encode([
                ['min_annual' => 0, 'max_annual' => 300000, 'rate_percent' => 0],
                ['min_annual' => 300000, 'max_annual' => 700000, 'rate_percent' => 5],
                ['min_annual' => 700000, 'max_annual' => 1000000, 'rate_percent' => 10],
                ['min_annual' => 1000000, 'max_annual' => null, 'rate_percent' => 20],
            ]),
            'lwf_enabled' => 0,
            'lwf_employee_amount' => 0,
            'lwf_employer_amount' => 0,
            'salary_expense_account_code' => '5100',
            'salary_expense_account_name' => 'Salaries & Wages Expense',
            'salary_payable_account_code' => '2100',
            'salary_payable_account_name' => 'Net Salary Payable',
            'statutory_payable_account_code' => '2200',
            'statutory_payable_account_name' => 'Statutory Dues Payable',
            'advance_asset_account_code' => '1300',
            'advance_asset_account_name' => 'Employee Salary Advances',
        ])->assertRedirect(route('admin.payroll.settings'));

        // Step 1 & 2: Create & Calculate Oct 2026 payroll (Draft -> Calculated)
        $this->actingAs($this->hrUser)->post(route('admin.payroll.store'), [
            'year' => 2026,
            'month' => 10,
            'calculate_immediately' => 1,
        ])->assertRedirect();

        $run = PayrollRun::where('year', 2026)->where('month', 10)->firstOrFail();
        $this->assertSame(PayrollRun::STATUS_CALCULATED, $run->status);
        $this->assertSame(2, $run->employee_count);

        // Recalculating while Calculated must NOT prematurely deduct or double-deduct advance balance!
        $this->actingAs($this->hrUser)->post(route('admin.payroll.calculate', $run))->assertRedirect();
        $this->assertSame(10000.0, (float) $advance->fresh()->remaining_amount);

        $itemA = PayrollItem::where('payroll_run_id', $run->id)->where('employee_id', $this->empA->id)->firstOrFail();
        $itemB = PayrollItem::where('payroll_run_id', $run->id)->where('employee_id', $this->empB->id)->firstOrFail();

        // Check Emp A prorated attendance, LOP, bonus, statutory, advance & trace
        $this->assertSame(31.0, (float) $itemA->calendar_days);
        $this->assertSame(1.0, (float) $itemA->paid_leave_days);
        $this->assertSame(2.0, (float) $itemA->unpaid_leave_days);
        $this->assertSame(1.0, (float) $itemA->absent_days);
        $this->assertSame(3.0, (float) $itemA->lop_days);
        $this->assertSame(28.0, (float) $itemA->payable_days);

        $expectedFactor = 28.0 / 31.0;
        $expectedBasicA = round(30000 * $expectedFactor, 2);
        $expectedHraA = round(15000 * $expectedFactor, 2);
        $expectedAllowA = round(15000 * $expectedFactor, 2);
        $expectedGrossA = round($expectedBasicA + $expectedHraA + $expectedAllowA + 5000, 2);

        $this->assertSame($expectedBasicA, (float) $itemA->basic_salary);
        $this->assertSame($expectedGrossA, (float) $itemA->gross_earnings);
        $this->assertSame(1800.0, (float) $itemA->pf_employee); // 12% of capped 15,000
        $this->assertSame(0.0, (float) $itemA->esi_employee);    // > 21,000 ceiling
        $this->assertSame(200.0, (float) $itemA->professional_tax);
        $this->assertGreaterThan(0.0, (float) $itemA->tds_amount);
        $this->assertSame(2500.0, (float) $itemA->advance_deduction);
        $this->assertSame(400.0, (float) $itemA->other_deductions);
        $this->assertIsArray($itemA->calculation_trace);
        $this->assertArrayHasKey('net_formula', $itemA->calculation_trace);

        // Check Emp B statutory deductions (12% of 10,000 = 1,200 PF; 0.75% of 18,000 = 135 ESI; PT 150; TDS 0)
        $this->assertSame(1200.0, (float) $itemB->pf_employee);
        $this->assertSame(135.0, (float) $itemB->esi_employee);
        $this->assertSame(150.0, (float) $itemB->professional_tax);
        $this->assertSame(0.0, (float) $itemB->tds_amount);

        // Prevent duplicate payroll for same employee & period even in a second run!
        $secondRun = app(PayrollRunService::class)->createRun(2026, 10, $this->hrUser);
        $this->expectException(InvalidArgumentException::class);
        app(PayrollRunService::class)->calculateRun($secondRun, $this->hrUser, [$this->empA->id]);
    }

    public function test_full_workflow_non_auto_paid_pdf_payslip_accounting_posting_and_rbac_isolation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-01 10:00:00'));

        $this->actingAs($this->hrUser)->post(route('admin.payroll.structures.store'), [
            'employee_id' => $this->empA->id,
            'structure_name' => 'Standard',
            'effective_from' => '2026-11-01',
            'basic_salary' => 25000,
            'hra' => 10000,
            'conveyance_allowance' => 2000,
            'medical_allowance' => 1500,
            'special_allowance' => 1500,
        ])->assertRedirect();

        $this->actingAs($this->hrUser)->post(route('admin.payroll.advances.store'), [
            'employee_id' => $this->empA->id,
            'principal_amount' => 6000,
            'monthly_installment' => 3000,
            'issued_date' => '2026-11-01',
            'recovery_start_year' => 2026,
            'recovery_start_month' => 11,
            'reason' => 'Medical advance',
            'auto_approve' => 1,
        ])->assertRedirect();

        $advance = SalaryAdvance::where('employee_id', $this->empA->id)->firstOrFail();

        $this->actingAs($this->hrUser)->post(route('admin.payroll.store'), [
            'year' => 2026,
            'month' => 11,
            'calculate_immediately' => 1,
        ])->assertRedirect();

        $run = PayrollRun::where('year', 2026)->where('month', 11)->firstOrFail();
        $itemA = PayrollItem::where('payroll_run_id', $run->id)->where('employee_id', $this->empA->id)->firstOrFail();

        // Workflow & RBAC guards before approval:
        // Employee cannot view unapproved own payslip yet OR other payroll admin pages
        $this->actingAs($this->empAUser)->get(route('admin.payroll.payslip.download', $itemA))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.payroll.index'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.payroll.structures'))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.payroll.settings'))->assertForbidden();

        // Cannot approve before Review; HR cannot approve/pay/post accounting (403)
        $this->actingAs($this->hrUser)->patch(route('admin.payroll.approve', $run))->assertForbidden();
        $this->actingAs($this->financeUser)->patch(route('admin.payroll.approve', $run))->assertRedirect();
        $this->assertSame(PayrollRun::STATUS_CALCULATED, $run->fresh()->status);

        // Cannot post accounting on non-approved run
        $this->actingAs($this->financeUser)->post(route('admin.payroll.post-accounting', $run))->assertRedirect();
        $this->assertFalse((bool) $run->fresh()->accounting_posted);

        // Step 3: HR marks Reviewed -> notifies Finance approvers
        $this->actingAs($this->hrUser)->patch(route('admin.payroll.review', $run), [
            'review_notes' => 'Attendance and LOP verified.',
        ])->assertRedirect(route('admin.payroll.show', $run));

        $this->assertSame(PayrollRun::STATUS_REVIEWED, $run->fresh()->status);
        $this->assertGreaterThanOrEqual(1, $this->financeUser->fresh()->unreadNotifications()->count());

        // Step 4: Finance approves -> commits Advance recovery cleanly, notifies Emp A, and does NOT auto-mark Paid!
        $this->actingAs($this->financeUser)->patch(route('admin.payroll.approve', $run), [
            'approval_notes' => 'Approved for Nov payout.',
        ])->assertRedirect(route('admin.payroll.show', $run));

        $run->refresh();
        $itemA->refresh();
        $advance->refresh();

        $this->assertSame(PayrollRun::STATUS_APPROVED, $run->status);
        $this->assertSame('unpaid', $itemA->payment_status); // Never auto-marked paid!
        $this->assertSame(0.0, (float) $itemA->paid_amount);
        $this->assertSame(3000.0, (float) $advance->recovered_amount);
        $this->assertSame(3000.0, (float) $advance->remaining_amount);
        $this->assertSame('recovering', $advance->status);
        $this->assertGreaterThanOrEqual(1, $this->empAUser->fresh()->unreadNotifications()->count());

        // Employee A can now view My Payslips and download PDF payslip; Employee B STILL receives 403 for Emp A's payslip!
        $this->actingAs($this->empAUser)->get(route('admin.payroll.my-payslips'))->assertOk()->assertSee($itemA->payslip_number);
        $this->actingAs($this->empBUser)->get(route('admin.payroll.payslip.download', $itemA))->assertForbidden();

        $pdfResponse = $this->actingAs($this->empAUser)->get(route('admin.payroll.payslip.download', $itemA));
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-1.4', $pdfResponse->getContent());

        // HTML print payslip view also renders cleanly
        $this->actingAs($this->empAUser)
            ->get(route('admin.payroll.payslip.download', ['item' => $itemA, 'format' => 'html']))
            ->assertOk()
            ->assertSee($itemA->payslip_number);

        // Controlled posting to Accounting (balanced Debit == Credit, blocked from duplicate posting)
        $this->actingAs($this->hrUser)->post(route('admin.payroll.post-accounting', $run))->assertForbidden();

        $this->actingAs($this->financeUser)->post(route('admin.payroll.post-accounting', $run))
            ->assertRedirect(route('admin.payroll.show', $run));

        $run->refresh();
        $this->assertTrue((bool) $run->accounting_posted);
        $entry = PayrollAccountingEntry::findOrFail($run->accounting_entry_id);
        $this->assertSame((float) $entry->total_debit, (float) $entry->total_credit);
        $this->assertGreaterThan(0.0, (float) $entry->total_debit);

        // Duplicate accounting posting must be blocked
        $this->actingAs($this->financeUser)->post(route('admin.payroll.post-accounting', $run))
            ->assertRedirect();
        $this->assertSame(1, PayrollAccountingEntry::where('source_id', $run->id)->count());

        // Step 5: Explicit salary payment tracking transitions item & run to Paid
        $this->actingAs($this->financeUser)->post(route('admin.payroll.items.pay', $itemA), [
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'UTR-20261130-001',
            'paid_at' => '2026-11-30',
        ])->assertRedirect();

        $itemA->refresh();
        $run->refresh();
        $this->assertSame('paid', $itemA->payment_status);
        $this->assertSame('UTR-20261130-001', $itemA->payment_reference);
        $this->assertSame((float) $itemA->net_salary, (float) $itemA->paid_amount);
        $this->assertSame(PayrollRun::STATUS_PAID, $run->status);

        // Verify audit trail and all remaining admin payroll views render cleanly
        $this->assertTrue(AuditLog::where('action', 'payroll_run_approved')->exists());
        $this->assertTrue(AuditLog::where('action', 'payroll_salary_paid')->exists());
        $this->assertTrue(AuditLog::where('action', 'payroll_accounting_posted')->exists());

        $this->actingAs($this->financeUser)->get(route('admin.payroll.index'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.show', $run))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.structures'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.adjustments'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.advances'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.accounting'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.payroll.settings'))->assertOk();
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
        string $ifsc,
        string $pan,
        string $uan
    ): Employee {
        return Employee::create([
            'employee_code' => $code,
            'user_id' => $user->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'joining_date' => '2026-01-01',
            'department_id' => $this->engDept->id,
            'designation_id' => $this->devDesig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
            'bank_name' => 'HDFC Bank',
            'bank_account_holder' => $firstName.' '.$lastName,
            'bank_account_number' => '50100012345678',
            'bank_ifsc' => $ifsc,
            'pan_number' => $pan,
            'uan_number' => $uan,
        ]);
    }
}
