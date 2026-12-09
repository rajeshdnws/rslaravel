<?php

namespace Tests\Feature;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\HrDocuments\TemplateVariableResolverService;
use Database\Seeders\HrDocumentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HrDocumentTemplateTest extends TestCase
{
    use RefreshDatabase;

    private User $hrManager;

    private User $hrExecutive;

    private User $employeeUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(HrDocumentSeeder::class);

        $this->hrManager = $this->makeUser('hr.mgr@rsorangetech.test', 'hr-manager');
        $this->hrExecutive = $this->makeUser('hr.exec@rsorangetech.test', 'hr-executive');
        $this->employeeUser = $this->makeUser('emp.docs@rsorangetech.test', 'employee');
    }

    public function test_seeder_populates_all_categories_and_53_document_types_with_default_templates(): void
    {
        $this->assertSame(3, HrDocumentCategory::count());
        $this->assertSame(53, HrDocumentType::count());
        $this->assertSame(53, HrDocumentTemplate::count());
        $this->assertSame(24, HrDocumentType::whereHas('category', fn ($q) => $q->where('code', HrDocumentCategory::CODE_EMPLOYEE))->count());
        $this->assertSame(17, HrDocumentType::whereHas('category', fn ($q) => $q->where('code', HrDocumentCategory::CODE_INTERNSHIP_TRAINEE))->count());
        $this->assertSame(12, HrDocumentType::whereHas('category', fn ($q) => $q->where('code', HrDocumentCategory::CODE_GENERAL_HR))->count());
    }

    public function test_hr_sidebar_and_document_dashboards_render_without_breaking_existing_hr(): void
    {
        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.dashboard'))
            ->assertOk()
            ->assertSee('Document Management')
            ->assertSee('All Documents')
            ->assertSee('Generate New Document')
            ->assertSee('Document Templates')
            ->assertSee('Employee Letters')
            ->assertSee('Internship Certificates')
            ->assertSee('Document History')
            ->assertSee('Recruitment &amp; Onboarding', false)
            ->assertSee('Employee Lifecycle')
            ->assertSee('Internship &amp; Training', false)
            ->assertSee('Company Policies');

        $this->actingAs($this->hrManager)->get(route('admin.hr.recruitment'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.internships'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.policies'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.lifecycle'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.index'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.employee-letters'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.internship-certificates'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.history'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.create'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.templates.index'))->assertOk();
        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.templates.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Page 2 of 3')
            ->assertSee('class="pagination"', false)
            ->assertDontSee('w-5 h-5', false);
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.templates.create'))->assertOk();
        $defaultOfferTpl = HrDocumentTemplate::firstOrFail();
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.templates.edit', $defaultOfferTpl))->assertOk();

        // Ensure versioned template edit renders Restore forms outside the main PUT form (never nested)
        $offerTpl = HrDocumentTemplate::where('code', 'TPL-EMP_OFFER-DEFAULT')->firstOrFail();
        $editHtml = $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.templates.edit', $offerTpl))
            ->assertOk()
            ->getContent();
        $mainFormStart = strpos($editHtml, 'id="hr-template-form"');
        $mainFormEnd = strpos($editHtml, '</form>', $mainFormStart ?: 0);
        $this->assertNotFalse($mainFormStart);
        $this->assertNotFalse($mainFormEnd);
        $innerMainForm = substr($editHtml, $mainFormStart, $mainFormEnd - $mainFormStart);
        $this->assertStringNotContainsString('name="_method" value="PATCH"', $innerMainForm);
    }

    public function test_template_creation_versioning_duplication_toggle_and_preview(): void
    {
        $offerType = HrDocumentType::where('code', 'EMP_OFFER')->firstOrFail();

        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.templates.store'), [
                'document_type_id' => $offerType->id,
                'name' => 'Executive Offer Template',
                'page_size' => 'A4',
                'orientation' => 'portrait',
                'is_default' => '1',
                'show_logo' => '1',
                'show_header' => '1',
                'show_footer' => '1',
                'show_stamp' => '1',
                'is_active' => '1',
                'subject_line' => 'Offer of Employment — {{employee_name}}',
                'body_html' => '<p>Welcome {{employee_name}} as {{employee_designation}}.</p>{{#if salary}}<p>Salary: {{salary}}</p>{{/if}}',
                'optional_fields' => ['salary', 'special_conditions'],
            ])
            ->assertRedirect();

        $template = HrDocumentTemplate::where('name', 'Executive Offer Template')->firstOrFail();
        $this->assertTrue($template->is_default);
        $this->assertSame(1, $template->versions()->count());
        $this->assertSame($template->id, $offerType->fresh()->default_template_id);

        // Editing creates v2 and switches active_version_id
        $this->actingAs($this->hrManager)
            ->put(route('admin.hr.documents.templates.update', $template), [
                'document_type_id' => $offerType->id,
                'code' => $template->code,
                'name' => 'Executive Offer Template',
                'page_size' => 'A4',
                'orientation' => 'portrait',
                'is_default' => '1',
                'show_logo' => '1',
                'show_header' => '1',
                'show_footer' => '1',
                'show_stamp' => '1',
                'is_active' => '1',
                'subject_line' => 'Updated Offer — {{employee_name}}',
                'body_html' => '<p>Updated welcome {{employee_name}}.</p>',
                'change_notes' => 'Refined wording',
            ])
            ->assertRedirect();

        $template->refresh();
        $this->assertSame(2, $template->versions()->count());
        $this->assertSame(2, $template->activeVersion->version_number);

        // Duplicate creates copy with v1
        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.templates.duplicate', $template))
            ->assertRedirect();

        $copy = HrDocumentTemplate::where('name', 'Executive Offer Template (Copy)')->firstOrFail();
        $this->assertFalse($copy->is_default);
        $this->assertSame(1, $copy->versions()->count());

        // Toggle active status
        $this->actingAs($this->hrManager)
            ->patch(route('admin.hr.documents.templates.toggle', $copy))
            ->assertRedirect();
        $this->assertFalse($copy->fresh()->is_active);

        // Preview with real employee + preview rendering
        $dept = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        $desig = Designation::create(['name' => 'Senior Developer', 'code' => 'SDE']);
        $emp = Employee::create([
            'employee_code' => 'EMP-9001',
            'first_name' => 'Meera',
            'last_name' => 'Nair',
            'email' => 'meera.nair@rsorangetech.test',
            'joining_date' => '2026-12-01',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'salary_monthly' => 75000,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.templates.preview', ['template' => $template, 'employee_id' => $emp->id]))
            ->assertOk()
            ->assertSee('Updated Offer — Meera Nair')
            ->assertSee('Updated welcome Meera Nair.');
    }

    public function test_variable_resolver_handles_conditionals_sanitizes_html_and_strips_unresolved_variables(): void
    {
        /** @var TemplateVariableResolverService $resolver */
        $resolver = app(TemplateVariableResolverService::class);

        $emp = Employee::create([
            'employee_code' => 'INT-001',
            'first_name' => 'Rohan',
            'last_name' => 'Verma',
            'email' => 'rohan.intern@rsorangetech.test',
            'joining_date' => '2026-12-01',
            'internship_start_date' => '2026-12-01',
            'internship_end_date' => '2027-05-31',
            'stipend_monthly' => 15000,
            'employment_type' => 'intern',
            'employment_status' => 'active',
        ]);

        $context = $resolver->buildContext($emp, null, [
            'special_conditions' => '',
            'document_number' => 'RSOINT202600001',
        ]);

        $raw = '<p>Hello {{employee_name}} ({{employee_id}})</p>'
            .'{{#if stipend}}<p>Stipend: {{stipend}}</p>{{/if}}'
            .'{{#if special_conditions}}<p>Conditions: {{special_conditions}}</p>{{/if}}'
            .'<p>{{unknown_placeholder}}</p><script>alert(1)</script>';

        $rendered = $resolver->renderHtml($raw, $context);

        $this->assertStringContainsString('Rohan Verma (INT-001)', $rendered);
        $this->assertStringContainsString('Rs. 15,000.00 / month', $rendered);
        $this->assertStringNotContainsString('Conditions:', $rendered);
        $this->assertStringNotContainsString('unknown_placeholder', $rendered);
        $this->assertStringNotContainsString('{{', $rendered);
        $this->assertStringNotContainsString('<script>', $rendered);
    }

    public function test_signatory_assets_upload_to_private_disk_and_document_type_config_permissions(): void
    {
        Storage::fake('local');

        $this->actingAs($this->hrExecutive)
            ->get(route('admin.hr.documents.templates.index'))
            ->assertForbidden();
        $this->actingAs($this->employeeUser)
            ->get(route('admin.hr.documents.templates.index'))
            ->assertForbidden();

        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.signatories.store'), [
                'name' => 'Rajesh Kumar',
                'designation' => 'Director',
                'email' => 'rajesh@rsorangetech.com',
                'signature' => UploadedFile::fake()->image('sig.png', 200, 80),
                'stamp' => UploadedFile::fake()->image('stamp.png', 160, 160),
                'is_default' => '1',
            ])
            ->assertRedirect();

        $signatory = HrDocumentSignatory::where('name', 'Rajesh Kumar')->firstOrFail();
        $this->assertNotNull($signatory->signature_path);
        $this->assertNotNull($signatory->stamp_path);
        Storage::disk('local')->assertExists($signatory->signature_path);
        Storage::disk('local')->assertExists($signatory->stamp_path);

        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.signatories.asset', [$signatory, 'signature']))
            ->assertOk();

        // Custom document type creation
        $cat = HrDocumentCategory::where('code', HrDocumentCategory::CODE_EMPLOYEE)->firstOrFail();
        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.types.store'), [
                'category_id' => $cat->id,
                'name' => 'Retention Bonus Letter',
                'number_prefix' => 'RSOT/HR/BON',
                'number_format' => '{PREFIX}/{YEAR}/{SEQ}',
                'year_mode' => 'financial',
                'sequence_padding' => 4,
                'recipient_scope' => 'employee',
                'approval_levels' => 2,
                'requires_approval' => '1',
                'is_confidential' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('hr_document_types', [
            'name' => 'Retention Bonus Letter',
            'number_prefix' => 'RSOT/HR/BON',
            'year_mode' => 'financial',
            'is_confidential' => 1,
        ]);
    }

    private function makeUser(string $email, string $roleSlug): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();

        return User::create([
            'name' => strstr($email, '@', true),
            'email' => $email,
            'password' => Hash::make('Password@123'),
            'role' => 'admin',
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }
}
