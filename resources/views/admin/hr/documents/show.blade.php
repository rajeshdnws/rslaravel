@extends('admin.layout', ['heading' => $document->document_title, 'title' => $document->document_title])

@section('content')
<x-admin.page-header
    eyebrow="HR GENERATED DOCUMENT"
    :title="$document->document_title"
    :subtitle="($document->document_number ?: 'DRAFT #'.$document->id).' · '.$document->category?->name.' · '.$document->documentType?->name"
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.index') }}">All Documents</a>
        @if ($document->isEditable() && auth()->user()->can('update', $document))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.edit', $document) }}">Edit Draft</a>
        @endif
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.pdf', $document) }}" target="_blank" rel="noopener">Open PDF Viewer</a>
        <a class="admin-button btn-sm" href="{{ route('admin.hr.documents.download', $document) }}">Download PDF</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif

@if ($errors->any())
    <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
@endif

<div style="display:grid; grid-template-columns:minmax(0, 2fr) minmax(280px, 1fr); gap:18px; align-items:start;">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Official Document Preview ({{ strtoupper($document->template?->orientation ?? 'portrait') }} A4)</h2>
            <span class="status-pill">{{ $document->statusLabel() }}</span>
        </div>
        <iframe
            srcdoc="{{ $renderedHtmlPreview }}"
            title="{{ $document->document_title }}"
            style="width:100%; height:{{ $document->template?->orientation === 'landscape' ? '680px' : '820px' }}; border:1px solid #CBD5E1; border-radius:8px; background:#FFFFFF;"
        ></iframe>
    </section>

    <div style="display:grid; gap:18px;">
        <section class="panel invoice-panel">
            <h3 style="margin-top:0;">Metadata &amp; Traceability</h3>
            <div class="erp-kv-list">
                <div class="erp-kv-row"><span>Reference #</span><strong><code>{{ $document->document_number ?: 'Pending Issue' }}</code></strong></div>
                <div class="erp-kv-row"><span>Revision</span><strong>v{{ $document->revision_number }}</strong></div>
                <div class="erp-kv-row"><span>Recipient</span><strong>{{ $document->recipient_name }}</strong></div>
                <div class="erp-kv-row"><span>Recipient Type</span><strong>{{ ucfirst($document->recipient_type) }}</strong></div>
                <div class="erp-kv-row"><span>Template</span><strong>{{ $document->template?->name }} (v{{ $document->templateVersion?->version_number }})</strong></div>
                <div class="erp-kv-row"><span>Issue Date</span><strong>{{ $document->issue_date?->format('d M Y') ?? '-' }}</strong></div>
                <div class="erp-kv-row"><span>Prepared By</span><strong>{{ $document->preparer?->name ?? '-' }}</strong></div>
                <div class="erp-kv-row"><span>Signatory</span><strong>{{ $document->signatory?->name ?? '-' }}</strong></div>
                @if ($document->supersedes)
                    <div class="erp-kv-row"><span>Revises</span><strong><a href="{{ route('admin.hr.documents.show', $document->supersedes) }}">{{ $document->supersedes->document_number ?: '#'.$document->supersedes_document_id }}</a></strong></div>
                @endif
                @if ($document->supersededBy)
                    <div class="erp-kv-row"><span>Superseded By</span><strong><a href="{{ route('admin.hr.documents.show', $document->supersededBy) }}">{{ $document->supersededBy->document_number ?: '#'.$document->superseded_by_document_id }}</a></strong></div>
                @endif
                @if ($document->is_confidential)
                    <div class="erp-kv-row"><span>Access</span><strong>Confidential</strong></div>
                @endif
            </div>
        </section>

        {{-- WORKFLOW & ISSUANCE ACTIONS --}}
        @php
            $requiresApproval = (bool) ($document->documentType?->requires_approval ?? true);
            $canIssueDirect = ! $requiresApproval && in_array($document->status, ['draft', 'submitted', 'under_review'], true);
        @endphp
        @if ($document->status !== 'issued' || auth()->user()->can('revise', $document))
            <section class="panel invoice-panel">
                <h3 style="margin-top:0;">Workflow &amp; Issuance</h3>
                <div style="display:grid; gap:10px;">
                    @if ($document->status === 'submitted' && auth()->user()->can('approve', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.review', $document) }}">
                            @csrf
                            <button type="submit" class="admin-button secondary btn-sm" style="width:100%;">Mark Under Review</button>
                        </form>
                    @endif

                    @if (in_array($document->status, ['submitted', 'under_review'], true) && auth()->user()->can('approve', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.approve', $document) }}">
                            @csrf
                            <button type="submit" class="admin-button btn-sm" style="width:100%;">Approve Document</button>
                        </form>
                    @endif

                    @if (($document->status === 'approved' || $canIssueDirect) && auth()->user()->can('issue', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.issue', $document) }}">
                            @csrf
                            <button type="submit" class="admin-button btn-sm" style="width:100%;">Issue Official Document &amp; PDF</button>
                        </form>
                    @endif

                    @if ($document->isIssued() && $document->acceptance_status !== \App\Models\HrDocuments\HrGeneratedDocument::ACCEPTANCE_SENT && $document->acceptance_status !== \App\Models\HrDocuments\HrGeneratedDocument::ACCEPTANCE_ACCEPTED && auth()->user()->can('issue', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.mark-sent', $document) }}">
                            @csrf
                            <button type="submit" class="admin-button secondary btn-sm" style="width:100%;">Mark Offer as Sent</button>
                        </form>
                    @endif

                    @if (in_array($document->status, ['submitted', 'under_review', 'approved'], true) && auth()->user()->can('approve', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.reject', $document) }}" style="display:grid; gap:6px; padding-top:6px; border-top:1px solid #E2E8F0;">
                            @csrf
                            <input type="text" name="rejection_reason" required placeholder="Reason if returning/rejecting...">
                            <button type="submit" class="admin-button secondary btn-sm" style="width:100%;">Reject / Return to Draft</button>
                        </form>
                    @endif

                    @if ($document->isIssued() && auth()->user()->can('revise', $document))
                        <form method="POST" action="{{ route('admin.hr.documents.revise', $document) }}" style="display:grid; gap:6px;">
                            @csrf
                            <input type="text" name="revision_reason" required placeholder="Reason for creating new revision...">
                            <button type="submit" class="admin-button secondary btn-sm" style="width:100%;">Create Revised Version</button>
                        </form>
                    @endif
                </div>
            </section>
        @endif

        {{-- CANDIDATE ACCEPTANCE TRACKING (OFFER LETTERS) --}}
        @if ($document->acceptance_status !== null)
            <section class="panel invoice-panel">
                <h3 style="margin-top:0;">Candidate Offer Acceptance</h3>
                <div class="erp-kv-list" style="margin-bottom:10px;">
                    <div class="erp-kv-row"><span>Status</span><strong>{{ $document->acceptanceStatusLabel() }}</strong></div>
                    <div class="erp-kv-row"><span>Acceptance Deadline</span><strong>{{ $document->acceptance_deadline?->format('d M Y') ?? 'Not Specified' }}</strong></div>
                    @if ($document->accepted_at)
                        <div class="erp-kv-row"><span>Accepted At</span><strong>{{ $document->accepted_at->format('d M Y H:i') }}</strong></div>
                    @endif
                    @if ($document->acceptance_remarks)
                        <div class="erp-kv-row"><span>Remarks</span><strong>{{ $document->acceptance_remarks }}</strong></div>
                    @endif
                </div>

                @if ($document->isIssued() && auth()->user()->can('approve', $document))
                    <form method="POST" action="{{ route('admin.hr.documents.acceptance', $document) }}" style="display:grid; gap:8px;">
                        @csrf
                        <label>
                            Update Acceptance Status
                            <select name="acceptance_status">
                                @foreach (\App\Models\HrDocuments\HrGeneratedDocument::ACCEPTANCE_STATUSES as $aKey => $aLabel)
                                    <option value="{{ $aKey }}" @selected($document->acceptance_status === $aKey)>{{ $aLabel }}</option>
                                @endforeach
                            </select>
                        </label>
                        <input type="text" name="acceptance_remarks" value="{{ old('acceptance_remarks', $document->acceptance_remarks) }}" placeholder="Signed copy received / candidate note...">
                        <button type="submit" class="admin-button btn-sm" style="width:100%;">Record Candidate Acceptance</button>
                    </form>
                @endif
            </section>
        @endif

        <section class="panel invoice-panel">
            <h3 style="margin-top:0;">Approval &amp; Action Timeline</h3>
            <div class="activity-list">
                @forelse ($document->approvals as $step)
                    <div>
                        <strong>{{ ucfirst(str_replace('_', ' ', $step->action)) }}</strong> by {{ $step->actor?->name ?? 'System' }}
                        <span style="display:block; font-size:12px; color:var(--muted);">{{ $step->acted_at?->format('d M Y H:i') }} @if ($step->remarks) · {{ $step->remarks }} @endif</span>
                    </div>
                @empty
                    <p style="color:var(--muted); margin:0;">Saved as draft. Submit for approval when ready.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
