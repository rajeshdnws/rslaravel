@php
    $title = $title ?? "Software Development Agency Partnership Program | RS Orange Tech";
    $description = $description ?? "Have clients with software development requirements? Partner with RS Orange Tech for reliable web, eCommerce, CRM, ERP and AI development project delivery.";
    $keywords = "agency development partnership, software development business partnership, web development project partner, IT business referral partnership, white-label software development, software development project collaboration, digital agency technology partner, CRM and ERP development partner, AI development partnership";
@endphp
@extends('site.layout')

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Agency Partnership Program', 'url' => route('agency-partners')],
    ],
])
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="RS Orange Tech">
<meta property="og:site_name" content="RS Orange Tech">
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            '@id' => route('agency-partners') . '#webpage',
            'url' => route('agency-partners'),
            'name' => 'Agency Partnership Program | RS Orange Tech',
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => route('home') . '#website',
                'url' => route('home'),
                'name' => 'RS Orange Tech',
            ],
            'description' => $description,
        ],
        [
            '@type' => 'Service',
            'name' => 'Software Development Agency & Business Partnership Program',
            'serviceType' => 'Referral, White-Label Delivery, and Strategic Software Development Partnerships',
            'provider' => [
                '@id' => route('home') . '#organization',
            ],
            'areaServed' => ['IN', 'US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE'],
        ],
        [
            '@type' => 'HowTo',
            'name' => 'How the RS Orange Tech Agency & Business Partnership Model Works',
            'description' => 'Six-step collaboration process for agencies, IT consultants, software companies, and business development partners bringing client projects.',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Identify Client Opportunity', 'text' => 'Partner identifies a client requiring website, web application, eCommerce, CRM, ERP, AI, or custom software development.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Introduce Opportunity', 'text' => 'Partner introduces the client opportunity or project brief to RS Orange Tech under Mutual NDA.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Estimate & Plan', 'text' => 'RS Orange Tech evaluates technical requirements and prepares transparent estimates, timelines, and proposals.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Agree on Commercial Terms', 'text' => 'Both parties agree in writing on commercial structure (Referral, White-Label Delivery, or Strategic Partnership) and delivery responsibilities.'],
                ['@type' => 'HowToStep', 'position' => 5, 'name' => 'Execute & Deliver', 'text' => 'RS Orange Tech handles engineering, QA testing, deployment, and ongoing technical support.'],
                ['@type' => 'HowToStep', 'position' => 6, 'name' => 'Partner Commercial Benefit', 'text' => 'Partner receives the mutually agreed referral commission, revenue share, or commercial benefit upon project delivery milestones.'],
            ],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                ['@type' => 'Question', 'name' => 'How does the RS Orange Tech Agency Partnership Program work?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Digital agencies, IT consultants, software companies, and independent business development partners introduce or bring client software development projects to RS Orange Tech. Our engineering team handles technical estimation, architecture, development, QA, and ongoing support under Referral, White-Label Delivery, or Strategic Partnership agreements.']],
                ['@type' => 'Question', 'name' => 'What types of client projects can partners bring to RS Orange Tech?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Partners can bring business websites, custom web applications, Laravel and React platforms, Shopify and Magento / Adobe Commerce stores, custom CRM and ERP systems, mobile applications, API integrations, and AI / Agentic AI workflows.']],
                ['@type' => 'Question', 'name' => 'Do you support both referral commissions and white-label project delivery?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Partners can either introduce a client opportunity directly under an agreed referral commission, bring client builds for white-label delivery under their agency brand, or establish a strategic joint partnership—with commercial terms defined in writing before starting.']],
                ['@type' => 'Question', 'name' => 'Do you sign Mutual NDAs to protect our client network?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. We sign Mutual Non-Disclosure and non-solicitation agreements before reviewing client briefs, repositories, or technical specifications.']],
                ['@type' => 'Question', 'name' => 'Do you work with both Indian and international partners?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Operated from Uttar Pradesh, India, we execute software projects remotely for Indian and international partners across the US, UK, Canada, Australia, UAE, and Europe with IST, EST, GMT, GST, and AEST overlap.']],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    html {
        scroll-behavior: smooth;
    }
</style>
@endpush

