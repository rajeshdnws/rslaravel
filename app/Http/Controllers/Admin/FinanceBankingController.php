<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\BankCashAccount;
use App\Models\Finance\BankReconciliation;
use App\Models\Finance\FinanceAccount;
use App\Services\Finance\AccountingEngineService;
use App\Services\Finance\FinanceTransactionService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class FinanceBankingController extends Controller
{
    public function __construct(
        protected AccountingEngineService $accounting,
        protected FinanceTransactionService $transactions
    ) {}

    public function accounts(): View
    {
        $accounts = BankCashAccount::with('glAccount')->orderBy('account_kind')->orderBy('account_name')->get();
        foreach ($accounts as $acct) {
            $acct->current_balance = $acct->glAccount?->balance() ?? (float) $acct->opening_balance;
        }

        return view('admin.finance.banking', [
            'accounts' => $accounts,
        ]);
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_kind' => ['required', Rule::in(array_keys(BankCashAccount::KINDS))],
            'account_name' => ['required', 'string', 'max:140'],
            'bank_name' => ['nullable', 'string', 'max:140'],
            'account_number' => ['nullable', 'string', 'max:60'],
            'ifsc_code' => ['nullable', 'string', 'max:30'],
            'branch_name' => ['nullable', 'string', 'max:120'],
            'upi_id' => ['nullable', 'string', 'max:100'],
            'opening_balance' => ['required', 'numeric', 'min:0'],
        ]);

        $account = DB::transaction(function () use ($validated, $request): BankCashAccount {
            $prefix = $validated['account_kind'] === 'cash' ? '100' : '102';
            $seq = 1;
            while (FinanceAccount::where('code', $prefix.$seq)->exists()) {
                $seq++;
            }

            $glAccount = FinanceAccount::create([
                'code' => $prefix.$seq,
                'name' => $validated['account_name'],
                'account_type' => 'asset',
                'sub_type' => $validated['account_kind'],
                'normal_balance' => 'debit',
                'opening_balance' => $validated['opening_balance'],
                'is_system' => false,
                'is_active' => true,
            ]);

            $bankCash = BankCashAccount::create([
                ...$validated,
                'finance_account_id' => $glAccount->id,
                'current_balance' => $validated['opening_balance'],
                'is_active' => true,
                'created_by' => $request->user()->id,
            ]);

            AuditLogger::log('bank_cash_account_created', $bankCash, "Created {$bankCash->account_kind} account '{$bankCash->account_name}'");

            return $bankCash;
        });

        return redirect()
            ->route('admin.finance.banking')
            ->with('status', ucfirst($account->account_kind)." account '{$account->account_name}' created (GL Code {$account->glAccount->code}).");
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_account_id' => ['required', 'integer', 'exists:bank_cash_accounts,id'],
            'to_account_id' => ['required', 'integer', 'exists:bank_cash_accounts,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'transfer_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $from = BankCashAccount::findOrFail((int) $validated['from_account_id']);
        $to = BankCashAccount::findOrFail((int) $validated['to_account_id']);

        try {
            $entry = $this->accounting->transferFunds(
                from: $from,
                to: $to,
                amount: (float) $validated['amount'],
                actor: $request->user(),
                date: $validated['transfer_date'],
                referenceNumber: $validated['reference_number'] ?? null,
                description: $validated['description'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('admin.finance.banking')
            ->with('status', "Funds transfer posted ({$entry->entry_number}).");
    }

    public function reconciliations(): View
    {
        return view('admin.finance.reconciliations', [
            'reconciliations' => BankReconciliation::with('account')->latest('id')->paginate(15),
            'accounts' => BankCashAccount::where('is_active', true)->orderBy('account_name')->get(),
        ]);
    }

    public function startReconciliation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_cash_account_id' => ['required', 'integer', 'exists:bank_cash_accounts,id'],
            'statement_start_date' => ['required', 'date'],
            'statement_end_date' => ['required', 'date', 'after_or_equal:statement_start_date'],
            'statement_closing_balance' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $account = BankCashAccount::findOrFail((int) $validated['bank_cash_account_id']);
        $rec = $this->transactions->startReconciliation(
            account: $account,
            startDate: $validated['statement_start_date'],
            endDate: $validated['statement_end_date'],
            statementClosingBalance: (float) $validated['statement_closing_balance'],
            actor: $request->user(),
            notes: $validated['notes'] ?? null
        );

        return redirect()
            ->route('admin.finance.reconciliations.show', $rec)
            ->with('status', "Reconciliation {$rec->reconciliation_number} prepared with ".$rec->items->count().' statement items.');
    }

    public function showReconciliation(BankReconciliation $reconciliation): View
    {
        $reconciliation->load(['account.glAccount', 'items.journalLine.journalEntry', 'reconciler']);

        return view('admin.finance.reconciliation-show', [
            'reconciliation' => $reconciliation,
        ]);
    }

    public function finalizeReconciliation(Request $request, BankReconciliation $reconciliation): RedirectResponse
    {
        $validated = $request->validate([
            'cleared_item_ids' => ['nullable', 'array'],
            'cleared_item_ids.*' => ['integer'],
        ]);

        try {
            $this->transactions->finalizeReconciliation(
                $reconciliation,
                $validated['cleared_item_ids'] ?? [],
                $request->user()
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.finance.reconciliations.show', $reconciliation)
            ->with('status', "Bank reconciliation {$reconciliation->reconciliation_number} finalized.");
    }
}
