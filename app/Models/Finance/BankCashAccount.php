<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankCashAccount extends Model
{
    use HasFactory;

    public const KINDS = [
        'bank' => 'Bank Account',
        'cash' => 'Cash Account',
    ];

    protected $fillable = [
        'finance_account_id',
        'account_kind',
        'account_name',
        'bank_name',
        'account_number',
        'ifsc_code',
        'branch_name',
        'upi_id',
        'opening_balance',
        'current_balance',
        'is_default',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'current_balance' => 'decimal:2',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function glAccount(): BelongsTo
    {
        return $this->belongsTo(FinanceAccount::class, 'finance_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reconciliations(): HasMany
    {
        return $this->hasMany(BankReconciliation::class)->latest('statement_end_date');
    }

    public function syncBalanceFromLedger(): float
    {
        $balance = $this->glAccount ? $this->glAccount->balance() : (float) $this->opening_balance;
        $this->update(['current_balance' => $balance]);

        return $balance;
    }
}