@section('content')
<!-- Section 1: Hero Section -->
<section class="agency-hero">
    <div class="agency-hero-copy">
        <p class="eyebrow">AGENCY &amp; BUSINESS DEVELOPMENT PARTNERSHIP PROGRAM</p>
        <h1>Grow Your Business with a Reliable Software Development Partner.</h1>
        <p class="hero-subheadline">Your Client Opportunities. Our Engineering Expertise. One Strong Partnership.</p>
        <p class="hero-description">Have clients who need websites, web applications, eCommerce platforms, CRM, ERP or AI-powered solutions? Partner with RS Orange Tech and turn development opportunities into successful projects. We handle technical estimation, planning, development, delivery, and ongoing support.</p>

        <div class="actions">
            <a class="button primary hero-button" href="#partnership-form">Become a Partner</a>
            <a class="button premium-ghost hero-button" href="#partnership-form">Submit Your Project</a>
        </div>

        <p class="trust-bullets">
            <span>• Referral &amp; white-label models</span>
            <span>• Transparent technical estimation</span>
            <span>• Mutual NDA protection</span>
            <span>• India hub &bull; Global delivery</span>
        </p>
    </div>

    <!-- Section 2: Hero Visual (Partner -> RS Orange Tech -> Delivered Solution) -->
    <div class="agency-hero-visual">
        <div class="pipeline-card">
            <div class="pipeline-step step-agency">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <h4>Partner Introduces Opportunity</h4>
                <p>Client Needs Website, SaaS, eCommerce, CRM, ERP or AI</p>
            </div>

            <div class="pipeline-connector">
                <span class="connector-arrow" aria-hidden="true">&rarr;</span>
                <span class="connector-label">Mutual NDA</span>
            </div>

            <div class="pipeline-step step-rs">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </span>
                <h4>RS Orange Tech Executes</h4>
                <p>Estimation, Architecture, Full-Stack Build, QA &amp; Support</p>
            </div>

            <div class="pipeline-connector">
                <span class="connector-arrow" aria-hidden="true">&rarr;</span>
                <span class="connector-label">Agreed Terms</span>
            </div>

            <div class="pipeline-step step-client">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <h4>Shared Business Growth</h4>
                <p>Successful Client Delivery &amp; Agreed Partner Benefit</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: How Our Partnership Model Works (6 Clear Steps) -->
<section class="partnership-timeline-section">
    <div class="partnership-timeline-container">
        <div class="section-head text-center">
            <p class="eyebrow">OUR PARTNERSHIP MODEL</p>
            <h2>Turn Client Requirements Into Delivered Software Projects</h2>
            <p class="section-subtext">Bring us qualified client opportunities across India and international markets—we handle the engineering lifecycle from estimation to post-launch support.</p>
        </div>

        <div class="partnership-steps-six">
            <article class="ps-step-card">
                <span class="ps-step-label">Step One</span>
                <h3>Identify Client Need</h3>
                <p>Partner identifies a client requiring website, web application, eCommerce, CRM, ERP, AI, or custom software development.</p>
            </article>
            <article class="ps-step-card">
                <span class="ps-step-label">Step Two</span>
                <h3>Introduce the Opportunity</h3>
                <p>Partner shares the opportunity or project brief confidentially with RS Orange Tech under Mutual NDA.</p>
            </article>
            <article class="ps-step-card">
                <span class="ps-step-label">Step Three</span>
                <h3>Estimate &amp; Plan</h3>
                <p>RS Orange Tech evaluates technical requirements, architecture, and prepares transparent estimates and proposals.</p>
            </article>
            <article class="ps-step-card">
                <span class="ps-step-label">Step Four</span>
                <h3>Agree on Terms</h3>
                <p>Both parties align in writing on commercial structure, timeline milestones, and communication responsibilities.</p>
            </article>
            <article class="ps-step-card">
                <span class="ps-step-label">Step Five</span>
                <h3>Execute &amp; Deliver</h3>
                <p>Our engineering team builds, tests, deploys, and supports the completed software solution.</p>
            </article>
            <article class="ps-step-card">
                <span class="ps-step-label">Step Six</span>
                <h3>Agreed Partner Benefit</h3>
                <p>Partner receives the mutually agreed referral commission, revenue share, or commercial margin.</p>
            </article>
        </div>
    </div>
