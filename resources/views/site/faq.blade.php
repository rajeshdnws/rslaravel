@extends('site.layout')

@php
    $faqCategories = [
        [
            'id' => 'custom-software',
            'title' => 'Custom Software Development',
            'service_route' => route('pages.show', 'custom-software-development'),
            'service_label' => 'Explore Custom Software Development',
            'items' => [
                [
                    'q' => 'What is custom software development?',
                    'a' => 'Custom software development is the process of designing, engineering, testing, and maintaining software built specifically for an organization’s workflows, user roles, security policies, and integrations rather than adopting generic off-the-shelf SaaS software.',
                ],
                [
                    'q' => 'How much does custom software development cost?',
                    'a' => 'Cost depends on scope, number of user roles, CRM/ERP or payment integrations, data security requirements, and whether the project targets an initial MVP or an enterprise platform. Following a technical discovery call, RS ORANGETECH provides an itemized estimate with indicative USD ranges or milestone pricing.',
                ],
                [
                    'q' => 'How long does custom software development take?',
                    'a' => 'Timelines depend directly on complexity and integration count. Focused operational portals or MVPs typically progress across structured multi-week sprint milestones, while complex multi-module CRM, ERP, or SaaS platforms run in phased releases reviewed continuously on staging.',
                ],
                [
                    'q' => 'Should I choose custom software or ready-made software?',
                    'a' => 'Ready-made software fits standard workflows when seat licensing stays affordable and rigid processes are acceptable. Custom software is usually better when unique business logic, proprietary SaaS products, multi-system integrations, per-user cost scaling, or source-code IP ownership matter.',
                ],
                [
                    'q' => 'Can RS ORANGETECH maintain an existing application?',
                    'a' => 'Yes. RS ORANGETECH conducts a technical code, database, and dependency review before onboarding an existing application for bug fixes, security patching, PHP/Node framework upgrades, performance tuning, and ongoing feature development.',
                ],
            ],
        ],
        [
            'id' => 'laravel-development',
            'title' => 'Laravel Development',
            'service_route' => route('pages.show', 'laravel-development'),
            'service_label' => 'Explore Laravel Development Services',
            'items' => [
                [
                    'q' => 'Why use Laravel for business applications?',
                    'a' => 'Laravel provides built-in authentication, queue workers, role authorization, CSRF/XSS protections, clean Eloquent database migrations, and automated PHPUnit testing tools that help teams ship maintainable business applications and SaaS backends cleanly.',
                ],
                [
                    'q' => 'Can Laravel be used to develop CRM and ERP systems?',
                    'a' => 'Yes. Laravel is well-suited for building custom CRM pipelines, ERP modules, inventory and invoicing workflows, HR document systems, approval trails, and role-based operational dashboards backed by MySQL or PostgreSQL.',
                ],
                [
                    'q' => 'Can an existing Laravel application be upgraded?',
                    'a' => 'Yes. We audit installed Composer packages, PHP version compatibility, queue jobs, and automated test coverage, then plan staged upgrades to modern Laravel and PHP 8.3+ without disrupting active production operations.',
                ],
                [
                    'q' => 'Does RS ORANGETECH provide Laravel API development?',
                    'a' => 'Yes. RS ORANGETECH engineers versioned REST APIs, webhook consumers, token-authenticated mobile backends, and service integrations for React, Next.js, Flutter, and third-party enterprise software.',
                ],
                [
                    'q' => 'Can Laravel applications integrate with third-party services?',
                    'a' => 'Yes. We integrate Laravel backends with Stripe and global payment gateways, HubSpot/Salesforce CRMs, ERP accounting suites, mailers, cloud object storage, and AI model APIs through queue-backed, retry-safe jobs.',
                ],
            ],
        ],
        [
            'id' => 'magento-development',
            'title' => 'Magento Development',
            'service_route' => route('pages.show', 'magento-adobe-commerce-development'),
            'service_label' => 'Explore Magento / Adobe Commerce',
            'items' => [
                [
                    'q' => 'Does RS ORANGETECH provide Magento 2 development?',
                    'a' => 'Yes. RS ORANGETECH delivers custom Magento 2 and Adobe Commerce engineering including custom module development, B2B pricing workflows, checkout customization, theme performance tuning, and white-label agency support.',
                ],
                [
                    'q' => 'Can Magento integrate with ERP and CRM systems?',
                    'a' => 'Yes. We connect Magento 2 stores with ERP inventory, accounting platforms, shipping providers, and CRM customer systems via REST/GraphQL APIs, scheduled queues, and webhook synchronization.',
                ],
                [
                    'q' => 'Can an existing Magento store be optimized?',
                    'a' => 'Yes. We profile slow third-party extensions, MySQL index bottlenecks, full-page caching, Varnish/Redis configuration, and frontend asset weights to improve store responsiveness and Core Web Vitals.',
                ],
                [
                    'q' => 'Does RS ORANGETECH provide Magento maintenance?',
                    'a' => 'Yes. Ongoing Magento maintenance covers security patches, Composer dependency updates, PHP compatibility upgrades, staging test verification, uptime checks, and incremental storefront enhancements.',
                ],
            ],
        ],
        [
            'id' => 'ai-rag-development',
            'title' => 'AI and RAG Development',
            'service_route' => route('services.agentic-ai'),
            'service_label' => 'Explore Agentic AI & RAG Systems',
            'items' => [
                [
                    'q' => 'What is Retrieval-Augmented Generation?',
                    'a' => 'Retrieval-Augmented Generation (RAG) is an AI architecture that retrieves relevant passages from approved business documents or knowledge bases at query time and supplies that retrieved context to an LLM so generated answers stay grounded in verified sources.',
                ],
                [
                    'q' => 'How does RAG improve AI application accuracy?',
                    'a' => 'RAG reduces model guesswork by anchoring prompts to current, domain-specific documentation rather than relying solely on static pre-training weights, while allowing source references and explicit fallback messages when supporting data is unavailable.',
                ],
                [
                    'q' => 'Can businesses connect AI with internal documents?',
                    'a' => 'Yes. Through ingestion, chunking, metadata tagging, and permission-scoped vector search, businesses can connect AI assistants to PDFs, SOPs, product manuals, and internal wikis without exposing private data to public model training.',
                ],
                [
                    'q' => 'Can AI be integrated into an existing CRM or ERP?',
                    'a' => 'Yes. AI workflows can summarize enquiries, classify tickets, extract document fields, and suggest structured CRM or ERP updates via authenticated APIs, with human approval checks before modifying business records.',
                ],
                [
                    'q' => 'What is the difference between an AI chatbot and a RAG application?',
                    'a' => 'A standard AI chatbot responds from general prompt instructions without verifying company records, whereas a RAG application searches indexed internal documents, applies access filters, and cites retrieved passages when answering.',
                ],
            ],
        ],
        [
            'id' => 'white-label-development',
            'title' => 'White-Label Development',
            'service_route' => route('pages.show', 'white-label-development'),
            'service_label' => 'Explore White-Label Services',
            'items' => [
                [
                    'q' => 'What is the RS ORANGETECH Agency Partnership Program?',
                    'a' => 'Our Agency Partnership Program enables digital agencies, IT consultants, software firms, and business development partners who have client projects in web, eCommerce, CRM, ERP, or AI to collaborate with RS ORANGETECH—receiving estimation, planning, full-cycle development, and support under Referral, White-Label Delivery, or Strategic Partnership terms.',
                ],
                [
                    'q' => 'Can agencies bring client software projects on a referral or white-label basis?',
                    'a' => 'Yes. Partners can either introduce a client opportunity directly under an agreed referral commission or bring client projects for confidential white-label delivery behind the agency’s own brand.',
                ],
                [
                    'q' => 'Does RS ORANGETECH handle technical estimation and proposals for partners?',
                    'a' => 'Yes. Once a partner shares client requirements under Mutual NDA, RS ORANGETECH evaluates technical complexity, prepares detailed scope estimates, and defines delivery milestones and commercial responsibilities before starting.',
                ],
                [
                    'q' => 'How are white-label client projects managed?',
                    'a' => 'Our engineering team executes inside agreed project management and Git workflows, delivering verified staging builds confidentially behind your agency brand while protecting client relationships.',
                ],
            ],
        ],
        [
            'id' => 'international-engagement',
            'title' => 'International Project Engagement',
            'service_route' => route('quote'),
            'service_label' => 'Request a Project Quote',
            'items' => [
                [
                    'q' => 'Does RS ORANGETECH work with clients worldwide?',
                    'a' => 'Yes. From our engineering hub in Uttar Pradesh, India, RS ORANGETECH serves businesses, startups, and digital agencies remotely across the United States, United Kingdom, Canada, Australia, UAE, and Europe.',
                ],
                [
                    'q' => 'How can an international client start a project?',
                    'a' => 'Submit your goals or technical brief on the Request a Quote or Contact Us page. Our technical leads schedule a discovery conversation (with Mutual NDA when requested) and prepare a clear architecture and milestone proposal.',
                ],
                [
                    'q' => 'What information is required for a quotation?',
                    'a' => 'Helpful details include your business objective, user roles, core features, existing tech stack or integrations (CRM/ERP/payments), target launch window, and preferred engagement model (fixed milestone or dedicated developer).',
                ],
                [
                    'q' => 'How are project milestones and payments managed?',
                    'a' => 'Projects are structured into clear functional phases reviewed on staging prior to sign-off, with milestone-based or monthly retainer invoicing settled via standard international bank transfer methods in your agreed proposal currency.',
                ],
                [
                    'q' => 'Can RS ORANGETECH work with an existing development team?',
                    'a' => 'Yes. Our engineers integrate cleanly with internal engineering teams through shared Git pull requests, code reviews, Jira/Linear sprints, automated tests, and overlapping EST, GMT, GST, or AEST collaboration windows.',
                ],
            ],
        ],
    ];

    $allFaqEntities = collect($faqCategories)
        ->flatMap(fn ($cat) => $cat['items'])
        ->map(fn ($item) => [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ])->values()->all();
