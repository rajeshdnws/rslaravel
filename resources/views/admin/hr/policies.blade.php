@extends('admin.layout', ['heading' => 'Company Policies', 'title' => 'Company Policies'])

@section('content')
<x-admin.page-header
    eyebrow="HR MANAGEMENT"
    title="Company Policies & Compliance Declarations"
    subtitle="Standard HR policy templates, NDAs, Code of Conduct, and employee policy notices."
>
    <x-slot:actions>
        @if (auth()->user()->hasPermission('hr_documents.templates'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Configure Policy Templates</a>
        @endif
        <a class="admin-button btn-sm" href="{{ route('admin.announcements') }}">Company Announcements</a>
    </x-slot:actions>
</x-admin.page-header>

<div class="admin-grid">
    <x-admin.card title="Policy & Compliance Templates" subtitle="Reusable policy acceptance, NDA & Code of Conduct templates">
        <x-admin.table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Template</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($policyTemplates as $tpl)
                    <tr>
                        <td><code>{{ $tpl->code }}</code></td>
                        <td><strong>{{ $tpl->name }}</strong></td>
                        <td>{{ $tpl->category?->name ?? '-' }}</td>
                        <td>
                            @if (auth()->user()->hasPermission('hr_documents.templates'))
                                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.preview', $tpl) }}">Preview</a>
                            @else
                                <span style="color:var(--muted);">Active</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center; color:var(--muted);">Seed HR Document Templates to view built-in policy templates.</td></tr>
                @endforelse
            </tbody>
        </x-admin.table>
    </x-admin.card>

    <x-admin.card title="Active HR & Policy Notices" subtitle="Published company circulars">
        <div class="activity-list">
            @forelse ($policyNotices as $notice)
                <div>
                    <strong>{{ $notice->title }}</strong>
                    <span style="display:block; margin-top:3px; color:var(--muted);">{{ \Illuminate\Support\Str::limit(strip_tags((string) $notice->body), 120) }}</span>
                </div>
            @empty
                <p style="color:var(--muted); margin:0;">No active announcements posted.</p>
            @endforelse
        </div>
    </x-admin.card>
</div>
@endsection