</section>

<!-- Section 4: Three Partnership Models (A, B, C) -->
<section class="core-message-section">
    <div class="core-message-container">
        <div class="section-head text-center">
            <p class="eyebrow">PARTNERSHIP MODELS</p>
            <h2>Three Commercial Ways to Collaborate on Client Projects</h2>
            <p class="section-subtext">Expand your service portfolio without building an in-house engineering team. Choose the collaboration arrangement that matches how you manage client accounts—with commercial terms always confirmed by mutual agreement.</p>
        </div>

        <div class="partnership-models-three">
            <article class="pm-card">
                <span class="pm-card-badge">Model A</span>
                <h3>Referral Partnership</h3>
                <ul>
                    <li>Introduce potential clients or software development projects directly to RS Orange Tech.</li>
                    <li>RS Orange Tech handles technical discovery, estimation, client proposals, engineering, and delivery.</li>
                    <li>Partner earns an agreed referral commission based on the mutually contracted engagement.</li>
                    <li>Commission structure and payout milestones are agreed clearly in writing before starting.</li>
                </ul>
            </article>

            <article class="pm-card">
                <span class="pm-card-badge">Model B</span>
                <h3>White-Label Project Delivery</h3>
                <ul>
                    <li>Your agency brings a client&rsquo;s software, web, commerce, or AI project to RS Orange Tech.</li>
                    <li>Our team engineers and delivers the solution confidentially under your agency&rsquo;s branding.</li>
                    <li>NDA confidentiality, staging previews, and client communication boundaries are set in advance.</li>
                    <li>Commercial pricing and technical delivery responsibilities are agreed clearly prior to kickoff.</li>
                </ul>
            </article>

            <article class="pm-card">
                <span class="pm-card-badge">Model C</span>
                <h3>Strategic Business Partnership</h3>
                <ul>
                    <li>Designed for long-term collaboration with digital agencies, IT firms, and business consultants.</li>
                    <li>Collaborate on joint technical bids, enterprise CRM/ERP deals, and ongoing product builds.</li>
                    <li>Operate under mutually agreed revenue-sharing or project-based commercial arrangements.</li>
                    <li>Build recurring multi-project delivery momentum supported by a single senior engineering team.</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- Section 5: Who We Are Looking For (All 7 Partner Types) -->
<section class="who-we-work-with">
    <div class="www-container">
        <div class="section-head text-center">
            <p class="eyebrow">WHO WE ARE LOOKING FOR</p>
            <h2>Built for Partners Who Bring Client Opportunities &amp; Grow Alongside Us</h2>
            <p class="section-subtext">Partners introduce or manage client relationships and project opportunities while RS Orange Tech handles technical estimation, architecture, software delivery, and ongoing support.</p>
        </div>

        <div class="www-grid">
            <article class="www-card">
                <span class="www-tag">GROWTH &amp; CAMPAIGNS</span>
                <h3>Digital Marketing Agencies</h3>
                <p>When marketing clients ask for custom landing systems, conversion-ready websites, CRM integrations, or eCommerce builds, introduce the opportunity and deliver complete technology without turning work away.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">DESIGN &amp; UX</span>
                <h3>Web Design &amp; Creative Agencies</h3>
                <p>Your studio leads brand direction and Figma UX while RS Orange Tech handles complex backend engineering, custom Laravel or headless Next.js portals, eCommerce checkouts, and technical QA.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">TECHNICAL PARTNERS</span>
                <h3>Software Development Companies</h3>
                <p>Collaborate with us when client requests require specialized Laravel, Magento 2, CRM/ERP, RAG/LLM, or cross-stack delivery—either jointly or as a structured white-label project partner.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">SYSTEM ADVISORY</span>
                <h3>IT Consulting Firms</h3>
                <p>Your consultants advise enterprise and mid-market accounts on transformation, while RS Orange Tech executes custom software, API middleware bridges, ERP portals, and workflow automation.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">BUSINESS NETWORKS</span>
                <h3>Independent Business Development Professionals</h3>
                <p>Have active relationships with founders and corporate buyers seeking software or web solutions? Introduce qualified opportunities and earn an agreed referral commission while our team manages delivery.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">GLOBAL AGENCIES</span>
                <h3>International Technology Agencies</h3>
                <p>Partner from the US, UK, Canada, Australia, UAE, or Europe with overlapping collaboration hours, transparent project estimation, and structured remote delivery from India.</p>
            </article>

            <article class="www-card">
                <span class="www-tag">CORPORATE NETWORKS</span>
                <h3>Business Consultants with Corporate Client Networks</h3>
                <p>Help corporate clients replace fragmented spreadsheets with custom CRM, ERP, billing, or AI automation platforms backed by reliable estimation and post-launch technical support.</p>
            </article>
        </div>
    </div>
