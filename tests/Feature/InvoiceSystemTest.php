<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvoiceSystemTest extends TestCase
{
  use RefreshDatabase;

  public function test_invoice_creation_with_items()
  {
    $user = User::factory()->create();

    $invoiceData = [
      'customer_name' => 'John Doe',
      'customer_email' => 'john@example.com',
      'customer_phone' => '08012345678',
      'customer_company' => 'Test Company',
      'customer_address' => '123 Test Street, Lagos',
      'invoice_date' => now()->format('Y-m-d'),
      'due_date' => now()->addDays(30)->format('Y-m-d'),
      'status' => 'draft',
      'payment_method' => 'bank_transfer',
      'currency' => 'NGN',
      'tax_amount' => 1000.00,
      'discount_amount' => 500.00,
      'subtotal' => 10500.00,
      'total_amount' => 11000.00,
      'notes' => 'Test invoice',
      'terms' => 'Payment due within 30 days',
    ];

    $invoice = Invoice::create($invoiceData);

    // Add invoice items
    $invoiceItem1 = InvoiceItem::create([
      'invoice_id' => $invoice->id,
      'description' => 'Training Course - Web Development',
      'quantity' => 1,
      'unit_price' => 5000.00,
      'total_price' => 5000.00,
    ]);

    $invoiceItem2 = InvoiceItem::create([
      'invoice_id' => $invoice->id,
      'description' => 'Consulting Services - 10 hours',
      'quantity' => 10,
      'unit_price' => 550.00,
      'total_price' => 5500.00,
    ]);

    // Test relationships
    $this->assertEquals(2, $invoice->items()->count());
    $this->assertEquals('John Doe', $invoice->customer_name);
    $this->assertEquals('john@example.com', $invoice->customer_email);
    $this->assertEquals('Training Course - Web Development', $invoice->items->first()->description);
    $this->assertEquals(5500.00, $invoice->items->last()->total_price);

    // Test totals
    $this->assertEquals(10500.00, $invoice->subtotal);
    $this->assertEquals(11000.00, $invoice->total_amount);
  }

  public function test_invoice_status_transitions()
  {
    $invoice = Invoice::create([
      'customer_name' => 'Jane Smith',
      'customer_email' => 'jane@example.com',
      'invoice_date' => now()->format('Y-m-d'),
      'status' => 'draft',
      'payment_method' => 'bank_transfer',
      'subtotal' => 5000.00,
      'total_amount' => 5000.00,
      'currency' => 'NGN',
    ]);

    $this->assertEquals('draft', $invoice->status);

    // Test marking as sent
    $invoice->markAsSent();
    $this->assertEquals('sent', $invoice->status);
    $this->assertNotNull($invoice->sent_at);

    // Test confirming bank payment
    $user = User::factory()->create();
    $invoice->confirmBankPayment($user);
    $this->assertEquals('paid', $invoice->status);
    $this->assertNotNull($invoice->paid_at);
    $this->assertNotNull($invoice->bank_payment_confirmed_at);
    $this->assertEquals($user->id, $invoice->confirmed_by);
  }

  public function test_invoice_number_generation()
  {
    $invoice = Invoice::create([
      'customer_name' => 'Test Customer',
      'customer_email' => 'test@example.com',
      'invoice_date' => now()->format('Y-m-d'),
      'status' => 'draft',
      'subtotal' => 1000.00,
      'total_amount' => 1000.00,
      'currency' => 'NGN',
    ]);

    $this->assertNotEmpty($invoice->invoice_number);
    $this->assertStringStartsWith('INV-', $invoice->invoice_number);
    $this->assertMatchesRegularExpression('/^INV-\d{8}-[A-Z0-9]{6}$/', $invoice->invoice_number);
  }

  public function test_invoice_pdf_generation()
  {
    $invoice = Invoice::create([
      'customer_name' => 'PDF Test Customer',
      'customer_email' => 'pdf@example.com',
      'invoice_date' => now()->format('Y-m-d'),
      'status' => 'draft',
      'payment_method' => 'bank_transfer',
      'subtotal' => 1000.00,
      'total_amount' => 1000.00,
      'currency' => 'NGN',
    ]);

    InvoiceItem::create([
      'invoice_id' => $invoice->id,
      'description' => 'Test Service',
      'quantity' => 1,
      'unit_price' => 1000.00,
      'total_price' => 1000.00,
    ]);

    // Generate PDF
    $pdfPath = \App\Services\InvoiceService::generatePdf($invoice);

    $this->assertNotEmpty($pdfPath);
    $this->assertStringContainsString('invoice_', $pdfPath);
    $this->assertStringContainsString('.html', $pdfPath);

    // Check that PDF path was saved to invoice
    $invoice->refresh();
    $this->assertEquals($pdfPath, $invoice->pdf_path);
  }

  public function test_invoice_overdue_check()
  {
    $invoice = Invoice::create([
      'customer_name' => 'Overdue Test',
      'customer_email' => 'overdue@example.com',
      'invoice_date' => now()->format('Y-m-d'),
      'due_date' => now()->subDays(5)->format('Y-m-d'), // 5 days ago
      'status' => 'sent',
      'subtotal' => 1000.00,
      'total_amount' => 1000.00,
      'currency' => 'NGN',
    ]);

    $this->assertTrue($invoice->isOverdue());

    // Test paid invoice is not overdue
    $invoice->markAsPaid();
    $this->assertFalse($invoice->isOverdue());
  }
}
