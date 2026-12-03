<?php

namespace Database\Seeders;

use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'invoice_number' => 'INV-5-0001',
                'customer_name' => 'Kartik Debnath',
                'customer_email' => 'kartik.debnath@example.com',
                'invoice_date' => '2026-06-08',
                'due_date' => null,
                'subtotal' => 10000.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 10000.00,
                'paid_amount' => 10000.00,
                'balance_due' => 0.00,
                'status' => Invoice::STATUS_PAID,
                'paid_at' => '2026-06-08 12:00:00',
                'items' => [
                    [
                        'description' => 'Web Application Development Milestone 1',
                        'quantity' => 1,
                        'unit_price' => 10000.00,
                        'tax_rate' => 0,
                        'tax_amount' => 0.00,
                        'line_total' => 10000.00,
                    ],
                ],
            ],
            [
                'invoice_number' => 'INV-5-0002',
                'customer_name' => 'Kartik Debnath',
                'customer_email' => 'kartik.debnath@example.com',
                'invoice_date' => '2026-07-26',
                'due_date' => '2026-07-29',
                'subtotal' => 8000.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 8000.00,
                'paid_amount' => 0.00,
                'balance_due' => 8000.00,
                'status' => Invoice::STATUS_OVERDUE,
                'items' => [
                    [
                        'description' => 'API Integration & Dashboard Setup',
                        'quantity' => 1,
                        'unit_price' => 8000.00,
                        'tax_rate' => 0,
                        'tax_amount' => 0.00,
                        'line_total' => 8000.00,
                    ],
                ],
            ],
            [
                'invoice_number' => 'INV-5-0003',
                'customer_name' => 'Kartik Debnath',
                'customer_email' => 'kartik.debnath@example.com',
                'invoice_date' => '2026-07-29',
                'due_date' => '2026-07-31',
                'subtotal' => 60000.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 60000.00,
                'paid_amount' => 0.00,
                'balance_due' => 60000.00,
                'status' => Invoice::STATUS_OVERDUE,
                'items' => [
                    [
                        'description' => 'Custom SaaS Platform Development',
                        'quantity' => 1,
                        'unit_price' => 60000.00,
                        'tax_rate' => 0,
                        'tax_amount' => 0.00,
                        'line_total' => 60000.00,
                    ],
                ],
            ],
            [
                'invoice_number' => 'INV-5-0004',
                'customer_name' => 'Suman Chaudhary',
                'customer_email' => 'suman.chaudhary@example.com',
                'invoice_date' => '2026-11-27',
                'due_date' => '2026-11-30',
                'subtotal' => 560.00,
                'tax_amount' => 100.80,
                'discount_amount' => 0.00,
                'total_amount' => 660.80,
                'paid_amount' => 0.00,
                'balance_due' => 660.80,
                'status' => Invoice::STATUS_DRAFT,
                'items' => [
                    [
                        'description' => 'Monthly Maintenance & Support Plan',
                        'quantity' => 1,
                        'unit_price' => 560.00,
                        'tax_rate' => 18,
                        'tax_amount' => 100.80,
                        'line_total' => 660.80,
                    ],
                ],
            ],
            [
                'invoice_number' => 'INV-5-0005',
                'customer_name' => 'Suman Chaudhary',
                'customer_email' => 'suman.chaudhary@example.com',
                'invoice_date' => '2026-11-27',
                'due_date' => null,
                'subtotal' => 567.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 567.00,
                'paid_amount' => 0.00,
                'balance_due' => 567.00,
                'status' => Invoice::STATUS_DRAFT,
                'items' => [
                    [
                        'description' => 'WhatsApp Automation Template Setup',
                        'quantity' => 1,
                        'unit_price' => 567.00,
                        'tax_rate' => 0,
                        'tax_amount' => 0.00,
                        'line_total' => 567.00,
                    ],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $items = $sample['items'];
            unset($sample['items']);

            $invoice = Invoice::updateOrCreate(
                ['invoice_number' => $sample['invoice_number']],
                $sample
            );

            if ($invoice->items()->count() === 0) {
                foreach ($items as $index => $item) {
                    $invoice->items()->create([
                        ...$item,
                        'sort_order' => $index,
                    ]);
                }
            }
        }
    }
}
