@extends('site.layout')

@php
    $quoteSettings = cache()->remember('site_settings_contact', 86400, function () {
        return \App\Models\SiteSetting::whereIn('key', ['phone', 'contact_email', 'office_address'])->pluck('value', 'key')->toArray();
    });
    $quotePhone = $quoteSettings['phone'] ?? '+91 73035 36474';
    $quoteEmail = $quoteSettings['contact_email'] ?? 'info@rsorangetech.com';
@endphp

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Request a Quote', 'url' => route('quote')],
    ],
])
<meta name="keywords" content="request a quote, software development quote, hire laravel team, dedicated developers US UK CA AU UAE EU, custom SaaS estimate, RS Orange Tech">
<meta name="robots" content="index, follow">
<meta name="author" content="RS Orange Tech">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "ContactPage",
      "@@id": "{{ url()->current() }}",
      "url": "{{ url()->current() }}",
      "name": "{{ $title ?? 'Request a Quote | RS Orange Tech' }}",
      "description": "{{ $description ?? 'Tell us about your project, goals, budget, and requirements. Our team will review your request and provide a tailored digital solution.' }}",
      "inLanguage": "en-US",
      "publisher": {
        "@@id": "{{ url('/') }}#organization"
      },
      "mainEntity": {
        "@@type": "ContactPoint",
        "contactType": "sales",
        "telephone": "{{ $quotePhone }}",
        "email": "{{ $quoteEmail }}",
        "areaServed": ["US", "GB", "CA", "AU", "AE", "DE", "FR", "NL", "IN"],
        "availableLanguage": ["English"]
      }
    },
    {
      "@@type": "Organization",
      "@@id": "{{ url('/') }}#organization",
      "name": "RS Orange Tech",
      "url": "{{ url('/') }}",
      "logo": {
        "@@type": "ImageObject",
        "url": "{{ asset('rslogo.png') }}"
      }
    }
  ]
}
</script>
@endpush

@section('content')
<section class="quote-page">
    <div class="quote-header text-center">
        <div class="container max-w-800 mx-auto">
            <p class="eyebrow" style="color: var(--orange); font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 12px;">Global Software Scoping &bull; US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; Europe</p>
            <h1>Let’s Scope &amp; Build Something Great Together</h1>
            <p class="quote-subtitle">Share your product goals, target timeline, and technical requirements. Receive a structured engineering scope, milestone breakdown, and transparent USD/GBP/EUR estimate within 24 hours.</p>
        </div>
    </div>
    <div class="quote-body">
        <div class="container quote-container">
            <div class="quote-form-wrapper">
                @include('site.partials.lead-form')
            </div>
            <aside class="quote-sidebar">
                <div class="sidebar-panel">
                    <h3>What happens next?</h3>
                    <ol class="next-steps">
                        <li>
                            <div class="step-icon">1</div>
                            <div class="step-text">Mutual NDA signed before sensitive specs or code are shared.</div>
                        </li>
                        <li>
                            <div class="step-icon">2</div>
                            <div class="step-text">Lead architect reviews your requirements and stack.</div>
                        </li>
                        <li>
                            <div class="step-icon">3</div>
                            <div class="step-text">Discovery call scheduled in your EST, GMT, GST, or AEST overlap window.</div>
                        </li>
                        <li>
                            <div class="step-icon">4</div>
                            <div class="step-text">Transparent milestone scope, timeline, and dedicated pod options delivered.</div>
                        </li>
                        <li>
                            <div class="step-icon">5</div>
                            <div class="step-text">Kickoff with shared Slack/Jira visibility and 100% IP ownership.</div>
                        </li>
                    </ol>
                    <div class="sidebar-footer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span>Confidential &bull; Mutual NDA &amp; Full IP Ownership</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quotePhone = document.querySelector('#quote-phone');
    if (quotePhone && window.intlTelInput) {
        const iti = window.intlTelInput(quotePhone, {
            utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js',
            initialCountry: 'auto',
            geoIpLookup: function (success) {
                fetch('https://ipapi.co/json')
                    .then((res) => res.json())
                    .then((data) => success(data.country_code || 'us'))
                    .catch(() => success('us'));
            }
        });
        const qForm = document.getElementById('project-discovery-form');
        if (qForm) {
            qForm.addEventListener('submit', function () {
                if (iti.isValidNumber()) {
                    quotePhone.value = iti.getNumber();
                }
            });
        }
    }
});
</script>
@endpush
