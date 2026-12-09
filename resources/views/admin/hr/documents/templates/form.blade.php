@extends('admin.layout', [
    'heading' => $template->exists ? 'Edit Template: '.$template->name : 'Create Document Template',
    'title' => $template->exists ? 'Edit Template' : 'Create Template',
])

@section('content')
@php
    $isEdit = $template->exists;
    $selectedOptionalFields = old('optional_fields', $version?->optional_fields_schema ?? []);
    $allOptionalFields = [
        'joining_date' => 'Joining Date',
        'internship_start_date' => 'Internship Start Date',
        'internship_end_date' => 'Internship End Date',
        'internship_duration' => 'Internship Duration',
        'effective_date' => 'Effective Date',
        'last_working_date' => 'Last Working Date',
        'experience_duration' => 'Experience Duration',
        'salary' => 'Salary / CTC',
        'stipend' => 'Monthly Stipend',
        'reporting_manager' => 'Reporting Manager',
        'training_domain' => 'Training / Project Domain',
        'college_institution' => 'College / Institution',
        'special_conditions' => 'Special Conditions',
        'additional_remarks' => 'Additional Remarks',
    ];
@endphp

<x-admin.page-header
    eyebrow="TEMPLATE MANAGEMENT"
    :title="$isEdit ? $template->name : 'Create New Document Template'"
    :subtitle="$isEdit ? 'Editing saves a new immutable version (currently v'.($version?->version_number ?? 1).').' : 'Design an official corporate letter or certificate template with reusable variables.'"
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">All Templates</a>
        @if ($isEdit)
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.preview', $template) }}">Live Preview</a>
        @endif
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif
@if ($errors->any())
    <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.hr.documents.templates.update', $template) : route('admin.hr.documents.templates.store') }}" id="hr-template-form">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div style="display:grid; grid-template-columns:minmax(0, 2fr) minmax(290px, 1fr); gap:18px; align-items:start;">
        <div style="display:grid; gap:18px;">
            <section class="panel invoice-panel">
                <div class="invoice-panel-head">
                    <h2>Template Metadata &amp; Classification</h2>
                </div>
                <div class="invoice-form-grid">
                    <label>
                        Document Type *
                        <select name="document_type_id" required>
                            <option value="">Select document type</option>
                            @foreach ($categories as $cat)
                                <optgroup label="{{ $cat->name }}">
                                    @foreach ($documentTypes->where('category_id', $cat->id) as $dt)
                                        <option value="{{ $dt->id }}" @selected((int) old('document_type_id', $template->document_type_id) === $dt->id)>
                                            {{ $dt->name }} ({{ $dt->number_prefix }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Template Name *
                        <input type="text" name="name" value="{{ old('name', $template->name) }}" required placeholder="e.g. Standard Software Engineer Offer Letter">
                    </label>
                    <label>
                        Template Code (Auto if blank)
                        <input type="text" name="code" value="{{ old('code', $template->code) }}" placeholder="TPL-EMP-OFFER-01">
                    </label>
                    <label>
                        Default Signatory
                        <select name="signatory_id">
                            <option value="">Use Organization Default</option>
                            @foreach ($signatories as $sig)
                                <option value="{{ $sig->id }}" @selected((int) old('signatory_id', $template->signatory_id) === $sig->id)>
                                    {{ $sig->name }} — {{ $sig->designation }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Page Size
                        <select name="page_size">
                            <option value="A4" @selected(old('page_size', $template->page_size) === 'A4')>A4 (210 x 297 mm)</option>
                            <option value="LETTER" @selected(old('page_size', $template->page_size) === 'LETTER')>US Letter</option>
                        </select>
                    </label>
                    <label>
                        Orientation
                        <select name="orientation">
                            <option value="portrait" @selected(old('orientation', $template->orientation) === 'portrait')>Portrait (Letters)</option>
                            <option value="landscape" @selected(old('orientation', $template->orientation) === 'landscape')>Landscape (Certificates)</option>
                        </select>
                    </label>
                    <label>
                        Approval Policy Override
                        <select name="requires_approval">
                            <option value="">Inherit From Document Type</option>
                            <option value="1" @selected(old('requires_approval', $template->requires_approval === null ? '' : ($template->requires_approval ? '1' : '0')) === '1')>Requires Approval</option>
                            <option value="0" @selected(old('requires_approval', $template->requires_approval === null ? '' : ($template->requires_approval ? '1' : '0')) === '0')>Direct Issue Allowed</option>
                        </select>
                    </label>
                    <label>
                        Approval Levels (Optional)
                        <select name="approval_levels">
                            <option value="">Inherit From Type</option>
                            <option value="1" @selected((int) old('approval_levels', $template->approval_levels) === 1)>1 Level (HR Manager)</option>
                            <option value="2" @selected((int) old('approval_levels', $template->approval_levels) === 2)>2 Levels (Review + Final Approval)</option>
                        </select>
                    </label>
                </div>
                <label style="display:block; margin-top:12px;">
                    Description
                    <input type="text" name="description" value="{{ old('description', $template->description) }}" placeholder="Short guidance on when HR should select this template">
                </label>

                <div style="display:flex; gap:16px; flex-wrap:wrap; margin-top:14px;">
                    <label style="display:flex; align-items:center; gap:6px; font-weight:600;">
                        <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $template->is_default))> Set as Default Template for Type
                    </label>
                    <label style="display:flex; align-items:center; gap:6px; font-weight:600;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->exists ? $template->is_active : true))> Active
                    </label>
                    <label style="display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" name="show_logo" value="1" @checked(old('show_logo', $template->show_logo))> Show Logo
                    </label>
                    <label style="display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" name="show_header" value="1" @checked(old('show_header', $template->show_header))> Header Branding
                    </label>
                    <label style="display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" name="show_footer" value="1" @checked(old('show_footer', $template->show_footer))> Company Footer
                    </label>
                    <label style="display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" name="show_stamp" value="1" @checked(old('show_stamp', $template->show_stamp))> Show Stamp
                    </label>
                </div>
            </section>

            <section class="panel invoice-panel">
                <div class="invoice-panel-head">
                    <h2>Rich-Text Document Editor</h2>
                    <button type="button" class="admin-button secondary btn-sm" id="toggle-source-btn">Toggle HTML Source</button>
                </div>

                <label style="display:block; margin-bottom:12px;">
                    Subject Line / Document Heading *
                    <input type="text" name="subject_line" value="{{ old('subject_line', $version?->subject_line) }}" required placeholder="e.g. Offer of Employment — @{{designation}}">
                </label>

                <div style="border:1px solid #CBD5E1; border-radius:10px; overflow:hidden; background:#FFFFFF;">
                    <div style="display:flex; flex-wrap:wrap; gap:6px; padding:8px 10px; background:#F8FAFC; border-bottom:1px solid #E2E8F0;" id="rte-toolbar">
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="bold"><strong>B</strong></button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="italic"><em>I</em></button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="underline"><u>U</u></button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="formatBlock" data-val="H3">Heading</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="formatBlock" data-val="P">Paragraph</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="insertUnorderedList">&bull; List</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="insertOrderedList">1. List</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="justifyLeft">Left</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="justifyCenter">Center</button>
                        <button type="button" class="admin-button secondary btn-sm" data-cmd="justifyFull">Justify</button>
                        <button type="button" class="admin-button secondary btn-sm" id="insert-cond-btn">+ Conditional Block</button>
                    </div>

                    <div id="rte-surface" contenteditable="true" style="min-height:340px; padding:18px; outline:none; font-size:14px; line-height:1.65; color:#0F172A;">
                        {!! old('body_html', $version?->body_html) !!}
                    </div>

                    <textarea id="rte-source" name="body_html" rows="16" style="display:none; width:100%; border:0; padding:14px; font-family:monospace; font-size:13px;" required>{{ old('body_html', $version?->body_html) }}</textarea>
                </div>

                <div class="invoice-form-grid" style="margin-top:14px;">
                    <label>
                        Custom Header HTML (Optional override)
                        <textarea name="header_html" rows="2" placeholder="Leave blank for default RS ORANGETECH corporate header">{{ old('header_html', $version?->header_html) }}</textarea>
                    </label>
                    <label>
                        Custom Footer HTML (Optional override)
                        <textarea name="footer_html" rows="2" placeholder="Leave blank for default RS ORANGETECH address & contact footer">{{ old('footer_html', $version?->footer_html) }}</textarea>
                    </label>
                </div>

                <label style="display:block; margin-top:12px;">
                    Version Change Notes
                    <input type="text" name="change_notes" value="{{ old('change_notes') }}" placeholder="Describe what changed in this revision">
                </label>

                <div style="margin-top:16px; display:flex; gap:10px;">
                    <button type="submit" class="admin-button">{{ $isEdit ? 'Save New Version' : 'Create Template' }}</button>
                    <a href="{{ route('admin.hr.documents.templates.index') }}" class="admin-button secondary">Cancel</a>
                </div>
            </section>
        </div>

        <div style="display:grid; gap:18px;">
            <section class="panel invoice-panel">
                <h3 style="margin-top:0;">Reusable Variables (Click to Insert)</h3>
                <p style="font-size:12.5px; color:var(--muted); margin-bottom:10px;">
                    Click any variable to insert into the editor. Wrap optional sections with <code>@verbatim{{#if variable}}...{{/if}}@endverbatim</code>.
                </p>
                @foreach (collect($variableCatalog)->groupBy('group') as $groupName => $items)
                    <div style="margin-bottom:12px;">
                        <strong style="display:block; font-size:11.5px; text-transform:uppercase; color:var(--muted); margin-bottom:6px;">{{ $groupName }}</strong>
                        <div style="display:flex; flex-wrap:wrap; gap:5px;">
                            @foreach ($items as $var)
                                <button
                                    type="button"
                                    class="var-chip-btn"
                                    data-var="{{ $var['key'] }}"
                                    title="{{ $var['label'] }} (Sample: {{ $var['sample'] }})"
                                    style="font-size:11.5px; padding:4px 8px; border-radius:6px; border:1px solid #CBD5E1; background:#F8FAFC; color:#0F172A; cursor:pointer;"
                                >
                                    &#123;&#123;{{ $var['key'] }}&#125;&#125;
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="panel invoice-panel">
                <h3 style="margin-top:0;">Optional Wizard Fields</h3>
                <p style="font-size:12.5px; color:var(--muted); margin-bottom:10px;">Select additional inputs prompted during document generation.</p>
                <div style="display:grid; gap:6px; max-height:260px; overflow-y:auto;">
                    @foreach ($allOptionalFields as $fKey => $fLabel)
                        <label style="display:flex; align-items:center; gap:8px; font-size:13px;">
                            <input type="checkbox" name="optional_fields[]" value="{{ $fKey }}" @checked(in_array($fKey, $selectedOptionalFields, true))>
                            <span>{{ $fLabel }}</span>
                        </label>
                    @endforeach
                </div>
            </section>

            @if ($isEdit && $versions->isNotEmpty())
                <section class="panel invoice-panel">
                    <h3 style="margin-top:0;">Template Versions</h3>
                    <div class="activity-list">
                        @foreach ($versions as $ver)
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                                <div>
                                    <strong>v{{ $ver->version_number }}</strong>
                                    @if ($template->active_version_id === $ver->id)
                                        <span class="status-pill" style="background:#ECFDF5; color:#047857;">Active</span>
                                    @endif
                                    <span style="display:block; font-size:12px; color:var(--muted);">{{ $ver->change_notes ?: 'Updated' }} &middot; {{ $ver->created_at->format('d M Y') }}</span>
                                </div>
                                @if ($template->active_version_id !== $ver->id)
                                    <button type="submit" form="restore-version-form-{{ $ver->id }}" class="admin-button secondary btn-sm">Restore</button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</form>

@if ($isEdit && $versions->isNotEmpty())
    @foreach ($versions as $ver)
        @if ($template->active_version_id !== $ver->id)
            <form id="restore-version-form-{{ $ver->id }}" method="POST" action="{{ route('admin.hr.documents.templates.versions.activate', [$template, $ver]) }}" style="display:none;">
                @csrf
                @method('PATCH')
            </form>
        @endif
    @endforeach
@endif

<script>
(() => {
    const form = document.getElementById('hr-template-form');
    const surface = document.getElementById('rte-surface');
    const source = document.getElementById('rte-source');
    const toggleBtn = document.getElementById('toggle-source-btn');
    const condBtn = document.getElementById('insert-cond-btn');
    let sourceMode = false;

    const syncToSource = () => {
        if (!sourceMode) {
            source.value = surface.innerHTML.trim();
        }
    };

    const insertToken = (token) => {
        if (sourceMode) {
            const start = source.selectionStart || 0;
            const end = source.selectionEnd || 0;
            source.value = source.value.slice(0, start) + token + source.value.slice(end);
            source.focus();
            source.selectionStart = source.selectionEnd = start + token.length;
            return;
        }
        surface.focus();
        document.execCommand('insertText', false, token);
        syncToSource();
    };

    document.querySelectorAll('#rte-toolbar [data-cmd]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (sourceMode) return;
            surface.focus();
            document.execCommand(btn.dataset.cmd, false, btn.dataset.val || null);
            syncToSource();
        });
    });

    condBtn?.addEventListener('click', () => {
        const varName = prompt('Enter variable name for conditional block (e.g. salary, stipend, special_conditions):', 'special_conditions');
        if (varName && /^[a-zA-Z0-9_]+$/.test(varName.trim())) {
            const clean = varName.trim();
            insertToken('{' + '{#if ' + clean + '}' + '}Optional content for {' + '{' + clean + '}' + '}{' + '{/if}' + '}');
        }
    });

    document.querySelectorAll('.var-chip-btn').forEach((chip) => {
        chip.addEventListener('click', () => {
            insertToken('{' + '{' + chip.dataset.var + '}' + '}');
        });
    });

    toggleBtn?.addEventListener('click', () => {
        if (!sourceMode) {
            syncToSource();
            surface.style.display = 'none';
            source.style.display = 'block';
            sourceMode = true;
        } else {
            surface.innerHTML = source.value;
            source.style.display = 'none';
            surface.style.display = 'block';
            sourceMode = false;
        }
    });

    surface?.addEventListener('input', syncToSource);
    form?.addEventListener('submit', syncToSource);
})();
</script>
@endsection
