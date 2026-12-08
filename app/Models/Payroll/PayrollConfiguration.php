<?php

namespace App\Models\Payroll;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollConfiguration extends Model
{
    public const PRORATION_BASES = [
        'calendar_days' => 'Calendar Days in Month',
        'working_days' => 'Configured Working Days (Excl. Weekly Offs)',
    ];

    protected $fillable = [
        'company_state',
        'proration_basis',
        'pf_enabled',
        'pf_employee_rate',
        'pf_employer_rate',
        'pf_wage_ceiling',
        'pf_cap_at_ceiling',
        'esi_enabled',
        'esi_employee_rate',
        'esi_employer_rate',
        'esi_gross_ceiling',
        'pt_enabled',
        'pt_slabs',
        'tds_enabled',
        'tds_standard_deduction',
        'tds_cess_rate',
        'tds_slabs',
        'lwf_enabled',
        'lwf_employee_amount',
        'lwf_employer_amount',
        'salary_expense_account_code',
        'salary_expense_account_name',
        'salary_payable_account_code',
        'salary_payable_account_name',
        'statutory_payable_account_code',
        'statutory_payable_account_name',
        'advance_asset_account_code',
        'advance_asset_account_name',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'pf_enabled' => 'boolean',
            'pf_employee_rate' => 'decimal:3',
            'pf_employer_rate' => 'decimal:3',
            'pf_wage_ceiling' => 'decimal:2',
            'pf_cap_at_ceiling' => 'boolean',
            'esi_enabled' => 'boolean',
            'esi_employee_rate' => 'decimal:3',
            'esi_employer_rate' => 'decimal:3',
            'esi_gross_ceiling' => 'decimal:2',
            'pt_enabled' => 'boolean',
            'pt_slabs' => 'array',
            'tds_enabled' => 'boolean',
            'tds_standard_deduction' => 'decimal:2',
            'tds_cess_rate' => 'decimal:3',
            'tds_slabs' => 'array',
            'lwf_enabled' => 'boolean',
            'lwf_employee_amount' => 'decimal:2',
            'lwf_employer_amount' => 'decimal:2',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }
}
