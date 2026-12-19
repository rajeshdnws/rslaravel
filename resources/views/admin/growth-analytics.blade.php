@extends('admin.layout', ['heading' => 'Organic Growth & Attribution', 'title' => 'Organic Growth Analytics'])

@section('content')
<x-admin.page-header
    eyebrow="International SEO & Lead Attribution"
    title="Organic Growth & Lead Analytics"
    subtitle="First-party enquiry attribution across international markets, service landing pages, and lead sources from your ERP database."
>
    <x-slot:actions>
        <form method="GET" action="{{ route('admin.seo.growth') }}" style="display:flex; gap:8px; align-items:center; margin:0;">
            <label for="period" style="font-size:12px; font-weight:700; color:var(--muted);">Window</label>
            <select id="period" name="period" onchange="this.form.submit()" style="min-height:36px; font-size:13px;">
                <option value="7" @selected($periodKey === '7')>Last 7 days</option>
                <option value="30" @selected($periodKey === '30')>Last 30 days</option>
                <option value="90" @selected($periodKey === '90')>Last 90 days</option>
                <option value="365" @selected($periodKey === '365')>Last 12 months</option>
                <option value="all" @selected($periodKey === 'all')>All time</option>
            </select>
        </form>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.leads') }}">Manage Leads</a>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.seo') }}">SEO Settings</a>
    </x-slot:actions>
</x-admin.page-header>

<section class="metric-grid" style="margin-bottom:20px;">
    <x-admin.stat-card
        label="Total Website Leads"
        :value="number_format($totalLeads)"
        meta="Captured enquiries in selected window"
        icon="users"
        tone="orange"
        :href="route('admin.leads')"
    />
    <x-admin.stat-card
        label="International Enquiries"
        :value="number_format($internationalLeadsCount)"
        :meta="$totalLeads > 0 ? round(($internationalLeadsCount / $totalLeads) * 100, 1) . '% non-India origin' : 'No enquiries in window'"
        icon="globe"
        tone="blue"
    />
    <x-admin.stat-card
        label="Organic & AI Search Leads"
        :value="number_format($organicLeadsCount)"
        meta="Attributed via search/AI referrer or organic source"
        icon="trending-up"
        tone="green"
    />
    <x-admin.stat-card
        label="Qualified / Won"
        :value="number_format($qualifiedOrWonCount)"
        meta="Pipeline progression from submitted leads"
        icon="check-circle"
        tone="amber"
    />
