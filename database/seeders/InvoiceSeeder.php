<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $payments = Payment::where('status', 'success')->get();

    if ($payments->isEmpty()) {
      $this->command->info('No successful payments found. Please run PaymentSeeder first.');
      return;
    }

    // Create invoices for specific test payments
    $testPayments = $payments->take(5);
    foreach ($testPayments as $payment) {
      Invoice::create([
        'payment_id' => $payment->id,
        'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
        'pdf_path' => 'invoices/invoice-' . $payment->id . '.pdf',
      ]);
    }

    // Create invoices for 70% of successful payments
    $successfulPayments = $payments->skip(5); // Skip the first 5 we already processed
    $invoiceCount = intval($successfulPayments->count() * 0.7);

    $randomPayments = $successfulPayments->random($invoiceCount);

    foreach ($randomPayments as $payment) {
      Invoice::create([
        'payment_id' => $payment->id,
        'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
        'pdf_path' => 'invoices/invoice-' . $payment->id . '.pdf',
      ]);
    }

    // Create some invoices with custom numbers for testing
    $customInvoices = [
      [
        'payment_id' => $payments->random()->id,
        'invoice_number' => 'INV-2024-001',
        'pdf_path' => 'invoices/invoice-2024-001.pdf',
      ],
      [
        'payment_id' => $payments->random()->id,
        'invoice_number' => 'INV-2024-100',
        'pdf_path' => 'invoices/invoice-2024-100.pdf',
      ],
      [
        'payment_id' => $payments->random()->id,
        'invoice_number' => 'INV-TEST-001',
        'pdf_path' => 'invoices/invoice-test-001.pdf',
      ],
    ];

    foreach ($customInvoices as $invoiceData) {
      // Check if payment already has an invoice
      if (!Invoice::where('payment_id', $invoiceData['payment_id'])->exists()) {
        Invoice::create($invoiceData);
      }
    }
  }
}
