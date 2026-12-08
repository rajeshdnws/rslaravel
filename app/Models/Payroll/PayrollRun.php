<?php

namespace App\Models\Payroll;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollRun extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_CALCULATED = 'calculated';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PAID = 'paid';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_CALCULATED => 'Calculated',
        self::STATUS_REVIEWED => 'Reviewed',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_PAID => 'Paid',
    ];

    protected $fillable = [
        'run_code',
        'year',
        'month',
        'pay_period_start',
        'pay_period_end',
        'status',
        'employee_count',
        'total_gross_earnings',
        'total_deductions',
        'total_statutory_employer',
        'total_net_pay',
        'notes',
        'generated_by',
        'calculated_at',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'approved_by',
        'approved_at',
        'approval_notes',
        'paid_by',
        'paid_at',
        'accounting_posted',
        'accounting_entry_id',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'pay_period_start' => 'date',
            'pay_period_end' => 'date',
            'employee_count' => 'integer',
            'total_gross_earnings' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'total_statutory_employer' => 'decimal:2',
            'total_net_pay' => 'decimal:2',
            'calculated_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
            'accounting_posted' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function accountingEntry(): BelongsTo
    {
        return $this->belongsTo(PayrollAccountingEntry::class, 'accounting_entry_id');
    }

    public function periodLabel(): string
    {
        return Carbon::createFromDate($this->year, $this->month, 1)->format('F Y');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public static function generateRunCode(int $year, int $month): string
    {
        $base = sprintf('PAY-%04d-%02d', $year, $month);
        if (! static::where('run_code', $base)->exists()) {
            return $base;
        }

        $suffix = 2;
        while (static::where('run_code', "{$base}-B{$suffix}")->exists()) {
            $suffix++;
        }

        return "{$base}-B{$suffix}";
    }
}
