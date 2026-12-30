<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Lead;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\User;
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
            '/agency-partnership-program',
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

        // Article / BlogPosting schema & OG article metadata
        $this->get('/blog/' . $post->slug . '/')
            ->assertOk()
            ->assertSee('Article', false)
            ->assertSee('BlogPosting', false)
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
        $this->get('/agency-partnership-program')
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
        $this->assertStringContainsString('Disallow: /public/', $robots);
    }

    public function test_phase1_technical_seo_canonicals_sitemap_home_option_b_and_optimized_assets(): void
    {
        Page::create([
            'title' => 'Home',
            'slug' => '/home/',
            'template' => 'home-landing',
            'status' => 'published',
        ]);

        Page::create([
            'title' => 'VidyaPilot Dashboard',
            'slug' => '/vidyapilot-dashboard/',
            'template' => 'portfolio-detail',
            'status' => 'published',
        ]);

        PortfolioProject::create([
            'title' => 'WaBizFlow',
            'slug' => 'wabizflow',
            'category' => 'SaaS Platform',
            'image' => 'wabizflow.png',
            'excerpt' => 'WhatsApp automation SaaS.',
            'description' => 'Multi-tenant CRM.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        // 1. Homepage SEO Title, Description, H1, Tagline & Canonical
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('<title>RS Orange Tech | Software Development &amp; Agency Partnership Company</title>', false);
        $home->assertSee('Partner with RS Orange Tech for web development, eCommerce, CRM, ERP, custom software and AI solutions. We collaborate with agencies and business partners worldwide.');
        $home->assertSee("Have Development Projects? Let&rsquo;s Build a Long-Term Business Partnership.", false);
        $home->assertSee('Technology Services That Move Your Business Forward');
        $home->assertSee('#professional-service', false);

        // 2. Option B for /home: accessible (200), noindex, canonical to root, single robots tag, no vanity stats
        $homeAlt = $this->get('/home');
        $homeAlt->assertOk();
        $homeAltHtml = $homeAlt->getContent();
        $homeAlt->assertSee('<meta name="robots" content="noindex, follow">', false);
        $homeAlt->assertSee('<link rel="canonical" href="' . route('home') . '">', false);
        $homeAlt->assertDontSee('500+');
        $homeAlt->assertDontSee('200+');
        $this->assertSame(1, preg_match_all('/<meta\s+name="robots"/i', $homeAltHtml));

        // 3. WordPress archive is noindex
        $this->get('/wordpress-content')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);

        // 4. Legacy broken portfolio URL redirects cleanly
        $this->get('/portfolio/vidyapilot-dashboard')->assertStatus(301)->assertRedirect('/portfolio/vidyapilot');
        $this->get('/vidyapilot-dashboard')->assertStatus(301)->assertRedirect('/portfolio/vidyapilot');

        // 5. Sitemap contains canonical non-trailing-slash URLs, PortfolioProject & blueprint services, excludes /home & 404 orphan
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemapXml = $sitemap->getContent();
        $sitemap->assertSee('/services/agentic-ai-development</loc>', false);
        $sitemap->assertSee('/custom-software-development</loc>', false);
        $sitemap->assertSee('/portfolio/wabizflow</loc>', false);
        $sitemap->assertDontSee('/home');
        $sitemap->assertDontSee('/vidyapilot-dashboard');
        $this->assertDoesNotMatchRegularExpression('/<loc>https?:\/\/[^<]+[^\/<]\/<\/loc>/', str_replace(route('home') . '</loc>', '', $sitemapXml));

        // 6. Optimized WebP logo, OG image, and dashboard variants exist under size budget
        foreach (['rslogo-nav.webp', 'site-assets/og-rsorangetech.webp', 'site-assets/rs-inventory-solo-dashboard.webp', 'site-assets/rs-inventory-lan-dashboard.webp', 'site-assets/rs-inventory-business-dashboard.webp'] as $asset) {
            $path = public_path($asset);
            $this->assertFileExists($path);
            $this->assertLessThan(120 * 1024, filesize($path), "Expected {$asset} under 120KB");
        }
    }

    public function test_phase2_international_aeo_homepage_service_sections_faq_kb_and_schemas(): void
    {
        $category = Category::create(['name' => 'Engineering', 'slug' => 'engineering']);
        $post = Post::create([
            'category_id' => $category->id,
            'title' => 'What Is RAG and How Does It Work',
            'slug' => 'what-is-rag-and-how-does-it-work',
            'excerpt' => 'Practical enterprise architecture guide to RAG.',
            'content' => '<p>Retrieval-Augmented Generation connects LLMs to private business records.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Page::create([
            'title' => 'About RS ORANGETECH',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
        ]);

        // 1. Homepage 12-question AEO profile
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('About RS ORANGETECH – Software Development Company');
        $home->assertSee('What is RS ORANGETECH?');
        $home->assertSee('Does RS ORANGETECH develop CRM and ERP software?');
        $home->assertSee('What information is required to receive a project quotation?');
        $home->assertSee(route('faq'));

        // 2. Dedicated /faq International FAQ Knowledge Base + schema + sitemap + llms.txt
        $faq = $this->get('/faq');
        $faq->assertOk();
        $faq->assertSee('Custom Software Development');
        $faq->assertSee('Laravel Development');
        $faq->assertSee('Magento Development');
        $faq->assertSee('AI and RAG Development');
        $faq->assertSee('White-Label Development');
        $faq->assertSee('International Project Engagement');
        $faq->assertSee('What is Retrieval-Augmented Generation?');
        $faq->assertSee('Does RS ORANGETECH provide Magento 2 development?');
        $faq->assertSee('"@type": "FAQPage"', false);
        $faq->assertSee('Discuss Your Project With Our Development Team');

        $this->get('/sitemap.xml')->assertOk()->assertSee(route('faq') . '</loc>', false);
        $this->get('/llms.txt')->assertOk()->assertSee(route('faq'));

        // 3. Priority service pages include Section 5 A-H AEO blocks
        $service = $this->get('/custom-software-development');
        $service->assertOk();
        $service->assertSee('DIRECT SERVICE DEFINITION');
        $service->assertSee('WHO NEEDS THIS SERVICE');
        $service->assertSee('DEVELOPMENT PROCESS');
        $service->assertSee('PROJECT ENGAGEMENT &amp; QUOTATION', false);
        $service->assertSee('DISCUSS YOUR PROJECT WITH OUR DEVELOPMENT TEAM');

        // 4. Entity schemas: AboutPage, ContactPage, BlogPosting, and conversion guidance
        $this->get('/about-us')->assertOk()->assertSee('"@type": "AboutPage"', false);
        $this->get('/contact-us')->assertOk()->assertSee('"@type": "ContactPage"', false);
        $this->get('/blog/' . $post->slug)->assertOk()->assertSee('BlogPosting', false);
        $this->get('/quote-requests')->assertOk()->assertSee('What happens after you submit:')->assertSee('WhatsApp Engineering Desk');

        // 5. robots.txt separates Search Citation crawlers vs Training crawlers
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Search Engines, Answer Engines & Citation Discovery', $robots);
        $this->assertStringContainsString('AI Model Training Crawlers', $robots);
    }

    public function test_phase3_growth_crm_erp_industries_redirects_and_admin_growth_analytics(): void
    {
        // 1. Combined CRM & ERP service landing page + 301 consolidation redirects
        $this->get('/crm-erp-development')
            ->assertOk()
            ->assertSee('Custom CRM &amp; ERP Software Development Services', false)
            ->assertSee('"@type": "Service"', false)
            ->assertSee('"@type": "FAQPage"', false);

        $this->get('/crm-development')->assertRedirect('/crm-erp-development')->assertStatus(301);
        $this->get('/erp-development')->assertRedirect('/crm-erp-development')->assertStatus(301);
        $this->get('/public')->assertRedirect('/')->assertStatus(301);
        $this->get('/public/')->assertRedirect('/')->assertStatus(301);
        $this->get('/public/?')->assertRedirect('/')->assertStatus(301);
        $this->get('/public/index.php')->assertRedirect('/')->assertStatus(301);

        // 2. Vertical industry pages
        $this->get('/industries/ecommerce-software-development')
            ->assertOk()
            ->assertSee('eCommerce Software &amp; Storefront Engineering', false)
            ->assertSee('"@type": "Service"', false)
            ->assertSee('"@type": "FAQPage"', false);

        $this->get('/industries/education-software-development')
            ->assertOk()
            ->assertSee('Education &amp; EdTech Software Development', false)
            ->assertSee('VidyaPilot');

        // 3. Sitemap, llms.txt & conversion dataLayer hooks
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/crm-erp-development</loc>', false)
            ->assertSee('/industries/ecommerce-software-development</loc>', false)
            ->assertSee('/industries/education-software-development</loc>', false);

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('## Industry Solutions')
            ->assertSee('/industries/ecommerce-software-development')
            ->assertSee('/crm-erp-development');

        $this->get('/')
            ->assertOk()
            ->assertSee("'whatsapp_click'", false)
            ->assertSee("'email_click'", false)
            ->assertSee("'phone_click'", false);

        // 4. Admin Organic Growth Analytics route security & lead attribution aggregates
        $this->get('/admin/growth-analytics')->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create([
            'role' => 'editor',
            'status' => 'active',
        ]);
        $this->actingAs($nonAdmin)
            ->get('/admin/growth-analytics')
            ->assertRedirect(route('admin.login'));

        Lead::create([
            'type' => 'quote',
            'name' => 'US Founder',
            'email' => 'founder@example-us.com',
            'company' => 'Acme Logistics LLC',
            'country' => 'United States',
            'subject_or_service' => 'Custom CRM & ERP Development',
            'budget' => '$15,000 - $35,000',
            'message' => 'Need a multi-role inventory and billing ERP portal.',
            'reference_page' => '/crm-erp-development',
            'lead_source' => 'google_organic',
            'status' => 'qualified',
        ]);
        Lead::create([
            'type' => 'contact',
            'name' => 'UK Operations',
            'email' => 'ops@example-uk.co.uk',
            'company' => 'BritRetail Ltd',
            'country' => 'United Kingdom',
            'subject_or_service' => 'Magento / Adobe Commerce Development',
            'budget' => '$10,000 - $25,000',
            'message' => 'Looking for Magento 2 upgrade and B2B pricing modules.',
            'reference_page' => '/industries/ecommerce-software-development',
            'lead_source' => 'website',
            'status' => 'new',
        ]);

        $admin = User::factory()->create([
            'role' => 'administrator',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/admin/growth-analytics?period=30')
            ->assertOk()
            ->assertSee('Organic Growth &amp; Lead Analytics', false)
            ->assertSee('United States')
            ->assertSee('/crm-erp-development')
            ->assertSee('Acme Logistics LLC')
            ->assertSee('Organic &amp; AI Search', false);
    }

    public function test_global_settings_cin_and_gstin_dynamically_update_frontend(): void
    {
        Page::create([
            'title' => 'About Us',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
            'excerpt' => 'About RS Orange Tech',
            'content' => '<p>Engineering team</p>',
        ]);

        // Pre-warm cache before update to verify instant invalidation on save
        $this->get('/')->assertOk()->assertSee('U62012UP2025PTC222598');

        // Unauthenticated users cannot update global settings
        $this->put('/admin/settings/company-identity', [
            'company_cin' => 'U99999UP2026PTC000111',
            'company_gstin' => '09AABCR1234A1Z5',
        ])->assertRedirect(route('admin.login'));

        $admin = User::factory()->create([
            'role' => 'administrator',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Global Company, CIN &amp; GSTIN Settings', false)
            ->assertSee('name="company_cin"', false)
            ->assertSee('name="company_gstin"', false);

        $this->actingAs($admin)
            ->put('/admin/settings/company-identity', [
                'site_name' => 'RS ORANGE TECH PRIVATE LIMITED',
                'company_cin' => 'u62012up2025ptc998877',
                'company_gstin' => '09aabcr1234a1z5',
                'company_pan' => 'aabcr1234a',
                'contact_email' => 'info@rsorangetech.com',
                'phone' => '+91 73035 36474',
                'office_address' => 'B 120, Harsh Vihar, Noida Extension, UP 201009',
            ])
            ->assertRedirect(route('admin.settings'));

        // Normalized uppercase CIN & GSTIN reflect immediately on homepage, about, and contact
        $this->get('/')
            ->assertOk()
            ->assertSee('footer-reg-ids', false)
            ->assertSee('<strong>CIN:</strong> U62012UP2025PTC998877', false)
            ->assertSee('<strong>GSTIN:</strong> 09AABCR1234A1Z5', false)
            ->assertSee('CIN: U62012UP2025PTC998877')
            ->assertSee('GSTIN: 09AABCR1234A1Z5')
            ->assertSee('"taxID": "09AABCR1234A1Z5"', false);

        $this->get('/about-us')
            ->assertOk()
            ->assertSee('U62012UP2025PTC998877')
            ->assertSee('09AABCR1234A1Z5');

        $this->get('/contact-us')
            ->assertOk()
            ->assertSee('U62012UP2025PTC998877')
            ->assertSee('09AABCR1234A1Z5');

        // Invoice create screen also displays Company CIN & GSTIN alongside Customer GST Number (GSTIN)
        $this->actingAs($admin)
            ->get('/admin/invoices/create')
            ->assertOk()
            ->assertSee('Customer GST Number (GSTIN)')
            ->assertSee('Company GSTIN:')
            ->assertSee('09AABCR1234A1Z5')
            ->assertSee('U62012UP2025PTC998877');

        // Clearing GSTIN hides it immediately from frontend without errors
        $this->actingAs($admin)
            ->put('/admin/settings/company-identity', [
                'site_name' => 'RS ORANGE TECH PRIVATE LIMITED',
                'company_cin' => 'U62012UP2025PTC222598',
                'company_gstin' => '',
                'contact_email' => 'info@rsorangetech.com',
                'phone' => '+91 73035 36474',
                'office_address' => 'B 120, Harsh Vihar, Noida Extension, UP 201009',
            ])
            ->assertRedirect(route('admin.settings'));

        $this->get('/')
            ->assertOk()
            ->assertSee('CIN: U62012UP2025PTC222598')
            ->assertDontSee('GSTIN: 09AABCR1234A1Z5')
            ->assertDontSee('"taxID"', false);
    }
}
