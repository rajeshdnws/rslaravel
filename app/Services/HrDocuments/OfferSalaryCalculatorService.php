<?php

namespace App\Services\HrDocuments;

use App\Models\Hr\Employee;
use App\Models\Payroll\PayrollConfiguration;
use App\Models\Payroll\SalaryStructure;
use App\Services\Payroll\SalaryCalculationService;
use Illuminate\Support\Facades\Schema;

class OfferSalaryCalculatorService
{
    public function __construct(protected SalaryCalculationService $payrollCalc) {}

    /**
     * Compute structured offer compensation (Gross, Employer Contributions / CTC, Deductions, Net Take-Home)
     * strictly using SalaryStructure + PayrollConfiguration statutory rules without inventing flat deductions.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public function calculate(?Employee $employee = null, array $overrides = []): array
    {
        $structure = $employee?->currentSalaryStructure;
        $payrollConfig = Schema::hasTable('payroll_configurations')
            ? PayrollConfiguration::current()
            : new PayrollConfiguration(['pf_enabled' => false, 'esi_enabled' => false, 'pt_enabled' => false, 'tds_enabled' => false]);

        $explicitAnnual = $this->parseMoney($overrides['annual_ctc'] ?? null);
        $explicitMonthlyCtc = $this->parseMoney($overrides['monthly_ctc'] ?? null);
        $explicitGross = $this->parseMoney($overrides['monthly_salary'] ?? ($overrides['salary'] ?? null));

        $basic = $this->parseMoney($overrides['basic_salary'] ?? null);
        $hra = $this->parseMoney($overrides['hra'] ?? null);
        $specialAllowance = $this->parseMoney($overrides['special_allowance'] ?? null);
        $otherAllowances = $this->parseMoney($overrides['other_allowances'] ?? null);
        $legacyAllowances = $this->parseMoney($overrides['allowances'] ?? null);
        $otherDeductions = $this->parseMoney($overrides['deductions'] ?? null);
        $gratuity = $this->parseMoney($overrides['gratuity'] ?? null) ?? 0.0;
        $otherEmployerBenefits = $this->parseMoney($overrides['other_employer_benefits'] ?? null) ?? 0.0;

        $pfApplicable = $this->resolveFlag($overrides['pf_applicable'] ?? null, $structure?->pf_applicable ?? false);
        $esiApplicable = $this->resolveFlag($overrides['esi_applicable'] ?? null, $structure?->esi_applicable ?? false);
        $ptApplicable = $this->resolveFlag($overrides['pt_applicable'] ?? null, $structure?->pt_applicable ?? false);
        $tdsApplicable = $this->resolveFlag($overrides['tds_applicable'] ?? null, $structure?->tds_applicable ?? false);

        // Determine earnings when overrides omit component breakdown
        $hasComponentOverrides = $basic !== null || $hra !== null || $specialAllowance !== null || $otherAllowances !== null || $legacyAllowances !== null;

        if (! $hasComponentOverrides && $structure && $explicitAnnual === null && $explicitMonthlyCtc === null && $explicitGross === null) {
            $basic = round((float) $structure->basic_salary, 2);
            $hra = round((float) $structure->hra, 2);
            $specialAllowance = round((float) $structure->special_allowance, 2);
            $otherAllowances = round(
                (float) $structure->conveyance_allowance
                + (float) $structure->medical_allowance
                + $structure->totalCustomAllowances(),
                2
            );
            $otherDeductions ??= round($structure->totalCustomDeductions(), 2);
        } else {
            $targetMonthly = $explicitGross
                ?? $explicitMonthlyCtc
                ?? ($explicitAnnual !== null ? round($explicitAnnual / 12, 2) : null)
                ?? ($structure ? (float) ($structure->gross_monthly_salary > 0 ? $structure->gross_monthly_salary : $structure->computeGrossMonthly()) : null)
                ?? ($employee?->salary_monthly !== null ? (float) $employee->salary_monthly : null);

            if ($hasComponentOverrides) {
                $basic ??= 0.0;
                $hra ??= 0.0;
                if ($specialAllowance === null && $otherAllowances === null && $legacyAllowances !== null) {
                    $specialAllowance = $legacyAllowances;
                    $otherAllowances = 0.0;
                } else {
                    $specialAllowance ??= 0.0;
                    $otherAllowances ??= 0.0;
                }
            } elseif ($targetMonthly !== null && $targetMonthly > 0) {
                $basic = round($targetMonthly * 0.50, 2);
                $hra = round($basic * 0.50, 2);
                $specialAllowance = round($targetMonthly - $basic - $hra, 2);
                $otherAllowances = 0.0;
            } else {
                $basic = 0.0;
                $hra = 0.0;
                $specialAllowance = 0.0;
                $otherAllowances = 0.0;
            }
        }

        $otherDeductions = round((float) ($otherDeductions ?? 0.0), 2);
        $totalAllowances = round((float) $specialAllowance + (float) $otherAllowances, 2);
        $grossMonthly = round((float) $basic + (float) $hra + $totalAllowances, 2);

        // Compute statutory deductions & employer contributions using SalaryCalculationService
        $virtualStructure = new SalaryStructure([
            'basic_salary' => $basic,
            'hra' => $hra,
            'special_allowance' => $specialAllowance,
            'conveyance_allowance' => $otherAllowances,
            'pf_applicable' => $pfApplicable,
            'esi_applicable' => $esiApplicable,
            'pt_applicable' => $ptApplicable,
            'tds_applicable' => $tdsApplicable,
            'tds_override_monthly' => $structure?->tds_override_monthly,
        ]);

        $statutory = $grossMonthly > 0
            ? $this->payrollCalc->calculateStatutoryDeductions($payrollConfig, $virtualStructure, (float) $basic, $grossMonthly)
            : [
                'pf_employee' => 0.0,
                'pf_employer' => 0.0,
                'esi_employee' => 0.0,
                'esi_employer' => 0.0,
                'professional_tax' => 0.0,
                'tds_amount' => 0.0,
                'lwf_employee' => 0.0,
                'lwf_employer' => 0.0,
            ];

        $pfEmployer = round((float) $statutory['pf_employer'], 2);
        $esiEmployer = round((float) $statutory['esi_employer'], 2);
        $lwfEmployer = round((float) ($statutory['lwf_employer'] ?? 0.0), 2);
        $gratuity = round($gratuity, 2);
        $otherEmployerBenefits = round($otherEmployerBenefits + $lwfEmployer, 2);
        $employerContribMonthly = round($pfEmployer + $esiEmployer + $gratuity + $otherEmployerBenefits, 2);

        $pfEmployee = round((float) $statutory['pf_employee'], 2);
        $esiEmployee = round((float) $statutory['esi_employee'], 2);
        $professionalTax = round((float) $statutory['professional_tax'], 2);
        $tdsMonthly = round((float) $statutory['tds_amount'], 2);
        $lwfEmployee = round((float) ($statutory['lwf_employee'] ?? 0.0), 2);

        $totalDeductionsMonthly = round($pfEmployee + $esiEmployee + $professionalTax + $tdsMonthly + $lwfEmployee + $otherDeductions, 2);
        $monthlyCtc = round($grossMonthly + $employerContribMonthly, 2);
        $annualCtc = round($monthlyCtc * 12, 2);
        $netTakeHomeMonthly = round(max(0.0, $grossMonthly - $totalDeductionsMonthly), 2);

        return [
            'basic_salary' => $basic,
            'hra' => $hra,
            'special_allowance' => $specialAllowance,
            'other_allowances' => $otherAllowances,
            'total_allowances' => $totalAllowances,
            'gross_monthly' => $grossMonthly,
            'gross_annual' => round($grossMonthly * 12, 2),
            'pf_employer' => $pfEmployer,
            'esi_employer' => $esiEmployer,
            'gratuity' => $gratuity,
            'other_employer_benefits' => $otherEmployerBenefits,
            'employer_contributions_monthly' => $employerContribMonthly,
            'monthly_ctc' => $monthlyCtc,
            'annual_ctc' => $annualCtc,
            'pf_employee' => $pfEmployee,
            'esi_employee' => $esiEmployee,
            'professional_tax' => $professionalTax,
            'tds_monthly' => $tdsMonthly,
            'other_deductions' => $otherDeductions,
            'total_deductions_monthly' => $totalDeductionsMonthly,
            'net_take_home_monthly' => $netTakeHomeMonthly,
            'pf_applicable' => $pfApplicable,
            'esi_applicable' => $esiApplicable,
            'pt_applicable' => $ptApplicable,
        ];
    }

    /**
     * Render a clean corporate Offer Letter Compensation & Benefits table clearly separating
     * Gross Earnings, Employer Statutory Contributions (CTC), Deductions, and Estimated Net Take-Home.
     *
     * @param  array<string, mixed>  $calc
     */
    public function buildSalaryStructureTable(array $calc): string
    {
        if (($calc['gross_monthly'] ?? 0) <= 0 && ($calc['annual_ctc'] ?? 0) <= 0) {
            return '';
        }

        $rows = [];
        $fmt = fn (float $amt): string => 'Rs. '.number_format($amt, 2);
        $addRow = function (string $label, float $monthly, string $rowStyle = '') use (&$rows, $fmt): void {
            $styleAttr = $rowStyle !== '' ? ' style="'.$rowStyle.'"' : '';
            $rows[] = '<tr'.$styleAttr.'>'
                .'<td>'.$label.'</td>'
                .'<td style="text-align:right; white-space:nowrap;">'.$fmt($monthly).'</td>'
                .'<td style="text-align:right; white-space:nowrap;">'.$fmt(round($monthly * 12, 2)).'</td>'
                .'</tr>';
        };

        $rows[] = '<tr style="background:#F8FAFC;"><td colspan="3" style="font-weight:700; color:#0F294A;">A. Earnings &amp; Gross Compensation</td></tr>';
        if ($calc['basic_salary'] > 0) {
            $addRow('Basic Salary', (float) $calc['basic_salary']);
        }
        if ($calc['hra'] > 0) {
            $addRow('House Rent Allowance (HRA)', (float) $calc['hra']);
        }
        if ($calc['special_allowance'] > 0) {
            $addRow('Special Allowance', (float) $calc['special_allowance']);
        }
        if ($calc['other_allowances'] > 0) {
            $addRow('Other Allowances', (float) $calc['other_allowances']);
        }
        $addRow('Total Gross Salary (Subtotal A)', (float) $calc['gross_monthly'], 'background:#FFFBF5; font-weight:700;');

        if ($calc['employer_contributions_monthly'] > 0) {
            $rows[] = '<tr style="background:#F8FAFC;"><td colspan="3" style="font-weight:700; color:#0F294A;">B. Employer Contributions</td></tr>';
            if ($calc['pf_employer'] > 0) {
                $addRow('Employer Provident Fund (EPF)', (float) $calc['pf_employer']);
            }
            if ($calc['esi_employer'] > 0) {
                $addRow('Employer ESI Contribution', (float) $calc['esi_employer']);
            }
            if (($calc['gratuity'] ?? 0) > 0) {
                $addRow('Gratuity Provision (Included in CTC)', (float) $calc['gratuity']);
            }
            if (($calc['other_employer_benefits'] ?? 0) > 0) {
                $addRow('Other Employer Benefits', (float) $calc['other_employer_benefits']);
            }
        }

        $addRow('Total CTC (A + B)', (float) $calc['monthly_ctc'], 'background:#FFF7ED; font-weight:700; color:#0F294A;');

        if ($calc['total_deductions_monthly'] > 0) {
            $rows[] = '<tr style="background:#F8FAFC;"><td colspan="3" style="font-weight:700; color:#0F294A;">C. Employee Deductions</td></tr>';
            if ($calc['pf_employee'] > 0) {
                $addRow('Employee Provident Fund (EPF)', (float) $calc['pf_employee']);
            }
            if ($calc['esi_employee'] > 0) {
                $addRow('Employee ESI Deduction', (float) $calc['esi_employee']);
            }
            if ($calc['professional_tax'] > 0) {
                $addRow('Professional Tax (PT)', (float) $calc['professional_tax']);
            }
            if ($calc['tds_monthly'] > 0) {
                $addRow('Income Tax / TDS (Wherever Applicable)', (float) $calc['tds_monthly']);
            }
            if ($calc['other_deductions'] > 0) {
                $addRow('Other Authorized Deductions', (float) $calc['other_deductions']);
            }
        }

        $addRow('Estimated Take-Home (Gross Salary - Employee Deductions)', (float) $calc['net_take_home_monthly'], 'background:#ECFDF5; font-weight:700; color:#065F46;');

        return '<table>'
            .'<thead><tr style="background:#FFF7ED; color:#0F294A;">'
            .'<th>Compensation Component</th>'
            .'<th style="text-align:right; white-space:nowrap; width:23%;">Monthly (INR)</th>'
            .'<th style="text-align:right; white-space:nowrap; width:25%;">Annualized (INR)</th>'
            .'</tr></thead>'
            .'<tbody>'.implode('', $rows).'</tbody>'
            .'</table>';
    }

