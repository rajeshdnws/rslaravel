<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $invoice->invoice_number }} - {{ $company['name'] }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            margin: 0;
            padding: 28px 20px;
            font-family: "Instrument Sans", "Segoe UI", Arial, Helvetica, sans-serif;
            color: #0f172a;
            background: #eef2f7;
            font-size: 13px;
            line-height: 1.45;
        }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
        }
        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }
        .sheet {
            position: relative;
            overflow: hidden;
            max-width: 820px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dbe4f0;
            border-radius: 10px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
        }
        .brand-accent-bar {
            height: 6px;
            background: linear-gradient(90deg, #f97316 0%, #ea580c 45%, #0f172a 100%);
        }
        .sheet-inner {
            padding: 28px 32px 28px;
        }
        .corner-ribbon {
            position: absolute;
            top: 18px;
            right: -52px;
            width: 180px;
            padding: 5px 0;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1em;
            color: #fff;
            transform: rotate(40deg);
            text-transform: uppercase;
            background: #64748b;
            box-shadow: 0 3px 8px rgba(15, 23, 42, .16);
            z-index: 2;
        }
        .corner-ribbon--paid { background: #10b981; }
        .corner-ribbon--overdue { background: #dc2626; }
        .corner-ribbon--sent { background: #2563eb; }
        .corner-ribbon--viewed { background: #7c3aed; }
        .corner-ribbon--cancelled { background: #6b7280; }

        .premium-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 18px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .brand-block {
            flex: 1 1 auto;
            min-width: 0;
        }
        .brand-logo-wrap {
            display: inline-block;
            margin-bottom: 8px;
        }
        .brand-logo-wrap img {
            max-height: 48px;
            width: auto;
            display: block;
        }
        .company-name {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .company-meta {
            font-size: 12px;
            color: #475569;
            line-height: 1.45;
        }
        .company-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }
        .meta-chip {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            font-size: 10.5px;
            font-weight: 700;
            color: #334155;
        }
        .invoice-head-box {
            flex: 0 0 280px;
            margin-right: 48px;
            padding: 13px 15px;
            border-radius: 8px;
            background: linear-gradient(135deg, #f8fafc 0%, #fff7ed 100%);
            border: 1px solid #cbd5e1;
        }
        .invoice-eyebrow {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: #ea580c;
            margin-bottom: 2px;
        }
        .invoice-num-title {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -.01em;
        }
        .invoice-meta-list {
            display: grid;
            gap: 4px;
            font-size: 11.5px;
        }
        .invoice-meta-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .invoice-meta-row span:first-child {
            color: #64748b;
            font-weight: 600;
        }
        .invoice-meta-row strong {
            color: #0f172a;
            text-align: right;
        }

        .party-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .party-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 15px;
            background: #f8fafc;
        }
        .party-card--bank {
            background: #fff;
            border-left: 3px solid #f97316;
        }
        .party-card h3 {
            margin: 0 0 6px;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
        }
        .party-title {
            font-size: 13.5px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .party-body {
            font-size: 12px;
            color: #334155;
            line-height: 1.45;
        }
        .bank-kv {
            display: grid;
            gap: 2px;
            font-size: 12px;
            color: #334155;
            line-height: 1.45;
        }

        table.ledger {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #0f172a;
            margin-bottom: 14px;
        }
        table.ledger tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        table.ledger th,
        table.ledger td {
            border: 1px solid #cbd5e1;
            padding: 7px 10px;
            vertical-align: top;
            font-size: 12px;
        }
        table.ledger thead th {
            background: #f1f5f9;
            border-bottom: 2px solid #0f172a;
            font-weight: 800;
            color: #0f172a;
            text-align: left;
            font-size: 11px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        table.ledger .num {
            text-align: right;
            white-space: nowrap;
        }
        table.ledger .row-shaded td {
            background: #f8fafc;
            font-weight: 700;
        }
        table.ledger .row-total td {
            background: #eef2f7;
            font-weight: 800;
            color: #0f172a;
        }
        table.ledger .label-right {
            text-align: right;
            font-weight: 700;
        }
        table.gst-inner {
            width: 100%;
            border-collapse: collapse;
        }
        table.gst-inner th,
        table.gst-inner td {
            border: 1px solid #cbd5e1;
            padding: 4px 7px;
            font-size: 11.5px;
            text-align: left;
        }
        table.gst-inner th {
            background: #f8fafc;
            font-weight: 700;
            color: #334155;
        }
        .payments-box {
            margin-top: 12px;
            margin-bottom: 12px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .payments-box h3 {
            margin: 0 0 6px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }
        table.pay-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        table.pay-table th,
        table.pay-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 11.5px;
            text-align: left;
        }
        table.pay-table th {
            background: #f8fafc;
        }
        .notes-terms {
            margin-top: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 11.5px;
            color: #334155;
            line-height: 1.45;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .notes-terms div + div {
            margin-top: 6px;
        }
        .footer-note {
            margin-top: 16px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }
        @media screen and (max-width: 720px) {
            .premium-header { flex-direction: column; }
            .invoice-head-box { width: 100%; margin-right: 0; flex: none; }
            .party-grid { grid-template-columns: 1fr; }
        }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet {
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                box-shadow: none;
                max-width: 100%;
                width: 100%;
            }
            .sheet-inner { padding: 18px 22px 20px; }
        }
    </style>
</head>
<body>
    @php
        $sym = $invoice->currencySymbol();
        $fmt = fn ($val) => $sym.number_format((float) $val, 2, '.', '');
        $invoiceEyebrow = $invoice->status === \App\Models\Invoice::STATUS_DRAFT
            ? 'Proforma Invoice'
            : 'Tax Invoice';
        $addressUpper = strtoupper((string) $invoice->customer_address);
        $isIntraState = str_contains($addressUpper, 'UTTAR PRADESH')
            || str_contains($addressUpper, 'NOIDA')
            || str_contains($addressUpper, 'GHAZIABAD');
        $gstRate = (float) $invoice->gst_rate;
        $taxAmount = (float) $invoice->tax_amount;
        $cgstRate = $isIntraState ? $gstRate / 2 : 0;
        $sgstRate = $isIntraState ? $gstRate / 2 : 0;
        $igstRate = $isIntraState ? 0 : $gstRate;
        $cgstAmount = $isIntraState ? round($taxAmount / 2, 2) : 0;
        $sgstAmount = $isIntraState ? round($taxAmount - $cgstAmount, 2) : 0;
        $igstAmount = $isIntraState ? 0 : $taxAmount;
        $firstSac = $invoice->items->first(fn ($i) => ! empty($i->sac_code))?->sac_code;
    @endphp

    @if (empty($isDownload))
        <div class="toolbar">
            <a class="btn" href="{{ route('admin.invoices.show', $invoice) }}">Back</a>
            <a class="btn" href="{{ route('admin.invoices.download', ['invoice' => $invoice, 'download' => 1]) }}">Download HTML</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
        </div>
    @endif

    <main class="sheet">
        <div class="brand-accent-bar"></div>

        <div class="corner-ribbon corner-ribbon--{{ strtolower($invoice->status) }}">
            {{ $invoice->status }}
        </div>

        <div class="sheet-inner">
            <header class="premium-header">
                <div class="brand-block">
                    <div class="brand-logo-wrap">
                        <img src="https://rsorangetech.com/rslogo.png" alt="{{ $company['name'] }}">
                    </div>
                    <div class="company-name">{{ $company['name'] }}</div>
                    <div class="company-meta">
                        @if (! empty($company['address']))
                            <div>{!! nl2br(e($company['address'])) !!}</div>
                        @endif
                        <div>{{ $company['email'] }} · {{ $company['phone'] }}</div>
                    </div>
                    @if (! empty($company['cin']) || ! empty($company['gstin']) || ! empty($company['pan']) || $firstSac)
                        <div class="company-tags">
                            @if (! empty($company['cin']))
                                <span class="meta-chip">CIN: {{ $company['cin'] }}</span>
                            @endif
                            @if (! empty($company['gstin']))
                                <span class="meta-chip">GSTIN: {{ $company['gstin'] }}</span>
                            @endif
                            @if (! empty($company['pan']))
                                <span class="meta-chip">PAN: {{ $company['pan'] }}</span>
                            @endif
                            @if ($firstSac)
                                <span class="meta-chip">SAC: {{ $firstSac }}</span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="invoice-head-box">
                    <div class="invoice-eyebrow">{{ $invoiceEyebrow }}</div>
                    <h1 class="invoice-num-title">#{{ $invoice->invoice_number }}</h1>
                    <div class="invoice-meta-list">
                        <div class="invoice-meta-row">
                            <span>Invoice Date</span>
                            <strong>{{ $invoice->invoice_date?->format('l, F jS, Y') ?? '-' }}</strong>
                        </div>
                        @if ($invoice->due_date)
                            <div class="invoice-meta-row">
                                <span>Due Date</span>
                                <strong>{{ $invoice->due_date->format('l, F jS, Y') }}</strong>
                            </div>
                        @endif
                        @if ($invoice->payment_mode)
                            <div class="invoice-meta-row">
                                <span>Payment Mode</span>
                                <strong>{{ $invoice->payment_mode }}</strong>
                            </div>
                        @endif
                        <div class="invoice-meta-row">
                            <span>Balance Due</span>
                            <strong>{{ $fmt($invoice->balance_due) }}</strong>
                        </div>
                    </div>
                </div>
            </header>

            <section class="party-grid">
                <div class="party-card">
                    <h3>Invoiced To</h3>
                    <div class="party-title">{{ $invoice->customer_name }}</div>
                    <div class="party-body">
                        @if ($invoice->customer_address)
                            <div>{!! nl2br(e($invoice->customer_address)) !!}</div>
                        @endif
                        @if ($invoice->customer_country)
                            <div>{{ $invoice->customer_country }}</div>
                        @endif
                        @if ($invoice->customer_phone)
                            <div>Phone: {{ $invoice->customer_phone }}</div>
                        @endif
                        @if ($invoice->customer_email)
                            <div>Email: {{ $invoice->customer_email }}</div>
                        @endif
                        <div>GSTIN: {{ $invoice->customer_gst_number ?: 'Not Available' }}</div>
                    </div>
                </div>

                @if ($invoice->shouldShowAccountDetails())
                    <div class="party-card party-card--bank">
                        <h3>Account Details</h3>
                        <div class="bank-kv">
                            {!! nl2br(e($invoice->resolvedAccountDetails())) !!}
                        </div>
                    </div>
                @endif
            </section>

            <table class="ledger">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th style="width:120px;">Item type</th>
                        <th style="width:110px;">SAC Code</th>
                        <th class="num" style="width:120px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr>
                            <td>
                                {{ $item->description }}
                                @if ((float) $item->quantity != 1.0)
                                    <div style="color:#475569; font-size:11.5px;">
                                        Qty: {{ number_format((float) $item->quantity, 2, '.', '') }} × {{ $fmt($item->unit_price) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $item->service_type ?? 'Service' }}</td>
                            <td>{{ $item->sac_code ?: '-' }}</td>
                            <td class="num">{{ $fmt($item->line_total) }}</td>
                        </tr>
                    @endforeach

                    @if ((float) $invoice->discount_amount > 0)
                        <tr>
                            <td>Discount {{ (float) $invoice->discount_rate > 0 ? '-'.rtrim(rtrim(number_format((float) $invoice->discount_rate, 2, '.', ''), '0'), '.').'%' : '' }}</td>
                            <td></td>
                            <td></td>
                            <td class="num">{{ $sym }}-{{ number_format((float) $invoice->discount_amount, 2, '.', '') }}</td>
                        </tr>
                    @endif

                    <tr class="row-shaded">
                        <td colspan="3" class="label-right">Sub Total</td>
                        <td class="num">{{ $fmt(max(0, (float) $invoice->subtotal - (float) $invoice->discount_amount)) }}</td>
                    </tr>

                    <tr>
                        <td class="label-right" style="vertical-align:middle;">GST</td>
                        <td colspan="2" style="padding:6px;">
                            <table class="gst-inner">
                                <thead>
                                    <tr>
                                        <th>CGST {{ $cgstRate > 0 ? '('.number_format($cgstRate, 2, '.', '').'%)' : '' }}</th>
                                        <th>SGST {{ $sgstRate > 0 ? '('.number_format($sgstRate, 2, '.', '').'%)' : '' }}</th>
                                        <th>IGST {{ $igstRate > 0 ? '('.number_format($igstRate, 2, '.', '').'%)' : '' }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $cgstAmount > 0 ? $fmt($cgstAmount) : '' }}</td>
                                        <td>{{ $sgstAmount > 0 ? $fmt($sgstAmount) : '' }}</td>
                                        <td>{{ $igstAmount > 0 ? $fmt($igstAmount) : ($taxAmount > 0 && !$isIntraState ? $fmt($taxAmount) : '') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td class="num">{{ $fmt($taxAmount) }}</td>
                    </tr>

                    @if ($invoice->tds_required && (float) $invoice->tds_amount > 0)
                        <tr>
                            <td colspan="3" class="label-right">TDS (-{{ number_format((float) $invoice->tds_rate, 2, '.', '') }}%)</td>
                            <td class="num">{{ $sym }}-{{ number_format((float) $invoice->tds_amount, 2, '.', '') }}</td>
                        </tr>
                    @endif

                    <tr class="row-total">
                        <td colspan="3" class="label-right">Total Amount Incl. GST :</td>
                        <td class="num">{{ $fmt($invoice->total_amount) }}</td>
                    </tr>

                    <tr class="row-shaded">
                        <td class="label-right">Total Amount Incl. GST (in words):</td>
                        <td colspan="3">{{ $invoice->amountInWords() }}</td>
                    </tr>

                    <tr class="row-shaded">
                        <td colspan="3" class="label-right">Funds Applied</td>
                        <td class="num">{{ $fmt($invoice->paid_amount) }}</td>
                    </tr>

                    <tr class="row-total">
                        <td colspan="3" class="label-right">Balance</td>
                        <td class="num">{{ $fmt($invoice->balance_due) }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($invoice->payments->isNotEmpty())
                <div class="payments-box">
                    <h3>Payments Recorded</h3>
                    <table class="pay-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Reference #</th>
                                <th>Notes</th>
                                <th style="text-align:right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date?->format('n/j/Y') ?? '-' }}</td>
                                    <td>{{ $payment->payment_method }}</td>
                                    <td>{{ $payment->reference_number ?: '-' }}</td>
                                    <td>{{ $payment->notes ?: '-' }}</td>
                                    <td style="text-align:right;">{{ $fmt($payment->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($invoice->notes || $invoice->terms)
                <div class="notes-terms">
                    @if ($invoice->notes)
                        <div><strong>Notes:</strong> {!! nl2br(e($invoice->notes)) !!}</div>
                    @endif
                    @if ($invoice->terms)
                        <div><strong>Terms &amp; Conditions:</strong><br>{!! nl2br(e($invoice->terms)) !!}</div>
                    @endif
                </div>
            @endif

            <div class="footer-note">
                This invoice is computer generated ({{ $invoice->payment_mode ?? 'Account Transfer' }}).
            </div>
        </div>
    </main>
</body>
</html>
