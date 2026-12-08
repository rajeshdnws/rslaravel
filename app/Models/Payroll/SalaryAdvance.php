<?php

namespace App\Models\Payroll;

use App\Models\Hr\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryAdvance extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending Approval',
        'approved' => 'Approved',
        'recovering' => 'Recovering in Payroll',
        'recovered' => 'Fully Recovered',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'advance_number',
        'employee_id',
        'principal_amount',
        'monthly_installment',
        'recovered_amount',
        'remaining_amount',
        'issued_date',
        'recovery_start_year',
        'recovery_start_month',
        'status',
        'reason',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'principal_amount' => 'decimal:2',
            'monthly_installment' => 'decimal:2',
            'recovered_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'issued_date' => 'date',
            'recovery_start_year' => 'integer',
            'recovery_start_month' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(SalaryAdvanceRepayment::class);
    }

    public function isRecoverableForPeriod(int $year, int $month): bool
    {
        if (! in_array($this->status, ['approved', 'recovering'], true)) {
            return false;
        }

        if ((float) $this->remaining_amount <= 0) {
            return false;
        }

        $startOrd = ($this->recovery_start_year * 12) + $this->recovery_start_month;
        $periodOrd = ($year * 12) + $month;

        return $periodOrd >= $startOrd;
    }

    public static function generateNextNumber(): string
    {
        $prefix = 'ADV-'.now()->year.'-';
        $latest = static::where('advance_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('advance_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
