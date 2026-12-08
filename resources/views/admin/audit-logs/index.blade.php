@extends('admin.layout', ['heading' => 'Audit Logs', 'title' => 'Audit Logs'])

@section('content')
<p class="invoice-subtitle">Immutable activity history for employees, documents, departments, designations, and role updates</p>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Audit Logs ({{ $logs->total() }})</h2>
    </div>

    <form method="GET" action="{{ route('admin.audit-logs') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search summary or action..." style="max-width:260px; min-height:38px;">
        <select name="action" style="width:auto; min-height:38px;" onchange="this.form.submit()">
            <option value="">All Actions</option>
            @foreach ($actions as $act)
                <option value="{{ $act }}" @selected($activeAction === $act)>{{ strtoupper(str_replace('_', ' ', $act)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        @if ($search !== '' || $activeAction !== '')
            <a href="{{ route('admin.audit-logs') }}" class="admin-button secondary" style="min-height:38px; display:inline-flex; align-items:center;">Clear</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>TIMESTAMP</th>
                    <th>ACTOR</th>
                    <th>ACTION</th>
                    <th>SUMMARY</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('M j, Y H:i:s') }}</td>
                        <td>{{ $log->user?->name ?? 'System' }}</td>
                        <td><strong>{{ strtoupper(str_replace('_', ' ', $log->action)) }}</strong></td>
                        <td>{{ $log->summary ?: class_basename($log->auditable_type).' #'.$log->auditable_id }}</td>
                        <td>{{ $log->ip_address ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:28px; color:#64748b;">No audit logs recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <nav class="pagination" aria-label="Audit logs pagination">
            @if ($logs->onFirstPage())
                <span class="page-link disabled">Previous</span>
            @else
                <a class="page-link" href="{{ $logs->previousPageUrl() }}">Previous</a>
            @endif
            <span class="page-status">Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}</span>
            @if ($logs->hasMorePages())
                <a class="page-link" href="{{ $logs->nextPageUrl() }}">Next</a>
            @else
                <span class="page-link disabled">Next</span>
            @endif
        </nav>
    @endif
</section>
@endsection
