<?php

namespace App\Services;

use App\Jobs\SyncLeadToAiSalesPlatformJob;
use App\Mail\LeadConfirmation;
use App\Mail\LeadNotification;
use App\Models\Lead;
use App\Models\SiteSetting;
use App\Services\AiSalesPlatform\AiSalesPlatformSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LeadNotificationService
{
    /**
     * Check honeypot and known spam patterns across public lead forms.
     */
    public function isSpam(Request $request, array $textFields = ['name', 'subject', 'message']): bool
    {
        if ($request->filled('my_custom_country_verify')) {
            return true;
        }

        $name = (string) $request->input('name', '');
        if (str_contains($name, 'MichaeleresY')) {
            return true;
        }

        foreach ($textFields as $field) {
            if (stripos((string) $request->input($field, ''), 'Jackpot') !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve lead notification recipient using config cache safely before database settings fallback.
     */
    public function receiverEmail(): string
    {
        $configured = config('site.lead_receiver');
        if (is_string($configured) && trim($configured) !== '') {
            return trim($configured);
        }

        $settingEmail = SiteSetting::where('key', 'contact_email')->value('value');
        if (is_string($settingEmail) && trim($settingEmail) !== '') {
            return trim($settingEmail);
        }

        return 'info@rsorangetech.com';
    }

    /**
     * Dispatch admin lead alert (and optional submitter confirmation) after the HTTP response.
     */
    public function notify(Lead $lead, bool $sendConfirmation = true): void
    {
        defer(function () use ($lead, $sendConfirmation): void {
            Mail::to($this->receiverEmail())->send(new LeadNotification($lead));

            if ($sendConfirmation && filter_var($lead->email, FILTER_VALIDATE_EMAIL)) {
                Mail::to($lead->email)->send(new LeadConfirmation($lead));
            }
        });

        $syncService = app(AiSalesPlatformSyncService::class);
        if ($syncService->shouldSyncLead($lead)) {
            $syncService->prepareLog($lead);
            SyncLeadToAiSalesPlatformJob::dispatch($lead->id)->afterCommit();
        }
    }
}
