@extends('employee.layout', ['heading' => "{$task->task_code}: {$task->title}", 'title' => $task->title])

@section('content')
<p class="invoice-subtitle">Project: <strong>{{ $task->project?->project_code }} — {{ $task->project?->name }}</strong></p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<div class="invoice-doc-grid">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Task Update</h2>
            <a href="{{ route('employee.projects') }}" class="admin-button secondary">Back</a>
        </div>
        <p style="font-size:13.5px; color:#334155; margin-bottom:14px;">{{ $task->description ?: 'No detailed description.' }}</p>
        <p style="font-size:13px; color:#64748b; margin-bottom:14px;">
            Priority: <strong>{{ ucfirst($task->priority) }}</strong> &middot;
            Start: {{ $task->start_date?->format('M j, Y') ?? '-' }} &middot;
            Due: {{ $task->due_date?->format('M j, Y') ?? '-' }}
        </p>

        @can('updateStatus', $task)
            <form method="POST" action="{{ route('employee.tasks.status', $task) }}" class="invoice-form-grid">
                @csrf
                @method('PATCH')
                <label>Status
                    <select name="status" required>
                        @foreach (\App\Models\Projects\ErpTask::STATUSES as $k => $lbl)
                            <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Actual Hours <input type="number" step="0.5" min="0" name="actual_hours" value="{{ $task->actual_hours }}"></label>
                <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Save Progress</button></div>
            </form>
        @endcan
    </section>

    <section class="panel invoice-panel">
        <div class="invoice-panel-head"><h2>Comments ({{ $task->comments->count() }})</h2></div>
        <form method="POST" action="{{ route('employee.tasks.comments.store', $task) }}" style="margin-bottom:16px;">
            @csrf
            <label>Post Update / Comment
                <textarea name="comment" rows="3" required></textarea>
            </label>
            <button type="submit" class="admin-button" style="margin-top:8px;">Post Comment</button>
        </form>

        @forelse ($task->comments as $c)
            <div class="invoice-section-card" style="margin-bottom:10px; padding:12px;">
                <div style="font-size:12px; color:#64748b; margin-bottom:4px;">
                    <strong>{{ $c->employee?->fullName() ?? $c->user?->name ?? 'User' }}</strong> &middot; {{ $c->created_at->format('M j, Y H:i') }}
                </div>
                <div style="font-size:13.5px;">{{ $c->comment }}</div>
            </div>
        @empty
            <p style="font-size:13px; color:#64748b;">No comments yet.</p>
        @endforelse
    </section>
</div>
@endsection
