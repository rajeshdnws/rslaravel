<?php

namespace Tests\Feature;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Security\Role;
use App\Models\User;
use Database\Seeders\ItDepartmentDesignationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItDepartmentDesignationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_company_departments_and_designations_seed_idempotently(): void
    {
        $this->seed(ItDepartmentDesignationSeeder::class);

        $deptCount = Department::count();
        $desigCount = Designation::count();

        $this->assertSame(11, $deptCount);
        $this->assertSame(46, $desigCount);

        $this->assertDatabaseHas('departments', [
            'code' => 'ENG',
            'name' => 'Software Engineering',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('departments', [
            'code' => 'INTERN',
            'name' => 'Internship & Trainee Program',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('designations', [
            'code' => 'SR-SDE',
            'name' => 'Senior Software Engineer',
            'level' => 'Senior',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('designations', [
            'code' => 'INT-SW',
            'name' => 'Software Development Intern',
            'level' => 'Intern',
            'is_active' => true,
        ]);

        // Re-running must remain idempotent without creating duplicates
        $this->seed(ItDepartmentDesignationSeeder::class);

        $this->assertSame($deptCount, Department::count());
        $this->assertSame($desigCount, Designation::count());
    }

    public function test_internship_candidate_validates_department_and_intern_designation(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ItDepartmentDesignationSeeder::class);

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create([
            'role' => 'administrator',
            'role_id' => $superRole->id,
            'status' => 'active',
        ]);

        $internDept = Department::where('code', 'INTERN')->firstOrFail();
        $internDesig = Designation::where('code', 'INT-SW')->firstOrFail();
        $engDept = Department::where('code', 'ENG')->firstOrFail();
        $seniorDesig = Designation::where('code', 'SR-SDE')->firstOrFail();

        // 1. Missing department & designation for intern fails validation
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'INT-TEST-01',
                'first_name' => 'Aarav',
                'last_name' => 'Mehta',
                'email' => 'aarav.intern@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'employment_type' => 'intern',
                'employment_status' => 'active',
            ])
            ->assertSessionHasErrors(['department_id', 'designation_id']);

        // 2. Non-Intern designation (Senior Software Engineer) fails for intern candidate
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'INT-TEST-02',
                'first_name' => 'Aarav',
                'last_name' => 'Mehta',
                'email' => 'aarav2.intern@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'department_id' => $engDept->id,
                'designation_id' => $seniorDesig->id,
                'employment_type' => 'intern',
                'employment_status' => 'active',
            ])
            ->assertSessionHasErrors(['designation_id']);

        // 3. Mismatched department and designation fails validation
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'INT-TEST-03',
                'first_name' => 'Aarav',
                'last_name' => 'Mehta',
                'email' => 'aarav3.intern@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'department_id' => $engDept->id,
                'designation_id' => $internDesig->id,
                'employment_type' => 'intern',
                'employment_status' => 'active',
            ])
            ->assertSessionHasErrors(['designation_id']);

        // 4. Valid Internship Department & Intern Designation succeeds
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'employee_code' => 'INT-TEST-04',
                'first_name' => 'Aarav',
                'last_name' => 'Mehta',
                'email' => 'aarav.valid@rsorangetech.test',
                'joining_date' => now()->toDateString(),
                'department_id' => $internDept->id,
                'designation_id' => $internDesig->id,
                'employment_type' => 'intern',
                'employment_status' => 'probation',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'INT-TEST-04',
            'employment_type' => 'intern',
            'department_id' => $internDept->id,
            'designation_id' => $internDesig->id,
        ]);
    }
}
