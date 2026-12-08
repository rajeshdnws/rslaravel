@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', ['heading' => 'Notifications', 'title' => 'Notifications'])

@section('content')
<p class="invoice-subtitle">Pending approval alerts and HR / Leave / Attendance decisions</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Notifications ({{ $notifications->total() }})</h2>
        <form method="POST" action="{{ route($isPortalRoute ? 'employee.notifications.read-all' : 'admin.notifications.read-all') }}">
            @csrf
            <button type="submit" class="admin-button secondary" style="min-height:36px;">Mark All as Read</button>
        </form>
    </div>

    <div class="erp-timeline">
        @forelse ($notifications as $notification)
            <div class="erp-timeline-item" style="{{ $notification->read_at ? 'opacity:0.75; border-left-color:#cbd5e1;' : '' }}">
                <div class="erp-timeline-head">
                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                    <span style="color:#64748b;">{{ $notification->created_at?->diffForHumans() }}</span>
                </div>
                <p style="margin:4px 0 8px; color:#334155;">{{ $notification->data['message'] ?? '' }}</p>
                <form method="POST" action="{{ route($isPortalRoute ? 'employee.notifications.read' : 'admin.notifications.read', $notification->id) }}">
                    @csrf
                    <button type="submit" class="quick-status-btn quick-status-btn--paid">
                        {{ $notification->read_at ? 'Open' : 'Mark Read & Open' }}
                    </button>
                </form>
            </div>
        @empty
            <p style="color:#64748b;">No notifications yet.</p>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <nav class="pagination">
            @if ($notifications->onFirstPage()) <span class="page-link disabled">Previous</span> @else <a class="page-link" href="{{ $notifications->previousPageUrl() }}">Previous</a> @endif
            <span class="page-status">Page {{ $notifications->currentPage() }} of {{ $notifications->lastPage() }}</span>
            @if ($notifications->hasMorePages()) <a class="page-link" href="{{ $notifications->nextPageUrl() }}">Next</a> @else <span class="page-link disabled">Next</span> @endif
        </nav>
    @endif
</section>
@endsection
