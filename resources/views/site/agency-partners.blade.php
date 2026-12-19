@php
    $title = "Agency Development Partner | White-Label Web Development | RS Orange Tech";
    $description = "RS Orange Tech provides white-label web, software, e-commerce, mobile and AI development for digital agencies. Extend your team without hiring more developers.";
    $keywords = "agency development partner, white-label web development, white-label development company, development partner for agencies, outsourced web development for agencies, agency development services, dedicated development team, software development partner, web development outsourcing";
@endphp
@extends('site.layout')

@push('head')
@include('site.partials.breadcrumbs-schema', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Agency Partners', 'url' => route('agency-partners')],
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
            'name' => 'Agency Development Partner & White-Label Web Development',
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => route('home') . '#website',
                'url' => route('home'),
                'name' => 'RS Orange Tech'
            ],
            'description' => 'White-label web, mobile, e-commerce and AI development partners for digital agencies and SaaS platforms.'
        ],
        [
            '@type' => 'Service',
            'name' => 'White-Label Web & Software Development Services',
            'serviceType' => 'White-Label Engineering Partner for Agencies',
            'provider' => [
                '@id' => route('home') . '#organization'
            ],
            'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE']
        ],
        [
            '@type' => 'HowTo',
            'name' => 'How White-Label Agency Partnerships Work at RS Orange Tech',
            'description' => 'Five-step confidential onboarding workflow for agencies, studios, consultancies, and freelancers.',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Share Requirements', 'text' => 'Send project scope, Figma designs, spec sheets, or requirements under NDA.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Technical Review', 'text' => 'Our engineering team evaluates complexity, stack compatibility, and delivery milestones.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Scope & Plan', 'text' => 'Align on milestones, dedicated developers or team roles, and communication channels.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Develop & QA', 'text' => 'Build inside your Git workflow, conduct code reviews, and test across devices.'],
                ['@type' => 'HowToStep', 'position' => 5, 'name' => 'Deploy & Deliver', 'text' => 'Review staging deliverables and launch confidentially under your agency brand.'],
            ]
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                ['@type' => 'Question', 'name' => 'Do you work with agencies as a white-label development partner?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. We operate as a quiet technical back-office. All code, files, and deployment pipelines remain under your brand, and we sign an NDA before reviewing any codebase or specs.']],
                ['@type' => 'Question', 'name' => 'Can you work with our existing developers?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Our developers integrate cleanly into Slack, Jira, GitHub, and GitLab project boards alongside your internal team.']],
                ['@type' => 'Question', 'name' => 'Can you work with an existing codebase?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes, subject to a technical review of code structure, dependencies, and outstanding issues.']],
                ['@type' => 'Question', 'name' => "Can you work with our client's technology stack?", 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes, across our core stacks including Laravel, PHP, Node.js, React, Next.js, Vue, WordPress, WooCommerce, Shopify, Magento, Flutter, and cloud integrations.']],
                ['@type' => 'Question', 'name' => 'Do you sign NDAs?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Mutual Non-Disclosure Agreements protect your agency, intellectual property, and end-client relationships before specs are shared.']],
                ['@type' => 'Question', 'name' => 'Can we start with a small project?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Agencies frequently begin with a scoped build or module to verify code standards and communication.']],
                ['@type' => 'Question', 'name' => 'Do you provide dedicated developers?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Dedicated backend, frontend, e-commerce, or full-stack developers are available on monthly retainers.']],
                ['@type' => 'Question', 'name' => 'Can you work directly with our project manager or designer?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Our engineers report progress cleanly to your project managers, designers, and technical leads inside your workspace.']],
                ['@type' => 'Question', 'name' => 'Can you provide ongoing maintenance?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Ongoing retainer maintenance covers security updates, monitoring, bug fixing, and incremental client work.']],
                ['@type' => 'Question', 'name' => 'Which countries do you work with?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'We partner with agencies across the US, UK, Canada, Australia, UAE, and Europe with daily EST, GMT, GST, and AEST overlap.']],
            ]
        ]
    ]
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
        <p class="eyebrow">Confidential White-Label Engineering Partner</p>
        <h1>Your Development Team Behind the Scenes</h1>
        <p class="hero-subheadline">White-Label Software, Web &amp; Product Engineering for International Agencies, Studios &amp; Consultancies</p>
        <p class="hero-description">Partner with RS Orange Tech to expand your technical delivery without adding permanent payroll overhead. We collaborate behind the scenes under mutual NDA with digital agencies, web development agencies, creative studios, marketing agencies, software consultancies, and independent consultants.</p>
        
        <div class="actions">
            <a class="button primary hero-button" href="#partnership-form">Start a Partnership Inquiry</a>
            <a class="button premium-ghost hero-button" href="#partnership-form">Discuss a Client Build</a>
        </div>
        
        <p class="trust-bullets">
            <span>• NDA-based collaboration</span>
            <span>• Strict client confidentiality</span>
            <span>• White-label delivery</span>
            <span>• Flexible project capacity</span>
        </p>
    </div>

    <!-- Section 2: Hero Visual (Agency -> RS -> Client Pipeline) -->
    <div class="agency-hero-visual">
        <div class="pipeline-card">
            <div class="pipeline-step step-agency">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M9 12h12"/></svg>
                </span>
                <h4>Your Agency / Studio</h4>
                <p>Client Relationship / Strategy / Creative Direction</p>
            </div>
            
            <div class="pipeline-connector">
                <span class="connector-arrow" aria-hidden="true">&rarr;</span>
                <span class="connector-label">Mutual NDA</span>
            </div>

            <div class="pipeline-step step-rs">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </span>
                <h4>RS Orange Tech</h4>
                <p>Full-Stack Engineering / Integrations / QA</p>
            </div>

            <div class="pipeline-connector">
                <span class="connector-arrow" aria-hidden="true">&rarr;</span>
                <span class="connector-label">White-Label</span>
            </div>

            <div class="pipeline-step step-client">
                <span class="step-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F47721" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <h4>Your Client</h4>
                <p>Delivered Confidentially Under Your Brand</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: The Core Message -->
