@php
    $title = "Software Development Company | Custom Software & AI Solutions – RS ORANGETECH";
    $description = "RS ORANGETECH delivers custom software development, Laravel, Magento, AI automation, RAG solutions and API integration for businesses worldwide.";
    $keywords = "software development company, custom software development, web application development, laravel development company, magento development services, AI development company, RAG development services, white label software development, API integration services";
    $settings = \App\Models\SiteSetting::frontendContact();
    $schemaPhone = ($settings['phone'] ?? '') !== '' ? $settings['phone'] : '+91 73035 36474';
    $schemaEmail = ($settings['contact_email'] ?? '') !== '' ? $settings['contact_email'] : 'info@rsorangetech.com';
    $homeCin = ($settings['company_cin'] ?? '') !== '' ? $settings['company_cin'] : (string) config('site.international.cin', 'U62012UP2025PTC222598');
    $homeGstin = ($settings['company_gstin'] ?? '') !== '' ? $settings['company_gstin'] : null;
    $schemaStreet = trim((string) preg_replace('/(?:\s*,\s*|<br\s*\/?>\s*)+/i', ', ', strip_tags((string) ($settings['office_address'] ?? 'B 120, Harsh Vihar, Chipiyana Noida Extension, Gautam Buddha Nagar, Uttar Pradesh 201009'))), " \t\n\r\0\x0B,");
@endphp
@extends('site.layout')

@push('head')
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="RS ORANGETECH">
<style>
    .home-aeo-section {
        background: #ffffff;
        padding: 76px 24px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .home-aeo-container {
        max-width: var(--container, 1200px);
        margin: 0 auto;
    }
    .home-aeo-head {
        max-width: 820px;
        margin: 0 0 34px;
    }
    .home-aeo-head h2 {
        margin: 8px 0 12px;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 800;
        color: #172b4d;
        line-height: 1.18;
    }
    .home-aeo-head p {
        margin: 0;
        font-size: 16px;
        line-height: 1.65;
        color: #475569;
    }
    .home-aeo-profile-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 32px;
    }
    .home-aeo-profile-bar > div {
        background: #faf9f6;
        border: 1px solid #e9e4da;
        border-radius: 10px;
        padding: 16px 18px;
    }
    .home-aeo-profile-bar strong {
        display: block;
        font-size: 12px;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #f47721;
        margin-bottom: 4px;
    }
    .home-aeo-profile-bar span {
        font-size: 13.5px;
        color: #172b4d;
        font-weight: 600;
        line-height: 1.45;
    }
    .home-aeo-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .home-aeo-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .home-aeo-card h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #172b4d;
        line-height: 1.32;
    }
    .home-aeo-card p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.62;
        color: #475569;
    }
    .home-aeo-card a {
        color: #f47721;
        font-weight: 600;
        text-decoration: none;
    }
    .home-aeo-card a:hover {
        text-decoration: underline;
    }
    .home-aeo-footer-links {
        margin-top: 26px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
    }
    @media (max-width: 1024px) {
        .home-aeo-profile-bar {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .home-aeo-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 680px) {
        .home-aeo-section {
            padding: 56px 18px;
        }
        .home-aeo-profile-bar,
        .home-aeo-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'ProfessionalService',
            '@id' => route('home') . '#professional-service',
            'name' => 'RS ORANGETECH',
            'url' => route('home'),
            'logo' => asset('rslogo.png'),
            'image' => asset('site-assets/banner1.webp'),
            'description' => $description,
            'email' => $schemaEmail,
            'telephone' => $schemaPhone,
            'priceRange' => '$$',
            'parentOrganization' => [
                '@id' => route('home') . '#organization',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $schemaStreet,
                'addressLocality' => 'Noida',
                'addressRegion' => 'Uttar Pradesh',
                'postalCode' => '201009',
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $schemaPhone,
                'contactType' => 'customer service',
                'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE', 'IN'],
                'availableLanguage' => ['English']
            ],
            'sameAs' => [
                'https://www.linkedin.com/company/rsorangetech'
            ]
        ],
        [
            '@type' => 'WebSite',
            '@id' => route('home') . '#website',
            'url' => route('home'),
            'name' => 'RS ORANGETECH',
            'description' => 'Technology That Moves Your Business Forward — International Software Engineering & AI Development Partner',
            'publisher' => [
                '@id' => route('home') . '#organization',
            ]
        ],
        [
            '@type' => 'WebPage',
            '@id' => route('home') . '#webpage',
            'url' => route('home'),
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => route('home') . '#website'],
            'about' => ['@id' => route('home') . '#organization'],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['.premium-hero-copy h1', '.hero-subheadline', '.hero-feature-desc', '.faq-item p']
            ]
        ],
        [
            '@type' => 'HowTo',
            'name' => 'How RS Orange Tech Delivers Software Engineering Projects',
            'description' => 'Seven-stage international software engineering delivery process from discovery to ongoing technical support.',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Discovery', 'text' => 'Clarify business goals, workflows, edge cases, and technical constraints.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Architecture', 'text' => 'Design database schemas, API contracts, security boundaries, and milestones.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Design', 'text' => 'Craft clear UX flows and responsive UI layouts aligned to user journeys.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Development', 'text' => 'Build clean modular backend, frontend, API, and commerce code in versioned sprints.'],
                ['@type' => 'HowToStep', 'position' => 5, 'name' => 'Quality Assurance', 'text' => 'Verify business logic with automated tests, device checks, and security validation.'],
                ['@type' => 'HowToStep', 'position' => 6, 'name' => 'Deployment', 'text' => 'Ship via repeatable staging pipelines, backups, and monitored cloud cutovers.'],
                ['@type' => 'HowToStep', 'position' => 7, 'name' => 'Ongoing Support', 'text' => 'Provide patching, upgrades, and iterative enhancements post-launch.'],
            ]
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                ['@type' => 'Question', 'name' => 'How do you manage international project engagements?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'We work remotely with businesses and digital agencies across the US, UK, Canada, Australia, UAE, and Europe using clearly scoped proposals, shared Git repositories, and regular milestone walkthroughs.']],
                ['@type' => 'Question', 'name' => 'How do you coordinate across international time zones?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'We schedule overlapping collaboration windows aligned with US EST, UK GMT, UAE GST, or Australian AEST business hours for standups and sprint reviews, supported by structured asynchronous written updates.']],
                ['@type' => 'Question', 'name' => 'What tools do you use for communication and project reporting?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'We adapt to your preferred workflow — including Slack, Microsoft Teams, Jira, Trello, Linear, Asana, GitHub, or GitLab — and provide regular progress updates against agreed milestones.']],
                ['@type' => 'Question', 'name' => 'Do you sign NDAs and follow strict confidentiality practices?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Mutual Non-Disclosure Agreements can be signed prior to sharing requirements, credentials, or source code, and white-label engagements remain strictly confidential behind your agency brand.']],
                ['@type' => 'Question', 'name' => 'Who retains ownership of source code and intellectual property?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Clients retain ownership of custom source code, configurations, and intellectual property created for their project in line with the agreed service contract upon milestone completion.']],
                ['@type' => 'Question', 'name' => 'What payment arrangements are supported for international clients?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Invoicing and payment schedules are agreed clearly in your proposal and typically follow milestone-based billing or monthly retainer invoices via standard international bank transfer methods.']],
                ['@type' => 'Question', 'name' => 'How are project milestones structured?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Larger projects are broken into defined functional phases — from discovery and architecture through module delivery and QA — so you can review progress on a staging environment at each stage.']],
                ['@type' => 'Question', 'name' => 'Can we hire a dedicated developer or integrated engineering team?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Businesses and agencies can engage dedicated developers or a coordinated multi-role pod aligned to their backlog, coding conventions, and release schedule.']],
                ['@type' => 'Question', 'name' => 'Can you take over maintenance of an existing application?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Before starting, we perform a technical code and dependency review of your existing Laravel, PHP, React, Node.js, WordPress, or commerce platform to map priorities and stabilize deployments.']],
                ['@type' => 'Question', 'name' => 'What technical support is available after launch?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'After launch, you can continue with an optional monthly maintenance and support arrangement covering bug fixes, framework/security updates, monitoring checks, and incremental feature work.']],
            ]
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('scripts')
<script>
    const portfolioTrack = document.querySelector('[data-portfolio-track]');
    const portfolioPrev = document.querySelector('[data-portfolio-prev]');
    const portfolioNext = document.querySelector('[data-portfolio-next]');

    if (portfolioTrack && portfolioPrev && portfolioNext) {
        const getScrollAmount = () => {
            const card = portfolioTrack.querySelector('.live-portfolio-card');
            return card ? card.offsetWidth + 24 : portfolioTrack.clientWidth;
        };

        portfolioPrev.addEventListener('click', () => {
            portfolioTrack.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
        });

        portfolioNext.addEventListener('click', () => {
            portfolioTrack.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
        });
    }
