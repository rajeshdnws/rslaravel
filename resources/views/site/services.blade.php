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
    /* Premium Page Header */
    .premium-page-hero {
        background: radial-gradient(circle at top center, #0f172a 0%, #020617 100%);
        padding: 120px 20px 80px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-top: -80px;
    }
    .premium-page-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: 50%;
        transform: translateX(-50%);
        width: 1000px;
        height: 1000px;
        background: radial-gradient(circle, rgba(255,107,26,0.15) 0%, transparent 60%);
        pointer-events: none;
    }
    .hero-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(255, 107, 26, 0.1);
        border: 1px solid rgba(255, 107, 26, 0.3);
        border-radius: 100px;
        color: #ff8c42;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 24px;
    }
    .premium-page-hero h1 {
        font-size: 56px;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        background: linear-gradient(to right, #ffffff, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .premium-page-hero p {
        font-size: 20px;
        color: #94a3b8;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }
    @media (max-width: 768px) {
        .premium-page-hero {
            padding: 100px 20px 60px;
        }
        .premium-page-hero h1 {
            font-size: 40px;
        }
    }
</style>
@endpush

@section('content')
<section class="premium-page-hero">
    <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;position:relative;z-index:2;margin-bottom:14px;">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <span>Services</span>
    </nav>
    <span class="hero-eyebrow">Global Engineering Capabilities</span>
    <h1>{{ $page?->title ?: 'Software & Digital Engineering Services' }}</h1>
    <p>{{ $page?->excerpt ?: 'As an international custom software development company, RS Orange Tech delivers AI development services, Laravel applications, Magento / Adobe Commerce stores, business automation solutions, white-label web development, and dedicated software developers for global teams.' }}</p>
</section>

<section class="premium-services-section">
    <!-- Premium Section Header -->
    <div class="premium-services-header">
        <div class="services-header-content">
            <p class="services-eyebrow">OUR SERVICES</p>
            <h2 class="services-headline">Technology that turns ambitious ideas into business growth.</h2>
            <p class="services-description">From high-performance websites and SaaS platforms to enterprise integrations, we engineer systems built for security, speed, and international scale.</p>
            <div class="services-meta">
                <span class="meta-badge">{{ max($services->count(), 6) }}+ Core Services</span>
                <span class="meta-text">Full-cycle engineering &bull; Mutual NDA &amp; 100% IP Ownership</span>
            </div>
        </div>
    </div>

    <!-- Premium Service Cards Grid -->
    <div class="premium-service-cards">
        @forelse ($services as $service)
            <article class="premium-service-card @if($loop->first) featured-service @endif" data-service-index="{{ $loop->iteration }}">
                <div class="service-icon-wrapper">
                    <div class="service-icon" data-icon-type="service-{{ $loop->iteration }}" aria-hidden="true">
                        @switch(($loop->iteration - 1) % 6)
                            @case(0)
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                                @break
                            @case(1)
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                @break
                            @case(2)
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                @break
                            @case(3)
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                                @break
                            @case(4)
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path></svg>
                                @break
                            @default
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        @endswitch
                    </div>
                </div>
                
                <div class="service-content">
                    @if (!empty($service->service_category))
                        <span class="sd-card-category">{{ $service->service_category }}</span>
                    @endif
                    <h3 class="service-title">{{ $service->title }}</h3>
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
@endsection
