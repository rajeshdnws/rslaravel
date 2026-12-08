<?php

namespace App\Models\Finance;

use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    use HasFactory;

    public const TYPES = [
        'manual' => 'Manual Journal',
        'income' => 'Income / Receipt',
        'expense' => 'Expense / Bill',
        'invoice' => 'Invoice Accrual',
        'invoice_payment' => 'Customer Payment',
        'payroll' => 'Payroll Accrual',
        'transfer' => 'Contra / Bank-Cash Transfer',
        'reversal' => 'Reversal Entry',
        'adjustment' => 'Adjustment Entry',
    ];

    public const STATUSES = [
        'draft' => 'Draft',
        'posted' => 'Posted',
        'reversed' => 'Reversed',
    ];

    protected $fillable = [
        'entry_number',
        'entry_date',
        'entry_type',
        'reference_type',
        'reference_id',
        'reference_number',
        'description',
        'total_debit',
        'total_credit',
        'status',
        'reversed_entry_id',
        'reversed_by_entry_id',
        'reversal_reason',
        'posted_by',
        'posted_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'total_debit' => 'decimal:2',
            'total_credit' => 'decimal:2',
            'posted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (self $entry): void {
            $originalStatus = $entry->getOriginal('status');
            if (! in_array($originalStatus, ['posted', 'reversed'], true)) {
                return;
            }

            $dirty = array_keys($entry->getDirty());
            $allowedOnReversal = ['status', 'reversed_by_entry_id', 'reversal_reason', 'updated_at'];
            $disallowed = array_diff($dirty, $allowedOnReversal);

            if ($originalStatus === 'reversed' || $disallowed !== [] || $entry->status !== 'reversed') {
                throw new DomainException("Posted journal entry {$entry->entry_number} is immutable. Use a reversal or adjustment entry instead.");
            }
        });

        static::deleting(function (self $entry): void {
            if (in_array($entry->getOriginal('status'), ['posted', 'reversed'], true)) {
                throw new DomainException("Posted journal entry {$entry->entry_number} cannot be deleted.");
            }
        });
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class)->orderBy('id');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reversedEntry(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversed_entry_id');
    }

    public function reversedByEntry(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversed_by_entry_id');
    }

    public function isImmutable(): bool
    {
        return in_array($this->status, ['posted', 'reversed'], true);
    }

    public static function generateNextNumber(string $prefix = 'JE'): string
    {
        $yearPrefix = "{$prefix}-".now()->year.'-';
        $latest = static::where('entry_number', 'like', $yearPrefix.'%')
            ->orderByDesc('id')
            ->value('entry_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $yearPrefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