</script>
@endpush

@section('content')
<!-- 1. Premium Hero -->
<section class="premium-hero">
    <div class="premium-hero-copy">
        <p class="eyebrow">Technology That Moves Your Business Forward &bull; International Software Engineering Partner</p>
        <h1>Custom Software Development &amp; AI Solutions for Businesses Worldwide</h1>
        <p class="hero-subheadline">From custom software, Laravel, and Adobe Commerce / Magento platforms to AI automation and RAG systems, we engineer reliable digital products built around real business requirements.</p>
        <p class="hero-subtext">Serving businesses, startups, and digital agencies remotely across the USA, UK, Canada, Australia, UAE, and Europe from our engineering hub in India.</p>
        <div class="actions">
            <a class="button primary hero-button" href="{{ route('quote') }}">Discuss Your Project <span aria-hidden="true">&rarr;</span></a>
            <a class="button premium-ghost hero-button" href="{{ route('portfolio') }}">Explore Our Work <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
    <div class="premium-hero-panel" aria-label="Connected software architecture illustration">
        <div class="hero-arch-board">
            <div class="arch-board-header">
                <div class="arch-board-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                <span class="arch-board-tag">SYSTEM ARCHITECTURE</span>
                <span class="arch-board-status">Active Mesh</span>
            </div>

            <div class="arch-topology">
                <svg class="arch-topology-lines" viewBox="0 0 460 220" fill="none" aria-hidden="true">
                    <defs>
                        <pattern id="archGridPattern" width="24" height="24" patternUnits="userSpaceOnUse">
                            <path d="M 24 0 L 0 0 0 24" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="460" height="220" fill="url(#archGridPattern)"/>
                    <path d="M 110 56 C 175 56, 175 110, 230 110" stroke="#F47721" stroke-width="2" stroke-dasharray="5 5"/>
                    <path d="M 110 164 C 175 164, 175 110, 230 110" stroke="rgba(255,255,255,0.35)" stroke-width="1.75"/>
                    <path d="M 230 110 C 285 110, 285 56, 350 56" stroke="rgba(255,255,255,0.35)" stroke-width="1.75"/>
                    <path d="M 230 110 C 285 110, 285 164, 350 164" stroke="#F47721" stroke-width="2"/>
                    <circle cx="230" cy="110" r="24" fill="#F47721" fill-opacity="0.16" stroke="#F47721" stroke-width="2"/>
                    <circle cx="230" cy="110" r="7" fill="#F47721"/>
                </svg>

                <div class="arch-node arch-node-tl">
                    <span class="arch-node-dot"></span>
                    <div>
                        <strong>Custom Software &amp; SaaS</strong>
                        <span>Multi-tenant web systems</span>
                    </div>
                </div>
                <div class="arch-node arch-node-tr">
                    <span class="arch-node-dot"></span>
                    <div>
                        <strong>AI &amp; Automation</strong>
                        <span>LLM workflows &amp; pipelines</span>
                    </div>
                </div>
                <div class="arch-hub-label">
                    <strong>RS Engineering Core</strong>
                    <span>Architecture &bull; QA &bull; Security</span>
                </div>
                <div class="arch-node arch-node-bl">
                    <span class="arch-node-dot"></span>
                    <div>
                        <strong>Commerce &amp; Adobe</strong>
                        <span>Magento 2, Shopify &amp; APIs</span>
                    </div>
                </div>
                <div class="arch-node arch-node-br">
                    <span class="arch-node-dot"></span>
                    <div>
                        <strong>Enterprise APIs</strong>
                        <span>CRM, ERP &amp; cloud sync</span>
                    </div>
                </div>
            </div>

            <div class="arch-board-footer">
                <div><strong>White-Label Ready</strong><span>Agency collaboration</span></div>
                <div><strong>Timezone Overlap</strong><span>US &bull; UK &bull; UAE &bull; AU</span></div>
                <div><strong>Full Code Ownership</strong><span>Git &amp; CI/CD handoff</span></div>
            </div>
        </div>
    </div>
    <div class="hero-features hero-features-full" aria-label="Core engineering strengths">
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
            </div>
            <div class="hero-feature-text">
                <strong>Multi-Stack</strong>
                <span>Custom Architecture</span>
                <p class="hero-feature-desc">Laravel, PHP, Node.js, React, Next.js, Magento &amp; mobile systems tailored around your business workflows.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>Mutual NDA</strong>
                <span>White-Label Ready</span>
                <p class="hero-feature-desc">Strict confidentiality behind your agency brand, private Git access, and full client IP ownership.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>AI Systems</strong>
                <span>Human Oversight</span>
                <p class="hero-feature-desc">OpenAI, Claude &amp; Gemini automation backed by structured validation, testing, and senior reviews.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>Global Overlap</strong>
                <span>EST, UK, UAE &amp; AU</span>
                <p class="hero-feature-desc">Direct sprint collaboration windows across North America, Europe, Middle East, and Australia.</p>
            </div>
        </div>
    </div>
