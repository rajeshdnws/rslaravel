<?php

namespace App\Models\Payroll;

use App\Models\Hr\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'revision_number',
        'structure_name',
        'effective_from',
        'effective_to',
        'is_current',
        'basic_salary',
        'hra',
        'conveyance_allowance',
        'medical_allowance',
        'special_allowance',
        'custom_allowances',
        'custom_deductions',
        'gross_monthly_salary',
        'pf_applicable',
        'esi_applicable',
        'pt_applicable',
        'tds_applicable',
        'tds_override_monthly',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_current' => 'boolean',
            'revision_number' => 'integer',
            'basic_salary' => 'decimal:2',
            'hra' => 'decimal:2',
            'conveyance_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'special_allowance' => 'decimal:2',
            'custom_allowances' => 'array',
            'custom_deductions' => 'array',
            'gross_monthly_salary' => 'decimal:2',
            'pf_applicable' => 'boolean',
            'esi_applicable' => 'boolean',
            'pt_applicable' => 'boolean',
            'tds_applicable' => 'boolean',
            'tds_override_monthly' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function totalCustomAllowances(): float
    {
        return round((float) collect($this->custom_allowances ?? [])->sum(fn ($item): float => (float) ($item['amount'] ?? 0)), 2);
    }

    public function totalAllowances(): float
    {
        return round(
            (float) $this->conveyance_allowance
            + (float) $this->medical_allowance
            + (float) $this->special_allowance
            + $this->totalCustomAllowances(),
            2
        );
    }

    public function totalCustomDeductions(): float
    {
        return round((float) collect($this->custom_deductions ?? [])->sum(fn ($item): float => (float) ($item['amount'] ?? 0)), 2);
    }

    public function computeGrossMonthly(): float
    {
        return round((float) $this->basic_salary + (float) $this->hra + $this->totalAllowances(), 2);
    }
}
