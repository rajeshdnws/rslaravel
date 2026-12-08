<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceExpense extends Model
{
    use HasFactory;

    public const STATUSES = [
        'unpaid' => 'Unpaid (Payable)',
        'partial' => 'Partially Paid',
        'paid' => 'Paid',
    ];

    protected $fillable = [
        'expense_number',
        'expense_date',
        'vendor_id',
        'expense_category_id',
        'recurring_expense_id',
        'payment_account_id',
        'payment_method',
        'reference_number',
        'amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'payment_status',
        'due_date',
        'description',
        'notes',
        'journal_entry_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'due_date' => 'date',
            'amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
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

    public function recurringExpense(): BelongsTo
    {
        return $this->belongsTo(RecurringExpense::class);
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(BankCashAccount::class, 'payment_account_id');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function balanceDue(): float
    {
        return round(max(0.0, (float) $this->total_amount - (float) $this->paid_amount), 2);
    }

    public static function generateNextNumber(): string
    {
        $prefix = 'EXP-'.now()->year.'-';
        $latest = static::where('expense_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('expense_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
