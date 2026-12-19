@extends('site.layout')

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Services', 'url' => route('services')],
    ],
])
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Software, Web, AI & E-Commerce Engineering Services',
    'serviceType' => 'Custom Software Development & Digital Product Engineering',
    'description' => $description ?? 'Custom software development company delivering AI development services, Laravel applications, Magento / Adobe Commerce stores, API integrations, white-label agency builds, and dedicated developers.',
    'url' => route('services'),
    'provider' => [
        '@id' => route('home') . '#organization',
    ],
    'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE'],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    /* Services Page Header — aligned with studio hero tokens */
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
    .premium-page-hero-inner {
        max-width: 860px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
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
    .premium-page-hero p {
        font-size: 18px;
        color: #cbd5e1;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* Fix service cards: equal heights, icon+title inline, bottom-left CTA alignment, single clean SVG icon */
    .premium-service-cards {
        align-items: stretch;
    }
    .premium-service-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 28px;
    }
    .premium-service-card .service-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
        position: relative;
        z-index: 2;
    }
    .premium-service-card .service-icon-wrapper {
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        margin-bottom: 0;
        border-radius: 12px;
        background: rgba(244, 119, 33, 0.1);
        border: 1px solid rgba(244, 119, 33, 0.2);
    }
    .premium-service-card .service-title-group {
        min-width: 0;
    }
    .premium-service-card .sd-card-category {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #f47721;
        line-height: 1.3;
        margin-bottom: 3px;
    }
    .premium-service-card .service-title {
        font-size: 19px;
        font-weight: 800;
        color: #172b4d;
        margin: 0;
        line-height: 1.3;
    }
    .premium-service-card .service-icon {
        color: #f47721;
    }
    .premium-service-card .service-icon::before {
        content: none !important;
    }
    .premium-service-card .service-content {
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .premium-service-card .service-description {
        font-size: 14.5px;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    .premium-service-card .service-cta {
        margin-top: auto;
        align-self: stretch;
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }
    .premium-service-card .cta-arrow {
        font-size: 15px;
        font-weight: 700;
        line-height: 1;
    }
    .services-cta-wrap {
        padding: 0 24px 80px;
        background: #ffffff;
    }

    @media (max-width: 768px) {
        .premium-page-hero {
            padding: 56px 20px 60px;
        }
        .services-cta-wrap {
            padding: 0 18px 56px;
        }
    }
</style>
@endpush

@section('content')
<section class="premium-page-hero">
    <div class="premium-page-hero-inner">
        <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;margin-bottom:16px;">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span>Services</span>
        </nav>
        <span class="hero-eyebrow">Global Engineering Capabilities &bull; US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; Europe</span>
        @php
            $servicesHeroHeading = trim((string) ($page?->title ?? ''));
            if ($servicesHeroHeading === '' || strcasecmp($servicesHeroHeading, 'Services') === 0) {
                $servicesHeroHeading = 'Software & Digital Engineering Services';
            }
        @endphp
        <h1>{{ $servicesHeroHeading }}</h1>
        <p>{{ $page?->excerpt ?: 'As an international custom software development company, RS Orange Tech delivers AI development services, Laravel applications, Magento / Adobe Commerce stores, business automation solutions, white-label web development, and dedicated software developers for global teams.' }}</p>
    </div>
</section>

<section class="premium-services-section">
    <!-- Premium Section Header -->
    <div class="premium-services-header">
        <div class="services-header-content">
            <p class="services-eyebrow">OUR SERVICES</p>
            <h2 class="services-headline">Technology that turns ambitious ideas into business growth.</h2>
            <p class="services-description">From high-performance websites and SaaS platforms to enterprise integrations, we engineer systems built for security, speed, and international scale.</p>
            <div class="services-meta">
                <span class="meta-badge">{{ max($services->count() + 1, 6) }}+ Core Services</span>
                <span class="meta-text">Full-cycle engineering &bull; Mutual NDA &amp; 100% IP Ownership</span>
            </div>
        </div>
    </div>

    <!-- Premium Service Cards Grid -->
    <div class="premium-service-cards">
        <article class="premium-service-card featured-service">
            <div class="service-card-head">
                <div class="service-icon-wrapper">
                    <div class="service-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path></svg>
                    </div>
                </div>
                <div class="service-title-group">
                    <span class="sd-card-category">AI &amp; RAG Engineering</span>
                    <h3 class="service-title">Agentic AI Development, RAG &amp; LLM Solutions</h3>
                </div>
            </div>
            <div class="service-content">
                <p class="service-description">Build intelligent AI agents, Retrieval-Augmented Generation (RAG) assistants, and custom LLM workflows connected to your private business data.</p>
                <a href="{{ route('services.agentic-ai') }}" class="service-cta">
                    Explore service
                    <span class="cta-arrow">→</span>
                </a>
            </div>
            <div class="service-bg-pattern" data-pattern="1"></div>
        </article>
        @forelse ($services as $service)
            <article class="premium-service-card @if($loop->first) featured-service @endif" data-service-index="{{ $loop->iteration }}">
                <div class="service-card-head">
                    <div class="service-icon-wrapper">
                        <div class="service-icon" aria-hidden="true">
                            @switch(($loop->iteration - 1) % 6)
                                @case(0)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                                    @break
                                @case(1)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                    @break
                                @case(2)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                    @break
                                @case(3)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                                    @break
                                @case(4)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path></svg>
                                    @break
                                @default
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                            @endswitch
                        </div>
                    </div>
                    <div class="service-title-group">
                        @if (!empty($service->service_category))
                            <span class="sd-card-category">{{ $service->service_category }}</span>
                        @endif
                        <h3 class="service-title">{{ $service->title }}</h3>
                    </div>
                </div>
                
                <div class="service-content">
                    <p class="service-description">{{ \Illuminate\Support\Str::limit(strip_tags($service->excerpt ?: $service->content), 150) }}</p>
                    <a href="{{ route('pages.show', trim($service->slug, '/')) }}" class="service-cta">
                        Explore service
                        <span class="cta-arrow">→</span>
                    </a>
                </div>
                
                <div class="service-bg-pattern" data-pattern="{{ $loop->iteration }}"></div>
            </article>
        @empty
            <p>No services available at this time.</p>
        @endforelse
    </div>
</section>

<!-- Premium CTA Section -->
<div class="services-cta-wrap">
    <section class="premium-cta-section">
        <div class="cta-content">
            <h2 class="cta-headline">Have a project in mind?</h2>
            <p class="cta-description">Let's turn your idea into a digital product built for performance, scale and long-term growth.</p>
            <div class="cta-actions">
                <a href="{{ route('quote') }}" class="cta-button primary">
                    Get a Free Quote
                    <span class="button-arrow">→</span>
                </a>
                <a href="{{ route('contact') }}" class="cta-link">Talk to our team</a>
            </div>
        </div>
    </section>
</div>
@endsection
