<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Employee;
use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentType;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrDocumentConfigController extends Controller
{
    public function types(Request $request): View
    {
        $categoryId = $request->integer('category_id');

        $query = HrDocumentType::query()
            ->with(['category', 'defaultTemplate'])
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        return view('admin.hr.documents.config.types', [
            'documentTypes' => $query->paginate(25)->withQueryString(),
            'categories' => HrDocumentCategory::orderBy('sort_order')->get(),
            'templates' => HrDocumentTemplate::where('is_active', true)->orderBy('name')->get(),
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function storeType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:hr_document_categories,id'],
            'code' => ['nullable', 'string', 'max:50', 'unique:hr_document_types,code'],
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
            'number_prefix' => ['required', 'string', 'max:50'],
            'number_format' => ['required', 'string', 'max:80'],
            'year_mode' => ['required', Rule::in(array_keys(HrDocumentType::YEAR_MODES))],
            'sequence_padding' => ['required', 'integer', 'min:3', 'max:8'],
            'recipient_scope' => ['required', Rule::in(array_keys(HrDocumentType::RECIPIENT_SCOPES))],
            'approval_levels' => ['required', 'integer', 'min:1', 'max:3'],
            'requires_approval' => ['nullable', 'boolean'],
            'is_confidential' => ['nullable', 'boolean'],
            'portal_visible' => ['nullable', 'boolean'],
            'allow_stamp' => ['nullable', 'boolean'],
        ]);

        $code = strtoupper(! empty($validated['code']) ? $validated['code'] : Str::slug($validated['name'], '_'));
        $slug = Str::slug($validated['name']);
        if (HrDocumentType::where('slug', $slug)->exists()) {
            $slug .= '-'.strtolower(Str::random(4));
        }

        $docType = HrDocumentType::create([
            'category_id' => $validated['category_id'],
            'code' => substr($code, 0, 50),
            'name' => $validated['name'],
            'slug' => substr($slug, 0, 100),
            'description' => $validated['description'] ?? null,
            'number_prefix' => strtoupper(trim($validated['number_prefix'])),
            'number_format' => trim($validated['number_format']),
            'year_mode' => $validated['year_mode'],
            'sequence_padding' => $validated['sequence_padding'],
            'recipient_scope' => $validated['recipient_scope'],
            'requires_approval' => (bool) ($validated['requires_approval'] ?? false),
            'approval_levels' => $validated['approval_levels'],
            'is_confidential' => (bool) ($validated['is_confidential'] ?? false),
            'portal_visible' => (bool) ($validated['portal_visible'] ?? false),
            'allow_stamp' => (bool) ($validated['allow_stamp'] ?? false),
            'is_system' => false,
            'is_active' => true,
        ]);

        AuditLogger::log('hr_document_type_created', $docType, "Created HR document type {$docType->name} ({$docType->code})");

        return back()->with('status', "Document type '{$docType->name}' added.");
    }

    public function updateType(Request $request, HrDocumentType $type): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'number_prefix' => ['required', 'string', 'max:50'],
            'number_format' => ['required', 'string', 'max:80'],
            'year_mode' => ['required', Rule::in(array_keys(HrDocumentType::YEAR_MODES))],
            'sequence_padding' => ['required', 'integer', 'min:3', 'max:8'],
            'recipient_scope' => ['required', Rule::in(array_keys(HrDocumentType::RECIPIENT_SCOPES))],
            'approval_levels' => ['required', 'integer', 'min:1', 'max:3'],
            'default_template_id' => ['nullable', 'integer', 'exists:hr_document_templates,id'],
            'requires_approval' => ['nullable', 'boolean'],
            'is_confidential' => ['nullable', 'boolean'],
            'portal_visible' => ['nullable', 'boolean'],
            'allow_stamp' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $type->update([
            'name' => $validated['name'],
            'number_prefix' => strtoupper(trim($validated['number_prefix'])),
            'number_format' => trim($validated['number_format']),
            'year_mode' => $validated['year_mode'],
            'sequence_padding' => $validated['sequence_padding'],
            'recipient_scope' => $validated['recipient_scope'],
            'approval_levels' => $validated['approval_levels'],
            'default_template_id' => $validated['default_template_id'] ?? null,
            'requires_approval' => $request->boolean('requires_approval'),
            'is_confidential' => $request->boolean('is_confidential'),
            'portal_visible' => $request->boolean('portal_visible'),
            'allow_stamp' => $request->boolean('allow_stamp'),
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLogger::log('hr_document_type_updated', $type, "Updated HR document type {$type->code}");

        return back()->with('status', "Configuration updated for '{$type->name}'.");
    }

    public function signatories(): View
    {
        return view('admin.hr.documents.config.signatories', [
            'signatories' => HrDocumentSignatory::with('employee')->orderByDesc('is_default')->orderBy('name')->get(),
            'employees' => Employee::whereIn('employment_status', ['active', 'probation'])->orderBy('first_name')->get(),
        ]);
    }

    public function storeSignatory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'name' => ['required', 'string', 'max:140'],
            'designation' => ['required', 'string', 'max:140'],
            'email' => ['nullable', 'email', 'max:160'],
            'signature' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'stamp' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $sigPath = null;
        if ($request->hasFile('signature')) {
            $sigPath = $request->file('signature')->store('hr-signatories/signatures', 'local');
        }

        $stampPath = null;
        if ($request->hasFile('stamp')) {
            $stampPath = $request->file('stamp')->store('hr-signatories/stamps', 'local');
        }

        if ($request->boolean('is_default')) {
            HrDocumentSignatory::query()->update(['is_default' => false]);
        }

        $signatory = HrDocumentSignatory::create([
            'employee_id' => $validated['employee_id'] ?? null,
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'email' => $validated['email'] ?? null,
            'signature_path' => $sigPath,
            'stamp_path' => $stampPath,
            'is_default' => $request->boolean('is_default'),
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        AuditLogger::log('hr_signatory_created', $signatory, "Created authorized signatory {$signatory->name}");

        return back()->with('status', "Signatory '{$signatory->name}' added securely.");
    }

    public function toggleSignatory(HrDocumentSignatory $signatory): RedirectResponse
    {
        $signatory->update(['is_active' => ! $signatory->is_active]);

        return back()->with('status', "Signatory '{$signatory->name}' status updated.");
    }

    public function streamAsset(HrDocumentSignatory $signatory, string $kind): StreamedResponse
    {
        $path = $kind === 'stamp' ? $signatory->stamp_path : $signatory->signature_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }
}
