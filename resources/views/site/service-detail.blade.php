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
                <p class="eyebrow">START YOUR PROJECT</p>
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
    <section class="sd-content-section">
        <div class="sd-content-wrapper">
            <div class="sd-content">
                {!! $content !!}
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