    /**
     * Designation-specific key responsibilities HTML (editable by HR before generation).
     */
    public function defaultResponsibilitiesHtml(string $designation): string
    {
        $role = strtolower(trim($designation));

        $items = match (true) {
            str_contains($role, 'devops') || str_contains($role, 'sre') || str_contains($role, 'cloud') || str_contains($role, 'infrastructure') => [
                'Cloud infrastructure provisioning, optimization, and high-availability management.',
                'CI/CD pipeline implementation, build automation, and release reliability.',
                'Production and staging server deployment, observability, and uptime monitoring.',
                'Linux server administration, container orchestration, and patch management.',
                'Security hardening, access controls, and automated backup / disaster recovery management.',
            ],
            str_contains($role, 'project manager') || str_contains($role, 'product manager') || str_contains($role, 'scrum') || str_contains($role, 'business analyst') => [
                'End-to-end project planning, milestone tracking, sprint execution, and delivery governance.',
                'Cross-functional engineering, QA, and design team coordination.',
                'Structured client communication, requirement alignment, and stakeholder status reporting.',
                'Resource allocation, capacity forecasting, and timeline risk mitigation.',
                'Delivery quality monitoring, UAT sign-offs, and SLA compliance.',
            ],
            str_contains($role, 'qa') || str_contains($role, 'test') || str_contains($role, 'quality') => [
                'Design and execution of functional, regression, API, and integration test suites.',
                'Automated testing script authoring and CI quality-gate verification.',
                'Defect reproduction, root-cause triage, and release sign-off validation.',
                'Maintaining test plans, traceability matrices, and QA release documentation.',
            ],
            str_contains($role, 'ui/ux') || str_contains($role, 'design') || str_contains($role, 'figma') => [
                'User research, information architecture, wireframing, and high-fidelity UI mockups.',
                'Maintaining cohesive design systems, accessibility standards, and brand guidelines.',
                'Interactive prototyping and usability reviews across desktop and mobile journeys.',
                'Collaborating closely with engineering teams during implementation handoff and QA.',
            ],
            str_contains($role, 'developer') || str_contains($role, 'engineer') || str_contains($role, 'architect') || str_contains($role, 'programmer') || str_contains($role, 'laravel') || str_contains($role, 'tech lead') => [
                'Software application architecture, feature development, and ongoing maintenance.',
                'Relational database schema design, query optimization, and data integrity management.',
                'Secure REST API development, third-party service integrations, and backend scalability.',
                'Code quality stewardship, peer code reviews, automated testing, and bug resolution.',
                'Maintaining technical specifications, deployment notes, and project documentation.',
            ],
            str_contains($role, 'hr') || str_contains($role, 'human resource') || str_contains($role, 'talent') => [
                'End-to-end talent acquisition, onboarding coordination, and employee lifecycle records.',
                'HR policy administration, attendance/leave compliance, and employee engagement.',
                'Drafting, reviewing, and maintaining statutory and corporate HR documentation.',
            ],
            str_contains($role, 'finance') || str_contains($role, 'account') => [
                'Accurate financial accounting, invoicing reconciliation, and statutory compliance (GST/TDS).',
                'Payroll verification, vendor payouts, and monthly closing statements.',
                'Maintaining audit-ready financial documentation and internal controls.',
            ],
            str_contains($role, 'sales') || str_contains($role, 'business development') || str_contains($role, 'marketing') => [
                'Pipeline generation, client discovery, enterprise proposals, and relationship management.',
                'Coordinating with technical delivery teams to scope project estimations accurately.',
                'Achieving quarterly revenue/growth targets and maintaining CRM reporting discipline.',
            ],
            default => [
                'Executing assigned departmental deliverables with high professional integrity and accuracy.',
                'Collaborating effectively across teams while meeting committed project timelines and quality standards.',
                'Adhering to internal workflows, security practices, and operational documentation requirements.',
            ],
        };

        $li = array_map(fn (string $text): string => '<li>'.e($text).'</li>', $items);

        return '<ul>'.implode('', $li).'</ul>';
    }

    private function parseMoney(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }
        $clean = str_replace([',', 'Rs.', 'INR', '₹', '/ month', '/month', '/ annum', '/annum', ' '], '', trim((string) $value));
        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return round((float) $clean, 2);
    }

    private function resolveFlag(mixed $overrideVal, bool $fallback): bool
    {
        if ($overrideVal === null || $overrideVal === '') {
            return $fallback;
        }

        return in_array(strtolower((string) $overrideVal), ['1', 'true', 'yes', 'on'], true);
    }
}
