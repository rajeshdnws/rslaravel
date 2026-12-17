<?php

namespace App\Services\AiSalesPlatform;

use App\Models\Lead;
use App\Models\LeadIntegrationLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AiSalesPlatformSyncService
{
    public const PROVIDER = 'ai_sales_platform';
    public const MAX_ATTEMPTS = 5;

    public function __construct(private readonly AiSalesPlatformLeadMapper $mapper)
    {
    }

    /**
     * Integration is strictly opt-in and never executes without verified endpoint configuration.
     */
    public function isConfigured(): bool
    {
        $cfg = config('services.ai_sales_platform', []);
        if (empty($cfg['enabled'])) {
            return false;
        }

        $baseUrl = trim((string) ($cfg['base_url'] ?? ''));
        $endpoint = trim((string) ($cfg['intake_endpoint'] ?? ''));

        if ($baseUrl === '' || $endpoint === '') {
            return false;
        }

        return str_starts_with(strtolower($baseUrl), 'https://');
    }

    public function shouldSyncLead(Lead $lead): bool
    {
        return $this->isConfigured() && strtolower((string) $lead->type) !== 'newsletter';
    }

    public function prepareLog(Lead $lead): LeadIntegrationLog
    {
        return LeadIntegrationLog::firstOrCreate(
            [
                'lead_id' => $lead->id,
                'provider' => self::PROVIDER,
            ],
            [
                'idempotency_key' => $this->mapper->idempotencyKey($lead),
                'status' => 'pending',
                'attempt_count' => 0,
            ]
        );
    }

    /**
     * Submit an enquiry server-to-server using verified config, HMAC signing, and duplicate protection.
     *
     * @return array{status: string, retryable: bool, message?: string}
     */
    public function sync(Lead $lead): array
    {
        if (! $this->shouldSyncLead($lead)) {
            return ['status' => 'skipped', 'retryable' => false, 'message' => 'Integration disabled or unconfigured.'];
        }

        $log = $this->prepareLog($lead);

        if ($log->status === 'synced') {
            return ['status' => 'synced', 'retryable' => false, 'message' => 'Already synchronized (idempotent skip).'];
        }

        try {
            $payload = $this->mapper->map($lead);
        } catch (Throwable $e) {
            $log->update([
                'status' => 'failed_terminal',
                'last_error' => Str::limit('Payload validation failed: ' . $e->getMessage(), 500),
            ]);

            return ['status' => 'failed_terminal', 'retryable' => false, 'message' => $e->getMessage()];
        }

        $cfg = config('services.ai_sales_platform', []);
        $url = rtrim((string) $cfg['base_url'], '/') . '/' . ltrim((string) $cfg['intake_endpoint'], '/');
        $jsonBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $timestamp = (string) time();

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Idempotency-Key' => $log->idempotency_key,
            'X-Source-Domain' => (string) ($cfg['source_domain'] ?? 'rsorangetech.com'),
            'X-Timestamp' => $timestamp,
        ];

        $apiKey = trim((string) ($cfg['api_key'] ?? ''));
        $authHeader = trim((string) ($cfg['auth_header'] ?? 'Authorization'));
        if ($apiKey !== '' && $authHeader !== '') {
            $headers[$authHeader] = strcasecmp($authHeader, 'Authorization') === 0 && ! str_starts_with(strtolower($apiKey), 'bearer ')
                ? 'Bearer ' . $apiKey
                : $apiKey;
        }

        $signingSecret = (string) ($cfg['signing_secret'] ?? '');
        if ($signingSecret !== '') {
            $headers['X-Signature'] = hash_hmac('sha256', $timestamp . '.' . $jsonBody, $signingSecret);
        }

        $attempt = $log->attempt_count + 1;
        $log->update([
            'status' => 'processing',
            'attempt_count' => $attempt,
            'payload_snapshot' => $payload,
        ]);

        try {
            $timeout = max(2, (int) ($cfg['timeout_seconds'] ?? 10));
            $response = Http::timeout($timeout)
                ->withHeaders($headers)
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            $httpStatus = $response->status();

            if ($response->successful()) {
                $remoteId = data_get($response->json(), 'id')
                    ?? data_get($response->json(), 'lead_id')
                    ?? data_get($response->json(), 'reference');

                $log->update([
                    'status' => 'synced',
                    'http_status' => $httpStatus,
                    'external_reference' => $remoteId ? Str::limit((string) $remoteId, 120, '') : null,
                    'last_error' => null,
                    'next_retry_at' => null,
                    'synced_at' => now(),
                ]);

                return ['status' => 'synced', 'retryable' => false];
            }

            $isRetryable = $httpStatus === 429 || $httpStatus >= 500;
            $nextStatus = $isRetryable
                ? ($attempt >= self::MAX_ATTEMPTS ? 'dead_letter' : 'retrying')
                : 'failed_terminal';

            $log->update([
                'status' => $nextStatus,
                'http_status' => $httpStatus,
                'last_error' => Str::limit('HTTP ' . $httpStatus . ': ' . strip_tags($response->body()), 500),
                'next_retry_at' => $nextStatus === 'retrying' ? now()->addSeconds(min(3600, 60 * (2 ** ($attempt - 1)))) : null,
            ]);

            return ['status' => $nextStatus, 'retryable' => $nextStatus === 'retrying'];
        } catch (ConnectionException $e) {
            return $this->handleException($log, $attempt, $e);
        } catch (Throwable $e) {
            return $this->handleException($log, $attempt, $e);
        }
    }

    private function handleException(LeadIntegrationLog $log, int $attempt, Throwable $e): array
    {
        $nextStatus = $attempt >= self::MAX_ATTEMPTS ? 'dead_letter' : 'retrying';

        $log->update([
            'status' => $nextStatus,
            'last_error' => Str::limit($e->getMessage(), 500),
            'next_retry_at' => $nextStatus === 'retrying' ? now()->addSeconds(min(3600, 60 * (2 ** ($attempt - 1)))) : null,
        ]);

        Log::warning('AI Sales Platform sync attempt failed cleanly; local Lead preserved.', [
            'lead_id' => $log->lead_id,
            'status' => $nextStatus,
            'attempt' => $attempt,
        ]);

        return ['status' => $nextStatus, 'retryable' => $nextStatus === 'retrying'];
    }
}