</section>

<!-- Section 6: Why Partner With RS Orange Tech -->
<section class="why-agencies-section">
    <div class="why-agencies-container">
        <div class="section-head text-center">
            <p class="eyebrow">WHY PARTNER WITH US</p>
            <h2>Expand Your Service Portfolio Without Building an In-House Engineering Team.</h2>
        </div>

        <div class="why-agencies-grid">
            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <h3>Transparent Project Estimation</h3>
                <p>Bring us a client brief, RFP, or Figma prototype and receive clear technical scope breakdowns, milestones, and realistic timelines to support your commercial discussion.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <h3>End-to-End Engineering Delivery</h3>
                <p>From architecture design and backend APIs to frontend responsiveness, automated testing, and deployment—our engineers take complete responsibility for build quality.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>NDA &amp; Client Confidentiality</h3>
                <p>Mutual Non-Disclosure Agreements protect your partner network, client introductions, credentials, and intellectual property across every engagement.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Have Clients Needing Dedicated Execution?</h3>
                <p>Have clients who need dedicated developers or custom software development? Let&rsquo;s collaborate under agreed partnership terms with full engineering oversight.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <h3>India &amp; International Collaboration</h3>
                <p>Remote engineering delivered from India with scheduled communication overlap across IST, US EST, UK GMT, UAE GST, and Australian AEST time zones.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Ongoing Technical Support</h3>
                <p>Every delivered client platform can transition cleanly into ongoing maintenance, security patching, and feature iteration so client relationships stay strong post-launch.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 7: Client Development Opportunities You Can Bring -->
<section class="agency-services-section">
    <div class="agency-services-container">
        <div class="section-head text-center">
            <p class="eyebrow">PROJECT CAPABILITIES</p>
            <h2>Client Development Opportunities You Can Bring to RS Orange Tech</h2>
            <p class="section-subtext">Partner on complete turnkey client builds or specialized engineering modules across web, commerce, enterprise software, and AI.</p>
        </div>

        <div class="agency-services-grid">
            <div class="as-card">
                <h3>Website &amp; Web App Development</h3>
                <ul>
                    <li>Corporate business websites &amp; conversion portals</li>
                    <li>Multi-tenant SaaS platforms &amp; client dashboards</li>
                    <li>Laravel, PHP, Node.js, React &amp; Next.js applications</li>
                    <li>Role-based admin back-offices &amp; workflows</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>eCommerce &amp; Adobe Commerce</h3>
                <ul>
                    <li>Magento 2 / Adobe Commerce stores &amp; custom modules</li>
                    <li>Shopify customizations &amp; B2B wholesale portals</li>
                    <li>WooCommerce platforms &amp; custom checkout flows</li>
                    <li>Payment gateway, shipping &amp; ERP order sync</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>CRM, ERP &amp; Custom Software</h3>
                <ul>
                    <li>Custom CRM lead &amp; quotation pipelines</li>
                    <li>ERP inventory, procurement &amp; invoicing portals</li>
                    <li>HR, payroll &amp; document automation systems</li>
                    <li>Legacy platform modernization &amp; migrations</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>AI &amp; Agentic AI Systems</h3>
                <ul>
                    <li>LLM integrations (OpenAI, Claude, Gemini)</li>
                    <li>RAG knowledge assistants over business docs</li>
                    <li>CRM &amp; workflow automation pipelines</li>
                    <li>AI-assisted customer support workflows</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>Mobile App Development</h3>
                <ul>
                    <li>iOS &amp; Android native mobile applications</li>
                    <li>Flutter &amp; React Native cross-platform builds</li>
                    <li>API-connected customer &amp; operations apps</li>
                    <li>Store preparation &amp; post-launch updates</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>API Integration &amp; Maintenance</h3>
                <ul>
                    <li>Custom REST &amp; GraphQL API engineering</li>
                    <li>CRM, ERP, accounting &amp; webhook bridges</li>
                    <li>Performance tuning, security patches &amp; audits</li>
                    <li>Long-term post-launch technical support</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Section 8: Portfolio / Proof of Execution -->
