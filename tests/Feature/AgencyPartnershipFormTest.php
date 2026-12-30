<?php

namespace Tests\Feature;

use App\Mail\LeadConfirmation;
use App\Mail\LeadNotification;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AgencyPartnershipFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_agency_partnership_program_page_returns_successful_response_and_old_url_redirects_301(): void
    {
        $this->get('/agency-partners/')
            ->assertStatus(301)
            ->assertRedirect('/agency-partnership-program');

        $response = $this->get('/agency-partnership-program');
        $response->assertStatus(200);
        $response->assertSee('Grow Your Business with a Reliable Software Development Partner.');
        $response->assertSee('Software Development Agency Partnership Program | RS Orange Tech');
        $response->assertSee('Your Client Opportunities. Our Engineering Expertise. One Strong Partnership.');

        // All 7 partner types from Section 3
        $response->assertSee('Digital Marketing Agencies');
        $response->assertSee('Web Design &amp; Creative Agencies', false);
        $response->assertSee('Software Development Companies');
        $response->assertSee('IT Consulting Firms');
        $response->assertSee('Independent Business Development Professionals');
        $response->assertSee('International Technology Agencies');
        $response->assertSee('Business Consultants with Corporate Client Networks');

        // All 3 Partnership Models (A, B, C)
        $response->assertSee('Referral Partnership');
        $response->assertSee('White-Label Project Delivery');
        $response->assertSee('Strategic Business Partnership');

        // Required Form Fields
        $response->assertSee('name="name"', false);
        $response->assertSee('name="company_name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="phone"', false);
        $response->assertSee('name="website"', false);
        $response->assertSee('name="country"', false);
        $response->assertSee('name="partner_type"', false);
        $response->assertSee('name="partnership_model"', false);
        $response->assertSee('name="project_type"', false);
        $response->assertSee('name="estimated_budget"', false);
        $response->assertSee('name="expected_start_date"', false);
        $response->assertSee('name="project_description"', false);
        $response->assertSee('name="additional_information"', false);

        // No exaggerated claims
        $response->assertDontSee('unlimited capacity');
        $response->assertDontSee('guaranteed income');
        $response->assertDontSee('guaranteed delivery');
    }

    public function test_form_submission_fails_validation_with_missing_required_fields(): void
    {
        $response = $this->post('/agency-partnership-program', [
            'name' => '',
            'company_name' => '',
            'email' => 'invalid-email',
            'project_type' => '',
            'project_description' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'company_name', 'email', 'project_type', 'project_description']);
    }

    public function test_form_submission_succeeds_persists_lead_and_dispatches_emails(): void
    {
        Mail::fake();

        $response = $this->post('/agency-partnership-program', [
            'name' => 'John Doe',
            'company_name' => 'Pixel Agency',
            'email' => 'john@pixelagency.com',
            'phone' => '+1 555 234 5678',
            'website' => 'https://pixelagency.com',
            'country' => 'United States',
            'partner_type' => 'Digital Agency',
            'partnership_model' => 'Referral Partnership',
            'project_type' => 'CRM / ERP Development',
            'estimated_budget' => '$15,000 - $35,000 USD',
            'expected_start_date' => '2027-01-15',
            'project_description' => 'We have a logistics client requiring a custom CRM and ERP workflow.',
            'additional_information' => 'Need a technical estimate before next Tuesday.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('leads', [
            'type' => 'agency',
            'name' => 'John Doe',
            'email' => 'john@pixelagency.com',
            'company' => 'Pixel Agency',
            'website' => 'https://pixelagency.com',
            'country' => 'United States',
            'project_type' => 'CRM / ERP Development',
            'subject_or_service' => 'CRM / ERP Development',
            'budget' => '$15,000 - $35,000 USD',
            'timeline' => '2027-01-15',
            'engagement_model' => 'Referral Partnership',
        ]);

        $lead = Lead::where('email', 'john@pixelagency.com')->first();
        $this->assertNotNull($lead);
        $this->assertStringContainsString('Partner Type: Digital Agency', $lead->message);
        $this->assertStringContainsString('Partnership Model: Referral Partnership', $lead->message);
        $this->assertStringContainsString('We have a logistics client requiring a custom CRM and ERP workflow.', $lead->message);
        $this->assertStringContainsString('Need a technical estimate before next Tuesday.', $lead->message);

        Mail::assertSent(LeadNotification::class);
        Mail::assertSent(LeadConfirmation::class, function ($mail) {
            return $mail->hasTo('john@pixelagency.com');
        });
    }

    public function test_legacy_agency_post_endpoint_remains_compatible(): void
    {
        Mail::fake();

        $response = $this->post('/agency-partners/', [
            'name' => 'Elena Vance',
            'agency_name' => 'Northbridge Studio',
            'partner_type' => 'Web Development Agency',
            'email' => 'elena@northbridgestudio.co.uk',
            'country' => 'United Kingdom',
            'services' => ['Web Development', 'eCommerce'],
            'engagement' => 'White-Label Project Delivery',
            'message' => 'Client build requiring Magento 2 and custom API bridge.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $lead = Lead::where('email', 'elena@northbridgestudio.co.uk')->first();
        $this->assertNotNull($lead);
        $this->assertSame('Northbridge Studio', $lead->company);
        $this->assertStringContainsString('Partner Type: Web Development Agency', $lead->message);
    }
}
