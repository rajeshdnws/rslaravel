@extends('admin.layout', ['heading' => 'Internship & Training', 'title' => 'Internship & Training'])

@section('content')
<x-admin.page-header
    eyebrow="HR MANAGEMENT"
    title="Internship & Training Management"
    subtitle="Manage active interns, trainees, internship durations, stipends, and certificate eligibility."
>
    <x-slot:actions>
        @if (auth()->user()->hasPermission('employees.create'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.employees.create') }}">+ Add Intern / Trainee</a>
        @endif
        @if (auth()->user()->hasPermission('hr_documents.view'))
            <a class="admin-button btn-sm" href="{{ route('admin.hr.documents.internship-certificates') }}">Internship Certificates</a>
        @endif
    </x-slot:actions>
</x-admin.page-header>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Interns &amp; Trainees ({{ $interns->total() }})</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role / Type</th>
                    <th>Domain / Institution</th>
                    <th>Duration</th>
                    <th>Stipend</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($interns as $intern)
                    <tr>
                        <td><a href="{{ route('admin.employees.show', $intern) }}"><strong>{{ $intern->employee_code }}</strong></a></td>
                        <td>{{ $intern->fullName() }}<br><small style="color:var(--muted);">{{ $intern->email }}</small></td>
                        <td>{{ $intern->employmentTypeLabel() }}<br><small>{{ $intern->designation?->name ?? '-' }}</small></td>
                        <td>{{ $intern->training_domain ?: ($intern->department?->name ?? '-') }}<br><small style="color:var(--muted);">{{ $intern->college_institution ?: '-' }}</small></td>
                        <td>
                            {{ ($intern->internship_start_date ?? $intern->joining_date)?->format('d M Y') ?? '-' }}
                            @if ($intern->internship_end_date)
                                <br><small style="color:var(--muted);">to {{ $intern->internship_end_date->format('d M Y') }}</small>
                            @endif
                        </td>
                        <td>{{ $intern->stipend_monthly !== null ? '₹'.number_format((float) $intern->stipend_monthly, 2) : ($intern->salary_monthly !== null ? '₹'.number_format((float) $intern->salary_monthly, 2) : '-') }}</td>
                        <td><span class="status-pill status-pill--{{ $intern->employment_status }}">{{ $intern->employmentStatusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--muted); padding:20px;">
                            No interns or trainees recorded yet. Add an employee with Employment Type set to <strong>Intern</strong> or <strong>Trainee</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($interns->hasPages())
        <div style="margin-top:14px;">{{ $interns->links() }}</div>
    @endif
</section>

@if ($internDocTypes->isNotEmpty())
    <section class="panel invoice-panel" style="margin-top:20px;">
        <div class="invoice-panel-head">
            <h2>Configured Internship &amp; Trainee Document Types ({{ $internDocTypes->count() }})</h2>
            @if (auth()->user()->hasPermission('hr_documents.templates'))
                <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Manage Templates</a>
            @endif
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
            @foreach ($internDocTypes as $type)
                <span class="status-pill" style="background:#FFF7ED; color:#C2410C; border:1px solid #FED7AA;">{{ $type->name }} ({{ $type->number_prefix }})</span>
            @endforeach
        </div>
    </section>
@endif
@endsection