<section class="core-message-section">
    <div class="core-message-container">
        <div class="section-head text-center">
            <p class="eyebrow">HOW WE WORK</p>
            <h2>You Lead the Client Relationship. We Engineer Behind the Scenes.</h2>
            <p class="section-subtext">Your agency does not need to recruit a full-time hire every time a specialized technical brief lands. RS Orange Tech plugs into your workflow as a confidential technical team — aligning on realistic scope, technology stack compatibility, and reliable milestone delivery under your brand.</p>
        </div>

        <div class="core-message-grid">
            <div class="core-card">
                <h3>You Own Client Strategy</h3>
                <p>Your agency or consultancy leads discovery, branding, UX creative direction, client communication, and commercial margin.</p>
            </div>
            
            <div class="core-card">
                <h3>We Execute Under NDA</h3>
                <p>Our engineers build inside your Git repositories and staging workflows covering backend, frontend, e-commerce, APIs, mobile, AI, and QA.</p>
            </div>

            <div class="core-card">
                <h3>You Deliver With Confidence</h3>
                <p>Zero public disclosure and zero direct client outreach — protecting your client confidentiality across one-off builds and multi-year retainers.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Why Agencies Partner With Us -->
<section class="why-agencies-section">
    <div class="why-agencies-container">
        <div class="section-head text-center">
            <p class="eyebrow">PARTNERSHIP BENEFITS</p>
            <h2>Flexible Engineering Capacity Without Fixed Payroll Overhead</h2>
        </div>

        <div class="why-agencies-grid">
            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
                <h3>Flexible Project Capacity</h3>
                <p>Scale engineering capacity responsibly across peak client demand without inflating fixed monthly payroll during quieter quarters.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Dedicated Developers &amp; Leads</h3>
                <p>Add dedicated full-stack, Laravel, PHP, React/Next.js, or e-commerce engineers scoped cleanly to your studio’s active backlog.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <h3>Existing Stack Compatibility</h3>
                <p>We adapt to your client’s approved stack — Laravel, PHP, Node.js, React, Next.js, WordPress, Shopify, Magento, or Flutter — rather than forcing rewrites.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>NDA &amp; Client Confidentiality</h3>
                <p>Mutual Non-Disclosure Agreements safeguard project briefs, repositories, credentials, and end-client identities with strict white-label boundaries.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <h3>Project-Based or Retainer Fit</h3>
                <p>Collaborate through milestone-scoped project builds for new client wins or predictable dedicated developer retainers for steady production flow.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Long-Term Technical Partnerships</h3>
                <p>Build enduring continuity across launches, security updates, ERP integrations, and ongoing client care with the engineers who shipped the code.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 5: Services For Agencies -->