</section>

<!-- 2. Trust & Engineering Capabilities -->
<section class="trust-bar-section" aria-label="Engineering capabilities and delivery standards">
    <div class="trust-bar-container">
        <div class="trust-bar-intro">
            <h3>Disciplined Software Engineering for Global Teams</h3>
            <p>We align backend architecture, frontend craft, automated testing, and clear sprint reporting so businesses and agencies can ship with confidence.</p>
        </div>
        <div class="trust-bar-stats">
            <div class="trust-stat-item">
                <div class="stat-num">Full-Stack</div>
                <div class="stat-lbl">Laravel, React, Next.js, Node, Flutter &amp; AI</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Mutual NDA</div>
                <div class="stat-lbl">Client IP Protection &amp; Repository Ownership</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Global Sync</div>
                <div class="stat-lbl">EST &bull; GMT &bull; GST &bull; AEST Collaboration</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Core Engineering Capabilities -->
<section class="home-services-section" id="services">
    <div class="home-services-container">
        <div class="home-services-header">
            <p class="eyebrow">SERVICES</p>
            <h2>Technology Services That Move Your Business Forward.</h2>
            <p class="services-subtitle">From custom software engineering to AI-powered applications and enterprise commerce, we deliver technology designed around real business challenges.</p>
        </div>

        <div class="home-services-grid">
            @php
                $coreCapabilities = [
                    [
                        'title' => 'Custom Software Development',
                        'desc' => 'Build internal platforms, SaaS applications, operational portals, and workflow systems around your business logic.',
                        'slug' => 'custom-software-development',
                        'direct_url' => route('lp.web-software'),
                    ],
                    [
                        'title' => 'Web Application Engineering',
                        'desc' => 'Engineer reliable, maintainable web applications using Laravel, React, Vue, and Next.js for growing teams.',
                        'slug' => 'laravel-development',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'AI Development & Automation',
                        'desc' => 'Integrate practical LLM workflows, intelligent assistants, and automated data pipelines into real operations.',
                        'slug' => 'ai-automation',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'E-commerce & Adobe Commerce',
                        'desc' => 'Build and extend Magento 2 / Adobe Commerce, Shopify, and custom storefronts with payment and ERP sync.',
                        'slug' => 'ecommerce-development',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'Mobile Application Development',
                        'desc' => 'Deliver connected iOS, Android, Flutter, and React Native applications integrated with cloud backends.',
                        'slug' => 'mobile-app-development',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'API & System Integration',
                        'desc' => 'Connect CRMs, ERPs, payment gateways, and third-party SaaS tools through resilient REST and GraphQL APIs.',
                        'slug' => 'apis-integrations',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'Application Modernization',
                        'desc' => 'Upgrade legacy codebases, refactor bottlenecks, and migrate fragile platforms to modern architecture.',
                        'slug' => 'custom-website-development',
                        'direct_url' => null,
                    ],
                    [
                        'title' => 'Maintenance & Technical Support',
                        'desc' => 'Keep production software dependable with security patches, dependency updates, monitoring, and ongoing iteration.',
                        'slug' => 'website-maintenance',
                        'direct_url' => null,
                    ],
                ];

                $publishedPageSlugs = \App\Models\Page::query()
                    ->where('status', 'published')
                    ->pluck('slug')
                    ->map(fn ($s) => trim((string) $s, '/'))
                    ->flip();

                $standardSeededSlugs = [
                    'services', 'custom-website-development', 'laravel-development', 'ecommerce-development',
                    'wordpress-development', 'mobile-app-development', 'ui-ux-design', 'ai-automation',
                    'website-maintenance', 'seo-growth', 'apis-integrations',
                ];

                $homeServiceCards = collect();

                // Preserve any custom CMS service pages added dynamically via Admin / tests
                foreach ($services as $dbService) {
                    if (is_object($dbService) && ! empty($dbService->is_config_fallback)) {
                        continue;
                    }
                    if (is_object($dbService) && isset($dbService->template) && $dbService->template !== 'services') {
                        continue;
                    }
                    $sSlug = trim((string) (is_object($dbService) ? $dbService->slug : ($dbService['slug'] ?? '')), '/');
                    if ($sSlug === '' || in_array($sSlug, $standardSeededSlugs, true)) {
                        continue;
                    }
                    $sDesc = is_object($dbService)
                        ? \Illuminate\Support\Str::limit(strip_tags((string) ($dbService->excerpt ?: $dbService->content)), 125)
                        : ($dbService['body'] ?? '');
                    $homeServiceCards->push([
                        'title' => (string) (is_object($dbService) ? $dbService->title : ($dbService['title'] ?? '')),
                        'desc' => $sDesc ?: 'Custom software architecture and engineering tailored to your operational workflows.',
                        'url' => is_object($dbService) ? route('pages.show', $sSlug) : route('services'),
                    ]);
                }

                foreach ($coreCapabilities as $cap) {
                    if ($homeServiceCards->count() >= 8) {
                        break;
                    }
                    $targetUrl = $cap['direct_url']
                        ?: ($publishedPageSlugs->has($cap['slug']) ? route('pages.show', $cap['slug']) : route('services'));

                    $homeServiceCards->push([
                        'title' => $cap['title'],
                        'desc' => $cap['desc'],
                        'url' => $targetUrl,
                    ]);
                }
            @endphp
            @foreach ($homeServiceCards->take(8) as $index => $cardItem)
                <article class="home-service-card">
                    <div class="service-card-icon" aria-hidden="true">
                        <svg class="service-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            @switch($index % 8)
                                @case(0)
                                    <polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>
                                    @break
                                @case(1)
                                    <rect x="3" y="4" width="18" height="14" rx="2"></rect><line x1="8" y1="20" x2="16" y2="20"></line><line x1="12" y1="18" x2="12" y2="20"></line>
                                    @break
                                @case(2)
                                    <rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path>
                                    @break
                                @case(3)
                                    <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    @break
                                @case(4)
                                    <rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line>
                                    @break
                                @case(5)
                                    <circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                    @break
                                @case(6)
                                    <polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                    @break
                                @case(7)
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    @break
                            @endswitch
                        </svg>
                    </div>
                    <h3 class="service-card-title">{{ $cardItem['title'] }}</h3>
                    <p class="service-card-description">{{ $cardItem['desc'] }}</p>
                    <a href="{{ $cardItem['url'] }}" class="service-card-link">
                        Explore service
                        <span class="link-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Two Customer Journeys -->
