<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgenticAiServicePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_agentic_ai_development_page_renders_seo_sections_illustrative_diagrams_and_faqs(): void
    {
        $response = $this->get('/services/agentic-ai-development');
        $response->assertOk();

        $html = $response->getContent();

        // SEO & Canonical metadata
        $response->assertSee('<title>Agentic AI Development, RAG &amp; LLM Solutions | RS Orange Tech</title>', false);
        $response->assertSee('Build custom AI agents, RAG-powered knowledge assistants and LLM applications with RS Orange Tech. Explore intelligent automation and enterprise AI engineering.');
        $response->assertSee('<link rel="canonical" href="' . route('services.agentic-ai') . '">', false);
        $response->assertSee('BreadcrumbList');
        $response->assertSee('"@type": "Service"', false);
        $response->assertSee('FAQPage');

        // Sole H1 & Core Hero
        $this->assertSame(1, substr_count($html, '<h1'));
        $response->assertSee('Build Intelligent AI Systems That Think, Retrieve, Reason &amp; Act.', false);
        $response->assertSee('AGENTIC AI · RAG · LLM ENGINEERING');
        $response->assertSee('Discuss Your AI Project');
        $response->assertSee('Explore Our Capabilities');
        $response->assertSee('Illustrative Diagram');
        $response->assertSee('Static architectural illustration only.');

        // Required Editorial Sections
        $response->assertSee('Move Beyond Conversations. Build Intelligent Systems.');
        $response->assertSee('RAG Development Services');
        $response->assertSee('LLM Application Development');
        $response->assertSee('Agentic AI Development');
        $response->assertSee('AI Business Automation');
        $response->assertSee('CONCEPTUAL ARCHITECTURE BLUEPRINT');
        $response->assertSee('LLM vs RAG vs Agentic AI: Choosing the Right Architecture');
        $response->assertSee('Industry Use Cases We Engineer Around Real Workflows');
        $response->assertSee('Proven Software &amp; AI Technologies We Deliver With', false);
        $response->assertSee('Built with Explicit Boundaries, Privacy Controls &amp; Auditability', false);
        $response->assertSee('Our 8-Stage AI Engineering Process');

        // All 10 SEO & AEO FAQ Questions
        $faqs = [
            'What is Agentic AI development?',
            'What is Retrieval-Augmented Generation (RAG)?',
            'What is the difference between RAG and an LLM?',
            'How do AI agents work?',
            'Can RAG connect to existing business documents?',
            'Can AI agents integrate with CRM and ERP systems?',
            'Can you build custom LLM applications?',
            'Can AI solutions use private business knowledge?',
            'Do you develop AI applications using Python and Node.js?',
            'How long does custom AI application development take?',
        ];

        foreach ($faqs as $question) {
            $response->assertSee($question);
        }

        // Working existing routes & Final CTA
        $response->assertSee('Ready to Build Your Next Intelligent AI Application?');
        $response->assertSee(route('quote'));
        $response->assertSee(route('contact'));
        $response->assertSee(route('services'));
        $response->assertSee(route('technologies'));
        $response->assertSee(route('agency-partners'));
        $response->assertSee('Contact RS Orange Tech');
    }

    public function test_website_navigation_services_sitemap_and_llms_link_to_agentic_ai_page(): void
    {
        $url = route('services.agentic-ai');

        $this->get('/')->assertOk()->assertSee($url);
        $this->get('/services/')->assertOk()->assertSee($url)->assertSee('Agentic AI Development, RAG &amp; LLM Solutions', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee($url);
        $this->get('/llms.txt')->assertOk()->assertSee($url);
    }
}
