<?php

namespace Tests\Feature;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeDocument;
use App\Models\Security\Role;
use App\Models\User;
use Database\Seeders\ItDepartmentDesignationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FrontendEmployeeLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_frontend_login_page_is_accessible_and_shown_in_site_navigation(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertSee('Employee Login')
            ->assertSee(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Employee Login')
            ->assertSee('Sign In to Employee Portal')
            ->assertSee(route('login.store'));
    }

    public function test_guest_accessing_portal_is_redirected_to_frontend_login(): void
    {
        $this->get('/portal')
            ->assertRedirect(route('login'));
    }

    public function test_active_employee_logs_in_from_frontend_and_redirects_to_portal(): void
    {
        $employeeRole = Role::where('slug', 'employee')->firstOrFail();

        $user = User::factory()->create([
            'email' => 'emp.frontend@rsorangetech.test',
            'password' => 'Secret@123',
            'role' => 'user',
            'role_id' => $employeeRole->id,
            'status' => 'active',
        ]);

        Employee::create([
            'employee_code' => 'RS-EMP-9101',
            'user_id' => $user->id,
            'first_name' => 'Rohan',
            'last_name' => 'Sharma',
            'email' => 'emp.frontend@rsorangetech.test',
            'joining_date' => now()->subMonth()->toDateString(),
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $this->post(route('login.store'), [
            'email' => 'emp.frontend@rsorangetech.test',
            'password' => 'Secret@123',
        ])->assertRedirect('/portal');

        $this->assertAuthenticatedAs($user);

        $this->get('/portal')
            ->assertOk()
            ->assertSee('Employee Portal')
            ->assertSee('RS-EMP-9101');

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_inactive_or_unlinked_non_erp_user_cannot_login_via_frontend(): void
    {
        $inactive = User::factory()->create([
            'email' => 'inactive@rsorangetech.test',
            'password' => 'Secret@123',
            'role' => 'user',
            'status' => 'inactive',
        ]);

        $this->post(route('login.store'), [
            'email' => $inactive->email,
            'password' => 'Secret@123',
        ])->assertRedirect(route('login'));

        $this->assertGuest();

        $editor = User::factory()->create([
            'email' => 'plain.editor@rsorangetech.test',
            'password' => 'Secret@123',
            'role' => 'editor',
            'status' => 'active',
        ]);

        $this->post(route('login.store'), [
            'email' => $editor->email,
            'password' => 'Secret@123',
        ])->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_create_employee_with_default_password_and_employee_can_login_to_portal(): void
    {
        $this->seed(ItDepartmentDesignationSeeder::class);
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create([
            'role' => 'administrator',
            'role_id' => $superRole->id,
            'status' => 'active',
        ]);

        $dept = Department::where('code', 'ENG')->firstOrFail();
        $desig = Designation::where('code', 'SDE-1')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'EMP-DEF-501',
                'first_name' => 'Kavya',
                'last_name' => 'Nair',
                'email' => 'kavya.nair@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'department_id' => $dept->id,
                'designation_id' => $desig->id,
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'create_user_account' => '1',
                'use_default_password' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('created_credentials', [
                'email' => 'kavya.nair@rsorangetech.test',
                'password' => 'Welcome@123',
            ]);

        // Duplicate email when create_user_account is checked returns friendly validation error
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'EMP-DEF-502',
                'first_name' => 'Other',
                'last_name' => 'User',
                'email' => 'kavya.nair@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'department_id' => $dept->id,
                'designation_id' => $desig->id,
                'employment_type' => 'full_time',
                'employment_status' => 'active',
                'create_user_account' => '1',
                'use_default_password' => '1',
            ])
            ->assertSessionHasErrors(['email']);

        auth()->logout();

        $this->post(route('login.store'), [
            'email' => 'kavya.nair@rsorangetech.test',
            'password' => 'Welcome@123',
        ])->assertRedirect('/portal');

        $this->get('/portal')
            ->assertOk()
            ->assertSee('EMP-DEF-501')
            ->assertSee('Kavya Nair')
            ->assertDontSee('/admin/')
            ->assertDontSee('Admin Console');

        foreach ([
            '/portal/profile',
            '/portal/profile/edit',
            '/portal/attendance',
            '/portal/leaves',
            '/portal/payslips',
            '/portal/announcements',
            '/portal/holidays',
            '/portal/resignation',
            '/portal/notifications',
            '/portal/projects',
        ] as $portalPath) {
            $this->get($portalPath)
                ->assertOk()
                ->assertDontSee('/admin/');
        }

        // Employment & Organization is read-only on own profile edit and forged employment/salary fields are ignored
        $this->get('/portal/profile/edit')
            ->assertOk()
            ->assertSee('Read-only on own profile (Managed by HR)')
            ->assertSee('Bank Account, PAN &amp; Aadhaar Details', false)
            ->assertDontSee('name="salary_monthly"', false);

        $otherDept = Department::where('code', 'EXEC')->firstOrFail();
        $ceoDesig = Designation::where('code', 'CEO')->firstOrFail();

        // Invalid Aadhaar, PAN, Bank Account Number & IFSC fail standard validation
        $this->put('/portal/profile', [
            'first_name' => 'Kavya',
            'last_name' => 'Nair',
            'aadhaar_number' => '123456789012',
            'pan_number' => 'BADPAN123',
            'bank_account_number' => 'ACC12345',
            'bank_ifsc' => 'BADIFSC',
        ])->assertSessionHasErrors(['aadhaar_number', 'pan_number', 'bank_account_number', 'bank_ifsc']);

        $this->put('/portal/profile', [
            'first_name' => 'Kavya',
            'last_name' => 'Nair',
            'phone' => '+91 98111 22334',
            'address' => 'Sector 63, Noida',
            'pan_number' => 'abcde1234f',
            'aadhaar_number' => '2345 6789 0123',
            'bank_name' => 'Kotak Mahindra Bank',
            'bank_account_holder' => 'Kavya Nair',
            'bank_account_number' => '8800 1122 3344',
            'bank_ifsc' => 'kkbk0005295',
            'department_id' => $otherDept->id,
            'designation_id' => $ceoDesig->id,
            'employment_type' => 'contract',
            'employment_status' => 'terminated',
            'salary_monthly' => 999999,
        ])->assertRedirect('/portal/profile');

        $emp = Employee::where('employee_code', 'EMP-DEF-501')->firstOrFail();
        $this->assertSame('+91 98111 22334', $emp->phone);
        $this->assertSame('ABCDE1234F', $emp->pan_number);
        $this->assertSame('234567890123', $emp->aadhaar_number);
        $this->assertSame('Kotak Mahindra Bank', $emp->bank_name);
        $this->assertSame('880011223344', $emp->bank_account_number);
        $this->assertSame('KKBK0005295', $emp->bank_ifsc);
        $this->assertSame($dept->id, $emp->department_id);
        $this->assertSame($desig->id, $emp->designation_id);
        $this->assertSame('full_time', $emp->employment_type);
        $this->assertSame('active', $emp->employment_status);
        $this->assertNull($emp->salary_monthly);

        // Employee can see submitted Bank, PAN & Aadhaar on /portal/profile?tab=personal (without salary)
        $this->get('/portal/profile?tab=personal')
            ->assertOk()
            ->assertSee('ABCDE1234F')
            ->assertSee('234567890123')
            ->assertSee('Kotak Mahindra Bank')
            ->assertDontSee('Monthly Salary / CTC');

        // Employee can upload Aadhaar, PAN card & Bank proof documents on /portal/profile?tab=documents
        Storage::fake('local');
        $this->get('/portal/profile?tab=documents')
            ->assertOk()
            ->assertSee('Upload Document');

        $this->post('/portal/profile/documents', [
            'title' => 'My Aadhaar Card',
            'document_type' => 'aadhaar_card',
            'document' => UploadedFile::fake()->create('aadhaar-card.pdf', 120, 'application/pdf'),
        ])->assertRedirect('/portal/profile?tab=documents');

        $this->post('/portal/profile/documents', [
            'title' => 'My PAN Card',
            'document_type' => 'pan_card',
            'document' => UploadedFile::fake()->create('pan-card.pdf', 120, 'application/pdf'),
        ])->assertRedirect('/portal/profile?tab=documents');

        $this->post('/portal/profile/documents', [
            'title' => 'My Bank Cheque',
            'document_type' => 'bank_proof',
            'document' => UploadedFile::fake()->image('cheque.jpg', 400, 250),
        ])->assertRedirect('/portal/profile?tab=documents');

        $aadhaarDoc = EmployeeDocument::where('employee_id', $emp->id)->where('document_type', 'aadhaar_card')->firstOrFail();
        $panDoc = EmployeeDocument::where('employee_id', $emp->id)->where('document_type', 'pan_card')->firstOrFail();
        $bankDoc = EmployeeDocument::where('employee_id', $emp->id)->where('document_type', 'bank_proof')->firstOrFail();

        $this->get(route('employee.documents.download', $aadhaarDoc))->assertOk();
        $this->get(route('employee.documents.download', $panDoc))->assertOk();
        $this->get(route('employee.documents.download', $bankDoc))->assertOk();

        $this->delete(route('employee.documents.destroy', $panDoc))
            ->assertRedirect('/portal/profile?tab=documents');
        $this->assertDatabaseMissing('employee_documents', ['id' => $panDoc->id]);
    }
}
