<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\AiSalesPlatform\AiSalesPlatformSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncLeadToAiSalesPlatformJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = AiSalesPlatformSyncService::MAX_ATTEMPTS;

    /**
     * Exponential retry intervals in seconds.
     *
     * @var array<int, int>
     */
    public array $backoff = [60, 300, 900, 3600];

    public function __construct(public readonly int $leadId)
    {
    }

    public function handle(AiSalesPlatformSyncService $syncService): void
    {
        if (! $syncService->isConfigured()) {
            return;
        }

        $lead = Lead::find($this->leadId);
        if (! $lead) {
            return;
        }

        $result = $syncService->sync($lead);

        if (! empty($result['retryable']) && $this->job && $this->attempts() < $this->tries) {
            $delay = $this->backoff[$this->attempts() - 1] ?? 3600;
            $this->release($delay);
        }
    }
}