<section class="live-portfolio-section" id="portfolio" aria-labelledby="portfolio-heading">
    <div class="live-portfolio-head">
        <p class="eyebrow">SELECTED ENGINEERING WORK</p>
        <h2 id="portfolio-heading">Platforms &amp; Systems Built by Our Team</h2>
        <p>Representative web applications, SaaS tools, EdTech portals, and commerce platforms engineered at RS Orange Tech.</p>
    </div>
    <div class="live-portfolio-wrap">
        <button class="live-portfolio-nav live-portfolio-prev" type="button" aria-label="Previous project" data-portfolio-prev>&lsaquo;</button>
        <div class="live-portfolio-track" data-portfolio-track>
        @foreach ($projects->take(6) as $project)
            @php
                $rawImg = is_object($project) ? ($project->image ?? 'design.png') : ($project['image'] ?? 'design.png');
                $projectTitle = is_object($project) ? ($project->title ?? 'Project') : ($project['title'] ?? 'Project');
                $projectCategory = is_object($project) ? ($project->category ?? 'Case Study') : ($project['category'] ?? 'Case Study');
                $projectBody = is_object($project) ? ($project->excerpt ?? ($project->body ?? 'Project details coming soon.')) : ($project['excerpt'] ?? ($project['body'] ?? 'Project details coming soon.'));
                $projectSlug = is_object($project) && isset($project->slug) ? $project->slug : \Illuminate\Support\Str::slug($projectTitle);
                $fallbackImg = config("case_studies.projects.{$projectSlug}.fallback_image", 'design.png');
                $projectImage = is_file(public_path('site-assets/' . ltrim((string) $rawImg, '/')))
                    ? ltrim((string) $rawImg, '/')
                    : $fallbackImg;
                $projectUrl = route('portfolio.show', ['slug' => $projectSlug]);
                $projectTech = is_object($project) ? (explode(',', $project->tech_stack ?? '') ?: []) : ($project['tech'] ?? []);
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
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($projectBody), 140) }}</p>
                    <a href="{{ $projectUrl }}">View Case Study <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        @endforeach
        </div>
        <button class="live-portfolio-nav live-portfolio-next" type="button" aria-label="Next project" data-portfolio-next>&rsaquo;</button>
    </div>
</section>

<!-- Section 9: Partnership FAQ -->
<section class="faq-container-section">
    <div class="faq-inner-container">
        <div class="section-head text-center">
            <p class="eyebrow">PARTNERSHIP FAQ</p>
            <h2>Frequently Asked Partnership Questions</h2>
        </div>

        <div class="faq-list-block">
            <article class="faq-item">
                <h3>How does the RS Orange Tech Agency Partnership Program work?</h3>
                <p>Digital agencies, IT consultants, software companies, and independent business development partners introduce or bring client software development projects to RS Orange Tech. Our engineers evaluate scope, prepare estimates, build the solution, and provide ongoing support under mutually agreed commercial terms.</p>
            </article>

            <article class="faq-item">
                <h3>Can we earn a referral commission by introducing a client project?</h3>
                <p>Yes. Under our Referral Partnership model, partners introduce client opportunities and receive a mutually agreed referral commission once contracted milestones proceed. Commission structures are agreed in writing per partnership—we never make blanket fixed-income guarantees.</p>
            </article>

            <article class="faq-item">
                <h3>Can RS Orange Tech execute client builds on a white-label basis?</h3>
                <p>Yes. When an agency brings a client project and prefers RS Orange Tech to execute behind the agency&rsquo;s brand, we follow a structured White-Label Project Delivery arrangement under Mutual NDA with agreed communication boundaries.</p>
            </article>

            <article class="faq-item">
                <h3>What types of software projects can we bring to RS Orange Tech?</h3>
                <p>Partners bring custom websites, SaaS platforms, Laravel/PHP applications, React and Next.js builds, Magento / Shopify / WooCommerce stores, custom CRM &amp; ERP software, mobile apps, API integrations, and AI / RAG systems.</p>
            </article>

            <article class="faq-item">
                <h3>Do you work with both Indian and international partners?</h3>
                <p>Yes. Based in Uttar Pradesh, India, we collaborate smoothly with partners across India as well as international partners in the US, UK, Canada, Australia, UAE, and Europe with IST, EST, GMT, GST, and AEST overlap.</p>
            </article>
        </div>
    </div>
