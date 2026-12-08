@extends('admin.layout', ['heading' => 'Designations', 'title' => 'Designations'])

@section('content')
<p class="invoice-subtitle">Manage job titles, grades, and department-mapped designations</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Designations ({{ $designations->total() }})</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @can('employees.view')
                <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.employees') }}">Employees</a>
            @endcan
            @can('create', \App\Models\Hr\Designation::class)
                <a class="btn-new-invoice" href="{{ route('admin.designations.create') }}">+ Add Designation</a>
            @endcan
        </div>
    </div>

    <form method="GET" action="{{ route('admin.designations') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search title, code, level..." style="max-width:240px; min-height:38px;">
        <select name="department_id" style="width:auto; min-height:38px;" onchange="this.form.submit()">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}" @selected($departmentId === $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <select name="status" style="width:auto; min-height:38px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="active" @selected($activeStatus === 'active')>Active</option>
            <option value="inactive" @selected($activeStatus === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        @if ($search !== '' || $departmentId || $activeStatus !== '')
            <a href="{{ route('admin.designations') }}" class="admin-button secondary" style="min-height:38px; display:inline-flex; align-items:center;">Clear</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>CODE</th>
                    <th>DESIGNATION</th>
                    <th>DEPARTMENT</th>
                    <th>LEVEL</th>
                    <th>EMPLOYEES</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($designations as $designation)
                    <tr>
                        <td><strong>{{ $designation->code }}</strong></td>
                        <td>{{ $designation->name }}</td>
                        <td>{{ $designation->department?->name ?? 'All / General' }}</td>
                        <td>{{ $designation->level ?: '-' }}</td>
                        <td>{{ $designation->employees_count }}</td>
                        <td>
                            <span class="status-pill {{ $designation->is_active ? 'status-pill--active' : 'status-pill--inactive' }}">
                                {{ $designation->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="actions-td">
                            <div class="invoice-actions">
                                @can('update', $designation)
                                    <a class="quick-status-btn" href="{{ route('admin.designations.edit', $designation) }}">Edit</a>
                                @endcan
                                @can('delete', $designation)
                                    <form method="POST" action="{{ route('admin.designations.destroy', $designation) }}" data-confirm="Delete designation {{ $designation->name }}?" data-confirm-title="Delete Designation">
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
                        <td colspan="7" style="text-align:center; padding:28px; color:#64748b;">No designations created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($designations->hasPages())
        <nav class="pagination" aria-label="Designations pagination">
            @if ($designations->onFirstPage())
                <span class="page-link disabled">Previous</span>
            @else
                <a class="page-link" href="{{ $designations->previousPageUrl() }}">Previous</a>
            @endif
            <span class="page-status">Page {{ $designations->currentPage() }} of {{ $designations->lastPage() }}</span>
            @if ($designations->hasMorePages())
                <a class="page-link" href="{{ $designations->nextPageUrl() }}">Next</a>
            @else
                <span class="page-link disabled">Next</span>
            @endif
        </nav>
    @endif
</section>
@endsection
