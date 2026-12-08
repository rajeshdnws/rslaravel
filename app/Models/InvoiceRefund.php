<?php

namespace App\Models;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\JournalEntry;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'refund_number',
        'invoice_id',
        'bank_cash_account_id',
        'journal_entry_id',
        'refund_date',
        'amount',
        'payment_method',
        'reference_number',
        'reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'refund_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function bankCashAccount(): BelongsTo
    {
        return $this->belongsTo(BankCashAccount::class);
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateNextNumber(): string
    {
        $prefix = 'RF-'.now()->year.'-';
        $latest = static::where('refund_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('refund_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