<section class="dual-journeys-section" aria-labelledby="journeys-heading">
    <div class="dual-journeys-container">
        <div class="dual-journeys-head">
            <p class="eyebrow">WHO WE PARTNER WITH</p>
            <h2 id="journeys-heading">Two Ways We Drive Digital Delivery</h2>
            <p>Whether you are building technology for your own organization or scaling technical capacity for your agency clients, we align our engineering model around how you operate.</p>
        </div>

        <div class="dual-journeys-grid">
            <article class="journey-card journey-business">
                <span class="journey-tag">For Businesses</span>
                <h3>Build Technology Around Your Business.</h3>
                <p>Partner directly with senior engineers to design custom applications, automate repetitive workflows, connect fragmented CRMs/ERPs, and modernize core digital platforms without forced template limits.</p>
                <ul class="journey-points">
                    <li>Custom web applications, internal portals, and SaaS platforms</li>
                    <li>Workflow automation, AI integration, and system synchronization</li>
                    <li>Clean architecture documentation and full source code ownership</li>
                </ul>
                <a class="button primary" href="{{ route('quote') }}">Discuss Your Project <span aria-hidden="true">&rarr;</span></a>
            </article>

            <article class="journey-card journey-agency">
                <span class="journey-tag">For Digital Agencies</span>
                <h3>Your Engineering Team Behind the Scenes.</h3>
                <p>Expand your agency's technical capacity cleanly under mutual NDA. We execute frontend, backend, commerce, and AI deliverables quietly under your brand while you keep full client ownership.</p>
                <ul class="journey-points">
                    <li>Strict white-label delivery integrated into your Slack, Jira, or GitHub</li>
                    <li>Flexible access to Laravel, React, Next.js, Shopify, and Magento engineers</li>
                    <li>Fixed-scope overflow sprints or ongoing dedicated engineering retainers</li>
                </ul>
                <a class="button journey-btn-light" href="{{ route('agency-partners') }}">Explore Agency Partnerships <span aria-hidden="true">&rarr;</span></a>
            </article>
        </div>
    </div>
</section>

