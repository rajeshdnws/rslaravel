<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_SENT = 'SENT';
    public const STATUS_VIEWED = 'VIEWED';
    public const STATUS_PAID = 'PAID';
    public const STATUS_OVERDUE = 'OVERDUE';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_SENT,
        self::STATUS_VIEWED,
        self::STATUS_PAID,
        self::STATUS_OVERDUE,
        self::STATUS_CANCELLED,
    ];

    public const DEFAULT_ACCOUNT_DETAILS = "Account Holder: RS ORANGE TECH PRIVATE LIMITED\nAccount Number: 8050761933\nBranch IFSC: KKBK0005295\nUPI ID: rs.limited87@kotak\nBranch Name: GHAZIABAD";

    public const DEFAULT_NOTES = 'Thank you for your business. Please share the payment reference once transferred.';

    public const DEFAULT_TERMS = "1. Payment is due within 7 days of the invoice date.\n2. Please mention the invoice number in payment remarks.\n3. Services once delivered are non-refundable.";

    protected $fillable = [
        'invoice_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_country',
        'customer_gst_number',
        'gst_registered',
        'customer_address',
        'invoice_date',
        'due_date',
        'currency',
        'subtotal',
        'gst_rate',
        'tax_amount',
        'discount_rate',
        'discount_amount',
        'tds_required',
        'tds_rate',
        'tds_amount',
        'total_amount',
        'advance_received',
        'paid_amount',
        'balance_due',
        'payment_mode',
        'show_account_details',
        'account_details',
        'status',
        'notes',
        'terms',
        'sent_at',
        'viewed_at',
        'paid_at',
        'cancelled_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
            'gst_registered' => 'boolean',
            'tds_required' => 'boolean',
            'show_account_details' => 'boolean',
            'subtotal' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_rate' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tds_rate' => 'decimal:2',
            'tds_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'advance_received' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'balance_due' => 'decimal:2',
            'sent_at' => 'datetime',
            'viewed_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InvoicePayment::class)->orderBy('payment_date')->orderBy('id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(InvoiceRefund::class)->orderByDesc('refund_date')->orderByDesc('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function canEdit(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canChangeQuickStatus(): bool
    {
        return ! in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED], true);
    }

    public function shouldShowAccountDetails(): bool
    {
        if ($this->show_account_details) {
            return true;
        }

        if (in_array($this->payment_mode, ['Account Transfer', 'Bank Transfer'], true)) {
            return true;
        }

        return $this->payments->contains(
            fn (InvoicePayment $payment): bool => in_array($payment->payment_method, ['Account Transfer', 'Bank Transfer'], true)
        );
    }

    public function resolvedAccountDetails(): string
    {
        return trim((string) $this->account_details) !== ''
            ? (string) $this->account_details
            : self::DEFAULT_ACCOUNT_DETAILS;
    }

    public function amountInWords(): string
    {
        $amount = round((float) $this->total_amount, 2);
        $whole = (int) floor($amount);
        $fraction = (int) round(($amount - $whole) * 100);

        if ($fraction >= 100) {
            $whole++;
            $fraction = 0;
        }

        [$majorUnit, $minorUnit] = match ($this->currency) {
            'USD' => ['Dollars', 'Cents'],
            'EUR' => ['Euros', 'Cents'],
            'GBP' => ['Pounds', 'Pence'],
            default => ['Rupees', 'Paise'],
        };

        $wholeWords = $this->currency === 'INR' || $this->currency === null
            ? $this->numberToIndianWords($whole)
            : $this->numberToWesternWords($whole);

        $result = $majorUnit.' '.$wholeWords;
        if ($fraction > 0) {
            $fractionWords = $this->numberToWesternWords($fraction);
            $result .= ' and '.$fractionWords.' '.$minorUnit;
        }

        return $result.' only';
    }

    private function numberToIndianWords(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }

        $parts = [];
        $scales = [
            10000000 => 'crore',
            100000 => 'lakh',
            1000 => 'thousand',
            100 => 'hundred',
        ];

        foreach ($scales as $divisor => $label) {
            if ($number >= $divisor) {
                $chunk = intdiv($number, $divisor);
                $number %= $divisor;
                $parts[] = $this->twoDigitWords($chunk).' '.$label;
            }
        }

        if ($number > 0) {
            $parts[] = $this->twoDigitWords($number);
        }

        return trim(implode(' ', $parts));
    }

    private function numberToWesternWords(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }

        $parts = [];
        $scales = [
            1000000000 => 'billion',
            1000000 => 'million',
            1000 => 'thousand',
            100 => 'hundred',
        ];

        foreach ($scales as $divisor => $label) {
            if ($number >= $divisor) {
                $chunk = intdiv($number, $divisor);
                $number %= $divisor;
                $chunkWords = $chunk >= 100 ? $this->numberToWesternWords($chunk) : $this->twoDigitWords($chunk);
                $parts[] = $chunkWords.' '.$label;
            }
        }

        if ($number > 0) {
            $parts[] = $this->twoDigitWords($number);
        }

        return trim(implode(' ', $parts));
    }

    private function twoDigitWords(int $number): string
    {
        $ones = [
            0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four',
            5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine',
            10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen',
            15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen',
        ];
        $tens = [
            2 => 'twenty', 3 => 'thirty', 4 => 'forty', 5 => 'fifty',
            6 => 'sixty', 7 => 'seventy', 8 => 'eighty', 9 => 'ninety',
        ];

        if ($number < 20) {
            return $ones[$number];
        }

        if ($number < 100) {
            $ten = intdiv($number, 10);
            $rem = $number % 10;

            return $rem > 0 ? $tens[$ten].' '.$ones[$rem] : $tens[$ten];
        }

        return $this->numberToIndianWords($number);
    }

    public function currencySymbol(): string
    {
        return match ($this->currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => '₹',
        };
    }

    public static function generateNextNumber(): string
    {
        $maxSeq = 0;

        static::query()
            ->select('invoice_number')
            ->get()
            ->each(function (self $invoice) use (&$maxSeq): void {
                if (preg_match('/(\d+)$/', $invoice->invoice_number, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxSeq) {
                        $maxSeq = $num;
                    }
                }
            });

        $next = $maxSeq + 1;
        do {
            $candidate = 'INV-5-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $exists = static::query()->where('invoice_number', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }
}
