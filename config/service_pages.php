<?php

return [
    'pages' => [
        'custom-software-development' => [
            'title' => 'Custom Software Development',
            'category' => 'Core Engineering',
            'headline' => 'Custom Software Built Around Your Exact Operations — Not Rigid Off-the-Shelf Limits',
            'subtitle' => 'We architect and engineer tailored web platforms, multi-tenant SaaS products, internal ERP/CRM tools, and operational dashboards for growing businesses across the US, UK, Canada, Australia, UAE, and Europe.',
            'meta_title' => 'Custom Software Development Services | RS Orange Tech',
            'meta_description' => 'Partner with RS Orange Tech for custom software development, internal business platforms, multi-tenant SaaS, and legacy system replacement engineered for global teams.',
            'excerpt' => 'Bespoke operational software, SaaS applications, and internal platforms engineered around your workflows and long-term roadmap.',
            'hero_highlights' => [
                'Domain-Driven Architecture & Clean Codebases',
                '100% Source Code & IP Ownership Under Mutual NDA',
                'EST / GMT / GST / AEST Sprint Overlap',
            ],
            'challenges' => [
                [
                    'title' => 'Spreadsheet & Disconnected Tool Sprawl',
                    'detail' => 'Critical operations split across spreadsheets, manual email handoffs, and disconnected SaaS subscriptions introduce data errors and slow down reporting.',
                ],
                [
                    'title' => 'Off-the-Shelf Software That Forces Workarounds',
                    'detail' => 'Rigid third-party tools charge per-seat licensing fees while forcing your sales, inventory, or finance teams to alter proven business processes.',
                ],
                [
                    'title' => 'Aging Monoliths & Scaling Bottlenecks',
                    'detail' => 'Older custom systems lack automated test coverage, clear documentation, or modular APIs, making every new feature risky and slow to release.',
                ],
                [
                    'title' => 'Lack of Role Governance & Audit Visibility',
                    'detail' => 'Growing multi-team companies need granular role-based permissions, approval trails, and consolidated analytics rather than generic shared logins.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Process Discovery & Domain Modeling',
                    'detail' => 'Before writing application code, our engineers map user roles, approvals, edge cases, and data boundaries with your stakeholders.',
                ],
                [
                    'title' => 'Modular Architecture & Clean Databases',
                    'detail' => 'We design normalized relational schemas, explicit service layers, and queue-backed jobs so your software remains maintainable years after launch.',
                ],
                [
                    'title' => 'Incremental Staging Milestones',
                    'detail' => 'Work is delivered in verifiable weekly or bi-weekly increments deployed to staging environments so your team reviews real functionality early.',
                ],
                [
                    'title' => 'Security, Testing & Clean Handover',
                    'detail' => 'Every core workflow is backed by automated feature tests, environment-driven configuration, and clean Git history ready for internal or long-term support teams.',
                ],
            ],
            'deliverables' => [
                'Technical architecture blueprint & relational database schema',
                'Role-based access control (RBAC), audit logging & approval workflows',
                'Custom SaaS / multi-tenant dashboards, portals & reporting modules',
                'REST/GraphQL APIs & automated background job pipelines',
                'Automated test suite covering business-critical permissions & flows',
                'Production deployment runbook & full Git repository ownership',
            ],
            'technologies' => [
                'Laravel & PHP 8+', 'React / Next.js', 'Node.js', 'TypeScript',
                'PostgreSQL / MySQL', 'Redis Queues', 'REST & GraphQL', 'Docker / Cloud CI/CD',
            ],
            'project_slugs' => ['fortpilot-pro', 'vidyapilot', 'popular-holidays-enquiry'],
            'fallback_projects' => [
                [
                    'title' => 'Multi-Branch ERP & HR Operations Portal',
                    'category' => 'Enterprise Platform',
                    'summary' => 'Role-based employee onboarding, automated PDF offer/contract generation, payroll calculation engines, and invoice reporting in one unified codebase.',
                ],
                [
                    'title' => 'SaaS Telemetry & Licensing Management Platform',
                    'category' => 'Custom SaaS',
                    'summary' => 'High-volume API license validation, multi-tier workspace provisioning, and administrative usage visibility built with strict server-side authorization.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Fixed-Scope Milestone Build',
                    'best_for' => 'Clearly defined MVPs, internal portals, or phased replacement of legacy tools with agreed milestone deliverables.',
                ],
                [
                    'name' => 'Dedicated Engineering Pod',
                    'best_for' => 'Funded startups and mid-market businesses needing continuous product evolution alongside direct architectural leadership.',
                ],
                [
                    'name' => 'Architecture Modernization Retainer',
                    'best_for' => 'Incremental refactoring, security hardening, and feature expansion on an existing live platform without halting operations.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'What is custom software development?',
                    'a' => 'Custom software development is the process of designing, engineering, testing, and maintaining tailored applications built specifically around your organization’s workflows, roles, security controls, and system integrations rather than rigid pre-built software.',
                ],
                [
                    'q' => 'How much does custom software development cost?',
                    'a' => 'Project cost depends on feature scope, user roles, CRM/ERP integrations, security requirements, and whether you are building an MVP or an enterprise system. Following discovery, RS ORANGETECH provides an itemized estimate with indicative USD ranges or milestone pricing.',
                ],
                [
                    'q' => 'How long does custom software development take?',
                    'a' => 'Delivery duration depends on architecture complexity and integrations. Focused operational portals or MVPs typically progress over multi-week sprint milestones, while complex CRM, ERP, or multi-tenant SaaS builds ship in phased staging releases.',
                ],
                [
                    'q' => 'Should I choose custom software or ready-made software?',
                    'a' => 'Ready-made tools work well when standard workflows and per-seat fees stay practical. Custom software is the stronger option when unique operational rules, proprietary SaaS products, CRM/ERP integration, or full source-code IP ownership are priorities.',
                ],
                [
                    'q' => 'Can RS ORANGETECH develop custom CRM and ERP software or maintain an existing application?',
                    'a' => 'Yes. We engineer custom CRM pipelines, ERP inventory/billing modules, and HR/operations portals, and we also onboard existing applications after a code and dependency audit for upgrades, optimization, and long-term support.',
                ],
                [
                    'q' => 'Who owns the source code and intellectual property when RS Orange Tech builds custom software?',
                    'a' => 'You retain full ownership of custom source code, database schemas, and documentation created for your project under your service agreement upon milestone completion.',
                ],
                [
                    'q' => 'Do you support international clients across different time zones?',
                    'a' => 'Yes. We collaborate daily with clients across the US, UK, Canada, Australia, UAE, and Europe using overlapping standup windows plus written Git/Jira sprint reporting.',
                ],
            ],
            'cta' => [
                'heading' => 'Planning a Custom Platform or Internal System Replacement?',
                'summary' => 'Share your workflow goals or technical brief with our engineers and get a structured architectural perspective.',
                'primary_label' => 'Discuss Your Software Project',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore Portfolio',
                'secondary_route' => 'portfolio',
            ],
            'related_slugs' => ['laravel-development', 'nodejs-development', 'react-nextjs-development', 'apis-integrations'],
        ],

        'ai-automation' => [
            'title' => 'AI Development & Business Automation',
            'category' => 'AI & Automation',
            'headline' => 'Practical AI Integrations & Workflow Automation Built for Real Business Operations',
            'subtitle' => 'Move beyond experimental chat demos. We integrate OpenAI, Claude, and Gemini APIs directly into your CRMs, portals, support desks, and data pipelines with strict human-in-the-loop controls and predictable cost governance.',
            'meta_title' => 'AI Development & Business Automation Services | RS Orange Tech',
            'meta_description' => 'Custom LLM integrations, document extraction, RAG knowledge assistants, and intelligent workflow automation engineered for international businesses and agencies.',
            'excerpt' => 'Production LLM workflows, document parsing, internal knowledge search, and automated operational pipelines with security oversight.',
            'hero_highlights' => [
                'OpenAI, Anthropic Claude & Google Gemini Integrations',
                'Server-Side Prompt Guardrails & Cost Metering',
                'Connected Directly to Your Database, CRM & Queues',
            ],
            'challenges' => [
                [
                    'title' => 'Manual Document Triage & Data Re-Entry',
                    'detail' => 'Operations teams waste hours reading PDFs, enquiry emails, support tickets, or invoices and manually copying structured values into back-office databases.',
                ],
                [
                    'title' => 'Generic Chatbots That Hallucinate on Company Data',
                    'detail' => 'Plug-and-play AI widgets invent policies or fail to access live inventory, account records, and verified company documentation.',
                ],
                [
                    'title' => 'Uncontrolled API Token Costs & Latency',
                    'detail' => 'Calling heavyweight models synchronously inside web requests creates sluggish page loads and unpredictable monthly LLM invoices.',
                ],
                [
                    'title' => 'Data Privacy & Audit Concerns',
                    'detail' => 'Organizations in legal, healthcare, finance, and enterprise SaaS need strict access scoping, PII minimization, and human approval before automated actions execute.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'ROI-First Workflow Selection',
                    'detail' => 'We identify high-friction manual steps where structured LLM extraction, classification, or drafting saves measurable hours without brittle behavior.',
                ],
                [
                    'title' => 'Structured Outputs & Grounded Retrieval (RAG)',
                    'detail' => 'Prompts use strict JSON schemas, retrieval over verified indexed content, and deterministic validation before writing anything to production tables.',
                ],
                [
                    'title' => 'Asynchronous Queue & Fallback Architecture',
                    'detail' => 'Heavy AI tasks run via Laravel Queues or Node.js workers with retry handling, model fallback routing, rate limiting, and per-tenant token tracking.',
                ],
                [
                    'title' => 'Human-In-The-Loop Review Gates',
                    'detail' => 'Sensitive outputs — customer replies, SEO repairs, financial classifications, or compliance drafts — surface cleanly in an approval UI before publishing.',
                ],
            ],
            'deliverables' => [
                'Custom LLM orchestration middleware (OpenAI, Claude, Gemini)',
                'Document parsing & structured JSON extraction pipelines (PDF, email, forms)',
                'Private knowledge-base search & citation-backed RAG assistants',
                'Automated enquiry routing, CRM enrichment & support draft generation',
                'Automated SEO / content auditing & repair engines for CMS platforms',
                'Token usage dashboards, prompt versioning & error fallback monitoring',
            ],
            'technologies' => [
                'OpenAI API', 'Anthropic Claude API', 'Google Gemini API', 'LangChain / Python',
                'Laravel Queues', 'Node.js Workers', 'Vector Search / Embeddings', 'REST Webhooks',
            ],
            'project_slugs' => ['vidyapilot', 'popular-holidays-enquiry', 'jyotipilot'],
            'fallback_projects' => [
                [
                    'title' => 'AI Website Fixer — Automated CMS Audit & Repair Plugin',
                    'category' => 'AI Product',
                    'summary' => 'Automated broken-link diagnostics, meta repair, and AI-assisted fix workflows engineered safely inside production CMS environments.',
                ],
                [
                    'title' => 'VidyaPilot — AI-Assisted Learning & Practice Engine',
                    'category' => 'EdTech AI',
                    'summary' => 'Structured practice workflows, adaptive performance review, and student analytics across web and mobile.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'AI Proof-of-Value Sprint',
                    'best_for' => 'Validating accuracy, latency, and unit economics on your real documents or support workflows before broader rollout.',
                ],
                [
                    'name' => 'Embedded Product AI Integration',
                    'best_for' => 'Adding intelligent search, summarization, or classification directly inside your existing Laravel, Node.js, or React SaaS product.',
                ],
                [
                    'name' => 'Ongoing Prompt & Automation Retainer',
                    'best_for' => 'Expanding internal workflow automations, tuning evaluation sets, and updating models safely as APIs evolve.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can you add AI features into our existing Laravel, PHP, Node.js, or WordPress system without rebuilding it?',
                    'a' => 'Yes. We typically expose clean server-side queue workers and API bridges so AI capabilities enhance your live application without disrupting current users.',
                ],
                [
                    'q' => 'What is Retrieval-Augmented Generation (RAG) and how does it improve AI accuracy?',
                    'a' => 'Retrieval-Augmented Generation (RAG) retrieves relevant passages from internal documents and knowledge bases before prompt execution so answers stay grounded in verified business sources rather than generic model guesses.',
                ],
                [
                    'q' => 'Can businesses connect AI with internal documents, CRMs, or ERPs?',
                    'a' => 'Yes. Through chunking, metadata filtering, role-based access checks, and authenticated REST APIs, AI assistants can search private documents and assist with structured CRM or ERP workflows under human approval.',
                ],
                [
                    'q' => 'What is the difference between a traditional AI chatbot and a RAG or agentic application?',
                    'a' => 'A basic chatbot replies only from general prompt instructions, whereas a RAG system queries indexed company knowledge with citations and an agentic workflow coordinates validated multi-step tool calls under permission controls.',
                ],
                [
                    'q' => 'How do you keep confidential company or client data private?',
                    'a' => 'We configure commercial API endpoints with zero-training data agreements where applicable, enforce strict role authorization before retrieval, and sanitize sensitive fields.',
                ],
                [
                    'q' => 'How do you prevent AI outputs from breaking database integrity?',
                    'a' => 'We enforce strict JSON schema validation, domain type checks, deterministic fallback rules, and review queues before any sensitive mutation is persisted.',
                ],
            ],
            'cta' => [
                'heading' => 'Ready to Automate Manual Workflows With Reliable AI Engineering?',
                'summary' => 'Tell us which operational bottleneck or SaaS feature you want to automate and we will map an architecture that fits your stack.',
                'primary_label' => 'Discuss an AI Project',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore AI Tech Stack',
                'secondary_route' => 'technologies',
            ],
            'related_slugs' => ['custom-software-development', 'apis-integrations', 'laravel-development', 'nodejs-development'],
        ],

        'laravel-development' => [
            'title' => 'Laravel & Custom Web Application Development',
            'category' => 'Backend & Full-Stack',
            'headline' => 'Enterprise Laravel Engineering for SaaS Platforms, Internal Portals & High-Reliability APIs',
            'subtitle' => 'We design clean, testable, upgrade-ready Laravel applications (Laravel 10–13, PHP 8.2/8.3) built for international businesses, funded startups, and digital agencies.',
            'meta_title' => 'Laravel Development Services | Custom SaaS, Portals & APIs | RS Orange Tech',
            'meta_description' => 'Custom Laravel development services from RS Orange Tech: multi-tenant SaaS platforms, business portals, REST APIs, legacy PHP upgrades, and long-term maintenance.',
            'excerpt' => 'Secure, scalable Laravel web applications, SaaS backends, enterprise ERPs, and REST APIs built with strict engineering standards.',
            'hero_highlights' => [
                'Laravel 10 / 11 / 12 / 13 & Modern PHP 8.3 Expertise',
                'Service-Oriented Architecture & Automated PHPUnit Suites',
                'Legacy Upgrade, Rescue & Performance Tuning',
            ],
            'challenges' => [
                [
                    'title' => 'Fat Controllers & Unmaintainable Spaghetti Code',
                    'detail' => 'Quickly assembled Laravel prototypes often bury business rules inside massive controllers, making regressions frequent when new engineers join.',
                ],
                [
                    'title' => 'N+1 Database Queries & Slow Dashboard Reporting',
                    'detail' => 'Unindexed joins, eager-loading gaps, and synchronous PDF or email tasks bog down production response times under real user concurrency.',
                ],
                [
                    'title' => 'Stuck on End-of-Life PHP / Laravel Versions',
                    'detail' => 'Running Laravel 6–9 or PHP 7.x leaves businesses exposed to security advisories and broken package compatibility.',
                ],
                [
                    'title' => 'Fragmented Multi-Tenant Access & Billing Rules',
                    'detail' => 'SaaS platforms and B2B portals require airtight tenant scoping, idempotent webhook processing, and verifiable audit trails.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Thin Controllers, Form Requests & Service Classes',
                    'detail' => 'Validation lives in Form Requests, business logic in focused Action/Service classes, and authorization in Policies & RBAC middleware.',
                ],
                [
                    'title' => 'Queue-Backed Async Execution & Query Discipline',
                    'detail' => 'Reports, PDF generation, notifications, and external webhooks run asynchronously with proper indexing, transactions, and idempotency keys.',
                ],
                [
                    'title' => 'Automated PHPUnit Feature & Unit Coverage',
                    'detail' => 'Authentication boundaries, invoice calculations, tenant isolation, and critical endpoints ship with automated regression tests.',
                ],
                [
                    'title' => 'Zero-Downtime Migrations & Version Roadmaps',
                    'detail' => 'For existing apps, we audit composer dependencies and step through clean framework upgrades with full staging verification.',
                ],
            ],
            'deliverables' => [
                'Multi-tenant SaaS architectures & subscription billing integrations',
                'Custom ERP, CRM, HR & operations portals in Blade, Livewire, or Inertia/React',
                'Versioned REST & Sanctum/Passport APIs for web & mobile clients',
                'Automated PDF generation, scheduled reports & role-based workflows',
                'Laravel version upgrades (v7/v8/v9/v10 to latest) & query optimization',
                'Comprehensive PHPUnit test suites & CI pipeline setup',
            ],
            'technologies' => [
                'Laravel 11–13', 'PHP 8.2 / 8.3', 'Livewire / Alpine.js', 'Inertia.js / React',
                'MySQL / PostgreSQL', 'Redis / Horizon', 'Sanctum / Stripe', 'PHPUnit / Pint',
            ],
            'project_slugs' => ['fortpilot-pro', 'vidyapilot', 'popular-holidays-enquiry'],
            'fallback_projects' => [
                [
                    'title' => 'FortPilot Pro — Secure Web Licensing & Access System',
                    'category' => 'Laravel SaaS',
                    'summary' => 'Custom Laravel administrative portal and automated licensing API built for predictable subscription enforcement.',
                ],
                [
                    'title' => 'Popular Holidays Enquiry & Operations CRM',
                    'category' => 'Laravel CRM',
                    'summary' => 'Custom workflow management system replacing fragmented spreadsheets with stage tracking, assignments, and reporting.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Full-Cycle Laravel Product Build',
                    'best_for' => 'New SaaS platforms, B2B customer portals, or custom business applications built from architecture to deployment.',
                ],
                [
                    'name' => 'Dedicated Senior Laravel Engineer',
                    'best_for' => 'Product teams and digital agencies needing full-time Laravel capacity inside their GitHub/Jira workflow.',
                ],
                [
                    'name' => 'Laravel Upgrade & Care Retainer',
                    'best_for' => 'Stabilizing inherited Laravel codebases, clearing technical debt, and handling ongoing releases.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Why use Laravel for business applications, CRM, and ERP systems?',
                    'a' => 'Laravel combines expressive authentication, granular role permissions, normalized migrations, queue processing, and automated PHPUnit testing — making it ideal for custom CRM pipelines, ERP modules, SaaS apps, and operational portals.',
                ],
                [
                    'q' => 'Does RS ORANGETECH provide Laravel API development and third-party integrations?',
                    'a' => 'Yes. We build versioned REST APIs, webhook handlers, Stripe/payment billing flows, CRM/ERP connectors, and mobile/frontend backends on Laravel.',
                ],
                [
                    'q' => 'Can you take over and stabilize an existing Laravel codebase built by another vendor?',
                    'a' => 'Yes. We begin with a code, dependency, and security audit so you receive a clear priority roadmap before we refactor or ship new features.',
                ],
                [
                    'q' => 'Do you work with Livewire and Blade as well as decoupled React/Next.js frontends?',
                    'a' => 'Yes. We choose between Blade/Livewire, Inertia.js, or standalone React/Next.js over REST/GraphQL based on interactivity and team maintainability.',
                ],
                [
                    'q' => 'Do your Laravel applications include automated testing?',
                    'a' => 'Yes. We write PHPUnit feature and unit tests for critical business rules, permissions, form validation, and payment/API workflows.',
                ],
                [
                    'q' => 'Can you help upgrade our older Laravel 8 or 9 project to PHP 8.3 and modern Laravel?',
                    'a' => 'Yes. We execute staged framework upgrades, replace deprecated packages, and verify every workflow with regression tests before production cutover.',
                ],
            ],
            'cta' => [
                'heading' => 'Need a Reliable Laravel Engineering Team?',
                'summary' => 'Whether launching a greenfield SaaS or scaling an existing Laravel platform, discuss your architecture with our senior developers.',
                'primary_label' => 'Request a Laravel Quote',
                'primary_route' => 'quote',
                'secondary_label' => 'Hire Dedicated Laravel Devs',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'dedicated-developers'],
            ],
            'related_slugs' => ['php-development', 'custom-software-development', 'react-nextjs-development', 'dedicated-developers'],
        ],

        'php-development' => [
            'title' => 'PHP Development Services',
            'category' => 'Backend Engineering',
            'headline' => 'Modern PHP 8+ Engineering, Legacy System Modernization & Enterprise Integrations',
            'subtitle' => 'From greenfield object-oriented PHP systems to rescuing legacy PHP 5/7 business software, we deliver secure, maintainable backend platforms built for global operations.',
            'meta_title' => 'PHP Development Services | Legacy Modernization & Custom Apps | RS Orange Tech',
            'meta_description' => 'Professional PHP 8+ web development, legacy PHP migration, custom module engineering, and long-term maintenance for businesses worldwide.',
            'excerpt' => 'Modern PHP 8+ web engineering, legacy PHP 7 refactoring, performance tuning, and custom business portals.',
            'hero_highlights' => [
                'PHP 8.2 / 8.3 Strict Typing & Composer Architecture',
                'Legacy PHP 5/7 Security & Compatibility Rescue',
                'Seamless Migration Paths to Laravel or Modular APIs',
            ],
            'challenges' => [
                [
                    'title' => 'End-of-Life PHP 5.6 / 7.x Hosting Failures',
                    'detail' => 'Hosting providers are retiring older PHP runtimes, leaving custom business portals broken on modern Linux servers and exposed to unpatched vulnerabilities.',
                ],
                [
                    'title' => 'Mixed HTML, SQL & Business Logic in Raw Scripts',
                    'detail' => 'Older procedural PHP codebases mix database queries inside view files, creating SQL injection risks and high fear of changing anything.',
                ],
                [
                    'title' => 'High Database Load & Missing Caching Layers',
                    'detail' => 'Legacy reporting screens lock tables or execute thousands of uncached queries under modest concurrent usage.',
                ],
                [
                    'title' => 'Zero Visibility Into Background Failures',
                    'detail' => 'Cron scripts, invoice exports, and email syncs fail silently without structured logging or queue retries.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Strangler-Pattern Modernization',
                    'detail' => 'Instead of risky full rewrites overnight, we isolate critical endpoints, enforce prepared PDO statements, and upgrade PHP versions safely in stages.',
                ],
                [
                    'title' => 'Strict Typing & Static Analysis',
                    'detail' => 'New modules follow PSR-4 autoloading, PSR-12 formatting, typed DTOs, and composer-managed dependencies.',
                ],
                [
                    'title' => 'OWASP Security Hardening',
                    'detail' => 'We systematically remediate SQL injection, XSS, CSRF, unsafe uploads, and weak session configuration across legacy codebases.',
                ],
                [
                    'title' => 'Clean Relational Tuning',
                    'detail' => 'Query profiling, composite indexing, OPcache configuration, and Redis caching restore speed without unnecessary hardware spend.',
                ],
            ],
            'deliverables' => [
                'Custom PHP 8+ web portals, booking engines & backend workflows',
                'Safe PHP 7.x -> PHP 8.2/8.3 runtime compatibility & package remediation',
                'Security hardening & OWASP remediation for inherited PHP systems',
                'Procedural-to-MVC refactoring or structured migration to Laravel',
                'Custom WordPress, WooCommerce & Magento PHP plugin/extension code',
                'Automated database backups, logging & deployment pipelines',
            ],
            'technologies' => [
                'PHP 8.2 / 8.3', 'Composer / PSR-4', 'Laravel', 'Symfony Components',
                'MySQL / MariaDB', 'PostgreSQL', 'Redis / OPcache', 'Apache / Nginx',
            ],
            'project_slugs' => ['rs-gallery-plugin', 'popular-holidays-enquiry', 'fortpilot-pro'],
            'fallback_projects' => [
                [
                    'title' => 'RS Gallery & Enterprise PHP Plugin Engineering',
                    'category' => 'PHP Product',
                    'summary' => 'Clean, modular PHP architecture powering high-speed media delivery and extensible admin workflows.',
                ],
                [
                    'title' => 'Custom PHP Operations & Enquiry Platform',
                    'category' => 'PHP Web App',
                    'summary' => 'Structured backend validation, automated notification pipelines, and role-scoped reporting.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Legacy PHP Rescue & Upgrade',
                    'best_for' => 'Businesses needing immediate PHP 8 compatibility, security fixes, and performance cleanup on critical existing systems.',
                ],
                [
                    'name' => 'Custom PHP Feature Engineering',
                    'best_for' => 'Extending established PHP applications, custom CMS plugins, or ERP bridges cleanly.',
                ],
                [
                    'name' => 'Dedicated PHP Developer',
                    'best_for' => 'Ongoing maintenance, sprint delivery, and incremental modernization with transparent weekly progress.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can you upgrade an older PHP 7 site to PHP 8.2/8.3 without losing data or breaking features?',
                    'a' => 'Yes. We clone your codebase and database into an isolated staging environment, resolve deprecated signatures, test all user workflows, and coordinate a controlled rollout.',
                ],
                [
                    'q' => 'When should we keep core PHP vs migrate to Laravel?',
                    'a' => 'Small utilities or stable CMS plugins can stay cleanly modernized in PSR-4 PHP, whereas multi-role portals, APIs, and SaaS systems benefit from incremental migration to Laravel.',
                ],
                [
                    'q' => 'Do you also fix security issues in custom PHP codebases?',
                    'a' => 'Yes. We audit SQL queries, file upload handling, authentication checks, and dependency packages to close common vulnerabilities cleanly.',
                ],
                [
                    'q' => 'Can you support custom WordPress or Magento PHP extensions as well?',
                    'a' => 'Yes — our PHP engineers build custom plugins, payment connectors, and headless backend services across Laravel, WordPress, and Adobe Commerce.',
                ],
            ],
            'cta' => [
                'heading' => 'Need to Build, Upgrade, or Rescue a PHP Platform?',
                'summary' => 'Send us an overview of your PHP version, hosting setup, and goals for a practical engineering assessment.',
                'primary_label' => 'Discuss Your PHP Project',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore Laravel Services',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'laravel-development'],
            ],
            'related_slugs' => ['laravel-development', 'website-maintenance', 'magento-adobe-commerce-development', 'apis-integrations'],
        ],

        'nodejs-development' => [
            'title' => 'Node.js Development Services',
            'category' => 'Backend & Real-Time APIs',
            'headline' => 'High-Throughput Node.js Backends, Real-Time Services & TypeScript APIs',
            'subtitle' => 'We engineer scalable Express, NestJS, and TypeScript backends for real-time collaboration tools, webhook processors, BFF API layers, and microservices supporting React & mobile apps.',
            'meta_title' => 'Node.js & TypeScript Backend Development Services | RS Orange Tech',
            'meta_description' => 'Scalable Node.js, NestJS, Express, and TypeScript API engineering, WebSocket real-time services, and cloud microservices by RS Orange Tech.',
            'excerpt' => 'TypeScript-first Node.js APIs, real-time WebSocket services, event-driven workers, and high-concurrency backend systems.',
            'hero_highlights' => [
                'TypeScript-First Express & NestJS Architecture',
                'Real-Time WebSockets, Queues & Webhook Ingestion',
                'Clean API Contracts for React, Next.js & Mobile Apps',
            ],
            'challenges' => [
                [
                    'title' => 'Untyped JavaScript Backends Breaking in Production',
                    'detail' => 'Growing Node.js APIs without TypeScript interfaces or runtime payload validation frequently fail on malformed payloads and schema drift.',
                ],
                [
                    'title' => 'Event-Loop Blocking & Memory Leaks',
                    'detail' => 'Synchronous parsing, unclosed streams, or unoptimized loops stall concurrent API responses and crash container instances.',
                ],
                [
                    'title' => 'Complex Microservice & Webhook Synchronization',
                    'detail' => 'High-volume integrations with Stripe, Twilio, AI streams, and warehouse feeds drop events without durable job queues and idempotency.',
                ],
                [
                    'title' => 'Inconsistent API Security & Rate Protection',
                    'detail' => 'Public and partner APIs require JWT/OAuth verification, structured CORS rules, and endpoint rate limits built in cleanly.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Strict TypeScript & Schema Validation',
                    'detail' => 'Every API endpoint enforces explicit request/response contracts (Zod/class-validator + OpenAPI) to prevent silent runtime bugs.',
                ],
                [
                    'title' => 'Non-Blocking Event-Driven Workers',
                    'detail' => 'Compute-heavy jobs, AI streaming, and notifications offload cleanly to Redis/BullMQ queues so HTTP latency stays consistently low.',
                ],
                [
                    'title' => 'Clean ORM & Data Access Patterns',
                    'detail' => 'Whether using PostgreSQL via Prisma/TypeORM or MongoDB/Redis caching, queries are profiled and wrapped in explicit transactions.',
                ],
                [
                    'title' => 'Containerized Deployment & Observability',
                    'detail' => 'Dockerized services ship with structured JSON logging, health probes, and automated Jest/Vitest integration tests.',
                ],
            ],
            'deliverables' => [
                'TypeScript REST & GraphQL API servers (NestJS / Express / Fastify)',
                'Real-time WebSocket & Server-Sent Event (SSE) collaboration services',
                'Backend-for-Frontend (BFF) orchestration layers for Next.js & Flutter apps',
                'BullMQ / Redis background job processors & webhook engines',
                'Automated Jest/Vitest API test suites & OpenAPI/Swagger docs',
                'Dockerized cloud deployment & environment hardening',
            ],
            'technologies' => [
                'Node.js LTS', 'TypeScript', 'NestJS / Express', 'GraphQL / REST',
                'PostgreSQL / Prisma', 'MongoDB', 'Redis / BullMQ', 'WebSockets / Docker',
            ],
            'project_slugs' => ['vidyapilot-app', 'fortpilot-pro', 'vidyapilot'],
            'fallback_projects' => [
                [
                    'title' => 'Real-Time Assessment & Telemetry API Engine',
                    'category' => 'Node.js API',
                    'summary' => 'Low-latency JSON APIs, session synchronization, and automated background processing supporting web and mobile clients.',
                ],
                [
                    'title' => 'Unified Webhook & AI Orchestration Middleware',
                    'category' => 'Integration Layer',
                    'summary' => 'Resilient queue-backed Node.js service normalizing CRM, notification, and LLM API streams with retry telemetry.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'API & Backend Architecture Build',
                    'best_for' => 'New SaaS APIs, mobile backends, or real-time Node.js services built cleanly alongside your frontend or mobile roadmap.',
                ],
                [
                    'name' => 'Dedicated Node.js / Full-Stack Engineer',
                    'best_for' => 'Teams combining TypeScript Node.js backends with React or Next.js product interfaces.',
                ],
                [
                    'name' => 'Backend Optimization & Refactoring',
                    'best_for' => 'Migrating untyped JavaScript servers to TypeScript, adding queue resilience, and fixing memory/latency issues.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Do you recommend NestJS or Express for Node.js business applications?',
                    'a' => 'For multi-module SaaS and enterprise backends, NestJS provides strong dependency injection and structure; for lightweight BFF services or webhook microservices, typed Express or Fastify keeps overhead minimal.',
                ],
                [
                    'q' => 'Can your Node.js team collaborate alongside our existing frontend or mobile developers?',
                    'a' => 'Yes. We publish versioned OpenAPI specs, Postman collections, and staged endpoints so frontend and mobile teams never block on backend progress.',
                ],
                [
                    'q' => 'When should we choose Node.js versus Laravel?',
                    'a' => 'Node.js excels at real-time WebSockets, streaming AI interfaces, and shared TypeScript teams; Laravel shines in rapid full-stack SaaS, ERP/CRM portals, and relational workflows. We engineer both deeply.',
                ],
                [
                    'q' => 'Do you deploy Node.js workloads with Docker and CI/CD?',
                    'a' => 'Yes. We containerize Node.js services cleanly with environment configuration, health checks, and automated GitHub Actions test pipelines.',
                ],
            ],
            'cta' => [
                'heading' => 'Building a Scalable Node.js API or Real-Time Service?',
                'summary' => 'Share your data model, throughput needs, or existing repository and talk directly with our backend engineers.',
                'primary_label' => 'Start a Node.js Project',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore React & Next.js',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'react-nextjs-development'],
            ],
            'related_slugs' => ['react-nextjs-development', 'apis-integrations', 'ai-automation', 'custom-software-development'],
        ],

        'react-nextjs-development' => [
            'title' => 'React & Next.js Development Services',
            'category' => 'Frontend Engineering',
            'headline' => 'Fast, SEO-Ready Next.js Websites & Complex React Web Applications',
            'subtitle' => 'We craft accessible, responsive React and Next.js interfaces backed by TypeScript — built for SaaS dashboards, B2B customer portals, headless storefronts, and high-converting digital products.',
            'meta_title' => 'React & Next.js Development Services | RS Orange Tech',
            'meta_description' => 'Senior React.js, Next.js, and TypeScript frontend engineering for SaaS dashboards, SSR/SSG marketing platforms, and headless storefronts.',
            'excerpt' => 'TypeScript-backed React SPAs, SSR Next.js storefronts, SaaS interfaces, and accessible component design systems.',
            'hero_highlights' => [
                'Next.js App Router, SSR/ISR & Core Web Vitals Focus',
                'TypeScript Design Systems & Predictable State Management',
                'Seamless REST, GraphQL & Headless CMS/Commerce Integration',
            ],
            'challenges' => [
                [
                    'title' => 'Sluggish Client-Side Bundles Hurting UX & SEO',
                    'detail' => 'Over-engineered SPAs ship megabytes of JavaScript, trigger layout shifts, and lock core content behind client-only spinners.',
                ],
                [
                    'title' => 'Prop Drilling & Fragile Component Sprawl',
                    'detail' => 'Inconsistent UI patterns, untyped API payloads, and duplicated form logic slow down frontend velocity across every sprint.',
                ],
                [
                    'title' => 'Complex Multi-Step Dashboards & Data Grids',
                    'detail' => 'SaaS and analytics platforms require responsive filtering, optimistic mutations, clean caching, and error boundaries without visual jank.',
                ],
                [
                    'title' => 'Headless Integrations Falling Out of Sync',
                    'detail' => 'Decoupled frontends need resilient API contracts with Laravel, Node.js, Shopify, or Magento so checkout and auth states stay consistent.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Server Components & Smart Rendering Strategy',
                    'detail' => 'We pair Next.js server rendering and ISR caching for public acquisition pages with responsive client interactivity where real workflows demand it.',
                ],
                [
                    'title' => 'Reusable Accessible Component Libraries',
                    'detail' => 'Forms, modals, tables, and navigation strictly follow keyboard focus, semantic HTML, and clean Tailwind/CSS token styling.',
                ],
                [
                    'title' => 'Typed API Data Fetching & Caching',
                    'detail' => 'Using TanStack Query / SWR and TypeScript DTOs eliminates stale cache glitches and handles loading, empty, and error states uniformly.',
                ],
                [
                    'title' => 'Performance & Cross-Viewport QA',
                    'detail' => 'Every view is tested across desktop, tablet, and mobile viewports with asset optimization and zero horizontal overflow.',
                ],
            ],
            'deliverables' => [
                'Next.js SSR / SSG web platforms built for international Core Web Vitals',
                'Interactive SaaS dashboards, role workspaces & analytics views in React',
                'Headless storefronts connected to Shopify, Magento, or custom Laravel APIs',
                'TypeScript UI component systems with Tailwind CSS & WCAG accessibility checks',
                'Authentication flows, RBAC guards & multi-step wizard forms',
                'End-to-end Playwright/Cypress critical-path frontend checks',
            ],
            'technologies' => [
                'React 18 / 19', 'Next.js (App Router)', 'TypeScript', 'Tailwind CSS',
                'TanStack Query', 'Redux / Zustand', 'GraphQL / REST', 'Playwright / Jest',
            ],
            'project_slugs' => ['vidyapilot', 'fortpilot-pro', 'prime-breaks'],
            'fallback_projects' => [
                [
                    'title' => 'Interactive SaaS Portal & Analytics Workspace',
                    'category' => 'React Application',
                    'summary' => 'Modular dashboard components, instant table filtering, and typed API integration designed for daily operational users.',
                ],
                [
                    'title' => 'Headless Travel & Booking Showcase Interface',
                    'category' => 'Frontend Engineering',
                    'summary' => 'Fast destination filtering, mobile-first layout architecture, and conversion-focused enquiry workflows.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Full-Stack React + API Product Build',
                    'best_for' => 'Coupling our React/Next.js frontend engineers directly with our Laravel or Node.js backend team for unified delivery.',
                ],
                [
                    'name' => 'Dedicated Frontend Engineer',
                    'best_for' => 'Embedding senior React/TypeScript capacity into your product sprint team or digital agency studio.',
                ],
                [
                    'name' => 'Frontend Performance & UI Modernization',
                    'best_for' => 'Rebuilding slow legacy templates into responsive, fast React/Next.js experiences cleanly.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can you build React or Next.js frontends connected to our existing Laravel, Node.js, or Django APIs?',
                    'a' => 'Yes. We frequently build decoupled React and Next.js interfaces that consume existing REST or GraphQL APIs without forcing backend rewrites.',
                ],
                [
                    'q' => 'Can you convert Figma designs into production React/Next.js code?',
                    'a' => 'Yes. We translate Figma design files accurately into modular TypeScript components, responsive CSS tokens, and clean accessible markup.',
                ],
                [
                    'q' => 'How do you handle SEO in Next.js projects?',
                    'a' => 'We configure server-side rendering, metadata routes, canonical URLs, JSON-LD structured data, and optimized WebP image delivery out of the box.',
                ],
                [
                    'q' => 'Do you also support Vue.js or Inertia.js projects?',
                    'a' => 'Yes. Alongside React and Next.js, our frontend team supports Vue.js and Laravel Inertia/Livewire interfaces cleanly.',
                ],
            ],
            'cta' => [
                'heading' => 'Need High-Performance React or Next.js Engineering?',
                'summary' => 'Share your Figma files, API specification, or frontend goals and collaborate directly with our senior engineers.',
                'primary_label' => 'Discuss Frontend Scope',
                'primary_route' => 'quote',
                'secondary_label' => 'White-Label Agency Support',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'white-label-development'],
            ],
            'related_slugs' => ['nodejs-development', 'laravel-development', 'ecommerce-development', 'white-label-development'],
        ],

        'magento-adobe-commerce-development' => [
            'title' => 'Magento / Adobe Commerce Development',
            'category' => 'Enterprise Commerce',
            'headline' => 'Custom Magento 2 & Adobe Commerce Engineering for Complex Catalogs & B2B Commerce',
            'subtitle' => 'We help growing merchants and international e-commerce agencies build, extend, integrate, and stabilize Magento 2 / Adobe Commerce stores without fragile core hacks.',
            'meta_title' => 'Magento 2 & Adobe Commerce Development Services | RS Orange Tech',
            'meta_description' => 'Custom Magento 2 / Adobe Commerce module development, ERP/CRM integrations, checkout customization, Hyvä themes, upgrades, and ongoing maintenance.',
            'excerpt' => 'Custom Magento 2 modules, ERP/WMS connectors, B2B pricing workflows, Hyvä/theme engineering, and security upgrades.',
            'hero_highlights' => [
                'Clean Magento 2 Modules & Dependency Injection',
                'ERP, Inventory, PIM & Payment Gateway Synchronization',
                'Version Upgrades, Hyvä Speedups & Agency White-Label Support',
            ],
            'challenges' => [
                [
                    'title' => 'Slow Page Loads & Heavy Luma Frontend Bloat',
                    'detail' => 'Unoptimized default themes, excessive third-party JS modules, and misconfigured Varnish/Redis caching hurt Core Web Vitals and checkout conversions.',
                ],
                [
                    'title' => 'Fragile Core Overrides & Conflicting Marketplace Extensions',
                    'detail' => 'Quick module installs or direct vendor-directory edits cause upgrade nightmares and subtle bugs during checkout or promotion rules.',
                ],
                [
                    'title' => 'Out-of-Sync ERP, Inventory & Multi-Warehouse Feeds',
                    'detail' => 'Large SKU catalogs oversell or stall cron indexers when ERP, WMS, or supplier stock feeds are not built cleanly with queue discipline.',
                ],
                [
                    'title' => 'Security Patch & Version Upgrade Backlogs',
                    'detail' => 'Delaying Adobe Commerce / Magento 2.4 security patches leaves stores non-compliant with PCI-DSS and exposed to storefront exploits.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Upgrade-Safe Module Engineering',
                    'detail' => 'All customizations live inside proper `app/code` modules using plugins (interceptors), observers, ViewModels, and Service Contracts — never core hacks.',
                ],
                [
                    'title' => 'Resilient Async Catalog & ERP Sync',
                    'detail' => 'High-volume price, stock, and order workflows leverage Magento message queues, batch indexing, and clean REST/GraphQL endpoints.',
                ],
                [
                    'title' => 'Checkout Reliability & Payment Hardening',
                    'detail' => 'Payment gateways, custom shipping rules, tax calculation, and B2B approval flows undergo strict staging checkout verification before release.',
                ],
                [
                    'title' => 'Frontend Speed (Hyvä / Clean Theme Tuning)',
                    'detail' => 'We eliminate blocking scripts, tune Varnish/Redis full-page cache, and support lightweight modern storefront architectures.',
                ],
            ],
            'deliverables' => [
                'Custom Magento 2 / Adobe Commerce modules & checkout extensions',
                'Bi-directional ERP, NetSuite/SAP/Zoho, PIM & warehouse API integrations',
                'Custom B2B company tiers, quote workflows & multi-storefront localization',
                'Magento 2.4.x security patches, Composer upgrades & extension conflict audits',
                'Hyvä / responsive theme customization & Core Web Vitals optimization',
                'Dedicated ongoing Magento maintenance & emergency triage retainers',
            ],
            'technologies' => [
                'Magento 2 / Adobe Commerce', 'PHP 8.2 / Composer', 'GraphQL & REST APIs', 'Hyvä / Knockout / Alpine',
                'Elasticsearch / OpenSearch', 'Redis & Varnish Cache', 'RabbitMQ / Cron', 'Stripe / PayPal / Adyen',
            ],
            'project_slugs' => ['prime-breaks', 'fortpilot-pro', 'popular-holidays-enquiry'],
            'fallback_projects' => [
                [
                    'title' => 'Enterprise Multi-Currency Catalog & API Connector',
                    'category' => 'Commerce Integration',
                    'summary' => 'Queue-backed synchronization bridging storefront orders, customer tiers, and external accounting/ERP inventories.',
                ],
                [
                    'title' => 'Custom Checkout & Order Workflow Extension',
                    'category' => 'Magento Engineering',
                    'summary' => 'Upgrade-safe payment validation, shipping rule customization, and automated invoice/fulfillment webhooks.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Store Build, Upgrade or Module Project',
                    'best_for' => 'Scoped module engineering, Magento 2.4.x version upgrades, ERP integrations, or Hyvä frontend revamps.',
                ],
                [
                    'name' => 'Dedicated Magento Developer',
                    'best_for' => 'Merchants and digital agencies needing consistent senior Magento capacity integrated into daily sprints.',
                ],
                [
                    'name' => 'Commerce Support & SLA Retainer',
                    'best_for' => 'Security patching, cron/indexer monitoring, checkout QA, and ongoing conversion improvements.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Does RS ORANGETECH provide Magento 2 development, optimization, and maintenance?',
                    'a' => 'Yes. We engineer custom Magento 2 / Adobe Commerce modules, optimize extension and MySQL/Varnish performance, apply security patches, and provide ongoing storefront maintenance.',
                ],
                [
                    'q' => 'Can you work inside our digital agency’s Magento workflow under white-label NDA?',
                    'a' => 'Yes. We routinely support international agencies as behind-the-scenes Magento 2 specialists following your Git branching, Jira tickets, and coding standards.',
                ],
                [
                    'q' => 'Can you upgrade our older Magento 2 store without disrupting live orders?',
                    'a' => 'Yes. We audit installed extensions first on staging, resolve PHP 8 / Composer incompatibilities, validate checkout end-to-end, and plan low-downtime cutovers.',
                ],
                [
                    'q' => 'Do you support custom B2B workflows and ERP/CRM integrations?',
                    'a' => 'Yes. We build custom customer-group pricing, quote requests, ERP order synchronization, CRM syncing, and multi-warehouse inventory webhooks.',
                ],
                [
                    'q' => 'Can you help us evaluate Adobe Commerce vs Shopify Plus or custom Laravel commerce?',
                    'a' => 'Yes. Because we engineer Magento, Shopify, WooCommerce, and custom Laravel commerce, we give objective architectural recommendations tied to SKU complexity and operational overhead.',
                ],
            ],
            'cta' => [
                'heading' => 'Need Senior Magento / Adobe Commerce Engineering?',
                'summary' => 'Share your store version, extension list, or integration requirements for an honest technical roadmap.',
                'primary_label' => 'Discuss Magento Scope',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore E-commerce Services',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'ecommerce-development'],
            ],
            'related_slugs' => ['ecommerce-development', 'php-development', 'apis-integrations', 'white-label-development'],
        ],

        'ecommerce-development' => [
            'title' => 'Ecommerce Website Development Services',
            'category' => 'E-commerce Engineering',
            'headline' => 'Conversion-Focused E-Commerce Platforms Engineered for Global Merchants & Brands',
            'subtitle' => 'From Shopify and WooCommerce to headless Next.js storefronts and custom Laravel marketplaces, we engineer online stores built for fast checkout, clean inventory sync, and multi-region growth.',
            'meta_title' => 'Ecommerce Development Services | Shopify, Magento & Custom Stores | RS Orange Tech',
            'meta_description' => 'Custom e-commerce development services: Shopify Plus, Magento / Adobe Commerce, WooCommerce, headless storefronts, and ERP/payment integrations.',
            'excerpt' => 'Online stores, B2B ordering portals, and custom e-commerce ecosystems engineered for speed, trust, and operational integration.',
            'hero_highlights' => [
                'Shopify, WooCommerce, Magento 2 & Custom Laravel Commerce',
                'Multi-Currency Payments, Shipping & Tax Compliance',
                'Clean ERP, Warehouse & CRM Synchronization',
            ],
            'challenges' => [
                [
                    'title' => 'Checkout Friction & Mobile Abandonment',
                    'detail' => 'Slow product pages, clunky mobile navigation, and confusing shipping/tax surprises cause qualified international shoppers to leave before payment.',
                ],
                [
                    'title' => 'Manual Order Fulfillment & Inventory Mismatches',
                    'detail' => 'Stores without automated ERP, warehouse, or accounting bridges force staff to re-enter orders manually and apologize for oversold stock.',
                ],
                [
                    'title' => 'Template Bloat & Unnecessary App Subscriptions',
                    'detail' => 'Stacking dozens of overlapping third-party apps slows down page speed and adds unpredictable recurring monthly charges.',
                ],
                [
                    'title' => 'B2B Pricing & Wholesale Workflow Limits',
                    'detail' => 'Standard consumer themes fall short when merchants need dealer price tiers, bulk CSV ordering, purchase orders, or credit-term invoicing.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Right-Sized Platform Selection',
                    'detail' => 'We match your SKU structure, fulfillment logic, and internal team skills to Shopify, WooCommerce, Adobe Commerce, or custom headless builds cleanly.',
                ],
                [
                    'title' => 'Frictionless Product Discovery & Checkout UX',
                    'detail' => 'Faceted filtering, crisp variant selection, transparent shipping rules, and localized multi-currency payment methods maximize buyer confidence.',
                ],
                [
                    'title' => 'Back-Office Automation First',
                    'detail' => 'Every store integrates cleanly with inventory ledgers, tax rules, shipping carriers, CRM segments, and automated customer transactional notifications.',
                ],
                [
                    'title' => 'Speed, SEO & Structured Commerce Markup',
                    'detail' => 'Clean URL hierarchies, Product schema markup, WebP media pipelines, and caching protect organic rankings and paid traffic ROI.',
                ],
            ],
            'deliverables' => [
                'Custom Shopify, WooCommerce, Magento & Laravel commerce builds',
                'Custom B2B wholesale portals with tier pricing & invoice terms',
                'Global payment gateways (Stripe, PayPal, Razorpay, regional cards)',
                'ERP, inventory, shipping & CRM API synchronization middleware',
                'Custom plugins, checkout calculators & subscription billing workflows',
                'Platform migrations (URL redirects, catalog/order preservation & SEO safety)',
            ],
            'technologies' => [
                'Shopify / Liquid', 'Adobe Commerce / Magento 2', 'WooCommerce', 'Laravel Commerce',
                'Next.js Storefronts', 'Stripe / PayPal / Razorpay', 'REST & GraphQL APIs', 'WebP / Caching CDN',
            ],
            'project_slugs' => ['prime-breaks', 'popular-holidays-enquiry', 'rs-gallery-plugin'],
            'fallback_projects' => [
                [
                    'title' => 'Conversion-Focused Booking & Inquiry Commerce Platform',
                    'category' => 'Travel & Commerce',
                    'summary' => 'Structured search filtering, high-intent product detail pages, and CRM-connected checkout inquiries.',
                ],
                [
                    'title' => 'Multi-Role Order, Inventory & Billing ERP Portal',
                    'category' => 'Custom Commerce',
                    'summary' => 'Unified catalog management, stock movement audit trails, tax-compliant invoicing, and payment reconciliation.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Custom Storefront Build or Migration',
                    'best_for' => 'Launching a tailored storefront or replatforming cleanly without losing SEO rankings or historical order records.',
                ],
                [
                    'name' => 'Commerce Integration & App Engineering',
                    'best_for' => 'Connecting an existing Shopify, WooCommerce, or Magento store to ERPs, custom checkout logic, or partner portals.',
                ],
                [
                    'name' => 'E-Commerce Growth & Maintenance Retainer',
                    'best_for' => 'Continuous conversion improvements, security updates, speed tuning, and seasonal campaign engineering.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can you migrate our store to a newer platform without losing Google search rankings or customer orders?',
                    'a' => 'Yes. We map 301 redirect matrices, preserve canonical metadata and Product schema, and script validated SKU, customer, and order migrations before DNS switchover.',
                ],
                [
                    'q' => 'Do you build custom B2B / wholesale ordering portals alongside D2C stores?',
                    'a' => 'Yes. We build dealer login tiers, bulk SKU ordering, tiered pricing, and custom tax/invoice workflows either inside Magento/Shopify or as custom Laravel portals.',
                ],
                [
                    'q' => 'Which payment gateways can you integrate for international buyers?',
                    'a' => 'We routinely integrate Stripe, PayPal, Razorpay, Authorize.net, and region-specific multi-currency providers with webhook-verified settlement status.',
                ],
                [
                    'q' => 'Can you speed up an existing slow WooCommerce or Shopify store?',
                    'a' => 'Yes. We audit blocking scripts, heavy app embeds, database autoload bloat, and unoptimized images to restore fast mobile load times.',
                ],
            ],
            'cta' => [
                'heading' => 'Ready to Build or Scale Your E-Commerce Platform?',
                'summary' => 'Share your platform, catalog scale, or integration goals to get a clear technical scope.',
                'primary_label' => 'Request E-Commerce Quote',
                'primary_route' => 'quote',
                'secondary_label' => 'Magento / Adobe Commerce',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'magento-adobe-commerce-development'],
            ],
            'related_slugs' => ['magento-adobe-commerce-development', 'apis-integrations', 'react-nextjs-development', 'website-maintenance'],
        ],

        'apis-integrations' => [
            'title' => 'API Development & Integration Services',
            'category' => 'Systems & Middleware',
            'headline' => 'Resilient REST & GraphQL APIs Connecting Your Software, ERPs, Payments & Cloud Platforms',
            'subtitle' => 'Eliminate manual CSV imports and fragile point-to-point scripts. We architect secure custom APIs, webhook consumers, and middleware bridges for SaaS products, mobile apps, and enterprise operations.',
            'meta_title' => 'API Development & System Integration Services | REST & GraphQL | RS Orange Tech',
            'meta_description' => 'Custom REST and GraphQL API engineering, third-party SaaS integration, CRM/ERP sync, payment webhooks, and middleware architecture by RS Orange Tech.',
            'excerpt' => 'Secure REST/GraphQL APIs, ERP & CRM connectors, idempotent webhook processors, and multi-system data pipelines.',
            'hero_highlights' => [
                'OpenAPI-Documented REST & GraphQL Engineering',
                'Idempotent Webhooks, Retries & Dead-Letter Queues',
                'CRM, ERP, Accounting, Payment & AI API Integrations',
            ],
            'challenges' => [
                [
                    'title' => 'Silent Webhook Drops & Duplicate Payment/Order Records',
                    'detail' => 'Naïve webhook handlers without signature checks, idempotency keys, or retry queues create mismatched invoices and lost orders.',
                ],
                [
                    'title' => 'Siloed CRMs, Accounting Tools & Storefronts',
                    'detail' => 'Teams waste hours copying customer records, stock counts, and support statuses across separate third-party platforms every day.',
                ],
                [
                    'title' => 'Brittle Undocumented Mobile & Partner APIs',
                    'detail' => 'Inconsistent response structures, missing pagination, and unversioned breaking changes stall iOS, Android, and partner integrations.',
                ],
                [
                    'title' => 'Third-Party Rate Limits & Timeout Cascades',
                    'detail' => 'Synchronous API calls to external vendors hang user requests whenever an upstream service slows down or throttles traffic.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Contract-First API Design',
                    'detail' => 'Every API ships with versioned endpoints, strict request validation, consistent error envelopes, pagination, and clear OpenAPI documentation.',
                ],
                [
                    'title' => 'Idempotent Queue-Driven Sync',
                    'detail' => 'External webhooks verify cryptographic signatures immediately, enqueue durable background jobs, and guard mutations against duplicate delivery.',
                ],
                [
                    'title' => 'Zero-Trust Auth & Rate Limiting',
                    'detail' => 'Endpoints use OAuth2, Sanctum/JWT tokens, scoped API keys, least-privilege permissions, and tiered rate limits.',
                ],
                [
                    'title' => 'Observable Sync Logs & Replayability',
                    'detail' => 'Administrators gain clear visibility into failed payloads, upstream HTTP errors, and safe one-click retry mechanisms.',
                ],
            ],
            'deliverables' => [
                'Custom REST & GraphQL backend APIs for web, mobile & B2B partners',
                'CRM, ERP & accounting integrations (HubSpot, Zoho, Salesforce, QuickBooks, Tally/SAP)',
                'Global payment & subscription webhooks (Stripe, PayPal, Razorpay)',
                'Custom middleware bridges normalizing legacy XML/SOAP feeds to modern JSON',
                'OAuth2 / JWT / API-key authentication & developer onboarding documentation',
                'Integration test suites mocking upstream latency & failure scenarios',
            ],
            'technologies' => [
                'RESTful JSON APIs', 'GraphQL', 'OAuth2 / JWT / Sanctum', 'Webhooks & HMAC',
                'Laravel / Node.js', 'Redis / RabbitMQ', 'OpenAPI / Swagger', 'Stripe / CRM / ERP SDKs',
            ],
            'project_slugs' => ['fortpilot-pro', 'vidyapilot-app', 'popular-holidays-enquiry'],
            'fallback_projects' => [
                [
                    'title' => 'FortPilot Licensing & Verification API',
                    'category' => 'API Architecture',
                    'summary' => 'Signed license token checks, domain binding rules, and telemetry logging serving distributed software installations.',
                ],
                [
                    'title' => 'Multi-Client Mobile & Web Sync Backend',
                    'category' => 'Systems Integration',
                    'summary' => 'Unified authenticated API powering mobile apps, web admin dashboards, and automated alert services.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Scoped Integration / Middleware Project',
                    'best_for' => 'Connecting two or more business platforms cleanly with durable queue handling and error monitoring.',
                ],
                [
                    'name' => 'Core API Backend Engineering',
                    'best_for' => 'Designing the primary API platform for a SaaS startup, mobile application, or partner ecosystem.',
                ],
                [
                    'name' => 'Integration Maintenance & Expansion',
                    'best_for' => 'Keeping third-party API connectors compliant when vendor endpoints, webhooks, or OAuth versions change.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can you connect legacy systems or older SOAP/XML feeds to modern React or Laravel platforms?',
                    'a' => 'Yes. We frequently build clean adapter middleware that translates legacy XML, CSV, or SOAP endpoints into resilient versioned JSON APIs.',
                ],
                [
                    'q' => 'How do you handle third-party API downtime or rate limits?',
                    'a' => 'We decouple external syncs via background queues, exponential backoff retries, circuit-breaking timeouts, and failure logging so user workflows never crash.',
                ],
                [
                    'q' => 'Do you provide API documentation for our internal or partner developers?',
                    'a' => 'Yes. Every API project includes structured OpenAPI/Swagger specs or Postman collections with authentication and sample payload examples.',
                ],
                [
                    'q' => 'Can you fix broken Stripe or CRM webhooks on our existing site?',
                    'a' => 'Yes. We audit signature validation, idempotency handling, and queue execution so payment states and CRM deals stay accurate.',
                ],
            ],
            'cta' => [
                'heading' => 'Need Systems Talking Cleanly Without Manual Workarounds?',
                'summary' => 'Tell us which platforms, ERPs, or client apps need to connect and we will design a resilient integration layer.',
                'primary_label' => 'Discuss API Scope',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore Custom Software',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'custom-software-development'],
            ],
            'related_slugs' => ['custom-software-development', 'laravel-development', 'nodejs-development', 'ecommerce-development'],
        ],

        'mobile-app-development' => [
            'title' => 'Mobile App Development (iOS, Android & Flutter)',
            'category' => 'Mobile Engineering',
            'headline' => 'Cross-Platform Flutter, React Native & Native Android/iOS Apps Engineered With Backend Depth',
            'subtitle' => 'Unlike standalone UI shops, we engineer both the mobile client and its cloud backend APIs — delivering responsive iOS and Android apps ready for App Store, Google Play, and real operational use.',
            'meta_title' => 'Mobile App Development Services (iOS, Android & Flutter) | RS Orange Tech',
            'meta_description' => 'Cross-platform Flutter, React Native, Kotlin, and Swift mobile application development connected to scalable Laravel or Node.js backends.',
            'excerpt' => 'Production iOS, Android, Flutter, and React Native mobile apps integrated cleanly with secure APIs and web dashboards.',
            'hero_highlights' => [
                'Flutter, React Native & Native Kotlin / Swift',
                'Offline Caching, Push Notifications & Biometric Auth',
                'App Store & Google Play Compliance Handling',
            ],
            'challenges' => [
                [
                    'title' => 'Disconnected Mobile Apps With Fragile Backends',
                    'detail' => 'Beautiful mobile UIs stall or lose user state when backend APIs lack clean pagination, refresh tokens, or offline sync logic.',
                ],
                [
                    'title' => 'Maintaining Separate Codebases Doubles Cost',
                    'detail' => 'Building distinct iOS and Android codebases unnecessarily slows down startups and agencies when Flutter or React Native delivers near-native UX.',
                ],
                [
                    'title' => 'App Store & Google Play Review Rejections',
                    'detail' => 'Missing privacy disclosures, incomplete account deletion flows, or poorly managed signing keys block releases at launch.',
                ],
                [
                    'title' => 'Device Fragmentation & Battery / Network Drops',
                    'detail' => 'Field apps and consumer apps must stay responsive on lower-bandwidth connections and diverse screen ratios without crashing.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Unified Mobile + Backend Planning',
                    'detail' => 'We architect mobile screens alongside API contracts so data payloads remain compact, encrypted, and friendly to mobile networks.',
                ],
                [
                    'title' => 'Pragmatic Stack Choice',
                    'detail' => 'We recommend Flutter or React Native for shared iOS/Android velocity, or native Kotlin/Swift when deep hardware or sensor APIs demand it.',
                ],
                [
                    'title' => 'Clean State, Offline Storage & Push Hygiene',
                    'detail' => 'Token refresh, local caching, Firebase/APNs notifications, and deep links are engineered cleanly from Sprint 1.',
                ],
                [
                    'title' => 'Store-Ready Submission & Release Discipline',
                    'detail' => 'We verify Play Console & Apple App Store compliance guidelines, signing certificates, privacy policies, and staged internal testing tracks.',
                ],
            ],
            'deliverables' => [
                'Production iOS & Android applications in Flutter or React Native',
                'Native Android (Kotlin) & iOS (Swift) applications where hardware-specific',
                'Companion REST/GraphQL backend APIs & web administration panels',
                'Secure JWT/biometric authentication, push notifications & payment flows',
                'Offline queue synchronization, GPS/media uploads & barcode/QR workflows',
                'Google Play & Apple App Store release preparation & post-launch upgrades',
            ],
            'technologies' => [
                'Flutter / Dart', 'React Native', 'Kotlin (Android)', 'Swift (iOS)',
                'Firebase / FCM / APNs', 'Laravel / Node APIs', 'SQLite Local Sync', 'App Store Connect / Play Console',
            ],
            'project_slugs' => ['vidyapilot-app', 'landmeasure_pro', 'fortpilot-pro'],
            'fallback_projects' => [
                [
                    'title' => 'VidyaPilot Mobile Learning Companion App',
                    'category' => 'EdTech Mobile',
                    'summary' => 'Mobile practice modules, timed evaluations, and synchronized user progress backed by a scalable web platform.',
                ],
                [
                    'title' => 'Land Measure Pro Android Utility App',
                    'category' => 'Android App',
                    'summary' => 'GPS field measurement utility published cleanly with device-accurate calculations and intuitive field UX.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'End-to-End Mobile MVP + API',
                    'best_for' => 'Launching a v1 iOS & Android app alongside its web portal and backend API under one coordinated team.',
                ],
                [
                    'name' => 'Dedicated Flutter / React Native Developer',
                    'best_for' => 'Extending an active mobile product or delivering agency client mobile builds cleanly.',
                ],
                [
                    'name' => 'SDK & OS Upgrade Retainer',
                    'best_for' => 'Keeping live apps compliant with annual Android Target SDK, iOS Xcode, and store policy changes.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Should we build with Flutter, React Native, or separate native Android/iOS apps?',
                    'a' => 'For most business, SaaS companion, and commerce apps, Flutter or React Native delivers high performance from a unified codebase; native Kotlin/Swift fits specialized device/hardware tools.',
                ],
                [
                    'q' => 'Do you also build the web admin panel and APIs required by the mobile app?',
                    'a' => 'Yes. Most mobile apps we build are paired with our custom Laravel or Node.js APIs and browser-based admin dashboards.',
                ],
                [
                    'q' => 'Do you publish apps under our company’s Apple Developer and Google Play accounts?',
                    'a' => 'Yes. Apps are compiled, signed, and released directly under your organization’s developer accounts so you maintain full ownership.',
                ],
                [
                    'q' => 'Can you update an older mobile app that fails newer Play Store SDK requirements?',
                    'a' => 'Yes. We upgrade Flutter/React Native/Gradle dependencies, resolve deprecated permissions, and ship compliant builds.',
                ],
            ],
            'cta' => [
                'heading' => 'Planning an iOS, Android, or Cross-Platform Mobile App?',
                'summary' => 'Share your user workflows and backend needs to scope your MVP or dedicated mobile engineering support.',
                'primary_label' => 'Request Mobile App Quote',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore Portfolio',
                'secondary_route' => 'portfolio',
            ],
            'related_slugs' => ['apis-integrations', 'laravel-development', 'nodejs-development', 'custom-software-development'],
        ],

        'website-maintenance' => [
            'title' => 'Website & Application Maintenance Services',
            'category' => 'Modernization & Support',
            'headline' => 'Proactive Maintenance, Security Hardening & Long-Term Support for Production Software',
            'subtitle' => 'Keep your websites, SaaS portals, Laravel apps, WordPress properties, and e-commerce platforms secure, fast, patched, and dependable without worrying about who fixes critical production issues.',
            'meta_title' => 'Website & Application Maintenance Services | RS Orange Tech',
            'meta_description' => 'Reliable website and web application maintenance, security patching, framework upgrades, backups, performance optimization, and ongoing technical support.',
            'excerpt' => 'Proactive security updates, bug remediation, framework upgrades, server monitoring, and predictable monthly engineering support.',
            'hero_highlights' => [
                'PHP, Laravel, WordPress, Magento, React & Node.js Support',
                'Staging-First Patching & Automated Off-Site Backups',
                'Performance Tuning, Bug Fixing & Incremental Enhancements',
            ],
            'challenges' => [
                [
                    'title' => 'Original Developers Disappeared After Launch',
                    'detail' => 'Many businesses hold live systems built years ago with zero ongoing ownership, leaving bugs unfixed and staff scared to apply updates.',
                ],
                [
                    'title' => 'Applying Updates Directly on Live Servers',
                    'detail' => 'Updating WordPress plugins, Magento extensions, or PHP packages straight in production frequently causes white-screen outages during peak business hours.',
                ],
                [
                    'title' => 'Quiet Performance Decay & Server Resource Exhaustion',
                    'detail' => 'Unchecked logs, unindexed tables, oversized media, and spam traffic gradually erode load times and reliability.',
                ],
                [
                    'title' => 'Security Advisories & Broken SSL / Form Delivery',
                    'detail' => 'Expired API tokens, failing SMTP relays, and outdated dependencies silently drop customer enquiries and expose sensitive portals.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Baseline Audit & Clean Git Onboarding',
                    'detail' => 'Every inherited project starts with full codebase inventory, backup verification, dependency audit, and setting up a mirror staging environment.',
                ],
                [
                    'title' => 'Staging-Verified Patch Discipline',
                    'detail' => 'Core framework, plugin, and Composer/npm updates are tested in staging against critical forms, logins, and checkouts prior to production deployment.',
                ],
                [
                    'title' => 'Continuous Health & Error Visibility',
                    'detail' => 'We configure uptime alerts, queue/cron checks, database backup validation, and structured error logging to catch regressions early.',
                ],
                [
                    'title' => 'Reserved Monthly Engineering Hours',
                    'detail' => 'Retained hours do not go to waste — unused maintenance bandwidth flows cleanly into minor UX fixes, speed tuning, and feature tweaks.',
                ],
            ],
            'deliverables' => [
                'Regular security patching & framework/plugin dependency updates',
                'Staging verification workflow & automated backup health checks',
                'Bug triage, root-cause diagnosis & regression fixes',
                'Database cleanup, Core Web Vitals & query speed optimization',
                'Form delivery, SMTP, cron, queue & SSL certificate reliability checks',
                'Small iterative feature enhancements & transparent monthly changelog reports',
            ],
            'technologies' => [
                'Laravel / PHP', 'WordPress / WooCommerce', 'Magento 2 / Shopify', 'React / Next.js / Node.js',
                'MySQL / PostgreSQL', 'Cloudflare / Nginx / SSL', 'GitHub Actions / Staging', 'Uptime & Log Monitoring',
            ],
            'project_slugs' => ['ai-website-fixer', 'rs-gallery-plugin', 'jyotipilot'],
            'fallback_projects' => [
                [
                    'title' => 'Production Website Reliability & Automated Diagnostics',
                    'category' => 'Support & Optimization',
                    'summary' => 'Continuous broken-link monitoring, asset WebP optimization, metadata hygiene, and security header hardening.',
                ],
                [
                    'title' => 'Inherited ERP & Portal Stabilization',
                    'category' => 'App Maintenance',
                    'summary' => 'Database indexing, PHP upgrade remediation, and automated regression test coverage for daily-use business systems.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Monthly Maintenance & Care Retainer',
                    'best_for' => 'Businesses wanting predictable monthly hours covering security updates, monitoring, backups, and minor enhancements.',
                ],
                [
                    'name' => 'Technical Audit & Stabilization Sprint',
                    'best_for' => 'One-time diagnostic and cleanup of a slow, buggy, or neglected codebase before entering steady maintenance.',
                ],
                [
                    'name' => 'Partner Client Maintenance Delivery',
                    'best_for' => 'Agencies bringing client WordPress, WooCommerce, Magento, or Laravel sites for ongoing upkeep under white-label delivery terms.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Do you maintain websites and applications that another agency originally built?',
                    'a' => 'Yes. Most maintenance clients come to us with existing Laravel, PHP, WordPress, WooCommerce, Magento, or React applications built elsewhere. We audit and onboard them safely.',
                ],
                [
                    'q' => 'How do you prevent updates from breaking our live site or checkout?',
                    'a' => 'We verify backups first, apply all updates on an isolated staging copy, run functional checks across key forms/checkouts, and deploy only after clean verification.',
                ],
                [
                    'q' => 'Can monthly support hours also be used for small new features or design updates?',
                    'a' => 'Yes. Within your agreed monthly capacity, our engineers handle both routine maintenance and incremental improvements.',
                ],
                [
                    'q' => 'What stacks do you support under maintenance?',
                    'a' => 'We actively support Laravel, core PHP, WordPress/WooCommerce, Magento 2, Shopify, React, Next.js, and Node.js applications.',
                ],
            ],
            'cta' => [
                'heading' => 'Need Reliable Ongoing Care for Your Website or Application?',
                'summary' => 'Tell us your technology stack and current pain points so we can prepare an onboarding audit plan.',
                'primary_label' => 'Request Maintenance Plan',
                'primary_route' => 'quote',
                'secondary_label' => 'View Dedicated Support',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'dedicated-developers'],
            ],
            'related_slugs' => ['php-development', 'laravel-development', 'ecommerce-development', 'dedicated-developers'],
        ],

        'white-label-development' => [
            'title' => 'White-Label Development Services',
            'category' => 'Agency Project Delivery',
            'headline' => 'White-Label Software & Web Project Delivery Under Your Agency Brand',
            'subtitle' => 'Have clients needing websites, SaaS portals, CRM/ERP builds, e-commerce, or AI workflows? Bring your client projects to RS Orange Tech for technical estimation, engineering, QA, and ongoing support delivered cleanly under your agency brand and NDA.',
            'meta_title' => 'White-Label Software Development & Project Delivery | RS Orange Tech',
            'meta_description' => 'Bring client software development projects to RS Orange Tech for confidential white-label delivery across Laravel, React, Next.js, WordPress, Shopify, Magento, and AI.',
            'excerpt' => 'White-label project delivery for digital agencies, consulting firms, and partners bringing client software builds under Mutual NDA.',
            'hero_highlights' => [
                'Strict Mutual NDA — Zero Direct Client Contact Unless Requested',
                'Technical Estimation, Architecture Planning & Turnkey Project Delivery',
                'Web, eCommerce, CRM/ERP, Mobile & AI Project Execution',
            ],
            'challenges' => [
                [
                    'title' => 'Turning Down Client Opportunities Due to Technical Scope',
                    'detail' => 'Marketing agencies, design studios, and IT consultants regularly meet clients needing custom web apps, APIs, or eCommerce builds without an internal engineering department.',
                ],
                [
                    'title' => 'Expanding Service Offerings Without Fixed Payroll Overhead',
                    'detail' => 'Expand your service portfolio without building an in-house engineering team—collaborate per project as client opportunities arise.',
                ],
                [
                    'title' => 'Reliable Execution & Client Brand Confidentiality',
                    'detail' => 'Partners need predictable technical quality, clear staging reviews, and strict NDA protection keeping client relationships secure.',
                ],
                [
                    'title' => 'Supporting Multi-Stack Client Requirements',
                    'detail' => 'One client project calls for WordPress or Shopify, the next requires Magento 2 + ERP sync, and another needs a custom Laravel + React SaaS platform.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Zero-Trace White-Label Project Delivery',
                    'detail' => 'Your agency brings the client project; our engineers build confidentially behind your brand under mutual NDA with agreed communication boundaries.',
                ],
                [
                    'title' => 'Pre-Sales Estimation & Proposal Readiness',
                    'detail' => 'Share client requirements or discovery briefs with RS Orange Tech to receive structured technical estimates and delivery timelines before pitching.',
                ],
                [
                    'title' => 'Structured Staging, QA & Delivery Handover',
                    'detail' => 'Every client build goes through functional verification, security checks, and clean staging demos so your agency approves every release confidently.',
                ],
                [
                    'title' => 'Post-Launch Support & Commercial Clarity',
                    'detail' => 'Commercial terms, deliverables, and ongoing post-launch maintenance responsibilities are defined clearly in writing before starting.',
                ],
            ],
            'deliverables' => [
                'Turnkey corporate websites, portals, Next.js & Shopify builds',
                'Custom Laravel applications, CRM/ERP modules & API integrations',
                'Magento 2 / Adobe Commerce & WooCommerce client storefronts',
                'AI workflow automation & RAG assistants delivered for client accounts',
                'Confidential technical estimation & architecture breakdowns for client pitches',
                'Post-launch white-label maintenance & client support',
            ],
            'technologies' => [
                'Laravel / PHP 8+', 'React / Next.js / TypeScript', 'WordPress / Custom Plugins', 'Shopify / WooCommerce / Magento',
                'Node.js / Python', 'Flutter / React Native', 'AI / LLM Automation', 'Your Jira / GitHub / Slack',
            ],
            'project_slugs' => ['prime-breaks', 'rs-gallery-plugin', 'popular-holidays-enquiry'],
            'fallback_projects' => [
                [
                    'title' => 'Agency-Delivered Travel & Destination Search Platform',
                    'category' => 'White-Label Delivery',
                    'summary' => 'Pixel-accurate responsive implementation, custom filtering, and lead capture engineered for a partner agency client.',
                ],
                [
                    'title' => 'Custom WordPress Plugin & API Extension Suite',
                    'category' => 'Partner Engineering',
                    'summary' => 'Clean, documented CMS extensions and CRM integrations built for long-term client site stability.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'White-Label Project Delivery',
                    'best_for' => 'Agencies bringing client website, e-commerce, CRM/ERP, or custom portal builds executed confidentially under the agency’s brand.',
                ],
                [
                    'name' => 'Referral Commission Partnership',
                    'best_for' => 'Partners introducing client opportunities directly to RS Orange Tech under mutually agreed referral commission terms.',
                ],
                [
                    'name' => 'Strategic Business Partnership',
                    'best_for' => 'Agencies and consulting firms collaborating long-term on recurring client software projects under agreed commercial terms.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'What is white-label software development and how are partner projects managed?',
                    'a' => 'White-label project delivery is an arrangement where your agency brings a client project to RS Orange Tech and our team handles estimation, architecture, and build execution invisibly behind your agency brand under Mutual NDA.',
                ],
                [
                    'q' => 'Can agencies partner through either referral commissions or white-label project delivery?',
                    'a' => 'Yes. Partners can either introduce a client opportunity under an agreed referral commission or bring client projects for confidential white-label delivery—with responsibilities agreed in advance.',
                ],
                [
                    'q' => 'Do you ever contact our agency clients directly or list white-label work in public portfolios?',
                    'a' => 'Never. Under our mutual NDA, white-label engagements stay strictly confidential behind your agency brand, with zero direct client outreach or public disclosure.',
                ],
                [
                    'q' => 'Can RS Orange Tech work alongside our project manager or creative director?',
                    'a' => 'Yes. Our engineering leads coordinate cleanly with your account managers, designers, and stakeholders to keep milestones transparent.',
                ],
                [
                    'q' => 'Can you help estimate technical scope before we send a proposal to our client?',
                    'a' => 'Yes. Share wireframes, briefs, or requirements confidentially and we prepare clear technical estimates so your agency can present a reliable client proposal.',
                ],
                [
                    'q' => 'Where can we submit a client project or apply for the partnership program?',
                    'a' => 'You can submit your details or client project brief on our Agency Partnership Program page (/agency-partnership-program).',
                ],
            ],
            'cta' => [
                'heading' => 'Have a Client Project Ready for White-Label Delivery?',
                'summary' => 'Bring your client opportunity to RS Orange Tech for confidential technical estimation and end-to-end delivery.',
                'primary_label' => 'Join Agency Partnership Program',
                'primary_route' => 'agency-partners',
                'secondary_label' => 'Submit a Project Brief',
                'secondary_route' => 'quote',
            ],
            'related_slugs' => ['custom-software-development', 'crm-erp-development', 'laravel-development', 'ecommerce-development'],
        ],

        'dedicated-developers' => [
            'title' => 'Dedicated Developer & Engineering Team Services',
            'category' => 'Project & Team Execution',
            'headline' => 'Have Clients Needing Dedicated Developers or Ongoing Engineering? Let’s Collaborate.',
            'subtitle' => 'For partners and businesses with sustained product roadmaps, RS Orange Tech manages dedicated Laravel, React, Next.js, Node.js, Mobile, Magento, and AI engineering execution with full technical oversight.',
            'meta_title' => 'Dedicated Software Engineering Execution & Partnerships | RS Orange Tech',
            'meta_description' => 'Partner with RS Orange Tech for dedicated Laravel, PHP, React, Next.js, Node.js, Mobile, Magento, and AI project execution across India and international time zones.',
            'excerpt' => 'Full-time dedicated engineers and coordinated engineering pods integrated cleanly into your sprints, repos, and time zone.',
            'hero_highlights' => [
                'Dedicated Single Engineers or Multi-Discipline Pods',
                'US EST, UK GMT, UAE GST & AU AEST Collaboration Windows',
                'Senior Architecture & Code Quality Oversight Included',
            ],
            'challenges' => [
                [
                    'title' => 'Months Lost Recruiting Senior Product Engineers',
                    'detail' => 'Local hiring cycles stretch 3–6 months while critical product features, technical debt, and customer integrations wait in backlog.',
                ],
                [
                    'title' => 'Disconnected Freelancers Juggling Multiple Clients',
                    'detail' => 'Part-time marketplaces lack continuity, skip code standards, and drop availability right when a launch window tightens.',
                ],
                [
                    'title' => 'High-Turnover Body-Shop Vendors',
                    'detail' => 'Many outsourcing vendors rotate junior engineers silently, forcing your internal tech lead to re-explain architecture every few weeks.',
                ],
                [
                    'title' => 'Coverage Gaps Across Frontend, Backend & QA',
                    'detail' => 'Single-skill contractors stall whenever a ticket spans React UI, Laravel/Node APIs, database migrations, and deployment.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Stack-Matched Continuity',
                    'detail' => 'Your assigned engineer(s) stay dedicated to your codebase long-term, building genuine domain context across releases.',
                ],
                [
                    'title' => 'Direct Technical Collaboration',
                    'detail' => 'Developers attend your daily/weekly standups, push clean pull requests directly into your GitHub/GitLab workflow, and communicate clearly in English.',
                ],
                [
                    'title' => 'Backed by Studio Architecture & QA',
                    'detail' => 'Unlike an isolated freelancer, dedicated engineers have RS Orange Tech’s broader architecture, UI, and QA specialists behind them when specialized challenges arise.',
                ],
                [
                    'title' => 'Predictable Monthly Engagement & Clean Handover',
                    'detail' => 'Clear monthly retainer scheduling, transparent velocity reporting, and flexible scaling up or down as roadmap phases evolve.',
                ],
            ],
            'deliverables' => [
                'Dedicated Laravel / PHP, Node.js, React / Next.js, or Mobile engineers',
                'Integrated full-stack pods (Backend + Frontend + QA support)',
                'Consistent participation in your Slack, Jira, Linear & Git PR reviews',
                'Overlapping working hours matched to US, UK, EU, UAE, or AU teams',
                'Full IP ownership, mutual NDA & company repository security compliance',
                'Predictable monthly sprint velocity & structured written progress logs',
            ],
            'technologies' => [
                'Laravel / PHP 8+', 'React / Next.js / Vue', 'Node.js / TypeScript', 'Flutter / React Native',
                'Magento / Shopify / WordPress', 'OpenAI / Claude / Python', 'AWS / Docker / CI/CD', 'Jira / Linear / GitHub',
            ],
            'project_slugs' => ['vidyapilot', 'fortpilot-pro', 'vidyapilot-app'],
            'fallback_projects' => [
                [
                    'title' => 'Multi-Module SaaS & EdTech Continuous Delivery',
                    'category' => 'Dedicated Team Model',
                    'summary' => 'Coordinated backend, frontend, and mobile delivery across iterative releases with unified repository ownership.',
                ],
                [
                    'title' => 'Agency & Startup Backlog Acceleration Pods',
                    'category' => 'Team Extension',
                    'summary' => 'Consistent sprint completion across custom APIs, admin dashboards, and client storefront launches.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Single Dedicated Full-Time Engineer',
                    'best_for' => 'Teams needing steady specialized velocity in Laravel, React/Next.js, Node.js, Magento, or Flutter alongside their own lead.',
                ],
                [
                    'name' => 'Multi-Role Engineering Pod',
                    'best_for' => 'Funded startups or scale-ups needing coordinated backend, frontend, and QA capacity managed cleanly against roadmap sprints.',
                ],
                [
                    'name' => 'Fractional Support & Ongoing Maintenance',
                    'best_for' => 'Partners and businesses needing consistent engineering execution and ongoing platform care without hiring overhead.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'Can we interview or speak directly with engineers before starting?',
                    'a' => 'Yes. Before onboarding, we review your stack requirements and arrange a technical discussion with the engineering lead or assigned developer.',
                ],
                [
                    'q' => 'How do time-zone hours work for US, UK, European, UAE, or Australian teams?',
                    'a' => 'We establish clear overlapping collaboration hours matched to EST, GMT/CET, GST, or AEST business windows for standups, PR walkthroughs, and live pairing.',
                ],
                [
                    'q' => 'Do dedicated developers commit directly to our Git repositories and follow our PR process?',
                    'a' => 'Yes. Work happens directly inside your GitHub, GitLab, or Bitbucket repositories following your branching, code review, and CI/CD standards.',
                ],
                [
                    'q' => 'What happens if our product needs shift from backend API work to React or mobile?',
                    'a' => 'Because we maintain cross-functional studio capabilities, you can adjust skill focus or tap adjacent specialists cleanly without restarting vendor procurement.',
                ],
            ],
            'cta' => [
                'heading' => 'Ready to Add Reliable Engineering Capacity to Your Team?',
                'summary' => 'Share the stack, role mix, and time zone you need and schedule a direct technical discussion.',
                'primary_label' => 'Request Dedicated Developers',
                'primary_route' => 'quote',
                'secondary_label' => 'Agency White-Label Model',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'white-label-development'],
            ],
            'related_slugs' => ['white-label-development', 'custom-software-development', 'laravel-development', 'react-nextjs-development'],
        ],

        'crm-erp-development' => [
            'title' => 'Custom CRM & ERP Software Development',
            'category' => 'Business Operations & ERP',
            'headline' => 'Custom CRM & ERP Software Engineered Around Your Exact Sales, Inventory & Finance Workflows',
            'subtitle' => 'Replace disconnected spreadsheets and expensive per-seat software limits with custom CRM pipelines, multi-branch ERP systems, billing automation, and role-governed operational dashboards for businesses worldwide.',
            'meta_title' => 'Custom CRM & ERP Software Development Services | RS ORANGETECH',
            'meta_description' => 'RS ORANGETECH engineers custom CRM pipelines, ERP inventory, HR, billing, and accounting portals integrated with APIs for international businesses.',
            'excerpt' => 'Bespoke CRM software, ERP modules, inventory and billing systems, and automated approval workflows built without per-user license bloat.',
            'hero_highlights' => [
                'Role-Based Permissions, Audit Trails & Multi-Branch Governance',
                'Custom Sales Pipelines, Inventory, Invoicing & HR Modules',
                'Bi-Directional Accounting, Payment & Storefront API Sync',
            ],
            'challenges' => [
                [
                    'title' => 'Escalating Per-Seat SaaS Fees & Rigid Workflows',
                    'detail' => 'Off-the-shelf CRMs and ERPs charge higher tiers as teams grow while still forcing operations, approvals, and quoting into awkward workarounds.',
                ],
                [
                    'title' => 'Data Silos Across Sales, Inventory & Finance',
                    'detail' => 'When enquiry tracking, stock movement, invoices, and accounting live in separate spreadsheets, leadership loses real-time margin and fulfilment visibility.',
                ],
                [
                    'title' => 'Missing Multi-Stage Approvals & Audit Accountability',
                    'detail' => 'Growing organizations require granular RBAC roles, document revision logs, and verifiable approval histories rather than shared admin logins.',
                ],
                [
                    'title' => 'Manual Re-Entry Between Storefronts, CRMs & Accounting',
                    'detail' => 'Re-keying customer orders, supplier bills, or GST/tax invoices manually introduces billing mistakes and slows down finance reconciliation.',
                ],
            ],
            'approach' => [
                [
                    'title' => 'Workflow Mapping & Normalized Relational Schema',
                    'detail' => 'We model leads, accounts, orders, inventory, journal ledgers, and user roles cleanly in MySQL or PostgreSQL before building screens.',
                ],
                [
                    'title' => 'Modular Service Layers & Transaction Safety',
                    'detail' => 'Critical operations such as invoicing, stock adjustments, and document numbering execute inside database transactions with audit logs.',
                ],
                [
                    'title' => 'API-First ERP & Third-Party Connectors',
                    'detail' => 'Queue-backed webhooks and REST APIs synchronize orders, payments, emails, and BI exports across Magento, Shopify, Stripe, and accounting tools.',
                ],
                [
                    'title' => 'Automated Regression Tests & Controlled Rollouts',
                    'detail' => 'Permission checks, tax calculations, and pipeline state transitions are backed by automated PHPUnit tests and staging UAT before cutover.',
                ],
            ],
            'deliverables' => [
                'Custom CRM lead pipelines, quotation tracking & follow-up automation',
                'ERP inventory, procurement, billing & automated PDF document generation',
                'Role-based access control (RBAC), approval workflows & audit trail logs',
                'Accounting, ledger & invoice financial reporting modules',
                'REST/GraphQL APIs synchronizing e-commerce stores & external CRMs',
                'Automated test coverage & full Git repository ownership',
            ],
            'technologies' => [
                'Laravel & PHP 8.3+', 'Node.js / Express', 'React / Next.js', 'MySQL / PostgreSQL',
                'Redis Queues', 'DomPDF / Reporting', 'REST & GraphQL APIs', 'Stripe / Webhooks',
            ],
            'project_slugs' => ['popular-holidays-enquiry', 'wabizflow', 'fortpilot-pro'],
            'fallback_projects' => [
                [
                    'title' => 'Multi-Module Enterprise ERP, HR & Accounting Suite',
                    'category' => 'Custom ERP Platform',
                    'summary' => 'Unified employee onboarding, automated PDF offer/certificate generation, attendance, payroll, double-entry ledger, and client invoicing under RBAC.',
                ],
                [
                    'title' => 'Enquiry, Quotation & Revenue Operations Portal',
                    'category' => 'Custom CRM & Ops',
                    'summary' => 'Centralized booking pipeline, status governance, and revenue analytics replacing manual spreadsheet handoffs.',
                ],
            ],
            'engagement_models' => [
                [
                    'name' => 'Phased ERP / CRM Rollout',
                    'best_for' => 'Replacing spreadsheets module by module (e.g., CRM & quoting first, followed by invoicing, inventory, or HR workflows).',
                ],
                [
                    'name' => 'Dedicated CRM/ERP Engineering Pod',
                    'best_for' => 'Mid-market businesses continuously extending internal operational portals, integrations, and financial reporting.',
                ],
                [
                    'name' => 'Legacy ERP Integration & Modernization',
                    'best_for' => 'Connecting existing Magento, Shopify, or billing databases to clean modern dashboards and automated APIs.',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'When should a business build custom CRM or ERP software instead of buying SaaS?',
                    'a' => 'Custom CRM/ERP makes strong financial and operational sense when per-user licensing escalates rapidly, approvals span multiple departments, or unique pricing, inventory, and compliance rules cannot fit standard SaaS templates cleanly.',
                ],
                [
                    'q' => 'Can custom CRM and ERP systems integrate with Magento, Shopify, or existing accounting tools?',
                    'a' => 'Yes. We engineer REST and webhook bridges so customer orders, stock levels, invoices, and payment statuses synchronize reliably between your storefront, CRM, and accounting ledger.',
                ],
                [
                    'q' => 'How do you protect sensitive financial, HR, and customer records inside custom ERP software?',
                    'a' => 'We enforce server-side role-based permissions, private encrypted document storage, parameterized queries, and immutable audit logs tracking record changes and approvals.',
                ],
                [
                    'q' => 'Can we roll out a custom ERP in phases rather than replacing everything at once?',
                    'a' => 'Yes. Most businesses prioritize high-friction modules first—such as lead pipelines, quotations, or invoicing—and expand into inventory, HR, or multi-branch reporting over planned milestones.',
                ],
                [
                    'q' => 'Who owns the source code and business data in a custom CRM/ERP?',
                    'a' => 'You retain full ownership of all custom source code, relational database schemas, and proprietary operational data hosted on your chosen infrastructure.',
                ],
            ],
            'cta' => [
                'heading' => 'Planning a Custom CRM, ERP, or Internal Operations Platform?',
                'summary' => 'Share your current workflow bottlenecks and integration targets with our architects for a phased system design.',
                'primary_label' => 'Request a CRM / ERP Quote',
                'primary_route' => 'quote',
                'secondary_label' => 'Explore Custom Software',
                'secondary_route' => 'pages.show',
                'secondary_params' => ['slug' => 'custom-software-development'],
            ],
            'related_slugs' => ['custom-software-development', 'laravel-development', 'apis-integrations', 'ai-automation'],
        ],
    ],
];
