<?php

namespace App\Models\Payroll;

use App\Models\Hr\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollAdjustment extends Model
{
    use HasFactory;

    public const TYPES = [
        'earning' => 'Earning (Bonus / Incentive / Allowance)',
        'deduction' => 'Deduction',
    ];

    public const CATEGORIES = [
        'bonus' => 'Bonus',
        'incentive' => 'Performance Incentive',
        'reimbursement' => 'Taxable Allowance / Arrears',
        'deduction' => 'Manual Deduction',
        'penalty' => 'Penalty / Recovery',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'applied' => 'Applied',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'employee_id',
        'year',
        'month',
        'adjustment_type',
        'category',
        'title',
        'amount',
        'is_taxable',
        'status',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'amount' => 'decimal:2',
            'is_taxable' => 'boolean',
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
}