<section class="agency-services-section">
    <div class="agency-services-container">
        <div class="section-head text-center">
            <p class="eyebrow">SERVICES</p>
            <h2>Development Services Your Agency Can Outsource to Us</h2>
            <p class="section-subtext">Outsource specific development components or complete end-to-end engineering tasks.</p>
        </div>

        <div class="agency-services-grid">
            <div class="as-card">
                <h3>Web Development</h3>
                <ul>
                    <li>Business websites & landing pages</li>
                    <li>SaaS platforms & portals</li>
                    <li>Custom client dashboards</li>
                    <li>Admin back-offices & workflows</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>E-commerce</h3>
                <ul>
                    <li>WooCommerce & WordPress e-shops</li>
                    <li>Shopify customizations & APIs</li>
                    <li>Magento / Adobe Commerce platforms</li>
                    <li>Custom multi-gateway checkouts</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>Custom Software</h3>
                <ul>
                    <li>Business workflow software</li>
                    <li>CRM & ERP configurations</li>
                    <li>Internal business tools</li>
                    <li>Database migrations & scripts</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>Mobile Development</h3>
                <ul>
                    <li>iOS & Android native apps</li>
                    <li>Flutter cross-platform apps</li>
                    <li>React Native mobile applications</li>
                    <li>REST API-connected app builds</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>AI Development</h3>
                <ul>
                    <li>LLM integrations (OpenAI, Claude, Gemini)</li>
                    <li>Smart AI chatbots & virtual assistants</li>
                    <li>Workflows & data automation tools</li>
                    <li>Vector database & search setups</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>API & Integrations</h3>
                <ul>
                    <li>Custom API integrations & middleware</li>
                    <li>CRM, ERP, and payment connections</li>
                    <li>Headless CMS connectors</li>
                    <li>Automated webhooks & synchronization</li>
                </ul>
            </div>

            <div class="as-card">
                <h3>Maintenance & Support</h3>
                <ul>
                    <li>Emergency bug fixing & security updates</li>
                    <li>Performance caching & speed audits</li>
                    <li>Server monitoring & platform updates</li>
                    <li>Retainer-based ongoing updates</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Technology Flexibility -->
<section class="tech-home premium-tech">
    <div class="tech-section-head">
        <p class="eyebrow">COMPATIBILITY</p>
        <h2>We Work With Your Technology Stack</h2>
        <p>Already have a project specification or an existing codebase? That's fine. Our engineers can work with your existing technology stack instead of forcing you into a specific platform.</p>
        <a class="button primary" href="{{ route('technologies') }}">Explore Full Technology Guide</a>
    </div>
    
    <div class="tech-categories">
        <div class="tech-category">
            <h3>Frontend</h3>
            <div class="tech-grid">
                <span>React</span>
                <span>Next.js</span>
                <span>Angular</span>
                <span>Vue</span>
                <span>HTML/CSS/JavaScript</span>
            </div>
        </div>
        
        <div class="tech-category">
            <h3>Backend</h3>
            <div class="tech-grid">
                <span>PHP</span>
                <span>Laravel</span>
                <span>Node.js</span>
                <span>Python</span>
                <span>Java</span>
                <span>.NET</span>
            </div>
        </div>
        
        <div class="tech-category">
            <h3>Mobile</h3>
            <div class="tech-grid">
                <span>Flutter</span>
                <span>React Native</span>
                <span>Kotlin</span>
                <span>Swift</span>
            </div>
        </div>
        
        <div class="tech-category">
            <h3>E-commerce</h3>
            <div class="tech-grid">
                <span>WooCommerce</span>
                <span>Shopify</span>
                <span>Magento</span>
                <span>Adobe Commerce</span>
            </div>
        </div>
        
        <div class="tech-category">
            <h3>AI</h3>
            <div class="tech-grid">
                <span>OpenAI</span>
                <span>Claude</span>
                <span>Gemini</span>
                <span>LangChain</span>
            </div>
        </div>
        
        <div class="tech-category">
            <h3>Cloud / DevOps</h3>
            <div class="tech-grid">
                <span>AWS</span>
                <span>Docker</span>
                <span>Kubernetes</span>
                <span>Cloudflare</span>
            </div>
        </div>
    </div>
</section>

