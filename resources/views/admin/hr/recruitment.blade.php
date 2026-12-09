@extends('admin.layout', ['heading' => 'Recruitment & Onboarding', 'title' => 'Recruitment & Onboarding'])

@section('content')
<x-admin.page-header
    eyebrow="HR MANAGEMENT"
    title="Recruitment & Onboarding Tracker"
    subtitle="Track new joiners, onboarding checklist completion, and upcoming probation confirmations."
>
    <x-slot:actions>
        @if (auth()->user()->hasPermission('employees.create'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.employees.create') }}">+ Onboard Employee / Intern</a>
        @endif
        <a class="admin-button btn-sm" href="{{ route('admin.hr.lifecycle', ['tab' => 'onboarding']) }}">Manage Checklists</a>
    </x-slot:actions>
</x-admin.page-header>

<div class="admin-grid">
    <x-admin.card title="Recent Joiners" subtitle="Latest employees & interns with onboarding progress">
        <x-admin.table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Joining Date</th>
                    <th>Checklist</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($newJoiners as $joiner)
                    @php
                        $done = $joiner->onboardingTasks->where('status', 'completed')->count();
                        $total = $joiner->onboardingTasks->count();
                    @endphp
                    <tr>
                        <td><a href="{{ route('admin.employees.show', $joiner) }}"><strong>{{ $joiner->employee_code }}</strong></a></td>
                        <td>{{ $joiner->fullName() }}<br><small style="color:var(--muted);">{{ $joiner->designation?->name ?? '-' }}</small></td>
                        <td>{{ $joiner->employmentTypeLabel() }}</td>
                        <td>{{ $joiner->joining_date?->format('d M Y') ?? '-' }}</td>
                        <td>{{ $total > 0 ? "{$done} / {$total} completed" : 'Not initialized' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; color:var(--muted);">No recent joiners found.</td></tr>
                @endforelse
            </tbody>
        </x-admin.table>
    </x-admin.card>

    <x-admin.card title="Pending Probation Reviews" subtitle="Employees scheduled for confirmation evaluation">
        <x-admin.table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Probation End</th>
                    <th>Outcome</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($probationsDue as $rev)
                    <tr>
                        <td>{{ $rev->employee?->fullName() ?? '-' }}</td>
                        <td>{{ $rev->employee?->department?->name ?? '-' }}</td>
                        <td>{{ $rev->probation_end_date?->format('d M Y') ?? '-' }}</td>
                        <td><x-admin.badge variant="submitted">{{ strtoupper($rev->outcome) }}</x-admin.badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center; color:var(--muted);">No pending probation reviews.</td></tr>
                @endforelse
            </tbody>
        </x-admin.table>
    </x-admin.card>
</div>
@endsection
