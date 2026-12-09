@extends('admin.layout', ['heading' => 'HR Dashboard', 'title' => 'HR Dashboard'])

@section('content')
<x-admin.page-header
    eyebrow="HR MANAGEMENT"
    title="Human Resources & Documentation Overview"
    subtitle="Workforce lifecycle, internships, and automated HR document activity across RS ORANGETECH."
>
    <x-slot:actions>
        @if (auth()->user()->hasPermission('hr_documents.templates'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Document Templates</a>
        @endif
        @if (auth()->user()->hasPermission('hr_documents.create'))
            <a class="admin-button btn-sm" href="{{ route('admin.hr.documents.create') }}">+ Generate Document</a>
        @endif
    </x-slot:actions>
</x-admin.page-header>

<section class="metric-grid">
    <x-admin.stat-card label="Regular Employees" :value="number_format($totalEmployees)" meta="Full-time, part-time & contract" icon="users" tone="blue" :href="route('admin.employees')" />
    <x-admin.stat-card label="Interns & Trainees" :value="number_format($totalInternsTrainees)" meta="Active & alumni trainees" icon="user" tone="orange" :href="route('admin.hr.internships')" />
    <x-admin.stat-card label="Pending Onboarding" :value="number_format($pendingOnboarding)" meta="Open orientation checklists" icon="briefcase" tone="amber" :href="route('admin.hr.lifecycle', ['tab' => 'onboarding'])" />
    <x-admin.stat-card label="Pending Leave Queue" :value="number_format($pendingLeaves)" meta="Awaiting HR / manager decision" icon="calendar" tone="red" :href="route('admin.leaves.approvals')" />
</section>

<section class="metric-grid" style="margin-top:16px;">
    <x-admin.stat-card label="Generated HR Docs" :value="number_format($docStats['total'])" meta="Total letters & certificates" icon="file-text" tone="blue" :href="route('admin.hr.documents.index')" />
    <x-admin.stat-card label="Pending Approval" :value="number_format($docStats['pending_approval'])" meta="Awaiting HR sign-off" icon="clock" tone="amber" :href="route('admin.hr.documents.index', ['status' => 'submitted'])" />
    <x-admin.stat-card label="Issued This Month" :value="number_format($docStats['issued_this_month'])" meta="Official PDFs released" icon="shield" tone="green" :href="route('admin.hr.documents.index', ['status' => 'issued'])" />
    <x-admin.stat-card label="Active Templates" :value="number_format($docStats['templates'])" meta="Configured corporate templates" icon="folder" tone="orange" :href="route('admin.hr.documents.templates.index')" />
</section>

<div class="admin-grid" style="margin-top:20px;">
    <x-admin.card title="Recent Workforce Additions" subtitle="Latest employees, interns, and trainees">
        <x-slot:actions>
            <a class="admin-button secondary btn-sm" href="{{ route('admin.employees') }}">All Employees</a>
        </x-slot:actions>
        <x-admin.table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Department</th>
                    <th>Joining</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentEmployees as $emp)
                    <tr>
                        <td><a href="{{ route('admin.employees.show', $emp) }}"><strong>{{ $emp->employee_code }}</strong></a></td>
                        <td>{{ $emp->fullName() }}</td>
                        <td>{{ $emp->employmentTypeLabel() }}</td>
                        <td>{{ $emp->department?->name ?? '-' }}</td>
                        <td>{{ $emp->joining_date?->format('d M Y') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; color:var(--muted);">No workforce records found.</td></tr>
                @endforelse
            </tbody>
        </x-admin.table>
    </x-admin.card>

    <x-admin.card title="Quick HR Workspaces" subtitle="Direct access to HR lifecycle & documentation">
        <div class="module-grid">
            <a class="module-card" href="{{ route('admin.hr.lifecycle') }}">
                <span>Lifecycle</span>
                <strong>Onboarding &amp; Exits</strong>
                <small>Manage tasks, probation, promotions &amp; F&amp;F clearances.</small>
            </a>
            <a class="module-card" href="{{ route('admin.hr.internships') }}">
                <span>Programs</span>
                <strong>Internships &amp; Training</strong>
                <small>Track interns, stipends, mentors &amp; certificates.</small>
            </a>
            <a class="module-card" href="{{ route('admin.hr.documents.templates.index') }}">
                <span>Templates</span>
                <strong>Letter Templates</strong>
                <small>Configure rich-text templates, numbering &amp; signatories.</small>
            </a>
            <a class="module-card" href="{{ route('admin.hr.documents.types.index') }}">
                <span>Configuration</span>
                <strong>Document Types &amp; Prefixes</strong>
                <small>Manage 53+ employee, intern &amp; HR letter types.</small>
            </a>
        </div>
    </x-admin.card>
</div>
@endsection