<!-- Section 7: Our AI-Assisted Development Approach -->
<section class="ai-development-block">
    <div class="ai-development-container">
        <div class="ai-block-copy">
            <p class="eyebrow">MODERN DEVELOPMENT</p>
            <h2>Modern Development. Human Engineering.</h2>
            <p>Our engineers use modern AI-assisted development tools to accelerate research, coding, debugging, testing and documentation. AI helps our team move faster, while architecture, security, code quality and final engineering decisions remain under experienced human oversight.</p>
        </div>
        <div class="ai-block-badge" aria-hidden="true">
            <div class="ai-badge-circle">
                <span>AI</span>
                <div class="ai-badge-orbit"></div>
            </div>
        </div>
    </div>
</section>

<!-- Section 8: How the Partnership Works -->
<section class="partnership-timeline-section">
    <div class="partnership-timeline-container">
        <div class="section-head text-center">
            <p class="eyebrow">ROADMAP</p>
            <h2>How the Partnership Works</h2>
            <p class="section-subtext">A simple, transparent onboarding workflow from intake to release.</p>
        </div>

        <div class="timeline-wrapper">
            <div class="timeline-line" aria-hidden="true"></div>
            <div class="timeline-steps">
                <div class="timeline-step-item">
                    <span class="step-num">01</span>
                    <h4>Share Requirements</h4>
                    <p>Send project scope, designs (Figma), spec sheets, or requirements.</p>
                </div>
                <div class="timeline-step-item">
                    <span class="step-num">02</span>
                    <h4>Technical Review</h4>
                    <p>Our engineering team evaluates complexity, stack, and delivery schedule.</p>
                </div>
                <div class="timeline-step-item">
                    <span class="step-num">03</span>
                    <h4>Scope & Plan</h4>
                    <p>We align on milestones, developers, delivery dates, and expectations.</p>
                </div>
                <div class="timeline-step-item">
                    <span class="step-num">04</span>
                    <h4>Develop & QA</h4>
                    <p>We build, code, perform code-reviews, and test cross-device functionality.</p>
                </div>
                <div class="timeline-step-item">
                    <span class="step-num">05</span>
                    <h4>Deploy & Deliver</h4>
                    <p>You review the build and deliver the final product to your client.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 9: Engagement Models -->
<section class="engagement-models-section">
    <div class="engagement-models-container">
        <div class="section-head text-center">
            <p class="eyebrow">ENGAGEMENT MODELS</p>
            <h2>Choose the Partnership Model That Fits Your Agency</h2>
        </div>

        <div class="engagement-grid">
            <div class="engagement-card">
                <h3>Project-Based</h3>
                <p class="model-badge">Fixed Scope</p>
                <p class="engagement-desc">Ideal for fixed-scope builds, landing pages, website migrations, and e-commerce setups with clear deliverables.</p>
                <a class="button premium-ghost font-sm" href="#partnership-form">Discuss a Project</a>
            </div>

            <div class="engagement-card">
                <h3>Dedicated Developer</h3>
                <p class="model-badge">Hourly / Month</p>
                <p class="engagement-desc">Add an experienced PHP, Laravel, React or Shopify developer directly to your Slack/Jira team for capacity overflow.</p>
                <a class="button premium-ghost font-sm" href="#partnership-form">Request Developer</a>
            </div>

            <div class="engagement-card">
                <h3>Dedicated Team</h3>
                <p class="model-badge">Full Engineering</p>
                <p class="engagement-desc">Deploy a cross-functional development team comprising frontend, backend, QA, and DevOps specialists.</p>
                <a class="button premium-ghost font-sm" href="#partnership-form">Build a Team</a>
            </div>

            <div class="engagement-card">
                <h3>Ongoing Retainer</h3>
                <p class="model-badge">Monthly Maintenance</p>
                <p class="engagement-desc">Get ongoing development retainers for legacy application updates, monthly bug checks, and SEO updates.</p>
                <a class="button premium-ghost font-sm" href="#partnership-form">Become a Partner</a>
            </div>
        </div>
    </div>
</section>

<!-- Section 10: White-Label Workflow -->
<section class="white-label-workflow-section">
    <div class="wl-workflow-container">
        <div class="section-head text-center">
            <p class="eyebrow">BEHIND THE SCENES</p>
            <h2>Your Brand. Your Client. Your Relationship.</h2>
            <p class="section-subtext">We operate as a quiet, behind-the-scenes technical team. All communication, deliverables, and platforms remain securely under your banner.</p>
        </div>

        <div class="workflow-flow-diagram">
            <div class="flow-step">
                <span class="flow-num">1</span>
                <p>Agency receives the client request</p>
            </div>
            <div class="flow-connector" aria-hidden="true">➔</div>
            <div class="flow-step">
                <span class="flow-num">2</span>
                <p>Agency sends technical specs to us</p>
            </div>
            <div class="flow-connector" aria-hidden="true">➔</div>
            <div class="flow-step">
                <span class="flow-num">3</span>
                <p>RS Orange Tech handles the engineering</p>
            </div>
            <div class="flow-connector" aria-hidden="true">➔</div>
            <div class="flow-step">
                <span class="flow-num">4</span>
                <p>Agency manages client approvals</p>
            </div>
            <div class="flow-connector" aria-hidden="true">➔</div>
            <div class="flow-step">
                <span class="flow-num">5</span>
                <p>Completed product delivered to client</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 11: Who We Work With -->
