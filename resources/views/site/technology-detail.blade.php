@extends('site.layout')

@php
    $slugKey = trim((string) ($page->slug ?? ''), '/');

    $techMetaMap = [
        'backend-frameworks' => [
            'eyebrow' => 'BACKEND ARCHITECTURE',
            'chips' => ['Laravel', 'PHP 8.3', 'Node.js', 'Python', 'Java', 'Go'],
        ],
        'frontend-frameworks' => [
            'eyebrow' => 'FRONTEND ENGINEERING',
            'chips' => ['React', 'Vue.js', 'Angular', 'TypeScript', 'Responsive UI'],
        ],
        'mobile-development-tech' => [
            'eyebrow' => 'MOBILE ENGINEERING',
            'chips' => ['Android', 'iOS', 'React Native', 'Flutter', 'REST APIs'],
        ],
        'version-control-collaboration' => [
            'eyebrow' => 'ENGINEERING WORKFLOW',
            'chips' => ['Git', 'GitHub', 'GitLab', 'Bitbucket', 'Code Review'],
        ],
        'web-performance-analytics' => [
            'eyebrow' => 'PERFORMANCE & TELEMETRY',
            'chips' => ['Core Web Vitals', 'Lighthouse', 'GA4', 'Mixpanel', 'Caching'],
        ],
        'databases-storage' => [
            'eyebrow' => 'DATA ARCHITECTURE',
            'chips' => ['PostgreSQL', 'MySQL', 'MongoDB', 'Firebase', 'Redis'],
        ],
        'cms-ecommerce' => [
            'eyebrow' => 'COMMERCE & CMS',
            'chips' => ['Adobe Commerce', 'Magento', 'Shopify', 'WooCommerce', 'WordPress'],
        ],
        'cloud-devops' => [
            'eyebrow' => 'CLOUD & DEVOPS',
            'chips' => ['AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes'],
        ],
        'ai-machine-learning' => [
            'eyebrow' => 'AI & AUTOMATION',
            'chips' => ['OpenAI', 'LangChain', 'TensorFlow', 'PyTorch', 'RAG Workflows'],
        ],
        'design-development-tools' => [
            'eyebrow' => 'DESIGN & TOOLING',
            'chips' => ['Figma', 'VS Code', 'Git', 'Postman', 'Webpack / Vite'],
        ],
        'testing-quality' => [
            'eyebrow' => 'QUALITY ASSURANCE',
            'chips' => ['Automated QA', 'PHPUnit', 'Manual Testing', 'Regression', 'CI Checks'],
        ],
        'game-development-3d' => [
            'eyebrow' => 'INTERACTIVE & 3D',
            'chips' => ['Godot', 'Flutter', '2D & 3D', 'Cross-Platform', 'Mobile UI'],
        ],
        'security-monitoring' => [
            'eyebrow' => 'SECURITY & RELIABILITY',
            'chips' => ['Security Audits', 'Vulnerability Checks', 'Backups', 'Uptime', 'Updates'],
        ],
        'cms-technologies' => [
            'eyebrow' => 'CMS PLATFORMS',
            'chips' => ['WordPress', 'Joomla', 'Drupal', 'Custom CMS', 'SEO Ready'],
        ],
    ];

    $meta = $techMetaMap[$slugKey] ?? [
        'eyebrow' => 'TECHNOLOGY CAPABILITY',
        'chips' => ['Architecture', 'Clean Code', 'QA & Testing', 'Cloud Ready'],
    ];

    // Prevent nested <main> tags inside <main id="main-content"> from legacy CMS content
    $cleanTechContent = trim(preg_replace('/<\/?main\b[^>]*>/i', '', (string) ($content ?? '')) ?? (string) ($content ?? ''));
    if ($cleanTechContent !== '' && ! preg_match('/<section\b/i', $cleanTechContent)) {
        $cleanTechContent = '<section>' . $cleanTechContent . '</section>';
    }
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Technologies', 'item' => route('technologies')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $page->title, 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    .td-content-band {
        background: #f8fafc;
        padding: 64px 24px 72px;
    }
    .td-shell {
        max-width: var(--container, 1200px);
        margin: 0 auto;
    }
    .td-content {
        display: grid;
        gap: 28px;
    }
    .td-content > section {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 40px 44px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 24px;
        align-items: start;
    }
    .td-content > section > h2,
    .td-content > section > h3,
    .td-content > section > p,
    .td-content > section > ul,
    .td-content > section > ol,
    .td-content > section > div {
        grid-column: 1 / -1;
    }
    .td-content > section > h2 {
        margin: 0 0 4px;
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 800;
        line-height: 1.24;
        color: #172b4d;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .td-content > section > p {
        margin: 0;
        font-size: 16px;
        line-height: 1.75;
        color: #475569;
    }
    .td-content strong {
        color: #172b4d;
        font-weight: 700;
    }
    .td-content a:not(.btn):not(.button) {
        color: #f47721;
        font-weight: 600;
        text-decoration: none;
    }
    .td-content a:not(.btn):not(.button):hover {
        text-decoration: underline;
    }

    /* Sub-cards (<article> inside <section>) */
    .td-content > section > article {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #f47721;
        border-radius: 14px;
        padding: 24px 26px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }
    .td-content > section > article:only-of-type {
        grid-column: 1 / -1;
    }
    .td-content > section > article:hover {
        border-color: rgba(244, 119, 33, 0.45);
        box-shadow: 0 12px 26px rgba(23, 43, 77, 0.06);
        transform: translateY(-2px);
    }
    .td-content > section > article h3 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.3;
        color: #172b4d;
    }
    .td-content > section > article p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.65;
        color: #475569;
    }
    .td-content > section > article ul {
        margin: 4px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 7px;
    }
    .td-content > section > article li {
        position: relative;
        padding-left: 18px;
        font-size: 14px;
        line-height: 1.5;
        color: #334155;
    }
    .td-content > section > article li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 7px;
        width: 7px;
        height: 7px;
        border-radius: 2px;
        background: #f47721;
    }

    /* Full-width checklists (<ul> directly under <section>) */
    .td-content > section > ul {
        margin: 4px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 20px;
    }
    .td-content > section > ul > li {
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
    .td-content > section > ul > li::before {
        content: '✓';
        position: absolute;
        left: 13px;
        top: 10px;
        color: #f47721;
        font-weight: 800;
        font-size: 14px;
    }

    /* Numbered process lists (<ol>) */
    .td-content > section > ol {
        margin: 6px 0 0;
        padding: 0;
        list-style: none;
        counter-reset: td-step;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 20px;
    }
    .td-content > section > ol > li {
        counter-increment: td-step;
        position: relative;
        padding: 18px 20px 18px 56px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        font-size: 14.5px;
        line-height: 1.6;
        color: #475569;
    }
    .td-content > section > ol > li::before {
        content: counter(td-step, decimal-leading-zero);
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
    .td-content > section > ol > li strong {
        display: block;
        margin-bottom: 4px;
        color: #172b4d;
    }

    /* Inline CTA banner inside legacy CMS HTML */
    .td-content > section.cta-section {
        background: linear-gradient(135deg, #0d1b35 0%, #172b4d 65%, #1e355e 100%);
        border-color: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        text-align: center;
        padding: 48px 40px;
        gap: 14px;
    }
    .td-content > section.cta-section h2 {
        color: #ffffff;
        border-bottom-color: rgba(255, 255, 255, 0.12);
        padding-bottom: 14px;
    }
    .td-content > section.cta-section p {
        color: #cbd5e1;
        max-width: 680px;
        margin: 0 auto;
    }
    .td-content > section.cta-section strong {
        color: #ffffff;
    }
    .td-content > section.cta-section a.btn,
    .td-content > section.cta-section a.button {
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
        box-shadow: 0 10px 26px rgba(244, 119, 33, 0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .td-content > section.cta-section a.btn:hover,
    .td-content > section.cta-section a.button:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(244, 119, 33, 0.42);
    }

    /* Defensive reset for legacy Bootstrap fragments */
    .td-content .row {
        display: block !important;
        margin: 0 !important;
    }
    .td-content [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    @media (max-width: 900px) {
        .td-content > section {
            grid-template-columns: 1fr;
            padding: 30px 24px;
        }
        .td-content > section > ul,
        .td-content > section > ol {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 640px) {
        .td-content-band {
            padding: 44px 16px 52px;
        }
        .td-content > section {
            padding: 24px 18px;
            border-radius: 16px;
        }
        .td-content > section > article {
            padding: 20px 18px;
        }
    }
</style>
@endpush

@section('content')
<section class="service-detail-hero">
    <div class="service-detail-container">
        <div class="sd-hero-copy">
            <nav class="sd-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('technologies') }}">Technologies</a>
                <span aria-hidden="true">/</span>
                <span>{{ $page->title }}</span>
            </nav>
            <span class="sd-eyebrow">{{ $meta['eyebrow'] }} &bull; US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; EU</span>
            <h1>{{ $page->title }}</h1>
            @if ($page->excerpt)
                <p class="sd-excerpt">{{ trim(strip_tags((string) $page->excerpt)) }}</p>
            @endif
            <div class="sd-hero-actions">
                <a href="{{ route('quote') }}" class="button primary">Discuss Your Stack <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('technologies') }}" class="button premium-ghost">All Technologies</a>
            </div>
        </div>

        <aside class="sd-hero-panel" aria-label="Technology specification card">
            <div class="sd-panel-head">
                <span class="sd-panel-tag">TECHNOLOGY SPECIFICATION</span>
                <h2>{{ $page->title }}</h2>
            </div>
            <div class="sd-panel-block">
                <span class="sd-panel-label">Core Capabilities</span>
                <div class="sd-panel-chips">
                    @foreach ($meta['chips'] as $chip)
                        <span>{{ $chip }}</span>
                    @endforeach
                </div>
            </div>
            <div class="sd-panel-guarantees">
                <div><strong>Architecture</strong><span>Clean Modular Design &amp; Code Reviews</span></div>
                <div><strong>Governance</strong><span>Mutual NDA, Clean Git &amp; Full IP Ownership</span></div>
                <div><strong>Collaboration</strong><span>EST &bull; GMT &bull; GST &bull; AEST Overlap</span></div>
            </div>
        </aside>
    </div>
</section>

<section class="td-content-band">
    <div class="td-shell">
        <div class="td-content">
            {!! $cleanTechContent !!}
        </div>

        @include('site.partials.capability-crosslinks', [
            'dark' => false,
            'heading' => 'Related Stacks & Engineering Services',
            'relatedPages' => $relatedPages ?? collect(),
            'featuredProjects' => $featuredProjects ?? collect(),
        ])
    </div>
</section>

@include('site.partials.lead-cta')
@endsection
