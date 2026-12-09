@extends('admin.layout', ['heading' => $heading, 'title' => $heading])

@section('content')
<x-admin.page-header
    eyebrow="HR DOCUMENT MANAGEMENT"
    :title="$heading"
    :subtitle="$subtitle"
>
    <x-slot:actions>
        @if (auth()->user()->hasPermission('hr_documents.templates'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Document Templates</a>
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.types.index') }}">Types &amp; Numbering</a>
        @endif
        @if (auth()->user()->hasPermission('hr_documents.create'))
            <a class="admin-button btn-sm" href="{{ route('admin.hr.documents.create') }}">+ Generate New Document</a>
        @endif
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif

<section class="metric-grid" style="margin-bottom:20px;">
    <x-admin.stat-card label="Total Generated" :value="number_format($stats['total'])" :meta="$stats['this_month'] . ' generated this month'" icon="file-text" tone="blue" />
    <x-admin.stat-card label="Employee Documents" :value="number_format($stats['employee'])" meta="Regular employee letters" icon="users" tone="orange" />
    <x-admin.stat-card label="Internship Documents" :value="number_format($stats['internship'])" meta="Intern & trainee certificates" icon="briefcase" tone="amber" />
    <x-admin.stat-card label="Issued Official Docs" :value="number_format($stats['issued'])" :meta="$stats['pending_approval'] . ' pending approval · ' . $stats['draft'] . ' draft'" icon="shield" tone="green" />
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Document Registry ({{ $documents->total() }})</h2>
    </div>

    <form method="GET" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:10px; margin-bottom:16px;">
        <select name="employee_id">
            <option value="">All Employees / Interns</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(request()->integer('employee_id') === $emp->id)>{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
            @endforeach
        </select>

        <select name="recipient_type">
            <option value="">All Recipient Types</option>
            @foreach (\App\Models\HrDocuments\HrGeneratedDocument::RECIPIENT_TYPES as $key => $label)
                <option value="{{ $key }}" @selected(request('recipient_type') === $key)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="category_id">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request()->integer('category_id') === $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="document_type_id">
            <option value="">All Document Types</option>
            @foreach ($documentTypes as $dt)
                <option value="{{ $dt->id }}" @selected(request()->integer('document_type_id') === $dt->id)>{{ $dt->name }}</option>
            @endforeach
        </select>

        <select name="status">
            <option value="">All Statuses</option>
            @foreach (\App\Models\HrDocuments\HrGeneratedDocument::STATUSES as $sKey => $sLabel)
                <option value="{{ $sKey }}" @selected(request('status') === $sKey)>{{ $sLabel }}</option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" title="From date">
        <input type="date" name="date_to" value="{{ request('date_to') }}" title="To date">

        <div style="display:flex; gap:8px;">
            <button type="submit" class="admin-button secondary btn-sm" style="flex:1;">Filter</button>
            <a href="{{ url()->current() }}" class="admin-button secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Document #</th>
                    <th>Title &amp; Type</th>
                    <th>Recipient</th>
                    <th>Category</th>
                    <th>Issue Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    <tr>
                        <td>
                            <a class="invoice-number-link" href="{{ route('admin.hr.documents.show', $doc) }}">
                                <code>{{ $doc->document_number ?: 'DRAFT-#'.$doc->id }}</code>
                            </a>
                        </td>
                        <td><strong>{{ $doc->document_title }}</strong><br><small style="color:var(--muted);">{{ $doc->documentType?->name }}</small></td>
                        <td>{{ $doc->recipient_name }}<br><small style="color:var(--muted);">{{ ucfirst($doc->recipient_type) }} {{ $doc->recipient_code ? '· '.$doc->recipient_code : '' }}</small></td>
                        <td>{{ $doc->category?->name }}</td>
                        <td>{{ $doc->issue_date?->format('d M Y') ?? '-' }}</td>
                        <td><span class="status-pill">{{ $doc->statusLabel() }}</span></td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.show', $doc) }}">View</a>
                                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.download', $doc) }}">PDF</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--muted); padding:26px;">
                            No generated HR documents match your filters yet.
                            @if (auth()->user()->hasPermission('hr_documents.templates'))
                                <div style="margin-top:8px;">
                                    <a href="{{ route('admin.hr.documents.templates.index') }}" class="admin-button secondary btn-sm">Review &amp; Customize Templates</a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-admin.pagination :paginator="$documents" />
</section>
@endsection
