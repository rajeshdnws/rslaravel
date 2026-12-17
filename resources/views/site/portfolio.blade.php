@extends('site.layout')

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Portfolio', 'url' => route('portfolio')],
    ],
])
<style>
    /* Premium Page Header */
    .premium-page-hero {
        background: linear-gradient(135deg, #0D1B35 0%, #172B4D 62%, #1E355E 100%);
        padding: 72px 24px 76px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .premium-page-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 82% 18%, rgba(244, 119, 33, 0.16) 0%, transparent 48%);
        pointer-events: none;
    }
    .hero-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(244, 119, 33, 0.14);
        border: 1px solid rgba(244, 119, 33, 0.34);
        border-radius: 999px;
        color: #ffb985;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 20px;
    }
    .premium-page-hero h1 {
        font-size: clamp(34px, 4.4vw, 52px);
        font-weight: 800;
        line-height: 1.12;
        margin: 0 0 18px;
        color: #ffffff;
    }
    .premium-page-hero h1 span {
        color: #ff8c42;
    }
    .premium-page-hero p {
        font-size: 18px;
        color: #cbd5e1;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* Premium Portfolio Showcase */
    .premium-portfolio-section {
        padding: 80px 20px;
        background: #f8fafc;
    }
    .premium-portfolio-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        justify-content: center;
        margin-bottom: 60px;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }
    .premium-portfolio-filters button {
        padding: 10px 24px;
        background: #fff;
        border: 1px solid rgba(15,23,42,0.08);
        border-radius: 100px;
        font-size: 15px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.3s ease;
    }
    .premium-portfolio-filters button:hover,
    .premium-portfolio-filters button.is-active {
        background: #ff6b1a;
        color: #fff;
        border-color: #ff6b1a;
        box-shadow: 0 4px 12px rgba(255, 107, 26, 0.3);
    }
    
    .premium-portfolio-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
        gap: 40px;
    }
    
    .premium-portfolio-card {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
    }
    .premium-portfolio-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border-color: rgba(255, 107, 26, 0.2);
    }
    .portfolio-image-wrapper {
        position: relative;
        width: 100%;
        height: 240px;
        overflow: hidden;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .portfolio-image-wrapper picture {
        display: contents;
    }
    .portfolio-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .premium-portfolio-card:hover .portfolio-image-wrapper img {
        transform: scale(1.05);
    }
    .portfolio-content {
        padding: 32px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .portfolio-category {
        font-size: 13px;
        font-weight: 700;
        color: #ff6b1a;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }
    .portfolio-title {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px;
        line-height: 1.3;
    }
    .portfolio-body {
        font-size: 16px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 24px;
        flex-grow: 1;
    }
    .portfolio-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .portfolio-tags span {
        background: rgba(255, 107, 26, 0.08);
        color: #ea580c;
        padding: 4px 12px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 600;
    }
    .portfolio-cta-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .premium-portfolio-card:hover .portfolio-cta-link {
        color: #ff6b1a;
    }
    .portfolio-cta-link svg {
        transition: transform 0.3s ease;
    }
    .premium-portfolio-card:hover .portfolio-cta-link svg {
        transform: translateX(4px);
    }

    /* Premium Process Section */
    .premium-process-section {
        padding: 100px 20px;
        background: #ffffff;
        border-top: 1px solid rgba(15,23,42,0.05);
    }
    .process-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
    }
    .process-step {
        padding: 40px;
        background: #ffffff;
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 107, 26, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        transition: all 0.4s ease;
    }
    .process-step:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 40px rgba(255, 107, 26, 0.12);
        border-color: rgba(255, 107, 26, 0.4);
    }
    .process-step::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(180deg, #ff6b1a, #ff8c42);
        opacity: 1;
    }
    .process-step-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }
    .step-number {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        height: 44px;
        padding: 0 10px;
        border-radius: 12px;
        background: rgba(244, 119, 33, 0.12);
        border: 1px solid rgba(244, 119, 33, 0.28);
        font-size: 20px;
        font-weight: 800;
        color: #f47721;
        line-height: 1;
        margin: 0;
    }
    .process-step h3 {
        font-size: 22px;
        font-weight: 800;
        color: #172b4d;
        margin: 0;
        line-height: 1.25;
    }
    .process-step p {
        font-size: 15.5px;
        color: #475569;
        line-height: 1.65;
        margin: 0;
    }

    /* Premium CTA Section */
    .premium-cta-section {
        background: #0f172a;
        max-width: 1120px;
        margin: 40px auto 72px;
        padding: 64px 28px;
        text-align: center;
    }
    .cta-content {
        max-width: 800px;
        margin: 0 auto;
        background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.01) 100%);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 32px;
        padding: 60px 40px;
        backdrop-filter: blur(20px);
    }
    .cta-headline {
        color: #fff;
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 20px;
    }
    .cta-description {
        color: #94a3b8;
        font-size: 18px;
        margin-bottom: 40px;
    }
    .cta-actions .cta-button {
        display: inline-block;
        padding: 16px 40px;
        background: linear-gradient(135deg, #ff6b1a 0%, #ff8c42 100%);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none;
        border-radius: 100px;
        box-shadow: 0 10px 30px rgba(255, 107, 26, 0.3);
        transition: all 0.3s ease;
    }
    .cta-actions .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(255, 107, 26, 0.4);
    }

    @media (max-width: 768px) {
        .premium-page-hero {
            padding: 56px 20px 60px;
        }
        .premium-portfolio-grid {
            grid-template-columns: 1fr;
        }
        .cta-content {
            padding: 40px 20px;
        }
    }