</section>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:18px; margin-bottom:20px;">
    <x-admin.card title="Attribution Channels" subtitle="Grouped from captured lead_source & UTM referrer metadata">
        <x-admin.table>
            <thead>
                <tr>
                    <th>Channel</th>
                    <th style="text-align:right;">Leads</th>
                    <th style="text-align:right;">Share</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($channelBreakdown as $row)
                    <tr>
                        <td><strong>{{ $row['label'] }}</strong></td>
                        <td style="text-align:right;">{{ number_format($row['count']) }}</td>
                        <td style="text-align:right;">{{ $row['share'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
    </x-admin.card>

    <x-admin.card title="Enquiries by Country" subtitle="Target markets: US, UK, CA, AU, UAE & Europe">
        @if ($topCountries->isEmpty())
            <p style="font-size:13px; color:var(--muted);">No country breakdown available in this period.</p>
        @else
            <x-admin.table>
                <thead>
                    <tr>
                        <th>Country</th>
                        <th style="text-align:right;">Leads</th>
                        <th style="text-align:right;">Share</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topCountries as $row)
                        <tr>
                            <td><strong>{{ $row['label'] }}</strong></td>
                            <td style="text-align:right;">{{ number_format($row['count']) }}</td>
                            <td style="text-align:right;">{{ $row['share'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        @endif
    </x-admin.card>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:18px; margin-bottom:20px;">
    <x-admin.card title="Top Converting Landing Pages" subtitle="Entry or submission URL recorded in reference_page">
        @if ($topReferencePages->isEmpty())
            <p style="font-size:13px; color:var(--muted);">No page attribution recorded in this period.</p>
        @else
            <x-admin.table>
                <thead>
                    <tr>
                        <th>Page Path / Reference</th>
                        <th style="text-align:right;">Leads</th>
                        <th style="text-align:right;">Share</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topReferencePages as $row)
                        <tr>
                            <td style="word-break:break-word;"><code>{{ $row['label'] }}</code></td>
                            <td style="text-align:right;">{{ number_format($row['count']) }}</td>
                            <td style="text-align:right;">{{ $row['share'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        @endif
    </x-admin.card>

    <x-admin.card title="Service & Solution Demand" subtitle="Requested services from enquiry forms">
        @if ($topServices->isEmpty())
            <p style="font-size:13px; color:var(--muted);">No service requests recorded in this period.</p>
        @else
            <x-admin.table>
                <thead>
                    <tr>
                        <th>Service / Subject</th>
                        <th style="text-align:right;">Leads</th>
                        <th style="text-align:right;">Share</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topServices as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td style="text-align:right;">{{ number_format($row['count']) }}</td>
                            <td style="text-align:right;">{{ $row['share'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        @endif
    </x-admin.card>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:18px; margin-bottom:20px;">
    <x-admin.card title="Indicative Budget Distribution" subtitle="Reported budget tiers on discovery enquiries">
        @if ($budgetBreakdown->isEmpty())
            <p style="font-size:13px; color:var(--muted);">No budget selections recorded yet.</p>
        @else
            <x-admin.table>
                <thead>
                    <tr>
                        <th>Budget Tier</th>
                        <th style="text-align:right;">Leads</th>
                        <th style="text-align:right;">Share</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($budgetBreakdown as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td style="text-align:right;">{{ number_format($row['count']) }}</td>
                            <td style="text-align:right;">{{ $row['share'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        @endif
    </x-admin.card>

    <x-admin.card title="Indexed Asset Inventory & External Telemetry" subtitle="Live CMS counts & Search Console / GA4 setup status">
        <x-admin.table>
            <tbody>
                <tr>
                    <td>Service Landing Blueprints (<code>config/service_pages.php</code>)</td>
                    <td style="text-align:right;"><strong>{{ $assetInventory['service_blueprints'] }}</strong></td>
                </tr>
                <tr>
                    <td>Industry Landing Blueprints (<code>config/industry_pages.php</code>)</td>
                    <td style="text-align:right;"><strong>{{ $assetInventory['industry_blueprints'] }}</strong></td>
                </tr>
                <tr>
                    <td>Published CMS Pages</td>
                    <td style="text-align:right;"><strong>{{ $assetInventory['published_pages'] }}</strong></td>
                </tr>
                <tr>
                    <td>Published Technical Articles</td>
                    <td style="text-align:right;"><strong>{{ $assetInventory['published_posts'] }}</strong></td>
                </tr>
                <tr>
                    <td>Case Studies / Portfolio Projects</td>
                    <td style="text-align:right;"><strong>{{ $assetInventory['portfolio_projects'] }}</strong></td>
                </tr>
                <tr>
                    <td>GA4 / GTM DataLayer Events</td>
                    <td style="text-align:right;">
                        <span style="font-weight:700; color:{{ $gaConfigured ? '#059669' : '#B45309' }};">
                            {{ $gaConfigured ? 'Container Configured' : 'Events Emitted (Add GA4/GTM ID)' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>Google Search Console Impressions / Clicks</td>
                    <td style="text-align:right; color:var(--muted);">
                        {{ $gscConfigured ? 'Verification set — review weekly in GSC' : 'External property — monitor in GSC' }}
                    </td>
                </tr>
            </tbody>
        </x-admin.table>
    </x-admin.card>
</div>

<x-admin.card title="Recent Enquiries & Attribution Log" subtitle="Latest 12 submissions captured across international & service landing pages">
    @if ($recentLeads->isEmpty())
        <p style="font-size:13px; color:var(--muted);">No leads recorded in the selected window.</p>
    @else
        <x-admin.table>
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Country</th>
                    <th>Service / Scope</th>
                    <th>Reference Page</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentLeads as $lead)
                    <tr>
                        <td>
                            <strong>{{ $lead->name }}</strong>
                            @if ($lead->company)
                                <div style="font-size:12px; color:var(--muted);">{{ $lead->company }}</div>
                            @endif
                        </td>
                        <td>{{ $lead->country ?: '—' }}</td>
                        <td>{{ $lead->subject_or_service ?: ($lead->project_type ?: '—') }}</td>
                        <td><code>{{ $lead->reference_page ?: '—' }}</code></td>
                        <td>{{ $lead->lead_source ?: 'website' }}</td>
                        <td>{{ ucfirst((string) ($lead->status ?: 'new')) }}</td>
                        <td style="white-space:nowrap;">{{ $lead->created_at?->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
    @endif
</x-admin.card>
@endsection
