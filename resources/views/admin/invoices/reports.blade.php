@extends('admin.layout', ['heading' => 'Financial Report', 'title' => 'Invoice Financial Report'])

@php
    $money = fn ($val) => $currencySymbol.number_format((float) $val, 2);
    $compactMoney = function ($val) use ($currencySymbol): string {
        $v = (float) $val;
        if ($v >= 10000000) {
            return $currencySymbol.round($v / 10000000, 1).'Cr';
        }
        if ($v >= 100000) {
            return $currencySymbol.round($v / 100000, 1).'L';
        }
        if ($v >= 1000) {
            return $currencySymbol.round($v / 1000, 1).'k';
        }

        return $currencySymbol.number_format($v, 0);
    };

    $scopeLabel = $selectedYear === 'all' ? 'All Years' : (string) $selectedYear;

    // Yearly chart scale
    $maxYearlyVal = max(100, collect($yearlySeries)->max('total_amount') ?? 0);
    $yearlyChartHeight = 230;
    $yearlyTopPad = 18;
    $yearlyBottomPad = 36;
    $yearlyPlotHeight = $yearlyChartHeight - $yearlyTopPad - $yearlyBottomPad;
    $yearlyCount = max(1, count($yearlySeries));
    $yearlySlotWidth = max(110, (int) floor(560 / $yearlyCount));
    $yearlySvgWidth = max(560, $yearlyCount * $yearlySlotWidth + 70);

    // Monthly chart scale
    $maxMonthlyVal = max(100, collect($monthlySeries)->max('total_amount') ?? 0);
    $monthlyChartHeight = 230;
    $monthlyTopPad = 18;
    $monthlyBottomPad = 34;
    $monthlyPlotHeight = $monthlyChartHeight - $monthlyTopPad - $monthlyBottomPad;
    $monthlySvgWidth = 680;
    $monthlyLeftPad = 56;
    $monthlySlotWidth = ($monthlySvgWidth - $monthlyLeftPad - 16) / 12;

    // Donut chart geometry
    $statusColors = [
        'PAID' => '#10b981',
        'OVERDUE' => '#ef4444',
        'SENT' => '#2563eb',
        'VIEWED' => '#7c3aed',
        'DRAFT' => '#64748b',
        'CANCELLED' => '#94a3b8',
    ];
    $totalStatusCount = max(0, collect($statusBreakdown)->sum('count'));
@endphp

