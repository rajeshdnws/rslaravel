<?php

namespace Tests\Feature;

use App\Models\Hr\Employee;
use App\Models\Security\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUiEnhancementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_login_renders_enterprise_branding_and_assets(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin Login')
            ->assertSee('RS ORANGETECH')
            ->assertSee('rslogo.png')
            ->assertSee('css/admin.css');
    }

    public function test_super_admin_dashboard_renders_hierarchical_sidebar_and_ui_shell(): void
    {
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create([
            'role' => 'administrator',
            'role_id' => $superRole->id,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-admin-shell', false)
            ->assertSee('data-sidebar-toggle', false)
            ->assertSee('data-global-nav-search', false)
            ->assertSee('data-confirm-modal', false)
            ->assertSee('js/admin-ui.js')
            ->assertSee('People &amp; Organization', false)
            ->assertSee('HR Management')
            ->assertSee('Attendance &amp; Leave', false)
            ->assertSee('Payroll')
            ->assertSee('Finance &amp; Accounts', false)
            ->assertSee('Projects &amp; Tasks', false)
            ->assertSee('Sales &amp; Operations', false)
            ->assertSee('Website CMS')
            ->assertSee('System &amp; Security', false)
            ->assertSee('Monthly Revenue')
            ->assertSee('Workforce');
    }

    public function test_hr_role_only_sees_authorized_sidebar_groups_and_metrics(): void
    {
        $hrRole = Role::where('slug', 'hr-executive')->firstOrFail();
        $hrUser = User::factory()->create([
            'role' => 'hr-executive',
            'role_id' => $hrRole->id,
            'status' => 'active',
        ]);

        $this->actingAs($hrUser)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('People &amp; Organization', false)
            ->assertSee('Workforce')
            ->assertDontSee('Finance &amp; Accounts', false)
            ->assertDontSee('Monthly Revenue')
            ->assertDontSee('Chart of Accounts');
    }

    public function test_cms_resource_table_and_forms_render_enhanced_ui_components(): void
    {
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create([
            'role' => 'administrator',
            'role_id' => $superRole->id,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('data-sort-col="0"', false)
            ->assertSee('data-confirm="Delete this record permanently?"', false);

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('req-star');
    }

    public function test_employee_portal_renders_matching_responsive_layout(): void
    {
        $empRole = Role::where('slug', 'employee')->firstOrFail();
        $user = User::factory()->create([
            'role' => 'employee',
            'role_id' => $empRole->id,
            'status' => 'active',
        ]);

        Employee::create([
            'employee_code' => 'RS-EMP-8801',
            'user_id' => $user->id,
            'first_name' => 'Asha',
            'last_name' => 'Verma',
            'email' => 'asha@rsorangetech.test',
            'joining_date' => now()->subMonths(3)->toDateString(),
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Employee Portal')
            ->assertSee('data-sidebar-toggle', false)
            ->assertSee('js/admin-ui.js')
            ->assertSee('My Projects &amp; Tasks', false)
            ->assertSee('Salary Slips');
    }
}
