@extends('site.layout')

@php
    $bp = $serviceBlueprint ?? null;
    $heroEyebrow = $bp['category'] ?? 'Global Engineering Service';
    $heroHeadline = $bp['headline'] ?? $page->title;
    $heroSubtitle = $bp['subtitle'] ?? $page->excerpt;
    $ctaCfg = $bp['cta'] ?? [];
    $ctaPrimaryHref = isset($ctaCfg['primary_route'])
        ? route($ctaCfg['primary_route'], $ctaCfg['primary_params'] ?? [])
        : route('quote');
    $ctaSecondaryHref = isset($ctaCfg['secondary_route'])
        ? route($ctaCfg['secondary_route'], $ctaCfg['secondary_params'] ?? [])
        : route('portfolio');
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $page->title, 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $page->title,
    'serviceType' => $bp['category'] ?? 'Software Engineering Service',
    'description' => $description ?? ($bp['meta_description'] ?? ($page->excerpt ?? $heroHeadline)),
    'url' => url()->current(),
    'provider' => [
        '@id' => route('home') . '#organization',
    ],
    'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE'],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $page->title,
    'url' => url()->current(),
    'isPartOf' => ['@id' => route('home') . '#website'],
    'speakable' => [
        '@type' => 'SpeakableSpecification',
        'cssSelector' => ['.sd-hero-copy h1', '.sd-excerpt', '.faq-item p'],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@if ($bp && !empty($bp['faqs']))
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($bp['faqs'])->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq['a'],
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endif
@if (! $bp)
<style>
    .sd-content-section {
        background: #f8fafc;
        padding: 64px 24px 56px;
    }
    .sd-content-wrapper {
        max-width: var(--container, 1200px);
        margin: 0 auto;
        background: transparent;
        border: none;
        padding: 0;
    }
    .sd-content {
        display: grid;
        gap: 26px;
    }
    .sd-content > section {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 38px 42px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 24px;
        align-items: start;
    }
    .sd-content > section > h2,
    .sd-content > section > h3,
    .sd-content > section > p,
    .sd-content > section > ul,
    .sd-content > section > ol,
    .sd-content > section > div {
        grid-column: 1 / -1;
    }
    .sd-content > section > h2 {
        margin: 0 0 4px;
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 800;
        line-height: 1.24;
        color: #172b4d;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .sd-content > section > h3 {
        margin: 10px 0 0;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.35;
        color: #172b4d;
    }
    .sd-content > section > p {
        margin: 0;
        font-size: 16px;
        line-height: 1.72;
        color: #475569;
    }
    .sd-content strong {
        color: #172b4d;
        font-weight: 700;
    }
    .sd-content a:not(.btn):not(.button) {
        color: #f47721;
        font-weight: 600;
        text-decoration: none;
    }
    .sd-content a:not(.btn):not(.button):hover {
        text-decoration: underline;
    }
    .sd-content > section > article {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #f47721;
        border-radius: 14px;
        padding: 24px 26px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .sd-content > section > article h3 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        color: #172b4d;
    }
    .sd-content > section > article p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.65;
        color: #475569;
    }
    .sd-content > section > ul {
        margin: 4px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 20px;
    }
    .sd-content > section > ul > li {
        position: relative;
        padding: 11px 14px 11px 36px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14.5px;
        line-height: 1.5;
        color: #1e293b;
        font-weight: 500;
    }
    .sd-content > section > ul > li::before {
        content: '✓';
        position: absolute;
        left: 13px;
        top: 10px;
        color: #f47721;
        font-weight: 800;
        font-size: 14px;
    }
    .sd-content > section > ol {
        margin: 6px 0 0;
        padding: 0;
        list-style: none;
        counter-reset: sd-step;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 20px;
    }
    .sd-content > section > ol > li {
        counter-increment: sd-step;
        position: relative;
        padding: 18px 20px 18px 56px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        font-size: 14.5px;
        line-height: 1.6;
        color: #475569;
    }
    .sd-content > section > ol > li::before {
        content: counter(sd-step, decimal-leading-zero);
        position: absolute;
        left: 16px;
        top: 18px;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #172b4d;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sd-content > section.cta-section {
        background: linear-gradient(135deg, #0d1b35 0%, #172b4d 65%, #1e355e 100%);
        border-color: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        text-align: center;
        padding: 46px 36px;
    }
    .sd-content > section.cta-section h2 {
        color: #ffffff;
        border-bottom-color: rgba(255, 255, 255, 0.12);
    }
    .sd-content > section.cta-section p {
        color: #cbd5e1;
        max-width: 680px;
        margin: 0 auto;
    }
    .sd-content > section.cta-section a.btn,
    .sd-content > section.cta-section a.button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding: 14px 32px;
        border-radius: 999px;
        background: linear-gradient(135deg, #f47721 0%, #ff8c42 100%);
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none !important;
    }
    @media (max-width: 900px) {
        .sd-content > section {
            grid-template-columns: 1fr;
            padding: 28px 22px;
        }
        .sd-content > section > ul,
        .sd-content > section > ol {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 640px) {
        .sd-content-section {
            padding: 44px 16px 40px;
        }
        .sd-content > section {
            padding: 24px 18px;
            border-radius: 16px;
        }
    }
</style>
@endif
@endpush

@section('content')
<section class="service-detail-hero">
    <div class="service-detail-container">
        <div class="sd-hero-copy">
            <nav class="sd-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('services') }}">Services</a>
                <span aria-hidden="true">/</span>
                <span>{{ $page->title }}</span>
            </nav>
            <span class="sd-eyebrow">{{ $heroEyebrow }} &bull; US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; EU</span>
            <h1>{{ $heroHeadline }}</h1>
            @if ($heroSubtitle)
                <p class="sd-excerpt">{{ $heroSubtitle }}</p>
            @endif
            @if (!empty($bp['hero_highlights']))
                <ul class="sd-highlight-list">
                    @foreach ($bp['hero_highlights'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            <div class="sd-hero-actions">
                <a href="{{ $ctaPrimaryHref }}" class="button primary">{{ $ctaCfg['primary_label'] ?? 'Request a Quote' }} <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ $ctaSecondaryHref }}" class="button premium-ghost">{{ $ctaCfg['secondary_label'] ?? 'View Our Work' }}</a>
            </div>
        </div>

        <aside class="sd-hero-panel" aria-label="Service overview card">
            <div class="sd-panel-head">
                <span class="sd-panel-tag">SERVICE SPECIFICATION</span>
                <h2>{{ $page->title }}</h2>
            </div>
            @if (!empty($bp['technologies']))
                <div class="sd-panel-block">
                    <span class="sd-panel-label">Core Stack</span>
                    <div class="sd-panel-chips">
                        @foreach (array_slice($bp['technologies'], 0, 6) as $chip)
                            <span>{{ $chip }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="sd-panel-guarantees">
                <div><strong>Delivery Scope</strong><span>Architecture, Development, QA &amp; Deployment</span></div>
                <div><strong>Governance</strong><span>Mutual NDA, Clean Git &amp; Full IP Transfer</span></div>
                <div><strong>Collaboration</strong><span>EST &bull; GMT &bull; GST &bull; AEST Overlap</span></div>
            </div>
        </aside>
    </div>
</section>

@if ($bp)
    <!-- 0. Direct Service Definition & Audience Fit (AEO Section 5A & 5D) -->
    <section class="sd-section sd-white-surface" style="padding-bottom: 52px;">
        <div class="sd-shell">
            <div class="sd-card-grid sd-two-col">
                <article class="sd-light-card">
                    <p class="eyebrow" style="margin:0;">DIRECT SERVICE DEFINITION</p>
                    <h3>What Is {{ $page->title }} &amp; What RS ORANGETECH Delivers</h3>
                    <p>{{ $bp['subtitle'] ?? $bp['excerpt'] }}</p>
                    <p>Delivered remotely by RS ORANGETECH for businesses across the USA, UK, Canada, Australia, UAE, and Europe under Mutual NDA with full source-code IP ownership.</p>
                </article>
                <article class="sd-light-card">
                    <p class="eyebrow" style="margin:0;">WHO NEEDS THIS SERVICE</p>
                    <h3>Built for Scaling Teams, Product Owners &amp; Digital Agencies</h3>
                    <p>Designed for startups launching core platforms, SMEs replacing manual spreadsheets, growing enterprises modernizing CRM/ERP or commerce workflows, and digital agencies seeking confidential technical delivery.</p>
                    <a class="sd-inline-link" href="{{ route('faq') }}">Browse technical FAQs <span aria-hidden="true">&rarr;</span></a>
                </article>
            </div>
        </div>
    </section>

    <!-- 1. Business Challenges -->
    <section class="sd-section sd-soft-surface">
        <div class="sd-shell">
            <div class="sd-section-head">
                <p class="eyebrow">BUSINESS CHALLENGES WE SOLVE</p>
                <h2>Operational bottlenecks that stall scaling teams</h2>
                <p>Common architectural and workflow issues organizations run into before bringing in dedicated engineering help.</p>
            </div>
            <div class="sd-card-grid sd-two-col">
                @foreach ($bp['challenges'] as $challenge)
                    <article class="sd-light-card">
                        <h3>{{ $challenge['title'] }}</h3>
                        <p>{{ $challenge['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 2. Our Engineering Approach -->
    <section class="sd-section sd-navy-surface">
        <div class="sd-shell">
            <div class="sd-section-head sd-head-light">
                <p class="eyebrow">OUR ENGINEERING APPROACH</p>
                <h2>How RS Orange Tech architects &amp; delivers reliably</h2>
                <p>Disciplined technical practices designed for international teams that value maintainable code over shortcuts.</p>
            </div>
            <div class="sd-card-grid sd-two-col">
                @foreach ($bp['approach'] as $pillar)
                    <article class="sd-dark-card">
                        <h3>{{ $pillar['title'] }}</h3>
                        <p>{{ $pillar['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Solutions & Deliverables + 4. Relevant Technologies -->
    <section class="sd-section sd-white-surface">
        <div class="sd-shell">
            <div class="sd-split-layout">
                <div>
                    <div class="sd-section-head sd-head-left">
                        <p class="eyebrow">SOLUTIONS &amp; DELIVERABLES</p>
                        <h2>What your team receives</h2>
                        <p>Tangible software modules, documentation, and verification workflows built around your milestones.</p>
                    </div>
                    <ul class="sd-deliverable-list">
                        @foreach ($bp['deliverables'] as $deliverable)
                            <li>{{ $deliverable }}</li>
                        @endforeach
                    </ul>
                </div>

                <aside class="sd-tech-box">
                    <p class="eyebrow">RELEVANT TECHNOLOGIES</p>
                    <h3>Tools &amp; ecosystem we pair cleanly</h3>
                    <p>Chosen for long-term hiring availability, security support, and integration compatibility.</p>
                    <div class="sd-tech-tags">
                        @foreach ($bp['technologies'] as $tech)
                            <span>{{ $tech }}</span>
                        @endforeach
                    </div>
                    <a class="sd-inline-link" href="{{ route('technologies') }}">Explore full technology stack <span aria-hidden="true">&rarr;</span></a>
                </aside>
            </div>
        </div>
    </section>

    <!-- 5. Suitable Project Examples -->
    <section class="sd-section sd-soft-surface">
        <div class="sd-shell">
            <div class="sd-section-head">
                <p class="eyebrow">SUITABLE PROJECT EXAMPLES</p>
                <h2>Representative platforms &amp; technical builds</h2>
                <p>Real engineering work from our portfolio alongside representative implementation patterns for this service.</p>
            </div>
            <div class="sd-card-grid sd-three-col">
                @if ($featuredProjects->isNotEmpty())
                    @foreach ($featuredProjects as $proj)
                        <article class="sd-light-card sd-project-card">
                            <span class="cap-tag">{{ $proj->category ?: 'Portfolio Project' }}</span>
                            <h3>{{ $proj->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $proj->excerpt), 145) }}</p>
                            @if (!empty($proj->tech_stack))
                                <div class="project-inline-tech">
                                    @foreach (array_slice(array_filter(array_map('trim', explode(',', (string) $proj->tech_stack))), 0, 4) as $stackItem)
                                        <span>{{ $stackItem }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <a class="sd-inline-link" href="{{ route('portfolio.show', $proj->slug) }}">Explore Case Study <span aria-hidden="true">&rarr;</span></a>
                        </article>
                    @endforeach
                @else
                    @foreach ($bp['fallback_projects'] as $ex)
                        <article class="sd-light-card sd-project-card">
                            <span class="cap-tag">{{ $ex['category'] }}</span>
                            <h3>{{ $ex['title'] }}</h3>
                            <p>{{ $ex['summary'] }}</p>
                            <a class="sd-inline-link" href="{{ route('portfolio') }}">Browse Portfolio <span aria-hidden="true">&rarr;</span></a>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- 6. Engagement Models -->
    <section class="sd-section sd-white-surface">
        <div class="sd-shell">
            <div class="sd-section-head">
                <p class="eyebrow">ENGAGEMENT MODELS</p>
                <h2>Flexible ways to collaborate with our engineers</h2>
                <p>Choose the structure that aligns best with your roadmap clarity, internal engineering capacity, and budget governance.</p>
            </div>
            <div class="sd-card-grid sd-three-col">
                @foreach ($bp['engagement_models'] as $model)
                    <article class="sd-engagement-card">
                        <h3>{{ $model['name'] }}</h3>
                        <p>{{ $model['best_for'] }}</p>
                        <a class="sd-inline-link" href="{{ route('quote') }}">Discuss this model <span aria-hidden="true">&rarr;</span></a>
                    </article>
                @endforeach
            </div>

            <div class="sd-card-grid sd-two-col" style="margin-top: 26px;">
                <article class="sd-light-card">
                    <p class="eyebrow" style="margin:0;">DEVELOPMENT PROCESS</p>
                    <h3>Discovery &rarr; Architecture &rarr; Build &rarr; QA &rarr; Launch &amp; Support</h3>
                    <p>Every engagement moves through scoped discovery, clean schema/API design, modular development, automated feature testing, staged deployment, and optional ongoing maintenance.</p>
                </article>
                <article class="sd-light-card">
                    <p class="eyebrow" style="margin:0;">PROJECT ENGAGEMENT &amp; QUOTATION</p>
                    <h3>Remote Global Collaboration &amp; Transparent Scoping</h3>
                    <p>Collaborate in overlapping US EST, UK GMT, UAE GST, or Australian AEST windows via Slack, Teams, Jira, and Git. Share your workflows and target integrations on <a href="{{ route('quote') }}" style="color:#f47721;font-weight:700;">Request a Quote</a> for an indicative USD or local-currency estimate.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- 7. Service FAQs -->
    <section class="sd-section sd-soft-surface">
        <div class="sd-shell">
            <div class="sd-faq-grid">
                <div class="sd-section-head sd-head-left">
                    <p class="eyebrow">FREQUENTLY ASKED QUESTIONS</p>
                    <h2>Questions teams ask before starting</h2>
                    <p>Transparent answers on technical handover, communication cadence, intellectual property, and post-launch maintenance.</p>
                </div>
                <div class="faq-list">
                    @foreach ($bp['faqs'] as $faq)
                        <details class="faq-item" @if ($loop->first) open @endif>
                            <summary>{{ $faq['q'] }}</summary>
                            <p>{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Strong Project Enquiry CTA -->
    <section class="sd-section sd-cta-band">
        <div class="sd-shell sd-cta-inner">
            <div>
                <p class="eyebrow">DISCUSS YOUR PROJECT WITH OUR DEVELOPMENT TEAM</p>
                <h2>{{ $ctaCfg['heading'] ?? 'Ready to Engineer Your Next Release?' }}</h2>
                <p>{{ $ctaCfg['summary'] ?? 'Share your project scope, stack preferences, or technical challenge with our team.' }}</p>
            </div>
            <div class="sd-hero-actions">
                <a href="{{ $ctaPrimaryHref }}" class="button primary">{{ $ctaCfg['primary_label'] ?? 'Request a Quote' }} <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('agency-partners') }}" class="button premium-ghost">For Digital Agencies</a>
            </div>
        </div>
    </section>
@else
    @php
        $cleanServiceContent = trim(preg_replace('/<\/?main\b[^>]*>/i', '', (string) ($content ?? '')) ?? (string) ($content ?? ''));
        if ($cleanServiceContent !== '' && ! preg_match('/<section\b/i', $cleanServiceContent)) {
            $cleanServiceContent = '<section>' . $cleanServiceContent . '</section>';
        }
    @endphp
    <section class="sd-content-section">
        <div class="sd-content-wrapper">
            <div class="sd-content">
                {!! $cleanServiceContent !!}
            </div>
        </div>
    </section>
@endif

<section class="sd-section sd-soft-surface" style="padding-top: 48px; padding-bottom: 64px;">
    @include('site.partials.capability-crosslinks', [
        'dark' => false,
        'heading' => 'Explore Related Engineering Services',
        'relatedPages' => $relatedPages ?? collect(),
        'featuredProjects' => $featuredProjects ?? collect(),
    ])
</section>

@if (! $bp)
    @include('site.partials.lead-cta')
@endif
@endsection
