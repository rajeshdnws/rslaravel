<?php

namespace App\Services\Payroll;

use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Employee;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Payroll\PayrollAdjustment;
use App\Models\Payroll\PayrollConfiguration;
use App\Models\Payroll\SalaryAdvance;
use App\Models\Payroll\SalaryStructure;
use Carbon\Carbon;
use InvalidArgumentException;

class SalaryCalculationService
{
    public function resolveStructureForPeriod(Employee $employee, Carbon $periodStart, Carbon $periodEnd): ?SalaryStructure
    {
        return SalaryStructure::query()
            ->where('employee_id', $employee->id)
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->where(function ($query) use ($periodStart): void {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
            })
            ->orderByDesc('effective_from')
            ->orderByDesc('revision_number')
            ->orderByDesc('id')
            ->first()
            ?? $employee->currentSalaryStructure;
    }

    /**
     * Compute traceable monthly salary breakdown for a single employee.
     *
     * @return array<string, mixed>
     */
    public function calculateForEmployeePeriod(Employee $employee, int $year, int $month): array
    {
        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $periodEnd = $periodStart->copy()->endOfMonth();
        $calendarDays = (float) $periodStart->daysInMonth;

        $structure = $this->resolveStructureForPeriod($employee, $periodStart, $periodEnd);
        if (! $structure) {
            throw new InvalidArgumentException("Employee {$employee->employee_code} has no active salary structure for {$periodStart->format('F Y')}.");
        }

        $payrollConfig = PayrollConfiguration::current();
        $hrConfig = HrConfiguration::current();

        $attendance = $this->analyzeAttendanceAndLeave($employee, $periodStart, $periodEnd, $hrConfig, $payrollConfig);

        $scheduledBasic = (float) $structure->basic_salary;
        $scheduledHra = (float) $structure->hra;
        $scheduledAllowances = $structure->totalAllowances();
        $scheduledGross = round($scheduledBasic + $scheduledHra + $scheduledAllowances, 2);

        $basisDays = max(1.0, (float) $attendance['basis_days']);
        $payableDays = max(0.0, min($basisDays, (float) $attendance['payable_days']));
        $prorationFactor = $payableDays / $basisDays;

        $earnedBasic = round($scheduledBasic * $prorationFactor, 2);
        $earnedHra = round($scheduledHra * $prorationFactor, 2);
        $earnedAllowances = round($scheduledAllowances * $prorationFactor, 2);
        $earnedFixedGross = round($earnedBasic + $earnedHra + $earnedAllowances, 2);
        $lopDeduction = round(max(0.0, $scheduledGross - $earnedFixedGross), 2);

        // Monthly Adjustments (Bonuses, Incentives, Taxable Allowances, Ad-hoc Deductions)
        $adjustments = PayrollAdjustment::query()
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->where('month', $month)
            ->where('status', 'pending')
            ->get();

        $bonusAmount = round((float) $adjustments->where('adjustment_type', 'earning')->where('category', 'bonus')->sum('amount'), 2);
        $incentiveAmount = round((float) $adjustments->where('adjustment_type', 'earning')->where('category', 'incentive')->sum('amount'), 2);
        $otherEarnings = round((float) $adjustments->where('adjustment_type', 'earning')->whereNotIn('category', ['bonus', 'incentive'])->sum('amount'), 2);
        $adjustmentDeductions = round((float) $adjustments->where('adjustment_type', 'deduction')->sum('amount'), 2);
        $taxableAdjustments = round((float) $adjustments->where('adjustment_type', 'earning')->where('is_taxable', true)->sum('amount'), 2);

        $grossEarnings = round($earnedFixedGross + $bonusAmount + $incentiveAmount + $otherEarnings, 2);

        // Fixed Deductions from Salary Structure + Ad-hoc Adjustment Deductions
        $structureFixedDeductions = $structure->totalCustomDeductions();
        $otherDeductions = round($structureFixedDeductions + $adjustmentDeductions, 2);

        // Salary Advance Recovery (planned installments; committed only upon payroll Approval)
        $advances = SalaryAdvance::query()
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'recovering'])
            ->where('remaining_amount', '>', 0)
            ->orderBy('issued_date')
            ->get();

        $advanceDeduction = 0.0;
        $plannedRepayments = [];
        foreach ($advances as $advance) {
            if (! $advance->isRecoverableForPeriod($year, $month)) {
                continue;
            }
            $installment = round(min((float) $advance->monthly_installment, (float) $advance->remaining_amount), 2);
            if ($installment > 0) {
                $advanceDeduction = round($advanceDeduction + $installment, 2);
                $plannedRepayments[] = [
                    'salary_advance_id' => $advance->id,
                    'advance_number' => $advance->advance_number,
                    'amount' => $installment,
                    'remaining_before' => (float) $advance->remaining_amount,
                ];
            }
        }

        // Configurable Indian Statutory Deductions (zero hardcoded statutory rates)
        $statutory = $this->calculateStatutoryDeductions(
            config: $payrollConfig,
            structure: $structure,
            earnedBasic: $earnedBasic,
            grossEarnings: $grossEarnings,
            taxableOneTimeEarnings: $taxableAdjustments
        );

        $totalStatutoryEmployee = round(
            $statutory['pf_employee']
            + $statutory['esi_employee']
            + $statutory['professional_tax']
            + $statutory['tds_amount']
            + $statutory['lwf_employee'],
            2
        );

        $totalDeductions = round($totalStatutoryEmployee + $advanceDeduction + $otherDeductions, 2);
        $netSalary = round(max(0.0, $grossEarnings - $totalDeductions), 2);

        return [
            'salary_structure_id' => $structure->id,
            'calendar_days' => $calendarDays,
            'payable_days' => round($payableDays, 1),
            'present_days' => round((float) $attendance['present_days'], 1),
            'paid_leave_days' => round((float) $attendance['paid_leave_days'], 1),
            'unpaid_leave_days' => round((float) $attendance['unpaid_leave_days'], 1),
            'absent_days' => round((float) $attendance['absent_days'], 1),
            'half_days' => round((float) $attendance['half_days'], 1),
            'holiday_days' => round((float) $attendance['holiday_days'], 1),
            'weekly_off_days' => round((float) $attendance['weekly_off_days'], 1),
            'lop_days' => round((float) $attendance['lop_days'], 1),
            'basic_salary' => $earnedBasic,
            'hra' => $earnedHra,
            'allowances_total' => $earnedAllowances,
            'bonus_amount' => $bonusAmount,
            'incentive_amount' => $incentiveAmount,
            'other_earnings' => $otherEarnings,
            'lop_deduction' => $lopDeduction,
            'gross_earnings' => $grossEarnings,
            'pf_employee' => $statutory['pf_employee'],
            'pf_employer' => $statutory['pf_employer'],
            'esi_employee' => $statutory['esi_employee'],
            'esi_employer' => $statutory['esi_employer'],
            'professional_tax' => $statutory['professional_tax'],
            'tds_amount' => $statutory['tds_amount'],
            'lwf_employee' => $statutory['lwf_employee'],
            'lwf_employer' => $statutory['lwf_employer'],
            'advance_deduction' => $advanceDeduction,
            'other_deductions' => $otherDeductions,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'salary_structure_snapshot' => [
                'id' => $structure->id,
                'revision_number' => $structure->revision_number,
                'structure_name' => $structure->structure_name,
                'effective_from' => $structure->effective_from->toDateString(),
                'scheduled_basic' => $scheduledBasic,
                'scheduled_hra' => $scheduledHra,
                'conveyance_allowance' => (float) $structure->conveyance_allowance,
                'medical_allowance' => (float) $structure->medical_allowance,
                'special_allowance' => (float) $structure->special_allowance,
                'custom_allowances' => $structure->custom_allowances ?? [],
                'custom_deductions' => $structure->custom_deductions ?? [],
                'scheduled_gross' => $scheduledGross,
            ],
            'attendance_summary' => $attendance,
            'statutory_breakdown' => $statutory['trace'],
            'calculation_trace' => [
                'proration_basis' => $payrollConfig->proration_basis,
                'basis_days' => $basisDays,
                'active_days' => (float) $attendance['active_days'],
                'payable_days' => round($payableDays, 1),
                'proration_factor' => round($prorationFactor, 6),
                'daily_rate' => round($scheduledGross / $basisDays, 2),
                'scheduled_gross' => $scheduledGross,
                'earned_fixed_gross' => $earnedFixedGross,
                'lop_deduction' => $lopDeduction,
                'adjustments' => $adjustments->map(fn (PayrollAdjustment $a): array => [
                    'id' => $a->id,
                    'type' => $a->adjustment_type,
                    'category' => $a->category,
                    'title' => $a->title,
                    'amount' => (float) $a->amount,
                ])->values()->all(),
                'planned_repayments' => $plannedRepayments,
                'net_formula' => "{$grossEarnings} (Gross) - {$totalDeductions} (Total Deductions) = {$netSalary}",
            ],
            'planned_repayments' => $plannedRepayments,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function analyzeAttendanceAndLeave(
        Employee $employee,
        Carbon $periodStart,
        Carbon $periodEnd,
        HrConfiguration $hrConfig,
        PayrollConfiguration $payrollConfig
    ): array {
        $joiningDate = $employee->joining_date?->copy()->startOfDay() ?? $periodStart->copy();
        $activeStart = $joiningDate->gt($periodStart) ? $joiningDate->copy() : $periodStart->copy();

        $activeEnd = $periodEnd->copy();
        if (in_array($employee->employment_status, ['resigned', 'terminated'], true)) {
            $exitResignation = $employee->resignations()
                ->where('status', 'exit_completed')
                ->whereNotNull('last_working_day')
                ->latest('last_working_day')
                ->first();

            if ($exitResignation && $exitResignation->last_working_day->lt($activeEnd)) {
                $activeEnd = $exitResignation->last_working_day->copy()->startOfDay();
            }
        }

        $records = AttendanceRecord::query()
            ->where('employee_id', $employee->id)
            ->whereDate('attendance_date', '>=', $periodStart->toDateString())
            ->whereDate('attendance_date', '<=', $periodEnd->toDateString())
            ->get()
            ->keyBy(fn (AttendanceRecord $r): string => $r->attendance_date->toDateString());

        $approvedLeaves = LeaveApplication::query()
            ->with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $periodEnd->toDateString())
            ->whereDate('end_date', '>=', $periodStart->toDateString())
            ->get();

        $present = 0.0;
        $paidLeave = 0.0;
        $unpaidLeave = 0.0;
        $absent = 0.0;
        $halfDays = 0.0;
        $uncoveredHalfDays = 0.0;
        $holidays = 0.0;
        $weeklyOffs = 0.0;
        $wfh = 0.0;
        $activeDays = 0.0;
        $workingDaysInMonth = 0.0;
        $workingDaysActive = 0.0;

        for ($day = $periodStart->copy(); $day->lte($periodEnd); $day->addDay()) {
            $isHoliday = Holiday::isHolidayDate($day);
            $isWeeklyOff = $hrConfig->isWeeklyOff($day);
            if (! $isHoliday && ! $isWeeklyOff) {
                $workingDaysInMonth += 1.0;
            }

            if ($day->lt($activeStart) || $day->gt($activeEnd)) {
                continue;
            }

            $activeDays += 1.0;
            if (! $isHoliday && ! $isWeeklyOff) {
                $workingDaysActive += 1.0;
            }

            $dateKey = $day->toDateString();
            $rec = $records->get($dateKey);
            $leaveForDay = $approvedLeaves->first(
                fn (LeaveApplication $app): bool => $day->gte($app->start_date->copy()->startOfDay())
                    && $day->lte($app->end_date->copy()->startOfDay())
            );

            if ($rec) {
                if ($rec->work_mode === 'wfh' && in_array($rec->status, ['present', 'late', 'half_day'], true)) {
                    $wfh += 1.0;
                }

                if (in_array($rec->status, ['present', 'late'], true)) {
                    $present += 1.0;
                } elseif ($rec->status === 'half_day') {
                    $halfDays += 1.0;
                    $present += 0.5;
                    if ($leaveForDay && $leaveForDay->leaveType?->is_paid) {
                        $paidLeave += 0.5;
                    } elseif ($leaveForDay && ! $leaveForDay->leaveType?->is_paid) {
                        $unpaidLeave += 0.5;
                    } else {
                        $uncoveredHalfDays += 0.5;
                    }
                } elseif ($rec->status === 'on_leave') {
                    if ($leaveForDay && ! $leaveForDay->leaveType?->is_paid) {
                        $unpaidLeave += 1.0;
                    } else {
                        $paidLeave += 1.0;
                    }
                } elseif ($rec->status === 'absent') {
                    $absent += 1.0;
                } elseif ($rec->status === 'holiday') {
                    $holidays += 1.0;
                } elseif ($rec->status === 'weekly_off') {
                    $weeklyOffs += 1.0;
                }
            } elseif ($leaveForDay) {
                $isPaid = (bool) ($leaveForDay->leaveType?->is_paid ?? true);
                if ($leaveForDay->is_half_day) {
                    if ($isPaid) {
                        $paidLeave += 0.5;
                    } else {
                        $unpaidLeave += 0.5;
                    }
                    $present += 0.5;
                } else {
                    if ($isPaid) {
                        $paidLeave += 1.0;
                    } else {
                        $unpaidLeave += 1.0;
                    }
                }
            } elseif ($isHoliday) {
                $holidays += 1.0;
            } elseif ($isWeeklyOff) {
                $weeklyOffs += 1.0;
            } elseif ($day->lt(today())) {
                $absent += 1.0;
            }
        }

        $lopDays = round($unpaidLeave + $absent + $uncoveredHalfDays, 1);

        $calendarDays = (float) $periodStart->daysInMonth;
        $basisDays = $payrollConfig->proration_basis === 'working_days'
            ? max(1.0, $workingDaysInMonth)
            : $calendarDays;

        $activeBasisDays = $payrollConfig->proration_basis === 'working_days'
            ? $workingDaysActive
            : $activeDays;

        $payableDays = max(0.0, round($activeBasisDays - $lopDays, 1));

        return [
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'active_start' => $activeStart->toDateString(),
            'active_end' => $activeEnd->toDateString(),
            'calendar_days' => $calendarDays,
            'working_days_in_month' => $workingDaysInMonth,
            'basis_days' => $basisDays,
            'active_days' => $activeBasisDays,
            'payable_days' => $payableDays,
            'present_days' => $present,
            'paid_leave_days' => $paidLeave,
            'unpaid_leave_days' => $unpaidLeave,
            'absent_days' => $absent,
            'half_days' => $halfDays,
            'uncovered_half_days' => $uncoveredHalfDays,
            'holiday_days' => $holidays,
            'weekly_off_days' => $weeklyOffs,
            'wfh_days' => $wfh,
            'lop_days' => $lopDays,
        ];
    }

    /**
     * Evaluate Indian statutory deductions strictly from PayrollConfiguration records.
     *
     * @return array<string, mixed>
     */
    public function calculateStatutoryDeductions(
        PayrollConfiguration $config,
        SalaryStructure $structure,
        float $earnedBasic,
        float $grossEarnings,
        float $taxableOneTimeEarnings = 0.0
    ): array {
        $pfEmployee = 0.0;
        $pfEmployer = 0.0;
        $pfWage = 0.0;

        if ($config->pf_enabled && $structure->pf_applicable && $earnedBasic > 0) {
            $ceiling = (float) $config->pf_wage_ceiling;
            $pfWage = ($config->pf_cap_at_ceiling && $ceiling > 0)
                ? min($earnedBasic, $ceiling)
                : $earnedBasic;

            $pfEmployee = round($pfWage * ((float) $config->pf_employee_rate / 100), 2);
            $pfEmployer = round($pfWage * ((float) $config->pf_employer_rate / 100), 2);
        }

        $esiEmployee = 0.0;
        $esiEmployer = 0.0;
        $esiCeiling = (float) $config->esi_gross_ceiling;
        $esiEligible = $config->esi_enabled
            && $structure->esi_applicable
            && $grossEarnings > 0
            && ($esiCeiling <= 0 || $grossEarnings <= $esiCeiling);

        if ($esiEligible) {
            $esiEmployee = round($grossEarnings * ((float) $config->esi_employee_rate / 100), 2);
            $esiEmployer = round($grossEarnings * ((float) $config->esi_employer_rate / 100), 2);
        }

        $professionalTax = 0.0;
        if ($config->pt_enabled && $structure->pt_applicable && $grossEarnings > 0) {
            foreach ($config->pt_slabs ?? [] as $slab) {
                $min = (float) ($slab['min_gross'] ?? 0);
                $max = isset($slab['max_gross']) && $slab['max_gross'] !== null && $slab['max_gross'] !== ''
                    ? (float) $slab['max_gross']
                    : null;

                if ($grossEarnings >= $min && ($max === null || $grossEarnings <= $max)) {
                    $professionalTax = round((float) ($slab['tax_amount'] ?? 0), 2);
                    break;
                }
            }
        }

        $tdsAmount = 0.0;
        $tdsTrace = ['mode' => 'disabled', 'annual_taxable' => 0.0, 'annual_tax' => 0.0];
        if ($config->tds_enabled && $structure->tds_applicable && $grossEarnings > 0) {
            if ($structure->tds_override_monthly !== null) {
                $tdsAmount = round((float) $structure->tds_override_monthly, 2);
                $tdsTrace = ['mode' => 'employee_override', 'monthly_tds' => $tdsAmount];
            } else {
                $recurringMonthlyGross = max(0.0, $grossEarnings - $taxableOneTimeEarnings);
                $projectedAnnualIncome = round(($recurringMonthlyGross * 12) + $taxableOneTimeEarnings, 2);
                $stdDeduction = (float) $config->tds_standard_deduction;
                $taxableAnnual = max(0.0, round($projectedAnnualIncome - $stdDeduction, 2));

                $baseAnnualTax = 0.0;
                foreach ($config->tds_slabs ?? [] as $slab) {
                    $slabMin = (float) ($slab['min_annual'] ?? 0);
                    $slabMax = isset($slab['max_annual']) && $slab['max_annual'] !== null && $slab['max_annual'] !== ''
                        ? (float) $slab['max_annual']
                        : null;
                    $rate = (float) ($slab['rate_percent'] ?? 0);

                    if ($taxableAnnual <= $slabMin) {
                        continue;
                    }

                    $taxableInBand = $slabMax === null
                        ? ($taxableAnnual - $slabMin)
                        : (min($taxableAnnual, $slabMax) - $slabMin);

                    if ($taxableInBand > 0 && $rate > 0) {
                        $baseAnnualTax += $taxableInBand * ($rate / 100);
                    }
                }

                $cessMultiplier = 1 + ((float) $config->tds_cess_rate / 100);
                $annualTaxWithCess = round($baseAnnualTax * $cessMultiplier, 2);
                $tdsAmount = round($annualTaxWithCess / 12, 2);

                $tdsTrace = [
                    'mode' => 'configured_slabs',
                    'projected_annual_income' => $projectedAnnualIncome,
                    'standard_deduction' => $stdDeduction,
                    'taxable_annual_income' => $taxableAnnual,
                    'base_annual_tax' => round($baseAnnualTax, 2),
                    'cess_rate' => (float) $config->tds_cess_rate,
                    'annual_tax_with_cess' => $annualTaxWithCess,
                    'monthly_tds' => $tdsAmount,
                ];
            }
        }

        $lwfEmployee = 0.0;
        $lwfEmployer = 0.0;
        if ($config->lwf_enabled && $grossEarnings > 0) {
            $lwfEmployee = round((float) $config->lwf_employee_amount, 2);
            $lwfEmployer = round((float) $config->lwf_employer_amount, 2);
        }

        return [
            'pf_employee' => $pfEmployee,
            'pf_employer' => $pfEmployer,
            'esi_employee' => $esiEmployee,
            'esi_employer' => $esiEmployer,
            'professional_tax' => $professionalTax,
            'tds_amount' => $tdsAmount,
            'lwf_employee' => $lwfEmployee,
            'lwf_employer' => $lwfEmployer,
            'trace' => [
                'pf' => [
                    'enabled' => $config->pf_enabled && $structure->pf_applicable,
                    'wage_used' => $pfWage,
                    'employee_rate' => (float) $config->pf_employee_rate,
                    'employer_rate' => (float) $config->pf_employer_rate,
                    'employee_amount' => $pfEmployee,
                    'employer_amount' => $pfEmployer,
                ],
                'esi' => [
                    'enabled' => $esiEligible,
                    'gross_ceiling' => $esiCeiling,
                    'employee_rate' => (float) $config->esi_employee_rate,
                    'employer_rate' => (float) $config->esi_employer_rate,
                    'employee_amount' => $esiEmployee,
                    'employer_amount' => $esiEmployer,
                ],
                'pt' => [
                    'enabled' => $config->pt_enabled && $structure->pt_applicable,
                    'state' => $config->company_state,
                    'amount' => $professionalTax,
                ],
                'tds' => $tdsTrace,
                'lwf' => [
                    'enabled' => $config->lwf_enabled,
                    'employee_amount' => $lwfEmployee,
                    'employer_amount' => $lwfEmployer,
                ],
            ],
        ];
    }
}
