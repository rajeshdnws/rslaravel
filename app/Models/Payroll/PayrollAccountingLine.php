<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollAccountingLine extends Model
{
    protected $fillable = [
        'accounting_entry_id',
        'account_code',
        'account_name',
        'entry_side',
        'amount',
        'narration',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function entry(): BelongsTo
    {
        return $this->belongsTo(PayrollAccountingEntry::class, 'accounting_entry_id');
    }
}
