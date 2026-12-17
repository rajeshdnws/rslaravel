<?php

namespace App\Services\AiSalesPlatform;

use App\Models\Lead;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AiSalesPlatformLeadMapper
{
    public function idempotencyKey(Lead $lead): string
    {
        $domain = (string) config('services.ai_sales_platform.source_domain', 'rsorangetech.com');

        return hash('sha256', sprintf('%s|%d|%s', $domain, $lead->id, strtolower(trim((string) $lead->email))));
    }

    /**
     * Build and validate the outbound international lead payload without exposing secrets or private files.
     *
     * @throws ValidationException
     */
    public function map(Lead $lead): array
    {
        $sourceDomain = (string) config('services.ai_sales_platform.source_domain', 'rsorangetech.com');

        $payload = [
            'source_domain' => $sourceDomain,
            'market' => 'INTERNATIONAL',
            'source_type' => 'WEBSITE',
            'currency' => 'USD',
            'enquiry_type' => $this->normalizeEnquiryType((string) $lead->type),
            'country' => $lead->country ? Str::limit(trim((string) $lead->country), 100, '') : null,
            'service_interest' => $lead->subject_or_service ? Str::limit(trim((string) $lead->subject_or_service), 200, '') : null,
            'campaign_source' => $this->resolveCampaignSource($lead),
            'reference_page' => $lead->reference_page ? Str::limit(trim((string) $lead->reference_page), 500, '') : null,
            'contact' => [
                'name' => Str::limit(trim((string) $lead->name), 120, ''),
                'email' => strtolower(trim((string) $lead->email)),
                'phone' => $lead->phone ? Str::limit(trim((string) $lead->phone), 40, '') : null,
                'company' => $lead->company ? Str::limit(trim((string) $lead->company), 120, '') : null,
                'website' => $lead->website ? Str::limit(trim((string) $lead->website), 200, '') : null,
            ],
            'qualification' => [
                'project_type' => $lead->project_type ? Str::limit(trim((string) $lead->project_type), 120, '') : null,
                'budget' => $lead->budget ? Str::limit(trim((string) $lead->budget), 120, '') : null,
                'timeline' => $lead->timeline ? Str::limit(trim((string) $lead->timeline), 120, '') : null,
                'engagement_model' => $lead->engagement_model ? Str::limit(trim((string) $lead->engagement_model), 120, '') : null,
                'preferred_contact_method' => $lead->contact_method ?: 'email',
                'has_attachment' => ! empty($lead->document_path),
            ],
            'message' => Str::limit(trim((string) $lead->message), 2000, ''),
            'privacy_consent_at' => $lead->privacy_consent_at ? $lead->privacy_consent_at->toIso8601String() : null,
            'submitted_at' => ($lead->created_at ?? now())->toIso8601String(),
        ];

        Validator::make($payload, [
            'source_domain' => ['required', 'string', 'max:120'],
            'market' => ['required', 'in:INTERNATIONAL'],
            'source_type' => ['required', 'in:WEBSITE'],
            'currency' => ['required', 'in:USD'],
            'enquiry_type' => ['required', 'string', 'max:60'],
            'contact.name' => ['required', 'string', 'max:120'],
            'contact.email' => ['required', 'email', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ])->validate();

        return $payload;
    }

    private function normalizeEnquiryType(string $type): string
    {
        return match (strtolower(trim($type))) {
            'quote' => 'PROJECT_QUOTE',
            'agency' => 'AGENCY_PARTNERSHIP',
            'google_ads_lp' => 'LANDING_CONSULTATION',
            'chatbot' => 'CHATBOT_ENQUIRY',
            default => 'GENERAL_CONTACT',
        };
    }

    private function resolveCampaignSource(Lead $lead): string
    {
        if (! empty($lead->lead_source)) {
            return Str::limit(trim((string) $lead->lead_source), 160, '');
        }

        if (! empty($lead->reference_page)) {
            return 'Page: ' . Str::limit(trim((string) $lead->reference_page), 150, '');
        }

        return 'Direct Website Form';
    }
}