@endphp

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'FAQ Knowledge Base', 'url' => route('faq')],
    ],
])
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $allFaqEntities,
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    .faq-kb-hero {
        background: linear-gradient(135deg, #0D1B35 0%, #172B4D 62%, #1E355E 100%);
        padding: 72px 24px;
        text-align: center;
        color: #ffffff;
    }
    .faq-kb-hero-inner {
        max-width: 820px;
        margin: 0 auto;
    }
    .faq-kb-hero h1 {
        margin: 0 0 16px;
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.15;
    }
    .faq-kb-hero p {
        margin: 0 0 28px;
        font-size: 17.5px;
        line-height: 1.65;
        color: #cbd5e1;
    }
    .faq-kb-pills {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }
    .faq-kb-pills a {
        padding: 8px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #f8fafc;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }
    .faq-kb-pills a:hover {
        border-color: #f47721;
        color: #ffb985;
    }
    .faq-kb-body {
        background: #f8fafc;
        padding: 68px 24px;
    }
    .faq-kb-shell {
        max-width: 1040px;
        margin: 0 auto;
        display: grid;
        gap: 32px;
    }
    .faq-kb-category {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 36px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .faq-kb-cat-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
    }
    .faq-kb-cat-head h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #172b4d;
    }
    .faq-kb-cat-head a {
        font-size: 14px;
        font-weight: 700;
        color: #f47721;
        text-decoration: none;
    }
    .faq-kb-list {
        display: grid;
        gap: 12px;
    }
    .faq-kb-cta {
        background: #172b4d;
        color: #ffffff;
        padding: 72px 24px;
        text-align: center;
    }
    .faq-kb-cta h2 {
        margin: 0 0 12px;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 800;
        color: #ffffff;
    }
    .faq-kb-cta p {
        margin: 0 auto 26px;
        max-width: 640px;
        font-size: 16.5px;
        color: #cbd5e1;
        line-height: 1.65;
    }
    @media (max-width: 720px) {
        .faq-kb-category {
            padding: 24px 18px;
        }
    }
</style>
@endpush

@section('content')
<section class="faq-kb-hero">
    <div class="faq-kb-hero-inner">
        <nav class="sd-breadcrumbs" aria-label="Breadcrumb" style="justify-content:center;margin-bottom:16px;">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span>FAQ Knowledge Base</span>
        </nav>
        <span class="sd-eyebrow">INTERNATIONAL ENGINEERING FAQ KNOWLEDGE BASE</span>
        <h1>Clear Answers on Software, Laravel, Magento, AI &amp; Global Delivery</h1>
        <p>Explore practical answers from the RS ORANGETECH engineering team across custom software, CRM &amp; ERP architecture, Laravel, Magento 2, RAG/LLM systems, white-label agency partnerships, and project scoping.</p>
        <div class="faq-kb-pills">
            @foreach ($faqCategories as $cat)
                <a href="#{{ $cat['id'] }}">{{ $cat['title'] }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="faq-kb-body">
    <div class="faq-kb-shell">
        @foreach ($faqCategories as $cat)
            <section class="faq-kb-category" id="{{ $cat['id'] }}" aria-labelledby="cat-{{ $cat['id'] }}">
                <div class="faq-kb-cat-head">
                    <h2 id="cat-{{ $cat['id'] }}">{{ $cat['title'] }}</h2>
                    <a href="{{ $cat['service_route'] }}">{{ $cat['service_label'] }} &rarr;</a>
                </div>
                <div class="faq-kb-list">
                    @foreach ($cat['items'] as $faq)
                        <details class="faq-item" open>
                            <summary>{{ $faq['q'] }}</summary>
                            <p>{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</section>

<section class="faq-kb-cta">
    <h2>Discuss Your Project With Our Development Team</h2>
    <p>Have a technical requirement across Custom Software, CRM/ERP, Laravel, Magento 2, or Agentic AI? Share your goals and speak directly with our engineering leads.</p>
    <div class="sd-hero-actions" style="justify-content:center;">
        <a href="{{ route('quote') }}" class="button primary">Request a Software Development Quote <span aria-hidden="true">&rarr;</span></a>
        <a href="{{ route('contact') }}" class="button premium-ghost">Talk to Our Development Team</a>
    </div>
</section>
@endsection
