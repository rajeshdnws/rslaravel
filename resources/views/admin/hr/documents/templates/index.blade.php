@extends('admin.layout', ['heading' => 'Document Templates', 'title' => 'Document Templates'])

@section('content')
<x-admin.page-header
    eyebrow="HR DOCUMENT MANAGEMENT"
    title="Document Templates &amp; Configuration"
    subtitle="Create, version, preview, and manage reusable corporate templates across all HR categories."
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.types.index') }}">Document Types &amp; Numbering</a>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.signatories.index') }}">Authorized Signatories</a>
        <a class="admin-button btn-sm" href="{{ route('admin.hr.documents.templates.create') }}">+ New Template</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif

<section class="metric-grid" style="margin-bottom:20px;">
    <x-admin.stat-card label="Total Templates" :value="number_format($stats['total'])" meta="Corporate letter & certificate templates" icon="file-text" tone="blue" />
    <x-admin.stat-card label="Active Templates" :value="number_format($stats['active'])" meta="Available in document wizard" icon="shield" tone="green" />
    <x-admin.stat-card label="Template Versions" :value="number_format($stats['versions'])" meta="Tracked revision history" icon="clock" tone="amber" />
    <x-admin.stat-card label="Configured Types" :value="number_format($stats['types'])" meta="Employee, Intern & General HR" icon="folder" tone="orange" :href="route('admin.hr.documents.types.index')" />
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Templates ({{ $templates->total() }})</h2>
    </div>

    <form method="GET" action="{{ route('admin.hr.documents.templates.index') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:10px; margin-bottom:16px;">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search template name or code...">

        <select name="category_id">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected($filters['category_id'] === $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="document_type_id">
            <option value="">All Document Types</option>
            @foreach ($documentTypes as $dt)
                <option value="{{ $dt->id }}" @selected($filters['document_type_id'] === $dt->id)>{{ $dt->name }}</option>
            @endforeach
        </select>

        <select name="status">
            <option value="">All Statuses</option>
            <option value="active" @selected($filters['status'] === 'active')>Active Only</option>
            <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive Only</option>
        </select>

        <div style="display:flex; gap:8px;">
            <button type="submit" class="admin-button secondary btn-sm" style="flex:1;">Filter</button>
            <a href="{{ route('admin.hr.documents.templates.index') }}" class="admin-button secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Template Name</th>
                    <th>Category &amp; Type</th>
                    <th>Version</th>
                    <th>Settings</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $tpl)
                    <tr>
                        <td><code>{{ $tpl->code }}</code></td>
                        <td>
                            <strong>{{ $tpl->name }}</strong>
                            @if ($tpl->is_default)
                                <span class="status-pill" style="background:#EFF6FF; color:#1D4ED8; margin-left:6px;">Default</span>
                            @endif
                        </td>
                        <td>
                            {{ $tpl->documentType?->name ?? '-' }}
                            <br><small style="color:var(--muted);">{{ $tpl->category?->name ?? '-' }}</small>
                        </td>
                        <td>v{{ $tpl->activeVersion?->version_number ?? 1 }}</td>
                        <td>
                            <small style="color:var(--muted);">
                                {{ $tpl->page_size }} {{ ucfirst($tpl->orientation) }}
                                &middot; {{ $tpl->resolvedRequiresApproval() ? 'Approval Req.' : 'Direct Issue' }}
                            </small>
                        </td>
                        <td>
                            <x-admin.badge :variant="$tpl->is_active ? 'PAID' : 'CANCELLED'">
                                {{ $tpl->is_active ? 'Active' : 'Inactive' }}
                            </x-admin.badge>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.edit', $tpl) }}">Edit</a>
                                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.preview', $tpl) }}">Preview</a>
                                <form method="POST" action="{{ route('admin.hr.documents.templates.duplicate', $tpl) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="admin-button secondary btn-sm">Duplicate</button>
                                </form>
                                <form method="POST" action="{{ route('admin.hr.documents.templates.toggle', $tpl) }}" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="admin-button secondary btn-sm">{{ $tpl->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">No document templates found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-admin.pagination :paginator="$templates" />
</section>
@endsection
