@extends('admin.layout', ['heading' => 'Departments', 'title' => 'Departments'])

@section('content')
<p class="invoice-subtitle">Manage organizational departments and department heads</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Departments ({{ $departments->total() }})</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @can('employees.view')
                <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.employees') }}">Employees</a>
            @endcan
            @can('create', \App\Models\Hr\Department::class)
                <a class="btn-new-invoice" href="{{ route('admin.departments.create') }}">+ Add Department</a>
            @endcan
        </div>
    </div>

    <form method="GET" action="{{ route('admin.departments') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search department name or code..." style="max-width:260px; min-height:38px;">
        <select name="status" style="width:auto; min-height:38px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="active" @selected($activeStatus === 'active')>Active</option>
            <option value="inactive" @selected($activeStatus === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Search</button>
        @if ($search !== '' || $activeStatus !== '')
            <a href="{{ route('admin.departments') }}" class="admin-button secondary" style="min-height:38px; display:inline-flex; align-items:center;">Clear</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>CODE</th>
                    <th>NAME</th>
                    <th>HEAD</th>
                    <th>EMPLOYEES</th>
                    <th>DESIGNATIONS</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td><strong>{{ $department->code }}</strong></td>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->head?->name ?? '-' }}</td>
                        <td>{{ $department->employees_count }}</td>
                        <td>{{ $department->designations_count }}</td>
                        <td>
                            <span class="status-pill {{ $department->is_active ? 'status-pill--active' : 'status-pill--inactive' }}">
                                {{ $department->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="actions-td">
                            <div class="invoice-actions">
                                @can('update', $department)
                                    <a class="quick-status-btn" href="{{ route('admin.departments.edit', $department) }}">Edit</a>
                                @endcan
                                @can('delete', $department)
                                    <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" data-confirm="Delete department {{ $department->name }}?" data-confirm-title="Delete Department">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:28px; color:#64748b;">No departments created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($departments->hasPages())
        <nav class="pagination" aria-label="Departments pagination">
            @if ($departments->onFirstPage())
                <span class="page-link disabled">Previous</span>
            @else
                <a class="page-link" href="{{ $departments->previousPageUrl() }}">Previous</a>
            @endif
            <span class="page-status">Page {{ $departments->currentPage() }} of {{ $departments->lastPage() }}</span>
            @if ($departments->hasMorePages())
                <a class="page-link" href="{{ $departments->nextPageUrl() }}">Next</a>
            @else
                <span class="page-link disabled">Next</span>
            @endif
        </nav>
    @endif
</section>
@endsection
