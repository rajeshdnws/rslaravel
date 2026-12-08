<?php

namespace App\Models\Finance;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringExpense extends Model
{
    use HasFactory;

    public const FREQUENCIES = [
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
        'yearly' => 'Yearly',
    ];

    protected $fillable = [
        'template_code',
        'title',
        'vendor_id',
        'expense_category_id',
        'payment_account_id',
        'amount',
        'tax_amount',
        'frequency',
        'start_date',
        'next_due_date',
        'end_date',
        'last_generated_date',
        'auto_post',
        'is_active',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'start_date' => 'date',
            'next_due_date' => 'date',
            'end_date' => 'date',
            'last_generated_date' => 'date',
            'auto_post' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(BankCashAccount::class, 'payment_account_id');
    }

    public function generatedExpenses(): HasMany
    {
        return $this->hasMany(FinanceExpense::class)->latest('expense_date');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function computeNextDateAfter(Carbon $from): Carbon
    {
        return match ($this->frequency) {
            'quarterly' => $from->copy()->addMonthsNoOverflow(3),
            'yearly' => $from->copy()->addYearNoOverflow(),
            default => $from->copy()->addMonthNoOverflow(),
        };
    }

    public static function generateNextCode(): string
    {
        $latest = static::orderByDesc('id')->value('template_code');
        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return 'REC-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
