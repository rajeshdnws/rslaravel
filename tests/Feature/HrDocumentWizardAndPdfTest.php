<?php

namespace Tests\Feature;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\HrConfiguration;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use App\Models\Payroll\SalaryStructure;
use App\Models\Security\AuditLog;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\HrDocuments\DocumentNumberGeneratorService;
use App\Services\HrDocuments\HrDocumentPdfService;
use Database\Seeders\HrDocumentSeeder;
use Database\Seeders\LeaveTypeSeeder;
use Database\Seeders\PayrollConfigurationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HrDocumentWizardAndPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $hrManager;

    private User $hrExecutive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(HrDocumentSeeder::class);

        $this->hrManager = $this->makeUser('hr.wiz.mgr@rsorangetech.test', 'hr-manager');
        $this->hrExecutive = $this->makeUser('hr.wiz.exec@rsorangetech.test', 'hr-executive');
    }

    public function test_internship_certificate_follows_rs_orangetech_landscape_design_and_generates_valid_pdf(): void
    {
        Storage::fake('local');

        $internType = HrDocumentType::where('code', 'INT_COMPLETION')->firstOrFail();
        $internTemplate = HrDocumentTemplate::where('document_type_id', $internType->id)->firstOrFail();

        $this->assertSame('landscape', $internTemplate->orientation);
        $this->assertSame('RSOINT', $internType->number_prefix);

        $dept = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        $desig = Designation::create(['name' => 'Full-Stack Developer', 'code' => 'FSD']);
        $intern = Employee::create([
            'employee_code' => 'INT-2026-01',
            'first_name' => 'Sudhir',
            'last_name' => 'Kumar',
            'email' => 'sudhir.kumar@rsorangetech.test',
            'joining_date' => '2026-08-01',
            'internship_start_date' => '2026-08-01',
            'internship_end_date' => '2026-10-31',
            'training_domain' => 'Strong Backend development',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'employment_type' => 'intern',
            'employment_status' => 'active',
        ]);

        // Preview step returns exact RS OrangeTech certificate structure
        $previewRes = $this->actingAs($this->hrManager)
            ->postJson(route('admin.hr.documents.wizard.preview'), [
                'template_id' => $internTemplate->id,
                'employee_id' => $intern->id,
                'issue_date' => '2026-12-03',
                'overrides' => [
                    'employee_name' => 'Sudhir Kumar',
                    'employee_designation' => 'Full-Stack Developer',
                    'internship_start_date' => 'August 2026',
                    'internship_end_date' => 'October 2026',
                    'training_domain' => 'Strong Backend development',
                ],
            ]);

        $previewRes->assertOk()
            ->assertJsonStructure(['subject', 'preview_number', 'html']);

        $html = $previewRes->json('html');
        $this->assertStringContainsString('Certificate Of Internship', $html);
        $this->assertStringContainsString('This certificate is awarded to', $html);
        $this->assertStringContainsString('Sudhir Kumar', $html);
        $this->assertStringContainsString('Date of Issue:', $html);
        $this->assertStringContainsString('03-12-2026', $html);
        $this->assertStringContainsString('Certificate Number:', $html);
        $this->assertStringContainsString('RSOINT202600001', $html);
        $this->assertStringContainsString('data:image/jpeg;base64,', $html);
        $this->assertStringContainsString('width: 269mm;', $html);
        $this->assertStringContainsString('height: 187mm;', $html);
        $this->assertStringContainsString('top: 153mm;', $html);
        $this->assertStringNotContainsString('{{', $html);

        // Wizard page renders calendar pickers & backend auto-calculates duration when ISO dates are submitted
        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.create'))
            ->assertOk()
            ->assertSee('<input type="date" name="overrides[joining_date]"', false)
            ->assertSee('<input type="date" name="overrides[internship_start_date]"', false)
            ->assertSee('<input type="date" name="overrides[internship_end_date]"', false)
            ->assertSee('<input type="date" name="overrides[last_working_date]"', false);

        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'intern',
                'employee_id' => $intern->id,
                'document_type_id' => $internType->id,
                'template_id' => $internTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'save_draft',
                'overrides' => [
                    'employee_name' => 'Sudhir Kumar',
                    'employee_designation' => 'Full-Stack Developer',
                    'joining_date' => '2026-06-06',
                    'internship_start_date' => '2026-06-06',
                    'internship_end_date' => '2026-12-08',
                    'internship_duration' => '',
                ],
            ])
            ->assertRedirect();

        $autoDurDoc = HrGeneratedDocument::where('status', HrGeneratedDocument::STATUS_DRAFT)->latest('id')->firstOrFail();
        $this->assertSame('6 Months 2 Days', $autoDurDoc->payload_json['internship_duration']);
        $this->assertSame('06 Jun 2026', $autoDurDoc->payload_json['internship_start_date']);
        $this->assertSame('08 Dec 2026', $autoDurDoc->payload_json['internship_end_date']);

        // Submit through Generation Wizard -> assigns sequential number & creates private Dompdf file
        $this->actingAs($this->hrManager)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'intern',
                'employee_id' => $intern->id,
                'document_type_id' => $internType->id,
                'template_id' => $internTemplate->id,
                'issue_date' => '2026-12-03',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Sudhir Kumar',
                    'employee_designation' => 'Full-Stack Developer',
                    'internship_start_date' => 'August 2026',
                    'internship_end_date' => 'October 2026',
                    'training_domain' => 'Strong Backend development',
                ],
            ])
            ->assertRedirect();

        $doc = HrGeneratedDocument::where('status', HrGeneratedDocument::STATUS_SUBMITTED)->latest('id')->firstOrFail();
        $this->assertSame('RSOINT202600001', $doc->document_number);
        $this->assertSame(HrGeneratedDocument::STATUS_SUBMITTED, $doc->status);
        $this->assertNotNull($doc->pdf_path);
        Storage::disk('local')->assertExists($doc->pdf_path);
        $this->assertFalse(Storage::disk('public')->exists($doc->pdf_path));

        $pdfBytes = Storage::disk('local')->get($doc->pdf_path);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);

        // PDF stream & download endpoints work with security headers
        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.download', $doc))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($this->hrManager)
            ->get(route('admin.hr.documents.pdf', $doc))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_wizard_auto_load_draft_editing_multi_page_letter_pdf_and_sequence_uniqueness(): void
    {
        Storage::fake('local');

        $offerType = HrDocumentType::where('code', 'EMP_OFFER')->firstOrFail();
        $offerTemplate = HrDocumentTemplate::where('document_type_id', $offerType->id)->firstOrFail();

        $mgr = Employee::create([
            'employee_code' => 'EMP-500',
            'first_name' => 'Rajesh',
            'last_name' => 'Chaudhary',
            'email' => 'rajesh.mgr@rsorangetech.test',
            'phone' => '+91 98100 00001',
            'address' => 'Greater Noida, UP',
            'joining_date' => '2024-01-01',
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $emp = Employee::create([
            'employee_code' => 'EMP-501',
            'first_name' => 'Ananya',
            'last_name' => 'Sen',
            'email' => 'ananya.sen@rsorangetech.test',
            'phone' => '+91 98100 11223',
            'address' => 'Sector 62, Noida, UP',
            'reporting_manager_id' => $mgr->id,
            'joining_date' => '2026-12-15',
            'salary_monthly' => 85000,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        // Auto-load JSON endpoint
        $this->actingAs($this->hrExecutive)
            ->getJson(route('admin.hr.documents.wizard.recipient', $emp))
            ->assertOk()
            ->assertJsonFragment([
                'employee_id' => 'EMP-501',
                'employee_name' => 'Ananya Sen',
                'salary' => 'Rs. 85,000.00 / month',
            ]);

        // Wizard create page renders Designation/Role, Department & Employment Type as <select> dropdowns & always Annual CTC (no monthly option)
        $this->actingAs($this->hrExecutive)
            ->get(route('admin.hr.documents.create'))
            ->assertOk()
            ->assertSee('<select name="overrides[employee_designation]"', false)
            ->assertSee('<select name="overrides[employee_department]"', false)
            ->assertSee('<select name="overrides[employment_type]"', false)
            ->assertDontSee('Option A — Monthly Compensation Only')
            ->assertSee('Annual CTC Package')
            ->assertSee('Senior Laravel Developer')
            ->assertSee('Full Time');

        // Save as draft (no official document_number consumed yet)
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'save_draft',
                'overrides' => [
                    'employee_name' => 'Ananya Sen',
                    'employee_designation' => 'Lead QA Engineer',
                    'joining_date' => '15 Dec 2026',
                    'salary' => 'Rs. 85,000.00 / month',
                ],
            ])
            ->assertRedirect();

        $draft = HrGeneratedDocument::firstOrFail();
        $this->assertNull($draft->document_number);
        $this->assertSame(HrGeneratedDocument::STATUS_DRAFT, $draft->status);

        // Edit draft -> update designation & check multi-page corporate letter PDF compiles
        $this->actingAs($this->hrExecutive)
            ->put(route('admin.hr.documents.update', $draft), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Ananya Sen',
                    'employee_designation' => 'Principal QA Architect',
                    'employee_address' => 'Sector 62, Noida, UP',
                    'employee_phone' => '+91 98100 11223',
                    'reporting_manager' => 'Rajesh Chaudhary',
                    'joining_date' => '15 Dec 2026',
                    'salary' => 'Rs. 85,000.00 / month',
                    'probation_period' => '',
                    'working_days' => '',
                    'working_hours' => '',
                ],
            ])
            ->assertRedirect();

        $draft->refresh();
        $this->assertSame('RSOT/HR/OFFER/2026/0001', $draft->document_number);
        $this->assertStringContainsString('Principal QA Architect', $draft->rendered_body_html);
        // Empty overrides must still populate Probation, Working Days, Working Hours from HR settings
        $this->assertStringContainsString('3 Months', $draft->rendered_body_html);
        $this->assertStringContainsString('Monday to Friday', $draft->rendered_body_html);
        $this->assertStringContainsString('09:30 AM to 06:30 PM IST', $draft->rendered_body_html);

        // Sequence generator produces strictly monotonic unique numbers
        /** @var DocumentNumberGeneratorService $numbers */
        $numbers = app(DocumentNumberGeneratorService::class);
        $n2 = $numbers->nextNumber($offerType);
        $n3 = $numbers->nextNumber($offerType);
        $this->assertSame('RSOT/HR/OFFER/2026/0002', $n2);
        $this->assertSame('RSOT/HR/OFFER/2026/0003', $n3);

        // Render A4 corporate letter PDF cleanly via Dompdf & embeds Authorized Signatory + Letterhead + Footer + Watermark
        $letterHtml = app(HrDocumentPdfService::class)->renderHtmlDocument($draft);
        $this->assertStringContainsString('data:image/jpeg;base64,', $letterHtml);
        $this->assertStringContainsString('data:image/svg+xml;base64,', $letterHtml);
        $this->assertStringContainsString('letter-watermark', $letterHtml);
        $this->assertStringContainsString('U62012UP2025PTC222598', $letterHtml);
        $this->assertStringContainsString('www.rsorangetech.com', $letterHtml);
        $this->assertStringContainsString('hr@rsorangetech.com', $letterHtml);
        $this->assertStringContainsString('BRANCH:', $letterHtml);
        $this->assertStringContainsString('doc-heading-banner', $letterHtml);
        $this->assertStringContainsString('hr-sign-block', $letterHtml);
        $this->assertStringContainsString('CANDIDATE ACCEPTANCE DECLARATION', $letterHtml);
        $this->assertStringContainsString('Compensation &amp; Salary Structure', $letterHtml);
        $this->assertStringContainsString('Conflict of Interest', $letterHtml);
        $this->assertStringContainsString('Full and Final Settlement', $letterHtml);
        $this->assertStringContainsString('will not be withheld solely due to pending administrative handover formalities', $letterHtml);
        $this->assertStringNotContainsString('{{', $letterHtml);

        $branding = app(\App\Services\HrDocuments\CompanyBrandingResolver::class);
        $portraitSvg = base64_decode(str_replace('data:image/svg+xml;base64,', '', $branding->stylizedWatermarkDataUri(700, 840)), true);
        $landscapeSvg = base64_decode(str_replace('data:image/svg+xml;base64,', '', $branding->stylizedWatermarkDataUri(1000, 700)), true);
        $this->assertIsString($portraitSvg);
        $this->assertIsString($landscapeSvg);
        $this->assertStringContainsString('>R</text>', $portraitSvg);
        $this->assertStringContainsString('>S</text>', $portraitSvg);
        $this->assertStringContainsString('stroke="#FFFFFF"', $portraitSvg);
        $this->assertStringContainsString('>R</text>', $landscapeSvg);
        $this->assertStringContainsString('>S</text>', $landscapeSvg);

        $pdfBytes = app(HrDocumentPdfService::class)->renderPdfBytes($draft);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);
    }

    public function test_enhanced_offer_letter_salary_options_approval_acceptance_revision_and_security(): void
    {
        Storage::fake('local');

        $offerType = HrDocumentType::where('code', 'EMP_OFFER')->firstOrFail();
        $offerTemplate = HrDocumentTemplate::where('document_type_id', $offerType->id)->firstOrFail();

        $oldDept = Department::create(['name' => 'Legacy Systems', 'code' => 'LEG']);
        $oldDesig = Designation::create(['name' => 'Junior Associate', 'code' => 'JRA', 'department_id' => $oldDept->id]);

        $emp = Employee::create([
            'employee_code' => 'EMP-701',
            'first_name' => 'Rohan',
            'last_name' => 'Mehta',
            'email' => 'rohan.mehta@rsorangetech.test',
            'phone' => '+91 98111 22334',
            'address' => 'Sector 62, Noida, Uttar Pradesh',
            'department_id' => $oldDept->id,
            'designation_id' => $oldDesig->id,
            'joining_date' => '2027-01-05',
            'salary_monthly' => 60000,
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        SalaryStructure::create([
            'employee_id' => $emp->id,
            'revision_number' => 1,
            'structure_name' => 'Standard Tech Band',
            'effective_from' => '2027-01-01',
            'is_current' => true,
            'basic_salary' => 30000,
            'hra' => 15000,
            'conveyance_allowance' => 5000,
            'medical_allowance' => 2500,
            'special_allowance' => 7500,
            'gross_monthly_salary' => 60000,
        ]);

        // 1. Auto-load includes salary structure components + website/employment metadata
        $this->actingAs($this->hrExecutive)
            ->getJson(route('admin.hr.documents.wizard.recipient', $emp))
            ->assertOk()
            ->assertJsonFragment([
                'employment_type' => 'Full Time',
                'salary_presentation' => 'annual_ctc',
                'annual_ctc' => 'Rs. 720,000.00 / annum',
                'basic_salary' => 'Rs. 30,000.00',
                'hra' => 'Rs. 15,000.00',
                'allowances' => 'Rs. 15,000.00',
            ]);

        // 2. Create Option B (Annual CTC + Breakup) offer letter, leaving optional probation/working hours empty cleanly
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'acceptance_deadline' => '2026-12-16',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Rohan Mehta',
                    'employee_designation' => 'Backend Engineer',
                    'employee_department' => 'Platform Engineering',
                    'reporting_manager' => 'Rajesh Chaudhary',
                    'employment_type' => 'Full Time',
                    'joining_date' => '05 Jan 2027',
                    'salary_presentation' => 'annual_ctc',
                    'salary' => '60000',
                    'annual_ctc' => '720000',
                    'basic_salary' => '30000',
                    'hra' => '15000',
                    'allowances' => '15000',
                ],
            ])
            ->assertRedirect();

        $offer = HrGeneratedDocument::latest('id')->firstOrFail();
        $this->assertSame(HrGeneratedDocument::STATUS_SUBMITTED, $offer->status);
        $this->assertSame(HrGeneratedDocument::ACCEPTANCE_PENDING, $offer->acceptance_status);
        $this->assertStringContainsString('Compensation Component', $offer->rendered_body_html);
        $this->assertStringContainsString('Backend Engineer', $offer->rendered_body_html);
        $this->assertStringContainsString('Platform Engineering', $offer->rendered_body_html);
        $this->assertStringNotContainsString('Legacy Systems', $offer->rendered_body_html);
        $this->assertStringNotContainsString('Junior Associate', $offer->rendered_body_html);
        $this->assertStringContainsString('Rs. 720,000.00 / annum', $offer->rendered_body_html);
        $this->assertStringContainsString('16 Dec 2026', $offer->rendered_body_html);
        $this->assertStringContainsString('Status: <strong>Pending Approval</strong>', $offer->rendered_body_html);
        $this->assertStringNotContainsString('{{', $offer->rendered_body_html);

        // Annual CTC alone auto-calculates Monthly Gross, Basic (50%), HRA (25%), and Allowances (25%)
        $resolver = app(\App\Services\HrDocuments\TemplateVariableResolverService::class);
        $autoCalc = $resolver->buildContext($emp, null, [
            'annual_ctc' => '1200000',
        ]);
        $this->assertSame('Rs. 1,200,000.00 / annum', $autoCalc['annual_ctc']);
        $this->assertSame('Rs. 100,000.00 / month', $autoCalc['monthly_salary']);
        $this->assertSame('Rs. 50,000.00', $autoCalc['basic_salary']);
        $this->assertSame('Rs. 25,000.00', $autoCalc['hra']);
        $this->assertSame('Rs. 25,000.00', $autoCalc['allowances']);
        $this->assertStringContainsString('Compensation Component', $autoCalc['salary_structure']);

        // 3. Authorization security: HR Executive cannot approve/issue; unrelated employee cannot download
        $hrManager = $this->hrManager;
        $otherEmpUser = $this->makeUser('other-emp-offer@rsorangetech.test', 'employee');

        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.approve', $offer))
            ->assertForbidden();
        $this->actingAs($otherEmpUser)
            ->get(route('admin.hr.documents.download', $offer))
            ->assertForbidden();

        // 4. HR Manager reviews -> approves -> issues -> records Candidate Acceptance
        $this->actingAs($hrManager)
            ->post(route('admin.hr.documents.review', $offer))
            ->assertRedirect();
        $this->actingAs($hrManager)
            ->post(route('admin.hr.documents.approve', $offer))
            ->assertRedirect();
        $this->actingAs($hrManager)
            ->post(route('admin.hr.documents.issue', $offer))
            ->assertRedirect();

        $offer->refresh();
        $this->assertSame(HrGeneratedDocument::STATUS_ISSUED, $offer->status);
        $this->assertNotNull($offer->issued_at);

        $this->actingAs($hrManager)
            ->post(route('admin.hr.documents.acceptance', $offer), [
                'acceptance_status' => HrGeneratedDocument::ACCEPTANCE_ACCEPTED,
                'acceptance_remarks' => 'Signed PDF received via email',
            ])
            ->assertRedirect();

        $offer->refresh();
        $this->assertSame(HrGeneratedDocument::ACCEPTANCE_ACCEPTED, $offer->acceptance_status);
        $this->assertNotNull($offer->accepted_at);
        $this->assertStringContainsString('Status: <strong>Accepted</strong>', $offer->rendered_body_html);
        $this->assertFalse($offer->isEditable());

        // Accepted/Issued offer cannot be edited directly
        $this->actingAs($hrManager)
            ->get(route('admin.hr.documents.edit', $offer))
            ->assertForbidden();

        // 5. Revision creates editable v2; issuing v2 marks v1 superseded
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.revise', $offer), [
                'revision_reason' => 'Updated joining date by 1 week',
            ])
            ->assertRedirect();

        $v2 = HrGeneratedDocument::latest('id')->firstOrFail();
        $this->assertSame(2, $v2->revision_number);
        $this->assertSame($offer->id, $v2->supersedes_document_id);

        $this->actingAs($hrManager)
            ->put(route('admin.hr.documents.update', $v2), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Rohan Mehta',
                    'employee_designation' => 'Backend Engineer',
                    'reporting_manager' => 'Rajesh Chaudhary',
                    'joining_date' => '12 Jan 2027',
                    'salary' => '65000',
                ],
            ])
            ->assertRedirect();

        $this->actingAs($hrManager)->post(route('admin.hr.documents.approve', $v2))->assertRedirect();
        $this->actingAs($hrManager)->post(route('admin.hr.documents.issue', $v2))->assertRedirect();

        $offer->refresh();
        $this->assertSame(HrGeneratedDocument::STATUS_SUPERSEDED, $offer->status);
        $this->assertSame($v2->id, $offer->superseded_by_document_id);
    }

    public function test_offer_letter_v2_hr_settings_statutory_salary_roles_existing_immutability_and_audit(): void
    {
        Storage::fake('local');
        $this->seed(LeaveTypeSeeder::class);
        $this->seed(PayrollConfigurationSeeder::class);

        HrConfiguration::current();
        $offerType = HrDocumentType::where('code', 'EMP_OFFER')->firstOrFail();
        $offerTemplate = HrDocumentTemplate::where('document_type_id', $offerType->id)->firstOrFail();

        $mgr = Employee::create([
            'employee_code' => 'EMP-900',
            'first_name' => 'Rajesh',
            'last_name' => 'Chaudhary',
            'email' => 'rajesh.dir@rsorangetech.test',
            'phone' => '+91 98100 00002',
            'address' => 'Greater Noida, UP',
            'joining_date' => '2024-01-01',
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        $incompleteEmp = Employee::create([
            'employee_code' => 'EMP-902',
            'first_name' => 'Incomplete',
            'last_name' => 'Candidate',
            'email' => 'incomplete@rsorangetech.test',
            'joining_date' => '2027-02-01',
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        // Submitting an Offer Letter with missing mandatory details fails validation before PDF generation
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'employee',
                'employee_id' => $incompleteEmp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Incomplete Candidate',
                    'employee_designation' => 'Software Developer',
                ],
            ])
            ->assertSessionHasErrors([
                'overrides.employee_address',
                'overrides.employee_phone',
                'overrides.reporting_manager',
                'overrides.annual_ctc',
            ]);

        // Pre-onboarding / general candidate Offer Letter missing joining date & contact still fails validation,
        // while Employee ID remains optional for candidates not yet onboarded.
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'general',
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'New Candidate',
                    'employee_designation' => 'Software Developer',
                ],
            ])
            ->assertSessionHasErrors([
                'overrides.employee_address',
                'overrides.employee_phone',
                'overrides.reporting_manager',
                'overrides.joining_date',
                'overrides.annual_ctc',
            ])
            ->assertSessionDoesntHaveErrors(['overrides.employee_id']);

        // Pre-onboarding / general candidate Offer Letter succeeds without Employee ID using personal email
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'general',
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Vikram Verma',
                    'employee_email' => 'vikram.verma.personal@gmail.com',
                    'employee_phone' => '+91 98111 44556',
                    'employee_address' => 'Vaishali, Ghaziabad, UP 201010',
                    'employee_designation' => 'Software Developer',
                    'employee_department' => 'Software Engineering',
                    'reporting_manager' => 'Rajesh Chaudhary',
                    'joining_date' => '2027-02-15',
                    'annual_ctc' => '720000',
                ],
            ])
            ->assertRedirect();

        $candidateOffer = HrGeneratedDocument::where('recipient_name', 'Vikram Verma')->firstOrFail();
        $this->assertNull($candidateOffer->employee_id);
        $this->assertNull($candidateOffer->recipient_code);
        $this->assertSame('vikram.verma.personal@gmail.com', $candidateOffer->recipient_email);
        $this->assertStringContainsString('To be assigned on joining', $candidateOffer->rendered_body_html);
        $this->assertStringNotContainsString('Vikram Verma</strong> ()', $candidateOffer->rendered_body_html);

        $emp = Employee::create([
            'employee_code' => 'EMP-901',
            'first_name' => 'Kavya',
            'last_name' => 'Nair',
            'email' => 'kavya.nair@rsorangetech.test',
            'phone' => '+91 98222 33445',
            'address' => 'Sector 18, Noida, Uttar Pradesh',
            'reporting_manager_id' => $mgr->id,
            'joining_date' => '2027-02-01',
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        SalaryStructure::create([
            'employee_id' => $emp->id,
            'revision_number' => 1,
            'structure_name' => 'DevOps Band A',
            'effective_from' => '2027-02-01',
            'is_current' => true,
            'basic_salary' => 30000,
            'hra' => 15000,
            'special_allowance' => 15000,
            'gross_monthly_salary' => 60000,
            'pf_applicable' => true,
            'esi_applicable' => false,
            'pt_applicable' => true,
            'tds_applicable' => false,
        ]);

        // 1. Verify default 3-month probation, 60-day notice, configurable probation notice, CTC vs Gross vs Net Take-Home & DevOps responsibilities
        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'acceptance_deadline' => '2026-12-16',
                'action' => 'submit',
                'overrides' => [
                    'employee_name' => 'Kavya Nair',
                    'employee_designation' => 'DevOps & Cloud Engineer',
                    'employee_department' => 'DevOps & Cloud Infrastructure',
                    'employment_type' => 'Full Time',
                    'joining_date' => '01 Feb 2027',
                    'pf_applicable' => '1',
                    'pt_applicable' => '1',
                    'esi_applicable' => '0',
                ],
            ])
            ->assertRedirect();

        $firstOffer = HrGeneratedDocument::latest('id')->firstOrFail();
        $body = $firstOffer->rendered_body_html;

        // Employment table, policies & no duplicate photo line or Test Address
        $this->assertStringContainsString('3 Months', $body);
        $this->assertStringContainsString('60 Calendar Days', $body);
        $this->assertStringContainsString('15 Calendar Days', $body);
        $this->assertStringContainsString('never automatic', $body);
        $this->assertStringContainsString('Casual Leave: 12 days/year', $body);
        $this->assertStringContainsString('CI/CD pipeline implementation', $body);
        $this->assertStringContainsString('pre-existing personal intellectual property', $body);
        $this->assertStringContainsString('will not be withheld solely due to pending', $body);
        $this->assertStringContainsString('Total Gross Salary (Subtotal A)', $body);
        $this->assertStringContainsString('Total CTC (A + B)', $body);
        $this->assertStringContainsString('Estimated Take-Home', $body);
        $this->assertStringNotContainsString('Two recent passport-size photographs', $body);
        $this->assertSame(1, substr_count(strtolower($body), 'passport-size photographs'));
        $this->assertStringNotContainsString('Test Address', $body);

        // Distinguish CTC (61,800/mo = 741,600/yr with 1,800 Employer PF) vs Gross (60,000) vs Net Take-Home (60,000 - 1,800 PF - 200 PT = 58,000)
        $this->assertStringContainsString('Rs. 741,600.00 / annum', $body);
        $this->assertStringContainsString('Rs. 60,000.00 / month', $body);
        $this->assertStringContainsString('Rs. 58,000.00 / month', $body);
        $this->assertStringContainsString('Employer Provident Fund (EPF)', $body);

        // Generating PDF must NEVER auto-mark accepted
        $this->actingAs($this->hrManager)->get(route('admin.hr.documents.pdf', $firstOffer))->assertOk();
        $firstOffer->refresh();
        $this->assertNotSame(HrGeneratedDocument::ACCEPTANCE_ACCEPTED, $firstOffer->acceptance_status);

        // Approve, issue, and verify Sent transition + Audit log
        $this->actingAs($this->hrManager)->post(route('admin.hr.documents.approve', $firstOffer))->assertRedirect();
        $this->actingAs($this->hrManager)->post(route('admin.hr.documents.issue', $firstOffer))->assertRedirect();
        $this->actingAs($this->hrManager)->post(route('admin.hr.documents.mark-sent', $firstOffer))->assertRedirect();
        $firstOffer->refresh();
        $this->assertSame(HrGeneratedDocument::ACCEPTANCE_SENT, $firstOffer->acceptance_status);
        $this->assertNotNull($firstOffer->sent_at);

        // Without statutory flags & no custom deductions, zero flat Rs. 2,000 deduction is invented
        $resolver = app(\App\Services\HrDocuments\TemplateVariableResolverService::class);
        $noStatutoryCtx = $resolver->buildContext(null, null, [
            'annual_ctc' => '600000',
            'pf_applicable' => '0',
            'esi_applicable' => '0',
            'pt_applicable' => '0',
        ]);
        $this->assertSame('', $noStatutoryCtx['deductions']);
        $this->assertSame('Rs. 50,000.00 / month', $noStatutoryCtx['net_take_home']);

        // Project Manager designation gets PM responsibilities
        $pmCtx = $resolver->buildContext(null, null, [
            'employee_designation' => 'Project Manager',
        ]);
        $this->assertStringContainsString('End-to-end project planning', $pmCtx['role_responsibilities']);

        // 2. Update HR Settings -> existing offer letter stays unchanged; new offer letter uses updated settings
        $originalSnapshotHtml = $firstOffer->rendered_body_html;

        $this->actingAs($this->hrManager)
            ->put(route('admin.hr.settings.update'), [
                'work_start_time' => '10:00',
                'work_end_time' => '19:00',
                'grace_minutes' => 15,
                'half_day_hours' => 4.5,
                'full_day_hours' => 8.0,
                'weekly_off_days' => ['sunday'],
                'allow_wfh' => '0',
                'require_manager_approval_for_leave' => '1',
                'require_hr_approval_for_leave' => '1',
                'probation_period_months' => 6,
                'probation_notice_days' => 30,
                'notice_period_days' => 45,
                'lunch_break_timings' => '01:30 PM to 02:15 PM IST',
                'offer_validity_days' => 10,
            ])
            ->assertRedirect();

        $this->assertTrue(AuditLog::where('action', 'hr_settings_updated')->exists());

        $this->actingAs($this->hrExecutive)
            ->post(route('admin.hr.documents.store'), [
                'recipient_type' => 'employee',
                'employee_id' => $emp->id,
                'document_type_id' => $offerType->id,
                'template_id' => $offerTemplate->id,
                'issue_date' => '2026-12-09',
                'action' => 'save_draft',
                'overrides' => [
                    'employee_name' => 'Kavya Nair',
                    'employee_designation' => 'Project Manager',
                    'employee_department' => 'Project & Product Management',
                ],
            ])
            ->assertRedirect();

        $secondOffer = HrGeneratedDocument::latest('id')->firstOrFail();
        $this->assertStringContainsString('6 Months', $secondOffer->rendered_body_html);
        $this->assertStringContainsString('45 Calendar Days', $secondOffer->rendered_body_html);
        $this->assertStringContainsString('30 Calendar Days', $secondOffer->rendered_body_html);
        $this->assertStringContainsString('Monday to Saturday', $secondOffer->rendered_body_html);
        $this->assertStringContainsString('01:30 PM to 02:15 PM IST', $secondOffer->rendered_body_html);

        // Previously issued offer letter remains completely untouched
        $firstOffer->refresh();
        $this->assertSame($originalSnapshotHtml, $firstOffer->rendered_body_html);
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
