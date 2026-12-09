@extends('admin.layout', ['heading' => 'Document Types & Numbering', 'title' => 'Document Types & Numbering'])

@section('content')
<x-admin.page-header
    eyebrow="HR DOCUMENT CONFIGURATION"
    title="Document Categories, Types &amp; Numbering"
    subtitle="Configure all 53+ HR document types, reference number prefixes, year format, approval rules, and confidentiality."
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Document Templates</a>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.signatories.index') }}">Signatories</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif
@if ($errors->any())
    <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Add Custom Document Type</h2>
    </div>
    <form method="POST" action="{{ route('admin.hr.documents.types.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Category *
            <select name="category_id" required>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Document Type Name *
            <input type="text" name="name" required placeholder="e.g. Relocation Allowance Letter">
        </label>
        <label>
            Unique Code (Optional)
            <input type="text" name="code" placeholder="EMP_RELOCATION">
        </label>
        <label>
            Number Prefix *
            <input type="text" name="number_prefix" required value="RSOT/HR/DOC">
        </label>
        <label>
            Number Format *
            <input type="text" name="number_format" required value="{PREFIX}/{YEAR}/{SEQ}">
        </label>
        <label>
            Year Scope
            <select name="year_mode">
                @foreach (\App\Models\HrDocuments\HrDocumentType::YEAR_MODES as $yKey => $yLabel)
                    <option value="{{ $yKey }}">{{ $yLabel }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Seq. Digits
            <input type="number" name="sequence_padding" value="4" min="3" max="8" required>
        </label>
        <label>
            Recipient Scope
            <select name="recipient_scope">
                @foreach (\App\Models\HrDocuments\HrDocumentType::RECIPIENT_SCOPES as $rKey => $rLabel)
                    <option value="{{ $rKey }}">{{ $rLabel }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Approval Levels
            <input type="number" name="approval_levels" value="1" min="1" max="3" required>
        </label>
        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label style="display:flex; align-items:center; gap:5px;"><input type="checkbox" name="requires_approval" value="1" checked> Approval</label>
            <label style="display:flex; align-items:center; gap:5px;"><input type="checkbox" name="portal_visible" value="1" checked> Portal</label>
            <label style="display:flex; align-items:center; gap:5px;"><input type="checkbox" name="is_confidential" value="1"> Confidential</label>
            <label style="display:flex; align-items:center; gap:5px;"><input type="checkbox" name="allow_stamp" value="1" checked> Stamp</label>
        </div>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Add Document Type</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Configured Document Types ({{ $documentTypes->total() }})</h2>
        <form method="GET" style="display:flex; gap:8px;">
            <select name="category_id">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($selectedCategoryId === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary btn-sm">Filter</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Type &amp; Code</th>
                    <th>Category</th>
                    <th>Prefix / Format</th>
                    <th>Year / Digits</th>
                    <th>Flags</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documentTypes as $dt)
                    <tr>
                        <form method="POST" action="{{ route('admin.hr.documents.types.update', $dt) }}">
                            @csrf
                            @method('PUT')
                            <td>
                                <input type="text" name="name" value="{{ $dt->name }}" style="min-width:170px;">
                                <small style="display:block; color:var(--muted);"><code>{{ $dt->code }}</code></small>
                            </td>
                            <td>
                                {{ $dt->category?->name }}
                                <select name="recipient_scope" style="margin-top:4px; min-height:30px; font-size:12px;">
                                    @foreach (\App\Models\HrDocuments\HrDocumentType::RECIPIENT_SCOPES as $rKey => $rLabel)
                                        <option value="{{ $rKey }}" @selected($dt->recipient_scope === $rKey)>{{ $rLabel }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" name="number_prefix" value="{{ $dt->number_prefix }}" style="min-width:120px; margin-bottom:4px;">
                                <input type="text" name="number_format" value="{{ $dt->number_format }}" style="min-width:140px; font-size:12px;">
                            </td>
                            <td>
                                <select name="year_mode" style="min-height:30px; font-size:12px; margin-bottom:4px;">
                                    @foreach (\App\Models\HrDocuments\HrDocumentType::YEAR_MODES as $yKey => $yLabel)
                                        <option value="{{ $yKey }}" @selected($dt->year_mode === $yKey)>{{ ucfirst($yKey) }}</option>
                                    @endforeach
                                </select>
                                <div style="display:flex; gap:4px;">
                                    <input type="number" name="sequence_padding" value="{{ $dt->sequence_padding }}" min="3" max="8" style="width:55px;" title="Digits">
                                    <input type="number" name="approval_levels" value="{{ $dt->approval_levels }}" min="1" max="3" style="width:55px;" title="Approval levels">
                                </div>
                            </td>
                            <td style="font-size:12px;">
                                <label style="display:block;"><input type="checkbox" name="requires_approval" value="1" @checked($dt->requires_approval)> Approval</label>
                                <label style="display:block;"><input type="checkbox" name="is_confidential" value="1" @checked($dt->is_confidential)> Confidential</label>
                                <label style="display:block;"><input type="checkbox" name="portal_visible" value="1" @checked($dt->portal_visible)> Portal</label>
                                <label style="display:block;"><input type="checkbox" name="allow_stamp" value="1" @checked($dt->allow_stamp)> Stamp</label>
                                <label style="display:block;"><input type="checkbox" name="is_active" value="1" @checked($dt->is_active)> Active</label>
                            </td>
                            <td>
                                <button type="submit" class="admin-button secondary btn-sm">Save</button>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-admin.pagination :paginator="$documentTypes" />
</section>
@endsection