<section class="who-we-work-with">
    <div class="www-container">
        <div class="section-head text-center">
            <p class="eyebrow">WHO WE PARTNER WITH</p>
            <h2>Built for International Agencies, Studios, Consultancies &amp; Independent Leads</h2>
            <p class="section-subtext">Confidential white-label engineering structured around how each partner type plans, sells, and delivers client work.</p>
        </div>

        <div class="www-grid">
            <div class="www-card">
                <span class="www-tag">FULL-SERVICE DIGITAL</span>
                <h3>Digital Agencies</h3>
                <p>Extend internal engineering teams across custom web platforms, client portals, e-commerce, and multi-system API integrations during overlapping peak projects.</p>
            </div>

            <div class="www-card">
                <span class="www-tag">ENGINEERING OVERFLOW</span>
                <h3>Web Development Agencies</h3>
                <p>Plug specialized Laravel, PHP, Node.js, React/Next.js, WordPress, or Magento engineers straight into your Git branches and Jira workflows under white-label NDA.</p>
            </div>

            <div class="www-card">
                <span class="www-tag">DESIGN-TO-CODE</span>
                <h3>Creative Studios</h3>
                <p>Turn Figma brand systems, responsive prototypes, and interactive campaigns into clean, fast production builds while your team focuses on art direction and UX.</p>
            </div>

            <div class="www-card">
                <span class="www-tag">CAMPAIGN &amp; CONVERSION</span>
                <h3>Marketing Agencies</h3>
                <p>Implement conversion landing pages, CRM/webhook lead routing, SEO technical repairs, and analytics-ready storefronts reliably behind your client strategy.</p>
            </div>

            <div class="www-card">
                <span class="www-tag">ENTERPRISE ADVISORY</span>
                <h3>Software Consultancies</h3>
                <p>Add dedicated engineering pods to execute approved architectural blueprints, ERP/CRM integrations, legacy modernization, and AI workflow automation.</p>
            </div>

            <div class="www-card">
                <span class="www-tag">SOLO ARCHITECTS &amp; PMs</span>
                <h3>Freelancers &amp; Independent Consultants</h3>
                <p>Take on full-stack scopes confidently when you handle strategy or design — relying on us for backend databases, APIs, QA, and ongoing client maintenance.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 12: What You Can Send Us -->
<section class="onboarding-scope-section">
    <div class="onboarding-scope-container">
        <div class="section-head text-center">
            <p class="eyebrow">EASY ONBOARDING</p>
            <h2>Have a Project Already? Send Us What You Have.</h2>
            <p class="section-subtext">You don't need a perfectly prepared specification. Send whatever you have and we'll help identify the technical requirements.</p>
        </div>

        <div class="scope-grid">
            <div class="scope-item">Figma designs</div>
            <div class="scope-item">Wireframes & Mockups</div>
            <div class="scope-item">Existing codebase links</div>
            <div class="scope-item">Client project briefs</div>
            <div class="scope-item">Legacy site URLs</div>
            <div class="scope-item">Technical specifications</div>
            <div class="scope-item">API documentation</div>
            <div class="scope-item">Feature wishlists</div>
        </div>

        <div class="text-center" style="margin-top: 40px;">
            <a class="button primary" href="#partnership-form">Send Project Details</a>
        </div>
    </div>
</section>

