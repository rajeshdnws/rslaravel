<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\BankCashAccount;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceExpense;
use App\Models\Finance\RecurringExpense;
use App\Models\Finance\Vendor;
use App\Services\Finance\FinanceTransactionService;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class FinanceExpenseController extends Controller
{
    public function __construct(protected FinanceTransactionService $transactions) {}

    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $categoryId = $request->integer('category_id') ?: null;

        $query = FinanceExpense::query()
            ->with(['vendor', 'category', 'paymentAccount', 'journalEntry'])
            ->latest('expense_date')
            ->latest('id');

        if ($status !== '' && array_key_exists($status, FinanceExpense::STATUSES)) {
            $query->where('payment_status', $status);
        }

        if ($categoryId) {
            $query->where('expense_category_id', $categoryId);
        }

        return view('admin.finance.expenses', [
            'expenses' => $query->paginate(20)->withQueryString(),
            'categories' => ExpenseCategory::where('is_active', true)->orderBy('name')->get(),
            'vendors' => Vendor::where('is_active', true)->orderBy('name')->get(),
            'paymentAccounts' => BankCashAccount::where('is_active', true)->orderBy('account_kind')->orderBy('account_name')->get(),
            'activeStatus' => $status,
            'categoryId' => $categoryId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'vendor_id' => ['nullable', 'integer', 'exists:vendors,id'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'payment_account_id' => ['nullable', 'integer', 'exists:bank_cash_accounts,id'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $expense = $this->transactions->recordExpense($validated, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('admin.finance.expenses')
            ->with('status', "Expense {$expense->expense_number} recorded and posted to GL ({$expense->journalEntry?->entry_number}).");
    }

    public function settle(Request $request, FinanceExpense $expense): RedirectResponse
    {
        $validated = $request->validate([
            'payment_account_id' => ['required', 'integer', 'exists:bank_cash_accounts,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'reference_number' => ['nullable', 'string', 'max:100'],
        ]);

        $account = BankCashAccount::findOrFail((int) $validated['payment_account_id']);

        try {
            $this->transactions->settleExpensePayment(
                expense: $expense,
                paymentAccount: $account,
                amount: (float) $validated['amount'],
                actor: $request->user(),
                paymentDate: $validated['payment_date'],
                method: $validated['payment_method'] ?? 'Bank Transfer',
                referenceNumber: $validated['reference_number'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Payment settled for {$expense->expense_number}.");
    }

    public function categories(): View
    {
        return view('admin.finance.categories', [
            'categories' => ExpenseCategory::with('glAccount')->orderBy('name')->get(),
            'expenseGlAccounts' => FinanceAccount::where('account_type', 'expense')->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('expense_categories', 'name')],
            'code' => ['required', 'string', 'max:30', Rule::unique('expense_categories', 'code')],
            'finance_account_id' => ['required', 'integer', 'exists:finance_accounts,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $cat = ExpenseCategory::create([
            ...$validated,
            'code' => strtoupper(trim($validated['code'])),
            'is_active' => true,
        ]);

        AuditLogger::log('expense_category_created', $cat, "Created expense category {$cat->name} ({$cat->code})");

        return redirect()->route('admin.finance.categories')->with('status', "Expense category '{$cat->name}' saved.");
    }

    public function vendors(): View
    {
        return view('admin.finance.vendors', [
            'vendors' => Vendor::withCount('expenses')->orderBy('name')->paginate(20),
            'nextCode' => Vendor::generateNextCode(),
        ]);
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'gst_number' => ['nullable', 'string', 'max:40'],
            'pan_number' => ['nullable', 'string', 'max:30'],
            'payment_terms_days' => ['required', 'integer', 'min:0', 'max:365'],
            'address' => ['nullable', 'string', 'max:500'],
            'bank_details' => ['nullable', 'string', 'max:500'],
        ]);

        $vendor = Vendor::create([
            ...$validated,
            'vendor_code' => Vendor::generateNextCode(),
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        AuditLogger::log('vendor_created', $vendor, "Created vendor {$vendor->name} ({$vendor->vendor_code})");

        return redirect()->route('admin.finance.vendors')->with('status', "Vendor '{$vendor->name}' created.");
    }

    public function recurring(): View
    {
        return view('admin.finance.recurring', [
            'templates' => RecurringExpense::with(['vendor', 'category', 'paymentAccount'])->latest('id')->get(),
            'categories' => ExpenseCategory::where('is_active', true)->orderBy('name')->get(),
            'vendors' => Vendor::where('is_active', true)->orderBy('name')->get(),
            'paymentAccounts' => BankCashAccount::where('is_active', true)->orderBy('account_name')->get(),
        ]);
    }

    public function storeRecurring(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'vendor_id' => ['nullable', 'integer', 'exists:vendors,id'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'payment_account_id' => ['nullable', 'integer', 'exists:bank_cash_accounts,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'frequency' => ['required', Rule::in(array_keys(RecurringExpense::FREQUENCIES))],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'auto_post' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $template = RecurringExpense::create([
            ...$validated,
            'template_code' => RecurringExpense::generateNextCode(),
            'tax_amount' => $validated['tax_amount'] ?? 0,
            'next_due_date' => $validated['start_date'],
            'auto_post' => $request->boolean('auto_post'),
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        AuditLogger::log('recurring_expense_created', $template, "Created recurring expense {$template->title} ({$template->frequency})");

        return redirect()->route('admin.finance.recurring')->with('status', "Recurring schedule '{$template->title}' created.");
    }

    public function runDueRecurring(Request $request): RedirectResponse
    {
        $count = $this->transactions->processDueRecurringExpenses($request->user());

        return redirect()
            ->route('admin.finance.recurring')
            ->with('status', "Processed due recurring expenses: {$count} expense bill(s) generated and posted.");
    }
}