</style>
@endpush

@section('content')
<section class="premium-page-hero">
    <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;position:relative;z-index:2;margin-bottom:14px;">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <span>Portfolio</span>
    </nav>
    <span class="hero-eyebrow">Selected Work &amp; Case Studies</span>
    <h1>Software, SaaS and Digital Products Built for <span>Real Business Impact</span></h1>
    <p>Explore RS Orange Tech projects across custom Laravel SaaS platforms, booking portals, AI learning tools, WordPress plugins, and mobile applications.</p>
</section>

<section class="premium-portfolio-section">
    <div class="premium-portfolio-filters" role="group" aria-label="Portfolio categories">
        @foreach (($filters ?? config('case_studies.filters', [])) as $filterKey => $filterLabel)
            <button type="button" class="@if($loop->first) is-active @endif" data-portfolio-filter="{{ $filterKey }}">{{ $filterLabel }}</button>
        @endforeach
    </div>

    <div class="premium-portfolio-grid" id="portfolio-grid">
        @forelse ($projects as $project)
            @php
                $projectSlug = is_object($project) && isset($project->slug) ? trim((string) $project->slug, '/') : \Illuminate\Support\Str::slug($project->title ?? 'project');
                $projectUrl = route('portfolio.show', ['slug' => $projectSlug]);
                $csMeta = ($caseStudies ?? [])[$projectSlug] ?? null;
                $rawImage = ltrim((string) ($project->image ?? 'design.png'), '/');
                $projectImage = is_file(public_path('site-assets/' . $rawImage))
                    ? $rawImage
                    : ($csMeta['fallback_image'] ?? (is_file(public_path('site-assets/' . $rawImage)) ? $rawImage : 'design.png'));
                $projectBody = (is_object($project) ? ($project->excerpt ?? '') : ($project['excerpt'] ?? '')) ?: ($csMeta['overview_summary'] ?? 'Project details coming soon.');
                $projectTech = $project->tech_stack ? explode(',', $project->tech_stack) : [];
                if (empty($projectTech) && isset($project->tech) && is_array($project->tech)) {
                    $projectTech = $project->tech;
                }
                $filterHaystack = strtolower(trim(($project->category ?? '') . ' ' . ($project->title ?? '') . ' ' . implode(' ', $projectTech)));

                $computedCats = $csMeta['filter_tags'] ?? [];
                if (str_contains($filterHaystack, 'laravel') || str_contains($filterHaystack, 'node') || str_contains($filterHaystack, 'saas') || str_contains($filterHaystack, 'custom') || str_contains($filterHaystack, 'software')) {
                    $computedCats[] = 'custom-software';
                    $computedCats[] = 'business-apps';
                }
                if (str_contains($filterHaystack, 'commerce') || str_contains($filterHaystack, 'shopify') || str_contains($filterHaystack, 'magento') || str_contains($filterHaystack, 'woo') || str_contains($filterHaystack, 'stripe')) {
                    $computedCats[] = 'ecommerce';
                }
                if (str_contains($filterHaystack, 'ai') || str_contains($filterHaystack, 'automation') || str_contains($filterHaystack, 'openai') || str_contains($filterHaystack, 'security')) {
                    $computedCats[] = 'ai-automation';
                }
                if (str_contains($filterHaystack, 'education') || str_contains($filterHaystack, 'edtech') || str_contains($filterHaystack, 'tutor') || str_contains($filterHaystack, 'vidyapilot')) {
                    $computedCats[] = 'education';
                }
                if (str_contains($filterHaystack, 'crm') || str_contains($filterHaystack, 'enquiry') || str_contains($filterHaystack, 'travel') || str_contains($filterHaystack, 'business') || str_contains($filterHaystack, 'portal')) {
                    $computedCats[] = 'business-apps';
                }
                if (str_contains($filterHaystack, 'mobile') || str_contains($filterHaystack, 'android') || str_contains($filterHaystack, 'ios') || str_contains($filterHaystack, 'flutter') || str_contains($filterHaystack, 'kotlin') || str_contains($filterHaystack, 'game')) {
                    $computedCats[] = 'mobile-apps';
                }
                if (str_contains($filterHaystack, 'wordpress') || str_contains($filterHaystack, 'plugin') || str_contains($filterHaystack, 'gallery')) {
                    $computedCats[] = 'wordpress-plugins';
                }
                $filterCatsAttr = implode(',', array_unique($computedCats));
            @endphp
            <article class="premium-portfolio-card" data-filter-cats="{{ $filterCatsAttr }}" data-filter-text="{{ $filterHaystack }}">
                <a class="portfolio-image-wrapper" href="{{ $projectUrl }}">
                    <x-site-picture :path="'site-assets/' . $projectImage" :alt="$project->title" />
                </a>
                <div class="portfolio-content">
                    <span class="portfolio-category">{{ $csMeta['industry'] ?? ($project->category ?? 'Engineering Case Study') }}</span>
                    <h3 class="portfolio-title">{{ $project->title }}</h3>
                    <p class="portfolio-body">{{ \Illuminate\Support\Str::limit(strip_tags($projectBody), 125) }}</p>
                    
                    @if (!empty($projectTech))
                        <div class="portfolio-tags">
                            @foreach (array_slice($projectTech, 0, 4) as $tech)
                                <span>{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <a href="{{ $projectUrl }}" class="portfolio-cta-link">
                        View Case Study
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </article>
        @empty
            <p style="grid-column: 1/-1; text-align: center; color: #64748b; font-size: 18px;">No portfolio projects have been published yet.</p>
        @endforelse
    </div>
</section>

<section class="premium-process-section">
    <div class="process-container">
        <div class="process-step">
            <div class="process-step-head">
                <span class="step-number">01</span>
                <h3>Discover</h3>
            </div>
            <p>We clarify operational goals, user roles, confidentiality boundaries, and architecture before writing code.</p>
        </div>
        <div class="process-step">
            <div class="process-step-head">
                <span class="step-number">02</span>
                <h3>Architect &amp; Build</h3>
            </div>
            <p>Clean databases, modular APIs, responsive frontends, and verifiable staging milestones across sprints.</p>
        </div>
        <div class="process-step">
            <div class="process-step-head">
                <span class="step-number">03</span>
                <h3>Verify &amp; Maintain</h3>
            </div>
            <p>Automated feature tests, security hygiene, production telemetry, and ongoing post-launch engineering care.</p>
        </div>
    </div>
</section>

<section class="premium-cta-section">
    <div class="cta-content">
        <h2 class="cta-headline">Have an Engineering Challenge?</h2>
        <p class="cta-description">Share your goals or technical specification to explore how our engineers approach similar builds.</p>
        <div class="cta-actions">
            <a href="{{ route('quote') }}" class="cta-button">
                Request a Project Quote
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterButtons = document.querySelectorAll('[data-portfolio-filter]');
        const cards = document.querySelectorAll('#portfolio-grid .premium-portfolio-card');
        if (!filterButtons.length || !cards.length) return;

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.getAttribute('data-portfolio-filter');
                filterButtons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                cards.forEach((card) => {
                    if (key === 'all') {
                        card.style.display = '';
                        return;
                    }
                    const cats = (card.getAttribute('data-filter-cats') || '').split(',').map((s) => s.trim());
                    card.style.display = cats.includes(key) ? '' : 'none';
                });
            });
        });
    });
</script>
@endpush
@endsection
