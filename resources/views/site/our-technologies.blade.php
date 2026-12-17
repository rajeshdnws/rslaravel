@extends('site.layout')

@php
    $stackTagsBySlug = [
        'backend-frameworks' => ['Laravel', 'Node.js', 'Python', 'Java', 'Go'],
        'frontend-frameworks' => ['React', 'Vue.js', 'Angular', 'TypeScript'],
        'mobile-development-tech' => ['Android', 'iOS', 'React Native', 'Flutter'],
        'version-control-collaboration' => ['Git', 'GitHub', 'GitLab', 'Bitbucket'],
        'web-performance-analytics' => ['Core Web Vitals', 'Lighthouse', 'GA4', 'Mixpanel'],
        'databases-storage' => ['PostgreSQL', 'MySQL', 'MongoDB', 'Firebase', 'Redis'],
        'cms-ecommerce' => ['Adobe Commerce', 'Magento', 'Shopify', 'WooCommerce', 'WordPress'],
        'cloud-devops' => ['AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes'],
        'ai-machine-learning' => ['OpenAI', 'LangChain', 'TensorFlow', 'PyTorch'],
        'apis-integrations' => ['REST APIs', 'GraphQL', 'Webhooks', 'ERP / CRM'],
        'design-development-tools' => ['Figma', 'VS Code', 'Git', 'Postman'],
        'testing-quality' => ['Automated Testing', 'Manual QA', 'Code Quality', 'Regression'],
        'game-development-3d' => ['Godot', 'Flutter', '2D & 3D', 'Cross-Platform'],
        'security-monitoring' => ['Security Audits', 'Vulnerability Checks', 'Backups', 'Uptime'],
        'cms-technologies' => ['WordPress', 'Joomla', 'Drupal', 'Custom CMS'],
    ];

    $rawHeroTitle = trim((string) ($page?->title ?? ''));
    if ($rawHeroTitle === '' || preg_match('/^Our Technologies\d+$/i', $rawHeroTitle)) {
        $heroTitleHtml = 'Our Modern <span>Technology</span> Stack';
    } else {
        $escapedTitle = e($rawHeroTitle);
        $heroTitleHtml = preg_replace('/\b(Technolog(?:y|ies))\b/i', '<span>$1</span>', $escapedTitle, 1) ?: $escapedTitle;
    }
    $heroExcerpt = trim((string) ($page?->excerpt ?? ''));
    if ($heroExcerpt === '') {
        $heroExcerpt = 'We architect scalable SaaS applications, headless storefronts, cloud APIs, and AI automation pipelines for global businesses and digital agencies.';
    }
