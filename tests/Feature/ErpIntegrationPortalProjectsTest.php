<?php

namespace Tests\Feature;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Hr\Announcement;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeDocument;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveType;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\InvoiceRefund;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Projects\ErpProject;
use App\Models\Projects\ErpTask;
use App\Models\Security\Role;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\FinanceSeeder;
use Database\Seeders\LeaveTypeSeeder;
use Database\Seeders\PayrollConfigurationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ErpIntegrationPortalProjectsTest extends TestCase
{
    use RefreshDatabase;

    private User $financeAdmin;

    private User $managerUser;

    private Employee $managerEmp;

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
        $this->seed(FinanceSeeder::class);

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

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $managerRole = Role::where('slug', 'manager')->firstOrFail();
        $empRole = Role::where('slug', 'employee')->firstOrFail();

        $this->financeAdmin = $this->makeUser('admin.erp@rsorangetech.test', $superRole, 'administrator');
        $this->managerUser = $this->makeUser('pm@rsorangetech.test', $managerRole, 'admin');
        $this->empAUser = $this->makeUser('emp.portal.a@rsorangetech.test', $empRole, 'user');
        $this->empBUser = $this->makeUser('emp.portal.b@rsorangetech.test', $empRole, 'user');

        $this->managerEmp = $this->makeEmployee($this->managerUser, 'RS-EMP-7000', 'Meera', 'PM');
        $this->empA = $this->makeEmployee($this->empAUser, 'RS-EMP-7001', 'Kabir', 'DevA', $this->managerEmp->id);
        $this->empB = $this->makeEmployee($this->empBUser, 'RS-EMP-7002', 'Sneha', 'DevB', $this->managerEmp->id);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_existing_invoice_lifecycle_connects_to_accounting_with_partial_payments_duplicate_guard_cancellation_and_refunds(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-05 11:00:00'));

        // 1. Create SENT invoice via existing invoice endpoint -> accrues AR + Revenue + GST Output
        $this->actingAs($this->financeAdmin)->post(route('admin.invoices.store'), [
            'invoice_number' => 'INV-2026-8801',
            'status' => 'SENT',
            'customer_name' => 'Apex Logistics',
            'invoice_date' => '2026-12-01',
            'due_date' => '2026-12-10',
            'currency' => 'INR',
            'gst_rate' => 18,
            'tds_required' => '0',
            'advance_received' => 0,
            'payments_submitted' => '1',
            'items' => [
                [
                    'description' => 'ERP Custom Integration',
                    'service_type' => 'Service',
                    'quantity' => 1,
                    'unit_price' => 10000,
                ],
            ],
        ])->assertRedirect(route('admin.invoices'));

        $invoice = Invoice::where('invoice_number', 'INV-2026-8801')->firstOrFail();
        $this->assertSame(11800.0, (float) $invoice->total_amount);
        $this->assertSame(11800.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(10000.0, FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail()->balance());
        $this->assertSame(1800.0, FinanceAccount::where('code', FinanceAccount::CODE_GST_OUTPUT)->firstOrFail()->balance());

        // 2. Record partial payment (5,000) -> updates balance_due (6,800), posts Bank Dr / AR Cr
        $this->actingAs($this->financeAdmin)->post(route('admin.invoices.payments.store', $invoice), [
            'payment_date' => '2026-12-03',
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'UTR-PART-01',
            'amount' => 5000,
            'notes' => 'Part payment 1',
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertSame(5000.0, (float) $invoice->paid_amount);
        $this->assertSame(6800.0, (float) $invoice->balance_due);
        $this->assertSame('SENT', $invoice->status);
        $this->assertSame(6800.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(5000.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());

        // Duplicate payment with same reference_number is prevented!
        $this->actingAs($this->financeAdmin)->post(route('admin.invoices.payments.store', $invoice), [
            'payment_date' => '2026-12-03',
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'UTR-PART-01',
            'amount' => 5000,
        ])->assertRedirect();
        $this->assertSame(1, $invoice->payments()->count());
        $this->assertSame(1, FinanceIncome::where('invoice_id', $invoice->id)->count());

        // 3. Final settlement payment (6,800) -> marks PAID, AR becomes 0
        $this->actingAs($this->financeAdmin)->post(route('admin.invoices.payments.store', $invoice), [
            'payment_date' => '2026-12-04',
            'payment_method' => 'UPI',
            'reference_number' => 'UTR-FINAL-02',
            'amount' => 6800,
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertSame('PAID', $invoice->status);
        $this->assertSame(0.0, (float) $invoice->balance_due);
        $this->assertSame(0.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(11800.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());

        // 4. Delete second payment -> reverses its GL journal & reverts invoice to SENT with balance 6,800
        $secondPayment = InvoicePayment::where('reference_number', 'UTR-FINAL-02')->firstOrFail();
        $this->actingAs($this->financeAdmin)
            ->delete(route('admin.invoices.payments.destroy', [$invoice, $secondPayment]))
            ->assertRedirect();

        $invoice->refresh();
        $this->assertSame('SENT', $invoice->status);
        $this->assertSame(6800.0, (float) $invoice->balance_due);
        $this->assertSame(6800.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(5000.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());

        // 5. Cancel invoice -> reverses original accrual entry; then issue Refund of 5,000 -> all balances net cleanly to ZERO!
        $this->actingAs($this->financeAdmin)->patch(route('admin.invoices.status', $invoice), [
            'status' => 'CANCELLED',
        ])->assertRedirect();

        $accrualEntry = JournalEntry::where('reference_type', 'invoice')
            ->where('reference_id', $invoice->id)
            ->where('entry_type', 'invoice')
            ->firstOrFail();
        $this->assertSame('reversed', $accrualEntry->status);

        $this->actingAs($this->financeAdmin)->post(route('admin.invoices.refund', $invoice), [
            'refund_date' => '2026-12-05',
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'REF-8801',
            'amount' => 5000,
            'reason' => 'Project cancelled by mutual agreement',
        ])->assertRedirect();

        $this->assertDatabaseHas('invoice_refunds', [
            'invoice_id' => $invoice->id,
            'amount' => 5000,
        ]);
        $this->assertSame(0.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(0.0, FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail()->balance());
        $this->assertSame(0.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());
    }

    public function test_employee_portal_projects_tasks_comments_progress_and_strict_isolation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 09:30:00'));
        Storage::fake('local');

        // 1. Seed document, payslip, announcement & project/task for Emp A (and isolated items for Emp B)
        Storage::disk('local')->put('employee-documents/emp-a-id.pdf', 'dummy-id-doc');
        Storage::disk('local')->put('employee-documents/emp-b-secret.pdf', 'emp-b-secret');

        $docA = EmployeeDocument::create([
            'employee_id' => $this->empA->id,
            'title' => 'PAN Card Verification',
            'document_type' => 'id_proof',
            'file_path' => 'employee-documents/emp-a-id.pdf',
            'original_filename' => 'emp-a-id.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 128,
            'is_verified' => true,
        ]);

        $docB = EmployeeDocument::create([
            'employee_id' => $this->empB->id,
            'title' => 'Confidential Salary Offer B',
            'document_type' => 'offer_letter',
            'file_path' => 'employee-documents/emp-b-secret.pdf',
            'original_filename' => 'emp-b-secret.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 128,
            'is_verified' => true,
        ]);

        $run = PayrollRun::create([
            'run_code' => 'PAY-2026-11',
            'year' => 2026,
            'month' => 11,
            'pay_period_start' => '2026-11-01',
            'pay_period_end' => '2026-11-30',
            'status' => PayrollRun::STATUS_APPROVED,
            'employee_count' => 2,
            'total_net_pay' => 80000,
        ]);

        $slipA = PayrollItem::create([
            'payroll_run_id' => $run->id,
            'employee_id' => $this->empA->id,
            'year' => 2026,
            'month' => 11,
            'payslip_number' => 'SLIP-202611-A',
            'basic_salary' => 25000,
            'gross_earnings' => 42000,
            'net_salary' => 40000,
            'salary_structure_snapshot' => [],
            'attendance_summary' => [],
            'calculation_trace' => [],
            'statutory_breakdown' => [],
        ]);

        $slipB = PayrollItem::create([
            'payroll_run_id' => $run->id,
            'employee_id' => $this->empB->id,
            'year' => 2026,
            'month' => 11,
            'payslip_number' => 'SLIP-202611-B',
            'basic_salary' => 25000,
            'gross_earnings' => 42000,
            'net_salary' => 40000,
            'salary_structure_snapshot' => [],
            'attendance_summary' => [],
            'calculation_trace' => [],
            'statutory_breakdown' => [],
        ]);

        Announcement::create([
            'title' => 'Year-End Townhall',
            'content' => 'Join Friday at 5 PM.',
            'priority' => 'important',
            'is_published' => true,
            'created_by' => $this->financeAdmin->id,
        ]);

        // 2. Project Manager creates Project, assigns Emp A, adds 2 tasks (T1 -> Emp A, T2 -> Emp B) + creates isolated Private Project
        $this->actingAs($this->managerUser)->post(route('admin.projects.store'), [
            'name' => 'ERP Mobile Companion',
            'client_name' => 'Internal Product',
            'project_manager_id' => $this->managerEmp->id,
            'department_id' => $this->engDept->id,
            'status' => 'active',
            'priority' => 'high',
            'start_date' => '2026-12-01',
            'due_date' => '2026-12-31',
        ])->assertRedirect();

        $project = ErpProject::where('name', 'ERP Mobile Companion')->firstOrFail();

        $this->actingAs($this->managerUser)->post(route('admin.projects.tasks.store', $project), [
            'title' => 'Build Check-in Endpoint',
            'assigned_to' => $this->empA->id,
            'status' => 'todo',
            'priority' => 'high',
            'start_date' => '2026-12-02',
            'due_date' => '2026-12-15',
            'estimated_hours' => 8,
        ])->assertRedirect(route('admin.projects.show', $project));

        $this->actingAs($this->managerUser)->post(route('admin.projects.tasks.store', $project), [
            'title' => 'Design Dark UI Mockup',
            'assigned_to' => $this->empB->id,
            'status' => 'todo',
            'priority' => 'medium',
            'start_date' => '2026-12-03',
            'due_date' => '2026-12-20',
        ])->assertRedirect(route('admin.projects.show', $project));

        $taskA = ErpTask::where('assigned_to', $this->empA->id)->firstOrFail();

        $secretProject = ErpProject::create([
            'project_code' => 'PRJ-PRIV-001',
            'name' => 'Executive M&A Audit',
            'project_manager_id' => $this->managerEmp->id,
            'status' => 'active',
            'priority' => 'critical',
        ]);
        $secretTask = ErpTask::create([
            'task_code' => 'TSK-PRIV-001',
            'project_id' => $secretProject->id,
            'title' => 'Board Valuation Review',
            'assigned_to' => $this->empB->id,
            'status' => 'todo',
            'priority' => 'urgent',
        ]);

        // 3. Employee login via existing /admin/login redirects automatically to /portal (employee.dashboard)
        $this->post(route('admin.login.store'), [
            'email' => $this->empAUser->email,
            'password' => 'Password@123',
        ])->assertRedirect(route('employee.dashboard'));

        // Portal Dashboard displays Profile, Leave Balances, Payslip, Project, Task, Announcement, Document
        $this->actingAs($this->empAUser)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('RS-EMP-7001')
            ->assertSee('Kabir DevA')
            ->assertSee('SLIP-202611-A')
            ->assertSee('ERP Mobile Companion')
            ->assertSee('Build Check-in Endpoint')
            ->assertSee('Year-End Townhall')
            ->assertSee('PAN Card Verification')
            ->assertDontSee('Confidential Salary Offer B');

        // Portal self-service check-in, leave application, task progress update & comment
        $this->actingAs($this->empAUser)->post(route('employee.attendance.check-in'), [
            'work_mode' => 'office',
        ])->assertRedirect();
        $this->assertSame(1, AttendanceRecord::where('employee_id', $this->empA->id)->count());

        $cl = LeaveType::where('code', 'CL')->firstOrFail();
        $this->actingAs($this->empAUser)->post(route('employee.leaves.apply'), [
            'leave_type_id' => $cl->id,
            'start_date' => '2026-12-22',
            'end_date' => '2026-12-22',
            'reason' => 'Family function',
        ])->assertRedirect();
        $this->assertSame(1, LeaveApplication::where('employee_id', $this->empA->id)->count());

        // Emp A completes their task -> updates project progress from 0% to 50%!
        $this->actingAs($this->empAUser)->patch(route('employee.tasks.status', $taskA), [
            'status' => 'completed',
            'actual_hours' => 7.5,
        ])->assertRedirect();

        $this->assertSame('completed', $taskA->fresh()->status);
        $this->assertSame(50, $project->fresh()->progress_percent);

        $this->actingAs($this->empAUser)->post(route('employee.tasks.comments.store', $taskA), [
            'comment' => 'Endpoint and unit tests pushed.',
        ])->assertRedirect();
        $this->assertDatabaseHas('erp_task_comments', ['task_id' => $taskA->id, 'comment' => 'Endpoint and unit tests pushed.']);

        // Emp A downloads OWN document & OWN PDF payslip cleanly
        $this->actingAs($this->empAUser)->get(route('employee.documents.download', $docA))->assertOk();
        $pdfRes = $this->actingAs($this->empAUser)->get(route('employee.payslips.download', $slipA));
        $pdfRes->assertOk();
        $this->assertStringStartsWith('%PDF-1.4', $pdfRes->getContent());

        // 4. STRICT SECURITY ISOLATION: Emp A cannot access other employees' records or admin functions
        $this->actingAs($this->empAUser)->get(route('employee.documents.download', $docB))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('employee.payslips.download', $slipB))->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('employee.tasks.show', $secretTask))->assertForbidden();
        $this->actingAs($this->empAUser)->patch(route('employee.tasks.status', $secretTask), ['status' => 'completed'])->assertForbidden();
        $this->actingAs($this->empAUser)->get(route('admin.projects.show', $secretProject))->assertForbidden();

        // Admin-only routes & another employee's profile return 403 for employees
        $this->actingAs($this->empAUser)->get(route('admin.employees.show', $this->empB))->assertForbidden();

        foreach ([
            'admin.employees.create',
            'admin.invoices',
            'admin.payroll.index',
            'admin.finance.dashboard',
            'admin.projects.index',
            'admin.projects.reports',
            'admin.roles',
            'admin.audit-logs',
        ] as $adminRoute) {
            $this->actingAs($this->empAUser)->get(route($adminRoute))->assertForbidden();
        }

        // Manager / Admin can view Project Progress Reports
        $this->actingAs($this->managerUser)
            ->get(route('admin.projects.reports'))
            ->assertOk()
            ->assertSee('ERP Mobile Companion')
            ->assertSee('50%');
    }

    private function makeUser(string $email, Role $role, string $legacyRole): User
    {
        return User::create([
            'name' => strstr($email, '@', true),
            'email' => $email,
            'password' => Hash::make('Password@123'),
            'role' => $legacyRole,
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }

    private function makeEmployee(User $user, string $code, string $first, string $last, ?int $managerId = null): Employee
    {
        return Employee::create([
            'employee_code' => $code,
            'user_id' => $user->id,
            'first_name' => $first,
            'last_name' => $last,
            'email' => $user->email,
            'joining_date' => '2026-01-01',
            'department_id' => $this->engDept->id,
            'designation_id' => $this->devDesig->id,
            'reporting_manager_id' => $managerId,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);
    }
}
