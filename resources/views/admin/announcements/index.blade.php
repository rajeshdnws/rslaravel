@extends(request()->routeIs('employee.*') ? 'employee.layout' : 'admin.layout', ['heading' => 'Announcements', 'title' => 'Company Announcements'])

@section('content')
<p class="invoice-subtitle">Company-wide and department notices</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Announcements ({{ $announcements->total() }})</h2>
        @if ($canManage)
            <a class="btn-new-invoice" href="{{ route('admin.announcements.create') }}">+ New Announcement</a>
        @endif
    </div>

    <div class="erp-timeline">
        @forelse ($announcements as $item)
            <article class="erp-timeline-item" style="border-left-color:{{ $item->priority === 'urgent' ? '#ef4444' : ($item->priority === 'important' ? '#f97316' : '#4f6ef7') }};">
                <div class="erp-timeline-head">
                    <div>
                        <strong style="font-size:15px;">{{ $item->title }}</strong>
                        <span class="status-pill {{ $item->priority === 'urgent' ? 'status-pill--overdue' : ($item->priority === 'important' ? 'status-pill--notice_period' : 'status-pill--draft') }}" style="margin-left:8px; padding:2px 8px; font-size:11px;">
                            {{ strtoupper($item->priority) }}
                        </span>
                    </div>
                    <span style="color:#64748b; font-size:12px;">
                        {{ $item->department?->name ?? 'All Company' }} · {{ $item->publish_at?->format('M j, Y') ?? $item->created_at?->format('M j, Y') }}
                    </span>
                </div>
                <p style="margin-top:8px; color:#334155;">{!! nl2br(e($item->content)) !!}</p>
                @if ($canManage)
                    <div style="display:flex; gap:10px; margin-top:10px;">
                        <a class="quick-status-btn" href="{{ route('admin.announcements.edit', $item) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" data-confirm="Delete this announcement?" data-confirm-title="Delete Announcement">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <p style="color:#64748b;">No announcements posted yet.</p>
        @endforelse
    </div>

    @if ($announcements->hasPages())
        <nav class="pagination">
            @if ($announcements->onFirstPage()) <span class="page-link disabled">Previous</span> @else <a class="page-link" href="{{ $announcements->previousPageUrl() }}">Previous</a> @endif
            <span class="page-status">Page {{ $announcements->currentPage() }} of {{ $announcements->lastPage() }}</span>
            @if ($announcements->hasMorePages()) <a class="page-link" href="{{ $announcements->nextPageUrl() }}">Next</a> @else <span class="page-link disabled">Next</span> @endif
        </nav>
    @endif
</section>
@endsection
