<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Employee;
use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentTemplateVersion;
use App\Models\HrDocuments\HrDocumentType;
use App\Services\HrDocuments\CompanyBrandingResolver;
use App\Services\HrDocuments\TemplateVariableResolverService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HrDocumentTemplateController extends Controller
{
    public function __construct(
        protected TemplateVariableResolverService $resolver,
        protected CompanyBrandingResolver $branding
    ) {}

    public function index(Request $request): View
    {
        $categoryId = $request->integer('category_id');
        $typeId = $request->integer('document_type_id');
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $query = HrDocumentTemplate::query()
            ->with(['category', 'documentType', 'activeVersion', 'signatory'])
            ->latest('id');

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }
        if ($typeId > 0) {
            $query->where('document_type_id', $typeId);
        }
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('documentType', fn ($tq) => $tq->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.hr.documents.templates.index', [
            'templates' => $query->paginate(18)->withQueryString(),
            'categories' => HrDocumentCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'documentTypes' => HrDocumentType::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'filters' => [
                'category_id' => $categoryId,
                'document_type_id' => $typeId,
                'status' => $status,
                'q' => $search,
            ],
            'stats' => [
                'total' => HrDocumentTemplate::count(),
                'active' => HrDocumentTemplate::where('is_active', true)->count(),
                'versions' => HrDocumentTemplateVersion::count(),
                'types' => HrDocumentType::where('is_active', true)->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $selectedTypeId = $request->integer('document_type_id');
        $documentTypes = HrDocumentType::with('category')->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.hr.documents.templates.form', [
            'template' => new HrDocumentTemplate([
                'page_size' => 'A4',
                'orientation' => 'portrait',
                'show_logo' => true,
                'show_header' => true,
                'show_footer' => true,
                'show_stamp' => true,
                'is_active' => true,
                'document_type_id' => $selectedTypeId ?: null,
            ]),
            'version' => new HrDocumentTemplateVersion([
                'subject_line' => '{{document_number}} — Official Document',
                'body_html' => "<p>Dear <strong>{{employee_name}}</strong>,</p>\n<p>Please update this template content using the variable chips on the right.</p>\n{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}",
            ]),
            'categories' => HrDocumentCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'documentTypes' => $documentTypes,
            'signatories' => HrDocumentSignatory::where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get(),
            'variableCatalog' => $this->resolver->catalog(),
            'versions' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTemplate($request);
        $docType = HrDocumentType::findOrFail($validated['document_type_id']);

        $template = DB::transaction(function () use ($validated, $docType): HrDocumentTemplate {
            $code = ! empty($validated['code']) ? $validated['code'] : $this->generateTemplateCode($docType->code);

            if (! empty($validated['is_default'])) {
                HrDocumentTemplate::where('document_type_id', $docType->id)->update(['is_default' => false]);
            }

            $template = HrDocumentTemplate::create([
                'category_id' => $docType->category_id,
                'document_type_id' => $docType->id,
                'signatory_id' => $validated['signatory_id'] ?? null,
                'code' => $code,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'page_size' => $validated['page_size'] ?? 'A4',
                'orientation' => $validated['orientation'] ?? 'portrait',
                'is_default' => (bool) ($validated['is_default'] ?? false),
                'requires_approval' => $validated['requires_approval'] ?? null,
                'approval_levels' => $validated['approval_levels'] ?? null,
                'show_logo' => (bool) ($validated['show_logo'] ?? false),
                'show_header' => (bool) ($validated['show_header'] ?? false),
                'show_footer' => (bool) ($validated['show_footer'] ?? false),
                'show_stamp' => (bool) ($validated['show_stamp'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $version = HrDocumentTemplateVersion::create([
                'template_id' => $template->id,
                'version_number' => 1,
                'subject_line' => $validated['subject_line'],
                'header_html' => ! empty($validated['header_html']) ? $this->resolver->sanitizeHtml($validated['header_html']) : null,
                'body_html' => $this->resolver->sanitizeHtml($validated['body_html']),
                'footer_html' => ! empty($validated['footer_html']) ? $this->resolver->sanitizeHtml($validated['footer_html']) : null,
                'custom_css' => $validated['custom_css'] ?? null,
                'optional_fields_schema' => $this->parseOptionalFields($validated['optional_fields'] ?? []),
                'change_notes' => ! empty($validated['change_notes']) ? $validated['change_notes'] : 'Initial template version v1',
                'is_published' => true,
                'created_by' => Auth::id(),
            ]);

            $template->update(['active_version_id' => $version->id]);

            if ($template->is_default) {
                $docType->update(['default_template_id' => $template->id]);
            }

            AuditLogger::log('hr_document_template_created', $template, "Created template {$template->code} ({$template->name})");

            return $template;
        });

        return redirect()
            ->route('admin.hr.documents.templates.edit', $template)
            ->with('status', "Template '{$template->name}' (v1) created successfully.");
    }

    public function edit(HrDocumentTemplate $template): View
    {
        $template->load(['category', 'documentType', 'activeVersion', 'versions.creator']);

        return view('admin.hr.documents.templates.form', [
            'template' => $template,
            'version' => $template->activeVersion ?? $template->versions->first(),
            'categories' => HrDocumentCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'documentTypes' => HrDocumentType::with('category')->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'signatories' => HrDocumentSignatory::where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get(),
            'variableCatalog' => $this->resolver->catalog(),
            'versions' => $template->versions,
        ]);
    }

    public function update(Request $request, HrDocumentTemplate $template): RedirectResponse
    {
        $validated = $this->validateTemplate($request, $template);
        $docType = HrDocumentType::findOrFail($validated['document_type_id']);

        $newVersion = DB::transaction(function () use ($validated, $docType, $template): HrDocumentTemplateVersion {
            if (! empty($validated['is_default'])) {
                HrDocumentTemplate::where('document_type_id', $docType->id)
                    ->where('id', '!=', $template->id)
                    ->update(['is_default' => false]);
            }

            $template->update([
                'category_id' => $docType->category_id,
                'document_type_id' => $docType->id,
                'signatory_id' => $validated['signatory_id'] ?? null,
                'code' => ! empty($validated['code']) ? $validated['code'] : $template->code,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'page_size' => $validated['page_size'] ?? 'A4',
                'orientation' => $validated['orientation'] ?? 'portrait',
                'is_default' => (bool) ($validated['is_default'] ?? false),
                'requires_approval' => $validated['requires_approval'] ?? null,
                'approval_levels' => $validated['approval_levels'] ?? null,
                'show_logo' => (bool) ($validated['show_logo'] ?? false),
                'show_header' => (bool) ($validated['show_header'] ?? false),
                'show_footer' => (bool) ($validated['show_footer'] ?? false),
                'show_stamp' => (bool) ($validated['show_stamp'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'updated_by' => Auth::id(),
            ]);

            $nextVerNum = ((int) $template->versions()->max('version_number')) + 1;

            $version = HrDocumentTemplateVersion::create([
                'template_id' => $template->id,
                'version_number' => $nextVerNum,
                'subject_line' => $validated['subject_line'],
                'header_html' => ! empty($validated['header_html']) ? $this->resolver->sanitizeHtml($validated['header_html']) : null,
                'body_html' => $this->resolver->sanitizeHtml($validated['body_html']),
                'footer_html' => ! empty($validated['footer_html']) ? $this->resolver->sanitizeHtml($validated['footer_html']) : null,
                'custom_css' => $validated['custom_css'] ?? null,
                'optional_fields_schema' => $this->parseOptionalFields($validated['optional_fields'] ?? []),
                'change_notes' => ! empty($validated['change_notes']) ? $validated['change_notes'] : "Updated template to v{$nextVerNum}",
                'is_published' => true,
                'created_by' => Auth::id(),
            ]);

            $template->update(['active_version_id' => $version->id]);

            if ($template->is_default) {
                $docType->update(['default_template_id' => $template->id]);
            }

            AuditLogger::log('hr_document_template_updated', $template, "Updated template {$template->code} to v{$nextVerNum}");

            return $version;
        });

        return redirect()
            ->route('admin.hr.documents.templates.edit', $template)
            ->with('status', "Template '{$template->name}' saved as version v{$newVersion->version_number}.");
    }

    public function duplicate(HrDocumentTemplate $template): RedirectResponse
    {
        $template->loadMissing('activeVersion');

        $copy = DB::transaction(function () use ($template): HrDocumentTemplate {
            $baseVersion = $template->activeVersion ?? $template->versions()->firstOrFail();

            $copy = HrDocumentTemplate::create([
                'category_id' => $template->category_id,
                'document_type_id' => $template->document_type_id,
                'signatory_id' => $template->signatory_id,
                'code' => $this->generateTemplateCode($template->documentType?->code ?? 'TPL'),
                'name' => $template->name.' (Copy)',
                'description' => $template->description,
                'page_size' => $template->page_size,
                'orientation' => $template->orientation,
                'is_default' => false,
                'requires_approval' => $template->requires_approval,
                'approval_levels' => $template->approval_levels,
                'show_logo' => $template->show_logo,
                'show_header' => $template->show_header,
                'show_footer' => $template->show_footer,
                'show_stamp' => $template->show_stamp,
                'is_active' => true,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $ver = HrDocumentTemplateVersion::create([
                'template_id' => $copy->id,
                'version_number' => 1,
                'subject_line' => $baseVersion->subject_line,
                'header_html' => $baseVersion->header_html,
                'body_html' => $baseVersion->body_html,
                'footer_html' => $baseVersion->footer_html,
                'custom_css' => $baseVersion->custom_css,
                'optional_fields_schema' => $baseVersion->optional_fields_schema,
                'change_notes' => "Duplicated from {$template->code} v{$baseVersion->version_number}",
                'is_published' => true,
                'created_by' => Auth::id(),
            ]);

            $copy->update(['active_version_id' => $ver->id]);

            AuditLogger::log('hr_document_template_duplicated', $copy, "Duplicated template {$template->code} to {$copy->code}");

            return $copy;
        });

        return redirect()
            ->route('admin.hr.documents.templates.edit', $copy)
            ->with('status', "Template duplicated as '{$copy->name}'.");
    }

    public function toggleActive(HrDocumentTemplate $template): RedirectResponse
    {
        $template->update([
            'is_active' => ! $template->is_active,
            'updated_by' => Auth::id(),
        ]);

        $state = $template->is_active ? 'activated' : 'deactivated';
        AuditLogger::log('hr_document_template_toggled', $template, "Template {$template->code} {$state}");

        return back()->with('status', "Template '{$template->name}' {$state}.");
    }

    public function activateVersion(HrDocumentTemplate $template, HrDocumentTemplateVersion $version): RedirectResponse
    {
        abort_unless($version->template_id === $template->id, 404);

        $template->update([
            'active_version_id' => $version->id,
            'updated_by' => Auth::id(),
        ]);

        AuditLogger::log('hr_document_template_version_activated', $template, "Switched {$template->code} active version to v{$version->version_number}");

        return back()->with('status', "Active version switched to v{$version->version_number}.");
    }

    public function preview(Request $request, HrDocumentTemplate $template): View
    {
        $template->load(['documentType', 'category', 'activeVersion', 'signatory']);
        $version = $template->activeVersion ?? $template->versions()->firstOrFail();

        $employeeId = $request->integer('employee_id');
        $employee = $employeeId > 0 ? Employee::with(['department', 'designation', 'reportingManager'])->find($employeeId) : null;

        $context = $employee
            ? $this->resolver->buildContext($employee, $template->signatory, [
                'document_number' => $template->documentType->number_prefix.'/'.now()->format('Y').'/0001',
                'internship_duration' => $request->string('internship_duration', '6 Months')->toString(),
                'experience_duration' => $request->string('experience_duration', '1 Year 6 Months')->toString(),
                'special_conditions' => $request->string('special_conditions')->toString(),
                'additional_remarks' => $request->string('additional_remarks')->toString(),
            ])
            : $this->resolver->sampleContext($template->signatory);

        return view('admin.hr.documents.templates.preview', [
            'template' => $template,
            'version' => $version,
            'company' => $this->branding->resolve(),
            'signAssets' => $this->branding->resolveSignatoryAssets($template->signatory),
            'renderedSubject' => $this->resolver->renderText($version->subject_line, $context),
            'renderedBody' => $this->resolver->renderHtml($version->body_html, $context),
            'renderedHeader' => $version->header_html ? $this->resolver->renderHtml($version->header_html, $context) : '',
            'renderedFooter' => $version->footer_html ? $this->resolver->renderHtml($version->footer_html, $context) : '',
            'context' => $context,
            'employees' => Employee::orderBy('first_name')->limit(100)->get(),
            'selectedEmployee' => $employee,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTemplate(Request $request, ?HrDocumentTemplate $existing = null): array
    {
        return $request->validate([
            'document_type_id' => ['required', 'integer', 'exists:hr_document_types,id'],
            'signatory_id' => ['nullable', 'integer', 'exists:hr_document_signatories,id'],
            'code' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('hr_document_templates', 'code')->ignore($existing?->id),
            ],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'page_size' => ['required', Rule::in(['A4', 'LETTER'])],
            'orientation' => ['required', Rule::in(['portrait', 'landscape'])],
            'is_default' => ['nullable', 'boolean'],
            'requires_approval' => ['nullable', 'boolean'],
            'approval_levels' => ['nullable', 'integer', 'min:1', 'max:3'],
            'show_logo' => ['nullable', 'boolean'],
            'show_header' => ['nullable', 'boolean'],
            'show_footer' => ['nullable', 'boolean'],
            'show_stamp' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'subject_line' => ['required', 'string', 'max:200'],
            'header_html' => ['nullable', 'string', 'max:20000'],
            'body_html' => ['required', 'string', 'max:100000'],
            'footer_html' => ['nullable', 'string', 'max:20000'],
            'custom_css' => ['nullable', 'string', 'max:10000'],
            'optional_fields' => ['nullable', 'array'],
            'optional_fields.*' => ['string', 'max:60'],
            'change_notes' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function generateTemplateCode(string $typeCode): string
    {
        $base = 'TPL-'.strtoupper(Str::slug($typeCode, '-'));
        $seq = 1;
        do {
            $candidate = $base.'-'.str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
            $seq++;
        } while (HrDocumentTemplate::withTrashed()->where('code', $candidate)->exists());

        return $candidate;
    }

    /**
     * @param  array<int, string>  $fields
     * @return array<int, string>
     */
    private function parseOptionalFields(array $fields): array
    {
        return array_values(array_unique(array_filter(array_map('trim', $fields))));
    }
}
