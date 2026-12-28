@extends('admin.layout', [
    'heading' => 'Invoice '.$invoice->invoice_number,
    'title' => 'Invoice '.$invoice->invoice_number,
])

@section('content')
@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="panel-head">
        <div>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <h2>{{ $invoice->invoice_number }}</h2>
                <span class="status-pill status-pill--{{ strtolower($invoice->status) }}">
                    {{ $invoice->status }}
                </span>
            </div>
            <p style="margin-top:6px;">
                Issued {{ $invoice->invoice_date?->format('n/j/Y') ?? '-' }}
                @if ($invoice->due_date)
                    · Due {{ $invoice->due_date->format('n/j/Y') }}
                @endif
            </p>
        </div>

        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <a class="admin-button secondary" href="{{ route('admin.invoices') }}">Back</a>
            <a class="admin-button secondary" href="{{ route('admin.invoices.download', $invoice) }}" target="_blank" rel="noopener">Print / PDF</a>
            <a class="admin-button secondary" href="{{ route('admin.invoices.download', ['invoice' => $invoice, 'download' => 1]) }}">Download HTML</a>
            @if ($invoice->canEdit())
                <a class="admin-button" href="{{ route('admin.invoices.edit', $invoice) }}">Edit</a>
            @endif
        </div>
    </div>

    @if ($invoice->canChangeQuickStatus())
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:22px; padding:12px 14px; border:1px solid var(--line); border-radius:8px; background:#f8fafc;">
            <span style="font-size:13px; font-weight:700; color:#64748b; align-self:center; margin-right:6px;">Quick Actions:</span>

            @if ($invoice->status === \App\Models\Invoice::STATUS_DRAFT)
                <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="SENT">
                    <button type="submit" class="admin-button secondary" style="min-height:34px;">Mark as Sent</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" style="margin:0;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="PAID">
                <button type="submit" class="admin-button" style="min-height:34px; background:#10b981;">Mark as Paid</button>
            </form>

            @if ($invoice->status !== \App\Models\Invoice::STATUS_OVERDUE)
                <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="OVERDUE">
                    <button type="submit" class="admin-button" style="min-height:34px; background:#ef4444;">Mark Overdue</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" style="margin:0;" data-confirm="Cancel invoice {{ $invoice->invoice_number }}?" data-confirm-title="Cancel Invoice">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="CANCELLED">
                <button type="submit" class="admin-button secondary" style="min-height:34px;">Cancel Invoice</button>
            </form>
        </div>
    @endif

    <div class="invoice-doc-grid">
        <div class="invoice-info-card">
            <h3>From</h3>
            <img src="https://rsorangetech.com/rslogo.png" alt="{{ $company['name'] }}" style="max-height:40px; width:auto; margin-bottom:8px; display:block;">
            <p><strong>{{ $company['name'] }}</strong></p>
            @if (! empty($company['address']))
                <p>{!! nl2br(e($company['address'])) !!}</p>
            @endif
            <p>{{ $company['email'] }}</p>
            <p>{{ $company['phone'] }}</p>
            @if (! empty($company['cin']))
                <p>CIN: {{ $company['cin'] }}</p>
            @endif
            @if (! empty($company['gstin']))
                <p>GSTIN: {{ $company['gstin'] }}</p>
            @endif
        </div>

        <div class="invoice-info-card">
            <h3>Bill To</h3>
            <p><strong>{{ $invoice->customer_name }}</strong></p>
            @if ($invoice->customer_email) <p>{{ $invoice->customer_email }}</p> @endif
            @if ($invoice->customer_phone) <p>{{ $invoice->customer_phone }}</p> @endif
            @if ($invoice->customer_country) <p>{{ $invoice->customer_country }}</p> @endif
            @if ($invoice->customer_gst_number) <p>GSTIN: {{ $invoice->customer_gst_number }}</p> @endif
            @if ($invoice->customer_address) <p>{!! nl2br(e($invoice->customer_address)) !!}</p> @endif
        </div>
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th>Service Type</th>
                    <th>SAC Code</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->service_type ?? 'Service' }}</td>
                        <td>{{ $item->sac_code ?: '-' }}</td>
                        <td>{{ number_format((float) $item->quantity, 2, '.', '') }}</td>
                        <td>{{ $invoice->currencySymbol() }}{{ number_format((float) $item->unit_price, 2, '.', '') }}</td>
                        <td><strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $item->line_total, 2, '.', '') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:#64748b;">No line items recorded.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="invoice-totals-box">
        <div class="invoice-totals-row">
            <span>Subtotal</span>
            <strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->subtotal, 2, '.', '') }}</strong>
        </div>
        @if ((float) $invoice->discount_amount > 0)
            <div class="invoice-totals-row">
                <span>Discount {{ (float) $invoice->discount_rate > 0 ? '('.number_format((float) $invoice->discount_rate, 2, '.', '').'%)' : '' }}</span>
                <strong>-{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->discount_amount, 2, '.', '') }}</strong>
            </div>
        @endif
        <div class="invoice-totals-row">
            <span>GST {{ (float) $invoice->gst_rate > 0 ? '('.number_format((float) $invoice->gst_rate, 2, '.', '').'%)' : '' }}</span>
            <strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->tax_amount, 2, '.', '') }}</strong>
        </div>
        @if ($invoice->tds_required && (float) $invoice->tds_amount > 0)
            <div class="invoice-totals-row">
                <span>TDS (-{{ number_format((float) $invoice->tds_rate, 2, '.', '') }}%)</span>
                <strong>-{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->tds_amount, 2, '.', '') }}</strong>
            </div>
        @endif
        <div class="invoice-totals-row total">
            <span>Total Amount</span>
            <strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->total_amount, 2, '.', '') }}</strong>
        </div>
        @if ((float) $invoice->advance_received > 0)
            <div class="invoice-totals-row">
                <span>Advance Received</span>
                <strong>-{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->advance_received, 2, '.', '') }}</strong>
            </div>
        @endif
        <div class="invoice-totals-row">
            <span>Total Paid</span>
            <strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->paid_amount, 2, '.', '') }}</strong>
        </div>
        <div class="invoice-totals-row total">
            <span>Balance Due</span>
            <strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $invoice->balance_due, 2, '.', '') }}</strong>
        </div>
        <div class="invoice-totals-row" style="font-size:12px; color:#64748b;">
            <span>Amount in words</span>
            <span style="text-align:right; max-width:210px;">{{ $invoice->amountInWords() }}</span>
        </div>
    </div>

    {{-- Payment Section --}}
    <div class="invoice-section-card" style="margin-top:24px;">
        <h3 class="invoice-section-title">Payments</h3>

        @if ($invoice->shouldShowAccountDetails())
            <div class="invoice-info-card" style="margin-bottom:16px;">
                <h3>Account Details</h3>
                <p>{!! nl2br(e($invoice->resolvedAccountDetails())) !!}</p>
            </div>
        @endif

        @if ($invoice->payments->isNotEmpty())
            <div class="table-wrap" style="margin-bottom:16px;">
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Reference #</th>
                            <th>Amount</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date?->format('n/j/Y') ?? '-' }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td>{{ $payment->reference_number ?: '-' }}</td>
                                <td><strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $payment->amount, 2, '.', '') }}</strong></td>
                                <td>{{ $payment->notes ?: '-' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.invoices.payments.destroy', [$invoice, $payment]) }}" data-confirm="Remove this payment?" data-confirm-title="Remove Payment">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="quick-status-btn quick-status-btn--due">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="font-size:13px; color:#64748b; margin-bottom:14px;">No payments recorded yet.</p>
        @endif

        @if ($invoice->status !== \App\Models\Invoice::STATUS_CANCELLED)
            <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="invoice-payment-grid-row" style="margin-bottom:0;">
                @csrf
                <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required>
                <select name="payment_method" required>
                    @foreach (\App\Models\InvoicePayment::METHODS as $method)
                        <option value="{{ $method }}">{{ $method }}</option>
                    @endforeach
                </select>
                <input type="text" name="reference_number" placeholder="UPI / UTR / Ref #">
                <input type="number" step="0.01" min="0.01" name="amount" value="{{ (float) $invoice->balance_due > 0 ? number_format((float) $invoice->balance_due, 2, '.', '') : '' }}" placeholder="Amount" required>
                <input type="text" name="notes" placeholder="Payment note">
                <button type="submit" class="admin-button" style="min-height:42px; padding:0 12px;">Add</button>
            </form>
        @endif
    </div>

    {{-- Accounting Integration & Refunds Section --}}
    @if ((float) $invoice->paid_amount > 0 || $invoice->refunds->isNotEmpty() || $glEntries->isNotEmpty())
        <div class="invoice-section-card" style="margin-top:20px;">
            <h3 class="invoice-section-title">Accounting Ledger Trace &amp; Refunds</h3>

            @if ($glEntries->isNotEmpty())
                <div style="margin-bottom:14px; font-size:13px;">
                    <strong>Posted Journal Vouchers:</strong>
                    @foreach ($glEntries as $ge)
                        <span class="status-pill {{ $ge->status === 'reversed' ? 'status-pill--overdue' : 'status-pill--active' }}" style="margin-right:6px;">
                            {{ $ge->entry_number }} ({{ ucfirst($ge->entry_type) }}: &#8377;{{ number_format((float) $ge->total_debit, 2) }})
                        </span>
                    @endforeach
                </div>
            @endif

            @if ($invoice->refunds->isNotEmpty())
                <div class="table-wrap" style="margin-bottom:14px;">
                    <table class="invoice-table">
                        <thead><tr><th>Refund #</th><th>Date</th><th>Amount</th><th>Reason</th><th>GL Voucher</th></tr></thead>
                        <tbody>
                            @foreach ($invoice->refunds as $rf)
                                <tr>
                                    <td><strong>{{ $rf->refund_number }}</strong></td>
                                    <td>{{ $rf->refund_date->format('n/j/Y') }}</td>
                                    <td><strong>{{ $invoice->currencySymbol() }}{{ number_format((float) $rf->amount, 2) }}</strong></td>
                                    <td>{{ $rf->reason }}</td>
                                    <td><code>{{ $rf->journalEntry?->entry_number ?? '-' }}</code></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ((float) $invoice->paid_amount > 0 && $bankCashAccounts->isNotEmpty())
                <form method="POST" action="{{ route('admin.invoices.refund', $invoice) }}" class="invoice-payment-grid-row" style="margin-bottom:0;">
                    @csrf
                    <input type="date" name="refund_date" value="{{ now()->toDateString() }}" required>
                    <select name="bank_cash_account_id">
                        @foreach ($bankCashAccounts as $ba)
                            <option value="{{ $ba->id }}">{{ $ba->account_name }}</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="payment_method" value="Bank Transfer">
                    <input type="text" name="reference_number" placeholder="Refund Ref #">
                    <input type="number" step="0.01" min="0.01" name="amount" placeholder="Refund Amt" required>
                    <input type="text" name="reason" placeholder="Cancellation / Credit Reason" required>
                    <button type="submit" class="admin-button secondary" style="min-height:42px; padding:0 12px;">Record Refund</button>
                </form>
            @endif
        </div>
    @endif

    @if ($invoice->notes || $invoice->terms)
        <div class="invoice-doc-grid" style="margin-top:24px; margin-bottom:0;">
            @if ($invoice->notes)
                <div class="invoice-info-card">
                    <h3>Notes</h3>
                    <p>{!! nl2br(e($invoice->notes)) !!}</p>
                </div>
            @endif
            @if ($invoice->terms)
                <div class="invoice-info-card">
                    <h3>Terms &amp; Conditions</h3>
                    <p>{!! nl2br(e($invoice->terms)) !!}</p>
                </div>
            @endif
        </div>
    @endif
</section>
@endsection