<!-- 5. Featured Engineering Projects -->
<section class="live-portfolio-section" id="featured-projects" aria-labelledby="portfolio-heading">
    <div class="live-portfolio-head">
        <p class="eyebrow">SELECTED WORK</p>
        <h2 id="portfolio-heading">Featured Engineering Projects</h2>
        <p>Explore live systems, SaaS platforms, commerce solutions, and mobile tools engineered by RS Orange Tech.</p>
    </div>
    <div class="live-portfolio-wrap">
        <button class="live-portfolio-nav live-portfolio-prev" type="button" aria-label="Previous project" data-portfolio-prev>&lsaquo;</button>
        <div class="live-portfolio-track" data-portfolio-track>
        @php
            $projectDetailsMap = [
                'vidyapilot-app' => [
                    'challenge' => 'Deliver an authenticated mobile learning experience combining interactive lessons with AI guidance.',
                    'solution' => 'Engineered an Android learning app with OTP authentication, AI tutor interaction, and daily progress sync.',
                    'features' => ['AI Tutor & Voice Learning', 'OTP Secure Authentication', 'Student Progress Tracking'],
                ],
                'fortpilot-pro' => [
                    'challenge' => 'Give web teams rapid visibility into exposed ports, outdated software, and security hygiene issues.',
                    'solution' => 'Built an automated security scanning and reporting SaaS interface using Next.js, MySQL, and AI diagnostics.',
                    'features' => ['Automated Vulnerability Checks', 'Software Stack Auditing', 'AI-Assisted Issue Reporting'],
                ],
                'popular-holidays-enquiry' => [
                    'challenge' => 'Unify scattered holiday enquiries, booking follow-ups, supplements, and agent margin tracking.',
                    'solution' => 'Created a centralized travel operations dashboard managing leads, bookings, customer records, and billing.',
                    'features' => ['Enquiry & Booking Pipeline', 'Agent Profitability Tracking', 'Supplement & Revenue Views'],
                ],
                'vidyapilot' => [
                    'challenge' => 'Support structured Olympiad test preparation and personalized student progress workflows online.',
                    'solution' => 'Developed a full-stack EdTech web platform featuring AI learning tools, test series, and dashboards.',
                    'features' => ['Interactive Test Series', 'Student & Parent Dashboards', 'AI Study Support'],
                ],
                'jyotipilot' => [
                    'challenge' => 'Present traditional calculation workflows inside a fast, accessible, responsive web interface.',
                    'solution' => 'Built a Node.js and Next.js application structuring complex inputs into a streamlined user workflow.',
                    'features' => ['Fast Calculation Engine', 'Responsive Web UX', 'Structured Report Views'],
                ],
                'rs-gallery-plugin' => [
                    'challenge' => 'Enable WordPress sites to display organized image collections without heavy page bloat.',
                    'solution' => 'Developed a lightweight WordPress plugin focused on clean responsive grids and editorial usability.',
                    'features' => ['Modular Gallery Layouts', 'SEO-Friendly Markup', 'Lightweight Frontend Assets'],
                ],
                'wabizflow' => [
                    'challenge' => 'Consolidate customer messaging, invoicing, and payment tracking for small teams.',
                    'solution' => 'Engineered a multi-module Laravel SaaS interface unifying CRM pipelines, invoicing, and automation.',
                    'features' => ['CRM & Workflow Automation', 'Integrated Invoicing', 'Messaging Connectors'],
                ],
            ];
        @endphp
        @foreach ($projects->take(6) as $project)
            @php
                $rawImg = is_object($project) ? ($project->image ?? 'design.png') : ($project['image'] ?? 'design.png');
                $projectSlug = is_object($project) && isset($project->slug) ? $project->slug : \Illuminate\Support\Str::slug($project->title ?? 'project');
                $fallbackImg = config("case_studies.projects.{$projectSlug}.fallback_image", 'design.png');
                $projectImage = is_file(public_path('site-assets/' . ltrim((string) $rawImg, '/')))
                    ? ltrim((string) $rawImg, '/')
                    : $fallbackImg;
                $projectTitle = is_object($project) ? ($project->title ?? 'Project') : ($project['title'] ?? 'Project');
                $projectCategory = is_object($project) ? ($project->category ?? 'Case Study') : ($project['category'] ?? 'Case Study');
                $projectBody = is_object($project) ? ($project->excerpt ?? ($project->body ?? 'Project details coming soon.')) : ($project['excerpt'] ?? ($project['body'] ?? 'Project details coming soon.'));
                $projectUrl = route('portfolio.show', ['slug' => $projectSlug]);
                $projectTech = is_object($project)
                    ? array_values(array_filter(array_map('trim', explode(',', (string) ($project->tech_stack ?? '')))))
                    : ($project['tech'] ?? []);
                $mapped = $projectDetailsMap[$projectSlug] ?? null;
            @endphp
            <article class="live-portfolio-card">
                <div class="live-portfolio-image">
                    <x-site-picture :path="'site-assets/' . $projectImage" :alt="$projectTitle . ' screenshot by RS Orange Tech'" />
                </div>
                <div class="live-portfolio-content">
                    <div class="project-meta-row">
                        <span class="project-tag">{{ $projectCategory }}</span>
                    </div>
                    <h3>{{ $projectTitle }}</h3>
                    @if ($mapped)
                        <div class="project-case-points">
                            <p><strong>Challenge:</strong> {{ $mapped['challenge'] }}</p>
                            <p><strong>Solution:</strong> {{ $mapped['solution'] }}</p>
                        </div>
                        <ul class="project-feature-pills">
                            @foreach ($mapped['features'] as $feat)
                                <li>{{ $feat }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($projectBody), 140) }}</p>
                    @endif
                    @if (!empty($projectTech))
                        <div class="project-inline-tech">
                            @foreach (array_slice($projectTech, 0, 4) as $tech)
                                <span>{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ $projectUrl }}">View Case Study <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        @endforeach
        </div>
        <button class="live-portfolio-nav live-portfolio-next" type="button" aria-label="Next project" data-portfolio-next>&rsaquo;</button>
    </div>
    <div style="text-align: center; margin-top: 36px;">
        <a class="button premium-ghost" href="{{ route('portfolio') }}">View All Engineering Projects <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>

