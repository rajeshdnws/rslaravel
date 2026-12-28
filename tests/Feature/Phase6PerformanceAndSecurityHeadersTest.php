<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6PerformanceAndSecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_responses_include_security_headers(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_portfolio_renders_webp_picture_sources_and_lazy_loading(): void
    {
        PortfolioProject::create([
            'title' => 'WaBizFlow WebP Test',
            'slug' => 'wabizflow-webp-test',
            'category' => 'SaaS Platform',
            'image' => 'wabizflow.png',
            'excerpt' => 'Optimized media delivery test.',
            'description' => 'Optimized media delivery test.',
            'tech_stack' => 'Laravel, WebP',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->get('/portfolio/');
        $response->assertOk();

        $response->assertSee('<picture>', false);
        $response->assertSee('wabizflow.webp" type="image/webp"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('decoding="async"', false);
    }

    public function test_portfolio_detail_sanitizes_overview_html_and_serves_webp(): void
    {
        $project = PortfolioProject::create([
            'title' => 'Sanitized Case Study',
            'slug' => 'sanitized-case-study',
            'category' => 'Web Development',
            'image' => 'design.png',
            'excerpt' => 'Safe case study.',
            'description' => 'Safe case study.',
            'tech_stack' => 'Laravel',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Page::where('slug', '/sanitized-case-study/')->update([
            'content' => '<p>Architecture summary.</p><iframe src="https://evil.test"></iframe><img src="x" onerror="alert(1)">',
        ]);

        $response = $this->get('/portfolio/' . $project->slug . '/');
        $response->assertOk();

        $response->assertSee('design.webp" type="image/webp"', false);
        $response->assertDontSee('<iframe', false);
        $response->assertDontSee('onerror=', false);
    }

    public function test_optimized_webp_files_exist_and_are_under_250kb(): void
    {
        foreach (['rs_gallery.webp', 'popular-holidays.webp', 'prime-breaks.webp', 'design.webp', 'about-2.webp'] as $file) {
            $path = public_path('site-assets/' . $file);
            $this->assertFileExists($path);
            $this->assertLessThan(250 * 1024, filesize($path), "Expected {$file} to be under 250KB");
        }
    }

    public function test_minified_production_css_assets_browser_caching_and_accessible_nav(): void
    {
        $this->assertFileExists(public_path('css/site.min.css'));
        $this->assertFileExists(public_path('css/landing-page.min.css'));
        $this->assertLessThan(filesize(public_path('css/site.css')), filesize(public_path('css/site.min.css')));

        $siteMin = file_get_contents(public_path('css/site.min.css'));
        $this->assertStringContainsString(':focus-visible', $siteMin);
        $this->assertStringContainsString('justify-content:flex-start', $siteMin);
        $this->assertStringContainsString('max-height:calc(100dvh - 82px)', $siteMin);
        $this->assertStringContainsString('.nav-dropdown.is-open .dropdown-menu', $siteMin);
        $this->assertStringContainsString('max-height:680px', $siteMin);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('css/site.min.css?v=', false);
        $home->assertSee('aria-controls="site-navlinks"', false);
        $home->assertSee('aria-haspopup="true"', false);
        $home->assertSee('nav-mobile-divider', false);
        $home->assertSee('nav-mobile-close', false);
        $home->assertSee('site-nav-backdrop', false);
        $home->assertSee('closeMobileDropdowns', false);

        $lp = $this->get('/web-software-development');
        $lp->assertOk();
        $lp->assertSee('css/landing-page.min.css?v=', false);

        $htaccess = file_get_contents(public_path('.htaccess'));
        $this->assertStringContainsString('mod_expires.c', $htaccess);
        $this->assertStringContainsString('Cache-Control "public, max-age=2592000"', $htaccess);
    }
}
