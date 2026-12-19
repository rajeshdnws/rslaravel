<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Page;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4ConversionPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_international_positioning_pillars_and_no_invented_stats(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        // 1. Premium Hero
        $response->assertSee('Technology That Moves Your Business Forward');
        $response->assertSee('Custom Software Development &amp; AI Solutions for Businesses Worldwide', false);
        $response->assertSee('From custom software, Laravel, and Adobe Commerce / Magento platforms to AI automation and RAG systems, we engineer reliable digital products built around real business requirements.');
        $response->assertSee('Discuss Your Project');
        $response->assertSee('Explore Our Work');
        $response->assertSee('hero-arch-board');
        $response->assertSee('RS Engineering Core');

        // 2. Trust & Engineering Capabilities (no unsupported stats)
        $response->assertSee('Full-Stack');
        $response->assertSee('Mutual NDA');
        $response->assertSee('Global Sync');
        $response->assertDontSee('500+ Projects Delivered');
        $response->assertDontSee('200+ Clients Worldwide');
        $response->assertDontSee('9+ Years Industry Exp.');

        // 3. Core Engineering Capabilities
        $response->assertSee('Technology Services That Move Your Business Forward.');
        $response->assertSee('Custom Software Development');
        $response->assertSee('Web Application Engineering');
        $response->assertSee('AI Development &amp; Automation', false);
        $response->assertSee('E-commerce &amp; Adobe Commerce', false);
        $response->assertSee('Mobile Application Development');
        $response->assertSee('API &amp; System Integration', false);
        $response->assertSee('Application Modernization');
        $response->assertSee('Maintenance &amp; Technical Support', false);
        $response->assertSee('Explore service');

        // 4. Two Customer Journeys
        $response->assertSee('Build Technology Around Your Business.');
        $response->assertSee('Your Engineering Team Behind the Scenes.');
        $response->assertSee('Explore Agency Partnerships');

        // 5. Featured Engineering Projects
        $response->assertSee('Featured Engineering Projects');
        $response->assertSee('View Case Study');

        // 6. Technology & Engineering Expertise (7 groups)
        $response->assertSee('Frontend Engineering');
        $response->assertSee('Backend Engineering');
        $response->assertSee('E-commerce Engineering');
        $response->assertSee('Mobile Development');
        $response->assertSee('AI &amp; Intelligent Systems', false);
        $response->assertSee('Databases &amp; Infrastructure', false);
        $response->assertSee('Cloud &amp; DevOps', false);

        // 7. Engagement Models (5 models, no invented pricing)
        $response->assertSee('Fixed-Scope Project Development');
        $response->assertSee('Dedicated Developer');
        $response->assertSee('Dedicated Engineering Team');
        $response->assertSee('Monthly Development Retainer');
        $response->assertSee('White-Label Development Partnership');

        // 8. Engineering Process (7 stages, no decorative numbering)
        $response->assertSee('Discovery');
        $response->assertSee('Architecture');
        $response->assertSee('Quality Assurance');
        $response->assertSee('Deployment');
        $response->assertSee('Ongoing Support');

        // 9. Why RS Orange Tech
        $response->assertSee('Flexible Engineering Collaboration');
        $response->assertSee('Direct Technical Communication');
        $response->assertSee('Custom Solutions, Not Forced Templates');

        // 10. FAQ
        $response->assertSee('<details class="faq-item" open>', false);
        $response->assertSee('Do you sign NDAs and follow strict confidentiality practices?');

        // 11. Final Conversion Section
        $response->assertSee("Have a Technology Challenge? Let's Engineer the Solution.", false);
        $response->assertSee('Start a Project Discussion');

        // Anti-clutter checks
        $response->assertDontSee('service-card-badge');
        $response->assertDontSee('process-step-number');
        $response->assertDontSee('<span aria-hidden="true">-&gt;</span>', false);
        $response->assertDontSee('⚙️');
    }

    public function test_services_page_renders_svg_icons_and_dynamic_badge(): void
    {
        Page::create([
            'title' => 'SaaS Product Engineering',
            'slug' => '/saas-engineering/',
            'template' => 'services',
            'status' => 'published',
            'excerpt' => 'Multi-tenant Laravel SaaS architecture.',
        ]);

        $response = $this->get('/services/');
        $response->assertOk();

        $response->assertSee('SaaS Product Engineering');
        $response->assertSee('Mutual NDA');
        $response->assertSee('<svg width="24" height="24"', false);
    }

    public function test_portfolio_page_renders_interactive_category_filter_buttons(): void
    {
        PortfolioProject::create([
            'title' => 'Global SaaS Billing',
            'slug' => 'global-saas-billing',
            'category' => 'SaaS Automation',
            'image' => 'wabizflow.png',
            'excerpt' => 'Laravel multi-currency SaaS billing engine.',
            'description' => 'Full Laravel architecture.',
            'tech_stack' => 'Laravel, SaaS, Stripe',
            'url' => '/portfolio/',
            'featured' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->get('/portfolio/');
        $response->assertOk();

        $response->assertSee('data-portfolio-filter="all"', false);
        $response->assertSee('data-portfolio-filter="custom-software"', false);
        $response->assertSee('data-portfolio-filter="ecommerce"', false);
        $response->assertSee('data-portfolio-filter="ai-automation"', false);
        $response->assertSee('data-portfolio-filter="education"', false);
        $response->assertSee('data-portfolio-filter="business-apps"', false);
        $response->assertSee('data-portfolio-filter="mobile-apps"', false);
        $response->assertSee('data-portfolio-filter="wordpress-plugins"', false);
        $response->assertSee('Global SaaS Billing');
    }

    public function test_agency_partners_page_has_valid_json_ld_and_international_coverage(): void
    {
        $response = $this->get('/agency-partners/');
        $response->assertOk();

        $response->assertSee('"@context": "https://schema.org"', false);
        $response->assertSee('United States, United Kingdom, Canada, Australia, United Arab Emirates, and Europe');
        $response->assertSee('USD');
    }

    public function test_quote_page_and_submission_persist_timezone_and_international_fields(): void
    {
        Mail::fake();

        $page = $this->get('/quote-requests/');
        $page->assertOk();
        $page->assertSee('Laravel / SaaS Platform Development');
        $page->assertSee('Mutual NDA');

        $post = $this->post('/quote-requests/', [
            'name' => 'Sarah Connor',
            'email' => 'sarah@techventures.co.uk',
            'company' => 'Tech Ventures UK',
            'service' => 'Laravel / SaaS Platform Development',
            'budget' => '$15,000 - $35,000 USD',
            'timeline' => 'Within 1 month',
            'timezone' => 'United Kingdom / Europe (GMT/CET)',
            'contact_method' => 'email',
            'message' => 'Building a B2B client portal in Laravel.',
        ]);

        $post->assertRedirect();
        $post->assertSessionHasNoErrors();

        $lead = Lead::where('email', 'sarah@techventures.co.uk')->first();
        $this->assertNotNull($lead);
        $this->assertSame('Laravel / SaaS Platform Development', $lead->subject_or_service);
        $this->assertSame('$15,000 - $35,000 USD', $lead->budget);
        $this->assertStringContainsString('Region / Timezone: United Kingdom / Europe (GMT/CET)', $lead->message);
    }

    public function test_contact_page_presents_international_timezone_overlap(): void
    {
        $response = $this->get('/contact-us/');
        $response->assertOk();

        $response->assertSee('Global Engineering Desk');
        $response->assertSee('US EST, UK GMT, UAE GST');
        $response->assertSee('name="country"', false);
        $response->assertSee('name="privacy_consent"', false);
        $response->assertDontSee('Noida and Delhi NCR');
    }

    public function test_full_discovery_quote_submission_with_attachment_and_privacy_consent(): void
    {
        Mail::fake();
        Storage::fake('local');

        $page = $this->get('/quote-requests/');
        $page->assertOk();
        $page->assertSee('Estimated Budget Range (Indicative USD)');
        $page->assertSee('Indicative ranges in USD for initial scoping only');
        $page->assertSee('name="services[]"', false);
        $page->assertSee('name="engagement_model"', false);
        $page->assertSee('name="privacy_consent"', false);

        $file = UploadedFile::fake()->create('project-brief.pdf', 120, 'application/pdf');

        $post = $this->withServerVariables(['REMOTE_ADDR' => '10.10.20.1'])->post('/quote-requests/', [
            'form_version' => 'v2',
            'name' => 'Marcus Reid',
            'email' => 'marcus@reidsystems.com',
            'phone' => '+1 415 555 0192',
            'company' => 'Reid Systems LLC',
            'website' => 'https://reidsystems.com',
            'country' => 'United States',
            'project_type' => 'New Software / Product MVP',
            'service' => 'Laravel / SaaS Platform Development',
            'services' => ['Custom Software', 'Laravel / PHP', 'API & Automation'],
            'budget' => '$35,000 - $75,000 USD',
            'timeline' => 'Within 1 month',
            'engagement_model' => 'Dedicated Engineering Team',
            'timezone' => 'United States / Canada (EST/PST)',
            'contact_method' => 'email',
            'lead_source' => 'Campaign: linkedin-us',
            'message' => 'Building a multi-tenant operations SaaS with billing and API webhooks.',
            'document' => $file,
            'privacy_consent' => '1',
        ]);

        $post->assertRedirect();
        $post->assertSessionHasNoErrors();

        $lead = Lead::where('email', 'marcus@reidsystems.com')->first();
        $this->assertNotNull($lead);
        $this->assertSame('https://reidsystems.com', $lead->website);
        $this->assertSame('United States', $lead->country);
        $this->assertSame('New Software / Product MVP', $lead->project_type);
        $this->assertSame('Dedicated Engineering Team', $lead->engagement_model);
        $this->assertSame('Campaign: linkedin-us', $lead->lead_source);
        $this->assertNotNull($lead->privacy_consent_at);
        $this->assertNotNull($lead->document_path);
        Storage::disk('local')->assertExists($lead->document_path);
    }

    public function test_discovery_forms_require_privacy_consent_and_reject_unsafe_uploads(): void
    {
        $quoteMissingConsent = $this->withServerVariables(['REMOTE_ADDR' => '10.10.20.2'])->post('/quote-requests/', [
            'form_version' => 'v2',
            'name' => 'Test User',
            'email' => 'test@company.com',
            'phone' => 'invalid-phone-xyz',
            'message' => 'Need a web portal.',
            'document' => UploadedFile::fake()->create('exploit.php', 10),
        ]);

        $quoteMissingConsent->assertSessionHasErrors(['phone', 'document', 'privacy_consent']);

        $contactMissingConsent = $this->withServerVariables(['REMOTE_ADDR' => '10.10.20.3'])->post('/contact-us/', [
            'form_version' => 'v2',
            'name' => 'Contact User',
            'email' => 'contact@company.co.uk',
            'phone' => '+44 20 7946 0958',
            'country' => 'United Kingdom',
            'message' => 'Need engineering support.',
        ]);

        $contactMissingConsent->assertSessionHasErrors(['privacy_consent']);
    }

    public function test_phase11_business_transparency_on_about_contact_and_landing_pages(): void
    {
        Page::create([
            'title' => 'About RS Orange Tech',
            'slug' => '/about-us/',
            'template' => 'about',
            'status' => 'published',
        ]);

        $about = $this->get('/about-us/');
        $about->assertOk();
        $about->assertSee('RS ORANGE TECH PRIVATE LIMITED');
        $about->assertSee('U62012UP2025PTC222598');
        $about->assertSee('Company Age vs. Engineering Experience');
        $about->assertSee('2025');
        $about->assertSee('2017');
        $about->assertSee('Indian Registered Office');
        $about->assertSee('Project Communication Process');
        $about->assertSee('Confidentiality Practices');
        $about->assertSee('IP &amp; Source-Code Ownership', false);
        $about->assertSee('Support &amp; Maintenance Approach', false);
        $about->assertDontSee('150+ Projects Delivered');
        $about->assertDontSee('99% Client Retention');

        $contact = $this->get('/contact-us/');
        $contact->assertOk();
        $contact->assertSee('RS Orange Tech Private Limited');
        $contact->assertSee('U62012UP2025PTC222598');
        $contact->assertSee('Registered Indian Office');
        $contact->assertSee('Transparency &amp; Confidentiality Commitment', false);
        $contact->assertDontSee('B-125, Sector 63');

        $lp = $this->get('/web-software-development');
        $lp->assertOk();
        $lp->assertSee('RS Orange Tech Pvt. Ltd. (Est. 2025)');
        $lp->assertDontSee('500+');
        $lp->assertDontSee('B-125, Sector 63');

        $ty = $this->get('/thank-you');
        $ty->assertOk();
        $ty->assertDontSee('B-125, Sector 63');
    }
}
