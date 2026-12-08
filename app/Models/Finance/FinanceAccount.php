<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinanceAccount extends Model
{
    use HasFactory;

    public const CODE_CASH = '1000';
    public const CODE_BANK_PRIMARY = '1010';
    public const CODE_AR = '1100';
    public const CODE_ADVANCE_ASSET = '1300';
    public const CODE_GST_INPUT = '1400';
    public const CODE_TDS_RECEIVABLE = '1410';
    public const CODE_AP = '2000';
    public const CODE_SALARY_PAYABLE = '2100';
    public const CODE_STATUTORY_PAYABLE = '2200';
    public const CODE_GST_OUTPUT = '2300';
    public const CODE_EQUITY = '3000';
    public const CODE_SERVICE_REVENUE = '4000';
    public const CODE_OTHER_INCOME = '4100';
    public const CODE_OPERATING_EXPENSE = '5000';
    public const CODE_SALARY_EXPENSE = '5100';

    public const TYPES = [
        'asset' => 'Asset',
        'liability' => 'Liability',
        'equity' => 'Equity',
        'revenue' => 'Revenue / Income',
        'expense' => 'Expense',
    ];

    public const SUB_TYPES = [
        'cash' => 'Cash in Hand',
        'bank' => 'Bank Account',
        'receivable' => 'Accounts Receivable',
        'advance_asset' => 'Advance & Prepayment',
        'tax_asset' => 'Tax Input / TDS Receivable',
        'payable' => 'Accounts Payable',
        'payroll' => 'Payroll Payable',
        'tax' => 'Tax / Statutory Payable',
        'equity' => 'Owner Equity / Retained Earnings',
        'operating_revenue' => 'Operating Revenue',
        'other_income' => 'Other Income',
        'operating_expense' => 'Operating Expense',
        'payroll_expense' => 'Payroll Expense',
    ];

    protected $fillable = [
        'code',
        'name',
        'account_type',
        'sub_type',
        'normal_balance',
        'parent_id',
        'opening_balance',
        'is_system',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'is_system' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('code');
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'account_id');
    }

    public function bankCashAccount(): HasOne
    {
        return $this->hasOne(BankCashAccount::class, 'finance_account_id');
    }

    public function balance(?string $asOfDate = null): float
    {
        $query = JournalEntryLine::query()
            ->where('account_id', $this->id)
            ->whereHas('journalEntry', function ($q) use ($asOfDate): void {
                $q->whereIn('status', ['posted', 'reversed']);
                if ($asOfDate) {
                    $q->whereDate('entry_date', '<=', $asOfDate);
                }
            });

        $debits = (float) (clone $query)->sum('debit');
        $credits = (float) (clone $query)->sum('credit');
        $opening = (float) $this->opening_balance;

        $net = $this->normal_balance === 'debit'
            ? ($debits - $credits)
            : ($credits - $debits);

        return round($opening + $net, 2);
    }

    public static function normalBalanceForType(string $type): string
    {
        return in_array($type, ['asset', 'expense'], true) ? 'debit' : 'credit';
    }
}
