@php
    $title = $title ?? 'Custom Web Design, E-Commerce & Software Engineering | RS Orange Tech';
    $description = $description ?? 'We partner with ambitious businesses and digital agencies to design, engineer and scale custom software, AI-powered applications, e-commerce platforms and digital experiences.';
    $canonical = route('home');
    $robots = 'noindex, follow';
@endphp
@extends('site.layout')

@push('head')
<meta name="keywords" content="custom web solutions, software engineering partner, custom website development, ecommerce website development, CMS development, RS Orange Tech">
<meta name="author" content="RS Orange Tech">
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            '@id' => url('/home/').'#webpage',
            'url' => url('/home/'),
            'name' => $title,
            'description' => $description,
            'inLanguage' => 'en-US',
            'isPartOf' => [
                '@id' => route('home').'#website',
            ],
        ],
        [
            '@type' => 'ProfessionalService',
            'name' => 'RS Orange Tech — Web & Software Solutions',
            'url' => url('/home/'),
            'logo' => asset('rslogo.png'),
            'description' => $description,
            'telephone' => '+91 73035 36474',
            'email' => 'info@rsorangetech.com',
            'areaServed' => ['IN', 'US', 'GB', 'CA', 'AU'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="hlp-page">
    {{-- Hero Section --}}
    <section class="hlp-hero">
        <div class="hlp-container hlp-hero-grid">
            <div class="hlp-hero-copy">
                <div class="hlp-kicker">
                    <span class="hlp-kicker-dot" aria-hidden="true"></span>
                    INTERNATIONAL SOFTWARE ENGINEERING &amp; DIGITAL PRODUCT PARTNER
                </div>
                <h1>Expert Website Design, E-Commerce &amp; Custom Software Built to Perform.</h1>
                <p class="hlp-hero-lead">
                    Your trusted engineering partner for fast, mobile-first websites, online stores, and business software platforms tailored for startups, SMEs, and growing enterprises.
                </p>
                <p class="hlp-hero-sub">
                    Build a strong digital presence without bloated agency pricing. Every engagement delivers clean code, modern UX, search readiness, and accountable post-launch support.
                </p>

                <div class="hlp-hero-actions">
                    <a class="hlp-btn hlp-btn-primary" href="{{ route('quote') }}">
                        Get a Free Project Quote
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a class="hlp-btn hlp-btn-secondary" href="{{ route('services') }}">Explore All Services</a>
                </div>

                <div class="hlp-trust-badges">
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        Transparent Fixed Packages
                    </span>
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        SEO &amp; Speed Optimized
                    </span>
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        Dedicated Launch Support
                    </span>
                </div>
            </div>

            <div class="hlp-summary-card" aria-label="Service highlights">
                <div class="hlp-summary-top">
                    <span class="hlp-summary-eyebrow">WHY RS ORANGE TECH</span>
                    <h2>Enterprise Craftsmanship. Honest Pricing.</h2>
                    <p>Everything startups and growing businesses need to launch fast and scale cleanly.</p>
                </div>
                <div class="hlp-summary-metrics">
                    <div class="hlp-summary-stat">
                        <strong>Full-Stack</strong>
                        <span>Custom Architecture</span>
                    </div>
                    <div class="hlp-summary-stat">
                        <strong>Mutual NDA</strong>
                        <span>100% IP Ownership</span>
                    </div>
                    <div class="hlp-summary-stat">
                        <strong>24 Hrs</strong>
                        <span>Quote Turnaround</span>
                    </div>
                    <div class="hlp-summary-stat">
                        <strong>100%</strong>
                        <span>Responsive UI</span>
                    </div>
                </div>
                <div class="hlp-summary-foot">
                    Need custom SaaS, ERP, or agency support?
                    <a href="{{ route('home') }}">Visit Main Engineering Hub &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- What We Offer (6 Core Pillars) --}}
    <section class="hlp-section hlp-services">
        <div class="hlp-container">
            <div class="hlp-section-head">
                <p class="hlp-eyebrow">WHAT WE OFFER</p>
                <h2>Complete Web Design, Development &amp; Digital Solutions</h2>
                <p>Built cleanly from concept to deployment—helping brands stand out online and convert visitors into paying customers.</p>
            </div>

            <div class="hlp-cards-grid">
                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <h3>Custom Website Design</h3>
                    <p>Brand-aligned, modern interfaces crafted around your audience and conversion goals—never generic cookie-cutter layouts.</p>
                    <a class="hlp-card-link" href="{{ route('quote') }}">Request Design Quote &rarr;</a>
                </article>

                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                    </div>
                    <h3>Responsive Development</h3>
                    <p>Mobile-friendly, fast-loading websites engineered with modern web standards to look crisp on phones, tablets, and desktops.</p>
                    <a class="hlp-card-link" href="{{ route('services') }}">Explore Web Tech &rarr;</a>
                </article>

                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    </div>
                    <h3>E-Commerce Solutions</h3>
                    <p>Secure, high-converting Shopify, WooCommerce, Magento, and custom stores complete with payment gateways and order workflows.</p>
                    <a class="hlp-card-link" href="{{ route('quote') }}">Launch Your Store &rarr;</a>
                </article>

                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <h3>SEO-Ready Websites</h3>
                    <p>Clean semantic HTML, structured Schema markup, canonical URLs, and fast Core Web Vitals built in for higher Google visibility.</p>
                    <a class="hlp-card-link" href="{{ route('our-approach') }}">See Our Standards &rarr;</a>
                </article>

                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    </div>
                    <h3>CMS &amp; Custom Platforms</h3>
                    <p>Easy-to-manage WordPress, Shopify, or custom Laravel platforms, dashboards, and booking portals tailored to how your team works.</p>
                    <a class="hlp-card-link" href="{{ route('technologies') }}">View Our Stack &rarr;</a>
                </article>

                <article class="hlp-card">
                    <div class="hlp-card-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <h3>Ongoing Support &amp; Maintenance</h3>
                    <p>We stay with you after launch—providing regular updates, security hardening, uptime checks, and rapid feature enhancements.</p>
                    <a class="hlp-card-link" href="{{ route('contact') }}">Ask About Retainers &rarr;</a>
                </article>
            </div>
        </div>
    </section>

    {{-- Why Choose Us (5 Core Value Pillars) --}}
    <section class="hlp-section hlp-why">
        <div class="hlp-container">
            <div class="hlp-section-head">
                <p class="hlp-eyebrow">WHY BUSINESSES PARTNER WITH US</p>
                <h2>Reliable Software Engineering Built for Commercial Scale</h2>
                <p>Structured architecture and maintainable engineering whether you are launching a focused web application or scaling a multi-branch software product.</p>
            </div>

            <div class="hlp-why-grid">
                <div class="hlp-why-item">
                    <span class="hlp-why-num">01</span>
                    <h3>Transparent, Competitive Pricing</h3>
                    <p>Clear scopes, honest timelines, and fixed-package options with zero surprise add-on fees.</p>
                </div>
                <div class="hlp-why-item">
                    <span class="hlp-why-num">02</span>
                    <h3>Fast Turnaround</h3>
                    <p>Milestone-driven sprints keep launches moving rapidly without sacrificing test or UI quality.</p>
                </div>
                <div class="hlp-why-item">
                    <span class="hlp-why-num">03</span>
                    <h3>Skilled, Accountable Team</h3>
                    <p>Work directly with seasoned designers and engineers who listen closely and communicate clearly.</p>
                </div>
                <div class="hlp-why-item">
                    <span class="hlp-why-num">04</span>
                    <h3>Scalable Architecture</h3>
                    <p>Start with a focused core web application and expand cleanly into custom portals, mobile apps, or AI workflows.</p>
                </div>
                <div class="hlp-why-item">
                    <span class="hlp-why-num">05</span>
                    <h3>Results-Driven Execution</h3>
                    <p>Every layout, integration, and call-to-action is engineered around customer trust and real conversions.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Explore Products & Case Studies --}}
    <section class="hlp-section hlp-explore">
        <div class="hlp-container">
            <div class="hlp-explore-grid">
                <a class="hlp-explore-card" href="{{ route('products.rs-inventory-business') }}">
                    <span class="hlp-eyebrow">FLAGSHIP SOFTWARE</span>
                    <h3>RS Inventory Suite (Solo / LAN / Business)</h3>
                    <p>Ready-to-deploy GST billing, stock tracking, and multi-branch retail &amp; wholesale inventory software.</p>
                    <span class="hlp-card-link">Explore RS Inventory &rarr;</span>
                </a>
                <a class="hlp-explore-card" href="{{ route('portfolio') }}">
                    <span class="hlp-eyebrow">SELECTED WORK</span>
                    <h3>Live Client Portfolio &amp; Case Studies</h3>
                    <p>Review websites, Laravel SaaS platforms, and e-commerce builds delivered for real businesses.</p>
                    <span class="hlp-card-link">Browse Portfolio &rarr;</span>
                </a>
                <a class="hlp-explore-card" href="/agency-partners">
                    <span class="hlp-eyebrow">DIGITAL AGENCIES</span>
                    <h3>White-Label Development Partner</h3>
                    <p>Need extra development capacity behind your brand? Scale cleanly under strict NDA.</p>
                    <span class="hlp-card-link">View Agency Program &rarr;</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Get Started CTA --}}
    <section class="hlp-cta-wrap">
        <div class="hlp-container">
            <div class="hlp-cta-box">
                <div>
                    <p class="hlp-eyebrow hlp-eyebrow-light">GET STARTED TODAY</p>
                    <h2>Don’t Let Budget Limits Hold Back Your Digital Growth.</h2>
                    <p>Share your requirements with our team and receive a clear scope, timeline, and competitive project quote within 24 hours.</p>
                </div>
                <div class="hlp-cta-actions">
                    <a class="hlp-btn hlp-btn-primary" href="{{ route('quote') }}">Send Free Project Quote &rarr;</a>
                    <a class="hlp-btn hlp-btn-outline-light" href="{{ route('contact') }}">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
