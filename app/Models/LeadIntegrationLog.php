<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadIntegrationLog extends Model
{
    protected $fillable = [
        'lead_id',
        'provider',
        'idempotency_key',
        'status',
        'attempt_count',
        'http_status',
        'external_reference',
        'payload_snapshot',
        'last_error',
        'next_retry_at',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'attempt_count' => 'integer',
            'http_status' => 'integer',
            'payload_snapshot' => 'array',
            'next_retry_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