@endphp

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Technologies', 'url' => route('technologies')],
    ],
])
<style>
    .tech-overview-hero {
        background: linear-gradient(135deg, #0D1B35 0%, #172B4D 62%, #1E355E 100%);
        padding: 72px 24px 76px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .tech-overview-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 82% 18%, rgba(244, 119, 33, 0.16) 0%, transparent 48%);
        pointer-events: none;
    }
    .tech-overview-hero-inner {
        max-width: 840px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }
    .tech-breadcrumbs {
        display: inline-flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .tech-breadcrumbs a {
        color: #cbd5e1;
        text-decoration: none;
    }
    .tech-breadcrumbs a:hover {
        color: #ffffff;
    }
    .tech-breadcrumbs span:last-child {
        color: #ffb985;
    }
    .tech-hero-eyebrow {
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
    .tech-overview-hero h1 {
        font-size: clamp(34px, 4.4vw, 52px);
        font-weight: 800;
        line-height: 1.12;
        margin: 0 0 18px;
        color: #ffffff;
    }
    .tech-overview-hero h1 span {
        color: #ff8c42;
    }
    .tech-overview-hero p {
        font-size: 18px;
        color: #cbd5e1;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.65;
    }

    .tech-page-content {
        padding: 72px 24px 80px;
        background: #f8fafc;
    }
    .tech-page-shell {
        max-width: var(--container, 1200px);
        margin: 0 auto;
    }
    .tech-page-intro {
        max-width: 720px;
        margin: 0 auto 42px;
        text-align: center;
    }
    .tech-page-intro .eyebrow {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #f47721;
        margin: 0 0 8px;
    }
    .tech-page-intro h2 {
        margin: 0 0 12px;
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 800;
        color: #172b4d;
        line-height: 1.2;
    }
    .tech-page-intro p {
        margin: 0;
        font-size: 16px;
        line-height: 1.65;
        color: #475569;
    }

    .tech-page-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        align-items: stretch;
    }
    .tech-card-link {
        text-decoration: none;
        color: inherit;
        display: flex;
        height: 100%;
    }
    .tech-premium-card {
        width: 100%;
        height: 100%;
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .tech-premium-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #f47721, #ff8c42);
        opacity: 0;
        transition: opacity 0.22s ease;
    }
    .tech-card-link:hover .tech-premium-card,
    .tech-card-link:focus-visible .tech-premium-card,
    .tech-premium-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(23, 43, 77, 0.09);
        border-color: rgba(244, 119, 33, 0.38);
    }
    .tech-card-link:hover .tech-premium-card::after,
    .tech-card-link:focus-visible .tech-premium-card::after,
    .tech-premium-card:hover::after {
        opacity: 1;
    }
    .tech-card-link:focus-visible {
        outline: 2px solid #f47721;
        outline-offset: 3px;
        border-radius: 18px;
    }

    .tech-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .tech-icon-box {
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        background: rgba(244, 119, 33, 0.1);
        border: 1px solid rgba(244, 119, 33, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f47721;
    }
    .tech-card-header h3 {
        font-size: 19px;
        font-weight: 800;
        color: #172b4d;
        margin: 2px 0 0;
        line-height: 1.3;
    }
    .tech-card-desc {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.6;
        color: #475569;
    }

    .tech-pills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: auto;
        padding-top: 4px;
    }
    .tech-pill-item {
        padding: 5px 12px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        line-height: 1.35;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .tech-card-link:hover .tech-pill-item {
        background: #fff7f2;
        border-color: rgba(244, 119, 33, 0.28);
        color: #172b4d;
    }
    .tech-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 13.5px;
        font-weight: 700;
        color: #f47721;
    }

    .tech-cta-section {
        background: #172b4d;
        padding: 76px 24px;
        text-align: center;
    }
    .tech-cta-card {
        max-width: 820px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 24px;
        padding: 52px 36px;
    }
    .tech-cta-card h2 {
        color: #ffffff;
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 800;
        margin: 0 0 14px;
        line-height: 1.2;
    }
    .tech-cta-card p {
        color: #cbd5e1;
        font-size: 17px;
        margin: 0 0 28px;
        line-height: 1.65;
    }
    .btn-premium {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 15px 34px;
        background: linear-gradient(135deg, #f47721 0%, #ff8c42 100%);
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        border-radius: 999px;
        box-shadow: 0 10px 26px rgba(244, 119, 33, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(244, 119, 33, 0.38);
    }

    @media (max-width: 1024px) {
        .tech-page-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 680px) {
        .tech-overview-hero {
            padding: 56px 20px 60px;
        }
        .tech-page-content {
            padding: 52px 18px 60px;
        }
        .tech-page-grid {
            grid-template-columns: 1fr;
        }
        .tech-cta-card {
            padding: 36px 22px;
        }
    }
</style>
@endpush

@section('content')
<section class="tech-overview-hero">
    <div class="tech-overview-hero-inner">
        <nav class="tech-breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span>Technologies</span>
        </nav>
        <span class="tech-hero-eyebrow">Global Enterprise Tech Stack &bull; US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; Europe</span>
        <h1>{!! $heroTitleHtml !!}</h1>
        <p>{{ $heroExcerpt }}</p>
    </div>
</section>

<section class="tech-page-content">
    <div class="tech-page-shell">
        <div class="tech-page-intro">
            <p class="eyebrow">ENGINEERING CAPABILITIES</p>
            <h2>Proven Stacks Built for Maintainability &amp; Scale</h2>
            <p>Select any technology discipline below to inspect our architecture patterns, tools, quality practices, and delivery capabilities.</p>
        </div>

        <div class="tech-page-grid">
            @forelse($technologies as $tech)
                @php
                    $slugKey = trim((string) $tech->slug, '/');
                    $rawExcerpt = trim(strip_tags((string) $tech->excerpt));
                    $summary = \Illuminate\Support\Str::limit($rawExcerpt !== '' ? $rawExcerpt : trim(strip_tags((string) $tech->content)), 135);
                    $pills = $stackTagsBySlug[$slugKey] ?? [];

                    if (empty($pills) && $rawExcerpt !== '' && substr_count($rawExcerpt, ',') >= 1) {
                        $candidateTokens = array_values(array_filter(array_map('trim', explode(',', $rawExcerpt))));
                        $shortTokens = array_values(array_filter($candidateTokens, fn ($token) => mb_strlen($token) <= 28 && ! str_contains($token, '.')));
                        if (count($shortTokens) >= 2 && count($shortTokens) === count($candidateTokens)) {
                            $pills = array_slice($shortTokens, 0, 5);
                        }
                    }
                @endphp
                <a class="tech-card-link" href="{{ route('pages.show', $slugKey) }}">
                    <article class="tech-premium-card">
                        <div class="tech-card-header">
                            <div class="tech-icon-box" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                            </div>
                            <h3>{{ $tech->title }}</h3>
                        </div>
                        @if ($summary !== '')
                            <p class="tech-card-desc">{{ $summary }}</p>
                        @endif
                        @if (!empty($pills))
                            <div class="tech-pills-container">
                                @foreach($pills as $pill)
                                    <span class="tech-pill-item">{{ $pill }}</span>
                                @endforeach
                            </div>
                        @endif
                        <span class="tech-card-cta">Explore Capabilities <span aria-hidden="true">&rarr;</span></span>
                    </article>
                </a>
            @empty
                @php
                    $fallbackCategories = [
                        ['title' => 'Backend & Frameworks', 'desc' => 'Secure server-side systems, APIs, and scalable application backends.', 'pills' => ['Laravel', 'PHP', 'Node.js', 'Python', 'Go']],
                        ['title' => 'Frontend & Frameworks', 'desc' => 'Responsive, component-driven web interfaces built for performance.', 'pills' => ['React', 'Vue.js', 'Next.js', 'TypeScript']],
                        ['title' => 'Mobile Development', 'desc' => 'Native and cross-platform Android and iOS mobile applications.', 'pills' => ['React Native', 'Flutter', 'Swift', 'Kotlin']],
                        ['title' => 'Databases & Storage', 'desc' => 'Relational, NoSQL, and caching architectures engineered for reliability.', 'pills' => ['MySQL', 'PostgreSQL', 'MongoDB', 'Redis']],
                        ['title' => 'Cloud & DevOps', 'desc' => 'Automated deployments, containers, and resilient cloud infrastructure.', 'pills' => ['AWS', 'Google Cloud', 'Docker', 'CI/CD']],
                        ['title' => 'AI & Machine Learning', 'desc' => 'Practical LLM workflows, automation pipelines, and intelligent tooling.', 'pills' => ['OpenAI API', 'LangChain', 'TensorFlow', 'PyTorch']],
                        ['title' => 'CMS & E-Commerce', 'desc' => 'Enterprise storefronts and custom content management platforms.', 'pills' => ['Adobe Commerce', 'Shopify', 'WooCommerce', 'WordPress']],
                        ['title' => 'APIs & Integrations', 'desc' => 'Reliable REST, GraphQL, payment, ERP, and CRM integrations.', 'pills' => ['REST APIs', 'GraphQL', 'Stripe', 'Webhooks']],
                    ];
                @endphp
                @foreach($fallbackCategories as $cat)
                    <article class="tech-premium-card">
                        <div class="tech-card-header">
                            <div class="tech-icon-box" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>
                            </div>
                            <h3>{{ $cat['title'] }}</h3>
                        </div>
                        <p class="tech-card-desc">{{ $cat['desc'] }}</p>
                        <div class="tech-pills-container">
                            @foreach($cat['pills'] as $pill)
                                <span class="tech-pill-item">{{ $pill }}</span>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

<section class="tech-cta-section">
    <div class="tech-cta-card">
        <h2>Ready to Choose the Right Architecture?</h2>
        <p>Tell us about your platform goals, integration landscape, and timeline. Our engineering team helps you select a stack built for long-term maintainability.</p>
        <a href="{{ route('quote') }}" class="btn-premium">Start a Project Today <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
@endsection
