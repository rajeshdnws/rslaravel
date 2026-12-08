<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\FinanceExpense;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Services\Finance\FinancialStatementService;
use App\Services\Finance\InvoiceAccountingIntegrationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceDashboardController extends Controller
{
    public function __construct(
        protected FinancialStatementService $statements,
        protected InvoiceAccountingIntegrationService $invoiceAccounting
    ) {}

    public function index(Request $request): View
    {
        $year = $request->integer('year') ?: (int) now()->year;
        $month = $request->integer('month') ?: (int) now()->month;

        $metrics = $this->statements->dashboardMetrics($year, $month);

        $unsyncedInvoicePaymentsCount = InvoicePayment::query()
            ->whereDoesntHave('invoice', fn ($q) => $q->where('status', Invoice::STATUS_CANCELLED))
            ->whereNotIn('id', FinanceIncome::whereNotNull('invoice_payment_id')->pluck('invoice_payment_id'))
            ->count();

        $unsyncedPayrollCount = PayrollAccountingEntry::query()
            ->whereNotIn(
                'id',
                JournalEntry::where('reference_type', 'payroll_accounting_entry')
                    ->whereNotNull('reference_id')
                    ->pluck('reference_id')
            )
            ->count();

        $recentEntries = JournalEntry::with('lines.account')
            ->latest('entry_date')
            ->latest('id')
            ->limit(8)
            ->get();

        $outstandingInvoices = Invoice::query()
            ->whereNotIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_CANCELLED, Invoice::STATUS_PAID])
            ->where('balance_due', '>', 0)
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $paidInvoices = Invoice::query()
            ->where('status', Invoice::STATUS_PAID)
            ->orderByDesc('paid_at')
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $paidInvoicesTotal = round((float) Invoice::where('status', Invoice::STATUS_PAID)->sum('total_amount'), 2);
        $paidInvoicesCount = Invoice::where('status', Invoice::STATUS_PAID)->count();
        $unsyncedInvoiceIds = $this->invoiceAccounting->unsyncedInvoiceIds()->all();

        $pendingExpenses = FinanceExpense::with('vendor')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        return view('admin.finance.dashboard', [
            'metrics' => $metrics,
            'unsyncedInvoicePaymentsCount' => $unsyncedInvoicePaymentsCount,
            'unsyncedInvoicesCount' => count($unsyncedInvoiceIds),
            'unsyncedInvoiceIds' => $unsyncedInvoiceIds,
            'unsyncedPayrollCount' => $unsyncedPayrollCount,
            'recentEntries' => $recentEntries,
            'outstandingInvoices' => $outstandingInvoices,
            'paidInvoices' => $paidInvoices,
            'paidInvoicesTotal' => $paidInvoicesTotal,
            'paidInvoicesCount' => $paidInvoicesCount,
            'pendingExpenses' => $pendingExpenses,
        ]);
    }
}
