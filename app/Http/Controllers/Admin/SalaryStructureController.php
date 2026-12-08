<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Employee;
use App\Models\Payroll\SalaryStructure;
use App\Services\Payroll\SalaryStructureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class SalaryStructureController extends Controller
{
    public function __construct(protected SalaryStructureService $structureService) {}

    public function index(Request $request): View
    {
        $employees = Employee::with(['department', 'designation', 'currentSalaryStructure'])
            ->whereNotIn('employment_status', ['terminated'])
            ->orderBy('first_name')
            ->get();

        $selectedEmployeeId = $request->integer('employee_id') ?: null;
        $historyQuery = SalaryStructure::query()
            ->with(['employee.department', 'creator'])
            ->orderByDesc('is_current')
            ->orderByDesc('effective_from')
            ->orderByDesc('revision_number');

        if ($selectedEmployeeId) {
            $historyQuery->where('employee_id', $selectedEmployeeId);
        }

        return view('admin.payroll.structures', [
            'employees' => $employees,
            'selectedEmployeeId' => $selectedEmployeeId,
            'structures' => $historyQuery->paginate(20)->withQueryString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'structure_name' => ['nullable', 'string', 'max:120'],
            'effective_from' => ['required', 'date'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'hra' => ['required', 'numeric', 'min:0'],
            'conveyance_allowance' => ['nullable', 'numeric', 'min:0'],
            'medical_allowance' => ['nullable', 'numeric', 'min:0'],
            'special_allowance' => ['nullable', 'numeric', 'min:0'],
            'custom_allowance_names' => ['nullable', 'array'],
            'custom_allowance_names.*' => ['nullable', 'string', 'max:80'],
            'custom_allowance_amounts' => ['nullable', 'array'],
            'custom_allowance_amounts.*' => ['nullable', 'numeric', 'min:0'],
            'custom_deduction_names' => ['nullable', 'array'],
            'custom_deduction_names.*' => ['nullable', 'string', 'max:80'],
            'custom_deduction_amounts' => ['nullable', 'array'],
            'custom_deduction_amounts.*' => ['nullable', 'numeric', 'min:0'],
            'pf_applicable' => ['nullable', 'boolean'],
            'esi_applicable' => ['nullable', 'boolean'],
            'pt_applicable' => ['nullable', 'boolean'],
            'tds_applicable' => ['nullable', 'boolean'],
            'tds_override_monthly' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customAllowances = $this->pairComponentArrays(
            $validated['custom_allowance_names'] ?? [],
            $validated['custom_allowance_amounts'] ?? []
        );
        $customDeductions = $this->pairComponentArrays(
            $validated['custom_deduction_names'] ?? [],
            $validated['custom_deduction_amounts'] ?? []
        );

        $employee = Employee::findOrFail($validated['employee_id']);

        try {
            $structure = $this->structureService->createRevision($employee, [
                ...$validated,
                'custom_allowances' => $customAllowances,
                'custom_deductions' => $customDeductions,
                'pf_applicable' => $request->boolean('pf_applicable', true),
                'esi_applicable' => $request->boolean('esi_applicable', true),
                'pt_applicable' => $request->boolean('pt_applicable', true),
                'tds_applicable' => $request->boolean('tds_applicable', true),
            ], $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('admin.payroll.structures', ['employee_id' => $employee->id])
            ->with('status', "Salary structure rev #{$structure->revision_number} saved for {$employee->fullName()} (historical revisions preserved).");
    }

    /**
     * @param  array<int, mixed>  $names
     * @param  array<int, mixed>  $amounts
     * @return array<int, array{name: string, amount: float}>
     */
    private function pairComponentArrays(array $names, array $amounts): array
    {
        $rows = [];
        foreach ($names as $idx => $rawName) {
            $name = trim((string) $rawName);
            $amount = round((float) ($amounts[$idx] ?? 0), 2);
            if ($name !== '' && $amount > 0) {
                $rows[] = ['name' => $name, 'amount' => $amount];
            }
        }

        return $rows;
    }
}
