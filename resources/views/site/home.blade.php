@php
    $title = "RS Orange Tech | Software Development & Agency Partnership Company";
    $description = "Partner with RS Orange Tech for web development, eCommerce, CRM, ERP, custom software and AI solutions. We collaborate with agencies and business partners worldwide.";
    $keywords = "software development business partnership, agency development partnership, web development project partner, IT business referral partnership, white-label software development, software development project collaboration, digital agency technology partner, CRM and ERP development partner, AI development partnership";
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
            'description' => 'Technology That Moves Your Business Forward — On-Demand Software Development & Agency Partnership Company',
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
                ['@type' => 'Question', 'name' => 'How does RS Orange Tech partner with agencies and business development consultants?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Agencies, IT firms, and consultants introduce or bring client software development projects to RS Orange Tech. Our engineers handle technical estimation, architecture, development, QA, and ongoing support under Referral, White-Label Delivery, or Strategic Partnership terms.']],
                ['@type' => 'Question', 'name' => 'How do you manage Indian and international project collaborations?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Based in Uttar Pradesh, India, we collaborate remotely with partners and clients across India, the US, UK, Canada, Australia, UAE, and Europe using transparent project estimation, shared Git repositories, and milestone walkthroughs.']],
                ['@type' => 'Question', 'name' => 'How do you coordinate across international time zones?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'We schedule overlapping collaboration windows aligned with IST, US EST, UK GMT, UAE GST, or Australian AEST business hours for estimation calls, standups, and sprint reviews.']],
                ['@type' => 'Question', 'name' => 'Do you sign NDAs and protect client and partner relationships?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Mutual Non-Disclosure Agreements can be signed before sharing client briefs, credentials, or repositories, protecting partner relationships and client intellectual property.']],
                ['@type' => 'Question', 'name' => 'Who retains ownership of source code and intellectual property?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Clients and partners retain ownership of custom source code, configurations, and intellectual property created for their project in line with the agreed contract upon milestone completion.']],
                ['@type' => 'Question', 'name' => 'What commercial and partnership arrangements are supported?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Partnerships can operate via Referral Commissions, White-Label Project Delivery, Strategic Revenue/Project Sharing, or direct Fixed-Scope milestones—with all commercial terms agreed in writing prior to launch.']],
                ['@type' => 'Question', 'name' => 'How are technical estimation and project milestones structured?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Once you share client requirements, RS Orange Tech evaluates scope, prepares transparent technical estimates, and breaks execution into defined staging milestones for sign-off.']],
                ['@type' => 'Question', 'name' => 'Can partners bring clients needing dedicated engineers or custom software execution?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. If your client needs dedicated Laravel, React, Next.js, Magento, or full-stack execution alongside custom project builds, our team manages delivery transparently under agreed partnership terms.']],
                ['@type' => 'Question', 'name' => 'Can you take over maintenance and upgrades for an existing client application?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. We perform a technical audit of existing Laravel, PHP, React, Node.js, WordPress, or commerce platforms and handle stabilization, upgrades, and ongoing support.']],
                ['@type' => 'Question', 'name' => 'What ongoing technical support is available after project launch?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'After delivery, RS Orange Tech provides optional ongoing technical support covering security updates, performance checks, bug fixes, and roadmap enhancements.']],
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
        <p class="eyebrow">ON-DEMAND TECHNOLOGY &amp; SOFTWARE DEVELOPMENT PARTNER</p>
        <h1>Have Development Projects? Let&rsquo;s Build a Long-Term Business Partnership.</h1>
        <p class="hero-subheadline">RS Orange Tech partners with digital agencies, IT consultants, software companies and business development professionals who have clients requiring reliable technology solutions. Bring us your development opportunities, and our engineering team will handle technical execution from planning to delivery.</p>
        <p class="hero-tagline-statement">Your Client Relationships. Our Engineering Expertise. Shared Business Growth.</p>
        <p class="hero-subtext">Serving partners and businesses across India, the USA, UK, Canada, Australia, UAE, and Europe from our engineering hub in India with transparent estimation, mutual NDA, and end-to-end delivery.</p>
        <div class="actions">
            <a class="button primary hero-button" href="{{ route('agency-partners') }}#partnership-form">Become a Business Partner <span aria-hidden="true">&rarr;</span></a>
            <a class="button premium-ghost hero-button" href="{{ route('quote') }}">Submit a Development Project <span aria-hidden="true">&rarr;</span></a>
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

            <div class="arch-board-workflow" aria-label="Partner delivery workflow">
                <div class="arch-wf-step">
                    <strong>1. Partner Brief</strong>
                    <span>Share project requirements &amp; NDA</span>
                </div>
                <div class="arch-wf-step">
                    <strong>2. Scope &amp; Build</strong>
                    <span>Estimation, architecture &amp; QA</span>
                </div>
                <div class="arch-wf-step">
                    <strong>3. Ship &amp; Grow</strong>
                    <span>Client delivery &amp; agreed share</span>
                </div>
            </div>

            <div class="arch-board-footer">
                <div><strong>Referral &amp; White-Label</strong><span>Project partnerships</span></div>
                <div><strong>Timezone Overlap</strong><span>IN &bull; US &bull; UK &bull; UAE &bull; AU</span></div>
                <div><strong>Full Code Ownership</strong><span>Clean delivery &amp; support</span></div>
            </div>
        </div>
    </div>
    <div class="hero-features hero-features-full" aria-label="Core engineering strengths">
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
            </div>
            <div class="hero-feature-text">
                <strong>Multi-Stack Delivery</strong>
                <span>Web, CRM/ERP &amp; Commerce</span>
                <p class="hero-feature-desc">Laravel, PHP, Node.js, React, Next.js, Magento &amp; mobile systems built end-to-end for partner and direct client projects.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>Mutual NDA</strong>
                <span>Partner &amp; Client Protection</span>
                <p class="hero-feature-desc">Confidential referral, white-label delivery, and strategic collaboration protecting your client relationships.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>AI &amp; RAG Systems</strong>
                <span>Human Engineering Oversight</span>
                <p class="hero-feature-desc">OpenAI, Claude &amp; Gemini automation backed by structured validation, testing, and senior reviews.</p>
            </div>
        </div>
        <div class="hero-feature-item">
            <div class="feature-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <div class="hero-feature-text">
                <strong>India &amp; Global Reach</strong>
                <span>IST, EST, UK, UAE &amp; AU</span>
                <p class="hero-feature-desc">Remote execution from India with transparent estimation and overlap across domestic and global markets.</p>
            </div>
        </div>
    </div>
</section>

<!-- 2. Trust & Engineering Capabilities -->
<section class="trust-bar-section" aria-label="Engineering capabilities and delivery standards">
    <div class="trust-bar-container">
        <div class="trust-bar-intro">
            <h3>Turn Client Development Opportunities Into Delivered Solutions</h3>
            <p>We handle technical estimation, architecture planning, full-stack engineering, QA, and ongoing support so agencies, IT consultants, and partners can confidently win and deliver software projects.</p>
        </div>
        <div class="trust-bar-stats">
            <div class="trust-stat-item">
                <div class="stat-num">End-to-End</div>
                <div class="stat-lbl">Estimation, Planning, Build, QA &amp; Support</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Mutual NDA</div>
                <div class="stat-lbl">Partner Protection &amp; White-Label Delivery</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Global Sync</div>
                <div class="stat-lbl">India Hub &bull; US &bull; UK &bull; UAE &bull; AU Overlap</div>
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

<!-- 4. Two Collaboration Journeys -->
<section class="dual-journeys-section" aria-labelledby="journeys-heading">
    <div class="dual-journeys-container">
        <div class="dual-journeys-head">
            <p class="eyebrow">HOW WE COLLABORATE</p>
            <h2 id="journeys-heading">Two Ways to Bring Projects to RS Orange Tech</h2>
            <p>Whether you represent a client opportunity as a partner or need custom engineering directly for your organization, RS Orange Tech handles technical estimation, build execution, and ongoing support.</p>
        </div>

        <div class="dual-journeys-grid">
            <article class="journey-card journey-agency">
                <span class="journey-tag">For Agencies &amp; Business Partners</span>
                <h3>Your Client Opportunities. Our Engineering Expertise. One Strong Partnership.</h3>
                <p>Bring your client development opportunities in web, eCommerce, CRM, ERP, custom software, or AI to RS Orange Tech. Choose a referral commission, white-label project delivery under your brand, or a long-term strategic partnership.</p>
                <ul class="journey-points">
                    <li>Technical estimation, proposal preparation, and architecture planning included</li>
                    <li>Referral partnership, white-label delivery, or revenue-sharing terms agreed upfront</li>
                    <li>Strict NDA protection respecting your client ownership and commercial confidentiality</li>
                </ul>
                <a class="button journey-btn-light" href="{{ route('agency-partners') }}">Explore Agency Partnerships <span aria-hidden="true">&rarr;</span></a>
            </article>

            <article class="journey-card journey-business">
                <span class="journey-tag">For Direct Businesses</span>
                <h3>Build Technology Around Your Business.</h3>
                <p>Partner directly with senior engineers to design custom applications, automate repetitive workflows, connect fragmented CRMs/ERPs, and modernize core digital platforms without forced template limits.</p>
                <ul class="journey-points">
                    <li>Custom web applications, internal portals, and SaaS platforms</li>
                    <li>Workflow automation, AI integration, and system synchronization</li>
                    <li>Clean architecture documentation and full source code ownership</li>
                </ul>
                <a class="button primary" href="{{ route('quote') }}">Submit a Development Project <span aria-hidden="true">&rarr;</span></a>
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

<!-- 7. Partnership & Engagement Models -->
<section class="engagement-models-section">
    <div class="engagement-models-container">
        <div class="engagement-head">
            <p class="eyebrow">PARTNERSHIP &amp; ENGAGEMENT MODELS</p>
            <h2>Commercial Structures Aligned Around Project Delivery</h2>
            <p style="max-width:720px;margin:12px auto 0;color:var(--muted);font-size:16px;">Expand your service portfolio without building an in-house engineering team — bring client opportunities under clear referral, white-label delivery, or strategic agreements.</p>
        </div>
        <div class="engagement-grid engagement-grid-five">
            <div class="engagement-card">
                <h3>Referral Partnership</h3>
                <p class="engagement-desc">Introduce potential clients or software projects; RS Orange Tech handles scoping, estimation, and execution while you earn an agreed referral commission.</p>
            </div>
            <div class="engagement-card">
                <h3>White-Label Project Delivery</h3>
                <p class="engagement-desc">Bring your client&rsquo;s build to RS Orange Tech for confidential execution under your agency&rsquo;s brand with agreed commercial and delivery responsibilities.</p>
            </div>
            <div class="engagement-card">
                <h3>Strategic Business Partnership</h3>
                <p class="engagement-desc">Build a long-term collaboration across recurring web, CRM/ERP, eCommerce, and AI opportunities with mutually agreed revenue-sharing terms.</p>
            </div>
            <div class="engagement-card">
                <h3>Fixed-Scope Project Development</h3>
                <p class="engagement-desc">Ideal for scoped partner or direct client builds requiring defined architecture, milestone reviews, QA testing, and documented launch delivery.</p>
            </div>
            <div class="engagement-card">
                <h3>Dedicated Client Execution &amp; Support</h3>
                <p class="engagement-desc">Have clients who need dedicated engineering execution or ongoing maintenance? Collaborate with our team for continuous multi-stack delivery.</p>
            </div>
        </div>
        <div class="engagement-action">
            <a class="button primary" href="{{ route('agency-partners') }}#partnership-form">Become a Partner <span aria-hidden="true">&rarr;</span></a>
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
                <h3>Flexible Project Collaboration</h3>
                <p>Partner through referral commissions, white-label project delivery, strategic revenue sharing, or fixed milestones.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <h3>Multi-Technology Project Execution</h3>
                <p>Practical depth across Laravel, React, Next.js, Node.js, Adobe Commerce, Shopify, CRM/ERP, Flutter, and AI APIs.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3>Transparent Technical Estimation</h3>
                <p>Our architecture leads review client briefs quickly and prepare clear scope estimates, timelines, and proposals.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M9 12h12"/></svg>
                </div>
                <h3>Custom Solutions, Not Forced Templates</h3>
                <p>Architecture shaped around real client requirements rather than squeezing processes into rigid plugins.</p>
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
                <p>Continue working with the engineers who built the platform for security patching, upgrades, and new releases.</p>
            </div>
            <div class="why-us-card">
                <div class="why-card-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Mutual NDA &amp; Brand Confidentiality</h3>
                <p>Protect partner networks and client accounts with clear contractual boundaries and white-label delivery options.</p>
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
                <p>RS ORANGETECH is an on-demand technology and software development partner operated by RS ORANGE TECH PRIVATE LIMITED in India. We collaborate with digital agencies, IT consultants, software companies, business development partners, and businesses worldwide to estimate, architect, build, and support software projects.</p>
            </article>

            <article class="home-aeo-card">
                <h3>What software development services does RS ORANGETECH offer?</h3>
                <p>We deliver 12 core engineering capabilities: Custom Software Development, Web Application Development, <a href="{{ route('pages.show', 'laravel-development') }}">Laravel Development</a>, <a href="{{ route('pages.show', 'magento-adobe-commerce-development') }}">Magento Development</a>, AI Application Development, <a href="{{ route('services.agentic-ai') }}">LLM &amp; RAG Development</a>, <a href="{{ route('pages.show', 'crm-erp-development') }}">CRM &amp; ERP Development</a>, <a href="{{ route('pages.show', 'apis-integrations') }}">API Integration</a>, Mobile Apps, <a href="{{ route('pages.show', 'white-label-development') }}">White-Label Project Delivery</a>, and Maintenance.</p>
            </article>

            <article class="home-aeo-card">
                <h3>Does RS ORANGETECH work with both Indian and international partners?</h3>
                <p>Yes, RS ORANGETECH partners with agencies, consultants, and businesses across India, the USA, United Kingdom, Canada, Australia, UAE, and Europe. All engineering is executed remotely from our India hub with IST, US EST, UK GMT/CET, UAE GST, and AEST overlap.</p>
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
                <h3>How does RS ORANGETECH structure agency and white-label partnerships?</h3>
                <p>Partners bring client development opportunities through our <a href="{{ route('agency-partners') }}">Agency Partnership Program</a>. RS Orange Tech handles technical estimation, architecture, and build execution under Mutual NDA via Referral Commissions, White-Label Project Delivery under your brand, or Strategic Partnerships.</p>
            </article>

            <article class="home-aeo-card">
                <h3>How can businesses or partners bring a project to RS ORANGETECH?</h3>
                <p>Agencies, IT consultants, business development partners, and businesses can apply via the <a href="{{ route('agency-partners') }}">Agency Partnership Program</a> or submit client requirements directly through our <a href="{{ route('quote') }}">project submission form</a>. Our engineering leads evaluate requirements and prepare transparent technical estimates.</p>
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
        <h2 id="faq-heading">Questions partners &amp; international clients ask before collaborating.</h2>
        <p style="margin-top:14px;color:var(--muted);line-height:1.65;">Clear answers covering partnership models, technical estimation, confidentiality, ownership, and post-launch support.</p>
    </div>
    <div class="faq-list">
        <details class="faq-item" open>
            <summary>How does RS Orange Tech partner with agencies and business development consultants?</summary>
            <p>Agencies, IT firms, and consultants introduce or bring client software development projects to RS Orange Tech. Our engineers handle technical estimation, architecture, development, QA, and ongoing support under Referral, White-Label Delivery, or Strategic Partnership terms.</p>
        </details>
        <details class="faq-item">
            <summary>How do you manage Indian and international project collaborations?</summary>
            <p>Based in Uttar Pradesh, India, we collaborate remotely with partners and clients across India, the US, UK, Canada, Australia, UAE, and Europe using transparent project estimation, shared Git repositories, and milestone walkthroughs.</p>
        </details>
        <details class="faq-item">
            <summary>How do you coordinate across international time zones?</summary>
            <p>We schedule overlapping collaboration windows aligned with IST, US EST, UK GMT, UAE GST, or Australian AEST business hours for estimation calls, standups, and sprint reviews.</p>
        </details>
        <details class="faq-item">
            <summary>Do you sign NDAs and protect client and partner relationships?</summary>
            <p>Yes. Mutual Non-Disclosure Agreements can be signed before sharing client briefs, credentials, or repositories, protecting partner relationships and client intellectual property.</p>
        </details>
        <details class="faq-item">
            <summary>Who retains ownership of source code and intellectual property?</summary>
            <p>Clients and partners retain ownership of custom source code, configurations, and intellectual property created for their project in line with the agreed contract upon milestone completion.</p>
        </details>
        <details class="faq-item">
            <summary>What commercial and partnership arrangements are supported?</summary>
            <p>Partnerships can operate via Referral Commissions, White-Label Project Delivery, Strategic Revenue/Project Sharing, or direct Fixed-Scope milestones—with all commercial terms agreed in writing prior to launch.</p>
        </details>
        <details class="faq-item">
            <summary>How are technical estimation and project milestones structured?</summary>
            <p>Once you share client requirements, RS Orange Tech evaluates scope, prepares transparent technical estimates, and breaks execution into defined staging milestones for sign-off.</p>
        </details>
        <details class="faq-item">
            <summary>Can partners bring clients needing dedicated engineers or custom software execution?</summary>
            <p>Yes. If your client needs dedicated Laravel, React, Next.js, Magento, or full-stack execution alongside custom project builds, our team manages delivery transparently under agreed partnership terms.</p>
        </details>
        <details class="faq-item">
            <summary>Can you take over maintenance and upgrades for an existing client application?</summary>
            <p>Yes. We perform a technical audit of existing Laravel, PHP, React, Node.js, WordPress, or commerce platforms and handle stabilization, upgrades, and ongoing support.</p>
        </details>
        <details class="faq-item">
            <summary>What ongoing technical support is available after project launch?</summary>
            <p>After delivery, RS Orange Tech provides optional ongoing technical support covering security updates, performance checks, bug fixes, and roadmap enhancements.</p>
        </details>
    </div>
</section>

<!-- 11. Final Conversion Section -->
<section class="premium-cta">
    <div>
        <p class="eyebrow">READY TO COLLABORATE ON A PROJECT?</p>
        <h2>Have Client Development Opportunities? Let&rsquo;s Deliver Together.</h2>
        <p>Bring a client project or apply for a long-term referral, white-label, or strategic partnership with our engineering team.</p>
    </div>
    <div class="cta-actions">
        <a class="button primary" href="{{ route('agency-partners') }}#partnership-form">Become a Partner <span aria-hidden="true">&rarr;</span></a>
        <a class="button premium-ghost" href="{{ route('quote') }}">Submit a Project</a>
    </div>
</section>
@endsection
