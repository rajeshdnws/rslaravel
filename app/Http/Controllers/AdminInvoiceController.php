<?php

namespace App\Http\Controllers;

use App\Models\Business\BusinessCustomer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\Lead;
use App\Models\SiteSetting;
use App\Services\Finance\InvoiceAccountingIntegrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class AdminInvoiceController extends Controller
{
    public function __construct(protected InvoiceAccountingIntegrationService $invoiceAccounting) {}
    public function index(Request $request): View
    {
        $status = strtoupper($request->string('status')->trim()->toString());
        $search = $request->string('q')->trim()->toString();

        $query = Invoice::query()->withCount('items');

        if ($status !== '' && $status !== 'ALL' && in_array($status, Invoice::STATUSES, true)) {
            $query->where('status', $status);
        } else {
            $status = 'ALL';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('invoice_number', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('customer_email', 'like', '%'.$search.'%')
                    ->orWhere('customer_phone', 'like', '%'.$search.'%');
            });
        }

        $invoices = $query
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statusCounts = Invoice::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'activeStatus' => $status,
            'search' => $search,
            'totalCount' => Invoice::count(),
            'statusCounts' => $statusCounts,
        ]);
    }

    public function reports(Request $request): View
    {
        $allInvoices = Invoice::query()
            ->select([
                'id',
                'invoice_number',
                'customer_name',
                'invoice_date',
                'currency',
                'subtotal',
                'tax_amount',
                'discount_amount',
                'tds_amount',
                'total_amount',
                'paid_amount',
                'balance_due',
                'status',
            ])
            ->orderBy('invoice_date')
            ->get();

        $currencies = $allInvoices->pluck('currency')->filter()->unique()->values()->all();
        $selectedCurrency = strtoupper($request->string('currency')->trim()->toString());
        if ($selectedCurrency === '' || ($selectedCurrency !== 'ALL' && ! in_array($selectedCurrency, $currencies, true))) {
            $selectedCurrency = 'ALL';
        }

        $currencyFiltered = $selectedCurrency === 'ALL'
            ? $allInvoices
            : $allInvoices->where('currency', $selectedCurrency)->values();

        $availableYears = $currencyFiltered
            ->map(fn (Invoice $inv): ?int => $inv->invoice_date?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        if (empty($availableYears)) {
            $availableYears = [(int) now()->year];
        }

        $yearInput = strtolower($request->string('year')->trim()->toString());
        if ($yearInput === 'all') {
            $selectedYear = 'all';
        } elseif ($yearInput !== '' && ctype_digit($yearInput) && in_array((int) $yearInput, $availableYears, true)) {
            $selectedYear = (int) $yearInput;
        } else {
            $selectedYear = $availableYears[0];
        }

        // Yearly series (non-cancelled invoices grouped by year, chronological order)
        $activeAll = $currencyFiltered->where('status', '!=', Invoice::STATUS_CANCELLED);
        $yearlySeries = collect($availableYears)
            ->sort()
            ->map(function (int $year) use ($activeAll): array {
                $rows = $activeAll->filter(fn (Invoice $inv): bool => $inv->invoice_date?->year === $year);
                $total = round((float) $rows->sum('total_amount'), 2);
                $paid = round((float) $rows->sum('paid_amount'), 2);
                $due = round((float) $rows->sum('balance_due'), 2);

                return [
                    'year' => $year,
                    'count' => $rows->count(),
                    'subtotal' => round((float) $rows->sum('subtotal'), 2),
                    'tax_amount' => round((float) $rows->sum('tax_amount'), 2),
                    'discount_amount' => round((float) $rows->sum('discount_amount'), 2),
                    'tds_amount' => round((float) $rows->sum('tds_amount'), 2),
                    'total_amount' => $total,
                    'paid_amount' => $paid,
                    'balance_due' => $due,
                    'collection_rate' => $total > 0 ? round(($paid / $total) * 100, 1) : 0.0,
                ];
            })
            ->values()
            ->all();

        // Scope invoices for selected year (or all years)
        $scopedAll = $selectedYear === 'all'
            ? $currencyFiltered
            : $currencyFiltered->filter(fn (Invoice $inv): bool => $inv->invoice_date?->year === $selectedYear)->values();

        $scopedActive = $scopedAll->where('status', '!=', Invoice::STATUS_CANCELLED);
        $scopedOverdue = $scopedActive->where('status', Invoice::STATUS_OVERDUE);

        $totalBilled = round((float) $scopedActive->sum('total_amount'), 2);
        $totalPaid = round((float) $scopedActive->sum('paid_amount'), 2);

        $summary = [
            'invoice_count' => $scopedAll->count(),
            'active_count' => $scopedActive->count(),
            'subtotal' => round((float) $scopedActive->sum('subtotal'), 2),
            'tax_amount' => round((float) $scopedActive->sum('tax_amount'), 2),
            'discount_amount' => round((float) $scopedActive->sum('discount_amount'), 2),
            'tds_amount' => round((float) $scopedActive->sum('tds_amount'), 2),
            'total_amount' => $totalBilled,
            'paid_amount' => $totalPaid,
            'balance_due' => round((float) $scopedActive->sum('balance_due'), 2),
            'overdue_amount' => round((float) $scopedOverdue->sum('balance_due'), 2),
            'overdue_count' => $scopedOverdue->count(),
            'collection_rate' => $totalBilled > 0 ? round(($totalPaid / $totalBilled) * 100, 1) : 0.0,
        ];

        // Monthly Jan-Dec breakdown for selected scope
        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'];
        $monthlySeries = [];
        foreach ($monthNames as $monthNum => $label) {
            $rows = $scopedActive->filter(fn (Invoice $inv): bool => $inv->invoice_date?->month === $monthNum);
            $monthlySeries[] = [
                'month' => $monthNum,
                'label' => $label,
                'count' => $rows->count(),
                'total_amount' => round((float) $rows->sum('total_amount'), 2),
                'paid_amount' => round((float) $rows->sum('paid_amount'), 2),
                'balance_due' => round((float) $rows->sum('balance_due'), 2),
            ];
        }

        // Status breakdown
        $statusBreakdown = collect(Invoice::STATUSES)->map(function (string $status) use ($scopedAll): array {
            $rows = $scopedAll->where('status', $status);

            return [
                'status' => $status,
                'count' => $rows->count(),
                'total_amount' => round((float) $rows->sum('total_amount'), 2),
                'balance_due' => round((float) $rows->sum('balance_due'), 2),
            ];
        })->all();

        // Top customers in selected scope
        $topCustomers = $scopedActive
            ->groupBy(fn (Invoice $inv): string => trim($inv->customer_name) ?: 'Unknown')
            ->map(function ($rows, string $name): array {
                return [
                    'customer_name' => $name,
                    'count' => $rows->count(),
                    'total_amount' => round((float) $rows->sum('total_amount'), 2),
                    'paid_amount' => round((float) $rows->sum('paid_amount'), 2),
                    'balance_due' => round((float) $rows->sum('balance_due'), 2),
                ];
            })
            ->sortByDesc('total_amount')
            ->take(8)
            ->values()
            ->all();

        $currencySymbol = match ($selectedCurrency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => '₹',
        };

        return view('admin.invoices.reports', [
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'currencies' => $currencies,
            'selectedCurrency' => $selectedCurrency,
            'currencySymbol' => $currencySymbol,
            'yearlySeries' => $yearlySeries,
            'monthlySeries' => $monthlySeries,
            'summary' => $summary,
            'statusBreakdown' => $statusBreakdown,
            'topCustomers' => $topCustomers,
        ]);
    }

    public function create(): View
    {
        $invoice = new Invoice([
            'invoice_number' => Invoice::generateNextNumber(),
            'invoice_date' => now()->toDateString(),
            'due_date' => null,
            'customer_country' => 'India',
            'gst_registered' => true,
            'gst_rate' => 18,
            'discount_rate' => 0,
            'tds_required' => false,
            'tds_rate' => 10,
            'advance_received' => 0,
            'payment_mode' => 'Account Transfer',
            'show_account_details' => true,
            'account_details' => Invoice::DEFAULT_ACCOUNT_DETAILS,
            'notes' => Invoice::DEFAULT_NOTES,
            'terms' => Invoice::DEFAULT_TERMS,
            'currency' => 'INR',
            'status' => Invoice::STATUS_DRAFT,
            'discount_amount' => 0,
            'paid_amount' => 0,
        ]);

        return view('admin.invoices.form', [
            'invoice' => $invoice,
            'customers' => $this->customerSuggestions(),
            'company' => $this->companyDetails(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInvoice($request);

        $invoice = DB::transaction(function () use ($request, $validated): Invoice {
            $computed = $this->computeTotals($request, $validated);

            $invoice = Invoice::create([
                'invoice_number' => $validated['invoice_number'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_country' => $validated['customer_country'] ?? 'India',
                'customer_gst_number' => filled($validated['customer_gst_number'] ?? null)
                    ? strtoupper(trim((string) $validated['customer_gst_number']))
                    : null,
                'gst_registered' => (bool) ($validated['gst_registered'] ?? true),
                'customer_address' => $validated['customer_address'] ?? null,
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'currency' => $validated['currency'] ?? 'INR',
                'subtotal' => $computed['subtotal'],
                'gst_rate' => $computed['gst_rate'],
                'tax_amount' => $computed['tax_amount'],
                'discount_rate' => $computed['discount_rate'],
                'discount_amount' => $computed['discount_amount'],
                'tds_required' => $computed['tds_required'],
                'tds_rate' => $computed['tds_rate'],
                'tds_amount' => $computed['tds_amount'],
                'total_amount' => $computed['total_amount'],
                'advance_received' => $computed['advance_received'],
                'paid_amount' => $computed['paid_amount'],
                'balance_due' => $computed['balance_due'],
                'payment_mode' => $validated['payment_mode'] ?? 'Account Transfer',
                'show_account_details' => $this->resolveShowAccountDetails($request, $validated, $computed['payments']),
                'account_details' => $validated['account_details'] ?? Invoice::DEFAULT_ACCOUNT_DETAILS,
                'status' => $computed['status'],
                'notes' => $validated['notes'] ?? null,
                'terms' => $validated['terms'] ?? null,
                'sent_at' => $computed['status'] === Invoice::STATUS_SENT ? now() : null,
                'viewed_at' => $computed['status'] === Invoice::STATUS_VIEWED ? now() : null,
                'paid_at' => $computed['status'] === Invoice::STATUS_PAID ? now() : null,
                'cancelled_at' => $computed['status'] === Invoice::STATUS_CANCELLED ? now() : null,
                'created_by' => Auth::id(),
            ]);

            foreach ($computed['items'] as $index => $item) {
                $invoice->items()->create([
                    ...$item,
                    'sort_order' => $index,
                ]);
            }

            foreach ($computed['payments'] as $payment) {
                $invoice->payments()->create([
                    ...$payment,
                    'created_by' => Auth::id(),
                ]);
            }

            $this->invoiceAccounting->syncAllPayments($invoice, Auth::user());

            return $invoice;
        });

        return redirect()
            ->route('admin.invoices')
            ->with('status', "Invoice {$invoice->invoice_number} created.");
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('items', 'payments', 'refunds.journalEntry', 'creator');

        $glEntries = \Illuminate\Support\Facades\Schema::hasTable('journal_entries')
            ? \App\Models\Finance\JournalEntry::with('lines.account')
                ->where(function ($q) use ($invoice): void {
                    $q->whereIn('reference_type', ['invoice', 'invoice_advance'])
                        ->where('reference_id', $invoice->id);
                })
                ->orWhere(function ($q) use ($invoice): void {
                    $paymentIds = $invoice->payments->pluck('id')->all();
                    if ($paymentIds !== []) {
                        $q->where('reference_type', 'invoice_payment')->whereIn('reference_id', $paymentIds);
                    }
                })
                ->orderBy('entry_date')
                ->orderBy('id')
                ->get()
            : collect();

        $bankCashAccounts = \Illuminate\Support\Facades\Schema::hasTable('bank_cash_accounts')
            ? \App\Models\Finance\BankCashAccount::where('is_active', true)->orderBy('account_name')->get()
            : collect();

        return view('admin.invoices.show', [
            'invoice' => $invoice,
            'company' => $this->companyDetails(),
            'glEntries' => $glEntries,
            'bankCashAccounts' => $bankCashAccounts,
        ]);
    }

    public function edit(Invoice $invoice): View|RedirectResponse
    {
        if (in_array($invoice->status, [Invoice::STATUS_PAID, Invoice::STATUS_CANCELLED], true)) {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('alert', 'Paid or cancelled invoices cannot be edited.');
        }

        $invoice->load('items', 'payments');

        return view('admin.invoices.form', [
            'invoice' => $invoice,
            'customers' => $this->customerSuggestions(),
            'company' => $this->companyDetails(),
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        if (in_array($invoice->status, [Invoice::STATUS_PAID, Invoice::STATUS_CANCELLED], true)) {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('alert', 'Paid or cancelled invoices cannot be edited.');
        }

        $validated = $this->validateInvoice($request, $invoice);

        DB::transaction(function () use ($request, $validated, $invoice): void {
            $computed = $this->computeTotals($request, $validated);

            $invoice->update([
                'invoice_number' => $validated['invoice_number'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_country' => $validated['customer_country'] ?? 'India',
                'customer_gst_number' => filled($validated['customer_gst_number'] ?? null)
                    ? strtoupper(trim((string) $validated['customer_gst_number']))
                    : null,
                'gst_registered' => (bool) ($validated['gst_registered'] ?? true),
                'customer_address' => $validated['customer_address'] ?? null,
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'currency' => $validated['currency'] ?? 'INR',
                'subtotal' => $computed['subtotal'],
                'gst_rate' => $computed['gst_rate'],
                'tax_amount' => $computed['tax_amount'],
                'discount_rate' => $computed['discount_rate'],
                'discount_amount' => $computed['discount_amount'],
                'tds_required' => $computed['tds_required'],
                'tds_rate' => $computed['tds_rate'],
                'tds_amount' => $computed['tds_amount'],
                'total_amount' => $computed['total_amount'],
                'advance_received' => $computed['advance_received'],
                'paid_amount' => $computed['paid_amount'],
                'balance_due' => $computed['balance_due'],
                'payment_mode' => $validated['payment_mode'] ?? 'Account Transfer',
                'show_account_details' => $this->resolveShowAccountDetails($request, $validated, $computed['payments']),
                'account_details' => $validated['account_details'] ?? Invoice::DEFAULT_ACCOUNT_DETAILS,
                'status' => $computed['status'],
                'notes' => $validated['notes'] ?? null,
                'terms' => $validated['terms'] ?? null,
                'sent_at' => $computed['status'] === Invoice::STATUS_SENT ? ($invoice->sent_at ?? now()) : $invoice->sent_at,
                'viewed_at' => $computed['status'] === Invoice::STATUS_VIEWED ? ($invoice->viewed_at ?? now()) : $invoice->viewed_at,
                'paid_at' => $computed['status'] === Invoice::STATUS_PAID ? ($invoice->paid_at ?? now()) : null,
                'cancelled_at' => $computed['status'] === Invoice::STATUS_CANCELLED ? ($invoice->cancelled_at ?? now()) : null,
            ]);

            $invoice->items()->delete();
            foreach ($computed['items'] as $index => $item) {
                $invoice->items()->create([
                    ...$item,
                    'sort_order' => $index,
                ]);
            }

            if ($request->has('payments_submitted')) {
                $invoice->payments()->delete();
                foreach ($computed['payments'] as $payment) {
                    $invoice->payments()->create([
                        ...$payment,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            $this->invoiceAccounting->syncAllPayments($invoice, Auth::user());
        });

        return redirect()
            ->route('admin.invoices')
            ->with('status', "Invoice {$invoice->invoice_number} updated.");
    }

    public function addPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === Invoice::STATUS_CANCELLED) {
            return back()->with('alert', 'Cannot record payment on a cancelled invoice.');
        }

        $validated = $request->validate([
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(InvoicePayment::METHODS)],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if (! empty($validated['reference_number'])) {
            $duplicateRef = $invoice->payments()
                ->where('reference_number', $validated['reference_number'])
                ->exists();
            if ($duplicateRef) {
                return back()->with('alert', "Duplicate payment prevented: reference '{$validated['reference_number']}' is already recorded on {$invoice->invoice_number}.");
            }
        }

        DB::transaction(function () use ($invoice, $validated): void {
            $payment = $invoice->payments()->create([
                ...$validated,
                'created_by' => Auth::id(),
            ]);

            $this->syncInvoicePayments($invoice);
            $this->invoiceAccounting->syncPayment($invoice->fresh(), $payment, Auth::user());
        });

        return back()->with('status', 'Payment recorded on invoice '.$invoice->invoice_number.'.');
    }

    public function destroyPayment(Invoice $invoice, InvoicePayment $payment): RedirectResponse
    {
        abort_unless($payment->invoice_id === $invoice->id, 404);

        DB::transaction(function () use ($invoice, $payment): void {
            $this->invoiceAccounting->reversePaymentAccounting($payment, Auth::user());
            $payment->delete();
            $this->syncInvoicePayments($invoice);
        });

        return back()->with('status', 'Payment removed from invoice '.$invoice->invoice_number.'.');
    }

    public function updateStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Invoice::STATUSES)],
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($invoice, $newStatus): void {
            $updates = ['status' => $newStatus];

            if ($newStatus === Invoice::STATUS_PAID) {
                $remaining = round(max(0.0, (float) $invoice->balance_due), 2);
                if ($remaining > 0 && $this->invoiceAccounting->isFinanceLedgerReady()) {
                    $payment = $invoice->payments()->create([
                        'payment_date' => now()->toDateString(),
                        'payment_method' => $invoice->payment_mode ?: 'Account Transfer',
                        'reference_number' => 'SETTLE-'.$invoice->invoice_number.'-'.($invoice->payments()->count() + 1),
                        'amount' => $remaining,
                        'notes' => 'Marked Paid via quick status action',
                        'created_by' => Auth::id(),
                    ]);
                    $this->syncInvoicePayments($invoice);
                    $this->invoiceAccounting->syncAllPayments($invoice->fresh(), Auth::user());

                    return;
                }

                $updates['paid_amount'] = $invoice->total_amount;
                $updates['balance_due'] = 0.00;
                $updates['paid_at'] = now();
            } elseif ($newStatus === Invoice::STATUS_CANCELLED) {
                $updates['cancelled_at'] = now();
            } elseif ($newStatus === Invoice::STATUS_SENT) {
                $updates['sent_at'] = $invoice->sent_at ?? now();
            } elseif ($newStatus === Invoice::STATUS_VIEWED) {
                $updates['viewed_at'] = $invoice->viewed_at ?? now();
            }

            $invoice->update($updates);

            if ($newStatus === Invoice::STATUS_CANCELLED) {
                $this->invoiceAccounting->handleCancellation($invoice->fresh(), Auth::user());
            } elseif ($newStatus === Invoice::STATUS_PAID) {
                $this->invoiceAccounting->syncAllPayments($invoice->fresh(), Auth::user());
            } elseif (in_array($newStatus, [Invoice::STATUS_SENT, Invoice::STATUS_VIEWED, Invoice::STATUS_OVERDUE], true)) {
                $this->invoiceAccounting->ensureInvoiceAccrued($invoice->fresh(), Auth::user());
            }
        });

        return back()->with('status', "Invoice {$invoice->invoice_number} marked as {$newStatus}.");
    }

    public function recordRefund(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'refund_date' => ['required', 'date'],
            'bank_cash_account_id' => ['nullable', 'integer', 'exists:bank_cash_accounts,id'],
            'payment_method' => ['required', 'string', 'max:40'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            $refund = $this->invoiceAccounting->recordRefund($invoice, $validated, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Refund {$refund->refund_number} recorded against {$invoice->invoice_number}.");
    }

    public function download(Request $request, Invoice $invoice): Response
    {
        $invoice->load('items', 'payments', 'creator');

        $html = view('admin.invoices.print', [
            'invoice' => $invoice,
            'company' => $this->companyDetails(),
            'isDownload' => $request->boolean('download'),
        ])->render();

        $headers = ['Content-Type' => 'text/html; charset=UTF-8'];
        if ($request->boolean('download')) {
            $filename = preg_replace('/[^A-Za-z0-9\-_]/', '-', $invoice->invoice_number).'.html';
            $headers['Content-Disposition'] = 'attachment; filename="'.$filename.'"';
        }

        return response($html, 200, $headers);
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $number = $invoice->invoice_number;
        $invoice->delete();

        return redirect()
            ->route('admin.invoices')
            ->with('status', "Invoice {$number} deleted.");
    }

    private function syncInvoicePayments(Invoice $invoice): void
    {
        $invoice->refresh();
        $paymentsSum = (float) $invoice->payments()->sum('amount');
        $paidAmount = round(min((float) $invoice->total_amount, (float) $invoice->advance_received + $paymentsSum), 2);
        $balanceDue = round(max(0.0, (float) $invoice->total_amount - $paidAmount), 2);

        $updates = [
            'paid_amount' => $paidAmount,
            'balance_due' => $balanceDue,
        ];

        if ((float) $invoice->total_amount > 0 && $balanceDue <= 0) {
            $updates['status'] = Invoice::STATUS_PAID;
            $updates['paid_at'] = $invoice->paid_at ?? now();
        } elseif ($invoice->status === Invoice::STATUS_PAID && $balanceDue > 0) {
            $updates['status'] = $invoice->due_date && $invoice->due_date->isPast()
                ? Invoice::STATUS_OVERDUE
                : Invoice::STATUS_SENT;
            $updates['paid_at'] = null;
        }

        $invoice->update($updates);
    }

    private function validateInvoice(Request $request, ?Invoice $invoice = null): array
    {
        return $request->validate([
            'invoice_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('invoices', 'invoice_number')->ignore($invoice?->id),
            ],
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'customer_country' => ['nullable', 'string', 'max:100'],
            'customer_gst_number' => ['nullable', 'string', 'max:50'],
            'gst_registered' => ['nullable', 'boolean'],
            'customer_address' => ['nullable', 'string', 'max:1000'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'currency' => ['nullable', Rule::in(['INR', 'USD', 'EUR', 'GBP'])],
            'status' => ['required', Rule::in(Invoice::STATUSES)],
            'gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tds_required' => ['nullable', 'boolean'],
            'tds_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'advance_received' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_mode' => ['nullable', Rule::in(InvoicePayment::METHODS)],
            'show_account_details' => ['nullable', 'boolean'],
            'account_details' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'terms' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.service_type' => ['nullable', Rule::in(InvoiceItem::SERVICE_TYPES)],
            'items.*.sac_code' => ['nullable', 'string', 'max:40'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payments' => ['nullable', 'array'],
            'payments.*.payment_date' => ['nullable', 'date'],
            'payments.*.payment_method' => ['nullable', Rule::in(InvoicePayment::METHODS)],
            'payments.*.reference_number' => ['nullable', 'string', 'max:100'],
            'payments.*.amount' => ['nullable', 'numeric', 'min:0'],
            'payments.*.notes' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function computeTotals(Request $request, array $validated): array
    {
        $subtotal = 0.0;
        $itemTaxAmount = 0.0;
        $normalizedItems = [];

        foreach ($validated['items'] as $item) {
            $qty = round((float) $item['quantity'], 2);
            $unitPrice = round((float) $item['unit_price'], 2);
            $taxRate = round((float) ($item['tax_rate'] ?? 0), 2);
            $lineSubtotal = round($qty * $unitPrice, 2);
            $lineTax = round(($lineSubtotal * $taxRate) / 100, 2);
            $lineTotal = round($lineSubtotal + $lineTax, 2);

            $subtotal += $lineSubtotal;
            $itemTaxAmount += $lineTax;

            $normalizedItems[] = [
                'description' => trim((string) $item['description']),
                'service_type' => $item['service_type'] ?? 'Service',
                'sac_code' => isset($item['sac_code']) && trim((string) $item['sac_code']) !== '' ? trim((string) $item['sac_code']) : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'tax_rate' => $taxRate,
                'tax_amount' => $lineTax,
                'line_total' => $lineTotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $discountRate = round(max(0.0, (float) ($validated['discount_rate'] ?? 0)), 2);

        if ($request->has('discount_rate') && $discountRate > 0) {
            $discountAmount = round(($subtotal * $discountRate) / 100, 2);
        } else {
            $discountAmount = round(max(0.0, (float) ($validated['discount_amount'] ?? 0)), 2);
        }

        $taxableAmount = round(max(0.0, $subtotal - $discountAmount), 2);
        $gstRegistered = $request->has('gst_registered') ? (bool) $validated['gst_registered'] : true;

        if ($request->has('gst_rate')) {
            $gstRate = $gstRegistered ? round(max(0.0, (float) ($validated['gst_rate'] ?? 0)), 2) : 0.0;
            $taxAmount = round(($taxableAmount * $gstRate) / 100, 2);
        } else {
            $gstRate = 0.0;
            $taxAmount = round($itemTaxAmount, 2);
        }

        $tdsRequired = (bool) ($validated['tds_required'] ?? false);
        $tdsRate = round(max(0.0, (float) ($validated['tds_rate'] ?? 10)), 2);
        $tdsAmount = $tdsRequired ? round(($taxableAmount * $tdsRate) / 100, 2) : 0.0;

        $totalAmount = round(max(0.0, $taxableAmount + $taxAmount - $tdsAmount), 2);

        $normalizedPayments = [];
        $paymentsSum = 0.0;
        foreach (($validated['payments'] ?? []) as $payment) {
            $amount = round((float) ($payment['amount'] ?? 0), 2);
            if ($amount <= 0) {
                continue;
            }
            $paymentsSum += $amount;
            $normalizedPayments[] = [
                'payment_date' => $payment['payment_date'] ?: ($validated['invoice_date'] ?? now()->toDateString()),
                'payment_method' => $payment['payment_method'] ?: 'UPI',
                'reference_number' => isset($payment['reference_number']) && trim((string) $payment['reference_number']) !== ''
                    ? trim((string) $payment['reference_number'])
                    : null,
                'amount' => $amount,
                'notes' => isset($payment['notes']) && trim((string) $payment['notes']) !== ''
                    ? trim((string) $payment['notes'])
                    : null,
            ];
        }

        $advanceReceived = round(max(0.0, (float) ($validated['advance_received'] ?? 0)), 2);
        $status = $validated['status'];

        if ($status === Invoice::STATUS_PAID) {
            $paidAmount = $totalAmount;
        } elseif ($request->has('advance_received') || $request->has('payments') || $request->has('payments_submitted')) {
            $paidAmount = round(min($totalAmount, $advanceReceived + $paymentsSum), 2);
        } else {
            $paidAmount = round(min($totalAmount, max(0.0, (float) ($validated['paid_amount'] ?? 0))), 2);
        }

        $balanceDue = round(max(0.0, $totalAmount - $paidAmount), 2);

        if ($totalAmount > 0 && $balanceDue <= 0 && $status !== Invoice::STATUS_CANCELLED) {
            $status = Invoice::STATUS_PAID;
        }

        return [
            'items' => $normalizedItems,
            'payments' => $normalizedPayments,
            'subtotal' => $subtotal,
            'gst_rate' => $gstRate,
            'tax_amount' => $taxAmount,
            'discount_rate' => $discountRate,
            'discount_amount' => $discountAmount,
            'tds_required' => $tdsRequired,
            'tds_rate' => $tdsRate,
            'tds_amount' => $tdsAmount,
            'total_amount' => $totalAmount,
            'advance_received' => $advanceReceived,
            'paid_amount' => $paidAmount,
            'balance_due' => $balanceDue,
            'status' => $status,
        ];
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function customerSuggestions(): array
    {
        $suggestions = collect();

        if (Schema::hasTable('invoices')) {
            Invoice::query()
                ->select('customer_name', 'customer_email', 'customer_phone', 'customer_gst_number')
                ->latest('id')
                ->limit(50)
                ->get()
                ->each(function (Invoice $inv) use ($suggestions): void {
                    $suggestions->push([
                        'name' => $inv->customer_name,
                        'email' => $inv->customer_email,
                        'phone' => $inv->customer_phone,
                        'gstin' => $inv->customer_gst_number,
                    ]);
                });
        }

        if (Schema::hasTable('business_customers')) {
            BusinessCustomer::query()
                ->select('name', 'email', 'phone')
                ->limit(50)
                ->get()
                ->each(function (BusinessCustomer $customer) use ($suggestions): void {
                    $suggestions->push([
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'phone' => $customer->phone,
                        'gstin' => null,
                    ]);
                });
        }

        if (Schema::hasTable('leads')) {
            Lead::query()
                ->select('name', 'email', 'phone')
                ->latest()
                ->limit(50)
                ->get()
                ->each(function (Lead $lead) use ($suggestions): void {
                    $suggestions->push([
                        'name' => $lead->name,
                        'email' => $lead->email,
                        'phone' => $lead->phone,
                        'gstin' => null,
                    ]);
                });
        }

        return $suggestions
            ->unique(fn (array $c): string => strtolower((string) $c['name']))
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    private function companyDetails(): array
    {
        $defaults = [
            'name' => 'RS ORANGE TECH PRIVATE LIMITED',
            'email' => 'info@rsorangetech.com',
            'phone' => '+91 73035 36474',
            'address' => "B-125, Sector 63,\nNoida, Gautam Buddha Nagar,\nUttar Pradesh - 201301, India.",
            'cin' => (string) config('site.international.cin', 'U62012UP2025PTC222598'),
            'gstin' => null,
            'pan' => null,
        ];

        if (! Schema::hasTable('site_settings')) {
            return $defaults;
        }

        $settings = SiteSetting::query()
            ->where('status', 'active')
            ->whereIn('key', ['site_name', 'contact_email', 'phone', 'office_address', 'company_cin', 'company_gstin', 'company_pan'])
            ->pluck('value', 'key');

        $rawAddress = $settings['office_address'] ?? $defaults['address'];
        $cleanAddress = trim((string) preg_replace('/<br\s*\/?>/i', "\n", (string) $rawAddress));

        return [
            'name' => ($settings['site_name'] ?? '') !== '' ? $settings['site_name'] : $defaults['name'],
            'email' => ($settings['contact_email'] ?? '') !== '' ? $settings['contact_email'] : $defaults['email'],
            'phone' => ($settings['phone'] ?? '') !== '' ? $settings['phone'] : $defaults['phone'],
            'address' => $cleanAddress !== '' ? $cleanAddress : $defaults['address'],
            'cin' => ($settings['company_cin'] ?? '') !== '' ? $settings['company_cin'] : $defaults['cin'],
            'gstin' => ($settings['company_gstin'] ?? '') !== '' ? $settings['company_gstin'] : $defaults['gstin'],
            'pan' => ($settings['company_pan'] ?? '') !== '' ? $settings['company_pan'] : $defaults['pan'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array<string, mixed>>  $payments
     */
    private function resolveShowAccountDetails(Request $request, array $validated, array $payments): bool
    {
        $paymentMode = $validated['payment_mode'] ?? 'Account Transfer';
        if (in_array($paymentMode, ['Account Transfer', 'Bank Transfer'], true)) {
            return true;
        }

        foreach ($payments as $payment) {
            if (in_array($payment['payment_method'] ?? '', ['Account Transfer', 'Bank Transfer'], true)) {
                return true;
            }
        }

        return $request->boolean('show_account_details');
    }
}
