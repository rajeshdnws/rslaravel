<?php

namespace Tests\Feature;

use App\Jobs\SyncLeadToAiSalesPlatformJob;
use App\Models\Lead;
use App\Models\LeadIntegrationLog;
use App\Services\AiSalesPlatform\AiSalesPlatformLeadMapper;
use App\Services\AiSalesPlatform\AiSalesPlatformSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class Phase9AiSalesPlatformIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_integration_is_disabled_by_default_and_never_exposes_secrets(): void
    {
        Mail::fake();
        Queue::fake();
        Http::fake();

        $this->assertFalse(app(AiSalesPlatformSyncService::class)->isConfigured());

        $response = $this->withServerVariables(['REMOTE_ADDR' => '10.90.1.1'])->post('/quote-requests/', [
            'form_version' => 'v2',
            'name' => 'International Buyer',
            'email' => 'buyer@globalcorp.us',
            'country' => 'United States',
            'service' => 'Custom Software Development',
            'message' => 'Need a custom SaaS dashboard.',
            'privacy_consent' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('leads', ['email' => 'buyer@globalcorp.us']);
        $this->assertSame(0, LeadIntegrationLog::count());
        Queue::assertNothingPushed();
        Http::assertNothingSent();

        // Confirm secrets / endpoint configs are never rendered publicly on quote/contact HTML
        Config::set('services.ai_sales_platform.api_key', 'secret-token-never-expose');
        Config::set('services.ai_sales_platform.signing_secret', 'hmac-secret-never-expose');

        $html = $this->get('/quote-requests/')->assertOk()->getContent();
        $this->assertStringNotContainsString('secret-token-never-expose', $html);
        $this->assertStringNotContainsString('hmac-secret-never-expose', $html);
    }

    public function test_enabled_flag_without_verified_https_endpoint_does_not_execute(): void
    {
        Http::fake();
        Config::set('services.ai_sales_platform.enabled', true);
        Config::set('services.ai_sales_platform.base_url', null);
        Config::set('services.ai_sales_platform.intake_endpoint', null);

        $this->assertFalse(app(AiSalesPlatformSyncService::class)->isConfigured());

        // Non-HTTPS URL must also be rejected
        Config::set('services.ai_sales_platform.base_url', 'http://insecure.example.com');
        Config::set('services.ai_sales_platform.intake_endpoint', '/test-path');
        $this->assertFalse(app(AiSalesPlatformSyncService::class)->isConfigured());

        Http::assertNothingSent();
    }

    public function test_mapper_outputs_recommended_international_metadata_without_exposing_attachments(): void
    {
        $lead = Lead::create([
            'type' => 'quote',
            'name' => 'Claire Bennet',
            'email' => 'CLAIRE@LONDOFINTECH.CO.UK',
            'phone' => '+44 20 7946 0958',
            'company' => 'London FinTech Ltd',
            'website' => 'https://londonfintech.co.uk',
            'country' => 'United Kingdom',
            'subject_or_service' => 'Laravel / SaaS Platform Development',
            'project_type' => 'Web Application / Portal',
            'budget' => '$15,000 - $35,000 USD',
            'timeline' => 'Within 1 month',
            'engagement_model' => 'Dedicated Engineering Team',
            'lead_source' => 'Campaign: uk-saas',
            'reference_page' => 'https://rsorangetech.com/laravel-development/',
            'document_path' => 'leads/confidential-brief.pdf',
            'message' => 'API portal modernization scope.',
            'privacy_consent_at' => now(),
        ]);

        $payload = app(AiSalesPlatformLeadMapper::class)->map($lead);

        $this->assertSame('rsorangetech.com', $payload['source_domain']);
        $this->assertSame('INTERNATIONAL', $payload['market']);
        $this->assertSame('WEBSITE', $payload['source_type']);
        $this->assertSame('USD', $payload['currency']);
        $this->assertSame('PROJECT_QUOTE', $payload['enquiry_type']);
        $this->assertSame('United Kingdom', $payload['country']);
        $this->assertSame('Laravel / SaaS Platform Development', $payload['service_interest']);
        $this->assertSame('Campaign: uk-saas', $payload['campaign_source']);
        $this->assertSame('claire@londofintech.co.uk', $payload['contact']['email']);
        $this->assertTrue($payload['qualification']['has_attachment']);
        $this->assertArrayNotHasKey('document_path', $payload['qualification']);
        $this->assertStringNotContainsString('leads/confidential-brief.pdf', json_encode($payload));
    }

    public function test_server_to_server_sync_signs_requests_deduplicates_and_handles_outages(): void
    {
        Config::set('services.ai_sales_platform.enabled', true);
        Config::set('services.ai_sales_platform.base_url', 'https://sales.example.test');
        Config::set('services.ai_sales_platform.intake_endpoint', '/api/test-intake');
        Config::set('services.ai_sales_platform.api_key', 'test-api-key');
        Config::set('services.ai_sales_platform.signing_secret', 'test-hmac-secret');

        $lead = Lead::create([
            'type' => 'quote',
            'name' => 'Alex Turner',
            'email' => 'alex@turner.ca',
            'country' => 'Canada',
            'subject_or_service' => 'AI & Workflow Automation',
            'lead_source' => 'Direct Quote Form',
            'message' => 'Workflow automation project.',
        ]);

        $syncService = app(AiSalesPlatformSyncService::class);

        // 1. Simulated temporary outage (503) followed by 201 recovery on retry
        Http::fake([
            'https://sales.example.test/api/test-intake' => Http::sequence()
                ->push('Service Unavailable', 503)
                ->push(['id' => 'CRM-LEAD-8821'], 201),
        ]);

        $firstResult = $syncService->sync($lead);
        $this->assertSame('retrying', $firstResult['status']);
        $this->assertTrue($firstResult['retryable']);

        $log = LeadIntegrationLog::where('lead_id', $lead->id)->firstOrFail();
        $this->assertSame('retrying', $log->status);
        $this->assertSame(1, $log->attempt_count);
        $idempotencyKey = $log->idempotency_key;

        // 2. Retry succeeds (201) -> synced, verifies HMAC signature & same Idempotency-Key
        $secondResult = $syncService->sync($lead);
        $this->assertSame('synced', $secondResult['status']);
        $this->assertFalse($secondResult['retryable']);

        Http::assertSent(function ($request) use ($idempotencyKey) {
            return $request->hasHeader('X-Signature')
                && $request->hasHeader('X-Timestamp')
                && $request->header('Idempotency-Key')[0] === $idempotencyKey
                && $request->header('X-Source-Domain')[0] === 'rsorangetech.com'
                && $request->header('Authorization')[0] === 'Bearer test-api-key';
        });

        $log->refresh();
        $this->assertSame('synced', $log->status);
        $this->assertSame(2, $log->attempt_count);
        $this->assertSame('CRM-LEAD-8821', $log->external_reference);
        $this->assertNotNull($log->synced_at);

        // 3. Duplicate protection: subsequent call skips cleanly without extra HTTP call (total stays 2)
        $duplicateResult = $syncService->sync($lead);
        $this->assertSame('synced', $duplicateResult['status']);
        Http::assertSentCount(2);
    }
}
