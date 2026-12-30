<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3GlobalArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_topbar_navigation_and_footer_remove_dead_placeholders(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        // International positioning & hreflang tags
        $response->assertSee('rel="alternate" hreflang="en"', false);
        $response->assertSee('rel="alternate" hreflang="x-default"', false);
        $response->assertSee('US • UK • CA • AU • UAE • Europe');

        // Zero dead "#" social placeholders or literal "Location" placeholder
        $response->assertDontSee('<span>Location</span>', false);
        $response->assertDontSee('<a href="#">f</a>', false);
        $response->assertDontSee('<a href="#">x</a>', false);
        $response->assertDontSee('<a href="#">ig</a>', false);

        // Verified LinkedIn, primary/secondary nav CTAs, agency route, and footer international signals
        $response->assertSee('https://www.linkedin.com/company/rsorangetech', false);
        $response->assertSee('Become a Partner');
        $response->assertSee('Submit a Project');
        $response->assertSee(route('agency-partners'));
        $response->assertSee('NDA &amp; 100% IP Ownership', false);
        $response->assertSee('name="my_custom_country_verify"', false);
        $response->assertSee('Employee Login');

        // Clean B2B navigation labels & secondary Products/Plugins placement
        $response->assertSee('Services');
        $response->assertSee('Industries');
        $response->assertDontSee('Industries / Solutions');
        $response->assertSee('Agency Partnership');
        $response->assertSee('About Us');
        $response->assertSee('Contact');
        $response->assertSee('Selected Work');
        $response->assertSee('Insights');
        $response->assertSee('class="top-dropdown"', false);
        $response->assertSee('Products &amp; Plugins', false);
        $response->assertSee('skip-to-content');

        // Existing product & plugin URLs remain live
        Page::create([
            'title' => 'Plugins',
            'slug' => '/plugins/',
            'template' => 'plugins',
            'status' => 'published',
        ]);

        $this->get('/products/rs-inventory-solo')->assertOk();
        $this->get('/products/rs-inventory-lan')->assertOk();
        $this->get('/products/rs-inventory-business')->assertOk();
        $this->get('/plugins/')->assertOk();
    }

    public function test_our_technologies_and_site_config_use_curated_enterprise_stack(): void
    {
        $technologies = config('site.technologies');
        $this->assertContains('Laravel', $technologies);
        $this->assertContains('Multi-Tenant SaaS Architecture', $technologies);
        $this->assertNotContains('NFT Development', $technologies);
        $this->assertNotContains('Godot', $technologies);

        Page::create([
            'title' => 'Backend Frameworks',
            'slug' => '/backend-frameworks/',
            'template' => 'technology',
            'status' => 'published',
            'excerpt' => 'Laravel, Node.js, and Python microservices for international products.',
        ]);

        $response = $this->get('/our-technologies/');
        $response->assertOk();
        $response->assertSee('Backend Frameworks');
        $response->assertSee('US • UK • CA • AU • UAE • Europe');
    }
}
