@extends('site.layout')

@php
    $faqItems = [
        [
            'q' => 'What is Agentic AI development?',
            'a' => 'Agentic AI development is the engineering of software systems where a language model coordinates planning, retrieval, and approved tool calls across multiple steps to help complete defined business workflows under configured permissions and human oversight.',
        ],
        [
            'q' => 'What is Retrieval-Augmented Generation (RAG)?',
            'a' => 'Retrieval-Augmented Generation (RAG) connects a language model to external documents and structured knowledge sources so the system retrieves relevant context at query time and generates answers grounded in your actual source material.',
        ],
        [
            'q' => 'What is the difference between RAG and an LLM?',
            'a' => 'An LLM generates text and structured outputs from its training and the prompt context you pass in, whereas RAG adds a retrieval layer (chunking, embeddings, vector or hybrid search, and reranking) so responses are informed by up-to-date, domain-specific business knowledge.',
        ],
        [
            'q' => 'How do AI agents work?',
            'a' => 'An AI agent typically pairs an orchestrator and an LLM with explicit tool definitions, state management, and guardrails: it interprets an incoming task, retrieves supporting knowledge if needed, selects permitted tools or APIs step by step, validates outputs, and pauses for human approval when required.',
        ],
        [
            'q' => 'Can RAG connect to existing business documents?',
            'a' => 'Yes. A RAG pipeline can ingest supported formats such as PDFs, DOCX manuals, Markdown documentation, structured policies, and internal knowledge bases, apply cleaning and metadata tagging, and enforce role-based access rules during retrieval.',
        ],
        [
            'q' => 'Can AI agents integrate with CRM and ERP systems?',
            'a' => 'Yes. Through REST APIs, webhooks, and controlled service layers, AI workflows can read context from or prepare structured updates for CRM, ERP, ticketing, and e-commerce platforms while enforcing permission boundaries and approval steps before sensitive actions.',
        ],
        [
            'q' => 'Can you build custom LLM applications?',
            'a' => 'Yes. We engineer custom LLM applications using provider abstractions, structured JSON outputs, function calling, streaming interfaces, prompt evaluation harnesses, and fallback model routing tailored to your web platform or SaaS product.',
        ],
        [
            'q' => 'Can AI solutions use private business knowledge?',
            'a' => 'Yes. Private company data is kept separate from public model training by storing documents in controlled infrastructure, scoping retrieval indexes per tenant or role, and passing only authorized context snippets to configured model APIs under mutual NDA.',
        ],
        [
            'q' => 'Do you develop AI applications using Python and Node.js?',
            'a' => 'Yes. Depending on your architecture, we pair Python (FastAPI, embedding pipelines, and agent workflow frameworks) for retrieval and orchestration with Node.js/TypeScript or Laravel APIs and React/Next.js user interfaces.',
        ],
        [
            'q' => 'How long does custom AI application development take?',
            'a' => 'Timelines depend on data cleanliness, integration complexity, evaluation depth, and compliance requirements. Following discovery and architecture scoping, focused RAG assistants typically ship faster than multi-tool enterprise agent workflows integrated across CRM and ERP platforms.',
        ],
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Agentic AI Development', 'item' => route('services.agentic-ai')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Agentic AI Development, RAG & LLM Solutions',
    'serviceType' => 'Agentic AI Development, Retrieval-Augmented Generation & LLM Application Engineering',
    'description' => 'Build custom AI agents, RAG-powered knowledge assistants and LLM applications with RS Orange Tech. Explore intelligent automation and enterprise AI engineering.',
    'url' => route('services.agentic-ai'),
    'provider' => [
        '@id' => route('home') . '#organization',
    ],
    'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE'],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Agentic AI Development, RAG & LLM Solutions | RS Orange Tech',
    'url' => route('services.agentic-ai'),
    'isPartOf' => ['@id' => route('home') . '#website'],
    'speakable' => [
        '@type' => 'SpeakableSpecification',
        'cssSelector' => ['.agentic-hero h1', '.agentic-hero-lead', '.agentic-faq-item p'],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqItems)->map(fn ($item) => [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $item['a'],
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<style>
    .agentic-page {
        color: #172b4d;
        background: #ffffff;
    }
    .agentic-shell {
        max-width: var(--container, 1200px);
        margin: 0 auto;
    }
    .agentic-section {
        padding: 84px 24px;
    }
    .agentic-surface-warm {
        background: #faf9f6;
        border-top: 1px solid #e9e4da;
        border-bottom: 1px solid #e9e4da;
    }
    .agentic-surface-white {
        background: #ffffff;
    }
    .agentic-surface-navy {
        background: #172b4d;
        color: #ffffff;
    }
    .agentic-eyebrow {
        display: inline-block;
        margin: 0 0 12px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #f47721;
    }
    .agentic-section-head {
        max-width: 760px;
        margin: 0 0 46px;
    }
    .agentic-section-head.is-centered {
        margin-left: auto;
        margin-right: auto;
        text-align: center;
    }
    .agentic-section-head h2 {
        margin: 0 0 14px;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 800;
        line-height: 1.16;
        color: #172b4d;
    }
    .agentic-surface-navy .agentic-section-head h2 {
        color: #ffffff;
    }
    .agentic-section-head p {
        margin: 0;
        font-size: 16.5px;
        line-height: 1.68;
        color: #475569;
    }
    .agentic-surface-navy .agentic-section-head p {
        color: #cbd5e1;
    }

    /* Section 2: Hero */
    .agentic-hero {
        background: #0d1b35;
        background-image: radial-gradient(circle at 86% 16%, rgba(244, 119, 33, 0.14) 0%, transparent 42%);
        color: #ffffff;
        padding: 72px 24px 80px;
    }
    .agentic-hero-grid {
        max-width: var(--container, 1200px);
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.95fr);
        gap: 44px;
        align-items: center;
    }
    .agentic-breadcrumbs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .agentic-breadcrumbs a {
        color: #cbd5e1;
        text-decoration: none;
    }
    .agentic-breadcrumbs a:hover {
        color: #ffffff;
    }
    .agentic-breadcrumbs span:last-child {
        color: #ffb985;
    }
    .agentic-hero-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(244, 119, 33, 0.14);
        border: 1px solid rgba(244, 119, 33, 0.36);
        color: #ffb985;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 18px;
    }
    .agentic-hero h1 {
        margin: 0 0 18px;
        font-size: clamp(34px, 4.1vw, 50px);
        font-weight: 800;
        line-height: 1.12;
        color: #ffffff;
    }
    .agentic-hero-sub {
        margin: 0 0 14px;
        font-size: 18px;
        line-height: 1.65;
        color: #e2e8f0;
    }
    .agentic-hero-lead {
        margin: 0 0 28px;
        font-size: 15.5px;
        line-height: 1.65;
        color: #94a3b8;
    }
    .agentic-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    /* Static Hero Diagram Card */
    .agentic-hero-visual {
        background: #132544;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 50px rgba(4, 12, 27, 0.38);
    }
    .agentic-visual-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #94a3b8;
    }
    .agentic-visual-tag {
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(244, 119, 33, 0.16);
        color: #ffb985;
        font-size: 11px;
        white-space: nowrap;
    }
    .agentic-hero-flow-svg {
        width: 100%;
        height: auto;
        display: block;
    }
    .agentic-svg-pulse {
        stroke-dasharray: 6 6;
        animation: agenticFlowPulse 22s linear infinite;
    }
    @keyframes agenticFlowPulse {
        to { stroke-dashoffset: -120; }
    }
    @media (prefers-reduced-motion: reduce) {
        .agentic-svg-pulse {
            animation: none;
        }
    }
    .agentic-visual-caption {
        margin: 14px 0 0;
        font-size: 12.5px;
        line-height: 1.5;
        color: #94a3b8;
    }

    /* Section 3: Beyond Chatbots */
    .agentic-evolution-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .agentic-evo-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #172b4d;
        border-radius: 12px;
        padding: 28px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .agentic-evo-card.is-highlighted {
        border-top-color: #f47721;
        box-shadow: 0 12px 30px rgba(23, 43, 77, 0.06);
    }
    .agentic-evo-kicker {
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #f47721;
    }
    .agentic-evo-card h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: #172b4d;
        line-height: 1.3;
    }
    .agentic-evo-card p {
        margin: 0;
        font-size: 15px;
        line-height: 1.65;
        color: #475569;
    }
    .agentic-evo-note {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 13.5px;
        color: #334155;
        font-weight: 600;
    }

    /* Section 4: Core Services (Asymmetric editorial blocks) */
    .agentic-pillars {
        display: grid;
        gap: 28px;
    }
    .agentic-pillar-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 36px;
        padding: 36px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        align-items: start;
    }
    .agentic-pillar-row.is-alt {
        background: #faf9f6;
        border-color: #e9e4da;
    }
    .agentic-pillar-lead h3 {
        margin: 0 0 12px;
        font-size: 24px;
        font-weight: 800;
        color: #172b4d;
        line-height: 1.25;
    }
    .agentic-pillar-lead p {
        margin: 0 0 14px;
        font-size: 15.5px;
        line-height: 1.68;
        color: #475569;
    }
    .agentic-pillar-meta {
        font-size: 13.5px;
        font-weight: 600;
        color: #172b4d;
    }
    .agentic-pillar-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 18px;
    }
    .agentic-pillar-list li {
        position: relative;
        padding: 12px 14px 12px 34px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1.5;
        color: #1e293b;
        font-weight: 600;
    }
    .agentic-pillar-row.is-alt .agentic-pillar-list li {
        background: #ffffff;
    }
    .agentic-pillar-list li::before {
        content: '';
        position: absolute;
        left: 13px;
        top: 18px;
        width: 8px;
        height: 8px;
        border-radius: 2px;
        background: #f47721;
    }

    /* Section 5: Conceptual Architecture Diagram */
    .agentic-blueprint-frame {
        background: #0d1b35;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        padding: 32px;
    }
    .agentic-blueprint-notice {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 20px;
        margin-bottom: 26px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .agentic-blueprint-notice strong {
        font-size: 12px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #ffb985;
    }
    .agentic-blueprint-notice span {
        font-size: 13.5px;
        color: #cbd5e1;
    }
    .agentic-stage-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }
    .agentic-stage-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 20px;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .agentic-stage-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #f47721;
    }
    .agentic-stage-card h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.3;
    }
    .agentic-stage-card p {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: #cbd5e1;
    }

    /* Section 6: Accessible Comparison Table */
    .agentic-table-wrap {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow-x: auto;
        box-shadow: 0 10px 28px rgba(23, 43, 77, 0.05);
    }
    .agentic-compare-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
        text-align: left;
    }
    .agentic-compare-table thead th {
        background: #172b4d;
        color: #ffffff;
        padding: 18px 20px;
        font-size: 14.5px;
        font-weight: 700;
    }
    .agentic-compare-table thead th:first-child {
        color: #ffb985;
    }
    .agentic-compare-table tbody th,
    .agentic-compare-table tbody td {
        padding: 18px 20px;
        border-top: 1px solid #e2e8f0;
        font-size: 14.5px;
        line-height: 1.6;
        vertical-align: top;
    }
    .agentic-compare-table tbody th {
        background: #faf9f6;
        color: #172b4d;
        font-weight: 700;
        width: 19%;
    }
    .agentic-compare-table tbody td {
        color: #475569;
        width: 27%;
    }

    /* Section 7: Industry Use Cases */
    .agentic-usecase-layout {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }
    .agentic-usecase-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .agentic-usecase-sector {
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #f47721;
    }
    .agentic-usecase-card h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #172b4d;
        line-height: 1.3;
    }
    .agentic-usecase-card p {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #475569;
    }

    /* Section 8: Technology Stack */
    .agentic-stack-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
    }
    .agentic-stack-col {
        background: #faf9f6;
        border: 1px solid #e9e4da;
        border-radius: 12px;
        padding: 22px 18px;
    }
    .agentic-stack-col h3 {
        margin: 0 0 14px;
        font-size: 15px;
        font-weight: 800;
        color: #172b4d;
        padding-bottom: 10px;
        border-bottom: 2px solid #f47721;
    }
    .agentic-stack-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .agentic-stack-tags span {
        padding: 5px 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    /* Section 9: Security & Responsible AI */
    .agentic-security-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .agentic-sec-item {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-left: 3px solid #f47721;
        border-radius: 10px;
        padding: 22px;
    }
    .agentic-sec-item h3 {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 800;
        color: #ffffff;
    }
    .agentic-sec-item p {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #cbd5e1;
    }

    /* Section 10: Development Approach */
    .agentic-process-track {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }
    .agentic-process-node {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .agentic-process-arrow {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #f47721;
    }
    .agentic-process-node h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 800;
        color: #172b4d;
    }
    .agentic-process-node p {
        margin: 0;
        font-size: 14px;
        line-height: 1.55;
        color: #475569;
    }

    /* Section 11: FAQ */
    .agentic-faq-grid {
        display: grid;
        grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.35fr);
        gap: 44px;
        align-items: start;
    }
    .agentic-faq-list {
        display: grid;
        gap: 12px;
    }
    .agentic-faq-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px 22px;
    }
    .agentic-faq-item summary {
        cursor: pointer;
        font-size: 16px;
        font-weight: 700;
        color: #172b4d;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .agentic-faq-item summary::-webkit-details-marker {
        display: none;
    }
    .agentic-faq-item summary::after {
        content: '+';
        flex-shrink: 0;
        font-size: 20px;
        font-weight: 700;
        color: #f47721;
    }
    .agentic-faq-item[open] summary::after {
        content: '−';
    }
    .agentic-faq-item p {
        margin: 12px 0 0;
        font-size: 15px;
        line-height: 1.65;
        color: #475569;
    }
    .agentic-internal-links {
        margin-top: 24px;
        display: grid;
        gap: 10px;
    }
    .agentic-internal-links a {
        font-size: 14.5px;
        font-weight: 700;
        color: #172b4d;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .agentic-internal-links a:hover {
        color: #f47721;
    }

    /* Section 12: Final CTA */
    .agentic-cta-band {
        background: #0d1b35;
        color: #ffffff;
        padding: 76px 24px;
    }
    .agentic-cta-inner {
        max-width: var(--container, 1200px);
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
        flex-wrap: wrap;
    }
    .agentic-cta-inner h2 {
        margin: 0 0 12px;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.18;
    }
    .agentic-cta-inner p {
        margin: 0;
        max-width: 640px;
        font-size: 16.5px;
        line-height: 1.65;
        color: #cbd5e1;
    }

    @media (max-width: 1080px) {
        .agentic-hero-grid,
        .agentic-pillar-row,
        .agentic-faq-grid {
            grid-template-columns: 1fr;
        }
        .agentic-stage-grid,
        .agentic-usecase-layout,
        .agentic-process-track {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .agentic-stack-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 768px) {
        .agentic-section {
            padding: 58px 18px;
        }
        .agentic-hero {
            padding: 54px 18px 60px;
        }
        .agentic-evolution-grid,
        .agentic-security-grid,
        .agentic-pillar-list {
            grid-template-columns: 1fr;
        }
        .agentic-pillar-row {
            padding: 24px 20px;
        }
        .agentic-blueprint-frame {
            padding: 22px 18px;
        }
    }
    @media (max-width: 560px) {
        .agentic-stage-grid,
        .agentic-usecase-layout,
        .agentic-process-track,
        .agentic-stack-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="agentic-page">
    {{-- 2. Hero Section --}}
    <section class="agentic-hero" aria-labelledby="agentic-hero-heading">
        <div class="agentic-hero-grid">
            <div>
                <nav class="agentic-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('services') }}">Services</a>
                    <span aria-hidden="true">/</span>
                    <span>Agentic AI Development</span>
                </nav>
                <span class="agentic-hero-badge">AGENTIC AI · RAG · LLM ENGINEERING</span>
                <h1 id="agentic-hero-heading">Build Intelligent AI Systems That Think, Retrieve, Reason &amp; Act.</h1>
                <p class="agentic-hero-sub">We help businesses engineer intelligent applications powered by Large Language Models, Retrieval-Augmented Generation (RAG) and agentic AI architectures to automate workflows, unlock business knowledge and build next-generation digital products.</p>
                <p class="agentic-hero-lead">From enterprise knowledge assistants to autonomous business workflows, we engineer AI-powered applications that connect your data, software and business processes.</p>
                <div class="agentic-hero-actions">
                    <a href="{{ route('quote') }}" class="button primary">Discuss Your AI Project <span aria-hidden="true">&rarr;</span></a>
                    <a href="#core-services" class="button premium-ghost">Explore Our Capabilities</a>
                </div>
            </div>

            <aside class="agentic-hero-visual" aria-label="Illustrative AI system architecture diagram">
                <div class="agentic-visual-bar">
                    <span>Reference Engineering Flow</span>
                    <span class="agentic-visual-tag">Illustrative Diagram</span>
                </div>
                <svg class="agentic-hero-flow-svg" viewBox="0 0 540 310" role="img" aria-label="Conceptual AI architecture illustration showing Business Data flowing into Knowledge Retrieval, LLM Reasoning, AI Agents, and Business Applications">
                    <title>Conceptual Architecture: Business Data to Business Applications</title>
                    <defs>
                        <marker id="agentic-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="#F47721" />
                        </marker>
                    </defs>

                    {{-- Connecting lines --}}
                    <line x1="150" y1="62" x2="210" y2="62" stroke="#F47721" stroke-width="2" class="agentic-svg-pulse" marker-end="url(#agentic-arrow)" />
                    <line x1="360" y1="62" x2="395" y2="62" stroke="#F47721" stroke-width="2" class="agentic-svg-pulse" marker-end="url(#agentic-arrow)" />
                    <path d="M 462 96 L 462 138 L 270 138 L 270 170" fill="none" stroke="#64748B" stroke-width="2" class="agentic-svg-pulse" marker-end="url(#agentic-arrow)" />
                    <line x1="270" y1="226" x2="270" y2="248" stroke="#F47721" stroke-width="2" marker-end="url(#agentic-arrow)" />

                    {{-- Node 1: Business Data --}}
                    <rect x="12" y="28" width="136" height="68" rx="10" fill="#172B4D" stroke="#334155" stroke-width="1.5" />
                    <text x="26" y="54" fill="#FFB985" font-size="10.5" font-weight="700" letter-spacing="0.06em">SOURCE LAYER</text>
                    <text x="26" y="76" fill="#FFFFFF" font-size="14" font-weight="700">Business Data</text>

                    {{-- Node 2: Knowledge Retrieval --}}
                    <rect x="214" y="28" width="144" height="68" rx="10" fill="#172B4D" stroke="#F47721" stroke-width="1.5" />
                    <text x="228" y="54" fill="#FFB985" font-size="10.5" font-weight="700" letter-spacing="0.06em">RAG INDEX</text>
                    <text x="228" y="76" fill="#FFFFFF" font-size="13.5" font-weight="700">Knowledge Retrieval</text>

                    {{-- Node 3: LLM Reasoning --}}
                    <rect x="398" y="28" width="130" height="68" rx="10" fill="#172B4D" stroke="#334155" stroke-width="1.5" />
                    <text x="412" y="54" fill="#FFB985" font-size="10.5" font-weight="700" letter-spacing="0.06em">MODEL LAYER</text>
                    <text x="412" y="76" fill="#FFFFFF" font-size="13.5" font-weight="700">LLM Reasoning</text>

                    {{-- Node 4: AI Agents --}}
                    <rect x="150" y="172" width="240" height="54" rx="10" fill="#1E355E" stroke="#F47721" stroke-width="1.5" />
                    <text x="172" y="195" fill="#FFB985" font-size="10.5" font-weight="700" letter-spacing="0.06em">CONTROLLED WORKFLOWS &amp; TOOLS</text>
                    <text x="172" y="214" fill="#FFFFFF" font-size="14.5" font-weight="700">AI Agents &amp; Tool Execution</text>

                    {{-- Node 5: Business Applications --}}
                    <rect x="92" y="252" width="356" height="46" rx="10" fill="#FAF9F6" />
                    <text x="270" y="280" text-anchor="middle" fill="#172B4D" font-size="14" font-weight="800">Business Applications &amp; Enterprise Workflows</text>
                </svg>
                <p class="agentic-visual-caption">Conceptual engineering blueprint showing how private business sources, retrieval pipelines, LLM reasoning, and permissioned tools work together. Static architectural illustration only.</p>
            </aside>
        </div>
    </section>

    {{-- 3. Introduction — Beyond Traditional Chatbots --}}
    <section class="agentic-section agentic-surface-warm" id="beyond-chatbots" aria-labelledby="beyond-chatbots-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">BEYOND BASIC CHAT INTERFACES</p>
                <h2 id="beyond-chatbots-heading">Move Beyond Conversations. Build Intelligent Systems.</h2>
                <p>Standard question-and-answer widgets only respond to isolated prompts using static model weights. Production AI applications require structured retrieval, reliable API formatting, permission-aware workflows, and explicit software engineering around the model.</p>
            </div>

            <div class="agentic-evolution-grid">
                <article class="agentic-evo-card">
                    <span class="agentic-evo-kicker">Foundation Layer</span>
                    <h3>LLM-Powered Applications</h3>
                    <p>Applications that use large language models to understand, classify, summarize, extract, and transform unstructured text into structured software payloads.</p>
                    <div class="agentic-evo-note">Best when tasks depend on language reasoning over user-supplied text.</div>
                </article>

                <article class="agentic-evo-card is-highlighted">
                    <span class="agentic-evo-kicker">Knowledge Grounding</span>
                    <h3>Retrieval-Augmented Generation (RAG)</h3>
                    <p>Systems that retrieve relevant passages from business documents, product catalogs, and internal wikis before generating contextual, source-backed answers.</p>
                    <div class="agentic-evo-note">Best when accuracy depends on private, changing organizational knowledge.</div>
                </article>

                <article class="agentic-evo-card is-highlighted">
                    <span class="agentic-evo-kicker">Controlled Action</span>
                    <h3>Agentic AI Systems</h3>
                    <p>Applications that coordinate controlled agents, validated tools, and multi-step workflows to complete defined operational tasks with permissions and human oversight.</p>
                    <div class="agentic-evo-note">Best for multi-step workflows spanning knowledge lookup and software actions.</div>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. Core Services --}}
    <section class="agentic-section agentic-surface-white" id="core-services" aria-labelledby="core-services-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">CORE AI ENGINEERING CAPABILITIES</p>
                <h2 id="core-services-heading">Specialized engineering across retrieval, models, and workflow automation</h2>
                <p>We structure every AI build as reliable software first — pairing clean databases, backend APIs, and permission checks with modern model providers.</p>
            </div>

            <div class="agentic-pillars">
                <div class="agentic-pillar-row">
                    <div class="agentic-pillar-lead">
                        <span class="agentic-eyebrow">PILLAR 01 &bull; KNOWLEDGE SYSTEMS</span>
                        <h3>RAG Development Services</h3>
                        <p>Turn scattered PDFs, technical documentation, SOPs, and support records into searchable knowledge assistants. We design ingestion, chunking, metadata filtering, and retrieval scoring so models answer from verified company sources rather than guesswork.</p>
                        <div class="agentic-pillar-meta">Focus: Grounded responses, document indexing, and source citations.</div>
                    </div>
                    <ul class="agentic-pillar-list">
                        <li>Enterprise knowledge assistants</li>
                        <li>Document intelligence pipelines</li>
                        <li>Semantic vector search</li>
                        <li>Hybrid keyword + vector retrieval</li>
                        <li>Context-aware AI responses</li>
                        <li>Knowledge base integration</li>
                        <li>Source-grounded answer generation</li>
                    </ul>
                </div>

                <div class="agentic-pillar-row is-alt">
                    <div class="agentic-pillar-lead">
                        <span class="agentic-eyebrow">PILLAR 02 &bull; MODEL SOFTWARE</span>
                        <h3>LLM Application Development</h3>
                        <p>Build custom AI features directly into your SaaS product or internal platform. We implement clean provider abstractions, deterministic JSON schemas, streaming UX, and prompt evaluation harnesses so your software does not depend on brittle single-model prompts.</p>
                        <div class="agentic-pillar-meta">Focus: Reliable schemas, model routing, and predictable API latency.</div>
                    </div>
                    <ul class="agentic-pillar-list">
                        <li>Custom LLM-powered applications</li>
                        <li>OpenAI and multi-provider integration</li>
                        <li>Systematic prompt engineering</li>
                        <li>Structured JSON output generation</li>
                        <li>Validated function &amp; tool calling</li>
                        <li>Streaming response interfaces</li>
                        <li>Model routing &amp; prompt evaluation</li>
                    </ul>
                </div>

                <div class="agentic-pillar-row">
                    <div class="agentic-pillar-lead">
                        <span class="agentic-eyebrow">PILLAR 03 &bull; CONTROLLED WORKFLOWS</span>
                        <h3>Agentic AI Development</h3>
                        <p>Design multi-step agent workflows with clear scope boundaries. Rather than granting open-ended access, our architecture separates intent classification, retrieval, tool selection, execution limits, and human approval checkpoints for sensitive actions.</p>
                        <div class="agentic-pillar-meta">Focus: Permission boundaries, auditability, and step-capped reliability.</div>
                    </div>
                    <ul class="agentic-pillar-list">
                        <li>Explicit AI agent architecture</li>
                        <li>Coordinated multi-agent workflows</li>
                        <li>Task planning &amp; orchestration</li>
                        <li>Permissioned API &amp; tool integration</li>
                        <li>End-to-end workflow automation</li>
                        <li>Human-in-the-loop approval gates</li>
                        <li>Execution tracing &amp; monitoring</li>
                    </ul>
                </div>

                <div class="agentic-pillar-row is-alt">
                    <div class="agentic-pillar-lead">
                        <span class="agentic-eyebrow">PILLAR 04 &bull; OPERATIONAL IMPACT</span>
                        <h3>AI Business Automation</h3>
                        <p>Apply AI engineering where teams lose manual hours every day: triaging inbound enquiries, summarizing client documents, assisting sales research, and routing structured tickets into your existing <a href="{{ route('pages.show', 'apis-integrations') }}">CRM and ERP integrations</a>.</p>
                        <div class="agentic-pillar-meta">Focus: Measurable workflow throughput without replacing core human judgment.</div>
                    </div>
                    <ul class="agentic-pillar-list">
                        <li>Intelligent customer support triage</li>
                        <li>AI-powered sales assistance</li>
                        <li>Automated document processing</li>
                        <li>Cross-team business workflow automation</li>
                        <li>CRM &amp; enterprise system integration</li>
                        <li>Role-scoped internal knowledge assistants</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. How the Technologies Work Together (Conceptual Architecture) --}}
    <section class="agentic-section agentic-surface-navy" id="conceptual-architecture" aria-labelledby="architecture-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">CONCEPTUAL ARCHITECTURE</p>
                <h2 id="architecture-heading">How Business Data, RAG, LLMs &amp; Agents Work Together</h2>
                <p>Below is a conceptual 8-stage reference blueprint showing how enterprise AI applications process requests safely from raw documents to validated outputs.</p>
            </div>

            <div class="agentic-blueprint-frame">
                <div class="agentic-blueprint-notice">
                    <strong>CONCEPTUAL ARCHITECTURE BLUEPRINT &bull; ILLUSTRATIVE ONLY</strong>
                    <span>Represents an engineering pattern we design for client systems — not a live hosted demo on this page.</span>
                </div>

                <div class="agentic-stage-grid">
                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 1</span>
                        <h3>Business Data Sources</h3>
                        <p>PDFs, product catalogs, SOPs, support histories, and structured database records identified by access role.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 2</span>
                        <h3>Document Processing</h3>
                        <p>Text extraction, normalization, semantic chunking, metadata tagging, and embedding vector generation.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 3</span>
                        <h3>Knowledge Retrieval</h3>
                        <p>Semantic vector search paired with optional keyword matching and reranking to isolate high-relevance context.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 4</span>
                        <h3>LLM Reasoning</h3>
                        <p>Configured language models interpret user intent against retrieved passages and structured system instructions.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 5</span>
                        <h3>Agent Orchestration</h3>
                        <p>Central workflow controller coordinates multi-step plans, retries, step limits, and state across tasks.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 6</span>
                        <h3>Approved Tool Integrations</h3>
                        <p>Allowlisted REST APIs, database lookups, and human-approved CRM or ERP triggers execute safely.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 7</span>
                        <h3>Output Validation</h3>
                        <p>Schema verification, grounding checks, citation matching, and fallback messaging when data is missing.</p>
                    </article>

                    <article class="agentic-stage-card">
                        <span class="agentic-stage-label">Stage 8</span>
                        <h3>Business Applications</h3>
                        <p>Delivered to web portals, internal admin dashboards, customer widgets, or automated back-office pipelines.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. RAG vs LLM vs Agentic AI --}}
    <section class="agentic-section agentic-surface-warm" id="architecture-comparison" aria-labelledby="comparison-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head is-centered">
                <p class="agentic-eyebrow">ARCHITECTURE COMPARISON</p>
                <h2 id="comparison-heading">LLM vs RAG vs Agentic AI: Choosing the Right Architecture</h2>
                <p>Each layer solves a distinct engineering problem. Production platforms often combine them rather than treating one approach as a universal replacement for another.</p>
            </div>

            <div class="agentic-table-wrap">
                <table class="agentic-compare-table">
                    <thead>
                        <tr>
                            <th scope="col">Engineering Dimension</th>
                            <th scope="col">LLM Application</th>
                            <th scope="col">RAG System</th>
                            <th scope="col">Agentic AI System</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Core Definition</th>
                            <td>Understands and generates responses based on its model capabilities and supplied context.</td>
                            <td>Connects an LLM to external knowledge sources so answers can use retrieved information.</td>
                            <td>Coordinates reasoning, tools and multi-step workflows to pursue defined objectives within configured permissions.</td>
                        </tr>
                        <tr>
                            <th scope="row">Knowledge Source</th>
                            <td>Model training weights plus text directly included inside the active prompt.</td>
                            <td>External vector indexes, business documents, policies, and structured databases queried dynamically.</td>
                            <td>Combines RAG knowledge retrieval with live API state, tool responses, and session memory.</td>
                        </tr>
                        <tr>
                            <th scope="row">Actions &amp; Tools</th>
                            <td>Generates text, classifications, or structured JSON without taking external actions.</td>
                            <td>Retrieves passages and formats grounded, cited responses with minimal external side effects.</td>
                            <td>Executes multi-step tool calls (lookups, ticket drafts, calculations, CRM/ERP updates) within allowlists.</td>
                        </tr>
                        <tr>
                            <th scope="row">Governance Needs</th>
                            <td>Prompt validation, output schema enforcement, and token/cost limits.</td>
                            <td>Access-controlled retrieval indexes, document freshness pipelines, and citation verification.</td>
                            <td>Tool permission controls, step/timeout caps, audit logging, and human approval for consequential actions.</td>
                        </tr>
                        <tr>
                            <th scope="row">Typical Use Case</th>
                            <td>Content transformation, structured data extraction, and classification pipelines.</td>
                            <td>Enterprise policy Q&amp;A, technical documentation assistants, and product knowledge bases.</td>
                            <td>Cross-system operations, lead research workflows, guided support resolution, and automated triage.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 7. Industry Use Cases --}}
    <section class="agentic-section agentic-surface-white" id="use-cases" aria-labelledby="use-cases-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">PRACTICAL APPLICATIONS</p>
                <h2 id="use-cases-heading">Industry Use Cases We Engineer Around Real Workflows</h2>
                <p>Representative AI systems we design across commercial and operational sectors, scoped around clear permissions and verifiable business data.</p>
            </div>

            <div class="agentic-usecase-layout">
                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">E-Commerce &amp; Retail</span>
                    <h3>Product Knowledge Assistants</h3>
                    <p>Catalog-grounded assistants that help shoppers compare technical specifications, sizing, compatibility, and shipping policies.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Financial Services</span>
                    <h3>Internal Policy Assistants</h3>
                    <p>Role-scoped retrieval tools helping analysts locate compliance guidelines, underwriting rules, and fee schedules with source references.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Healthcare Administration</span>
                    <h3>Administrative Document Processing</h3>
                    <p>Structured extraction and routing workflows for non-clinical intake forms, scheduling policies, and vendor documentation.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Education &amp; EdTech</span>
                    <h3>Curriculum &amp; Study Discovery</h3>
                    <p>Knowledge retrieval over approved course materials, syllabi, and structured student guidance portals.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Travel &amp; Hospitality</span>
                    <h3>Customer Support Automation</h3>
                    <p>Guided itinerary lookup, cancellation-rule explanation, and structured support ticket handoffs connected to booking APIs.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Manufacturing</span>
                    <h3>Technical Support Assistants</h3>
                    <p>RAG indexing across equipment manuals, spare-part catalogs, and maintenance SOPs for field and service engineers.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Professional Services</span>
                    <h3>Enterprise Knowledge Discovery</h3>
                    <p>Fast search and synthesis across anonymized proposal libraries, onboarding playbooks, and project documentation.</p>
                </article>

                <article class="agentic-usecase-card">
                    <span class="agentic-usecase-sector">Software &amp; Digital Agencies</span>
                    <h3>Sales Research &amp; White-Label Builds</h3>
                    <p>Automated enquiry enrichment workflows and <a href="{{ route('agency-partners') }}">NDA-backed AI engineering</a> delivered for agency client roadmaps.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 8. Technology Stack --}}
    <section class="agentic-section agentic-surface-warm" id="tech-stack" aria-labelledby="tech-stack-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">ENGINEERING CAPABILITY STACK</p>
                <h2 id="tech-stack-heading">Proven Software &amp; AI Technologies We Deliver With</h2>
                <p>Shown as our engineering capability stack for building full-cycle AI systems — selected per project based on your existing infrastructure, hosting constraints, and long-term maintenance needs.</p>
            </div>

            <div class="agentic-stack-grid">
                <div class="agentic-stack-col">
                    <h3>Frontend</h3>
                    <div class="agentic-stack-tags">
                        <span>React</span>
                        <span>Next.js</span>
                        <span>TypeScript</span>
                    </div>
                </div>

                <div class="agentic-stack-col">
                    <h3>Backend</h3>
                    <div class="agentic-stack-tags">
                        <span>Node.js</span>
                        <span>Express.js</span>
                        <span>REST APIs</span>
                    </div>
                </div>

                <div class="agentic-stack-col">
                    <h3>AI Engineering</h3>
                    <div class="agentic-stack-tags">
                        <span>Python</span>
                        <span>FastAPI</span>
                        <span>LLM Integration</span>
                        <span>Embedding Models</span>
                        <span>Agent Frameworks</span>
                    </div>
                </div>

                <div class="agentic-stack-col">
                    <h3>Knowledge &amp; Retrieval</h3>
                    <div class="agentic-stack-tags">
                        <span>Vector Databases</span>
                        <span>Semantic Search</span>
                        <span>Hybrid Retrieval</span>
                        <span>Reranking</span>
                    </div>
                </div>

                <div class="agentic-stack-col">
                    <h3>Infrastructure</h3>
                    <div class="agentic-stack-tags">
                        <span>MySQL</span>
                        <span>Cloud Infrastructure</span>
                        <span>Docker</span>
                        <span>Secure API Integrations</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Security & Responsible AI --}}
    <section class="agentic-section agentic-surface-navy" id="security-governance" aria-labelledby="security-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">SECURITY &amp; RESPONSIBLE ENGINEERING</p>
                <h2 id="security-heading">Built with Explicit Boundaries, Privacy Controls &amp; Auditability</h2>
                <p>Enterprise AI depends on disciplined engineering guardrails around data access, tool execution, and validation rather than trusting unconstrained model outputs.</p>
            </div>

            <div class="agentic-security-grid">
                <article class="agentic-sec-item">
                    <h3>Data Privacy &amp; Key Isolation</h3>
                    <p>Provider credentials remain strictly server-side, and proprietary client documents are isolated from public training datasets under Mutual NDA.</p>
                </article>

                <article class="agentic-sec-item">
                    <h3>Document Access Control &amp; Tenant Isolation</h3>
                    <p>Retrieval queries filter vector namespaces and metadata by organization, department, and user role before context reaches any prompt.</p>
                </article>

                <article class="agentic-sec-item">
                    <h3>Prompt Injection Protection</h3>
                    <p>Input sanitization, strict separation between system instructions and untrusted retrieved text, and constrained schema parsing reduce injection risks.</p>
                </article>

                <article class="agentic-sec-item">
                    <h3>Tool Permission Management</h3>
                    <p>Agents only access explicitly allowlisted read or scoped write actions with parameter validation, timeout caps, and maximum step limits.</p>
                </article>

                <article class="agentic-sec-item">
                    <h3>Human Approval &amp; Audit Trails</h3>
                    <p>High-impact updates pause for explicit human review while tool invocations, retrieved source IDs, and prompt metadata are logged for traceability.</p>
                </article>

                <article class="agentic-sec-item">
                    <h3>Output Validation &amp; Evaluation</h3>
                    <p>Responses are verified against JSON schemas, grounding rules, and test evaluation suites so systems decline cleanly when supporting evidence is absent.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 10. Our AI Development Approach --}}
    <section class="agentic-section agentic-surface-white" id="development-process" aria-labelledby="approach-heading">
        <div class="agentic-shell">
            <div class="agentic-section-head">
                <p class="agentic-eyebrow">DELIVERY METHODOLOGY</p>
                <h2 id="approach-heading">Our 8-Stage AI Engineering Process</h2>
                <p>A structured path from workflow discovery and knowledge preparation through evaluation, production deployment, and ongoing tuning.</p>
            </div>

            <div class="agentic-process-track">
                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Discovery &rarr;</span>
                    <h3>Discovery &amp; Requirements</h3>
                    <p>Map business workflows, latency expectations, privacy constraints, and success criteria before choosing models.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Blueprint &rarr;</span>
                    <h3>AI Architecture Design</h3>
                    <p>Define LLM vs RAG vs agent boundaries, API contracts, permission rules, and fallback provider topology.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Grounding &rarr;</span>
                    <h3>Knowledge Engineering</h3>
                    <p>Build ingestion, document cleaning, chunk sizing, metadata schemas, and hybrid vector index pipelines.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Reasoning &rarr;</span>
                    <h3>Model Integration</h3>
                    <p>Connect model providers, structured output schemas, tool definitions, and streaming endpoints safely.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Software &rarr;</span>
                    <h3>Application Development</h3>
                    <p>Build the user interface, admin controls, session storage, and CRM/ERP integrations in clean code.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Verification &rarr;</span>
                    <h3>Testing &amp; Evaluation</h3>
                    <p>Test retrieval relevance, citation grounding, injection resilience, rate limits, and permission isolation.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Launch &rarr;</span>
                    <h3>Deployment</h3>
                    <p>Configure cloud or VPS services, HTTPS reverse proxies, environment secrets, monitoring, and backup routines.</p>
                </article>

                <article class="agentic-process-node">
                    <span class="agentic-process-arrow">Evolution</span>
                    <h3>Continuous Improvement</h3>
                    <p>Refine retrieval scoring, prompt evaluation sets, token efficiency, and new tool integrations post-launch.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 11. FAQ Section — SEO & AEO --}}
    <section class="agentic-section agentic-surface-warm" id="faq" aria-labelledby="faq-heading">
        <div class="agentic-shell">
            <div class="agentic-faq-grid">
                <div>
                    <div class="agentic-section-head" style="margin-bottom: 20px;">
                        <p class="agentic-eyebrow">FREQUENTLY ASKED QUESTIONS</p>
                        <h2 id="faq-heading">Practical Answers on Agentic AI, RAG &amp; LLM Builds</h2>
                        <p>Clear explanations covering architecture choices, private document security, CRM/ERP integration, and engineering stacks.</p>
                    </div>
                    <nav class="agentic-internal-links" aria-label="Related AI and engineering pages">
                        <a href="{{ route('services') }}">Explore All Engineering Services &rarr;</a>
                        <a href="{{ route('pages.show', 'ai-automation') }}">AI Development &amp; Business Automation &rarr;</a>
                        <a href="{{ route('pages.show', 'apis-integrations') }}">API &amp; Enterprise System Integration &rarr;</a>
                        <a href="{{ route('technologies') }}">Full Technology Stack Overview &rarr;</a>
                        <a href="{{ route('agency-partners') }}">White-Label Partnerships for Agencies &rarr;</a>
                    </nav>
                </div>

                <div class="agentic-faq-list">
                    @foreach ($faqItems as $item)
                        <details class="agentic-faq-item" @if ($loop->first) open @endif>
                            <summary>{{ $item['q'] }}</summary>
                            <p>{{ $item['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 12. Final CTA --}}
    <section class="agentic-cta-band" aria-labelledby="final-cta-heading">
        <div class="agentic-cta-inner">
            <div>
                <p class="agentic-eyebrow">START YOUR AI INITIATIVE</p>
                <h2 id="final-cta-heading">Ready to Build Your Next Intelligent AI Application?</h2>
                <p>Let's explore how RAG, LLMs and agentic AI can help transform your business processes and digital products.</p>
            </div>
            <div class="agentic-hero-actions">
                <a href="{{ route('quote') }}" class="button primary">Discuss Your AI Project <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('contact') }}" class="button premium-ghost">Contact RS Orange Tech</a>
            </div>
        </div>
    </section>
</div>
@endsection
