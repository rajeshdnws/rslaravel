<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase10InternationalSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_key_pages_have_unique_titles_and_descriptions_and_valid_hreflang(): void
    {
        $routes = [
            '/',
            '/services/',
            '/custom-software-development/',
            '/laravel-development/',
            '/ai-automation/',
            '/ecommerce-development/',
            '/magento-adobe-commerce-development/',
            '/white-label-development/',
            '/dedicated-developers/',
            '/agency-partners/',
            '/portfolio/',
            '/contact-us/',
            '/quote-requests/',
        ];

        $titles = [];
        $descriptions = [];

        foreach ($routes as $path) {
            $res = $this->get($path);
            $res->assertOk();
            $html = $res->getContent();

            preg_match('/<title>(.*?)<\/title>/si', $html, $titleMatch);
            preg_match('/<meta\s+name="description"\s+content="([^"]*)"/i', $html, $descMatch);

            $this->assertNotEmpty($titleMatch[1] ?? '', "Missing <title> on {$path}");
            $this->assertNotEmpty($descMatch[1] ?? '', "Missing meta description on {$path}");

            $this->assertNotContains($titleMatch[1], $titles, "Duplicate <title> on {$path}");
            $this->assertNotContains($descMatch[1], $descriptions, "Duplicate meta description on {$path}");

            $titles[] = $titleMatch[1];
            $descriptions[] = $descMatch[1];

            $res->assertSee('<link rel="canonical"', false);
            $res->assertSee('hreflang="en"', false);
            $res->assertSee('hreflang="x-default"', false);
            $res->assertSee('"@type": "Organization"', false);

            // Only the root brand homepage pairs with rsorangetech.in via en-in
            if ($path === '/') {
                $res->assertSee('hreflang="en-in" href="https://rsorangetech.in/"', false);
            } else {
                $res->assertDontSee('hreflang="en-in"', false);
            }

            // Ensure no misleading region country tags are emitted
            $res->assertDontSee('hreflang="en-us"', false);
            $res->assertDontSee('hreflang="en-gb"', false);
            $res->assertDontSee('hreflang="en-au"', false);

            // Verify exactly one <main> and one <h1> per public page
            $this->assertSame(1, preg_match_all('/<main\b/i', $html), "Expected single <main> on {$path}");
            $this->assertSame(1, preg_match_all('/<h1\b/i', $html), "Expected single <h1> on {$path}");
        }
    }

    public function test_structured_data_covers_service_article_professional_service_and_breadcrumbs(): void
    {
        $category = Category::create(['name' => 'Engineering', 'slug' => 'engineering']);
        $post = Post::create([
            'category_id' => $category->id,
            'title' => 'Scaling Multi-Tenant SaaS Backends in Laravel',
            'slug' => 'scaling-multi-tenant-saas-laravel',
            'excerpt' => 'Architectural patterns for B2B Laravel portals.',
            'content' => '<p>Tenant scoping and queue isolation best practices.</p>',
            'status' => 'published',
            'author' => 'RS Orange Tech Engineering',
            'published_at' => now(),
        ]);

        PortfolioProject::create([
            'title' => 'FortPilot Pro',
            'slug' => 'fortpilot-pro',
            'category' => 'AI-Powered Website Security',
            'image' => 'FortPilot.png',
            'excerpt' => 'Automated security inspection utility.',
            'description' => 'Security monitoring software.',
            'tech_stack' => 'Next.js, OpenAI, MySQL',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Page::create([
            'title' => 'About RS Orange Tech',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
            'excerpt' => 'International software engineering partner.',
            'content' => '<p>Engineering focus.</p>',
        ]);

        // Service schema
        $this->get('/laravel-development/')
            ->assertOk()
            ->assertSee('"@type": "Service"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);

        // Article schema & OG article metadata
        $this->get('/blog/' . $post->slug . '/')
            ->assertOk()
            ->assertSee('"@type": "Article"', false)
            ->assertSee('"@type": "BreadcrumbList"', false)
            ->assertSee('<meta property="og:type" content="article">', false);

        // Case study uses dynamic project OG sharing image + visible breadcrumb
        $this->get('/portfolio/fortpilot-pro/')
            ->assertOk()
            ->assertSee('FortPilot.png', false)
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);

        // About & Contact include ProfessionalService & BreadcrumbList
        $this->get('/about-us/')
            ->assertOk()
            ->assertSee('"@type": "ProfessionalService"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);

        $this->get('/contact-us/')
            ->assertOk()
            ->assertSee('"@type": "ProfessionalService"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);
    }

    public function test_auth_pages_emit_noindex_nofollow(): void
    {
        $this->get('/login')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/forgot-password')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_aeo_llms_endpoints_and_answer_engine_structured_data(): void
    {
        PortfolioProject::create([
            'title' => 'FortPilot Pro',
            'slug' => 'fortpilot-pro',
            'category' => 'AI-Powered Website Security',
            'image' => 'FortPilot.png',
            'excerpt' => 'Automated security inspection utility.',
            'description' => 'Security monitoring software.',
            'tech_stack' => 'Next.js, OpenAI, MySQL',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Page::create([
            'title' => 'About RS Orange Tech',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
        ]);

        // 1. /llms.txt & /llms-full.txt dynamic routes must not be shadowed by static files
        $this->assertFileDoesNotExist(public_path('llms.txt'));
        $this->assertFileDoesNotExist(public_path('llms-full.txt'));

        $llms = $this->get('/llms.txt');
        $llms->assertOk();
        $this->assertStringContainsString('text/plain', (string) $llms->headers->get('Content-Type'));
        $llms->assertSee('RS ORANGE TECH PRIVATE LIMITED');
        $llms->assertSee('U62012UP2025PTC222598');
        $llms->assertSee('/laravel-development');
        $llms->assertSee('/magento-adobe-commerce-development');
        $llms->assertSee('/portfolio/fortpilot-pro');
        $llms->assertDontSee('500+');
        $llms->assertDontSee('150+');

        $llmsFull = $this->get('/llms-full.txt');
        $llmsFull->assertOk();
        $this->assertStringContainsString('text/plain', (string) $llmsFull->headers->get('Content-Type'));
        $llmsFull->assertSee('Key Deliverables:');
        $llmsFull->assertSee('FAQs:');

        // 2. Homepage emits Organization knowsAbout, FAQPage, HowTo, SpeakableSpecification, and llms.txt discovery link
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('rel="alternate" type="text/plain"', false);
        $home->assertSee('/llms.txt', false);
        $home->assertSee('"knowsAbout":', false);
        $home->assertSee('"@type": "FAQPage"', false);
        $home->assertSee('"@type": "HowTo"', false);
        $home->assertSee('"@type": "SpeakableSpecification"', false);

        // 3. Agency, About, Service Detail, and Case Study emit AEO schemas
        $this->get('/agency-partners/')
            ->assertOk()
            ->assertSee('"@type": "FAQPage"', false)
            ->assertSee('"@type": "HowTo"', false);

        $this->get('/about-us/')
            ->assertOk()
            ->assertSee('"@type": "FAQPage"', false);

        $this->get('/laravel-development/')
            ->assertOk()
            ->assertSee('"@type": "SpeakableSpecification"', false);

        $this->get('/portfolio/fortpilot-pro/')
            ->assertOk()
            ->assertSee('"@type": "CreativeWork"', false);

        // 4. robots.txt allows major answer/search crawlers and advertises llms.txt
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('User-agent: OAI-SearchBot', $robots);
        $this->assertStringContainsString('User-agent: PerplexityBot', $robots);
        $this->assertStringContainsString('llms.txt', $robots);
    }
}
