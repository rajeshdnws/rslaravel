<?php

namespace App\Models\Payroll;

use App\Models\Hr\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollItem extends Model
{
    use HasFactory;

    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Bank Transfer (NEFT/RTGS)',
        'imps' => 'IMPS / UPI',
        'cheque' => 'Cheque',
        'cash' => 'Cash',
    ];

    protected $fillable = [
        'payroll_run_id',
        'employee_id',
        'salary_structure_id',
        'year',
        'month',
        'payslip_number',
        'calendar_days',
        'payable_days',
        'present_days',
        'paid_leave_days',
        'unpaid_leave_days',
        'absent_days',
        'half_days',
        'holiday_days',
        'weekly_off_days',
        'lop_days',
        'basic_salary',
        'hra',
        'allowances_total',
        'bonus_amount',
        'incentive_amount',
        'other_earnings',
        'lop_deduction',
        'gross_earnings',
        'pf_employee',
        'pf_employer',
        'esi_employee',
        'esi_employer',
        'professional_tax',
        'tds_amount',
        'lwf_employee',
        'lwf_employer',
        'advance_deduction',
        'other_deductions',
        'total_deductions',
        'net_salary',
        'salary_structure_snapshot',
        'attendance_summary',
        'calculation_trace',
        'statutory_breakdown',
        'payment_status',
        'payment_method',
        'payment_reference',
        'paid_amount',
        'paid_at',
        'paid_by',
        'payment_notes',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'calendar_days' => 'decimal:1',
            'payable_days' => 'decimal:1',
            'present_days' => 'decimal:1',
            'paid_leave_days' => 'decimal:1',
            'unpaid_leave_days' => 'decimal:1',
            'absent_days' => 'decimal:1',
            'half_days' => 'decimal:1',
            'holiday_days' => 'decimal:1',
            'weekly_off_days' => 'decimal:1',
            'lop_days' => 'decimal:1',
            'basic_salary' => 'decimal:2',
            'hra' => 'decimal:2',
            'allowances_total' => 'decimal:2',
            'bonus_amount' => 'decimal:2',
            'incentive_amount' => 'decimal:2',
            'other_earnings' => 'decimal:2',
            'lop_deduction' => 'decimal:2',
            'gross_earnings' => 'decimal:2',
            'pf_employee' => 'decimal:2',
            'pf_employer' => 'decimal:2',
            'esi_employee' => 'decimal:2',
            'esi_employer' => 'decimal:2',
            'professional_tax' => 'decimal:2',
            'tds_amount' => 'decimal:2',
            'lwf_employee' => 'decimal:2',
            'lwf_employer' => 'decimal:2',
            'advance_deduction' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'salary_structure_snapshot' => 'array',
            'attendance_summary' => 'array',
            'calculation_trace' => 'array',
            'statutory_breakdown' => 'array',
            'paid_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(SalaryStructure::class);
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function advanceRepayments(): HasMany
    {
        return $this->hasMany(SalaryAdvanceRepayment::class);
    }

    public function periodLabel(): string
    {
        return Carbon::createFromDate($this->year, $this->month, 1)->format('F Y');
    }

    public function employerStatutoryTotal(): float
    {
        return round((float) $this->pf_employer + (float) $this->esi_employer + (float) $this->lwf_employer, 2);
    }
}
