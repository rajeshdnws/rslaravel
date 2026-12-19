<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Post;
use App\Models\PortfolioProject;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class GrowthAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', '30');
        $days = match ($period) {
            '7' => 7,
            '30' => 30,
            '90' => 90,
            '365' => 365,
            'all' => null,
            default => 30,
        };
        $periodKey = $days === null ? 'all' : (string) $days;

        $baseQuery = Lead::query();
        if ($days !== null) {
            $baseQuery->where('created_at', '>=', now()->subDays($days));
        }

        $leads = (clone $baseQuery)->latest('id')->get([
            'id',
            'type',
            'name',
            'email',
            'company',
            'country',
            'subject_or_service',
            'budget',
            'reference_page',
            'lead_source',
            'engagement_model',
            'project_type',
            'status',
            'created_at',
        ]);

        $totalLeads = $leads->count();

        $internationalLeads = $leads->filter(function (Lead $lead): bool {
            $country = strtolower(trim((string) $lead->country));

            return $country !== '' && ! in_array($country, ['india', 'in'], true);
        });

        $channelBreakdown = $this->groupByChannel($leads);
        $organicLeadsCount = ($channelBreakdown->get('Organic & AI Search', ['count' => 0])['count'] ?? 0);

        $qualifiedOrWonCount = $leads->filter(function (Lead $lead): bool {
            return in_array(strtolower(trim((string) $lead->status)), ['qualified', 'proposal', 'won', 'converted'], true);
        })->count();

        $topCountries = $this->tallyColumn($leads, 'country', 'Unspecified / Legacy', 8);
        $topServices = $this->tallyColumn($leads, 'subject_or_service', 'General Project Enquiry', 8);
        $topReferencePages = $this->tallyColumn($leads, 'reference_page', 'Direct / Unattributed', 8);
        $budgetBreakdown = $this->tallyColumn($leads, 'budget', 'Not specified', 8);
        $statusBreakdown = $this->tallyColumn($leads, 'status', 'new', 8);

        $assetInventory = [
            'service_blueprints' => count(config('service_pages.pages', [])),
            'industry_blueprints' => count(config('industry_pages.industries', [])),
            'published_pages' => Page::where('status', 'published')->count(),
            'published_posts' => Post::where('status', 'published')->count(),
            'portfolio_projects' => PortfolioProject::count(),
        ];

        $gscConfigured = filled(config('services.google.site_verification') ?? env('GOOGLE_SITE_VERIFICATION'));
        $gaConfigured = filled(config('services.analytics.ga4_id') ?? env('GA4_MEASUREMENT_ID')) || filled(env('GTM_CONTAINER_ID'));

        return view('admin.growth-analytics', [
            'periodKey' => $periodKey,
            'totalLeads' => $totalLeads,
            'internationalLeadsCount' => $internationalLeads->count(),
            'organicLeadsCount' => $organicLeadsCount,
            'qualifiedOrWonCount' => $qualifiedOrWonCount,
            'channelBreakdown' => $channelBreakdown,
            'topCountries' => $topCountries,
            'topServices' => $topServices,
            'topReferencePages' => $topReferencePages,
            'budgetBreakdown' => $budgetBreakdown,
            'statusBreakdown' => $statusBreakdown,
            'recentLeads' => $leads->take(12),
            'assetInventory' => $assetInventory,
            'gscConfigured' => $gscConfigured,
            'gaConfigured' => $gaConfigured,
        ]);
    }

    private function groupByChannel(Collection $leads): Collection
    {
        $buckets = [
            'Organic & AI Search' => 0,
            'Campaign / UTM' => 0,
            'Referral / Partner' => 0,
            'Direct / Website' => 0,
        ];

        foreach ($leads as $lead) {
            $source = strtolower(trim((string) $lead->lead_source));

            if ($source === '' || $source === 'website' || str_contains($source, 'direct')) {
                $buckets['Direct / Website']++;
            } elseif (
                str_contains($source, 'organic')
                || str_contains($source, 'google')
                || str_contains($source, 'bing')
                || str_contains($source, 'duckduckgo')
                || str_contains($source, 'perplexity')
                || str_contains($source, 'chatgpt')
                || str_contains($source, 'search')
            ) {
                $buckets['Organic & AI Search']++;
            } elseif (str_contains($source, 'utm') || str_contains($source, 'cpc') || str_contains($source, 'campaign')) {
                $buckets['Campaign / UTM']++;
            } else {
                $buckets['Referral / Partner']++;
            }
        }

        $total = max(1, $leads->count());

        return collect($buckets)->map(function (int $count, string $label) use ($total): array {
            return [
                'label' => $label,
                'count' => $count,
                'share' => round(($count / $total) * 100, 1),
            ];
        });
    }

    private function tallyColumn(Collection $leads, string $column, string $fallback, int $limit): Collection
    {
        $total = max(1, $leads->count());

        return $leads
            ->groupBy(function (Lead $lead) use ($column, $fallback): string {
                $val = trim((string) data_get($lead, $column));

                return $val !== '' ? $val : $fallback;
            })
            ->map(function (Collection $group, string $label) use ($total): array {
                $count = $group->count();

                return [
                    'label' => $label,
                    'count' => $count,
                    'share' => round(($count / $total) * 100, 1),
                ];
            })
            ->sortByDesc('count')
            ->take($limit)
            ->values();
    }
}
