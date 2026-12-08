@extends('admin.layout', ['heading' => 'Invoices', 'title' => 'Invoices'])

@section('content')
<p class="invoice-subtitle">Manage your business operations efficiently</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Invoices ({{ $invoices->total() }})</h2>
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.invoices.reports') }}">Financial Report</a>
            <a class="btn-new-invoice" href="{{ route('admin.invoices.create') }}">+ New Invoice</a>
        </div>
    </div>

    <div class="invoice-toolbar">
        <div class="invoice-filter-tabs" role="tablist" aria-label="Invoice status filters">
            <a
                class="invoice-tab {{ $activeStatus === 'ALL' ? 'active' : '' }}"
                href="{{ route('admin.invoices', array_filter(['q' => $search])) }}"
            >
                All
            </a>
            @foreach (\App\Models\Invoice::STATUSES as $statusOption)
                <a
                    class="invoice-tab {{ $activeStatus === $statusOption ? 'active' : '' }}"
                    href="{{ route('admin.invoices', array_filter(['status' => $statusOption, 'q' => $search])) }}"
                >
                    {{ $statusOption }}
                </a>
            @endforeach
        </div>

        <form class="invoice-search-form" method="GET" action="{{ route('admin.invoices') }}">
            @if ($activeStatus !== 'ALL')
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Search invoice # or customer...">
            <button type="submit" class="admin-button secondary" style="min-height: 36px; padding: 0 12px;">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.invoices', $activeStatus !== 'ALL' ? ['status' => $activeStatus] : []) }}" class="admin-button secondary" style="min-height: 36px; padding: 0 12px; display: inline-flex; align-items: center;">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th data-sort-col="0">INVOICE #</th>
                    <th data-sort-col="1">CUSTOMER</th>
                    <th data-sort-col="2">DATE</th>
                    <th data-sort-col="3">DUE DATE</th>
                    <th data-sort-col="4">BALANCE DUE</th>
                    <th data-sort-col="5">STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td>
                            <a class="invoice-number-link" href="{{ route('admin.invoices.show', $invoice) }}">
                                {{ $invoice->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $invoice->customer_name }}</td>
                        <td>{{ $invoice->invoice_date?->format('n/j/Y') ?? '-' }}</td>
                        <td>{{ $invoice->due_date?->format('n/j/Y') ?? '-' }}</td>
                        <td>
                            {{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->balance_due, 2, '.', '') }}
                            @if ($invoice->status === \App\Models\Invoice::STATUS_PAID && (float) $invoice->total_amount > 0)
                                <small style="display:block; color:#64748b; font-size:11px;">Total: {{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->total_amount, 2, '.', '') }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="status-pill status-pill--{{ strtolower($invoice->status) }}">
                                {{ $invoice->status }}
                            </span>
                        </td>
                        <td class="actions-td">
                            <div class="invoice-actions">
                                <a class="icon-action icon-action--view" href="{{ route('admin.invoices.show', $invoice) }}" title="View Invoice" aria-label="View Invoice">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>

                                <a class="icon-action icon-action--download" href="{{ route('admin.invoices.download', $invoice) }}" target="_blank" rel="noopener" title="Download / Print Invoice" aria-label="Download Invoice">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                </a>

                                @if ($invoice->canEdit())
                                    <a class="icon-action icon-action--edit" href="{{ route('admin.invoices.edit', $invoice) }}" title="Edit Invoice" aria-label="Edit Invoice">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" data-confirm="Delete invoice {{ $invoice->invoice_number }}? This action cannot be undone." data-confirm-title="Delete Invoice">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-action icon-action--delete" title="Delete Invoice" aria-label="Delete Invoice">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>

                                @if ($invoice->canChangeQuickStatus())
                                    <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="PAID">
                                        <button type="submit" class="quick-status-btn quick-status-btn--paid">Paid</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="OVERDUE">
                                        <button type="submit" class="quick-status-btn quick-status-btn--due">Due</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" data-confirm="Cancel invoice {{ $invoice->invoice_number }}?" data-confirm-title="Cancel Invoice">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="CANCELLED">
                                        <button type="submit" class="quick-status-btn quick-status-btn--cancel">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 0; border: 0;">
                            <x-admin.empty-state icon="file-text" :title="'No invoices found' . ($activeStatus !== 'ALL' ? ' for status ' . $activeStatus : '')" description="Create an invoice or clear the active filter to view matching invoices.">
                                <x-slot:action>
                                    <a class="admin-button btn-sm" href="{{ route('admin.invoices.create') }}">+ New Invoice</a>
                                </x-slot:action>
                            </x-admin.empty-state>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-admin.pagination :paginator="$invoices" />
</section>
@endsection
