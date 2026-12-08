@extends('employee.layout', ['heading' => 'My Projects & Tasks', 'title' => 'My Projects & Tasks'])

@section('content')
<p class="invoice-subtitle">Projects you are assigned to and tasks allocated to you</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Assigned Projects</h2></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Project</th><th>Manager</th><th>Due Date</th><th>Progress</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($projects as $prj)
                    <tr>
                        <td><strong>{{ $prj->project_code }}</strong></td>
                        <td><strong>{{ $prj->name }}</strong><br><small style="color:#64748b;">{{ $prj->description }}</small></td>
                        <td>{{ $prj->manager?->fullName() ?? '-' }}</td>
                        <td>{{ $prj->due_date?->format('M j, Y') ?? '-' }}</td>
                        <td><strong>{{ $prj->progress_percent }}%</strong></td>
                        <td><span class="status-pill status-pill--sent">{{ \App\Models\Projects\ErpProject::STATUSES[$prj->status] ?? $prj->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No assigned projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head"><h2>My Assigned Tasks</h2></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Task #</th><th>Title</th><th>Project</th><th>Priority</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td><strong>{{ $task->task_code }}</strong></td>
                        <td><a href="{{ route('employee.tasks.show', $task) }}" style="color:#ea580c; font-weight:700;">{{ $task->title }}</a></td>
                        <td>{{ $task->project?->name }}</td>
                        <td>{{ ucfirst($task->priority) }}</td>
                        <td>{{ $task->due_date?->format('M j, Y') ?? '-' }}</td>
                        <td><span class="status-pill status-pill--draft">{{ \App\Models\Projects\ErpTask::STATUSES[$task->status] ?? $task->status }}</span></td>
                        <td><a href="{{ route('employee.tasks.show', $task) }}" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">Open Task</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No tasks assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
