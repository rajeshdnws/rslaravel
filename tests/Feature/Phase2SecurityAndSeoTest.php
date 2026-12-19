<?php

namespace Tests\Feature;

use App\Mail\LeadNotification;
use App\Models\Lead;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase2SecurityAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_quote_upload_rejects_unsafe_file_extensions(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $htmlPayload = UploadedFile::fake()->create('exploit.html', 10, 'text/html');

        $response = $this->post('/quote-requests/', [
            'name' => 'Security Tester',
            'email' => 'tester@example.com',
            'message' => 'Testing file extension validation.',
            'document' => $htmlPayload,
        ]);

        $response->assertSessionHasErrors('document');
        $this->assertDatabaseMissing('leads', ['email' => 'tester@example.com']);
    }

    public function test_quote_upload_stores_pdf_on_private_local_disk_and_admin_can_download(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();

        config(['site.lead_receiver' => 'leads-routing@rsorangetech.com']);

        $pdf = UploadedFile::fake()->create('project-brief.pdf', 120, 'application/pdf');

        $response = $this->post('/quote-requests/', [
            'name' => 'Alice International',
            'email' => 'alice@us-startup.io',
            'message' => 'Need a Laravel SaaS team in EST hours.',
            'document' => $pdf,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $lead = Lead::where('email', 'alice@us-startup.io')->first();
        $this->assertNotNull($lead);
        $this->assertNotNull($lead->document_path);

        Storage::disk('local')->assertExists($lead->document_path);
        Storage::disk('public')->assertMissing($lead->document_path);

        Mail::assertSent(LeadNotification::class, function (LeadNotification $mail) {
            return $mail->hasTo('leads-routing@rsorangetech.com');
        });

        // Unauthenticated visitor cannot access protected admin download route
        $this->get(route('admin.leads.document', $lead))->assertRedirect('/admin/login');

        // Authorized administrator can download private document
        $admin = User::factory()->create([
            'role' => 'administrator',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.leads.document', $lead))
            ->assertOk();
    }

    public function test_newsletter_persists_lead_and_skips_honeypot_spam(): void
    {
        $this->post('/newsletter/', [
            'email' => 'bot@spam.test',
            'my_custom_country_verify' => 'filled',
        ])->assertRedirect();

        $this->assertDatabaseMissing('leads', [
            'type' => 'newsletter',
            'email' => 'bot@spam.test',
        ]);

        $this->post('/newsletter/', [
            'email' => 'CTO@GlobalAgency.co.uk',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('leads', [
            'type' => 'newsletter',
            'email' => 'cto@globalagency.co.uk',
        ]);
    }

    public function test_chatbot_persists_lead_and_dispatches_admin_notification(): void
    {
        Mail::fake();
        config(['site.lead_receiver' => 'sales@rsorangetech.com']);

        $response = $this->postJson('/chatbot-submit', [
            'name' => 'Marcus UK',
            'email' => 'marcus@londonagency.co.uk',
            'phone' => '+44 20 7946 0192',
            'message' => 'Looking for dedicated Laravel + React engineers.',
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('leads', [
            'type' => 'chatbot',
            'email' => 'marcus@londonagency.co.uk',
        ]);

        Mail::assertSent(LeadNotification::class, function (LeadNotification $mail) {
            return $mail->hasTo('sales@rsorangetech.com');
        });
    }

    public function test_cms_content_is_sanitized_and_meta_title_is_normalized(): void
    {
        Page::create([
            'title' => 'Backend Frameworks',
            'slug' => '/backend-frameworks/',
            'template' => 'technology',
            'status' => 'published',
            'content' => '<p>Trusted engineering stack.</p><iframe src="https://evil.test"></iframe><img src="x" onerror="alert(1)"><a href="javascript:alert(2)">Click</a>',
            'meta_title' => 'Meta Title: Backend &amp; API Engineering<',
            'meta_description' => 'Backend development services.',
        ]);

        $response = $this->get('/backend-frameworks/');
        $response->assertOk();
        $response->assertSee('<title>Backend &amp; API Engineering</title>', false);
        $response->assertDontSee('Meta Title:', false);
        $response->assertDontSee('<iframe', false);
        $response->assertDontSee('onerror=', false);
        $response->assertDontSee('javascript:alert', false);
    }

    public function test_sitemap_excludes_woocommerce_remnants_and_api_integration_redirects(): void
    {
        Page::create([
            'title' => 'Cart',
            'slug' => '/cart/',
            'template' => 'content',
            'status' => 'published',
        ]);

        Page::create([
            'title' => 'Checkout',
            'slug' => '/checkout/',
            'template' => 'content',
            'status' => 'published',
        ]);

        Page::create([
            'title' => 'Custom Cloud Architecture',
            'slug' => '/cloud-architecture/',
            'template' => 'services',
            'status' => 'published',
        ]);

        $this->get('/api-integration')->assertStatus(301)->assertRedirect('/apis-integrations');

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertSee('/cloud-architecture</loc>', false);
        $sitemap->assertDontSee('/cart');
        $sitemap->assertDontSee('/checkout');
    }

    public function test_homepage_schema_uses_site_setting_nap_consistency(): void
    {
        Cache::forget('site_settings_contact');

        SiteSetting::create([
            'key' => 'office_address',
            'value' => 'B 120, Harsh Vihar,<br>Chipiyana Noida Extension, 201009',
            'area' => 'contact',
            'status' => 'active',
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('"@context": "https://schema.org"', false);
        $response->assertSee('B 120, Harsh Vihar, Chipiyana Noida Extension, 201009');
        $response->assertDontSee('B-125, Sector 63');
    }

    public function test_robots_txt_has_absolute_sitemap_and_internal_disallows(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /portal/', $robots);
        $this->assertStringContainsString('Disallow: /cart/', $robots);
        $this->assertStringContainsString('Disallow: /checkout/', $robots);
        $this->assertStringContainsString('Sitemap: https://rsorangetech.com/sitemap.xml', $robots);
    }
}
