@extends('admin.layout', ['heading' => "{$project->project_code}: {$project->name}", 'title' => $project->name])

@section('content')
<p class="invoice-subtitle">
    Project Manager: <strong>{{ $project->manager?->fullName() ?? 'Unassigned' }}</strong> &middot;
    Progress: <strong>{{ $project->progress_percent }}%</strong> &middot;
    Status: <strong>{{ \App\Models\Projects\ErpProject::STATUSES[$project->status] ?? $project->status }}</strong>
</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div style="flex:1; min-width:240px;">
            <div style="font-size:13px; color:#475569;">{{ $project->description ?: 'No project description provided.' }}</div>
            <div style="margin-top:10px; background:#e2e8f0; border-radius:999px; height:10px; max-width:420px; overflow:hidden;">
                <div style="background:#ea580c; height:100%; width:{{ $project->progress_percent }}%;"></div>
            </div>
        </div>
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            @can('manage', $project)
                <form method="POST" action="{{ route('admin.projects.status', $project) }}" style="display:flex; gap:6px;">
                    @csrf
                    @method('PATCH')
                    <select name="status" style="width:auto; min-height:36px;">
                        @foreach (\App\Models\Projects\ErpProject::STATUSES as $k => $lbl)
                            <option value="{{ $k }}" @selected($project->status === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="admin-button" style="min-height:36px;">Update Status</button>
                </form>
            @endcan
            <a href="{{ route('admin.projects.index') }}" class="admin-button secondary">Back to Projects</a>
        </div>
    </div>
</section>

<div class="invoice-doc-grid" style="margin-bottom:20px;">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head"><h2>Assigned Team Members</h2></div>
        @can('manage', $project)
            <form method="POST" action="{{ route('admin.projects.members.store', $project) }}" class="invoice-form-grid" style="margin-bottom:14px;">
                @csrf
                <label>Employee
                    <select name="employee_id" required>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Project Role <input type="text" name="project_role" value="Developer" required></label>
                <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Assign Member</button></div>
            </form>
        @endcan

        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Employee</th><th>Role</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse ($project->members as $member)
                        <tr>
                            <td><strong>{{ $member->fullName() }}</strong><br><small style="color:#64748b;">{{ $member->employee_code }}</small></td>
                            <td>{{ $member->pivot->project_role }}</td>
                            <td>
                                @can('manage', $project)
                                    <form method="POST" action="{{ route('admin.projects.members.destroy', [$project, $member]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-button secondary" style="padding:4px 8px; font-size:11px;">Remove</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center; color:#64748b;">No members assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @can('manage', $project)
    <section class="panel invoice-panel">
        <div class="invoice-panel-head"><h2>Create Task</h2></div>
        <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}" class="invoice-form-grid">
            @csrf
            <label>Task Title <input type="text" name="title" required></label>
            <label>Assign To
                <select name="assigned_to">
                    <option value="">Unassigned</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select name="status" required>
                    @foreach (\App\Models\Projects\ErpTask::STATUSES as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>Priority
                <select name="priority" required>
                    @foreach (\App\Models\Projects\ErpTask::PRIORITIES as $k => $lbl)
                        <option value="{{ $k }}" @selected($k === 'medium')>{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>Start Date <input type="date" name="start_date" value="{{ now()->toDateString() }}"></label>
            <label>Due Date <input type="date" name="due_date" value="{{ now()->addDays(7)->toDateString() }}"></label>
            <label>Est. Hours <input type="number" step="0.5" min="0" name="estimated_hours"></label>
            <label>Description <input type="text" name="description"></label>
            <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Add Task</button></div>
        </form>
    </section>
    @endcan
</div>

<section class="panel invoice-panel">
    <div class="invoice-panel-head"><h2>Project Tasks ({{ $project->tasks->count() }})</h2></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Task #</th><th>Title</th><th>Assignee</th><th>Dates</th><th>Priority</th><th>Status</th><th>Progress</th><th>Comments</th></tr></thead>
            <tbody>
                @forelse ($project->tasks as $task)
                    <tr>
                        <td><strong>{{ $task->task_code }}</strong></td>
                        <td><a href="{{ route('admin.projects.tasks.show', $task) }}" style="font-weight:700; color:#ea580c;">{{ $task->title }}</a></td>
                        <td>{{ $task->assignee?->fullName() ?? 'Unassigned' }}</td>
                        <td>{{ $task->start_date?->format('M j') ?? '-' }} &ndash; {{ $task->due_date?->format('M j, Y') ?? '-' }}</td>
                        <td><span class="status-pill status-pill--draft">{{ ucfirst($task->priority) }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.projects.tasks.update', $task) }}" style="display:flex; gap:4px; align-items:center;">
                                @csrf
                                @method('PATCH')
                                <select name="status" style="width:auto; min-height:30px; font-size:12px; padding:2px 6px;">
                                    @foreach (\App\Models\Projects\ErpTask::STATUSES as $k => $lbl)
                                        <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="admin-button secondary" style="padding:4px 8px; font-size:11px; min-height:30px;">Save</button>
                            </form>
                        </td>
                        <td><strong>{{ $task->progress_percent }}%</strong></td>
                        <td><a href="{{ route('admin.projects.tasks.show', $task) }}">{{ $task->comments->count() }} comments</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; padding:24px; color:#64748b;">No tasks created for this project yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
