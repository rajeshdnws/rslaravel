<?php

namespace App\Models\Finance;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntryLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_entry_id',
        'account_id',
        'debit',
        'credit',
        'line_description',
        'is_reconciled',
        'reconciled_at',
    ];

    protected function casts(): array
    {
        return [
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
            'is_reconciled' => 'boolean',
            'reconciled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (self $line): void {
            $entry = $line->journalEntry;
            if (! $entry || ! $entry->isImmutable()) {
                return;
            }

            $dirty = array_keys($line->getDirty());
            $allowed = ['is_reconciled', 'reconciled_at', 'updated_at'];
            if (array_diff($dirty, $allowed) !== []) {
                throw new DomainException("Lines of posted journal entry {$entry->entry_number} cannot be edited.");
            }
        });

        static::deleting(function (self $line): void {
            $entry = $line->journalEntry;
            if ($entry && $entry->isImmutable()) {
                throw new DomainException("Lines of posted journal entry {$entry->entry_number} cannot be deleted.");
            }
        });
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(FinanceAccount::class, 'account_id');
    }
}
