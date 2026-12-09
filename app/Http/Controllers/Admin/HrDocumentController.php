<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOfferAcceptanceRequest;
use App\Models\Hr\Employee;
use App\Models\HrDocuments\HrDocumentApproval;
use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentRevision;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use App\Services\HrDocuments\DocumentNumberGeneratorService;
use App\Services\HrDocuments\HrDocumentPdfService;
use App\Services\HrDocuments\TemplateVariableResolverService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrDocumentController extends Controller
{
    public function __construct(
        protected HrDocumentPdfService $pdfService,
        protected DocumentNumberGeneratorService $numbers,
        protected TemplateVariableResolverService $resolver
    ) {}

    public function index(Request $request): View
    {
        return $this->renderListing($request, 'All HR Documents', 'Centralized employee, intern, and corporate HR document workspace');
    }

    public function employeeLetters(Request $request): View
    {
        $request->merge(['scope_preset' => 'employee']);

        return $this->renderListing($request, 'Employee Letters', 'Offer, appointment, confirmation, appraisal, disciplinary, and exit letters');
    }

    public function internshipCertificates(Request $request): View
    {
        $request->merge(['scope_preset' => 'internship_trainee']);

        return $this->renderListing($request, 'Internship & Training Certificates', 'Internship offers, agreements, stipend letters, and completion certificates');
    }

    public function history(Request $request): View
    {
        return $this->renderListing($request, 'Document History & Archive', 'Complete traceability log including issued, cancelled, and superseded documents');
    }

    public function show(HrGeneratedDocument $document): View
    {
        Gate::authorize('view', $document);
        $document->load([
            'category',
            'documentType',
            'template',
            'templateVersion',
            'signatory',
            'employee.department',
            'employee.designation',
            'preparer',
            'approver',
            'issuer',
            'approvals.actor',
            'revisions.replacementDocument',
            'supersededBy',
            'supersedes',
        ]);

        return view('admin.hr.documents.show', [
            'document' => $document,
            'renderedHtmlPreview' => $this->pdfService->renderHtmlDocument($document),
        ]);
    }

    public function streamPdf(HrGeneratedDocument $document): Response|StreamedResponse
    {
        Gate::authorize('view', $document);

        if ($document->isIssued() && $document->pdf_path && Storage::disk('local')->exists($document->pdf_path)) {
            $bytes = Storage::disk('local')->get($document->pdf_path);
        } else {
            $document = $this->pdfService->generateAndStore($document);
            $bytes = Storage::disk('local')->get($document->pdf_path);
        }

        $filename = $document->pdf_filename ?: (($document->document_number ?: 'document-'.$document->id).'.pdf');

        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function downloadPdf(HrGeneratedDocument $document): StreamedResponse
    {
        Gate::authorize('downloadPdf', $document);

        if (! $document->isIssued() || ! $document->pdf_path || ! Storage::disk('local')->exists($document->pdf_path)) {
            $document = $this->pdfService->generateAndStore($document);
        }

        return Storage::disk('local')->download(
            $document->pdf_path,
            $document->pdf_filename ?: 'hr-document.pdf',
            ['X-Content-Type-Options' => 'nosniff']
        );
    }

    public function markUnderReview(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('approve', $document);
        abort_unless($document->status === HrGeneratedDocument::STATUS_SUBMITTED, 422, 'Only submitted documents can move to Under Review.');

        DB::transaction(function () use ($document, $request): void {
            $document->update(['status' => HrGeneratedDocument::STATUS_UNDER_REVIEW]);
            $this->logWorkflowAction($document, 'under_review', $request->user()->id, $request->string('remarks')->toString() ?: 'Moved to HR review');
        });

        return back()->with('status', 'Document moved to Under Review.');
    }

    public function approve(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('approve', $document);
        abort_unless(in_array($document->status, [HrGeneratedDocument::STATUS_SUBMITTED, HrGeneratedDocument::STATUS_UNDER_REVIEW], true), 422, 'Document must be submitted or under review to approve.');

        DB::transaction(function () use ($document, $request): void {
            $document->update([
                'status' => HrGeneratedDocument::STATUS_APPROVED,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);
            $this->logWorkflowAction($document, 'approved', $request->user()->id, $request->string('remarks')->toString() ?: 'Approved by HR');
            AuditLogger::log('hr_document_approved', $document, "Approved HR document {$document->document_title}");
        });

        return back()->with('status', 'Document approved and ready for official issuance.');
    }

    public function reject(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('approve', $document);
        abort_unless(in_array($document->status, [HrGeneratedDocument::STATUS_SUBMITTED, HrGeneratedDocument::STATUS_UNDER_REVIEW, HrGeneratedDocument::STATUS_APPROVED], true), 422, 'Current status cannot be rejected.');

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($document, $validated, $request): void {
            $document->update([
                'status' => HrGeneratedDocument::STATUS_REJECTED,
                'rejected_by' => $request->user()->id,
                'rejected_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);
            $this->logWorkflowAction($document, 'rejected', $request->user()->id, $validated['rejection_reason']);
            AuditLogger::log('hr_document_rejected', $document, "Rejected HR document {$document->document_title}");
        });

        return back()->with('status', 'Document returned to rejected state with remarks.');
    }

    public function issue(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('issue', $document);
        $document->loadMissing(['documentType', 'templateVersion', 'signatory']);

        if ($document->documentType?->code === 'EMP_OFFER') {
            $missing = $this->resolver->missingOfferFields($document->payload_json ?? []);
            if ($missing !== []) {
                return back()->withErrors($missing);
            }
        }

        $requiresApproval = (bool) ($document->documentType?->requires_approval ?? true);
        $allowedStatuses = $requiresApproval
            ? [HrGeneratedDocument::STATUS_APPROVED]
            : [HrGeneratedDocument::STATUS_DRAFT, HrGeneratedDocument::STATUS_SUBMITTED, HrGeneratedDocument::STATUS_UNDER_REVIEW, HrGeneratedDocument::STATUS_APPROVED];

        abort_unless(in_array($document->status, $allowedStatuses, true), 422, 'Document must be approved before issuing.');

        DB::transaction(function () use ($document, $request): void {
            $docNumber = $document->document_number ?: $this->numbers->nextNumber($document->documentType, $document->issue_date ?? now());
            $payload = $document->payload_json ?? [];
            $oldNumber = (string) ($payload['document_number'] ?? '');
            $payload['document_number'] = $docNumber;
            $payload['offer_letter_number'] = $docNumber;

            $isOffer = in_array($document->documentType?->code, ['EMP_OFFER', 'INT_OFFER'], true) || $document->acceptance_deadline !== null;
            $acceptanceStatus = $isOffer
                ? (in_array($document->acceptance_status, [HrGeneratedDocument::ACCEPTANCE_DRAFT, null, 'pending'], true)
                    ? HrGeneratedDocument::ACCEPTANCE_SENT
                    : $document->acceptance_status)
                : $document->acceptance_status;
            if ($acceptanceStatus !== null) {
                $payload['acceptance_status'] = HrGeneratedDocument::ACCEPTANCE_STATUSES[$acceptanceStatus] ?? ucfirst($acceptanceStatus);
            }
            $payload['document_version'] = 'v'.($document->templateVersion?->version_number ?? 1).'.0';

            $renderedBody = $document->rendered_body_html;
            if ($oldNumber !== '' && $oldNumber !== $docNumber) {
                $renderedBody = str_replace($oldNumber, $docNumber, $renderedBody);
            }
            if ($acceptanceStatus !== null) {
                $renderedBody = preg_replace(
                    '/Status:\s*<strong>.*?<\/strong>/',
                    'Status: <strong>'.e($payload['acceptance_status']).'</strong>',
                    $renderedBody
                ) ?? $renderedBody;
            }

            $document->update([
                'document_number' => $docNumber,
                'status' => HrGeneratedDocument::STATUS_ISSUED,
                'acceptance_status' => $acceptanceStatus,
                'payload_json' => $payload,
                'rendered_body_html' => $renderedBody,
                'issued_by' => $request->user()->id,
                'issued_at' => now(),
                'sent_at' => $isOffer ? ($document->sent_at ?? now()) : $document->sent_at,
            ]);

            if ($document->supersedes_document_id) {
                HrGeneratedDocument::where('id', $document->supersedes_document_id)
                    ->where('status', HrGeneratedDocument::STATUS_ISSUED)
                    ->update([
                        'status' => HrGeneratedDocument::STATUS_SUPERSEDED,
                        'superseded_by_document_id' => $document->id,
                    ]);
            }

            $this->pdfService->generateAndStore($document->fresh());
            $this->logWorkflowAction($document, 'issued', $request->user()->id, "Issued official document #{$docNumber}");
            AuditLogger::log('hr_document_issued', $document, "Issued HR document {$docNumber}");
        });

        return back()->with('status', 'Official document issued and signed PDF generated.');
    }

    public function markSent(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('issue', $document);
        abort_unless($document->isIssued(), 422, 'Only issued documents can be marked as Sent.');

        DB::transaction(function () use ($document, $request): void {
            $payload = $document->payload_json ?? [];
            $payload['acceptance_status'] = HrGeneratedDocument::ACCEPTANCE_STATUSES[HrGeneratedDocument::ACCEPTANCE_SENT];
            $renderedBody = preg_replace(
                '/Status:\s*<strong>.*?<\/strong>/',
                'Status: <strong>'.e($payload['acceptance_status']).'</strong>',
                $document->rendered_body_html
            ) ?? $document->rendered_body_html;

            $document->update([
                'acceptance_status' => HrGeneratedDocument::ACCEPTANCE_SENT,
                'sent_at' => $document->sent_at ?? now(),
                'payload_json' => $payload,
                'rendered_body_html' => $renderedBody,
            ]);
            $this->pdfService->generateAndStore($document->fresh());
            $this->logWorkflowAction($document, 'sent', $request->user()->id, 'Marked offer document as Sent to candidate');
            AuditLogger::log('hr_offer_marked_sent', $document, "Marked HR document {$document->document_number} as Sent");
        });

        return back()->with('status', 'Document marked as Sent to candidate.');
    }

    public function updateAcceptance(UpdateOfferAcceptanceRequest $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('approve', $document);
        abort_unless($document->isIssued(), 422, 'Candidate acceptance can only be updated on an issued offer document.');

        $validated = $request->validated();

        DB::transaction(function () use ($document, $validated, $request): void {
            $statusKey = $validated['acceptance_status'];
            $statusLabel = HrGeneratedDocument::ACCEPTANCE_STATUSES[$statusKey];
            $payload = $document->payload_json ?? [];
            $payload['acceptance_status'] = $statusLabel;

            $renderedBody = preg_replace(
                '/Status:\s*<strong>.*?<\/strong>/',
                'Status: <strong>'.e($statusLabel).'</strong>',
                $document->rendered_body_html
            ) ?? $document->rendered_body_html;

            $document->update([
                'acceptance_status' => $statusKey,
                'accepted_at' => $statusKey === HrGeneratedDocument::ACCEPTANCE_ACCEPTED ? ($document->accepted_at ?? now()) : null,
                'sent_at' => $statusKey === HrGeneratedDocument::ACCEPTANCE_SENT ? ($document->sent_at ?? now()) : $document->sent_at,
                'acceptance_remarks' => $validated['acceptance_remarks'] ?? null,
                'acceptance_updated_by' => $request->user()->id,
                'payload_json' => $payload,
                'rendered_body_html' => $renderedBody,
            ]);

            $this->pdfService->generateAndStore($document->fresh());
            $this->logWorkflowAction($document, 'acceptance_'.$statusKey, $request->user()->id, $validated['acceptance_remarks'] ?: "Candidate acceptance updated to {$statusLabel}");
            AuditLogger::log('hr_offer_acceptance_updated', $document, "Updated acceptance status to {$statusLabel} for {$document->document_number}");
        });

        return back()->with('status', 'Candidate acceptance status updated.');
    }

    public function revise(Request $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('revise', $document);

        $validated = $request->validate([
            'revision_reason' => ['required', 'string', 'max:1000'],
        ]);

        $replacement = DB::transaction(function () use ($document, $validated, $request): HrGeneratedDocument {
            $copy = HrGeneratedDocument::create([
                'document_number' => null,
                'document_title' => $document->document_title,
                'category_id' => $document->category_id,
                'document_type_id' => $document->document_type_id,
                'template_id' => $document->template_id,
                'template_version_id' => $document->template_version_id,
                'signatory_id' => $document->signatory_id,
                'recipient_type' => $document->recipient_type,
                'employee_id' => $document->employee_id,
                'recipient_name' => $document->recipient_name,
                'recipient_email' => $document->recipient_email,
                'recipient_code' => $document->recipient_code,
                'status' => HrGeneratedDocument::STATUS_DRAFT,
                'is_confidential' => $document->is_confidential,
                'portal_visible' => $document->portal_visible,
                'acceptance_status' => $document->acceptance_status ? HrGeneratedDocument::ACCEPTANCE_PENDING : null,
                'acceptance_deadline' => $document->acceptance_deadline,
                'issue_date' => now()->toDateString(),
                'effective_date' => $document->effective_date,
                'payload_json' => $document->payload_json,
                'rendered_subject' => $document->rendered_subject,
                'rendered_body_html' => $document->rendered_body_html,
                'supersedes_document_id' => $document->id,
                'revision_number' => $document->revision_number + 1,
                'prepared_by' => $request->user()->id,
            ]);

            HrDocumentRevision::create([
                'document_id' => $document->id,
                'revision_number' => $document->revision_number,
                'replacement_document_id' => $copy->id,
                'reason' => $validated['revision_reason'],
                'snapshot_html' => $document->rendered_body_html,
                'snapshot_payload' => $document->payload_json,
                'pdf_path' => $document->pdf_path,
                'created_by' => $request->user()->id,
            ]);

            $this->pdfService->generateAndStore($copy);
            AuditLogger::log('hr_document_revised', $document, "Created revision v{$copy->revision_number} from {$document->document_number}");

            return $copy;
        });

        return redirect()
            ->route('admin.hr.documents.edit', $replacement)
            ->with('status', "Created editable revision draft (v{$replacement->revision_number}) from {$document->document_number}.");
    }

    private function logWorkflowAction(HrGeneratedDocument $document, string $action, int $actorId, string $remarks): void
    {
        HrDocumentApproval::create([
            'document_id' => $document->id,
            'step_order' => ((int) $document->approvals()->max('step_order')) + 1,
            'action' => $action,
            'actor_id' => $actorId,
            'remarks' => $remarks,
            'acted_at' => now(),
        ]);
    }

    private function renderListing(Request $request, string $heading, string $subtitle): View
    {
        $user = $request->user();
        $canConfidential = $user?->hasPermission('hr_documents.view_confidential') ?? false;

        $query = HrGeneratedDocument::query()
            ->with(['category', 'documentType', 'employee', 'approver'])
            ->latest('id');

        if (! $canConfidential) {
            $query->where('is_confidential', false);
        }

        if ($request->string('scope_preset')->toString() === 'employee') {
            $query->whereHas('category', fn ($q) => $q->where('code', HrDocumentCategory::CODE_EMPLOYEE));
        } elseif ($request->string('scope_preset')->toString() === 'internship_trainee') {
            $query->whereHas('category', fn ($q) => $q->where('code', HrDocumentCategory::CODE_INTERNSHIP_TRAINEE));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }
        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->integer('document_type_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }
        if ($request->filled('recipient_type')) {
            $query->where('recipient_type', $request->string('recipient_type')->toString());
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->string('date_from')->toString());
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->string('date_to')->toString());
        }

        $baseCountQuery = HrGeneratedDocument::query();
        if (! $canConfidential) {
            $baseCountQuery->where('is_confidential', false);
        }

        $stats = [
            'total' => (clone $baseCountQuery)->count(),
            'employee' => (clone $baseCountQuery)->where('recipient_type', 'employee')->count(),
            'internship' => (clone $baseCountQuery)->whereIn('recipient_type', ['intern', 'trainee'])->count(),
            'pending_approval' => (clone $baseCountQuery)->whereIn('status', [HrGeneratedDocument::STATUS_SUBMITTED, HrGeneratedDocument::STATUS_UNDER_REVIEW])->count(),
            'approved' => (clone $baseCountQuery)->where('status', HrGeneratedDocument::STATUS_APPROVED)->count(),
            'issued' => (clone $baseCountQuery)->where('status', HrGeneratedDocument::STATUS_ISSUED)->count(),
            'draft' => (clone $baseCountQuery)->where('status', HrGeneratedDocument::STATUS_DRAFT)->count(),
            'this_month' => (clone $baseCountQuery)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];

        return view('admin.hr.documents.index', [
            'heading' => $heading,
            'subtitle' => $subtitle,
            'documents' => $query->paginate(20)->withQueryString(),
            'categories' => HrDocumentCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'documentTypes' => HrDocumentType::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'employees' => Employee::orderBy('first_name')->get(),
            'stats' => $stats,
        ]);
    }
}