<!-- 6. Technology & Engineering Expertise -->
<section class="tech-home premium-tech">
    <div class="tech-section-head">
        <p class="eyebrow">TECHNOLOGY &amp; ENGINEERING EXPERTISE</p>
        <h2>Production Stacks We Deliver With Depth</h2>
        <p>We work across proven web, commerce, mobile, AI, and cloud ecosystems — choosing the right architecture for maintainability, performance, and team handover.</p>
        <a class="button primary" href="{{ route('technologies') }}">Explore Technology Expertise</a>
    </div>
    <div class="tech-categories tech-categories-seven">
        <div class="tech-category">
            <h3>Frontend Engineering</h3>
            <div class="tech-grid">
                <span>React</span>
                <span>Next.js</span>
                <span>TypeScript</span>
                <span>Vue.js</span>
                <span>Angular</span>
                <span>Tailwind CSS</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>Backend Engineering</h3>
            <div class="tech-grid">
                <span>Laravel</span>
                <span>PHP 8+</span>
                <span>Node.js</span>
                <span>Python</span>
                <span>REST APIs</span>
                <span>GraphQL</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>E-commerce Engineering</h3>
            <div class="tech-grid">
                <span>Adobe Commerce / Magento 2</span>
                <span>Shopify</span>
                <span>WooCommerce</span>
                <span>Custom Checkout &amp; ERP Sync</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>Mobile Development</h3>
            <div class="tech-grid">
                <span>Flutter</span>
                <span>React Native</span>
                <span>Kotlin (Android)</span>
                <span>Swift (iOS)</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>AI &amp; Intelligent Systems</h3>
            <div class="tech-grid">
                <span>OpenAI API</span>
                <span>Claude API</span>
                <span>Gemini API</span>
                <span>LangChain</span>
                <span>Workflow Automation</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>Databases &amp; Infrastructure</h3>
            <div class="tech-grid">
                <span>MySQL</span>
                <span>PostgreSQL</span>
                <span>MongoDB</span>
                <span>Redis</span>
                <span>Elasticsearch</span>
            </div>
        </div>

        <div class="tech-category">
            <h3>Cloud &amp; DevOps</h3>
            <div class="tech-grid">
                <span>AWS</span>
                <span>Google Cloud</span>
                <span>Docker</span>
                <span>Kubernetes</span>
                <span>GitHub Actions</span>
                <span>Cloudflare</span>
            </div>
        </div>
    </div>
</section>

<!-- 7. Engagement Models -->
<section class="engagement-models-section">
    <div class="engagement-models-container">
        <div class="engagement-head">
            <p class="eyebrow">ENGAGEMENT MODELS</p>
            <h2>Flexible Engagement Built Around Your Roadmap</h2>
            <p style="max-width:680px;margin:12px auto 0;color:var(--muted);font-size:16px;">Choose the delivery structure that matches your scope clarity, internal team capacity, and timeline.</p>
        </div>
        <div class="engagement-grid engagement-grid-five">
            <div class="engagement-card">
                <h3>Fixed-Scope Project Development</h3>
                <p class="engagement-desc">Appropriate when requirements, UX flows, and deliverables are defined up front and you want clear milestone sign-offs.</p>
            </div>
            <div class="engagement-card">
                <h3>Dedicated Developer</h3>
                <p class="engagement-desc">Appropriate when you need an experienced Laravel, Frontend, Commerce, or Mobile engineer embedded inside your workflow.</p>
            </div>
            <div class="engagement-card">
                <h3>Dedicated Engineering Team</h3>
                <p class="engagement-desc">Appropriate for multi-module SaaS platforms, migrations, or concurrent streams requiring coordinated backend, UI, and QA roles.</p>
            </div>
            <div class="engagement-card">
                <h3>Monthly Development Retainer</h3>
                <p class="engagement-desc">Appropriate for active products needing predictable monthly sprint velocity, optimization, upgrades, and ongoing technical support.</p>
            </div>
            <div class="engagement-card">
                <h3>White-Label Development Partnership</h3>
                <p class="engagement-desc">Appropriate for digital agencies needing reliable technical delivery behind their brand under mutual NDA.</p>
            </div>
        </div>
        <div class="engagement-action">
            <a class="button primary" href="{{ route('quote') }}">Discuss Your Engagement Model <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</section>

<!-- 8. Engineering Process -->
<section class="premium-process modern-process-section">
    <div class="process-container">
        <div class="process-header">
            <p class="eyebrow">ENGINEERING PROCESS</p>
            <h2>Structured Delivery From Discovery to Ongoing Support</h2>
            <p class="process-subtitle">Seven disciplined stages designed for architectural clarity, predictable code quality, and smooth client handoff.</p>
        </div>

        <div class="process-pipeline" role="list" aria-label="Seven-stage engineering methodology">
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                <h3>Discovery</h3>
                <p>Clarify business goals, workflows, edge cases, and technical constraints.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div>
                <h3>Architecture</h3>
                <p>Design database schemas, API contracts, security boundaries, and milestones.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg></div>
                <h3>Design</h3>
                <p>Craft clear UX flows and responsive UI layouts aligned to user journeys.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
                <h3>Development</h3>
                <p>Implement clean frontend, backend, commerce, AI, and API modules.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <h3>Quality Assurance</h3>
                <p>Verify functionality, security controls, automated tests, and cross-device UX.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
                <h3>Deployment</h3>
                <p>Roll out to staging and production environments with release verification.</p>
            </article>
            <article class="process-stage-card" role="listitem">
                <div class="stage-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h3>Ongoing Support</h3>
                <p>Maintain reliability, patches, monitoring, and continuous iteration post-launch.</p>
            </article>
        </div>
    </div>
</section>

