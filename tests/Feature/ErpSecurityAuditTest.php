<?php

namespace Tests\Feature;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeDocument;
use App\Models\Security\AuditLog;
use App\Models\Security\Permission;
use App\Models\Security\Role;
use App\Models\User;
use Database\Seeders\FinanceSeeder;
use Database\Seeders\LeaveTypeSeeder;
use Database\Seeders\PayrollConfigurationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ErpSecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $hrManager;

    private User $hrExecutive;

    private User $empUserA;

    private Employee $empA;

    private Department $dept;

    private Designation $desig;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(LeaveTypeSeeder::class);
        $this->seed(PayrollConfigurationSeeder::class);
        $this->seed(FinanceSeeder::class);

        $this->dept = Department::create(['name' => 'Engineering', 'code' => 'ENG', 'is_active' => true]);
        $this->desig = Designation::create(['department_id' => $this->dept->id, 'name' => 'Developer', 'code' => 'DEV', 'level' => 2, 'is_active' => true]);

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $hrMgrRole = Role::where('slug', 'hr-manager')->firstOrFail();
        $hrExecRole = Role::where('slug', 'hr-executive')->firstOrFail();
        $empRole = Role::where('slug', 'employee')->firstOrFail();

        $this->superAdmin = $this->makeUser('super.sec@rsorangetech.test', $superRole, 'administrator');
        $this->hrManager = $this->makeUser('hrmgr.sec@rsorangetech.test', $hrMgrRole, 'admin');
        $this->hrExecutive = $this->makeUser('hrexec.sec@rsorangetech.test', $hrExecRole, 'admin');
        $this->empUserA = $this->makeUser('empa.sec@rsorangetech.test', $empRole, 'user');

        $this->empA = Employee::create([
            'employee_code' => 'RS-SEC-001',
            'user_id' => $this->empUserA->id,
            'first_name' => 'Secured',
            'last_name' => 'Employee',
            'email' => $this->empUserA->email,
            'joining_date' => '2026-01-01',
            'department_id' => $this->dept->id,
            'designation_id' => $this->desig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
            'salary_monthly' => 75000,
            'bank_name' => 'HDFC Secret Bank',
            'bank_account_number' => '998877665544',
            'pan_number' => 'ABCDE9999Z',
        ]);
    }

    public function test_privilege_escalation_via_employee_user_linking_and_role_editing_is_blocked(): void
    {
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $financeRole = Role::where('slug', 'finance-manager')->firstOrFail();
        $empRole = Role::where('slug', 'employee')->firstOrFail();

        // 1. HR Manager cannot create an employee linked to a new super-admin or finance-manager role (403)
        foreach ([$superRole->id, $financeRole->id] as $escalatedRoleId) {
            $this->actingAs($this->hrManager)->post(route('admin.employees.store'), [
                'employee_code' => 'RS-ESC-901',
                'first_name' => 'Attacker',
                'last_name' => 'Account',
                'email' => "attacker{$escalatedRoleId}@rsorangetech.test",
                'joining_date' => '2026-06-01',
                'department_id' => $this->dept->id,
                'designation_id' => $this->desig->id,
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'create_user_account' => 1,
                'user_role_id' => $escalatedRoleId,
                'user_password' => 'StrongPass123!',
            ])->assertForbidden();
        }

        // 2. HR Manager CAN create/link with a subset role like Employee
        $this->actingAs($this->hrManager)->post(route('admin.employees.store'), [
            'employee_code' => 'RS-OK-902',
            'first_name' => 'Normal',
            'last_name' => 'Hire',
            'email' => 'normal.hire@rsorangetech.test',
            'joining_date' => '2026-06-01',
            'department_id' => $this->dept->id,
            'designation_id' => $this->desig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
            'create_user_account' => 1,
            'user_role_id' => $empRole->id,
            'user_password' => 'StrongPass123!',
        ])->assertRedirect();

        // 3. HR Manager cannot escalate an existing employee account via linkUser
        $this->actingAs($this->hrManager)->patch(route('admin.employees.link-user', $this->empA), [
            'user_id' => $this->empUserA->id,
            'role_id' => $superRole->id,
        ])->assertForbidden();

        // 4. HR Manager cannot link an employee to Super Admin's user account
        $this->actingAs($this->hrManager)->patch(route('admin.employees.link-user', $this->empA), [
            'user_id' => $this->superAdmin->id,
            'role_id' => $empRole->id,
        ])->assertForbidden();

        // 5. Delegated non-super role manager cannot edit super-admin or grant unheld permissions
        $limitedRoleAdminRole = Role::create([
            'name' => 'Delegated Role Admin',
            'slug' => 'delegated-role-admin',
            'can_access_admin' => true,
            'is_system' => false,
        ]);
        $permIds = Permission::whereIn('slug', ['roles.view', 'roles.create', 'roles.edit', 'employees.view'])->pluck('id')->all();
        $limitedRoleAdminRole->permissions()->sync($permIds);
        $delegatedUser = $this->makeUser('delegated@rsorangetech.test', $limitedRoleAdminRole, 'admin');

        $this->actingAs($delegatedUser)->get(route('admin.roles.edit', $superRole))->assertForbidden();

        $payrollApprovePerm = Permission::where('slug', 'payroll.approve')->firstOrFail();
        $this->actingAs($delegatedUser)->post(route('admin.roles.store'), [
            'name' => 'Escalated Role',
            'slug' => 'escalated-role',
            'can_access_admin' => 1,
            'permissions' => [$payrollApprovePerm->id],
        ])->assertForbidden();
    }

    public function test_salary_bank_and_document_security_protects_confidential_data(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('employee-documents/bank-proof.pdf', 'bank-proof-content');

        $bankDoc = EmployeeDocument::create([
            'employee_id' => $this->empA->id,
            'title' => 'Cancelled Cheque',
            'document_type' => 'bank_proof',
            'file_path' => 'employee-documents/bank-proof.pdf',
            'original_filename' => 'bank-proof.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 128,
        ]);

        // HR Executive lacks employees.view_financial and employees.edit_financial
        $this->actingAs($this->hrExecutive)
            ->get(route('admin.employees.show', $this->empA))
            ->assertOk()
            ->assertDontSee('998877665544')
            ->assertDontSee('HDFC Secret Bank')
            ->assertDontSee('ABCDE9999Z');

        // HR Executive cannot download bank_proof document (403)
        $this->actingAs($this->hrExecutive)
            ->get(route('admin.employees.documents.download', [$this->empA, $bankDoc]))
            ->assertForbidden();

        // Attempting mass-assignment of financial fields by HR Executive leaves salary & bank intact
        $this->actingAs($this->hrExecutive)->put(route('admin.employees.update', $this->empA), [
            'employee_code' => $this->empA->employee_code,
            'first_name' => 'Secured',
            'last_name' => 'Employee',
            'email' => $this->empA->email,
            'joining_date' => '2026-01-01',
            'department_id' => $this->dept->id,
            'designation_id' => $this->desig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
            'salary_monthly' => 999999,
            'bank_account_number' => 'HACKED0000',
        ])->assertRedirect();

        $this->empA->refresh();
        $this->assertSame(75000.0, (float) $this->empA->salary_monthly);
        $this->assertSame('998877665544', $this->empA->bank_account_number);
    }

    public function test_malicious_file_uploads_and_sql_injection_payloads_are_neutralized(): void
    {
        Storage::fake('local');

        // Reject .php script upload to employee documents and .svg upload to profile photo
        $phpFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $this->actingAs($this->hrManager)
            ->post(route('admin.employees.documents.store', $this->empA), [
                'title' => 'Bad Script',
                'document_type' => 'other',
                'document' => $phpFile,
            ])
            ->assertSessionHasErrors('document');

        $svgFile = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');
        $this->actingAs($this->hrManager)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'RS-SVG-009',
                'first_name' => 'Svg',
                'last_name' => 'Test',
                'email' => 'svg.test@rsorangetech.test',
                'joining_date' => '2026-06-01',
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'profile_photo' => $svgFile,
            ])
            ->assertSessionHasErrors('profile_photo');

        // SQL Injection payloads in search inputs remain parameterized and safe
        $payload = "' OR 1=1 --; DROP TABLE invoices;";
        $this->actingAs($this->superAdmin)->get(route('admin.employees', ['q' => $payload]))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('admin.invoices', ['q' => $payload]))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('admin.finance.incomes', ['q' => $payload]))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('admin.audit-logs', ['q' => $payload]))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('admin.finance.coa'))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('admin.finance.dashboard'))->assertOk();
        $this->assertTrue(AuditLog::query()->count() >= 0);
    }

    public function test_employee_role_cannot_escalate_via_legacy_role_and_respects_admin_access_toggle(): void
    {
        $empRole = Role::with('permissions')->where('slug', 'employee')->firstOrFail();

        // 1. Even if legacy `role` column is 'administrator', an explicit non-super-admin `role_id`
        // (Employee) MUST NOT grant super-admin privileges.
        $mismatchedEmployee = $this->makeUser('mismatched.emp@rsorangetech.test', $empRole, 'administrator');
        $this->assertFalse($mismatchedEmployee->isSuperAdmin());

        $this->actingAs($mismatchedEmployee)->get(route('admin.roles'))->assertForbidden();
        $this->actingAs($mismatchedEmployee)->get(route('admin.users'))->assertForbidden();
        $this->actingAs($mismatchedEmployee)->get(route('admin.invoices'))->assertForbidden();
        $this->actingAs($mismatchedEmployee)->get(route('admin.finance.dashboard'))->assertForbidden();

        // 2. Employee viewing own profile must NOT see internal HR notes or System & Security menu
        $this->empA->update(['notes' => 'CONFIDENTIAL_HR_NOTE_99']);
        $this->actingAs($this->empUserA)
            ->get(route('admin.employees.show', $this->empA))
            ->assertOk()
            ->assertDontSee('CONFIDENTIAL_HR_NOTE_99')
            ->assertDontSee('System &amp; Security', false);

        // 3. Super Admin can disable `can_access_admin` on Employee system role cleanly via Role Management
        $this->actingAs($this->superAdmin)
            ->put(route('admin.roles.update', $empRole), [
                'name' => $empRole->name,
                'slug' => $empRole->slug,
                'description' => $empRole->description,
                'can_access_admin' => '0',
                'permissions' => $empRole->permissions->pluck('id')->all(),
            ])
            ->assertRedirect(route('admin.roles'));

        $empRole->refresh();
        $this->assertFalse((bool) $empRole->can_access_admin);

        // Once disabled, Employee cannot access /admin backend, while /portal remains accessible
        $this->actingAs($this->empUserA->fresh())
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->empUserA->fresh())
            ->get(route('employee.dashboard'))
            ->assertOk();
    }

    public function test_non_super_admin_with_edit_permission_cannot_edit_own_employment_and_organization(): void
    {
        $hrSelfEmp = Employee::create([
            'employee_code' => 'RS-HR-SELF-1',
            'user_id' => $this->hrExecutive->id,
            'first_name' => 'Ritu',
            'last_name' => 'HR',
            'email' => $this->hrExecutive->email,
            'joining_date' => '2026-01-10',
            'department_id' => $this->dept->id,
            'designation_id' => $this->desig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $this->actingAs($this->hrExecutive)
            ->get(route('admin.employees.edit', $hrSelfEmp))
            ->assertOk()
            ->assertSee('Read-only on own profile (Managed by HR)');

        $this->actingAs($this->hrExecutive)
            ->put(route('admin.employees.update', $hrSelfEmp), [
                'first_name' => 'Ritu',
                'last_name' => 'HR',
                'phone' => '9990001112',
                'employment_type' => 'contract',
                'employment_status' => 'probation',
                'department_id' => null,
                'designation_id' => null,
            ])
            ->assertRedirect(route('admin.employees.show', $hrSelfEmp));

        $hrSelfEmp->refresh();
        $this->assertSame('9990001112', $hrSelfEmp->phone);
        $this->assertSame($this->dept->id, $hrSelfEmp->department_id);
        $this->assertSame($this->desig->id, $hrSelfEmp->designation_id);
        $this->assertSame('full_time', $hrSelfEmp->employment_type);
        $this->assertSame('active', $hrSelfEmp->employment_status);

        // Even a Finance Manager with employees.edit + employees.edit_financial cannot edit own Monthly Salary / CTC
        $finRole = Role::with('permissions')->where('slug', 'finance-manager')->firstOrFail();
        $finRole->permissions()->syncWithoutDetaching(
            \App\Models\Security\Permission::whereIn('slug', ['employees.edit', 'employees.edit_financial'])->pluck('id')->all()
        );
        $finUser = $this->makeUser('fin.self@rsorangetech.test', $finRole, 'staff');
        $finSelfEmp = Employee::create([
            'employee_code' => 'RS-FIN-SELF-1',
            'user_id' => $finUser->id,
            'first_name' => 'Vikram',
            'last_name' => 'Fin',
            'email' => $finUser->email,
            'joining_date' => '2026-01-10',
            'department_id' => $this->dept->id,
            'designation_id' => $this->desig->id,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
            'salary_monthly' => 75000,
        ]);

        $this->actingAs($finUser)
            ->get(route('admin.employees.edit', $finSelfEmp))
            ->assertOk()
            ->assertDontSee('name="salary_monthly"', false);

        $this->actingAs($finUser)
            ->put(route('admin.employees.update', $finSelfEmp), [
                'first_name' => 'Vikram',
                'last_name' => 'Fin',
                'salary_monthly' => 250000,
            ])
            ->assertRedirect(route('admin.employees.show', $finSelfEmp));

        $this->assertSame('75000.00', (string) $finSelfEmp->fresh()->salary_monthly);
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
}
