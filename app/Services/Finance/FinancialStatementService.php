<?php

namespace App\Services\Finance;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceBudget;
use App\Models\Finance\FinanceExpense;
use App\Models\Finance\JournalEntry;
use App\Models\Finance\JournalEntryLine;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FinancialStatementService
{
    /**
     * @return array<string, mixed>
     */
    public function dashboardMetrics(?int $year = null, ?int $month = null): array
    {
        $year = $year ?: (int) now()->year;
        $month = $month ?: (int) now()->month;
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $pnl = $this->profitAndLoss($start->toDateString(), $end->toDateString());

        $cashAccounts = BankCashAccount::with('glAccount')->where('is_active', true)->where('account_kind', 'cash')->get();
        $bankAccounts = BankCashAccount::with('glAccount')->where('is_active', true)->where('account_kind', 'bank')->get();

        $cashBalance = round((float) $cashAccounts->sum(fn (BankCashAccount $a): float => $a->glAccount?->balance() ?? (float) $a->current_balance), 2);
        $bankBalance = round((float) $bankAccounts->sum(fn (BankCashAccount $a): float => $a->glAccount?->balance() ?? (float) $a->current_balance), 2);

        // Outstanding Invoices (from existing invoices module without modifying invoices)
        $outstandingInvoicesQuery = Invoice::query()
            ->whereNotIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_CANCELLED, Invoice::STATUS_PAID])
            ->where('balance_due', '>', 0);

        $outstandingInvoicesTotal = round((float) (clone $outstandingInvoicesQuery)->sum('balance_due'), 2);
        $outstandingInvoicesCount = (clone $outstandingInvoicesQuery)->count();

        // Pending Payables / Unpaid Vendor Expenses
        $pendingPayablesQuery = FinanceExpense::query()
            ->whereIn('payment_status', ['unpaid', 'partial']);
        $pendingPayablesTotal = round((float) (clone $pendingPayablesQuery)->get()->sum(fn (FinanceExpense $e): float => $e->balanceDue()), 2);
        $pendingPayablesCount = (clone $pendingPayablesQuery)->count();

        // Expense breakdown for the selected month from GL Expense lines
        $expenseBreakdown = collect($pnl['expense_accounts'])
            ->filter(fn (array $row): bool => abs((float) $row['amount']) > 0)
            ->values()
            ->all();

        // 6-Month Revenue vs Expense Series computed in one batch query (eliminates 12-query N+1 loop)
        $windowStart = $start->copy()->subMonthsNoOverflow(5)->startOfMonth();
        $windowLines = JournalEntryLine::query()
            ->with(['journalEntry:id,entry_date,status', 'account:id,account_type'])
            ->whereHas('journalEntry', function ($q) use ($windowStart, $end): void {
                $q->whereIn('status', ['posted', 'reversed'])
                    ->whereDate('entry_date', '>=', $windowStart->toDateString())
                    ->whereDate('entry_date', '<=', $end->toDateString());
            })
            ->whereHas('account', fn ($q) => $q->whereIn('account_type', ['revenue', 'expense']))
            ->get();

        $buckets = [];
        foreach ($windowLines as $line) {
            $ym = $line->journalEntry->entry_date->format('Y-m');
            $type = $line->account->account_type;
            if (! isset($buckets[$ym])) {
                $buckets[$ym] = ['revenue' => 0.0, 'expense' => 0.0];
            }
            if ($type === 'revenue') {
                $buckets[$ym]['revenue'] += (float) $line->credit - (float) $line->debit;
            } elseif ($type === 'expense') {
                $buckets[$ym]['expense'] += (float) $line->debit - (float) $line->credit;
            }
        }

        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $mStart = $start->copy()->subMonthsNoOverflow($i)->startOfMonth();
            $ym = $mStart->format('Y-m');
            $rev = round($buckets[$ym]['revenue'] ?? 0.0, 2);
            $exp = round($buckets[$ym]['expense'] ?? 0.0, 2);
            $monthlySeries[] = [
                'label' => $mStart->format('M Y'),
                'revenue' => $rev,
                'expense' => $exp,
                'net_profit' => round($rev - $exp, 2),
            ];
        }

        return [
            'period_label' => $start->format('F Y'),
            'year' => $year,
            'month' => $month,
            'monthly_revenue' => $pnl['total_revenue'],
            'monthly_expenses' => $pnl['total_expenses'],
            'net_profit' => $pnl['net_profit'],
            'cash_balance' => $cashBalance,
            'bank_balance' => $bankBalance,
            'outstanding_invoices_total' => $outstandingInvoicesTotal,
            'outstanding_invoices_count' => $outstandingInvoicesCount,
            'pending_payments_total' => $pendingPayablesTotal,
            'pending_payments_count' => $pendingPayablesCount,
            'expense_breakdown' => $expenseBreakdown,
            'monthly_series' => $monthlySeries,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function generalLedger(?int $accountId, string $fromDate, string $toDate): array
    {
        $accounts = FinanceAccount::where('is_active', true)->orderBy('code')->get();
        $selectedAccount = $accountId ? $accounts->firstWhere('id', $accountId) : $accounts->first();

        $openingBalance = 0.0;
        $rows = [];
        $closingBalance = 0.0;

        if ($selectedAccount) {
            $dayBefore = Carbon::parse($fromDate)->subDay()->toDateString();
            $openingBalance = $selectedAccount->balance($dayBefore);
            $running = $openingBalance;

            $lines = JournalEntryLine::query()
                ->with('journalEntry')
                ->where('account_id', $selectedAccount->id)
                ->whereHas('journalEntry', function ($q) use ($fromDate, $toDate): void {
                    $q->whereIn('status', ['posted', 'reversed'])
                        ->whereDate('entry_date', '>=', $fromDate)
                        ->whereDate('entry_date', '<=', $toDate);
                })
                ->get()
                ->sortBy(fn (JournalEntryLine $l): string => $l->journalEntry->entry_date->toDateString().'-'.str_pad((string) $l->journalEntry->id, 10, '0', STR_PAD_LEFT).'-'.str_pad((string) $l->id, 10, '0', STR_PAD_LEFT));

            foreach ($lines as $line) {
                $delta = $selectedAccount->normal_balance === 'debit'
                    ? ((float) $line->debit - (float) $line->credit)
                    : ((float) $line->credit - (float) $line->debit);

                $running = round($running + $delta, 2);

                $rows[] = [
                    'date' => $line->journalEntry->entry_date->toDateString(),
                    'entry_number' => $line->journalEntry->entry_number,
                    'journal_entry_id' => $line->journalEntry->id,
                    'reference' => $line->journalEntry->reference_number,
                    'description' => $line->line_description ?: $line->journalEntry->description,
                    'debit' => round((float) $line->debit, 2),
                    'credit' => round((float) $line->credit, 2),
                    'running_balance' => $running,
                ];
            }

            $closingBalance = $running;
        }

        return [
            'accounts' => $accounts,
            'selected_account' => $selectedAccount,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'opening_balance' => $openingBalance,
            'closing_balance' => $closingBalance,
            'rows' => $rows,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function profitAndLoss(string $fromDate, string $toDate): array
    {
        $revenueAccounts = FinanceAccount::where('account_type', 'revenue')->orderBy('code')->get();
        $expenseAccounts = FinanceAccount::where('account_type', 'expense')->orderBy('code')->get();

        $periodSums = $this->periodAccountMovements($fromDate, $toDate);

        $revenueRows = [];
        $totalRevenue = 0.0;
        foreach ($revenueAccounts as $acc) {
            $m = $periodSums->get($acc->id);
            $net = $m ? round((float) $m->credits - (float) $m->debits, 2) : 0.0;
            $totalRevenue = round($totalRevenue + $net, 2);
            $revenueRows[] = [
                'code' => $acc->code,
                'name' => $acc->name,
                'amount' => $net,
            ];
        }

        $expenseRows = [];
        $totalExpenses = 0.0;
        foreach ($expenseAccounts as $acc) {
            $m = $periodSums->get($acc->id);
            $net = $m ? round((float) $m->debits - (float) $m->credits, 2) : 0.0;
            $totalExpenses = round($totalExpenses + $net, 2);
            $expenseRows[] = [
                'code' => $acc->code,
                'name' => $acc->name,
                'amount' => $net,
            ];
        }

        $netProfit = round($totalRevenue - $totalExpenses, 2);

        return [
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'revenue_accounts' => $revenueRows,
            'expense_accounts' => $expenseRows,
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit' => $netProfit,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function balanceSheet(string $asOfDate): array
    {
        $allAccounts = FinanceAccount::orderBy('code')->get();
        $movements = $this->periodAccountMovements(null, $asOfDate);

        $assets = [];
        $liabilities = [];
        $equity = [];
        $totalAssets = 0.0;
        $totalLiabilities = 0.0;
        $totalEquity = 0.0;
        $cumulativeRevenue = 0.0;
        $cumulativeExpense = 0.0;

        foreach ($allAccounts as $acc) {
            $m = $movements->get($acc->id);
            $debits = (float) ($m->debits ?? 0);
            $credits = (float) ($m->credits ?? 0);
            $opening = (float) $acc->opening_balance;

            $bal = $acc->normal_balance === 'debit'
                ? round($opening + ($debits - $credits), 2)
                : round($opening + ($credits - $debits), 2);

            if ($acc->account_type === 'asset') {
                $totalAssets = round($totalAssets + $bal, 2);
                $assets[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
            } elseif ($acc->account_type === 'liability') {
                $totalLiabilities = round($totalLiabilities + $bal, 2);
                $liabilities[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
            } elseif ($acc->account_type === 'equity') {
                $totalEquity = round($totalEquity + $bal, 2);
                $equity[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
            } elseif ($acc->account_type === 'revenue') {
                $cumulativeRevenue = round($cumulativeRevenue + $bal, 2);
            } elseif ($acc->account_type === 'expense') {
                $cumulativeExpense = round($cumulativeExpense + $bal, 2);
            }
        }

        $currentEarnings = round($cumulativeRevenue - $cumulativeExpense, 2);
        $equity[] = [
            'code' => '3999',
            'name' => 'Current Period Retained Profit / (Loss)',
            'amount' => $currentEarnings,
        ];
        $totalEquity = round($totalEquity + $currentEarnings, 2);
        $totalLiabilitiesAndEquity = round($totalLiabilities + $totalEquity, 2);

        return [
            'as_of_date' => $asOfDate,
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => $totalAssets,
            'total_liabilities' => $totalLiabilities,
            'total_equity' => $totalEquity,
            'total_liabilities_and_equity' => $totalLiabilitiesAndEquity,
            'is_balanced' => abs($totalAssets - $totalLiabilitiesAndEquity) < 0.01,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function cashFlowStatement(string $fromDate, string $toDate): array
    {
        $cashAccounts = FinanceAccount::whereIn('sub_type', ['cash', 'bank'])->get();
        $cashIds = $cashAccounts->pluck('id')->all();

        $dayBefore = Carbon::parse($fromDate)->subDay()->toDateString();
        $openingCash = round((float) $cashAccounts->sum(fn (FinanceAccount $a): float => $a->balance($dayBefore)), 2);

        $entries = JournalEntry::query()
            ->with('lines.account')
            ->whereIn('status', ['posted', 'reversed'])
            ->whereDate('entry_date', '>=', $fromDate)
            ->whereDate('entry_date', '<=', $toDate)
            ->whereHas('lines', fn ($q) => $q->whereIn('account_id', $cashIds))
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        $inflows = [];
        $outflows = [];
        $totalInflow = 0.0;
        $totalOutflow = 0.0;

        foreach ($entries as $entry) {
            $cashIn = round((float) $entry->lines->whereIn('account_id', $cashIds)->sum('debit'), 2);
            $cashOut = round((float) $entry->lines->whereIn('account_id', $cashIds)->sum('credit'), 2);
            $netCash = round($cashIn - $cashOut, 2);

            if (abs($netCash) < 0.01) {
                // Internal Cash <-> Bank transfer nets to zero across consolidated cash
                continue;
            }

            $counterpartyNames = $entry->lines
                ->whereNotIn('account_id', $cashIds)
                ->map(fn (JournalEntryLine $l): string => $l->account?->name ?? 'General')
                ->unique()
                ->implode(', ');

            $row = [
                'date' => $entry->entry_date->toDateString(),
                'entry_number' => $entry->entry_number,
                'category' => $counterpartyNames ?: ucfirst($entry->entry_type),
                'description' => $entry->description,
                'amount' => abs($netCash),
            ];

            if ($netCash > 0) {
                $totalInflow = round($totalInflow + $netCash, 2);
                $inflows[] = $row;
            } else {
                $totalOutflow = round($totalOutflow + abs($netCash), 2);
                $outflows[] = $row;
            }
        }

        $netCashFlow = round($totalInflow - $totalOutflow, 2);
        $closingCash = round($openingCash + $netCashFlow, 2);

        return [
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'opening_cash' => $openingCash,
            'inflows' => $inflows,
            'outflows' => $outflows,
            'total_inflow' => $totalInflow,
            'total_outflow' => $totalOutflow,
            'net_cash_flow' => $netCashFlow,
            'closing_cash' => $closingCash,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function budgetVariance(int $fiscalYear, ?int $month = null): Collection
    {
        $budgets = FinanceBudget::query()
            ->with(['glAccount', 'category'])
            ->where('fiscal_year', $fiscalYear)
            ->when($month, fn ($q) => $q->where(fn ($sq) => $sq->whereNull('month')->orWhere('month', $month)))
            ->orderBy('period_type')
            ->orderBy('month')
            ->get();

        return $budgets->map(function (FinanceBudget $budget): array {
            $start = $budget->period_type === 'monthly' && $budget->month
                ? Carbon::createFromDate($budget->fiscal_year, $budget->month, 1)->startOfMonth()
                : Carbon::createFromDate($budget->fiscal_year, 1, 1)->startOfYear();

            $end = $budget->period_type === 'monthly' && $budget->month
                ? $start->copy()->endOfMonth()
                : Carbon::createFromDate($budget->fiscal_year, 12, 31)->endOfYear();

            $debits = (float) JournalEntryLine::query()
                ->where('account_id', $budget->finance_account_id)
                ->whereHas('journalEntry', function ($q) use ($start, $end): void {
                    $q->whereIn('status', ['posted', 'reversed'])
                        ->whereDate('entry_date', '>=', $start->toDateString())
                        ->whereDate('entry_date', '<=', $end->toDateString());
                })
                ->selectRaw('COALESCE(SUM(debit - credit), 0) as actual')
                ->value('actual');

            $actual = round(max(0.0, $debits), 2);
            $allocated = round((float) $budget->allocated_amount, 2);
            $remaining = round($allocated - $actual, 2);
            $pct = $allocated > 0 ? round(($actual / $allocated) * 100, 1) : 0.0;

            return [
                'budget' => $budget,
                'actual_spent' => $actual,
                'allocated' => $allocated,
                'remaining' => $remaining,
                'utilization_percent' => $pct,
                'over_budget' => $actual > $allocated,
                'near_limit' => $pct >= $budget->alert_threshold_percent,
            ];
        });
    }

    private function periodAccountMovements(?string $fromDate, string $toDate): Collection
    {
        return JournalEntryLine::query()
            ->whereHas('journalEntry', function ($q) use ($fromDate, $toDate): void {
                $q->whereIn('status', ['posted', 'reversed'])
                    ->whereDate('entry_date', '<=', $toDate);
                if ($fromDate) {
                    $q->whereDate('entry_date', '>=', $fromDate);
                }
            })
            ->selectRaw('account_id, COALESCE(SUM(debit), 0) as debits, COALESCE(SUM(credit), 0) as credits')
            ->groupBy('account_id')
            ->get()
            ->keyBy('account_id');
    }
}