<!-- 9. Why RS Orange Tech -->
<section class="why-us-grid-section">
    <div class="why-us-grid-container">
        <div class="why-us-grid-head">
            <p class="eyebrow">WHY RS ORANGE TECH</p>
            <h2>Practical Engineering Built on Accountability</h2>
        </div>
        <div class="why-us-cards why-us-cards-seven">
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </div>
                <h3>Flexible Engineering Collaboration</h3>
                <p>Adapt cleanly to fixed milestones, dedicated seats, or white-label agency pods as priorities shift.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <h3>Multi-Technology Development Experience</h3>
                <p>Practical depth across Laravel, React, Next.js, Node.js, Adobe Commerce, Shopify, Flutter, and cloud APIs.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3>Direct Technical Communication</h3>
                <p>Speak directly with the engineers and architecture leads building your software rather than layers of sales handoffs.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M9 12h12"/></svg>
                </div>
                <h3>Custom Solutions, Not Forced Templates</h3>
                <p>Architecture shaped around your operational requirements rather than squeezing processes into rigid plugins.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/></svg>
                </div>
                <h3>AI-Assisted Development With Oversight</h3>
                <p>Engineers apply modern AI tooling to speed up boilerplate and testing while architecture, security, and reviews remain human-led.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Long-Term Maintenance &amp; Support</h3>
                <p>Continue working with the engineers who built your codebase for security patching, upgrades, and new releases.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>White-Label Collaboration When Required</h3>
                <p>Work confidentiality behind your agency identity under mutual NDA with clear boundaries and repository discipline.</p>
            </div>
        </div>
    </div>
</section>

<!-- 9B. About RS ORANGETECH – Software Development Company (International AEO Profile) -->
<section class="home-aeo-section" id="about-rsorangetech-aeo" aria-labelledby="home-aeo-heading">
    <div class="home-aeo-container">
        <div class="home-aeo-head">
            <p class="eyebrow">COMPANY KNOWLEDGE PROFILE</p>
            <h2 id="home-aeo-heading">About RS ORANGETECH – Software Development Company</h2>
            <p>Direct, factual answers about our international software engineering services, technical capabilities, remote delivery process, and how global businesses partner with RS ORANGETECH.</p>
        </div>

        <div class="home-aeo-profile-bar" aria-label="Verified company identity summary">
            <div>
                <strong>Legal Entity</strong>
                <span>RS ORANGE TECH PRIVATE LIMITED (CIN: {{ $homeCin }}@if ($homeGstin) &bull; GSTIN: {{ $homeGstin }}@endif)</span>
            </div>
            <div>
                <strong>Markets Served</strong>
                <span>USA, UK, Canada, Australia, UAE, Europe &amp; International Clients</span>
            </div>
            <div>
                <strong>Delivery Model</strong>
                <span>Remote Engineering Hub (India) with EST, GMT, GST &amp; AEST Overlap</span>
            </div>
            <div>
                <strong>Governance</strong>
                <span>Mutual NDA, Clean Git Workflow &amp; Client Source-Code Ownership</span>
            </div>
        </div>

        <div class="home-aeo-grid">
            <article class="home-aeo-card">
                <h3>What is RS ORANGETECH?</h3>
                <p>RS ORANGETECH is an international software development and technology solutions provider serving startups, SMEs, enterprises, and digital agencies worldwide. Operated by RS ORANGE TECH PRIVATE LIMITED in India, we deliver custom web platforms, Laravel, Magento, AI systems, and dedicated engineering capacity remotely.</p>
            </article>

            <article class="home-aeo-card">
                <h3>What software development services does RS ORANGETECH offer?</h3>
                <p>We provide 12 core engineering services: Custom Software Development, Web Application Development, <a href="{{ route('pages.show', 'laravel-development') }}">Laravel Development</a>, <a href="{{ route('pages.show', 'magento-adobe-commerce-development') }}">Magento Development</a>, AI Application Development, <a href="{{ route('services.agentic-ai') }}">LLM &amp; RAG Development</a>, CRM &amp; ERP Development, <a href="{{ route('pages.show', 'apis-integrations') }}">API Integration</a>, Mobile Apps, <a href="{{ route('pages.show', 'white-label-development') }}">White-Label Development</a>, and Software Maintenance.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH work with international clients?</h3>
                <p>Yes, RS ORANGETECH works directly with businesses and digital agencies across the USA, United Kingdom, Canada, Australia, UAE, and Europe. All international engagements operate remotely from our engineering hub in India with overlapping business hours across EST, GMT/CET, GST, and AEST.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH provide custom software development?</h3>
                <p>Yes, we engineer <a href="{{ route('pages.show', 'custom-software-development') }}">custom software applications</a> designed around your exact operational workflows rather than rigid templates. Our builds include SaaS products, multi-role business portals, automated workflows, normalized MySQL/PostgreSQL databases, and third-party API integrations with full code ownership.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH develop Laravel applications?</h3>
                <p>Yes, <a href="{{ route('pages.show', 'laravel-development') }}">Laravel development</a> is one of our primary backend specialties for building secure business applications, SaaS platforms, REST APIs, and admin portals. We also handle version upgrades, query tuning, automated PHPUnit test suites, and ongoing production maintenance for existing Laravel systems.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH provide Magento development services?</h3>
                <p>Yes, we deliver <a href="{{ route('pages.show', 'magento-adobe-commerce-development') }}">Magento 2 and Adobe Commerce development</a> for growing eCommerce businesses. Services cover custom module engineering, ERP/CRM synchronization, payment and shipping integrations, checkout customization, performance optimization, and scheduled store security maintenance.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH build AI-powered applications?</h3>
                <p>Yes, we build practical <a href="{{ route('pages.show', 'ai-automation') }}">AI automation</a> and <a href="{{ route('services.agentic-ai') }}">LLM &amp; RAG systems</a> tailored for business software. Capabilities include enterprise knowledge assistants grounded in private documents, structured function calling, multi-step workflow orchestration with human approval, and CRM/ERP AI integrations.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH develop CRM and ERP software?</h3>
                <p>Yes, we architect custom CRM and ERP software tailored to sales pipelines, inventory control, HR operations, billing, and multi-branch approvals. Built with Laravel, Node.js, React, and relational databases, these platforms replace scattered spreadsheets and integrate smoothly with existing accounting or eCommerce tools.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH provide white-label development?</h3>
                <p>Yes, we act as a confidential <a href="{{ route('agency-partners') }}">white-label engineering partner</a> for digital agencies, design studios, and software consultancies. Under Mutual NDA, our developers build inside your agency workflows, Git repositories, and project tools behind your brand without contacting end clients directly.</p>
            </article>

            <article class="home-aeo-card">
                <h3>How can international businesses hire RS ORANGETECH?</h3>
                <p>International businesses can engage us through fixed-scope milestone projects, <a href="{{ route('pages.show', 'dedicated-developers') }}">dedicated developers</a>, full engineering pods, monthly maintenance retainers, or white-label partnerships. Start by sharing your requirements via our <a href="{{ route('quote') }}">project enquiry form</a> for a technical scoping discussion.</p>
            </article>

            <article class="home-aeo-card">
                <h3>How does RS ORANGETECH manage remote software projects?</h3>
                <p>We manage remote delivery through structured phases — Discovery, Architecture, Design, Development, QA, Deployment, and Ongoing Support. Teams collaborate via Slack, Microsoft Teams, Jira, Linear, GitHub, or GitLab with scheduled staging reviews and direct access to the engineers writing your code.</p>
            </article>

            <article class="home-aeo-card">
                <h3>What information is required to receive a project quotation?</h3>
                <p>To prepare an accurate proposal, share your business goal, core user roles or features, target platform or tech stack, required CRM/ERP integrations, and desired timeline on our <a href="{{ route('quote') }}">Request a Quote</a> page. Indicative estimates are shared in USD or your preferred billing currency after scoping.</p>
            </article>
        </div>

        <div class="home-aeo-footer-links">
            <a class="button primary" href="{{ route('quote') }}">Discuss Your Project With Our Development Team <span aria-hidden="true">&rarr;</span></a>
            <a class="button premium-ghost" href="{{ route('faq') }}" style="color:#172b4d;border-color:#cbd5e1;">Explore Full International FAQ Knowledge Base</a>
        </div>
    </div>
