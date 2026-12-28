<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const FRONTEND_CACHE_KEY = 'site_settings_contact';

    protected $fillable = ['key', 'value', 'area', 'status'];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearFrontendCache());
        static::deleted(fn () => static::clearFrontendCache());
    }

    public static function clearFrontendCache(): void
    {
        cache()->forget(static::FRONTEND_CACHE_KEY);
    }

    /**
     * @return array<string, string>
     */
    public static function frontendContact(): array
    {
        return cache()->remember(static::FRONTEND_CACHE_KEY, 86400, function (): array {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            return static::query()
                ->where('status', 'active')
                ->whereIn('key', [
                    'site_name',
                    'phone',
                    'contact_email',
                    'office_address',
                    'company_cin',
                    'company_gstin',
                    'company_pan',
                ])
                ->pluck('value', 'key')
                ->map(fn ($value) => trim((string) $value))
                ->all();
        });
    }
}
