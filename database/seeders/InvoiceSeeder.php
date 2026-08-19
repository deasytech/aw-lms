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
      $this->createInvoiceForPayment($payment);
    }

    // Create invoices for 70% of successful payments
    $successfulPayments = $payments->skip(5); // Skip the first 5 we already processed
    $invoiceCount = intval($successfulPayments->count() * 0.7);

    $randomPayments = $successfulPayments->random($invoiceCount);

    foreach ($randomPayments as $payment) {
      $this->createInvoiceForPayment($payment);
    }
  }

  private function createInvoiceForPayment(Payment $payment): void
  {
    // A payment can only have one invoice (Payment::invoice() is a hasOne)
    if (Invoice::where('payment_id', $payment->id)->exists()) {
      return;
    }

    $user = $payment->user;
    $payable = $payment->payable;
    $courseId = $payable instanceof \App\Models\Course ? $payable->id : null;

    Invoice::create([
      'payment_id' => $payment->id,
      'user_id' => $user?->id,
      'course_id' => $courseId,
      'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
      'customer_name' => $user?->name ?? 'Guest Customer',
      'customer_email' => $user?->email ?? 'guest@example.com',
      'invoice_date' => $payment->paid_at ?? now(),
      'status' => 'paid',
      'subtotal' => $payment->amount,
      'total_amount' => $payment->amount,
      'currency' => $payment->currency,
      'payment_method' => 'card',
      'paid_at' => $payment->paid_at ?? now(),
      'pdf_path' => 'invoices/invoice-' . $payment->id . '.pdf',
    ]);
  }
}