</section>

<!-- 10. Frequently Asked Questions -->
<section class="premium-faq" aria-labelledby="faq-heading">
    <div>
        <p class="eyebrow">FAQ</p>
        <h2 id="faq-heading">Questions international clients &amp; agencies ask before starting.</h2>
        <p style="margin-top:14px;color:var(--muted);line-height:1.65;">Clear answers covering collaboration, governance, ownership, and post-launch support.</p>
    </div>
    <div class="faq-list">
        <details class="faq-item" open>
            <summary>How do you manage international project engagements?</summary>
            <p>We work remotely with businesses and digital agencies across the US, UK, Canada, Australia, UAE, and Europe using clearly scoped proposals, shared Git repositories, and regular milestone walkthroughs.</p>
        </details>
        <details class="faq-item">
            <summary>How do you coordinate across international time zones?</summary>
            <p>We schedule overlapping collaboration windows aligned with US EST, UK GMT, UAE GST, or Australian AEST business hours for standups and sprint reviews, supported by structured asynchronous written updates.</p>
        </details>
        <details class="faq-item">
            <summary>What tools do you use for communication and project reporting?</summary>
            <p>We adapt to your preferred workflow — including Slack, Microsoft Teams, Jira, Trello, Linear, Asana, GitHub, or GitLab — and provide regular progress updates against agreed milestones.</p>
        </details>
        <details class="faq-item">
            <summary>Do you sign NDAs and follow strict confidentiality practices?</summary>
            <p>Yes. Mutual Non-Disclosure Agreements can be signed prior to sharing requirements, credentials, or source code, and white-label engagements remain strictly confidential behind your agency brand.</p>
        </details>
        <details class="faq-item">
            <summary>Who retains ownership of source code and intellectual property?</summary>
            <p>Clients retain ownership of custom source code, configurations, and intellectual property created for their project in line with the agreed service contract upon milestone completion.</p>
        </details>
        <details class="faq-item">
            <summary>What payment arrangements are supported for international clients?</summary>
            <p>Invoicing and payment schedules are agreed clearly in your proposal and typically follow milestone-based billing or monthly retainer invoices via standard international bank transfer methods.</p>
        </details>
        <details class="faq-item">
            <summary>How are project milestones structured?</summary>
            <p>Larger projects are broken into defined functional phases — from discovery and architecture through module delivery and QA — so you can review progress on a staging environment at each stage.</p>
        </details>
        <details class="faq-item">
            <summary>Can we hire a dedicated developer or integrated engineering team?</summary>
            <p>Yes. Businesses and agencies can engage dedicated developers or a coordinated multi-role pod aligned to their backlog, coding conventions, and release schedule.</p>
        </details>
        <details class="faq-item">
            <summary>Can you take over maintenance of an existing application?</summary>
            <p>Yes. Before starting, we perform a technical code and dependency review of your existing Laravel, PHP, React, Node.js, WordPress, or commerce platform to map priorities and stabilize deployments.</p>
        </details>
        <details class="faq-item">
            <summary>What technical support is available after launch?</summary>
            <p>After launch, you can continue with an optional monthly maintenance and support arrangement covering bug fixes, framework/security updates, monitoring checks, and incremental feature work.</p>
        </details>
    </div>
</section>

<!-- 11. Final Conversion Section -->
<section class="premium-cta">
    <div>
        <p class="eyebrow">READY TO ENGINEER YOUR NEXT BUILD?</p>
        <h2>Have a Technology Challenge? Let's Engineer the Solution.</h2>
        <p>Share your goals, technical stack, or agency requirements and speak directly with our engineering team.</p>
    </div>
    <div class="cta-actions">
        <a class="button primary" href="{{ route('quote') }}">Start a Project Discussion <span aria-hidden="true">&rarr;</span></a>
        <a class="button premium-ghost" href="{{ route('agency-partners') }}">Explore Agency Partnerships</a>
    </div>
</section>
@endsection
