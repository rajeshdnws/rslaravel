<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\JournalEntry;
use App\Models\Finance\JournalEntryLine;
use App\Services\Finance\AccountingEngineService;
use App\Services\Finance\FinancialStatementService;
use App\Services\Security\AuditLogger;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class FinanceLedgerController extends Controller
{
    public function __construct(
        protected AccountingEngineService $accounting,
        protected FinancialStatementService $statements
    ) {}

    public function chartOfAccounts(): View
    {
        $totals = JournalEntryLine::query()
            ->whereHas('journalEntry', fn ($q) => $q->whereIn('status', ['posted', 'reversed']))
            ->selectRaw('account_id, COALESCE(SUM(debit), 0) as debits, COALESCE(SUM(credit), 0) as credits')
            ->groupBy('account_id')
            ->get()
            ->keyBy('account_id');

        $accounts = FinanceAccount::orderBy('code')->get()->map(function (FinanceAccount $acc) use ($totals): FinanceAccount {
            $m = $totals->get($acc->id);
            $debits = (float) ($m->debits ?? 0);
            $credits = (float) ($m->credits ?? 0);
            $net = $acc->normal_balance === 'debit' ? ($debits - $credits) : ($credits - $debits);
            $acc->computed_balance = round((float) $acc->opening_balance + $net, 2);

            return $acc;
        });

        return view('admin.finance.chart-of-accounts', [
            'accounts' => $accounts,
        ]);
    }

    public function storeGlAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('finance_accounts', 'code')],
            'name' => ['required', 'string', 'max:160'],
            'account_type' => ['required', Rule::in(array_keys(FinanceAccount::TYPES))],
            'sub_type' => ['nullable', Rule::in(array_keys(FinanceAccount::SUB_TYPES))],
            'opening_balance' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $account = FinanceAccount::create([
            ...$validated,
            'code' => strtoupper(trim($validated['code'])),
            'normal_balance' => FinanceAccount::normalBalanceForType($validated['account_type']),
            'opening_balance' => $validated['opening_balance'] ?? 0,
            'is_system' => false,
            'is_active' => true,
        ]);

        AuditLogger::log('gl_account_created', $account, "Created GL Account {$account->code} - {$account->name}");

        return redirect()->route('admin.finance.coa')->with('status', "Account {$account->code} — {$account->name} added.");
    }

    public function generalLedger(Request $request): View
    {
        $fromDate = $request->string('from_date', now()->startOfMonth()->toDateString())->toString();
        $toDate = $request->string('to_date', now()->toDateString())->toString();
        $accountId = $request->integer('account_id') ?: null;

        return view('admin.finance.general-ledger', $this->statements->generalLedger($accountId, $fromDate, $toDate));
    }

    public function journals(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $query = JournalEntry::query()
            ->with(['lines.account', 'poster', 'reversedByEntry', 'reversedEntry'])
            ->latest('entry_date')
            ->latest('id');

        if ($status !== '' && array_key_exists($status, JournalEntry::STATUSES)) {
            $query->where('status', $status);
        }

        return view('admin.finance.journals', [
            'entries' => $query->paginate(20)->withQueryString(),
            'accounts' => FinanceAccount::where('is_active', true)->orderBy('code')->get(),
            'activeStatus' => $status,
        ]);
    }

    public function storeJournal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'entry_date' => ['required', 'date'],
            'entry_type' => ['required', Rule::in(['manual', 'adjustment'])],
            'description' => ['required', 'string', 'max:255'],
            'action' => ['nullable', Rule::in(['post', 'draft'])],
            'line_account_ids' => ['required', 'array', 'min:2'],
            'line_account_ids.*' => ['required', 'integer', 'exists:finance_accounts,id'],
            'line_debits' => ['required', 'array'],
            'line_credits' => ['required', 'array'],
            'line_descriptions' => ['nullable', 'array'],
        ]);

        $lines = [];
        foreach ($validated['line_account_ids'] as $idx => $acctId) {
            $lines[] = [
                'account_id' => (int) $acctId,
                'debit' => (float) ($validated['line_debits'][$idx] ?? 0),
                'credit' => (float) ($validated['line_credits'][$idx] ?? 0),
                'line_description' => $validated['line_descriptions'][$idx] ?? null,
            ];
        }

        try {
            if (($validated['action'] ?? 'post') === 'draft') {
                $entry = $this->accounting->saveDraftEntry(
                    $validated['entry_date'],
                    $validated['entry_type'],
                    $validated['description'],
                    $lines,
                    $request->user()
                );
                $msg = "Draft journal {$entry->entry_number} saved.";
            } else {
                $entry = $this->accounting->createAndPostEntry(
                    $validated['entry_date'],
                    $validated['entry_type'],
                    $validated['description'],
                    $lines,
                    $request->user()
                );
                $msg = "Journal entry {$entry->entry_number} posted (Dr/Cr: ".number_format((float) $entry->total_debit, 2).').';
            }
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()->route('admin.finance.journals')->with('status', $msg);
    }

    public function postDraft(Request $request, JournalEntry $entry): RedirectResponse
    {
        try {
            $posted = $this->accounting->postDraftEntry($entry, $request->user());
        } catch (InvalidArgumentException|DomainException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Draft journal posted as {$posted->entry_number}.");
    }

    public function reverse(Request $request, JournalEntry $entry): RedirectResponse
    {
        $validated = $request->validate([
            'reversal_reason' => ['required', 'string', 'max:255'],
            'reversal_date' => ['nullable', 'date'],
        ]);

        try {
            $reversal = $this->accounting->reverseEntry(
                original: $entry,
                actor: $request->user(),
                reason: $validated['reversal_reason'],
                reversalDate: $validated['reversal_date'] ?? null
            );
        } catch (InvalidArgumentException|DomainException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Posted entry {$entry->entry_number} reversed cleanly via {$reversal->entry_number}.");
    }
}
