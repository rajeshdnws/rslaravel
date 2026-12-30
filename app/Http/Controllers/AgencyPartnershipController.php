<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\PortfolioProject;
use App\Services\LeadNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AgencyPartnershipController extends Controller
{
    public function show(): View
    {
        $projects = PortfolioProject::query()
            ->where('status', 'published')
            ->where('featured', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);

        if ($projects->isEmpty()) {
            $projects = PortfolioProject::query()
                ->where('status', 'published')
                ->orderBy('sort_order')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);
        }

        if ($projects->isEmpty()) {
            $projects = collect(config('site.projects'))->map(function (array $project) {
                return (object) [
                    'title' => $project['title'],
                    'category' => $project['category'],
                    'image' => $project['image'],
                    'body' => $project['body'],
                    'tech' => $project['tech'] ?? [],
                    'url' => $project['url'] ?? route('portfolio'),
                ];
            });
        }

        return view('site.agency-partners', [
            'title' => 'Software Development Agency Partnership Program | RS Orange Tech',
            'description' => 'Have clients with software development requirements? Partner with RS Orange Tech for reliable web, eCommerce, CRM, ERP and AI development project delivery.',
            'canonical' => route('agency-partners'),
            'projects' => $projects,
        ]);
    }

    public function submit(Request $request, LeadNotificationService $leadNotifications): RedirectResponse
    {
        if ($leadNotifications->isSpam($request, ['name', 'company_name', 'agency_name', 'project_description', 'message', 'additional_information'])) {
            return back()->with('status', 'Thanks. Your partnership and project submission has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company_name' => ['required_without:agency_name', 'nullable', 'string', 'max:120'],
            'agency_name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'string', 'max:200'],
            'country' => ['nullable', 'string', 'max:100'],
            'partner_type' => ['nullable', 'string', 'max:100'],
            'partnership_model' => ['nullable', 'string', 'max:120'],
            'project_type' => ['required_without:services', 'nullable', 'string', 'max:120'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'max:120'],
            'estimated_budget' => ['nullable', 'string', 'max:120'],
            'expected_start_date' => ['nullable', 'string', 'max:120'],
            'engagement' => ['nullable', 'string', 'max:120'],
            'project_description' => ['required_without:message', 'nullable', 'string', 'max:3000'],
            'message' => ['nullable', 'string', 'max:3000'],
            'additional_information' => ['nullable', 'string', 'max:2000'],
        ], [
            'company_name.required_without' => 'Please provide your company or agency name.',
            'project_type.required_without' => 'Please select the client project type.',
            'project_description.required_without' => 'Please describe the client project requirements.',
        ]);

        $companyName = trim((string) ($validated['company_name'] ?? $validated['agency_name'] ?? ''));
        $partnershipModel = trim((string) ($validated['partnership_model'] ?? $validated['engagement'] ?? ''));
        $projectType = trim((string) ($validated['project_type'] ?? ''));
        $projectDescription = trim((string) ($validated['project_description'] ?? $validated['message'] ?? ''));
        $additionalInfo = trim((string) ($validated['additional_information'] ?? ''));

        $services = array_values(array_filter($validated['services'] ?? []));
        $subjectOrService = ! empty($services)
            ? implode(', ', $services)
            : ($projectType !== '' ? $projectType : 'Partnership & Project Inquiry');

        $messageLines = [];
        if (! empty($validated['partner_type'])) {
            $messageLines[] = 'Partner Type: ' . $validated['partner_type'];
        }
        if ($partnershipModel !== '') {
            $messageLines[] = 'Partnership Model: ' . $partnershipModel;
        }
        if ($projectType !== '') {
            $messageLines[] = 'Project Type: ' . $projectType;
        }
        if (! empty($validated['website'])) {
            $messageLines[] = 'Website: ' . $validated['website'];
        }
        if (! empty($validated['country'])) {
            $messageLines[] = 'Country: ' . $validated['country'];
        }
        $messageLines[] = '';
        $messageLines[] = "Project Description:\n" . $projectDescription;
        if ($additionalInfo !== '') {
            $messageLines[] = "\nAdditional Information:\n" . $additionalInfo;
        }

        $referer = $request->headers->get('referer') ?? url()->previous();
        $leadSource = $request->query('utm_source')
            ?: ($request->query('source') ?: ($referer ? 'Page Referer: ' . (parse_url($referer, PHP_URL_PATH) ?: $referer) : 'Agency Partnership Form'));

        $lead = Lead::create([
            'type' => 'agency',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $companyName,
            'website' => $validated['website'] ?? null,
            'country' => $validated['country'] ?? null,
            'project_type' => $projectType !== '' ? $projectType : null,
            'subject_or_service' => $subjectOrService,
            'budget' => $validated['estimated_budget'] ?? null,
            'timeline' => $validated['expected_start_date'] ?? null,
            'engagement_model' => $partnershipModel !== '' ? $partnershipModel : null,
            'message' => implode("\n", $messageLines),
            'reference_page' => $referer,
            'lead_source' => Str::limit($leadSource, 160, ''),
        ]);

        $leadNotifications->notify($lead, true);

        return back()->with('status', 'Thanks. Your partnership and project submission has been received. A confirmation email has been sent, and our engineering leads will contact you shortly.');
    }
}
