@extends('admin.layout', ['heading' => 'Employees', 'title' => 'Employees'])

@section('content')
<p class="invoice-subtitle">Manage employee profiles, reporting hierarchy, status, and linked user accounts</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Employees ({{ $employees->total() }})</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @can('departments.view')
                <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.departments') }}">Departments</a>
            @endcan
            @can('designations.view')
                <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.designations') }}">Designations</a>
            @endcan
            @can('create', \App\Models\Hr\Employee::class)
                <a class="btn-new-invoice" href="{{ route('admin.employees.create') }}">+ Add Employee</a>
            @endcan
        </div>
    </div>

    @if ($canViewDirectory)
        <form method="GET" action="{{ route('admin.employees') }}" class="invoice-toolbar" style="gap:10px;">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search ID, name, email, phone..." style="max-width:240px; min-height:38px;">

            <select name="department_id" style="width:auto; min-height:38px;" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" @selected($departmentId === $dept->id)>{{ $dept->name }}</option>
                @endforeach
            </select>

            <select name="designation_id" style="width:auto; min-height:38px;" onchange="this.form.submit()">
                <option value="">All Designations</option>
                @foreach ($designations as $desig)
                    <option value="{{ $desig->id }}" @selected($designationId === $desig->id)>{{ $desig->name }}</option>
                @endforeach
            </select>

            <select name="employment_type" style="width:auto; min-height:38px;" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach (\App\Models\Hr\Employee::EMPLOYMENT_TYPES as $key => $label)
                    <option value="{{ $key }}" @selected($activeType === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="employment_status" style="width:auto; min-height:38px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Hr\Employee::EMPLOYMENT_STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>

            @if ($search !== '' || $departmentId || $designationId || $activeType !== '' || $activeStatus !== '')
                <a href="{{ route('admin.employees') }}" class="admin-button secondary" style="min-height:38px; display:inline-flex; align-items:center;">Clear</a>
            @endif
        </form>
    @endif

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th data-sort-col="0">EMP ID</th>
                    <th data-sort-col="1">EMPLOYEE</th>
                    <th data-sort-col="2">DEPARTMENT</th>
                    <th data-sort-col="3">DESIGNATION</th>
                    <th data-sort-col="4">JOINED</th>
                    <th data-sort-col="5">TYPE</th>
                    <th data-sort-col="6">STATUS</th>
                    <th data-sort-col="7">USER ACCOUNT</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>
                            <a class="invoice-number-link" href="{{ route('admin.employees.show', $employee) }}">
                                {{ $employee->employee_code }}
                            </a>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <span class="erp-avatar">
                                    @if ($employee->profile_photo_path)
                                        <img src="{{ route('admin.employees.photo', $employee) }}" alt="{{ $employee->fullName() }}">
                                    @else
                                        {{ $employee->initials() }}
                                    @endif
                                </span>
                                <div>
                                    <strong>{{ $employee->fullName() }}</strong>
                                    <div style="font-size:12px; color:#64748b;">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->department?->name ?? '-' }}</td>
                        <td>{{ $employee->designation?->name ?? '-' }}</td>
                        <td>{{ $employee->joining_date?->format('M j, Y') ?? '-' }}</td>
                        <td>{{ $employee->employmentTypeLabel() }}</td>
                        <td>
                            <span class="status-pill status-pill--{{ $employee->employment_status }}">
                                {{ $employee->employmentStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            @if ($employee->user)
                                <span style="font-size:12.5px; font-weight:700; color:#059669;">
                                    {{ $employee->user->erpRole?->name ?? ucfirst($employee->user->role) }}
                                </span>
                            @else
                                <span style="font-size:12.5px; color:#94a3b8;">Unlinked</span>
                            @endif
                        </td>
                        <td class="actions-td">
                            <div class="invoice-actions">
                                <a class="icon-action icon-action--view" href="{{ route('admin.employees.show', $employee) }}" title="View Profile">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>

                                @can('update', $employee)
                                    <a class="icon-action icon-action--edit" href="{{ route('admin.employees.edit', $employee) }}" title="Edit Employee">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                    </a>
                                @endcan

                                @can('delete', $employee)
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" data-confirm="Delete employee {{ $employee->employee_code }}? This action cannot be undone." data-confirm-title="Delete Employee">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-action icon-action--delete" title="Delete Employee">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:32px; color:#64748b;">
                            No employee records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($employees->hasPages())
        <nav class="pagination" aria-label="Employees pagination">
            @if ($employees->onFirstPage())
                <span class="page-link disabled">Previous</span>
            @else
                <a class="page-link" href="{{ $employees->previousPageUrl() }}">Previous</a>
            @endif

            <span class="page-status">Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}</span>

            @if ($employees->hasMorePages())
                <a class="page-link" href="{{ $employees->nextPageUrl() }}">Next</a>
            @else
                <span class="page-link disabled">Next</span>
            @endif
        </nav>
    @endif
</section>
@endsection
