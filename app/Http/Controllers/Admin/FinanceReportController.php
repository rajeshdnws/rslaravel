<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceBudget;
use App\Services\Finance\FinanceReportExportService;
use App\Services\Finance\FinancialStatementService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinanceReportController extends Controller
{
    public function __construct(
        protected FinancialStatementService $statements,
        protected FinanceReportExportService $exporter
    ) {}

    public function budgets(Request $request): View
    {
        $fiscalYear = $request->integer('year') ?: (int) now()->year;
        $month = $request->integer('month') ?: null;

        return view('admin.finance.budgets', [
            'fiscalYear' => $fiscalYear,
            'selectedMonth' => $month,
            'variances' => $this->statements->budgetVariance($fiscalYear, $month),
            'expenseAccounts' => FinanceAccount::where('account_type', 'expense')->where('is_active', true)->orderBy('code')->get(),
            'categories' => ExpenseCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function storeBudget(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'fiscal_year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'period_type' => ['required', Rule::in(array_keys(FinanceBudget::PERIOD_TYPES))],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'finance_account_id' => ['required', 'integer', 'exists:finance_accounts,id'],
            'expense_category_id' => ['nullable', 'integer', 'exists:expense_categories,id'],
            'allocated_amount' => ['required', 'numeric', 'gt:0'],
            'alert_threshold_percent' => ['required', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $month = $validated['period_type'] === 'monthly' ? ($validated['month'] ?? (int) now()->month) : null;

        $budget = FinanceBudget::updateOrCreate(
            [
                'fiscal_year' => $validated['fiscal_year'],
                'period_type' => $validated['period_type'],
                'month' => $month,
                'finance_account_id' => $validated['finance_account_id'],
            ],
            [
                'name' => $validated['name'],
                'expense_category_id' => $validated['expense_category_id'] ?? null,
                'allocated_amount' => $validated['allocated_amount'],
                'alert_threshold_percent' => $validated['alert_threshold_percent'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]
        );

        AuditLogger::log('finance_budget_saved', $budget, "Configured budget '{$budget->name}' ({$budget->allocated_amount})");

        return redirect()
            ->route('admin.finance.budgets', ['year' => $budget->fiscal_year])
            ->with('status', "Budget '{$budget->name}' saved.");
    }

    public function profitAndLoss(Request $request): View
    {
        $fromDate = $request->string('from_date', now()->startOfMonth()->toDateString())->toString();
        $toDate = $request->string('to_date', now()->toDateString())->toString();

        return view('admin.finance.statements.pnl', [
            'pnl' => $this->statements->profitAndLoss($fromDate, $toDate),
        ]);
    }

    public function balanceSheet(Request $request): View
    {
        $asOfDate = $request->string('as_of_date', now()->toDateString())->toString();

        return view('admin.finance.statements.balance-sheet', [
            'bs' => $this->statements->balanceSheet($asOfDate),
        ]);
    }

    public function cashFlow(Request $request): View
    {
        $fromDate = $request->string('from_date', now()->startOfMonth()->toDateString())->toString();
        $toDate = $request->string('to_date', now()->toDateString())->toString();

        return view('admin.finance.statements.cash-flow', [
            'cf' => $this->statements->cashFlowStatement($fromDate, $toDate),
        ]);
    }

    public function exportStatement(Request $request, string $statement, string $format): Response
    {
        $fromDate = $request->string('from_date', now()->startOfMonth()->toDateString())->toString();
        $toDate = $request->string('to_date', now()->toDateString())->toString();
        $asOfDate = $request->string('as_of_date', $toDate)->toString();
        $format = strtolower($format) === 'pdf' ? 'pdf' : 'csv';

        if ($statement === 'pnl') {
            $pnl = $this->statements->profitAndLoss($fromDate, $toDate);
            if ($format === 'csv') {
                $rows = [];
                foreach ($pnl['revenue_accounts'] as $r) {
                    $rows[] = ['Revenue', $r['code'], $r['name'], number_format($r['amount'], 2, '.', '')];
                }
                $rows[] = ['Revenue Total', '', 'Total Revenue', number_format($pnl['total_revenue'], 2, '.', '')];
                foreach ($pnl['expense_accounts'] as $e) {
                    $rows[] = ['Expense', $e['code'], $e['name'], number_format($e['amount'], 2, '.', '')];
                }
                $rows[] = ['Expense Total', '', 'Total Expenses', number_format($pnl['total_expenses'], 2, '.', '')];
                $rows[] = ['Net Result', '', 'Net Profit / (Loss)', number_format($pnl['net_profit'], 2, '.', '')];

                return $this->csvResponse("profit-and-loss-{$fromDate}-to-{$toDate}.csv", ['Section', 'Code', 'Account', 'Amount'], $rows);
            }

            $lines = [['section' => 'REVENUE']];
            foreach ($pnl['revenue_accounts'] as $r) {
                $lines[] = ['label' => "{$r['code']} - {$r['name']}", 'value' => 'Rs. '.number_format($r['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Revenue', 'value' => 'Rs. '.number_format($pnl['total_revenue'], 2), 'bold' => true];
            $lines[] = ['section' => 'EXPENSES'];
            foreach ($pnl['expense_accounts'] as $e) {
                $lines[] = ['label' => "{$e['code']} - {$e['name']}", 'value' => 'Rs. '.number_format($e['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Expenses', 'value' => 'Rs. '.number_format($pnl['total_expenses'], 2), 'bold' => true];
            $lines[] = ['label' => 'NET PROFIT / (LOSS)', 'value' => 'Rs. '.number_format($pnl['net_profit'], 2), 'bold' => true];

            return $this->pdfResponse("profit-and-loss-{$fromDate}-to-{$toDate}.pdf", 'Profit & Loss', "{$fromDate} to {$toDate}", $lines);
        }

        if ($statement === 'balance-sheet') {
            $bs = $this->statements->balanceSheet($asOfDate);
            if ($format === 'csv') {
                $rows = [];
                foreach ($bs['assets'] as $a) {
                    $rows[] = ['Asset', $a['code'], $a['name'], number_format($a['amount'], 2, '.', '')];
                }
                $rows[] = ['Asset Total', '', 'Total Assets', number_format($bs['total_assets'], 2, '.', '')];
                foreach ($bs['liabilities'] as $l) {
                    $rows[] = ['Liability', $l['code'], $l['name'], number_format($l['amount'], 2, '.', '')];
                }
                foreach ($bs['equity'] as $eq) {
                    $rows[] = ['Equity', $eq['code'], $eq['name'], number_format($eq['amount'], 2, '.', '')];
                }
                $rows[] = ['L+E Total', '', 'Total Liabilities & Equity', number_format($bs['total_liabilities_and_equity'], 2, '.', '')];

                return $this->csvResponse("balance-sheet-{$asOfDate}.csv", ['Section', 'Code', 'Account', 'Balance'], $rows);
            }

            $lines = [['section' => 'ASSETS']];
            foreach ($bs['assets'] as $a) {
                $lines[] = ['label' => "{$a['code']} - {$a['name']}", 'value' => 'Rs. '.number_format($a['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Assets', 'value' => 'Rs. '.number_format($bs['total_assets'], 2), 'bold' => true];
            $lines[] = ['section' => 'LIABILITIES & EQUITY'];
            foreach ($bs['liabilities'] as $l) {
                $lines[] = ['label' => "{$l['code']} - {$l['name']}", 'value' => 'Rs. '.number_format($l['amount'], 2)];
            }
            foreach ($bs['equity'] as $eq) {
                $lines[] = ['label' => "{$eq['code']} - {$eq['name']}", 'value' => 'Rs. '.number_format($eq['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Liabilities & Equity', 'value' => 'Rs. '.number_format($bs['total_liabilities_and_equity'], 2), 'bold' => true];

            return $this->pdfResponse("balance-sheet-{$asOfDate}.pdf", 'Balance Sheet', "As of {$asOfDate}", $lines);
        }

        if ($statement === 'cash-flow') {
            $cf = $this->statements->cashFlowStatement($fromDate, $toDate);
            if ($format === 'csv') {
                $rows = [['Summary', '', 'Opening Cash & Bank', number_format($cf['opening_cash'], 2, '.', '')]];
                foreach ($cf['inflows'] as $in) {
                    $rows[] = ['Cash Inflow', $in['date'], $in['entry_number'].' '.$in['description'], number_format($in['amount'], 2, '.', '')];
                }
                foreach ($cf['outflows'] as $out) {
                    $rows[] = ['Cash Outflow', $out['date'], $out['entry_number'].' '.$out['description'], '-'.number_format($out['amount'], 2, '.', '')];
                }
                $rows[] = ['Net Cash Flow', '', 'Net Cash Movement', number_format($cf['net_cash_flow'], 2, '.', '')];
                $rows[] = ['Closing Balance', '', 'Closing Cash & Bank', number_format($cf['closing_cash'], 2, '.', '')];

                return $this->csvResponse("cash-flow-{$fromDate}-to-{$toDate}.csv", ['Flow', 'Date', 'Description', 'Amount'], $rows);
            }

            $lines = [
                ['label' => 'Opening Cash & Bank Balance', 'value' => 'Rs. '.number_format($cf['opening_cash'], 2), 'bold' => true],
                ['section' => 'CASH INFLOWS'],
            ];
            foreach ($cf['inflows'] as $in) {
                $lines[] = ['label' => "{$in['date']} {$in['entry_number']}", 'value' => '+ Rs. '.number_format($in['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Cash Inflows', 'value' => 'Rs. '.number_format($cf['total_inflow'], 2), 'bold' => true];
            $lines[] = ['section' => 'CASH OUTFLOWS'];
            foreach ($cf['outflows'] as $out) {
                $lines[] = ['label' => "{$out['date']} {$out['entry_number']}", 'value' => '- Rs. '.number_format($out['amount'], 2)];
            }
            $lines[] = ['label' => 'Total Cash Outflows', 'value' => 'Rs. '.number_format($cf['total_outflow'], 2), 'bold' => true];
            $lines[] = ['label' => 'Net Cash Flow', 'value' => 'Rs. '.number_format($cf['net_cash_flow'], 2), 'bold' => true];
            $lines[] = ['label' => 'Closing Cash & Bank Balance', 'value' => 'Rs. '.number_format($cf['closing_cash'], 2), 'bold' => true];

            return $this->pdfResponse("cash-flow-{$fromDate}-to-{$toDate}.pdf", 'Cash Flow Statement', "{$fromDate} to {$toDate}", $lines);
        }

        // General Ledger CSV / PDF
        $accountId = $request->integer('account_id') ?: null;
        $gl = $this->statements->generalLedger($accountId, $fromDate, $toDate);
        $acctLabel = $gl['selected_account'] ? "{$gl['selected_account']->code} - {$gl['selected_account']->name}" : 'Account';

        if ($format === 'csv') {
            $rows = [];
            foreach ($gl['rows'] as $row) {
                $rows[] = [
                    $row['date'],
                    $row['entry_number'],
                    $row['description'],
                    number_format($row['debit'], 2, '.', ''),
                    number_format($row['credit'], 2, '.', ''),
                    number_format($row['running_balance'], 2, '.', ''),
                ];
            }

            return $this->csvResponse("general-ledger-{$fromDate}-to-{$toDate}.csv", ['Date', 'Entry #', 'Description', 'Debit', 'Credit', 'Balance'], $rows);
        }

        $lines = [
            ['section' => "ACCOUNT: {$acctLabel}"],
            ['label' => 'Opening Balance', 'value' => 'Rs. '.number_format($gl['opening_balance'], 2), 'bold' => true],
        ];
        foreach ($gl['rows'] as $row) {
            $lines[] = ['label' => "{$row['date']} {$row['entry_number']}", 'value' => 'Bal Rs. '.number_format($row['running_balance'], 2)];
        }
        $lines[] = ['label' => 'Closing Balance', 'value' => 'Rs. '.number_format($gl['closing_balance'], 2), 'bold' => true];

        return $this->pdfResponse("general-ledger-{$fromDate}-to-{$toDate}.pdf", 'General Ledger', "{$fromDate} to {$toDate}", $lines);
    }

    private function csvResponse(string $filename, array $headers, array $rows): Response
    {
        return response($this->exporter->toCsv($headers, $rows), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function pdfResponse(string $filename, string $title, string $periodText, array $lines): Response
    {
        return response($this->exporter->statementToPdf($title, $periodText, $lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