<!-- Section 13: Case Studies -->
<section class="live-portfolio-section" id="portfolio" aria-labelledby="portfolio-heading">
    <div class="live-portfolio-head">
        <p class="eyebrow">PORTFOLIO</p>
        <h2 id="portfolio-heading">Projects We've Built</h2>
        <p>A selection of web applications, platforms, and commerce systems delivered by our technical team.</p>
    </div>
    <div class="live-portfolio-wrap">
        <button class="live-portfolio-nav live-portfolio-prev" type="button" aria-label="Previous project" data-portfolio-prev>&lsaquo;</button>
        <div class="live-portfolio-track" data-portfolio-track>
        @foreach ($projects->take(6) as $project)
            @php
                $projectImage = is_object($project) ? ($project->image ?? 'design.png') : ($project['image'] ?? 'design.png');
                $projectTitle = is_object($project) ? ($project->title ?? 'Project') : ($project['title'] ?? 'Project');
                $projectCategory = is_object($project) ? ($project->category ?? 'Case Study') : ($project['category'] ?? 'Case Study');
                $projectBody = is_object($project) ? ($project->excerpt ?? ($project->body ?? 'Project details coming soon.')) : ($project['excerpt'] ?? ($project['body'] ?? 'Project details coming soon.'));
                $projectSlug = is_object($project) && isset($project->slug) ? $project->slug : \Illuminate\Support\Str::slug($projectTitle);
                $projectUrl = route('portfolio.show', ['slug' => $projectSlug]);
                $projectTech = is_object($project) ? (explode(',', $project->tech_stack ?? '') ?: []) : ($project['tech'] ?? []);
                
                // Determine a clean project type based on tech/title
                $projectType = 'Custom Build';
                $techStr = implode(' ', $projectTech);
                if (stripos($techStr, 'Laravel') !== false || stripos($projectTitle, 'WaBizFlow') !== false || stripos($projectTitle, 'VidyaPilot') !== false) {
                    $projectType = 'Laravel Application';
                } elseif (stripos($techStr, 'WordPress') !== false) {
                    $projectType = 'WordPress Site';
                } elseif (stripos($techStr, 'Shopify') !== false) {
                    $projectType = 'E-commerce Store';
                }
            @endphp
            <article class="live-portfolio-card">
                <div class="live-portfolio-image">
                    <x-site-picture :path="'site-assets/' . $projectImage" :alt="$projectTitle . ' screenshot by RS ORANGETECH'" />
                    <div class="corner-accents"></div>
                    @if ($projectTech)
                        <div class="tech-overlay">
                            <h3>Technologies Used</h3>
                            <div class="tech-tags">
                                @foreach (array_slice($projectTech, 0, 4) as $tech)
                                    <span>{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="live-portfolio-content">
                    <div class="project-meta-row">
                        <span class="project-tag">{{ $projectCategory }}</span>
                        <span class="project-type">{{ $projectType }}</span>
                    </div>
                    <h3>{{ $projectTitle }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($projectBody), 140) }}</p>
                    <a href="{{ $projectUrl }}">Explore Case Study <span aria-hidden="true">-&gt;</span></a>
                </div>
            </article>
        @endforeach
        </div>
        <button class="live-portfolio-nav live-portfolio-next" type="button" aria-label="Next project" data-portfolio-next>&rsaquo;</button>
    </div>
</section>

<!-- Section 14: Trust / Credibility bar -->
<section class="trust-bar-section">
    <div class="trust-bar-container">
        <div class="trust-bar-intro">
            <h3>Disciplined Agency Delivery Standards</h3>
            <p>Our engineers adapt cleanly to your agency workflow, coding standards, and client confidentiality requirements.</p>
        </div>
        <div class="trust-bar-stats">
            <div class="trust-stat-item">
                <div class="stat-num">NDA</div>
                <div class="stat-lbl">White-Label &amp; Full IP Protection</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Global</div>
                <div class="stat-lbl">US &bull; UK &bull; CA &bull; AU &bull; UAE &bull; EU</div>
            </div>
            <div class="trust-stat-item">
                <div class="stat-num">Sync</div>
                <div class="stat-lbl">EST &bull; GMT &bull; GST &bull; AEST Overlap</div>
            </div>
        </div>
    </div>
</section>

