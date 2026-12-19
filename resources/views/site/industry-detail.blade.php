@extends('site.layout')

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Solutions', 'url' => route('technologies')],
        ['name' => $industry['title'], 'url' => url()->current()],
    ],
])
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $industry['title'],
    'serviceType' => $industry['sector'] . ' Software Development',
    'description' => $description ?? $industry['meta_description'],
    'url' => url()->current(),
    'provider' => ['@id' => route('home') . '#organization'],
    'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE'],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@if (!empty($industry['faqs']))
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($industry['faqs'])->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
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
                <span>{{ $industry['sector'] }}</span>
            </nav>
            <span class="sd-eyebrow">{{ strtoupper($industry['sector']) }} &bull; INTERNATIONAL DELIVERY</span>
            <h1>{{ $industry['headline'] }}</h1>
            <p class="sd-excerpt">{{ $industry['subtitle'] }}</p>
            <div class="sd-hero-actions">
                <a href="{{ route('quote') }}" class="button primary">Discuss Your Project <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('portfolio') }}" class="button premium-ghost">View Case Studies</a>
            </div>
        </div>

        <aside class="sd-hero-panel" aria-label="Industry engineering summary">
            <div class="sd-panel-head">
                <span class="sd-panel-tag">INDUSTRY SOLUTIONS</span>
                <h2>{{ $industry['title'] }}</h2>
            </div>
            <div class="sd-panel-block">
                <span class="sd-panel-label">Key Integrations</span>
                <div class="sd-panel-chips">
                    @foreach ($industry['integrations'] as $chip)
                        <span>{{ $chip }}</span>
                    @endforeach
                </div>
            </div>
            <div class="sd-panel-guarantees">
                <div><strong>Governance</strong><span>Mutual NDA &amp; Full Source-Code IP</span></div>
                <div><strong>Time Zones</strong><span>EST &bull; GMT &bull; GST &bull; AEST Overlap</span></div>
            </div>
        </aside>
    </div>
</section>

<section class="sd-section sd-soft-surface">
    <div class="sd-shell">
        <div class="sd-section-head">
            <p class="eyebrow">SECTOR CHALLENGES</p>
            <h2>Operational &amp; technical bottlenecks in {{ $industry['sector'] }}</h2>
        </div>
        <div class="sd-card-grid sd-three-col">
            @foreach ($industry['challenges'] as $challenge)
                <article class="sd-light-card">
                    <h3>{{ $challenge['title'] }}</h3>
                    <p>{{ $challenge['detail'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="sd-section sd-white-surface">
    <div class="sd-shell">
        <div class="sd-split-layout">
            <div>
                <div class="sd-section-head sd-head-left">
                    <p class="eyebrow">SOLUTIONS &amp; AUTOMATION</p>
                    <h2>Engineering capabilities tailored to {{ $industry['sector'] }}</h2>
                </div>
                <ul class="sd-deliverable-list">
                    @foreach ($industry['solutions'] as $sol)
                        <li>{{ $sol }}</li>
                    @endforeach
                </ul>
            </div>
            <aside class="sd-tech-box">
                <p class="eyebrow">SECURITY &amp; PRIVACY</p>
                <h3>Engineering Safeguards Built In</h3>
                <p>{{ $industry['security_notes'] }}</p>
                <a class="sd-inline-link" href="{{ route('quote') }}">Request an Architecture Review <span aria-hidden="true">&rarr;</span></a>
            </aside>
        </div>
    </div>
</section>

@if (!empty($industry['faqs']))
<section class="sd-section sd-soft-surface">
    <div class="sd-shell">
        <div class="sd-faq-grid">
            <div class="sd-section-head sd-head-left">
                <p class="eyebrow">FREQUENTLY ASKED QUESTIONS</p>
                <h2>{{ $industry['sector'] }} software questions</h2>
            </div>
            <div class="faq-list">
                @foreach ($industry['faqs'] as $faq)
                    <details class="faq-item" @if ($loop->first) open @endif>
                        <summary>{{ $faq['q'] }}</summary>
                        <p>{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<section class="sd-section sd-soft-surface" style="padding-top: 24px; padding-bottom: 64px;">
    @include('site.partials.capability-crosslinks', [
        'dark' => false,
        'heading' => 'Related Engineering Services',
        'relatedPages' => $relatedPages ?? collect(),
        'featuredProjects' => $featuredProjects ?? collect(),
    ])
</section>

<section class="sd-section sd-cta-band">
    <div class="sd-shell sd-cta-inner">
        <div>
            <p class="eyebrow">DISCUSS YOUR PROJECT WITH OUR DEVELOPMENT TEAM</p>
            <h2>Building or Modernizing {{ $industry['sector'] }} Software?</h2>
            <p>Share your workflows, integration requirements, and roadmap with RS ORANGETECH for a structured scoping call.</p>
        </div>
        <div class="sd-hero-actions">
            <a href="{{ route('quote') }}" class="button primary">Request a Quote <span aria-hidden="true">&rarr;</span></a>
            <a href="{{ route('contact') }}" class="button premium-ghost">Contact Us</a>
        </div>
    </div>
</section>
@endsection
