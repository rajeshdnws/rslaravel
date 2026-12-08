<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_cash_account_id',
        'reconciliation_number',
        'statement_start_date',
        'statement_end_date',
        'statement_closing_balance',
        'book_balance',
        'reconciled_balance',
        'difference_amount',
        'status',
        'notes',
        'reconciled_by',
        'reconciled_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'statement_start_date' => 'date',
            'statement_end_date' => 'date',
            'statement_closing_balance' => 'decimal:2',
            'book_balance' => 'decimal:2',
            'reconciled_balance' => 'decimal:2',
            'difference_amount' => 'decimal:2',
            'reconciled_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(BankCashAccount::class, 'bank_cash_account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BankReconciliationItem::class)->orderBy('transaction_date');
    }

    public function reconciler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    public static function generateNextNumber(): string
    {
        $prefix = 'BR-'.now()->year.'-';
        $latest = static::where('reconciliation_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('reconciliation_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