<!-- Section 15: FAQ Section -->
<section class="faq-container-section">
    <div class="faq-inner-container">
        <div class="section-head text-center">
            <p class="eyebrow">QUESTIONS & ANSWERS</p>
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="faq-list-block">
            <article class="faq-item">
                <h3>Do you work with agencies as a white-label development partner?</h3>
                <p>Yes. We operate as a quiet technical back-office. All code, files, and deployment pipelines remain under your brand, and we sign an NDA before reviewing any codebase or specs.</p>
            </article>

            <article class="faq-item">
                <h3>Can you work with our existing developers?</h3>
                <p>Yes. Our developers can integrate with your team's Slack, Jira, GitHub/GitLab, or project management boards, serving as a clean extension of your engineering department.</p>
            </article>

            <article class="faq-item">
                <h3>Can you work with an existing codebase?</h3>
                <p>Yes, subject to a technical review. We'll audit the code, dependencies, structure, and outstanding issues to establish a safe maintenance or expansion plan.</p>
            </article>

            <article class="faq-item">
                <h3>Can you work with our client's technology stack?</h3>
                <p>Yes, provided it falls within our core stack (Laravel, PHP, Node, React, Vue, WooCommerce, Shopify, Mobile App platforms, and Cloud setups). We do not claim support for stacks outside our expertise.</p>
            </article>

            <article class="faq-item">
                <h3>Do you sign NDAs?</h3>
                <p>Yes. We sign standard Non-Disclosure Agreements (NDAs) to protect your agency, your intellectual property, and your client relationships before project specs are shared.</p>
            </article>

            <article class="faq-item">
                <h3>Can we start with a small project?</h3>
                <p>Absolutely. We encourage agencies to start with a smaller, fixed-scope website or feature build to test our communication, code quality, and delivery speed.</p>
            </article>

            <article class="faq-item">
                <h3>Do you provide dedicated developers?</h3>
                <p>Yes. You can add a dedicated backend (Laravel/PHP), frontend (React/Vue), or full-stack developer to your team on a monthly retainer basis.</p>
            </article>

            <article class="faq-item">
                <h3>Can you work directly with our project manager/designer?</h3>
                <p>Yes. Our engineers work directly with your project managers, designers, or product owners. We can report status updates directly to them inside your workspace.</p>
            </article>

            <article class="faq-item">
                <h3>Can you provide ongoing maintenance?</h3>
                <p>Yes. We offer retainer packages covering regular updates, server monitoring, bug fixing, and continuous development support after project delivery.</p>
            </article>

            <article class="faq-item">
                <h3>Which countries do you work with?</h3>
                <p>We partner internationally with digital agencies across the United States, United Kingdom, Canada, Australia, United Arab Emirates, and Europe — maintaining daily EST, GMT, GST, and AEST collaboration overlap.</p>
            </article>
        </div>
    </div>
</section>

