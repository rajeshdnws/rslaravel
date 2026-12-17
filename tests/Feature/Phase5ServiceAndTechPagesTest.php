<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase5ServiceAndTechPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_detail_page_renders_breadcrumbs_crosslinks_and_case_studies(): void
    {
        $laravel = Page::create([
            'title' => 'Laravel & Custom Web Application Development',
            'slug' => '/laravel-development/',
            'template' => 'services',
            'status' => 'published',
            'excerpt' => 'Enterprise Laravel applications for global teams.',
            'content' => '<p>Custom SaaS, portals, and API engineering.</p>',
        ]);

        Page::create([
            'title' => 'Backend Development & Frameworks',
            'slug' => '/backend-frameworks/',
            'template' => 'technology',
            'status' => 'published',
            'excerpt' => 'Laravel, PHP 8.3, Node.js, and Python microservices.',
        ]);

        PortfolioProject::create([
            'title' => 'WaBizFlow SaaS',
            'slug' => 'wabizflow-saas',
            'category' => 'SaaS Platform',
            'image' => 'wabizflow.png',
            'excerpt' => 'Automated Laravel SaaS CRM platform.',
            'description' => 'Full Laravel architecture.',
            'tech_stack' => 'Laravel, Stripe',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->get('/laravel-development/');
        $response->assertOk();

        $response->assertSee('BreadcrumbList');
        $response->assertSee($laravel->title);
        $response->assertSee('Mutual NDA &amp; 100% IP', false);
        $response->assertSee('Backend Development &amp; Frameworks', false);
        $response->assertSee('WaBizFlow SaaS');
    }

    public function test_technology_detail_page_renders_breadcrumbs_and_dark_crosslinks(): void
    {
        Page::create([
            'title' => 'AI & Machine Learning Development Services',
            'slug' => '/ai-machine-learning/',
            'template' => 'technology',
            'status' => 'published',
            'excerpt' => 'OpenAI, Claude, and LangChain workflow automation.',
            'content' => '<p>Production LLM orchestration and RAG pipelines.</p>',
        ]);

        Page::create([
            'title' => 'AI Development & Business Automation',
            'slug' => '/ai-automation/',
            'template' => 'services',
            'status' => 'published',
            'excerpt' => 'Custom AI workflows for growing businesses.',
        ]);

        $response = $this->get('/ai-machine-learning/');
        $response->assertOk();

        $response->assertSee('BreadcrumbList');
        $response->assertSee('cap-dark');
        $response->assertSee('AI Development &amp; Business Automation', false);
        $response->assertSee('US EST');
    }

    public function test_about_page_renders_international_region_coverage_cards(): void
    {
        Page::create([
            'title' => 'About RS Orange Tech',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
            'excerpt' => 'International software engineering partner.',
            'content' => '<p>Founded to build dependable business systems.</p>',
        ]);

        $response = $this->get('/about-us/');
        $response->assertOk();

        $response->assertSee('North America');
        $response->assertSee('United Kingdom &amp; EU', false);
        $response->assertSee('Middle East');
        $response->assertSee('Founded to build dependable business systems.');
    }

    public function test_migration_updates_laravel_development_title_cleanly(): void
    {
        Page::create([
            'title' => 'Web Development Services for Modern Businesses',
            'slug' => '/laravel-development/',
            'template' => 'services',
            'status' => 'published',
        ]);

        $migration = require database_path('migrations/2026_12_17_000002_align_service_and_tech_page_titles.php');
        $migration->up();

        $this->assertSame(
            'Laravel & Custom Web Application Development',
            DB::table('pages')->where('slug', '/laravel-development/')->value('title')
        );
    }

    public function test_all_13_priority_international_service_pages_render_complete_structure(): void
    {
        $prioritySlugs = [
            '/custom-software-development/',
            '/ai-automation/',
            '/laravel-development/',
            '/php-development/',
            '/nodejs-development/',
            '/react-nextjs-development/',
            '/magento-adobe-commerce-development/',
            '/ecommerce-development/',
            '/apis-integrations/',
            '/mobile-app-development/',
            '/website-maintenance/',
            '/white-label-development/',
            '/dedicated-developers/',
        ];

        $headlines = [];

        foreach ($prioritySlugs as $slug) {
            $slugKey = trim($slug, '/');
            $blueprint = config("service_pages.pages.{$slugKey}");
            $this->assertIsArray($blueprint, "Missing blueprint for {$slug}");

            $response = $this->get($slug);
            $response->assertOk();

            // Service-specific headline & uniqueness (never thin duplicated SEO copy)
            $response->assertSee($blueprint['headline']);
            $this->assertNotContains($blueprint['headline'], $headlines, "Duplicate headline detected on {$slug}");
            $headlines[] = $blueprint['headline'];

            // Required structural sections across every priority service page
            $response->assertSee('BUSINESS CHALLENGES WE SOLVE');
            $response->assertSee($blueprint['challenges'][0]['title']);
            $response->assertSee('OUR ENGINEERING APPROACH');
            $response->assertSee($blueprint['approach'][0]['title']);
            $response->assertSee('SOLUTIONS &amp; DELIVERABLES', false);
            $response->assertSee($blueprint['deliverables'][0]);
            $response->assertSee('RELEVANT TECHNOLOGIES');
            $response->assertSee($blueprint['technologies'][0]);
            $response->assertSee('SUITABLE PROJECT EXAMPLES');
            $response->assertSee('ENGAGEMENT MODELS');
            $response->assertSee($blueprint['engagement_models'][0]['name']);
            $response->assertSee('FREQUENTLY ASKED QUESTIONS');
            $response->assertSee($blueprint['faqs'][0]['q']);
            $response->assertSee('FAQPage');
            $response->assertSee($blueprint['cta']['heading']);
            $response->assertSee($blueprint['cta']['primary_label']);
        }
    }

    public function test_services_index_lists_all_priority_services_and_adobe_commerce_redirects(): void
    {
        $response = $this->get('/services/');
        $response->assertOk();

        $response->assertSee('Custom Software Development');
        $response->assertSee('PHP Development Services');
        $response->assertSee('Node.js Development Services');
        $response->assertSee('React &amp; Next.js Development Services', false);
        $response->assertSee('Magento / Adobe Commerce Development');
        $response->assertSee('White-Label Development Services');
        $response->assertSee('Dedicated Developer &amp; Engineering Team Services', false);

        $this->get('/adobe-commerce-development/')
            ->assertStatus(301)
            ->assertRedirect('/magento-adobe-commerce-development/');
    }
}
