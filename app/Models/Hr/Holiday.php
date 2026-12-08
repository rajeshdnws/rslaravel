<?php

namespace App\Models\Hr;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    public const TYPES = [
        'public' => 'Public Holiday',
        'company' => 'Company Holiday',
        'optional' => 'Optional / Restricted',
    ];

    protected $fillable = [
        'name',
        'holiday_date',
        'holiday_type',
        'is_recurring',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'holiday_date' => 'date',
            'is_recurring' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function isHolidayDate(CarbonInterface|string $date): bool
    {
        $carbon = $date instanceof CarbonInterface ? $date : now()->parse($date);
        $dateString = $carbon->toDateString();

        $exact = static::query()
            ->where('is_active', true)
            ->whereDate('holiday_date', $dateString)
            ->exists();

        if ($exact) {
            return true;
        }

        return static::query()
            ->where('is_active', true)
            ->where('is_recurring', true)
            ->get()
            ->contains(fn (self $h): bool => $h->holiday_date?->format('m-d') === $carbon->format('m-d'));
    }
}
