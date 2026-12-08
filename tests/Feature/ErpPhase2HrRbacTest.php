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
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ErpPhase2HrRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
    }

    private function adminUser(): User
    {
        $superRole = Role::where('slug', 'super-admin')->first();

        return User::factory()->create([
            'role' => 'administrator',
            'role_id' => $superRole?->id,
            'status' => 'active',
        ]);
    }

    public function test_department_and_designation_crud_with_delete_guard(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post(route('admin.departments.store'), [
                'name' => 'Engineering',
                'code' => 'ENG',
                'head_user_id' => $admin->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.departments'));

        $department = Department::where('code', 'ENG')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.designations.store'), [
                'department_id' => $department->id,
                'name' => 'Senior Laravel Engineer',
                'code' => 'SR-LAR',
                'level' => 'Senior',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.designations'));

        $designation = Designation::where('code', 'SR-LAR')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.departments', ['q' => 'Engineering']))
            ->assertOk()
            ->assertSee('Engineering');

        $this->actingAs($admin)
            ->get(route('admin.designations', ['department_id' => $department->id]))
            ->assertOk()
            ->assertSee('Senior Laravel Engineer');

        $employee = Employee::create([
            'employee_code' => Employee::generateNextCode(),
            'first_name' => 'Rohan',
            'last_name' => 'Sharma',
            'email' => 'rohan@rsorangetech.com',
            'joining_date' => '2026-01-10',
            'department_id' => $department->id,
            'designation_id' => $designation->id,
        ]);

        // Cannot delete department or designation with active employee assignment
        $this->actingAs($admin)
            ->delete(route('admin.departments.destroy', $department))
            ->assertRedirect();
        $this->assertDatabaseHas('departments', ['id' => $department->id]);

        $this->actingAs($admin)
            ->delete(route('admin.designations.destroy', $designation))
            ->assertRedirect();
        $this->assertDatabaseHas('designations', ['id' => $designation->id]);

        // Reassign employee & delete cleanly
        $employee->update(['department_id' => null, 'designation_id' => null]);

        $this->actingAs($admin)
            ->delete(route('admin.designations.destroy', $designation))
            ->assertRedirect(route('admin.designations'));
        $this->assertDatabaseMissing('designations', ['id' => $designation->id]);
    }

    public function test_employee_crud_unique_id_tabs_documents_status_and_user_linking(): void
    {
        $admin = $this->adminUser();
        $dept = Department::create(['name' => 'Product', 'code' => 'PRD', 'is_active' => true]);
        $desig = Designation::create(['department_id' => $dept->id, 'name' => 'Product Manager', 'code' => 'PM', 'is_active' => true]);

        $manager = Employee::create([
            'employee_code' => Employee::generateNextCode(),
            'first_name' => 'Neha',
            'last_name' => 'Kapoor',
            'email' => 'neha@rsorangetech.com',
            'joining_date' => '2025-04-01',
            'department_id' => $dept->id,
        ]);
        $this->assertEquals('EMP-0001', $manager->employee_code);

        // Create page proposes EMP-0002
        $this->actingAs($admin)
            ->get(route('admin.employees.create'))
            ->assertOk()
            ->assertSee('EMP-0002');

        $photo = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'EMP-0002',
                'first_name' => 'Aman',
                'last_name' => 'Verma',
                'email' => 'aman@rsorangetech.com',
                'phone' => '+91 9876543210',
                'address' => 'Sector 62, Noida',
                'date_of_birth' => '1996-05-12',
                'joining_date' => '2026-02-01',
                'department_id' => $dept->id,
                'designation_id' => $desig->id,
                'reporting_manager_id' => $manager->id,
                'employment_type' => 'full_time',
                'employment_status' => 'probation',
                'emergency_contact_name' => 'Sunita Verma',
                'emergency_contact_phone' => '9811112222',
                'emergency_contact_relation' => 'Mother',
                'salary_monthly' => 85000,
                'bank_name' => 'Kotak Mahindra Bank',
                'bank_account_holder' => 'Aman Verma',
                'bank_account_number' => '9988776655',
                'bank_ifsc' => 'KKBK0005295',
                'profile_photo' => $photo,
                'create_user_account' => '1',
                'user_password' => 'secretpass123',
            ])
            ->assertRedirect();

        $employee = Employee::where('employee_code', 'EMP-0002')->firstOrFail();
        $this->assertNotNull($employee->user_id);
        $this->assertNotNull($employee->profile_photo_path);
        Storage::disk('local')->assertExists($employee->profile_photo_path);

        // Authorized photo access
        $this->actingAs($admin)->get(route('admin.employees.photo', $employee))->assertOk();

        // All 5 tabs render cleanly
        foreach (['overview', 'personal', 'employment', 'documents', 'history'] as $tab) {
            $this->actingAs($admin)
                ->get(route('admin.employees.show', ['employee' => $employee, 'tab' => $tab]))
                ->assertOk()
                ->assertSee($employee->fullName());
        }

        // Personal tab shows Bank & Salary for admin
        $this->actingAs($admin)
            ->get(route('admin.employees.show', ['employee' => $employee, 'tab' => 'personal']))
            ->assertOk()
            ->assertSee('9988776655')
            ->assertSee('85,000.00');

        // Upload document, verify, download, delete
        $docFile = UploadedFile::fake()->create('offer-letter.pdf', 120, 'application/pdf');
        $this->actingAs($admin)
            ->post(route('admin.employees.documents.store', $employee), [
                'title' => 'Signed Offer Letter',
                'document_type' => 'offer_letter',
                'document' => $docFile,
                'issue_date' => '2026-01-25',
            ])
            ->assertRedirect(route('admin.employees.show', ['employee' => $employee, 'tab' => 'documents']));

        $doc = EmployeeDocument::where('employee_id', $employee->id)->firstOrFail();
        Storage::disk('local')->assertExists($doc->file_path);

        $this->actingAs($admin)
            ->patch(route('admin.employees.documents.verify', [$employee, $doc]))
            ->assertRedirect();
        $this->assertTrue($doc->fresh()->is_verified);

        $this->actingAs($admin)
            ->get(route('admin.employees.documents.download', [$employee, $doc]))
            ->assertOk();

        // Status change + audit log verification
        $this->actingAs($admin)
            ->patch(route('admin.employees.status', $employee), ['employment_status' => 'active'])
            ->assertRedirect();
        $this->assertEquals('active', $employee->fresh()->employment_status);

        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => Employee::class,
            'auditable_id' => $employee->id,
            'action' => 'status_changed',
        ]);

        // Audit log masks financial fields when updated
        $this->actingAs($admin)
            ->put(route('admin.employees.update', $employee), [
                'employee_code' => 'EMP-0002',
                'first_name' => 'Aman',
                'last_name' => 'Verma',
                'email' => 'aman@rsorangetech.com',
                'joining_date' => '2026-02-01',
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'salary_monthly' => 92000,
                'bank_account_number' => '1122334455',
            ])
            ->assertRedirect();

        $latestAudit = AuditLog::where('auditable_id', $employee->id)->where('action', 'updated')->latest('id')->firstOrFail();
        $this->assertEquals('***', $latestAudit->new_values['salary_monthly']);
        $this->assertEquals('***', $latestAudit->new_values['bank_account_number']);

        // Delete document
        $this->actingAs($admin)
            ->delete(route('admin.employees.documents.destroy', [$employee, $doc]))
            ->assertRedirect();
        Storage::disk('local')->assertMissing($doc->file_path);
    }

    public function test_employee_cannot_access_other_employees_or_restricted_modules(): void
    {
        $employeeRole = Role::where('slug', 'employee')->firstOrFail();

        $userA = User::factory()->create(['role' => 'staff', 'role_id' => $employeeRole->id, 'status' => 'active']);
        $userB = User::factory()->create(['role' => 'staff', 'role_id' => $employeeRole->id, 'status' => 'active']);

        $empA = Employee::create([
            'employee_code' => 'EMP-0101',
            'user_id' => $userA->id,
            'first_name' => 'User',
            'last_name' => 'One',
            'email' => 'one@rsorangetech.com',
            'joining_date' => '2026-01-01',
            'salary_monthly' => 45000,
            'bank_account_number' => 'SECRET-ACC-A',
        ]);

        $empB = Employee::create([
            'employee_code' => 'EMP-0102',
            'user_id' => $userB->id,
            'first_name' => 'User',
            'last_name' => 'Two',
            'email' => 'two@rsorangetech.com',
            'joining_date' => '2026-01-01',
            'salary_monthly' => 65000,
            'bank_account_number' => 'SECRET-ACC-B',
        ]);

        $docB = $empB->documents()->create([
            'title' => 'Private ID B',
            'document_type' => 'id_proof',
            'file_path' => 'employee-documents/'.$empB->id.'/id.pdf',
            'original_filename' => 'id.pdf',
            'file_size' => 100,
        ]);
        Storage::disk('local')->put($docB->file_path, 'secret');

        // User A can view their own profile (without financial details!)
        $this->actingAs($userA)
            ->get(route('admin.employees.show', ['employee' => $empA, 'tab' => 'personal']))
            ->assertOk()
            ->assertSee('User One')
            ->assertDontSee('SECRET-ACC-A')
            ->assertDontSee('45,000.00');

        // User A index only shows their own record
        $this->actingAs($userA)
            ->get(route('admin.employees'))
            ->assertOk()
            ->assertSee('EMP-0101')
            ->assertDontSee('EMP-0102');

        // User A is forbidden from viewing User B's profile, photo, or document
        $this->actingAs($userA)->get(route('admin.employees.show', $empB))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.employees.photo', $empB))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.employees.documents.download', [$empB, $docB]))->assertForbidden();

        // User A is forbidden from HR write actions, departments, roles, invoices, and audit logs
        $this->actingAs($userA)->get(route('admin.employees.create'))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.departments'))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.roles'))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.invoices'))->assertForbidden();
        $this->actingAs($userA)->get(route('admin.audit-logs'))->assertForbidden();
    }

    public function test_bank_and_salary_information_requires_separate_financial_permissions(): void
    {
        $hrExecRole = Role::where('slug', 'hr-executive')->firstOrFail();
        $hrExec = User::factory()->create(['role' => 'staff', 'role_id' => $hrExecRole->id, 'status' => 'active']);

        $employee = Employee::create([
            'employee_code' => 'EMP-0201',
            'first_name' => 'Kavita',
            'last_name' => 'Joshi',
            'email' => 'kavita@rsorangetech.com',
            'joining_date' => '2026-03-01',
            'salary_monthly' => 70000,
            'bank_account_number' => 'KOTAK-991122',
        ]);

        $bankDoc = $employee->documents()->create([
            'title' => 'Cancelled Cheque',
            'document_type' => 'bank_proof',
            'file_path' => 'employee-documents/'.$employee->id.'/cheque.pdf',
            'original_filename' => 'cheque.pdf',
            'file_size' => 120,
        ]);
        Storage::disk('local')->put($bankDoc->file_path, 'cheque');

        // HR Executive can view & edit employee profile, but CANNOT see or modify bank/salary or bank_proof doc
        $this->actingAs($hrExec)
            ->get(route('admin.employees.show', ['employee' => $employee, 'tab' => 'personal']))
            ->assertOk()
            ->assertSee('Kavita Joshi')
            ->assertDontSee('KOTAK-991122')
            ->assertDontSee('70,000.00');

        $this->actingAs($hrExec)
            ->get(route('admin.employees.documents.download', [$employee, $bankDoc]))
            ->assertForbidden();

        $this->actingAs($hrExec)
            ->put(route('admin.employees.update', $employee), [
                'employee_code' => 'EMP-0201',
                'first_name' => 'Kavita',
                'last_name' => 'Joshi',
                'email' => 'kavita@rsorangetech.com',
                'joining_date' => '2026-03-01',
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'salary_monthly' => 999999,
                'bank_account_number' => 'HACKED-000',
            ])
            ->assertRedirect();

        // Financial fields must remain untouched
        $employee->refresh();
        $this->assertEquals(70000.00, (float) $employee->salary_monthly);
        $this->assertEquals('KOTAK-991122', $employee->bank_account_number);
    }

    public function test_admin_can_create_and_update_custom_roles_and_permissions(): void
    {
        $admin = $this->adminUser();
        $permIds = Permission::whereIn('slug', ['employees.view', 'departments.view'])->pluck('id')->all();

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Team Lead',
                'slug' => 'team-lead',
                'description' => 'Read-only directory view',
                'can_access_admin' => '1',
                'permissions' => $permIds,
            ])
            ->assertRedirect(route('admin.roles'));

        $role = Role::where('slug', 'team-lead')->firstOrFail();
        $this->assertCount(2, $role->permissions);

        $leadUser = User::factory()->create(['role' => 'staff', 'role_id' => $role->id, 'status' => 'active']);
        $this->actingAs($leadUser)->get(route('admin.employees'))->assertOk();
        $this->actingAs($leadUser)->get(route('admin.departments'))->assertOk();
        $this->actingAs($leadUser)->get(route('admin.employees.create'))->assertForbidden();

        // Cannot delete system role
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.roles.destroy', $superRole))->assertForbidden();
    }
}
