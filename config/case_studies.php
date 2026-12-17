<?php

return [
    'filters' => [
        'all' => 'All Projects',
        'custom-software' => 'Custom Software',
        'ecommerce' => 'E-commerce',
        'ai-automation' => 'AI & Automation',
        'education' => 'Education',
        'business-apps' => 'Business Applications',
        'mobile-apps' => 'Mobile Applications',
        'wordpress-plugins' => 'WordPress & Plugins',
    ],

    'projects' => [
        'vidyapilot-app' => [
            'industry' => 'EdTech & Online Learning',
            'filter_tags' => ['education', 'mobile-apps', 'ai-automation'],
            'client_display' => 'RS Orange Tech Product Platform',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'vidyapilot-landing.png',
            'overview_summary' => 'Cross-platform mobile learning application providing interactive AI-assisted study assistance, voice-enabled practice, OTP authentication, and structured student progress analytics synchronized with a central API backend.',
            'requirements' => [
                'Deliver a smooth mobile experience on Android with responsive lesson navigation and student performance tracking.',
                'Support OTP-verified onboarding, role-scoped student access, and synchronized API state across sessions.',
                'Embed guided AI learning workflows and voice interaction cleanly without blocking mobile UI responsiveness.',
            ],
            'challenges' => [
                'Coordinating low-latency audio/text AI study prompts alongside standard lesson curricula on variable mobile connections.',
                'Preventing stale session tokens and ensuring offline-friendly lesson continuity between mobile client and web backend.',
                'Meeting Google Play Console privacy, authentication, and target SDK compliance requirements.',
            ],
            'architecture' => [
                'frontend' => 'Flutter & Native Kotlin Android client with responsive study dashboards',
                'backend' => 'Node.js / NestJS & Next.js service endpoints managing authentication and study telemetry',
                'data_storage' => 'MySQL relational persistence for curricula, user profiles, and progress logs',
                'integrations' => 'AI Tutor endpoints, OTP verification services, and Google Play release pipeline',
            ],
            'implementation' => [
                'Structured REST/JSON service endpoints powering user sessions, lesson modules, and progress tracking cleanly.',
                'Engineered OTP authentication flows, persistent API state management, and graceful retry handling for variable networks.',
                'Built a structured lesson, quiz, and study-insight UI optimized for clarity across standard Android form factors.',
            ],
            'key_functionality' => [
                'AI-guided study tutor & interactive Q&A assistance',
                'Voice-assisted learning modules & guided lesson flow',
                'OTP authentication & persistent student profiles',
                'Daily learning insights & completion progress tracking',
                'Synchronized backend dashboard & assessment APIs',
            ],
            'visuals' => [
                ['path' => 'site-assets/vidyapilot-landing.png', 'caption' => 'Student learning flow & course showcase'],
                ['path' => 'site-assets/vidyapilot_dashboard.jpg', 'caption' => 'Interactive student assessment & progress view'],
            ],
            'verified_results' => [
                'Published cleanly on Google Play Store for public student installation and onboarding.',
                'Unified student curriculum progress across mobile application and web dashboard endpoints.',
            ],
        ],

        'vidyapilot' => [
            'industry' => 'EdTech & Competitive Exam Preparation',
            'filter_tags' => ['education', 'custom-software', 'ai-automation'],
            'client_display' => 'RS Orange Tech EdTech Platform',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'vidyapilot-landing.png',
            'overview_summary' => 'Web-based Olympiad and student learning platform combining structured mock evaluations, adaptive subject workflows, student progress dashboards, and automated study analytics.',
            'requirements' => [
                'Build a fast, conversion-ready web platform with course exploration and interactive student assessment flows.',
                'Provide instant evaluation scoring, topic analytics, and clean navigation for students and educators.',
                'Share unified course and user records seamlessly with the companion mobile application.',
            ],
            'challenges' => [
                'Structuring timed Olympiad quizzes and nested subject categories with fast page rendering and responsive tablet/desktop layouts.',
                'Maintaining consistent question bank state and score analytics across web and mobile endpoints.',
            ],
            'architecture' => [
                'frontend' => 'Next.js SSR/SPA interface paired with modular interactive assessment components',
                'backend' => 'Node.js API layer handling test delivery, user profiles, and course catalog routing',
                'data_storage' => 'MySQL normalized question banks, student attempts, and analytics summaries',
                'integrations' => 'Shared authentication and progress sync with companion Android mobile app',
            ],
            'implementation' => [
                'Implemented SEO-friendly server-rendered course landing pages alongside dynamic authenticated student dashboards.',
                'Designed normalized database schemas separating subjects, exams, question options, and attempt histories.',
                'Delivered clean progress visualization cards highlighting completed modules and subject readiness.',
            ],
            'key_functionality' => [
                'Structured Olympiad test & guided study catalog',
                'Authenticated student learning & analytics portal',
                'Automated assessment scoring & review breakdown',
                'Responsive study UI across desktop, tablet & mobile',
            ],
            'visuals' => [
                ['path' => 'site-assets/vidyapilot-landing.png', 'caption' => 'VidyaPilot web platform interface'],
                ['path' => 'site-assets/vidyapilot_dashboard.jpg', 'caption' => 'Student assessment & dashboard view'],
            ],
            'verified_results' => [
                'Delivered a unified web and mobile curriculum backend serving structured Olympiad assessments cleanly.',
            ],
        ],

        'fortpilot-pro' => [
            'industry' => 'Cybersecurity & Automated Web Monitoring',
            'filter_tags' => ['ai-automation', 'custom-software', 'business-apps'],
            'client_display' => 'RS Orange Tech Security Utility',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'FortPilot.png',
            'overview_summary' => 'AI-assisted website security and diagnostic platform engineered to check HTTP security headers, identify misconfigurations, surface actionable fixes, and manage service subscriptions cleanly.',
            'requirements' => [
                'Enable website owners and agencies to run quick security header & diagnostic scans from a clean web interface.',
                'Translate technical security scan findings into clear, prioritized remediation guidance.',
                'Support license/tier access verification and clean scan history reporting.',
            ],
            'challenges' => [
                'Fetching external HTTP responses safely without exposing server-side infrastructure to SSRF or timeout cascades.',
                'Normalizing technical header diagnostics (CSP, HSTS, X-Frame-Options, Referrer-Policy) into actionable plain-English summaries.',
            ],
            'architecture' => [
                'frontend' => 'Next.js reactive diagnostic interface with instant scan report rendering',
                'backend' => 'Automated scan runner & OpenAI-assisted remediation explainer service',
                'data_storage' => 'MySQL audit logs, scan configurations, and user account state',
                'integrations' => 'OpenAI API for structured remediation explanations & HTTP security inspection utilities',
            ],
            'implementation' => [
                'Built safe server-side URL inspection with strict validation, request timeouts, and structured header scoring logic.',
                'Paired deterministic header validation checks with AI-assisted summary recommendations for website operators.',
                'Engineered responsive diagnostic dashboards presenting pass/warn indicators clearly without jargon overload.',
            ],
            'key_functionality' => [
                'Automated HTTP security header diagnostic checks',
                'AI-assisted vulnerability summary & fix explanations',
                'Structured security posture scoring & reports',
                'Responsive dark/light inspection dashboard UI',
            ],
            'visuals' => [
                ['path' => 'site-assets/FortPilot.png', 'caption' => 'FortPilot Pro security diagnostics interface'],
                ['path' => 'site-assets/portfolio/1787375396-security-headers-checker-ogpng.png', 'caption' => 'Security headers inspection module'],
            ],
            'verified_results' => [
                'Production web diagnostic platform evaluating security headers cleanly with structured remediation reporting.',
            ],
        ],

        'popular-holidays-enquiry' => [
            'industry' => 'Travel, Tourism & Hospitality Operations',
            'filter_tags' => ['business-apps', 'custom-software'],
            'client_display' => 'Confidential Travel & Hospitality Partner (UK Market)',
            'confidential' => true,
            'hide_external_link' => true,
            'fallback_image' => 'popular-holidays.png',
            'overview_summary' => 'Bespoke travel enquiry and lead management application replacing scattered manual spreadsheets and email threads with structured customer intake, assignment routing, follow-up tracking, and operational reporting.',
            'requirements' => [
                'Centralize inbound holiday package enquiries across web channels into a structured internal operations dashboard.',
                'Enable sales consultants to track follow-ups, booking stages, traveler preferences, and advisor notes without data duplication.',
                'Provide role-scoped operational visibility while safeguarding confidential traveler and commercial data.',
            ],
            'challenges' => [
                'Replacing ad-hoc spreadsheet tracking where enquiry ownership was unclear and follow-up dates were easily missed.',
                'Designing a fast, uncluttered consultant workspace suitable for daily multi-agent usage.',
            ],
            'architecture' => [
                'frontend' => 'Next.js role-aware operations dashboard with fast filter & stage controls',
                'backend' => 'Node.js API handling enquiry intake validation, assignment workflows, and status transitions',
                'data_storage' => 'MySQL normalized schema tracking enquiries, consultant notes, follow-up reminders, and activity logs',
                'integrations' => 'Transactional email alerts & form intake pipelines',
            ],
            'implementation' => [
                'Modeled dedicated relational tables separating enquiry intake details, status stages, agent assignments, and timestamped follow-ups.',
                'Implemented server-side validation, role-scoped visibility, and quick search filters by destination, status, and advisor.',
                'Removed manual spreadsheet re-entry by piping structured enquiry submissions directly into consultant queues.',
            ],
            'key_functionality' => [
                'Structured travel enquiry intake & lead pipeline',
                'Consultant assignment & timestamped follow-up tracking',
                'Multi-criteria enquiry filtering & stage visibility',
                'Role-restricted back-office dashboard & audit trail',
            ],
            'visuals' => [
                ['path' => 'site-assets/popular-holidays.png', 'caption' => 'Travel enquiry operations interface preview'],
            ],
            'verified_results' => [
                'Replaced fragmented spreadsheet tracking with one centralized internal operations system.',
            ],
        ],

        'wabizflow' => [
            'industry' => 'Business Communication & SaaS Automation',
            'filter_tags' => ['business-apps', 'custom-software', 'ai-automation'],
            'client_display' => 'B2B SaaS Operations Platform',
            'confidential' => true,
            'hide_external_link' => false,
            'fallback_image' => 'wabizflow.png',
            'overview_summary' => 'Unified SaaS business workspace combining CRM contact management, automated WhatsApp messaging workflows, invoicing, payment tracking, and operational automation for growing service businesses.',
            'requirements' => [
                'Consolidate CRM lead pipelines, messaging notifications, and invoice workflows inside a single intuitive web interface.',
                'Provide multi-tenant organization isolation so teams operate securely in their own workspace.',
                'Support template-based messaging and scheduled status automation.',
            ],
            'challenges' => [
                'Coordinating asynchronous messaging webhooks and invoice status transitions reliably across multiple business tenants.',
                'Presenting complex automation triggers cleanly for non-technical business operators.',
            ],
            'architecture' => [
                'frontend' => 'TypeScript & modern CSS SaaS interface with clear pipeline and billing screens',
                'backend' => 'Node.js asynchronous API and webhook automation processor',
                'data_storage' => 'Relational workspace records isolating contacts, campaigns, invoices, and message logs',
                'integrations' => 'Messaging gateway webhooks and payment notification callbacks',
            ],
            'implementation' => [
                'Built clean TypeScript UI workflows uniting CRM contacts, template messages, and invoice generation screens.',
                'Implemented idempotent webhook receivers and status-driven automation rules to keep messaging logs synchronized.',
                'Structured multi-workspace permission checks protecting tenant data boundaries.',
            ],
            'key_functionality' => [
                'CRM lead & customer directory management',
                'Automated WhatsApp & notification workflows',
                'Integrated invoicing & payment status tracking',
                'Multi-tenant SaaS workspace controls',
            ],
            'visuals' => [
                ['path' => 'site-assets/wabizflow.png', 'caption' => 'WaBizFlow CRM and automation workspace'],
            ],
            'verified_results' => [
                'Consolidated CRM follow-up, client messaging, and invoicing flows into a single web workspace.',
            ],
        ],

        'little-steps-login' => [
            'industry' => 'E-Commerce & Consumer Retail (APAC)',
            'filter_tags' => ['ecommerce', 'business-apps', 'custom-software'],
            'client_display' => 'Confidential Retail Commerce Partner (Singapore Market)',
            'confidential' => true,
            'hide_external_link' => true,
            'fallback_image' => 'little-steps.png',
            'overview_summary' => 'Secure customer authentication and session portal built on Laravel and MySQL to streamline storefront sign-ins, validation, and account access for an online retail experience.',
            'requirements' => [
                'Replace fragile legacy sign-in flows with clean Laravel authentication, CSRF protection, and input validation.',
                'Ensure fast mobile checkout sign-in UX matching the brand’s retail storefront aesthetic.',
                'Integrate cleanly with existing customer database records without disrupting active shoppers.',
            ],
            'challenges' => [
                'Preserving seamless shopper access during transition while hardening password validation, throttling, and session lifecycle security.',
                'Keeping authentication views lightweight for mobile retail shoppers.',
            ],
            'architecture' => [
                'frontend' => 'Responsive Blade storefront views styled with clean semantic CSS',
                'backend' => 'Laravel PHP authentication controllers, Form Request validation & rate limiting',
                'data_storage' => 'MySQL customer account records & encrypted session storage',
                'integrations' => 'Transactional email reset flow & e-commerce storefront handoff',
            ],
            'implementation' => [
                'Built Laravel authentication endpoints with strict Form Request rules, login throttling, and CSRF token verification.',
                'Designed mobile-first sign-in UI aligned cleanly to customer retail branding.',
                'Validated database authentication compatibility with zero disruption to existing customer accounts.',
            ],
            'key_functionality' => [
                'Hardened customer login & password validation',
                'Rate-limited authentication protection',
                'Mobile-responsive retail account portal',
                'Seamless post-login e-commerce storefront routing',
            ],
            'visuals' => [
                ['path' => 'site-assets/little-steps.png', 'caption' => 'Clean mobile-friendly commerce login portal'],
            ],
            'verified_results' => [
                'Delivered reliable, CSRF-protected customer authentication integrated cleanly with existing retail user data.',
            ],
        ],

        'prime-breaks' => [
            'industry' => 'Travel, Tourism & Booking Experiences',
            'filter_tags' => ['ecommerce', 'wordpress-plugins', 'business-apps'],
            'client_display' => 'Confidential Travel Brand (UK Market)',
            'confidential' => true,
            'hide_external_link' => true,
            'fallback_image' => 'prime-breaks.png',
            'overview_summary' => 'Conversion-focused travel showcase and destination booking enquiry platform built on WordPress & PHP, emphasizing destination search, clear itinerary presentation, and streamlined customer enquiry capture.',
            'requirements' => [
                'Create a visually inspiring destination catalog allowing travelers to filter offers easily on mobile and desktop.',
                'Build clean WordPress CMS editing controls so marketing staff can publish seasonal travel packages quickly.',
                'Optimize image-heavy travel layouts for fast page loading and strong enquiry conversion.',
            ],
            'challenges' => [
                'Balancing rich destination photography with responsive grid speeds and clean mobile navigation.',
                'Structuring custom package taxonomies and search filtering without heavy third-party plugin bloat.',
            ],
            'architecture' => [
                'frontend' => 'Responsive WordPress theme layouts with structured destination search cards',
                'backend' => 'Custom PHP template logic & package filtering hooks inside WordPress',
                'data_storage' => 'WordPress custom post types & indexed taxonomy queries in MySQL',
                'integrations' => 'Structured enquiry capture forms and SEO metadata optimization',
            ],
            'implementation' => [
                'Engineered modular custom package templates enabling effortless staff updates without layout breakage.',
                'Implemented responsive destination search filtering and clear call-to-action enquiry placements.',
                'Applied clean semantic HTML markup and media optimization for international search readiness.',
            ],
            'key_functionality' => [
                'Destination search & category filtering',
                'Custom CMS travel package publishing blocks',
                'High-intent trip enquiry & quote workflows',
                'Responsive mobile-first travel catalog layout',
            ],
            'visuals' => [
                ['path' => 'site-assets/prime-breaks.png', 'caption' => 'Prime Breaks travel search and destination showcase'],
            ],
            'verified_results' => [
                'Delivered a maintainable travel CMS platform enabling rapid destination updates and streamlined enquiry capture.',
            ],
        ],

        'rs-gallery-plugin' => [
            'industry' => 'WordPress Ecosystem & Media Publishing',
            'filter_tags' => ['wordpress-plugins', 'business-apps'],
            'client_display' => 'RS Orange Tech Commercial Plugin',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'rs_gallery.png',
            'overview_summary' => 'Modular WordPress gallery plugin engineered for agencies and publishers to showcase responsive image collections with clean shortcode rendering, SEO-friendly markup, and lightweight asset loading.',
            'requirements' => [
                'Provide WordPress site owners an intuitive drag-and-drop admin workflow for organizing image galleries.',
                'Output clean, accessible frontend markup without heavy CSS/JS bloat slowing down Core Web Vitals.',
                'Follow WordPress plugin coding standards for security sanitization, escaping, and theme compatibility.',
            ],
            'challenges' => [
                'Preventing layout shifts and slow gallery loads when publishers embed dozens of high-resolution photographs per page.',
                'Maintaining compatibility across diverse WordPress themes without CSS selector collisions.',
            ],
            'architecture' => [
                'frontend' => 'Lightweight scoped CSS & progressive image grid with lazy-loading attributes',
                'backend' => 'Object-oriented WordPress PHP plugin with nonce-protected admin endpoints',
                'data_storage' => 'WordPress media attachments & structured gallery metadata options',
                'integrations' => 'WordPress Gutenberg block & shortcode compatibility',
            ],
            'implementation' => [
                'Engineered scoped frontend styles and lazy-loaded markup protecting host site page speed.',
                'Enforced strict WordPress capability checks, nonce verification, and output escaping across admin forms.',
                'Added SEO-friendly image alt/caption handling and responsive multi-column presets.',
            ],
            'key_functionality' => [
                'Responsive multi-layout WordPress image galleries',
                'Lightweight frontend CSS/JS with lazy loading',
                'WordPress capability, nonce & escaping hygiene',
                'Clean shortcode & editorial block embedding',
            ],
            'visuals' => [
                ['path' => 'site-assets/rs_gallery.png', 'caption' => 'RS Gallery Plugin responsive showcase preview'],
            ],
            'verified_results' => [
                'Packaged and published cleanly for WordPress websites with lightweight rendering footprint.',
            ],
        ],

        'landmeasure_pro' => [
            'industry' => 'Geospatial Utilities & Field Operations',
            'filter_tags' => ['mobile-apps', 'business-apps'],
            'client_display' => 'RS Orange Tech Mobile Utility',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'land_measure_banner.jpg',
            'overview_summary' => 'Practical Android mobile application built in Flutter & Kotlin enabling landowners, surveyors, and agricultural users to calculate plot area, perimeter boundaries, and unit conversions reliably in the field.',
            'requirements' => [
                'Provide accurate polygon area and boundary distance calculations across regional and international measurement units.',
                'Design a clear touch-friendly mobile interface usable outdoors in real field conditions.',
                'Comply with Google Play store privacy, permission, and target SDK guidelines.',
            ],
            'challenges' => [
                'Handling real-time GPS coordinate inputs and manual boundary pin adjustments cleanly without UI lag.',
                'Supporting multiple unit conversions seamlessly without rounding confusion.',
            ],
            'architecture' => [
                'frontend' => 'Flutter & Kotlin Android UI tailored for field usability and crisp contrast',
                'backend' => 'On-device geometric calculation engine with local saved measurement history',
                'data_storage' => 'Local device persistence ensuring core measurement calculations work offline',
                'integrations' => 'Device GPS location services & Google Play release compliance',
            ],
            'implementation' => [
                'Implemented spherical polygon area and perimeter algorithms paired with instant unit conversion utilities.',
                'Configured granular runtime location permission prompts and explicit user privacy disclosures.',
                'Packaged signed release bundles cleanly for Google Play distribution.',
            ],
            'key_functionality' => [
                'Interactive map boundary & GPS walk measurement',
                'Instant unit conversion (acres, hectares, sq. ft, sq. meters)',
                'Offline-capable geometric area calculations',
                'Clean saved plot history & Android Play Store compliance',
            ],
            'visuals' => [
                ['path' => 'site-assets/land_measure_banner.jpg', 'caption' => 'Land Measure Pro mobile utility presentation'],
            ],
            'verified_results' => [
                'Engineered and deployed cleanly as a standalone offline-capable Android utility app.',
            ],
        ],

        'jyotipilot' => [
            'industry' => 'Consumer Web Applications & Digital Publishing',
            'filter_tags' => ['custom-software', 'business-apps'],
            'client_display' => 'RS Orange Tech Web Application',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'portfolio/1787377841-correct-jyotipilot.png',
            'overview_summary' => 'Dynamic consumer calculation and Vedic astrology web platform engineered on Next.js, Node.js, and MySQL to compute real-time birth charts (Kundli), panchang data, and personalized reports smoothly across mobile and desktop browsers.',
            'requirements' => [
                'Perform fast astronomical and chart calculations from user-submitted date, time, and location coordinates.',
                'Render clear, readable chart graphics and structured analysis tables across small mobile screens.',
                'Support SEO-friendly clean routes and high organic discoverability.',
            ],
            'challenges' => [
                'Handling timezone, latitude/longitude lookup, and complex calculation routines cleanly without blocking UI navigation.',
                'Rendering crisp chart diagrams responsively without horizontal overflow.',
            ],
            'architecture' => [
                'frontend' => 'Next.js SSR pages paired with responsive chart & form components',
                'backend' => 'Node.js computation API processing ephemeris and chart coordinate calculations',
                'data_storage' => 'MySQL location coordinate lookup & structured reference datasets',
                'integrations' => 'Fast geolocation/city lookup & SEO metadata pipelines',
            ],
            'implementation' => [
                'Built fast TypeScript/Node.js APIs returning structured planetary positions and chart data cleanly.',
                'Created clean Next.js forms with city/timezone autocomplete and responsive tabular/SVG chart views.',
                'Tuned metadata, canonical tags, and Core Web Vitals for search engine indexing.',
            ],
            'key_functionality' => [
                'Real-time Kundli & planetary coordinate calculation',
                'City / timezone auto-resolution on input forms',
                'Responsive SVG & structured tabular report rendering',
                'SEO-optimized Next.js server-rendered architecture',
            ],
            'visuals' => [
                ['path' => 'site-assets/portfolio/1787377841-correct-jyotipilot.png', 'caption' => 'JyotiPilot web application interface'],
            ],
            'verified_results' => [
                'Production Next.js + Node.js consumer calculation web application delivering instant responsive charts.',
            ],
        ],

        'desi-run-rush' => [
            'industry' => 'Consumer Mobile Gaming & Interactive Media',
            'filter_tags' => ['mobile-apps', 'wordpress-plugins'],
            'client_display' => 'RS Orange Tech Mobile Game Product',
            'confidential' => false,
            'hide_external_link' => false,
            'fallback_image' => 'desi-run-rush.png',
            'overview_summary' => '3D endless runner Android mobile game built with Godot Engine alongside an accompanying promotional showcase web application engineered for store conversion and responsive mobile performance.',
            'requirements' => [
                'Develop responsive endless-runner mechanics, collision physics, coin collection, and progressive difficulty scaling on Android.',
                'Build a fast promotional web presence directing players smoothly to Google Play installation.',
                'Optimize 3D assets and memory footprint for mid-range Android devices.',
            ],
            'challenges' => [
                'Maintaining smooth frame rates on entry-level and mid-range Android handsets with 3D obstacles and particle effects.',
                'Designing intuitive swipe controls and quick restart loops for casual mobile play.',
            ],
            'architecture' => [
                'frontend' => 'Godot Engine 3D mobile game client + Node.js/web landing showcase',
                'backend' => 'Local high-score persistence, mission states, and lightweight telemetry APIs',
                'data_storage' => 'Compact on-device save serialization & web showcase assets',
                'integrations' => 'Google Play Store distribution & promotional landing pipeline',
            ],
            'implementation' => [
                'Scripted modular obstacle spawners, power-up timers, and lane-switching touch input in GDScript.',
                'Optimized 3D mesh polycounts and texture compression to keep APK size lean and frame pacing consistent.',
                'Built a fast promotional product showcase page highlighting gameplay mechanics cleanly.',
            ],
            'key_functionality' => [
                '3D endless runner mechanics & responsive swipe controls',
                'Progressive difficulty, power-ups & mission tracking',
                'Optimized Android frame pacing & asset footprint',
                'Companion web showcase & Google Play store routing',
            ],
            'visuals' => [
                ['path' => 'site-assets/desi-run-rush.png', 'caption' => 'Desi Run Rush game visual and showcase'],
            ],
            'verified_results' => [
                'Packaged and published to Google Play Store as an interactive Android gaming title.',
            ],
        ],
    ],
];
