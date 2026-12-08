@extends('admin.layout', ['heading' => 'Projects & Tasks', 'title' => 'Projects'])

@section('content')
<p class="invoice-subtitle">Manage internal and client projects, project managers, team assignments, tasks, and progress</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

@if (auth()->user()->hasPermission('projects.manage'))
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Create New Project</h2>
        <a href="{{ route('admin.projects.reports') }}" class="admin-button secondary">Progress Reports</a>
    </div>
    <form method="POST" action="{{ route('admin.projects.store') }}" class="invoice-form-grid">
        @csrf
        <label>Project Name <input type="text" name="name" value="{{ old('name') }}" required></label>
        <label>Client / Account <input type="text" name="client_name" value="{{ old('client_name') }}" placeholder="Internal / Client name"></label>
        <label>Project Manager
            <select name="project_manager_id">
                <option value="">Unassigned</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                @endforeach
            </select>
        </label>
        <label>Department
            <select name="department_id">
                <option value="">Cross-Functional</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Status
            <select name="status" required>
                @foreach (\App\Models\Projects\ErpProject::STATUSES as $k => $lbl)
                    <option value="{{ $k }}" @selected($k === 'active')>{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Priority
            <select name="priority" required>
                @foreach (\App\Models\Projects\ErpProject::PRIORITIES as $k => $lbl)
                    <option value="{{ $k }}" @selected($k === 'medium')>{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Start Date <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}"></label>
        <label>Due Date <input type="date" name="due_date" value="{{ old('due_date', now()->addMonth()->toDateString()) }}"></label>
        <label>Budget (&#8377;) <input type="number" step="0.01" min="0" name="budget_amount" value="{{ old('budget_amount') }}"></label>
        <label>Description <input type="text" name="description" value="{{ old('description') }}"></label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Create Project</button>
        </div>
    </form>
</section>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Project Directory</h2>
        <form method="GET" action="{{ route('admin.projects.index') }}" style="display:flex; gap:8px;">
            <select name="status" style="width:auto; min-height:38px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Projects\ErpProject::STATUSES as $k => $lbl)
                    <option value="{{ $k }}" @selected($activeStatus === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <select name="priority" style="width:auto; min-height:38px;">
                <option value="">All Priorities</option>
                @foreach (\App\Models\Projects\ErpProject::PRIORITIES as $k => $lbl)
                    <option value="{{ $k }}" @selected($activePriority === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Project</th><th>Manager</th><th>Timeline</th><th>Priority</th><th>Team / Tasks</th><th>Progress</th><th>Status</th><th>Open</th></tr></thead>
            <tbody>
                @forelse ($projects as $prj)
                    <tr>
                        <td><strong>{{ $prj->project_code }}</strong></td>
                        <td><strong>{{ $prj->name }}</strong><br><small style="color:#64748b;">{{ $prj->client_name ?: 'Internal Initiative' }}</small></td>
                        <td>{{ $prj->manager?->fullName() ?? 'Unassigned' }}</td>
                        <td>{{ $prj->start_date?->format('M j') ?? '-' }} &ndash; {{ $prj->due_date?->format('M j, Y') ?? '-' }}</td>
                        <td><span class="status-pill status-pill--draft">{{ ucfirst($prj->priority) }}</span></td>
                        <td>{{ $prj->members_count }} members / {{ $prj->tasks_count }} tasks</td>
                        <td><strong>{{ $prj->progress_percent }}%</strong></td>
                        <td><span class="status-pill {{ $prj->status === 'completed' ? 'status-pill--active' : 'status-pill--sent' }}">{{ \App\Models\Projects\ErpProject::STATUSES[$prj->status] ?? $prj->status }}</span></td>
                        <td><a href="{{ route('admin.projects.show', $prj) }}" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center; padding:24px; color:#64748b;">No projects created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $projects->links() }}</div>
</section>
@endsection
