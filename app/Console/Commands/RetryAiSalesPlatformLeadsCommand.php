<?php

namespace App\Console\Commands;

use App\Jobs\SyncLeadToAiSalesPlatformJob;
use App\Models\LeadIntegrationLog;
use App\Services\AiSalesPlatform\AiSalesPlatformSyncService;
use Illuminate\Console\Command;

class RetryAiSalesPlatformLeadsCommand extends Command
{
    protected $signature = 'leads:retry-sales-sync {--limit=50 : Maximum number of failed or pending logs to dispatch}';

    protected $description = 'Replay queued or dead-letter international enquiries to the RS Orange Tech AI Sales Platform when enabled';

    public function handle(AiSalesPlatformSyncService $syncService): int
    {
        if (! $syncService->isConfigured()) {
            $this->warn('AI Sales Platform integration is currently disabled or awaiting API endpoint configuration.');

            return self::SUCCESS;
        }

        $limit = max(1, (int) $this->option('limit'));
        $logs = LeadIntegrationLog::query()
            ->where('provider', AiSalesPlatformSyncService::PROVIDER)
            ->whereIn('status', ['pending', 'retrying', 'dead_letter'])
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($logs as $log) {
            if ($log->status === 'dead_letter') {
                $log->update(['status' => 'retrying', 'attempt_count' => 0]);
            }
            SyncLeadToAiSalesPlatformJob::dispatch($log->lead_id);
        }

        $this->info(sprintf('Dispatched %d lead sync job(s).', $logs->count()));

        return self::SUCCESS;
    }
}
