<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Services\Payroll\PayrollAccountingService;
use App\Services\Payroll\PayrollRunService;
use App\Services\Payroll\SimplePdfPayslipGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class PayrollController extends Controller
{
    public function __construct(
        protected PayrollRunService $runService,
        protected PayrollAccountingService $accountingService,
        protected SimplePdfPayslipGenerator $pdfGenerator
    ) {}

    public function index(Request $request): View
    {
        $year = $request->integer('year');
        $status = $request->string('status')->trim()->toString();

        $query = PayrollRun::query()
            ->with(['generator', 'reviewer', 'approver', 'payer', 'accountingEntry'])
            ->latest('year')
            ->latest('month')
            ->latest('id');

        if ($year) {
            $query->where('year', $year);
        }

        if ($status !== '' && array_key_exists($status, PayrollRun::STATUSES)) {
            $query->where('status', $status);
        }

        return view('admin.payroll.index', [
            'runs' => $query->paginate(15)->withQueryString(),
            'filterYear' => $year,
            'activeStatus' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'calculate_immediately' => ['nullable', 'boolean'],
        ]);

        $run = $this->runService->createRun(
            (int) $validated['year'],
            (int) $validated['month'],
            $request->user(),
            $validated['notes'] ?? null
        );

        if ($request->boolean('calculate_immediately')) {
            try {
                $this->runService->calculateRun($run, $request->user());

                return redirect()
                    ->route('admin.payroll.show', $run)
                    ->with('status', "Payroll run {$run->run_code} created and calculated.");
            } catch (InvalidArgumentException $e) {
                return redirect()
                    ->route('admin.payroll.show', $run)
                    ->with('alert', $e->getMessage());
            }
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "Draft payroll run {$run->run_code} created.");
    }

    public function show(PayrollRun $run): View
    {
        Gate::authorize('viewRun', $run);

        $run->load([
            'items.employee.department',
            'items.employee.designation',
            'items.payer',
            'generator',
            'reviewer',
            'approver',
            'payer',
            'accountingEntry.lines',
        ]);

        return view('admin.payroll.show', [
            'run' => $run,
        ]);
    }

    public function calculate(Request $request, PayrollRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        try {
            $this->runService->calculateRun($run, $request->user(), $validated['employee_ids'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "Payroll {$run->run_code} calculated cleanly.");
    }

    public function review(Request $request, PayrollRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->runService->markReviewed($run, $request->user(), $validated['review_notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "Payroll {$run->run_code} marked as Reviewed and sent for approval.");
    }

    public function approve(Request $request, PayrollRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->runService->approveRun($run, $request->user(), $validated['approval_notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "Payroll {$run->run_code} approved. Salaries remain unpaid until payment is explicitly recorded.");
    }

    public function recordPayment(Request $request, PayrollItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(PayrollItem::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'paid_amount' => ['nullable', 'numeric', 'gt:0'],
            'paid_at' => ['nullable', 'date'],
            'payment_notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->runService->recordItemPayment($item, $request->user(), $validated);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Payment recorded for {$item->employee?->fullName()} ({$item->payslip_number}).");
    }

    public function markBatchPaid(Request $request, PayrollRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(PayrollItem::PAYMENT_METHODS))],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable', 'date'],
            'payment_notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->runService->markAllPaid($run, $request->user(), $validated);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "All unpaid salaries in {$run->run_code} marked as Paid.");
    }

    public function postAccounting(Request $request, PayrollRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'posting_date' => ['nullable', 'date'],
        ]);

        try {
            $entry = $this->accountingService->postRun($run, $request->user(), $validated['posting_date'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return redirect()
            ->route('admin.payroll.show', $run)
            ->with('status', "Journal entry {$entry->entry_number} posted to Accounting.");
    }

    public function accounting(): View
    {
        return view('admin.payroll.accounting', [
            'entries' => PayrollAccountingEntry::with(['lines', 'poster'])->latest('id')->paginate(15),
        ]);
    }

    public function myPayslips(Request $request): View|RedirectResponse
    {
        $employee = $request->user()->employee;
        if (! $employee) {
            return redirect()
                ->route($request->routeIs('employee.*') ? 'employee.dashboard' : 'admin.dashboard')
                ->with('alert', 'No employee profile is linked to your account yet.');
        }

        $items = PayrollItem::query()
            ->with('payrollRun')
            ->where('employee_id', $employee->id)
            ->whereHas('payrollRun', fn ($q) => $q->whereIn('status', [PayrollRun::STATUS_APPROVED, PayrollRun::STATUS_PAID]))
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(12);

        return view('admin.payroll.my-payslips', [
            'employee' => $employee,
            'items' => $items,
        ]);
    }

    public function downloadPayslip(Request $request, PayrollItem $item): Response
    {
        Gate::authorize('viewPayslip', $item);

        if ($request->string('format')->toString() === 'html') {
            $item->loadMissing(['employee.department', 'employee.designation', 'payrollRun']);

            return response(
                view('admin.payroll.payslip-print', ['item' => $item])->render(),
                200,
                ['Content-Type' => 'text/html; charset=UTF-8']
            );
        }

        $pdf = $this->pdfGenerator->generate($item);
        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '-', $item->payslip_number).'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