@section('content')
<p class="invoice-subtitle">Year-wise graphical financial overview of billed revenue, collections, taxes, and dues</p>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head" style="margin-bottom:12px;">
        <div>
            <h2>Yearly Financial Overview ({{ $scopeLabel }})</h2>
            <p style="font-size:13px; margin-top:4px;">Select a year to inspect monthly trends, status mix, and customer totals.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.invoices') }}">Back to Invoices</a>
            <a class="btn-new-invoice" href="{{ route('admin.invoices.create') }}">+ New Invoice</a>
        </div>
    </div>

    <div class="invoice-toolbar" style="margin-bottom:0;">
        <div class="invoice-filter-tabs" role="tablist" aria-label="Year filter">
            <a
                class="invoice-tab {{ $selectedYear === 'all' ? 'active' : '' }}"
                href="{{ route('admin.invoices.reports', ['year' => 'all', 'currency' => $selectedCurrency]) }}"
            >
                All Years
            </a>
            @foreach ($availableYears as $yearOption)
                <a
                    class="invoice-tab {{ $selectedYear === $yearOption ? 'active' : '' }}"
                    href="{{ route('admin.invoices.reports', ['year' => $yearOption, 'currency' => $selectedCurrency]) }}"
                >
                    {{ $yearOption }}
                </a>
            @endforeach
        </div>

        @if (count($currencies) > 1)
            <form method="GET" action="{{ route('admin.invoices.reports') }}" style="display:flex; align-items:center; gap:8px;">
                <input type="hidden" name="year" value="{{ $selectedYear }}">
                <select name="currency" onchange="this.form.submit()" style="min-height:36px; width:auto;">
                    <option value="ALL" @selected($selectedCurrency === 'ALL')>All Currencies</option>
                    @foreach ($currencies as $curr)
                        <option value="{{ $curr }}" @selected($selectedCurrency === $curr)>{{ $curr }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
</section>

{{-- KPI Cards --}}
<section class="report-kpi-grid">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Total Billed ({{ $scopeLabel }})</div>
        <div class="report-kpi-value">{{ $money($summary['total_amount']) }}</div>
        <div class="report-kpi-sub">{{ $summary['active_count'] }} active {{ $summary['active_count'] === 1 ? 'invoice' : 'invoices' }}</div>
    </article>

    <article class="report-kpi-card">
        <div class="report-kpi-label">Collected / Paid</div>
        <div class="report-kpi-value" style="color:#059669;">{{ $money($summary['paid_amount']) }}</div>
        <div class="report-kpi-sub">{{ $summary['collection_rate'] }}% collection rate</div>
    </article>

    <article class="report-kpi-card">
        <div class="report-kpi-label">Outstanding Balance</div>
        <div class="report-kpi-value" style="color:#ea580c;">{{ $money($summary['balance_due']) }}</div>
        <div class="report-kpi-sub">Overdue: {{ $money($summary['overdue_amount']) }} ({{ $summary['overdue_count'] }})</div>
    </article>

    <article class="report-kpi-card">
        <div class="report-kpi-label">GST &amp; TDS Summary</div>
        <div class="report-kpi-value" style="font-size:22px;">{{ $money($summary['tax_amount']) }}</div>
        <div class="report-kpi-sub">TDS: {{ $money($summary['tds_amount']) }} · Disc: {{ $money($summary['discount_amount']) }}</div>
    </article>
</section>

{{-- Charts Row 1: Year-wise Comparison + Status Donut --}}
<section class="report-charts-grid">
    <article class="report-chart-card">
        <div class="report-chart-head">
            <h3>Yearly Financial Comparison</h3>
            <div class="report-legend">
                <span class="report-legend-item"><span class="report-dot" style="background:#4f6ef7;"></span>Total Billed</span>
                <span class="report-legend-item"><span class="report-dot" style="background:#10b981;"></span>Collected</span>
                <span class="report-legend-item"><span class="report-dot" style="background:#f97316;"></span>Balance Due</span>
            </div>
        </div>

        <div class="report-svg-wrap">
            <svg viewBox="0 0 {{ $yearlySvgWidth }} {{ $yearlyChartHeight }}" width="100%" style="min-width:480px; height:auto; display:block;" aria-label="Yearly Financial Comparison Chart">
                @for ($step = 0; $step <= 4; $step++)
                    @php
                        $yVal = ($maxYearlyVal / 4) * $step;
                        $yPos = $yearlyTopPad + $yearlyPlotHeight - (($yearlyPlotHeight / 4) * $step);
                    @endphp
                    <line x1="56" y1="{{ $yPos }}" x2="{{ $yearlySvgWidth - 14 }}" y2="{{ $yPos }}" stroke="#e2e8f0" stroke-dasharray="3 3" />
                    <text x="50" y="{{ $yPos + 4 }}" text-anchor="end" font-size="11" fill="#64748b">{{ $compactMoney($yVal) }}</text>
                @endfor

                @foreach ($yearlySeries as $idx => $yr)
                    @php
                        $groupX = 64 + ($idx * $yearlySlotWidth);
                        $barW = min(24, max(12, (int) floor(($yearlySlotWidth - 30) / 3)));
                        $gap = 4;
                        $groupInnerW = ($barW * 3) + ($gap * 2);
                        $startX = $groupX + (($yearlySlotWidth - $groupInnerW) / 2);

                        $hTotal = $maxYearlyVal > 0 ? ($yr['total_amount'] / $maxYearlyVal) * $yearlyPlotHeight : 0;
                        $hPaid = $maxYearlyVal > 0 ? ($yr['paid_amount'] / $maxYearlyVal) * $yearlyPlotHeight : 0;
                        $hDue = $maxYearlyVal > 0 ? ($yr['balance_due'] / $maxYearlyVal) * $yearlyPlotHeight : 0;

                        $baseY = $yearlyTopPad + $yearlyPlotHeight;
                        $isFocused = $selectedYear === $yr['year'];
                        $tipText = $yr['year'].' ('.$yr['count'].' inv)&#10;Billed: '.$money($yr['total_amount']).'&#10;Paid: '.$money($yr['paid_amount']).'&#10;Due: '.$money($yr['balance_due']);
                    @endphp
                    <a href="{{ route('admin.invoices.reports', ['year' => $yr['year'], 'currency' => $selectedCurrency]) }}">
                        <g class="chart-hover-group" data-tooltip="{{ $tipText }}" style="cursor:pointer;">
                            @if ($isFocused)
                                <rect x="{{ $startX - 8 }}" y="{{ $yearlyTopPad - 4 }}" width="{{ $groupInnerW + 16 }}" height="{{ $yearlyPlotHeight + 8 }}" rx="6" fill="#eff6ff" />
                            @endif
                            <rect x="{{ $startX }}" y="{{ $baseY - $hTotal }}" width="{{ $barW }}" height="{{ max(2, $hTotal) }}" rx="3" fill="#4f6ef7" />
                            <rect x="{{ $startX + $barW + $gap }}" y="{{ $baseY - $hPaid }}" width="{{ $barW }}" height="{{ max(2, $hPaid) }}" rx="3" fill="#10b981" />
                            <rect x="{{ $startX + (($barW + $gap) * 2) }}" y="{{ $baseY - $hDue }}" width="{{ $barW }}" height="{{ max(2, $hDue) }}" rx="3" fill="#f97316" />
                            <text x="{{ $groupX + ($yearlySlotWidth / 2) }}" y="{{ $baseY + 18 }}" text-anchor="middle" font-size="12" font-weight="{{ $isFocused ? '800' : '600' }}" fill="{{ $isFocused ? '#2563eb' : '#334155' }}">{{ $yr['year'] }}</text>
                        </g>
                    </a>
                @endforeach
            </svg>
        </div>
    </article>

    <article class="report-chart-card">
        <div class="report-chart-head">
            <h3>Status Breakdown ({{ $scopeLabel }})</h3>
        </div>

        <div class="donut-wrap">
            <div class="donut-svg-box">
                @php
                    $radius = 52;
                    $circumference = 2 * M_PI * $radius;
                    $offset = 0;
                @endphp
                <svg width="150" height="150" viewBox="0 0 150 150" aria-label="Invoice Status Breakdown Donut">
                    <circle cx="75" cy="75" r="{{ $radius }}" fill="none" stroke="#f1f5f9" stroke-width="20" />
                    @if ($totalStatusCount > 0)
                        @foreach ($statusBreakdown as $st)
                            @if ($st['count'] > 0)
                                @php
                                    $segLen = ($st['count'] / $totalStatusCount) * $circumference;
                                    $color = $statusColors[$st['status']] ?? '#64748b';
                                @endphp
                                <circle
                                    cx="75"
                                    cy="75"
                                    r="{{ $radius }}"
                                    fill="none"
                                    stroke="{{ $color }}"
                                    stroke-width="20"
                                    stroke-dasharray="{{ $segLen }} {{ $circumference - $segLen }}"
                                    stroke-dashoffset="{{ -$offset }}"
                                    transform="rotate(-90 75 75)"
                                />
                                @php
                                    $offset += $segLen;
                                @endphp
                            @endif
                        @endforeach
                    @endif
                    <text x="75" y="71" text-anchor="middle" font-size="20" font-weight="800" fill="#0f172a">{{ $totalStatusCount }}</text>
                    <text x="75" y="88" text-anchor="middle" font-size="11" font-weight="600" fill="#64748b">Invoices</text>
                </svg>
            </div>

            <div class="status-breakdown-list">
                @foreach ($statusBreakdown as $st)
                    <div class="status-breakdown-row">
                        <span class="report-legend-item">
                            <span class="report-dot" style="background:{{ $statusColors[$st['status']] ?? '#64748b' }};"></span>
                            <strong>{{ $st['status'] }}</strong> ({{ $st['count'] }})
                        </span>
                        <strong>{{ $money($st['total_amount']) }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </article>
</section>

{{-- Chart Row 2: Monthly Revenue Trend --}}
<section class="report-chart-card" style="margin-bottom:20px;">
    <div class="report-chart-head">
        <h3>Monthly Revenue &amp; Collection Trend ({{ $scopeLabel }})</h3>
        <div class="report-legend">
            <span class="report-legend-item"><span class="report-dot" style="background:#4f6ef7;"></span>Billed</span>
            <span class="report-legend-item"><span class="report-dot" style="background:#10b981;"></span>Collected</span>
        </div>
    </div>

    <div class="report-svg-wrap">
        <svg viewBox="0 0 {{ $monthlySvgWidth }} {{ $monthlyChartHeight }}" width="100%" style="min-width:560px; height:auto; display:block;" aria-label="Monthly Revenue Trend Chart">
            @for ($step = 0; $step <= 4; $step++)
                @php
                    $mVal = ($maxMonthlyVal / 4) * $step;
                    $mPos = $monthlyTopPad + $monthlyPlotHeight - (($monthlyPlotHeight / 4) * $step);
                @endphp
                <line x1="{{ $monthlyLeftPad }}" y1="{{ $mPos }}" x2="{{ $monthlySvgWidth - 14 }}" y2="{{ $mPos }}" stroke="#e2e8f0" stroke-dasharray="3 3" />
                <text x="{{ $monthlyLeftPad - 6 }}" y="{{ $mPos + 4 }}" text-anchor="end" font-size="11" fill="#64748b">{{ $compactMoney($mVal) }}</text>
            @endfor

            @foreach ($monthlySeries as $mIdx => $m)
                @php
                    $slotX = $monthlyLeftPad + ($mIdx * $monthlySlotWidth);
                    $barW = 14;
                    $gap = 3;
                    $startX = $slotX + (($monthlySlotWidth - (($barW * 2) + $gap)) / 2);
                    $hBilled = $maxMonthlyVal > 0 ? ($m['total_amount'] / $maxMonthlyVal) * $monthlyPlotHeight : 0;
                    $hPaid = $maxMonthlyVal > 0 ? ($m['paid_amount'] / $maxMonthlyVal) * $monthlyPlotHeight : 0;
                    $baseY = $monthlyTopPad + $monthlyPlotHeight;
                    $mTip = $m['label'].' '.$scopeLabel.' ('.$m['count'].' inv)&#10;Billed: '.$money($m['total_amount']).'&#10;Collected: '.$money($m['paid_amount']).'&#10;Due: '.$money($m['balance_due']);
                @endphp
                <g class="chart-hover-group" data-tooltip="{{ $mTip }}">
                    <rect x="{{ $startX }}" y="{{ $baseY - $hBilled }}" width="{{ $barW }}" height="{{ max(1, $hBilled) }}" rx="2" fill="#4f6ef7" />
                    <rect x="{{ $startX + $barW + $gap }}" y="{{ $baseY - $hPaid }}" width="{{ $barW }}" height="{{ max(1, $hPaid) }}" rx="2" fill="#10b981" />
                    <text x="{{ $slotX + ($monthlySlotWidth / 2) }}" y="{{ $baseY + 18 }}" text-anchor="middle" font-size="11" fill="#475569">{{ $m['label'] }}</text>
                </g>
            @endforeach
        </svg>
    </div>
</section>

{{-- Yearly Summary Table --}}
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head" style="margin-bottom:14px;">
        <h2>Year-by-Year Breakdown</h2>
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>YEAR</th>
                    <th>INVOICES</th>
                    <th>SUBTOTAL</th>
                    <th>GST</th>
                    <th>TDS</th>
                    <th>TOTAL BILLED</th>
                    <th>COLLECTED</th>
                    <th>BALANCE DUE</th>
                    <th>COLLECTION %</th>
                </tr>
            </thead>
            <tbody>
                @forelse (array_reverse($yearlySeries) as $yr)
                    <tr style="{{ $selectedYear === $yr['year'] ? 'background:#eff6ff;' : '' }}">
                        <td>
                            <a class="invoice-number-link" href="{{ route('admin.invoices.reports', ['year' => $yr['year'], 'currency' => $selectedCurrency]) }}">
                                {{ $yr['year'] }}
                            </a>
                        </td>
                        <td>{{ $yr['count'] }}</td>
                        <td>{{ $money($yr['subtotal']) }}</td>
                        <td>{{ $money($yr['tax_amount']) }}</td>
                        <td>{{ $money($yr['tds_amount']) }}</td>
                        <td><strong>{{ $money($yr['total_amount']) }}</strong></td>
                        <td style="color:#059669; font-weight:700;">{{ $money($yr['paid_amount']) }}</td>
                        <td style="color:#ea580c; font-weight:700;">{{ $money($yr['balance_due']) }}</td>
                        <td>{{ $yr['collection_rate'] }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; color:#64748b;">No invoice data available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Monthly Table & Top Customers --}}
<section class="invoice-doc-grid" style="margin-bottom:0;">
    <article class="panel invoice-panel">
        <div class="invoice-panel-head" style="margin-bottom:12px;">
            <h2>Monthly Summary ({{ $scopeLabel }})</h2>
        </div>
        <div class="table-wrap">
            <table class="invoice-table" style="min-width:420px;">
                <thead>
                    <tr>
                        <th>MONTH</th>
                        <th>INVOICES</th>
                        <th>BILLED</th>
                        <th>COLLECTED</th>
                        <th>DUE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($monthlySeries as $m)
                        <tr>
                            <td><strong>{{ $m['label'] }}</strong></td>
                            <td>{{ $m['count'] }}</td>
                            <td>{{ $money($m['total_amount']) }}</td>
                            <td style="color:#059669;">{{ $money($m['paid_amount']) }}</td>
                            <td style="color:#ea580c;">{{ $money($m['balance_due']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>

    <article class="panel invoice-panel">
        <div class="invoice-panel-head" style="margin-bottom:12px;">
            <h2>Top Customers ({{ $scopeLabel }})</h2>
        </div>
        <div class="table-wrap">
            <table class="invoice-table" style="min-width:420px;">
                <thead>
                    <tr>
                        <th>CUSTOMER</th>
                        <th>INVOICES</th>
                        <th>BILLED</th>
                        <th>PAID</th>
                        <th>DUE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topCustomers as $cust)
                        <tr>
                            <td><strong>{{ $cust['customer_name'] }}</strong></td>
                            <td>{{ $cust['count'] }}</td>
                            <td>{{ $money($cust['total_amount']) }}</td>
                            <td style="color:#059669;">{{ $money($cust['paid_amount']) }}</td>
                            <td style="color:#ea580c;">{{ $money($cust['balance_due']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:#64748b;">No customer invoices in this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>
</section>

<div id="report-tooltip" class="report-tooltip" role="tooltip"></div>

<script>
(() => {
    const tooltip = document.getElementById('report-tooltip');
    if (!tooltip) return;

    document.querySelectorAll('.chart-hover-group[data-tooltip]').forEach((group) => {
        group.addEventListener('mouseenter', () => {
            tooltip.innerHTML = (group.getAttribute('data-tooltip') || '').replace(/\n/g, '<br>');
            tooltip.style.display = 'block';
        });
        group.addEventListener('mousemove', (e) => {
            tooltip.style.left = `${e.clientX + 14}px`;
            tooltip.style.top = `${e.clientY - 12}px`;
        });
        group.addEventListener('mouseleave', () => {
            tooltip.style.display = 'none';
        });
    });
})();
</script>
@endsection
