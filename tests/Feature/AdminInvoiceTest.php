<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\User;
use Database\Seeders\InvoiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInvoiceTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => 'administrator',
            'status' => 'active',
        ]);
    }

    public function test_guest_is_redirected_from_invoices(): void
    {
        $this->get(route('admin.invoices'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_sidebar_contains_invoices_menu_and_lists_seeded_invoices(): void
    {
        $admin = $this->adminUser();
        $this->seed(InvoiceSeeder::class);

        $response = $this->actingAs($admin)->get(route('admin.invoices'));

        $response->assertOk()
            ->assertSee('Invoices (5)')
            ->assertSee('+ New Invoice')
            ->assertSee('INV-5-0005')
            ->assertSee('Suman Chaudhary')
            ->assertSee('INV-5-0003')
            ->assertSee('Kartik Debnath')
            ->assertSee('OVERDUE')
            ->assertSee('PAID');
    }

    public function test_admin_can_filter_and_search_invoices(): void
    {
        $admin = $this->adminUser();
        $this->seed(InvoiceSeeder::class);

        $this->actingAs($admin)
            ->get(route('admin.invoices', ['status' => 'OVERDUE']))
            ->assertOk()
            ->assertSee('Invoices (2)')
            ->assertSee('INV-5-0003')
            ->assertSee('INV-5-0002')
            ->assertDontSee('INV-5-0005');

        $this->actingAs($admin)
            ->get(route('admin.invoices', ['q' => 'Suman']))
            ->assertOk()
            ->assertSee('Invoices (2)')
            ->assertSee('INV-5-0005')
            ->assertDontSee('Kartik Debnath');
    }

    public function test_admin_can_create_view_and_download_invoice(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.invoices.create'))
            ->assertOk()
            ->assertSee('INV-5-0001');

        $response = $this->actingAs($admin)->post(route('admin.invoices.store'), [
            'invoice_number' => 'INV-5-0010',
            'status' => 'DRAFT',
            'customer_name' => 'Aarav Mehta',
            'customer_email' => 'aarav@example.com',
            'customer_phone' => '9876543210',
            'currency' => 'INR',
            'invoice_date' => '2026-11-27',
            'due_date' => '2026-12-04',
            'discount_amount' => 100,
            'paid_amount' => 200,
            'notes' => 'Thank you for your business.',
            'items' => [
                [
                    'description' => 'Laravel CRM Integration',
                    'quantity' => 2,
                    'unit_price' => 500,
                    'tax_rate' => 18,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.invoices'));

        $invoice = Invoice::where('invoice_number', 'INV-5-0010')->firstOrFail();
        // Subtotal 1000 + Tax 180 - Discount 100 = Total 1080; Paid 200 => Balance 880
        $this->assertEquals(1000.00, (float) $invoice->subtotal);
        $this->assertEquals(180.00, (float) $invoice->tax_amount);
        $this->assertEquals(1080.00, (float) $invoice->total_amount);
        $this->assertEquals(880.00, (float) $invoice->balance_due);
        $this->assertCount(1, $invoice->items);

        $this->actingAs($admin)
            ->get(route('admin.invoices.show', $invoice))
            ->assertOk()
            ->assertSee('INV-5-0010')
            ->assertSee('Aarav Mehta')
            ->assertSee('Laravel CRM Integration');

        $this->actingAs($admin)
            ->get(route('admin.invoices.download', $invoice))
            ->assertOk()
            ->assertSee('INV-5-0010')
            ->assertSee('Laravel CRM Integration');

        $this->actingAs($admin)
            ->get(route('admin.invoices.download', ['invoice' => $invoice, 'download' => 1]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="INV-5-0010.html"');
    }

    public function test_admin_can_edit_draft_invoice_and_use_quick_status_actions(): void
    {
        $admin = $this->adminUser();
        $this->seed(InvoiceSeeder::class);

        $draft = Invoice::where('invoice_number', 'INV-5-0005')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.invoices.edit', $draft))
            ->assertOk()
            ->assertSee('INV-5-0005');

        $this->actingAs($admin)
            ->put(route('admin.invoices.update', $draft), [
                'invoice_number' => 'INV-5-0005',
                'status' => 'DRAFT',
                'customer_name' => 'Suman Chaudhary',
                'invoice_date' => '2026-11-27',
                'due_date' => '2026-12-05',
                'currency' => 'INR',
                'discount_amount' => 0,
                'paid_amount' => 0,
                'items' => [
                    [
                        'description' => 'Updated Template Setup',
                        'quantity' => 1,
                        'unit_price' => 750,
                        'tax_rate' => 0,
                    ],
                ],
            ])
            ->assertRedirect(route('admin.invoices'));

        $draft->refresh();
        $this->assertEquals(750.00, (float) $draft->balance_due);

        // Quick action: Due (OVERDUE)
        $this->actingAs($admin)
            ->patch(route('admin.invoices.status', $draft), ['status' => 'OVERDUE'])
            ->assertRedirect();
        $this->assertEquals('OVERDUE', $draft->fresh()->status);

        // Quick action: Paid
        $this->actingAs($admin)
            ->patch(route('admin.invoices.status', $draft), ['status' => 'PAID'])
            ->assertRedirect();

        $draft->refresh();
        $this->assertEquals('PAID', $draft->status);
        $this->assertEquals(0.00, (float) $draft->balance_due);
        $this->assertEquals(750.00, (float) $draft->paid_amount);

        // Paid invoice cannot be edited
        $this->actingAs($admin)
            ->get(route('admin.invoices.edit', $draft))
            ->assertRedirect(route('admin.invoices.show', $draft));
    }

    public function test_admin_can_cancel_and_delete_invoice(): void
    {
        $admin = $this->adminUser();
        $this->seed(InvoiceSeeder::class);

        $invoice = Invoice::where('invoice_number', 'INV-5-0004')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.invoices.status', $invoice), ['status' => 'CANCELLED'])
            ->assertRedirect();

        $this->assertEquals('CANCELLED', $invoice->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.invoices.destroy', $invoice))
            ->assertRedirect(route('admin.invoices'));

        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_admin_can_create_invoice_with_gst_tds_sac_and_payment_section(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.invoices.create'))
            ->assertOk()
            ->assertSee('GST Number')
            ->assertSee('GST Registered')
            ->assertSee('SAC Code')
            ->assertSee('Payment Section')
            ->assertSee('TDS Required')
            ->assertSee('Advance Received');

        $response = $this->actingAs($admin)->post(route('admin.invoices.store'), [
            'invoice_number' => 'INV-5-0020',
            'status' => 'SENT',
            'customer_name' => 'Riya Enterprises',
            'customer_email' => 'riya@example.com',
            'customer_phone' => '+91 98765 43210',
            'customer_country' => 'India',
            'customer_gst_number' => '27AAACR1234A1Z5',
            'gst_registered' => '1',
            'customer_address' => 'Sector 62, Noida',
            'invoice_date' => '2026-11-27',
            'due_date' => '2026-12-10',
            'currency' => 'INR',
            'gst_rate' => 18,
            'discount_rate' => 10,
            'tds_required' => '1',
            'tds_rate' => 10,
            'advance_received' => 500,
            'payments_submitted' => '1',
            'items' => [
                [
                    'description' => 'SaaS Implementation',
                    'service_type' => 'Service',
                    'sac_code' => '998315',
                    'quantity' => 1,
                    'unit_price' => 10000,
                ],
            ],
            'payments' => [
                [
                    'payment_date' => '2026-11-27',
                    'payment_method' => 'UPI',
                    'reference_number' => 'UTR123456',
                    'amount' => 2000,
                    'notes' => 'Part payment 1',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.invoices'));

        $invoice = Invoice::where('invoice_number', 'INV-5-0020')->firstOrFail();
        // Subtotal = 10000, Discount 10% = 1000, Taxable = 9000
        // GST 18% on 9000 = 1620, TDS 10% on 9000 = 900
        // Total = 9000 + 1620 - 900 = 9720
        // Paid = 500 (advance) + 2000 (payment) = 2500 => Balance = 7220
        $this->assertEquals(10000.00, (float) $invoice->subtotal);
        $this->assertEquals(1000.00, (float) $invoice->discount_amount);
        $this->assertEquals(1620.00, (float) $invoice->tax_amount);
        $this->assertEquals(900.00, (float) $invoice->tds_amount);
        $this->assertEquals(9720.00, (float) $invoice->total_amount);
        $this->assertEquals(2500.00, (float) $invoice->paid_amount);
        $this->assertEquals(7220.00, (float) $invoice->balance_due);
        $this->assertEquals('998315', $invoice->items->first()->sac_code);
        $this->assertCount(1, $invoice->payments);

        // Add remaining payment from show page -> auto-marks PAID
        $this->actingAs($admin)
            ->post(route('admin.invoices.payments.store', $invoice), [
                'payment_date' => '2026-11-28',
                'payment_method' => 'Bank Transfer',
                'reference_number' => 'NEFT9988',
                'amount' => 7220,
                'notes' => 'Final settlement',
            ])
            ->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('PAID', $invoice->status);
        $this->assertEquals(0.00, (float) $invoice->balance_due);
        $this->assertCount(2, $invoice->payments);

        // Removing the second payment reverts balance due and status
        $secondPayment = $invoice->payments()->where('reference_number', 'NEFT9988')->firstOrFail();
        $this->actingAs($admin)
            ->delete(route('admin.invoices.payments.destroy', [$invoice, $secondPayment]))
            ->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('SENT', $invoice->status);
        $this->assertEquals(7220.00, (float) $invoice->balance_due);
    }

    public function test_account_transfer_shows_account_details(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.invoices.create'))
            ->assertOk()
            ->assertSee('Account Details')
            ->assertSee('RS ORANGE TECH PRIVATE LIMITED')
            ->assertSee('8050761933')
            ->assertSee('KKBK0005295')
            ->assertSee('rs.limited87@kotak')
            ->assertSee('GHAZIABAD')
            ->assertSee(Invoice::DEFAULT_NOTES)
            ->assertSee('Payment is due within 7 days of the invoice date.')
            ->assertDontSee('Estimated development duration');

        $this->actingAs($admin)->post(route('admin.invoices.store'), [
            'invoice_number' => 'INV-5-0030',
            'status' => 'SENT',
            'customer_name' => 'Vikram Singh',
            'invoice_date' => '2026-11-27',
            'currency' => 'INR',
            'gst_rate' => 18,
            'discount_rate' => 0,
            'tds_required' => '0',
            'advance_received' => 0,
            'payment_mode' => 'Account Transfer',
            'account_details' => Invoice::DEFAULT_ACCOUNT_DETAILS,
            'items' => [
                [
                    'description' => 'Custom Portal Development',
                    'service_type' => 'Service',
                    'sac_code' => '998315',
                    'quantity' => 1,
                    'unit_price' => 25000,
                ],
            ],
        ])->assertRedirect(route('admin.invoices'));

        $invoice = Invoice::where('invoice_number', 'INV-5-0030')->firstOrFail();
        $this->assertTrue($invoice->show_account_details);

        $this->actingAs($admin)
            ->get(route('admin.invoices.show', $invoice))
            ->assertOk()
            ->assertSee('https://rsorangetech.com/rslogo.png')
            ->assertSee('RS ORANGE TECH PRIVATE LIMITED')
            ->assertSee('8050761933')
            ->assertSee('KKBK0005295')
            ->assertSee('rs.limited87@kotak')
            ->assertSee('GHAZIABAD')
            ->assertDontSee('Estimated development duration');

        \App\Models\SiteSetting::create([
            'key' => 'office_address',
            'value' => 'C-120, Harsh Vihar,<br>Chipiyana Noida Extension,<br>Uttar Pradesh 201009',
            'area' => 'contact',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.invoices.download', $invoice))
            ->assertOk()
            ->assertSee('https://rsorangetech.com/rslogo.png')
            ->assertSee('C-120, Harsh Vihar,')
            ->assertDontSee('&lt;br&gt;', false)
            ->assertSee('Invoiced To')
            ->assertSee('CGST')
            ->assertSee('SGST')
            ->assertSee('IGST')
            ->assertSee('Total Amount Incl. GST (in words):')
            ->assertSee('Funds Applied')
            ->assertSee('Balance')
            ->assertSee('RS ORANGE TECH PRIVATE LIMITED')
            ->assertSee('8050761933')
            ->assertSee('KKBK0005295')
            ->assertSee('rs.limited87@kotak')
            ->assertSee('GHAZIABAD')
            ->assertDontSee('Estimated development duration');
    }

    public function test_admin_can_view_yearly_graphical_financial_reports(): void
    {
        $admin = $this->adminUser();

        Invoice::create([
            'invoice_number' => 'INV-5-2025-01',
            'customer_name' => 'Alpha Corp',
            'invoice_date' => '2025-05-10',
            'currency' => 'INR',
            'subtotal' => 20000,
            'tax_amount' => 3600,
            'total_amount' => 23600,
            'paid_amount' => 23600,
            'balance_due' => 0,
            'status' => Invoice::STATUS_PAID,
        ]);

        Invoice::create([
            'invoice_number' => 'INV-5-2026-01',
            'customer_name' => 'Beta Solutions',
            'invoice_date' => '2026-03-15',
            'currency' => 'INR',
            'subtotal' => 10000,
            'tax_amount' => 1800,
            'total_amount' => 11800,
            'paid_amount' => 5000,
            'balance_due' => 6800,
            'status' => Invoice::STATUS_SENT,
        ]);

        Invoice::create([
            'invoice_number' => 'INV-5-2026-02',
            'customer_name' => 'Cancelled Client',
            'invoice_date' => '2026-04-01',
            'currency' => 'INR',
            'subtotal' => 5000,
            'tax_amount' => 900,
            'total_amount' => 5900,
            'paid_amount' => 0,
            'balance_due' => 5900,
            'status' => Invoice::STATUS_CANCELLED,
        ]);

        // Default selects latest year (2026) and excludes CANCELLED from active totals
        $this->actingAs($admin)
            ->get(route('admin.invoices.reports'))
            ->assertOk()
            ->assertSee('Yearly Financial Overview (2026)')
            ->assertSee('Yearly Financial Comparison')
            ->assertSee('Monthly Revenue &amp; Collection Trend (2026)', false)
            ->assertSee('₹11,800.00')
            ->assertSee('₹5,000.00')
            ->assertSee('₹6,800.00')
            ->assertSee('Beta Solutions')
            ->assertSee('2025');

        // Filter to 2025
        $this->actingAs($admin)
            ->get(route('admin.invoices.reports', ['year' => 2025]))
            ->assertOk()
            ->assertSee('Yearly Financial Overview (2025)')
            ->assertSee('₹23,600.00')
            ->assertSee('Alpha Corp')
            ->assertSee('100%');

        // View All Years combined
        $this->actingAs($admin)
            ->get(route('admin.invoices.reports', ['year' => 'all']))
            ->assertOk()
            ->assertSee('Yearly Financial Overview (All Years)')
            ->assertSee('₹35,400.00')
            ->assertSee('₹28,600.00');
    }

    public function test_admin_dashboard_recent_invoices_displays_total_amount(): void
    {
        $admin = $this->adminUser();

        Invoice::create([
            'invoice_number' => 'INV-5-0027',
            'customer_name' => 'Harsh',
            'invoice_date' => now()->toDateString(),
            'currency' => 'INR',
            'subtotal' => 10000,
            'tax_amount' => 1800,
            'total_amount' => 11800,
            'paid_amount' => 0,
            'balance_due' => 11800,
            'status' => Invoice::STATUS_OVERDUE,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Recent Invoices')
            ->assertSee('INV-5-0027')
            ->assertSee('<td style="font-weight:700;">INR 11,800.00</td>', false)
            ->assertDontSee('<td style="font-weight:700;">INR 0.00</td>', false);
    }
}
