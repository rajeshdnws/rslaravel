@extends('admin.layout', ['heading' => 'Project Progress Reports', 'title' => 'Project Progress Reports'])

@section('content')
<p class="invoice-subtitle">Portfolio-wide completion metrics, task status mix, overdue items, and delivery health</p>

<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card"><div class="report-kpi-label">Total Projects</div><div class="report-kpi-value">{{ $projects->count() }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Total Tasks</div><div class="report-kpi-value">{{ $totalTasks }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Completed Tasks</div><div class="report-kpi-value" style="color:#15803d;">{{ $completedTasks }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Overdue Tasks</div><div class="report-kpi-value" style="color:{{ $overdueTasks > 0 ? '#dc2626' : '#15803d' }};">{{ $overdueTasks }}</div></article>
</section>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Task Status Breakdown</h2>
        <a href="{{ route('admin.projects.index') }}" class="admin-button secondary">Back to Projects</a>
    </div>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        @foreach ($taskBreakdown as $st)
            <div class="invoice-section-card" style="min-width:140px; padding:12px 16px;">
                <div style="font-size:12px; color:#64748b;">{{ $st['label'] }}</div>
                <strong style="font-size:20px;">{{ $st['count'] }}</strong>
            </div>
        @endforeach
    </div>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head"><h2>Project Completion Summary</h2></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Project</th><th>Manager</th><th>Tasks (Done / Total)</th><th>Completion Progress</th><th>Due Date</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($projects as $prj)
                    @php
                        $doneCount = $prj->tasks->where('status', 'completed')->count();
                        $totalCount = $prj->tasks->count();
                    @endphp
                    <tr>
                        <td><strong>{{ $prj->project_code }}</strong> — {{ $prj->name }}</td>
                        <td>{{ $prj->manager?->fullName() ?? 'Unassigned' }}</td>
                        <td>{{ $doneCount }} / {{ $totalCount }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <div style="width:120px; height:8px; background:#e2e8f0; border-radius:999px; overflow:hidden;">
                                    <div style="width:{{ $prj->progress_percent }}%; height:100%; background:#16a34a;"></div>
                                </div>
                                <strong>{{ $prj->progress_percent }}%</strong>
                            </div>
                        </td>
                        <td>{{ $prj->due_date?->format('M j, Y') ?? '-' }}</td>
                        <td><span class="status-pill {{ $prj->status === 'completed' ? 'status-pill--active' : 'status-pill--sent' }}">{{ \App\Models\Projects\ErpProject::STATUSES[$prj->status] ?? $prj->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:#64748b; padding:24px;">No projects available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
