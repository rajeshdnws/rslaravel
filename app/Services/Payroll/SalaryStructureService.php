<?php

namespace App\Services\Payroll;

use App\Models\Hr\Employee;
use App\Models\Payroll\SalaryStructure;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SalaryStructureService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createRevision(Employee $employee, array $data, ?User $actor = null): SalaryStructure
    {
        $effectiveFrom = Carbon::parse($data['effective_from'])->startOfDay();

        $customAllowances = $this->normalizeComponents($data['custom_allowances'] ?? []);
        $customDeductions = $this->normalizeComponents($data['custom_deductions'] ?? []);

        $basic = round((float) ($data['basic_salary'] ?? 0), 2);
        $hra = round((float) ($data['hra'] ?? 0), 2);
        $conveyance = round((float) ($data['conveyance_allowance'] ?? 0), 2);
        $medical = round((float) ($data['medical_allowance'] ?? 0), 2);
        $special = round((float) ($data['special_allowance'] ?? 0), 2);

        $customAllowanceTotal = (float) collect($customAllowances)->sum('amount');
        $gross = round($basic + $hra + $conveyance + $medical + $special + $customAllowanceTotal, 2);

        if ($gross <= 0) {
            throw new InvalidArgumentException('Gross monthly salary must be greater than zero.');
        }

        return DB::transaction(function () use (
            $employee,
            $data,
            $actor,
            $effectiveFrom,
            $basic,
            $hra,
            $conveyance,
            $medical,
            $special,
            $customAllowances,
            $customDeductions,
            $gross
        ): SalaryStructure {
            $previousCurrent = SalaryStructure::where('employee_id', $employee->id)
                ->where('is_current', true)
                ->get();

            foreach ($previousCurrent as $prev) {
                $closingDate = $effectiveFrom->copy()->subDay();
                if ($closingDate->lt($prev->effective_from)) {
                    $closingDate = $prev->effective_from->copy();
                }

                $prev->update([
                    'is_current' => false,
                    'effective_to' => $closingDate->toDateString(),
                ]);
            }

            $nextRevision = ((int) SalaryStructure::where('employee_id', $employee->id)->max('revision_number')) + 1;

            $structure = SalaryStructure::create([
                'employee_id' => $employee->id,
                'revision_number' => $nextRevision,
                'structure_name' => $data['structure_name'] ?: "Revision #{$nextRevision}",
                'effective_from' => $effectiveFrom->toDateString(),
                'effective_to' => null,
                'is_current' => true,
                'basic_salary' => $basic,
                'hra' => $hra,
                'conveyance_allowance' => $conveyance,
                'medical_allowance' => $medical,
                'special_allowance' => $special,
                'custom_allowances' => $customAllowances,
                'custom_deductions' => $customDeductions,
                'gross_monthly_salary' => $gross,
                'pf_applicable' => (bool) ($data['pf_applicable'] ?? true),
                'esi_applicable' => (bool) ($data['esi_applicable'] ?? true),
                'pt_applicable' => (bool) ($data['pt_applicable'] ?? true),
                'tds_applicable' => (bool) ($data['tds_applicable'] ?? true),
                'tds_override_monthly' => isset($data['tds_override_monthly']) && $data['tds_override_monthly'] !== ''
                    ? round((float) $data['tds_override_monthly'], 2)
                    : null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor?->id,
            ]);

            $employee->update(['salary_monthly' => $gross]);

            AuditLogger::log(
                action: 'salary_structure_created',
                auditable: $structure,
                summary: "Created salary structure rev #{$nextRevision} for {$employee->employee_code} (Gross: {$gross})",
                newValues: [
                    'employee_id' => $employee->id,
                    'revision_number' => $nextRevision,
                    'effective_from' => $structure->effective_from->toDateString(),
                    'basic_salary' => $basic,
                    'hra' => $hra,
                    'gross_monthly_salary' => $gross,
                ]
            );

            return $structure;
        });
    }

    /**
     * @param  array<int, mixed>  $items
     * @return array<int, array{name: string, amount: float}>
     */
    private function normalizeComponents(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            $amount = round((float) ($item['amount'] ?? 0), 2);
            if ($name !== '' && $amount > 0) {
                $normalized[] = [
                    'name' => $name,
                    'amount' => $amount,
                ];
            }
        }

        return $normalized;
    }
}
