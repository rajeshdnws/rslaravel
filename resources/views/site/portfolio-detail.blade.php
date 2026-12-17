@php
    $ogImage = asset('site-assets/' . ($project->image ?? 'banner1.webp'));
    $ogImageAlt = $project->title . ' — RS Orange Tech Engineering Case Study';
@endphp
@extends('site.layout')

@php
    if (isset($project) && $project instanceof \App\Models\PortfolioProject) {
        if (!isset($page)) {
            $page = \App\Models\Page::where('slug', '/'.trim($project->slug, '/').'/')->where('status', 'published')->first();
        }
        $slugKey = trim((string) $project->slug, '/');
        $cs = $caseStudy ?? config("case_studies.projects.{$slugKey}");
        $rawImage = ltrim((string) ($project->image ?: 'banner1.webp'), '/');
        $resolvedImage = is_file(public_path('site-assets/' . $rawImage))
            ? $rawImage
            : ($cs['fallback_image'] ?? (is_file(public_path('site-assets/' . $rawImage)) ? $rawImage : 'banner1.webp'));

        $mappedProject = (object)[
            'slug' => $slugKey,
            'title' => $project->title,
            'category' => $project->category ?? 'Engineering Case Study',
            'industry' => $cs['industry'] ?? ($project->category ?? 'Digital Product Engineering'),
            'subtitle' => $page?->excerpt ?: ($project->excerpt ?: ($cs['overview_summary'] ?? 'Structured engineering case study delivered cleanly under confidentiality standards.')),
            'client_display' => $cs['client_display'] ?? (!empty($project->client) ? 'Confidential Client Engagement' : 'RS Orange Tech Engineering'),
            'date' => $project->created_at ? $project->created_at->format('F Y') : date('F Y'),
            'role' => $project->role ?: 'Full-Stack Architecture & Engineering',
            'link' => empty($cs['hide_external_link']) ? $project->url : null,
            'tech' => $project->tech_stack ? array_filter(array_map('trim', explode(',', $project->tech_stack))) : ['Laravel', 'Tailwind CSS'],
            'image' => $resolvedImage,
            'overview' => $page?->content ?: ($project->description ?: ($cs['overview_summary'] ?? '')),
            'cs' => $cs,
        ];
        $project = $mappedProject;
    } elseif (isset($page) && !isset($project)) {
        $slugKey = trim((string) $page->slug, '/');
        $realProject = \App\Models\PortfolioProject::where('slug', $slugKey)->first();
        $cs = config("case_studies.projects.{$slugKey}");
        $rawImage = ltrim((string) ($realProject?->image ?: 'banner1.webp'), '/');
        $resolvedImage = is_file(public_path('site-assets/' . $rawImage))
            ? $rawImage
            : ($cs['fallback_image'] ?? 'banner1.webp');

        $project = (object)[
            'slug' => $slugKey,
            'title' => $realProject?->title ?? $page->title,
            'category' => $realProject?->category ?? 'Engineering Case Study',
            'industry' => $cs['industry'] ?? ($realProject?->category ?? 'Software Engineering'),
            'subtitle' => $page->excerpt ?: ($realProject?->excerpt ?: ($cs['overview_summary'] ?? 'A custom software engineering engagement focused on maintainability and scale.')),
            'client_display' => $cs['client_display'] ?? 'Confidential Client Engagement',
            'date' => ($realProject?->created_at ?? $page->created_at)?->format('F Y') ?? date('F Y'),
            'role' => $realProject?->role ?: 'Full-Stack Engineering',
            'link' => empty($cs['hide_external_link']) ? ($realProject?->url) : null,
            'tech' => $realProject?->tech_stack ? array_filter(array_map('trim', explode(',', $realProject->tech_stack))) : ['Laravel', 'MySQL', 'Tailwind CSS'],
            'image' => $resolvedImage,
            'overview' => $page->content ?: ($realProject?->description ?: ($cs['overview_summary'] ?? '')),
            'cs' => $cs,
        ];
    }

    $cs = $project->cs ?? null;
    $overviewHtml = \App\Support\HtmlSanitizer::clean((string) ($project->overview ?? ''));
    $hasLegacyMicrositeWrapper = $cs && preg_match('/class="(?:vp-app-|drr-|fp-|jh-)/i', $overviewHtml);
    $techSummaryList = implode(', ', $project->tech ?? ['Custom Web Architecture']);

    $requirements = $cs['requirements'] ?? [
        'Deliver a reliable, maintainable software solution aligned to real stakeholder workflows and target users.',
        'Maintain clear data separation, validation rules, and responsive usability across desktop and mobile devices.',
        'Protect private user data, system credentials, and business confidentiality cleanly across environments.',
    ];
    $challenges = $cs['challenges'] ?? [
        'Coordinating clean database modeling with responsive user interfaces without introducing technical debt.',
        'Ensuring consistent form validation, error handling, and performance under concurrent operational workflows.',
    ];
    $architecture = $cs['architecture'] ?? [
        'frontend' => 'Responsive cross-device browser/client interface shaped around fast task completion',
        'backend' => 'Modular server-side controllers, clean validation layers, and isolated service logic',
        'data_storage' => 'Normalized relational storage supporting structured queries and auditability',
        'integrations' => 'Environment-configured third-party connectors, APIs, and security middleware',
    ];
    $implementation = $cs['implementation'] ?? [
        'Implemented clean modular application structure with strict input validation and parameterized persistence.',
        'Engineered responsive user views verified across desktop, tablet, and mobile breakpoints.',
        'Protected private credentials and business logic through server-side environment configuration.',
    ];
    $keyFunctionality = $cs['key_functionality'] ?? [
        'Structured operational workflows tailored to ' . $project->industry,
        'Responsive interface across desktop & mobile screens',
        'Validated input handling & clean data persistence',
        'Built using ' . $techSummaryList,
    ];
    $visuals = $cs['visuals'] ?? [];
    $verifiedResults = $cs['verified_results'] ?? [];
    $ogImage = asset('site-assets/' . ($project->image ?? 'banner1.webp'));
    $ogImageAlt = $project->title . ' — RS Orange Tech Engineering Case Study';
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Portfolio', 'item' => route('portfolio')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $project->title, 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'CreativeWork',
    'name' => $project->title,
    'headline' => $project->subtitle,
    'genre' => $project->industry,
    'keywords' => implode(', ', $project->tech ?? []),
    'image' => asset('site-assets/' . ($project->image ?? 'banner1.webp')),
    'creator' => ['@id' => route('home') . '#organization'],
    'url' => url()->current(),
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    .portfolio-detail-hero {
        position: relative;
        padding: 150px 20px 100px;
        background: linear-gradient(135deg, #0D1B35 0%, #172B4D 70%, #1E355E 100%);
        color: #fff;
        overflow: hidden;
        margin-top: -80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 980px;
        width: 100%;
        text-align: center;
    }
    .category-badge {
        display: inline-block;
        padding: 7px 18px;
        background: rgba(244, 119, 33, 0.14);
        border: 1px solid rgba(244, 119, 33, 0.34);
        border-radius: 100px;
        color: #FFB985;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 22px;
    }
    .project-title {
        font-size: clamp(32px, 5vw, 54px);
        font-weight: 800;
        line-height: 1.12;
        margin: 0 0 18px;
        color: #FFFFFF;
    }
    .project-subtitle {
        font-size: clamp(16px, 2vw, 20px);
        color: #CBD5E1;
        max-width: 780px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .project-meta-bar {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        margin: -44px auto 48px;
        background: #FFFFFF;
        border-radius: 18px;
        padding: 28px 34px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 24px;
        box-shadow: 0 18px 38px rgba(13, 27, 53, 0.08);
        border: 1px solid var(--line);
    }
    .meta-item {
        display: grid;
        gap: 4px;
        align-content: start;
    }
    .meta-label {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.08em;
    }
    .meta-value {
        font-size: 15px;
        color: #172B4D;
        font-weight: 700;
    }
    .meta-value a {
        color: #F47721;
        text-decoration: none;
    }
    .meta-value a:hover {
        text-decoration: underline;
    }
    .project-content-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 20px 90px;
    }
    .project-featured-image {
        width: 100%;
        max-height: 520px;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 48px;
        border: 1px solid var(--line);
        box-shadow: 0 20px 44px rgba(13, 27, 53, 0.08);
        background: #FAF9F6;
    }
    .project-featured-image img {
        width: 100%;
        height: 100%;
        max-height: 520px;
        object-fit: cover;
        display: block;
    }
    .content-grid.one-column {
        display: grid;
        grid-template-columns: 1fr;
        gap: 36px;
    }
    .content-block h2 {
        font-size: 28px;
        font-weight: 800;
        color: #172B4D;
        margin: 0 0 18px;
        padding-left: 16px;
        border-left: 4px solid #F47721;
    }
    .project-overview-content {
        font-size: 17px;
        line-height: 1.75;
        color: #334155;
    }
    .tech-stack-card {
        background: #FAF9F6;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid var(--line);
    }
    .tech-stack-card h3 {
        font-size: 20px;
        font-weight: 800;
        color: #172B4D;
        margin: 0 0 16px;
    }
    .tech-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .tech-tags span {
        padding: 7px 14px;
        background: #FFFFFF;
        border: 1px solid var(--line);
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        color: #172B4D;
    }
    .next-project-cta {
        margin-top: 64px;
        padding: 54px 32px;
        background: #172B4D;
        border-radius: 20px;
        text-align: center;
        color: #fff;
    }
    .next-project-cta h3 {
        font-size: 13px;
        color: #FFB985;
        font-weight: 800;
        margin: 0 0 10px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }
    .next-project-cta h2 {
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        margin: 0 0 24px;
        color: #FFFFFF;
    }
    @media (max-width: 768px) {
        .portfolio-detail-hero {
            padding: 130px 20px 80px;
        }
        .project-meta-bar {
            margin: -30px 16px 36px;
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')
<section class="portfolio-detail-hero">
    <div class="hero-content">
        <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;margin-bottom:14px;">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('portfolio') }}">Portfolio</a>
            <span aria-hidden="true">/</span>
            <span>{{ $project->title }}</span>
        </nav>
        <span class="category-badge">{{ $project->industry }}</span>
        <h1 class="project-title">{{ $project->title }}</h1>
        <p class="project-subtitle">{{ $project->subtitle }}</p>
    </div>
</section>

<div class="project-meta-bar">
    <div class="meta-item">
        <span class="meta-label">Industry</span>
        <span class="meta-value">{{ $project->industry }}</span>
    </div>
    <div class="meta-item">
        <span class="meta-label">Engagement Profile</span>
        <span class="meta-value">{{ $project->client_display }}</span>
    </div>
    <div class="meta-item">
        <span class="meta-label">Engineering Role</span>
        <span class="meta-value">{{ $project->role }}</span>
    </div>
    <div class="meta-item">
        <span class="meta-label">Delivered</span>
        <span class="meta-value">{{ $project->date }}</span>
    </div>
    @if(!empty($project->link))
    <div class="meta-item">
        <span class="meta-label">Public Release</span>
        <span class="meta-value">
            <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer">View Public App / Site &rarr;</a>
        </span>
    </div>
    @endif
</div>

<div class="project-content-wrapper">
    <div class="project-featured-image">
        <x-site-picture :path="'site-assets/' . $project->image" :alt="$project->title . ' engineering preview'" :lazy="false" />
    </div>

    <div class="content-grid one-column">
        <div class="content-main">
            <!-- 1. Project Overview -->
            <div class="content-block">
                <h2>Project Overview</h2>
                <div class="project-overview-content">
                    @if ($hasLegacyMicrositeWrapper)
                        <p>{{ $cs['overview_summary'] }}</p>
                    @else
                        {!! $overviewHtml ?: '<p>' . e($project->subtitle) . '</p>' !!}
                    @endif
                </div>
            </div>

            <!-- 2. Structured Engineering Case Study Sections -->
            <div class="cs-case-sections">
                <div class="cs-grid-two">
                    <article class="cs-card">
                        <h3>Client Requirements</h3>
                        <ul class="cs-bullet-list">
                            @foreach ($requirements as $req)
                                <li>{{ $req }}</li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="cs-card">
                        <h3>Engineering Challenges</h3>
                        <ul class="cs-bullet-list">
                            @foreach ($challenges as $chal)
                                <li>{{ $chal }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>

                <!-- Technical Architecture -->
                <section class="cs-arch-band" aria-label="Technical architecture">
                    <h2>Technical Architecture</h2>
                    <div class="cs-arch-grid">
                        <div class="cs-arch-item">
                            <span>Frontend &amp; Client Layer</span>
                            <p>{{ $architecture['frontend'] }}</p>
                        </div>
                        <div class="cs-arch-item">
                            <span>Backend &amp; Application Logic</span>
                            <p>{{ $architecture['backend'] }}</p>
                        </div>
                        <div class="cs-arch-item">
                            <span>Data Storage &amp; Schema</span>
                            <p>{{ $architecture['data_storage'] }}</p>
                        </div>
                        <div class="cs-arch-item">
                            <span>Integrations &amp; Governance</span>
                            <p>{{ $architecture['integrations'] }}</p>
                        </div>
                    </div>
                </section>

                <!-- Engineering Implementation & Key Functionality -->
                <div class="cs-grid-two">
                    <article class="cs-card">
                        <h3>Engineering Implementation</h3>
                        <ul class="cs-bullet-list">
                            @foreach ($implementation as $impl)
                                <li>{{ $impl }}</li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="cs-card">
                        <h3>Key Functionality Delivered</h3>
                        <ul class="cs-bullet-list">
                            @foreach ($keyFunctionality as $func)
                                <li>{{ $func }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>

                <!-- Screenshots & Project Visuals -->
                @if (!empty($visuals))
                    <section aria-label="Screenshots and project visuals">
                        <div class="content-block" style="margin-bottom: 12px;">
                            <h2>Screenshots &amp; Project Visuals</h2>
                        </div>
                        <div class="cs-visuals-grid">
                            @foreach ($visuals as $vis)
                                <figure class="cs-visual-fig">
                                    <x-site-picture :path="$vis['path']" :alt="$vis['caption'] ?? $project->title" />
                                    @if (!empty($vis['caption']))
                                        <figcaption>{{ $vis['caption'] }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Verified Results (where available) -->
                @if (!empty($verifiedResults))
                    <section class="cs-results-band" aria-label="Verified outcomes">
                        <h2>Verified Results</h2>
                        <ul class="cs-bullet-list">
                            @foreach ($verifiedResults as $result)
                                <li>{{ $result }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>

        <!-- Technology Stack -->
        <div class="content-sidebar">
            <div class="tech-stack-card">
                <h3>Technology Stack</h3>
                <div class="tech-tags">
                    @foreach($project->tech as $tech)
                        <span>{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if (!empty($relatedProjects) && $relatedProjects->isNotEmpty())
        <section style="margin-top: 56px;" aria-label="Related case studies">
            <div class="content-block">
                <h2>Explore More Engineering Case Studies</h2>
            </div>
            <div class="cs-related-grid">
                @foreach ($relatedProjects as $rel)
                    <a class="cs-related-card" href="{{ route('portfolio.show', $rel->slug) }}">
                        <span>{{ $rel->category ?: 'Case Study' }}</span>
                        <h3>{{ $rel->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $rel->excerpt), 100) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="next-project-cta">
        <h3>Confidential Architecture &amp; Delivery</h3>
        <h2>Planning a Similar Software Platform or Product?</h2>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('quote') }}" class="button primary">Start a Project Discussion &rarr;</a>
            <a href="{{ route('portfolio') }}" class="button premium-ghost">Back to All Projects</a>
        </div>
    </div>
</div>
@endsection