<!-- Section 16: Partnership Request Form -->
<section class="partnership-form-section" id="partnership-form">
    <div class="partnership-form-container">
        <div class="section-head text-center">
            <p class="eyebrow">START THE CONVERSATION</p>
            <h2>Let's Talk About Your Next Project</h2>
            <p class="section-subtext">Tell us a little about your agency and what kind of development support you're looking for.</p>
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
            <!-- Anti-spam honeypot -->
            <input type="text" name="my_custom_country_verify" style="display:none !important;" tabindex="-1" autocomplete="off">

            <div class="form-row">
                <div class="form-group">
                    <label for="form-name">Your Name <span class="required">*</span></label>
                    <input type="text" id="form-name" name="name" value="{{ old('name') }}" placeholder="e.g. John Doe" required>
                </div>
                
                <div class="form-group">
                    <label for="form-agency">Agency Name <span class="required">*</span></label>
                    <input type="text" id="form-agency" name="agency_name" value="{{ old('agency_name') }}" placeholder="e.g. Pixel Agency" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-email">Work Email <span class="required">*</span></label>
                    <input type="email" id="form-email" name="email" value="{{ old('email') }}" placeholder="e.g. john@agency.com" required>
                </div>
                
                <div class="form-group">
                    <label for="form-phone">Phone / WhatsApp</label>
                    <input type="text" id="form-phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. +1 555 123 4567">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="form-website">Agency / Consultancy Website</label>
                    <input type="url" id="form-website" name="website" value="{{ old('website') }}" placeholder="e.g. https://agency.com">
                </div>
                
                <div class="form-group">
                    <label for="form-country">Country / Time Zone</label>
                    <input type="text" id="form-country" name="country" value="{{ old('country') }}" placeholder="e.g. United Kingdom (GMT)">
                </div>
            </div>

            <div class="form-group full-width">
                <label for="form-partner-type">Partner Profile</label>
                <select id="form-partner-type" name="partner_type">
                    <option value="" @selected(old('partner_type') == '')>-- Select partner type (Optional) --</option>
                    <option value="Digital Agency" @selected(old('partner_type') == 'Digital Agency')>Digital Agency</option>
                    <option value="Web Development Agency" @selected(old('partner_type') == 'Web Development Agency')>Web Development Agency</option>
                    <option value="Creative Studio" @selected(old('partner_type') == 'Creative Studio')>Creative Studio</option>
                    <option value="Marketing Agency" @selected(old('partner_type') == 'Marketing Agency')>Marketing Agency</option>
                    <option value="Software Consultancy" @selected(old('partner_type') == 'Software Consultancy')>Software Consultancy</option>
                    <option value="Freelancer / Independent Consultant" @selected(old('partner_type') == 'Freelancer / Independent Consultant')>Freelancer / Independent Consultant</option>
                </select>
            </div>

            <!-- Services Required Multi-select -->
            <div class="form-group full-width">
                <label>Services Required <span class="required">*</span> <span class="label-hint">(Select all that apply)</span></label>
                <div class="checkbox-grid">
                    @php
                        $availableServices = [
                            'Web Development',
                            'E-commerce',
                            'Custom Software',
                            'Mobile App',
                            'AI Development',
                            'API Integration',
                            'Maintenance',
                            'Dedicated Developer',
                            'Dedicated Team',
                            'Other'
                        ];
                        $oldServices = old('services') ?? [];
                    @endphp
                    @foreach($availableServices as $service)
                        <label class="checkbox-item">
                            <input type="checkbox" name="services[]" value="{{ $service }}" @checked(in_array($service, $oldServices))>
                            <span>{{ $service }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-row">
                <!-- Estimated Project Type -->
                <div class="form-group">
                    <label for="form-project-type">Estimated Project Size</label>
                    <select id="form-project-type" name="project_type">
                        <option value="" @selected(old('project_type') == '')>-- Select size --</option>
                        <option value="Small Project" @selected(old('project_type') == 'Small Project')>Small Project ($2k - $5k USD)</option>
                        <option value="Medium Project" @selected(old('project_type') == 'Medium Project')>Medium Project ($5k - $15k USD)</option>
                        <option value="Large Project" @selected(old('project_type') == 'Large Project')>Large Project ($15k - $50k+ USD)</option>
                        <option value="Ongoing Development" @selected(old('project_type') == 'Ongoing Development')>Ongoing Development Retainer</option>
                        <option value="Not Sure Yet" @selected(old('project_type') == 'Not Sure Yet')>Not Sure Yet</option>
                    </select>
                </div>

                <!-- Preferred Engagement -->
                <div class="form-group">
                    <label for="form-engagement">Preferred Engagement</label>
                    <select id="form-engagement" name="engagement">
                        <option value="" @selected(old('engagement') == '')>-- Select model --</option>
                        <option value="Project-Based" @selected(old('engagement') == 'Project-Based')>Project-Based</option>
                        <option value="Dedicated Developer" @selected(old('engagement') == 'Dedicated Developer')>Dedicated Developer</option>
                        <option value="Dedicated Team" @selected(old('engagement') == 'Dedicated Team')>Dedicated Team</option>
                        <option value="Monthly Partnership" @selected(old('engagement') == 'Monthly Partnership')>Monthly Partnership</option>
                        <option value="Not Sure" @selected(old('engagement') == 'Not Sure')>Not Sure</option>
                    </select>
                </div>
            </div>

            <!-- Project Details -->
            <div class="form-group full-width">
                <label for="form-message">Project Details / Requirements <span class="required">*</span></label>
                <textarea id="form-message" name="message" rows="6" placeholder="Describe the project scope, technical requirements, timeline, Figma designs, or codebase details you'd like us to review..." required>{{ old('message') }}</textarea>
            </div>

            <div class="form-submit full-width">
                <button type="submit" class="button primary">Start the Conversation <span>&rarr;</span></button>
                <p style="margin: 12px 0 0; font-size: 13px; color: #64748b;">100% White-Label &bull; Mutual NDA Prior to Repo Access &bull; EST / GMT / GST / AEST Overlap</p>
            </div>
        </form>
    </div>
</section>

<!-- Section 17: Final CTA -->
<section class="premium-cta">
    <div>
        <p class="eyebrow">READY FOR RELIABLE WHITE-LABEL DELIVERY?</p>
        <h2>Ready to Add Flexible White-Label Capacity?</h2>
        <p>Start a confidential conversation under mutual NDA covering project-based overflow, existing stack compatibility, or dedicated developer partnerships.</p>
    </div>
    <div class="cta-actions">
        <a class="button primary" href="#partnership-form">Start a Partnership Inquiry</a>
        <a class="button premium-ghost" href="{{ route('pages.show', 'white-label-development') }}">White-Label Capabilities</a>
    </div>
</section>
@endsection
