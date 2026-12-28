@extends('site.layout')

@php
    $aboutSettings = \App\Models\SiteSetting::frontendContact();
    $aboutPhone = ($aboutSettings['phone'] ?? '') !== '' ? $aboutSettings['phone'] : '+91 73035 36474';
    $aboutEmail = ($aboutSettings['contact_email'] ?? '') !== '' ? $aboutSettings['contact_email'] : 'info@rsorangetech.com';
    $aboutAddress = trim((string) preg_replace('/(?:\s*,\s*|<br\s*\/?>\s*)+/i', ', ', strip_tags((string) (($aboutSettings['office_address'] ?? '') !== '' ? $aboutSettings['office_address'] : config('site.international.registered_location')))), " \t\n\r\0\x0B,");
    $legalName = config('site.international.legal_name', 'RS ORANGE TECH PRIVATE LIMITED');
    $cin = ($aboutSettings['company_cin'] ?? '') !== '' ? $aboutSettings['company_cin'] : (string) config('site.international.cin', 'U62012UP2025PTC222598');
    $gstin = ($aboutSettings['company_gstin'] ?? '') !== '' ? $aboutSettings['company_gstin'] : null;
@endphp
@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'About Us', 'url' => route('about')],
    ],
])
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'AboutPage',
            '@id' => route('about') . '#webpage',
            'url' => route('about'),
            'name' => $title ?? 'About RS ORANGETECH | International Software Engineering Partner',
            'description' => $description ?? 'Custom software development company and international engineering partner.',
            'isPartOf' => ['@id' => route('home') . '#website'],
            'about' => ['@id' => route('home') . '#organization'],
        ],
        [
            '@type' => 'ProfessionalService',
            '@id' => route('about') . '#service',
            'name' => 'RS ORANGETECH',
            'url' => route('about'),
            'description' => $description ?? 'Custom software development company and international engineering partner.',
            'parentOrganization' => ['@id' => route('home') . '#organization'],
            'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE', 'IN'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        ['@type' => 'Question', 'name' => 'Who is RS Orange Tech and when was the company incorporated?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'RS Orange Tech Private Limited (CIN: ' . $cin . ($gstin ? ', GSTIN: ' . $gstin : '') . ') was formally incorporated in 2025 in Uttar Pradesh, India, uniting developers whose individual engineering backgrounds span since 2017.']],
        ['@type' => 'Question', 'name' => 'Where is RS Orange Tech located?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'RS Orange Tech operates from B 120, Harsh Vihar, Chipiyana Noida Extension, Gautam Buddha Nagar, Uttar Pradesh 201009, India, delivering software remotely to international teams with EST, GMT, GST, and AEST overlap.']],
        ['@type' => 'Question', 'name' => 'Who owns custom source code and intellectual property?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Under our service agreements and Mutual NDA, clients retain full ownership of custom source code, schemas, and project deliverables created for their engagement.']],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    .about-page-hero {
        background: radial-gradient(circle at center, #0f172a 0%, #020617 100%);
        padding: 72px 20px 80px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .about-page-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 1000px;
        height: 1000px;
        background: radial-gradient(circle, rgba(255,107,26,0.15) 0%, transparent 60%);
        pointer-events: none;
    }
    .about-page-hero h1 {
        font-size: 64px;
        font-weight: 800;
        margin-bottom: 24px;
        background: linear-gradient(to right, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .about-page-hero p {
        font-size: 22px;
        color: #94a3b8;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .about-content-section {
        padding: 100px 20px;
        background: #f8fafc;
    }
    .about-content-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* DB Content Styling */
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-bottom: 60px;
    }
    @media (max-width: 768px) {
        .about-grid {
            grid-template-columns: 1fr;
        }
    }
    .about-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border: 1px solid rgba(15,23,42,0.05);
        transition: transform 0.3s ease;
    }
    .about-card:hover {
        transform: translateY(-5px);
    }
    .about-card h3 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .about-card h3::before {
        content: '';
        display: block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #ff6b1a;
    }
    .about-card p {
        font-size: 16px;
        color: #475569;
        line-height: 1.8;
    }

    .premium-list {
        list-style: none;
        padding: 0;
        margin-bottom: 60px;
    }
    .premium-list li {
        position: relative;
        padding-left: 32px;
        margin-bottom: 16px;
        font-size: 18px;
        color: #334155;
        line-height: 1.6;
    }
    .premium-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        top: 2px;
        color: #ff6b1a;
        font-weight: 800;
        font-size: 18px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-top: 20px;
    }
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    .stat-item {
        background: #0f172a;
        border-radius: 20px;
        padding: 40px 20px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .stat-item::after {
        content: '';
        position: absolute;
        bottom: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(255,107,26,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .stat-item h4 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #ff8c42;
    }
    .stat-item p {
        font-size: 16px;
        color: #cbd5e1;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .about-content-wrapper h2 {
        font-size: 36px;
        font-weight: 800;
        color: #0f172a;
    }
    .about-global-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 52px;
    }
    @media (max-width: 992px) {
        .about-global-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .about-global-grid {
            grid-template-columns: 1fr;
        }
    }
    .about-region-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .about-region-card .region-code {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 107, 26, 0.1);
        color: #ff5b00;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 12px;
    }
    .about-region-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px;
    }
    .about-region-card p {
        font-size: 14px;
        line-height: 1.55;
        color: #475569;
        margin: 0;
    }
</style>
@endpush
@section('content')
<section class="about-page-hero">
    <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;position:relative;z-index:2;margin-bottom:14px;">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <span>About Us</span>
    </nav>
    <p style="display:inline-block;padding:6px 16px;border-radius:999px;background:rgba(255,107,26,0.12);border:1px solid rgba(255,107,26,0.3);color:#ff8c42;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:20px;">Indian Engineering Studio &bull; Remote Global Delivery</p>
    <h1>{{ $page->title }}</h1>
    @if ($page->excerpt)
        <p>{{ $page->excerpt }}</p>
    @else
        <p>{{ config('site.international.team_background') }}</p>
    @endif
</section>

<section class="about-content-section">
    <div class="about-content-wrapper">
        <!-- 1. Verified Identity, Company History & Developer Background -->
        <div class="about-grid">
            <article class="about-card">
                <h3>Who RS Orange Tech Is</h3>
                <p><strong>{{ $legalName }}</strong> (CIN: <code>{{ $cin }}</code>@if ($gstin) &bull; GSTIN: <code>{{ $gstin }}</code>@endif) is an Indian software engineering company headquartered in Gautam Buddha Nagar (Noida Extension), Uttar Pradesh, India. We partner with international businesses, startups, and digital agencies to engineer custom software, SaaS platforms, AI automation, e-commerce systems, and long-term maintenance.</p>
            </article>
            <article class="about-card">
                <h3>Company Age vs. Engineering Experience</h3>
                <p>To be completely transparent with international buyers: our corporate entity was formally incorporated in <strong>2025</strong>, while our core developers and technical leads bring <strong>combined individual engineering experience dating back to 2017</strong> across production PHP, Laravel, Node.js, React, Next.js, Magento, WordPress, and mobile platforms.</p>
            </article>
        </div>

        <!-- 2. Genuine Indian Location & Remote Delivery Model -->
        <div class="about-grid">
            <article class="about-card">
                <h3>Indian Registered Office &amp; Direct Contacts</h3>
                <p>All engineering is delivered directly from our registered team in India — we do not invent overseas shell offices or virtual foreign addresses.</p>
                <p style="margin-top:12px;">
                    <strong>Location:</strong> {{ $aboutAddress }}, India<br>
                    <strong>CIN:</strong> <code>{{ $cin }}</code><br>
                    @if ($gstin)
                        <strong>GSTIN:</strong> <code>{{ $gstin }}</code><br>
                    @endif
                    <strong>Phone:</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $aboutPhone) }}" style="color:var(--orange);font-weight:700;">{{ $aboutPhone }}</a><br>
                    <strong>Email:</strong> <a href="mailto:{{ $aboutEmail }}" style="color:var(--orange);font-weight:700;">{{ $aboutEmail }}</a><br>
                    <strong>Domains:</strong> rsorangetech.com (International) &bull; rsorangetech.in (India)
                </p>
            </article>
            <article class="about-card">
                <h3>Capabilities &amp; Verified Services</h3>
                <p>Focused production capabilities spanning <a href="{{ route('pages.show', 'custom-software-development') }}" style="color:var(--orange);font-weight:600;">Custom Software</a>, <a href="{{ route('pages.show', 'laravel-development') }}" style="color:var(--orange);font-weight:600;">Laravel &amp; PHP</a>, <a href="{{ route('pages.show', 'nodejs-development') }}" style="color:var(--orange);font-weight:600;">Node.js</a>, <a href="{{ route('pages.show', 'react-nextjs-development') }}" style="color:var(--orange);font-weight:600;">React &amp; Next.js</a>, <a href="{{ route('pages.show', 'magento-adobe-commerce-development') }}" style="color:var(--orange);font-weight:600;">Magento / Adobe Commerce</a>, <a href="{{ route('pages.show', 'ai-automation') }}" style="color:var(--orange);font-weight:600;">AI Automation</a>, <a href="{{ route('agency-partners') }}" style="color:var(--orange);font-weight:600;">White-Label Partnerships</a>, and <a href="{{ route('pages.show', 'dedicated-developers') }}" style="color:var(--orange);font-weight:600;">Dedicated Developers</a>.</p>
            </article>
        </div>

        <!-- 3. International Remote Delivery Overlap -->
        <div class="about-global-grid" aria-label="International markets served">
            <article class="about-region-card">
                <span class="region-code">US &amp; CANADA</span>
                <h3>North America</h3>
                <p>Scheduled EST/PST morning overlap for discovery calls, sprint reviews, and PR walkthroughs.</p>
            </article>
            <article class="about-region-card">
                <span class="region-code">UK &amp; EUROPE</span>
                <h3>United Kingdom &amp; EU</h3>
                <p>Consistent GMT/CET collaboration windows with privacy-conscious architecture and clean documentation.</p>
            </article>
            <article class="about-region-card">
                <span class="region-code">UAE &amp; MENA</span>
                <h3>Middle East</h3>
                <p>GST working-hour overlap supporting e-commerce, travel portals, and enterprise system integration.</p>
            </article>
            <article class="about-region-card">
                <span class="region-code">AUSTRALIA</span>
                <h3>APAC &amp; Global</h3>
                <p>AEST collaboration overlap supported by asynchronous written sprint updates in your tools.</p>
            </article>
        </div>

        <!-- 4. Communication, Confidentiality, IP & Maintenance Standards -->
        <h2 style="font-size:28px;font-weight:800;color:#0f172a;margin:0 0 24px;">Operational &amp; Governance Transparency</h2>
        <div class="about-grid">
            <article class="about-card">
                <h3>Project Communication Process</h3>
                <p>You work directly with technical leads and engineers inside Slack, Microsoft Teams, Jira, Linear, Trello, GitHub, or GitLab — backed by structured written updates and staging reviews.</p>
            </article>
            <article class="about-card">
                <h3>Confidentiality Practices</h3>
                <p>Mutual NDAs are executed prior to sharing briefs, repositories, or credentials. White-label and private client projects are never disclosed publicly or contacted behind your agency’s back.</p>
            </article>
            <article class="about-card">
                <h3>IP &amp; Source-Code Ownership</h3>
                <p>Under our service agreement, clients retain full ownership of custom source code, database schemas, and deliverables produced for their engagement once agreed milestones settle.</p>
            </article>
            <article class="about-card">
                <h3>Support &amp; Maintenance Approach</h3>
                <p>Post-launch care follows a staging-first workflow: verified database backups, dependency and security patching, error monitoring, and transparent monthly or scoped enhancements.</p>
            </article>
        </div>

        @if (!empty($content) && !str_contains($content, '150+') && !str_contains($content, '99%'))
            {!! $content !!}
        @endif
    </div>
</section>

@include('site.partials.lead-cta')
@endsection