</section>

<!-- Section 10: Partner & Project Submission Form -->
<section class="partnership-form-section" id="partnership-form">
    <div class="partnership-form-container">
        <div class="section-head text-center">
            <p class="eyebrow">BECOME A PARTNER OR SUBMIT A PROJECT</p>
            <h2>Apply for Partnership or Submit a Client Project</h2>
            <p class="section-subtext">Share your details and the client development opportunity you would like us to estimate and deliver. All submissions are confidential.</p>
        </div>

        @if(session('status'))
            <div class="alert-success-notification">
                <span class="alert-icon">✓</span>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error-notification">
                <span class="alert-icon">⚠</span>
                <div>
                    <strong>Please resolve the following issues:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form class="b2b-partnership-form" method="POST" action="{{ route('agency-partners.submit') }}">
            @csrf
            <input type="text" name="my_custom_country_verify" style="display:none !important;" tabindex="-1" autocomplete="off">

            <div class="form-row">
                <div class="form-group">
                    <label for="form-name">Full Name <span class="required">*</span></label>
                    <input type="text" id="form-name" name="name" value="{{ old('name') }}" placeholder="e.g. Alex Morgan" required>
                </div>

                <div class="form-group">
                    <label for="form-company">Company Name <span class="required">*</span></label>
                    <input type="text" id="form-company" name="company_name" value="{{ old('company_name', old('agency_name')) }}" placeholder="e.g. Apex Digital Consulting" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-email">Business Email <span class="required">*</span></label>
                    <input type="email" id="form-email" name="email" value="{{ old('email') }}" placeholder="e.g. alex@company.com" required>
                </div>

                <div class="form-group">
                    <label for="form-phone">Phone / WhatsApp</label>
                    <input type="text" id="form-phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. +1 555 234 5678 / +91 ...">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-website">Website URL</label>
                    <input type="url" id="form-website" name="website" value="{{ old('website') }}" placeholder="e.g. https://yourcompany.com">
                </div>

                <div class="form-group">
                    <label for="form-country">Country</label>
                    <input type="text" id="form-country" name="country" value="{{ old('country') }}" placeholder="e.g. United States, UK, India, UAE">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-partner-type">Partner Type</label>
                    <select id="form-partner-type" name="partner_type">
                        <option value="" @selected(old('partner_type') == '')>-- Select Partner Type --</option>
                        <option value="Digital Agency" @selected(old('partner_type') == 'Digital Agency')>Digital Agency</option>
                        <option value="Web Development Agency" @selected(old('partner_type') == 'Web Development Agency')>Web Development Agency</option>
                        <option value="Software Company" @selected(old('partner_type') == 'Software Company')>Software Company</option>
                        <option value="IT Consulting Firm" @selected(old('partner_type') == 'IT Consulting Firm')>IT Consulting Firm</option>
                        <option value="Independent Business Development Partner" @selected(old('partner_type') == 'Independent Business Development Partner')>Independent Business Development Partner</option>
                        <option value="Other" @selected(old('partner_type') == 'Other')>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="form-partnership-model">Partnership Model</label>
                    <select id="form-partnership-model" name="partnership_model">
                        <option value="" @selected(old('partnership_model') == '')>-- Select Partnership Model --</option>
                        <option value="Referral Partnership" @selected(old('partnership_model') == 'Referral Partnership')>Referral Partnership</option>
                        <option value="White-Label Project Delivery" @selected(old('partnership_model') == 'White-Label Project Delivery')>White-Label Project Delivery</option>
                        <option value="Strategic Business Partnership" @selected(old('partnership_model') == 'Strategic Business Partnership')>Strategic Business Partnership</option>
                        <option value="Not Sure Yet" @selected(old('partnership_model') == 'Not Sure Yet')>Not Sure Yet</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-project-type">Project Type <span class="required">*</span></label>
                    <select id="form-project-type" name="project_type" required>
                        <option value="" @selected(old('project_type') == '')>-- Select Project Type --</option>
                        <option value="Website Development" @selected(old('project_type') == 'Website Development')>Website Development</option>
                        <option value="Web Application Development" @selected(old('project_type') == 'Web Application Development')>Web Application Development</option>
                        <option value="eCommerce Development" @selected(old('project_type') == 'eCommerce Development')>eCommerce Development</option>
                        <option value="CRM / ERP Development" @selected(old('project_type') == 'CRM / ERP Development')>CRM / ERP Development</option>
                        <option value="AI / Agentic AI Development" @selected(old('project_type') == 'AI / Agentic AI Development')>AI / Agentic AI Development</option>
                        <option value="Mobile Application Development" @selected(old('project_type') == 'Mobile Application Development')>Mobile Application Development</option>
                        <option value="Custom Software Development" @selected(old('project_type') == 'Custom Software Development')>Custom Software Development</option>
                        <option value="Other" @selected(old('project_type') == 'Other')>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="form-estimated-budget">Estimated Project Budget <span class="label-hint">(Optional)</span></label>
                    <select id="form-estimated-budget" name="estimated_budget">
                        <option value="" @selected(old('estimated_budget') == '')>-- Optional Budget Range --</option>
                        <option value="Under $5,000 USD / INR Equivalent" @selected(old('estimated_budget') == 'Under $5,000 USD / INR Equivalent')>Under $5,000 USD / INR Equivalent</option>
                        <option value="$5,000 - $15,000 USD" @selected(old('estimated_budget') == '$5,000 - $15,000 USD')>$5,000 - $15,000 USD</option>
                        <option value="$15,000 - $35,000 USD" @selected(old('estimated_budget') == '$15,000 - $35,000 USD')>$15,000 - $35,000 USD</option>
                        <option value="$35,000+ USD" @selected(old('estimated_budget') == '$35,000+ USD')>$35,000+ USD</option>
                        <option value="Need Technical Estimate First" @selected(old('estimated_budget') == 'Need Technical Estimate First')>Need Technical Estimate First</option>
                    </select>
                </div>
            </div>

            <div class="form-group full-width">
                <label for="form-start-date">Expected Project Start Date <span class="label-hint">(Optional)</span></label>
                <input type="date" id="form-start-date" name="expected_start_date" value="{{ old('expected_start_date') }}">
            </div>

            <div class="form-group full-width">
                <label for="form-project-description">Project Description <span class="required">*</span></label>
                <textarea id="form-project-description" name="project_description" rows="5" placeholder="Describe the client's business requirements, core features, integrations, or links to specifications you would like our team to estimate..." required>{{ old('project_description', old('message')) }}</textarea>
            </div>

            <div class="form-group full-width">
                <label for="form-additional-info">Additional Information <span class="label-hint">(Optional)</span></label>
                <textarea id="form-additional-info" name="additional_information" rows="3" placeholder="Share preferred communication cadence, NDA preferences, or partner commercial notes (optional)...">{{ old('additional_information') }}</textarea>
            </div>

            <div class="form-submit full-width">
                <button type="submit" class="button primary">Submit Partnership &amp; Project Details <span>&rarr;</span></button>
                <p style="margin: 12px 0 0; font-size: 13px; color: #64748b;">Confidential Review &bull; Mutual NDA Available &bull; Technical Estimation &amp; End-to-End Delivery</p>
            </div>
        </form>
    </div>
</section>

<!-- Section 11: Final CTA -->
<section class="premium-cta">
    <div>
        <p class="eyebrow">YOUR CLIENT OPPORTUNITIES. OUR ENGINEERING EXPERTISE.</p>
        <h2>Ready to Collaborate on Your Next Client Project?</h2>
        <p>Start a confidential conversation under Mutual NDA covering Referral Commissions, White-Label Project Delivery, or Strategic Partnerships.</p>
    </div>
    <div class="cta-actions">
        <a class="button primary" href="#partnership-form">Become a Partner</a>
        <a class="button premium-ghost" href="{{ route('quote') }}">Submit a Project</a>
    </div>
</section>
@endsection
