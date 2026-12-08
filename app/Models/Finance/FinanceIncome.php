<?php

namespace App\Models\Finance;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceIncome extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending (Receivable)',
        'partial' => 'Partially Received',
        'received' => 'Received',
    ];

    protected $fillable = [
        'income_number',
        'income_date',
        'customer_name',
        'customer_email',
        'invoice_id',
        'invoice_payment_id',
        'revenue_account_id',
        'deposit_account_id',
        'payment_method',
        'reference_number',
        'subtotal',
        'tax_amount',
        'tds_deducted',
        'total_amount',
        'received_amount',
        'payment_status',
        'description',
        'notes',
        'journal_entry_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'income_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'tds_deducted' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'received_amount' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function invoicePayment(): BelongsTo
    {
        return $this->belongsTo(InvoicePayment::class);
    }

    public function revenueAccount(): BelongsTo
    {
        return $this->belongsTo(FinanceAccount::class, 'revenue_account_id');
    }

    public function depositAccount(): BelongsTo
    {
        return $this->belongsTo(BankCashAccount::class, 'deposit_account_id');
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
        $prefix = 'INC-'.now()->year.'-';
        $latest = static::where('income_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('income_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
