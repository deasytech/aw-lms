<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    /**
     * Create an invoice for a payment
     */
    /**
     * Create (or reuse an unpaid) invoice for a paid live training so the
     * participant can choose Paystack or bank transfer. Works for guests.
     *
     * @param array{name: string, email: string, phone?: ?string, company?: ?string} $details
     */
    public static function createForLiveTraining(\App\Models\LiveTraining $training, array $details, ?\App\Models\User $user = null): Invoice
    {
        $invoice = Invoice::where('live_training_id', $training->id)
            ->whereRaw('LOWER(customer_email) = ?', [mb_strtolower($details['email'])])
            ->whereIn('status', ['draft', 'sent'])
            ->first();

        if (!$invoice) {
            $price = (float) $training->price;

            $invoice = Invoice::create([
                'user_id' => $user?->id,
                'live_training_id' => $training->id,
                'customer_name' => $details['name'],
                'customer_email' => $details['email'],
                'customer_phone' => $details['phone'] ?? '',
                'customer_company' => $details['company'] ?? '',
                'invoice_date' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'draft',
                'payment_method' => 'bank_transfer',
                'currency' => 'NGN',
                'tax_amount' => 0,
                'subtotal' => $price,
                'total_amount' => $price,
                'notes' => 'Live training registration for ' . $training->title,
                'terms' => 'Payment due within 7 days. Bank transfer details provided below.',
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => \Illuminate\Support\Str::limit($training->title . ' - Live Training', 250, ''),
                'quantity' => 1,
                'unit_price' => $price,
                'total_price' => $price,
            ]);
        }

        $invoice->grantSessionAccess();

        return $invoice;
    }

    public static function create(Payment $payment): Invoice
    {
        $user = $payment->user;
        $payable = $payment->payable;

        return Invoice::create([
            'payment_id' => $payment->id,
            'user_id' => $payment->user_id,
            'course_id' => $payment->payable_type === Course::class ? $payment->payable_id : null,
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'customer_name' => $user?->name ?? ($payment->meta['name'] ?? 'Guest'),
            'customer_email' => $user?->email ?? ($payment->meta['email'] ?? ''),
            'customer_phone' => $user?->phone ?? ($payment->meta['phone'] ?? ''),
            'customer_company' => $user?->company ?? ($payment->meta['company'] ?? ''),
            'invoice_date' => now(),
            'status' => 'paid',
            'payment_method' => 'card',
            'currency' => $payment->currency,
            'subtotal' => $payment->amount,
            'total_amount' => $payment->amount,
            'paid_at' => $payment->paid_at ?? now(),
            'notes' => $payable && isset($payable->title) ? 'Payment for ' . $payable->title : null,
        ]);
    }

    /**
     * Generate invoice PDF and store it
     */
    public static function generatePdf(Invoice $invoice): string
    {
        // For now, we'll create a comprehensive HTML template
        // In a real application, you'd use a PDF library like dompdf or snappy
        $html = self::generateInvoiceHtml($invoice);

        $filename = "invoice_{$invoice->invoice_number}.html";
        $path = "invoices/{$filename}";

        Storage::put("public/{$path}", $html);

        $invoice->update(['pdf_path' => $path]);

        return $path;
    }

    /**
     * Generate comprehensive invoice HTML content
     */
    public static function generateInvoiceHtml(Invoice $invoice): string
    {
        // Ensure items relationship is loaded
        $items = $invoice->items()->get();
        $date = $invoice->invoice_date->format('Y-m-d');
        $dueDate = $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A';
        $subtotal = $invoice->subtotal;
        $taxAmount = $invoice->tax_amount;
        $discountAmount = $invoice->discount_amount;
        $totalAmount = $invoice->total_amount;
        $customerName = $invoice->customer_name;
        $customerEmail = $invoice->customer_email;
        $customerPhone = $invoice->customer_phone;
        $customerCompany = $invoice->customer_company;
        $customerAddress = $invoice->customer_address;
        $invoiceNumber = $invoice->invoice_number;
        $status = ucfirst($invoice->status);
        $paymentMethod = ucfirst(str_replace('_', ' ', $invoice->payment_method));
        $notes = $invoice->notes;
        $terms = $invoice->terms;

        $bankDetails = self::getBankDetails();

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>Invoice {$invoiceNumber}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #333; }
        .header { border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; overflow: hidden; }
        .invoice-info { float: right; text-align: right; }
        .customer-info { margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 5px; }
        .items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items th, .items td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .items th { background-color: #f5f5f5; font-weight: bold; }
        .items td { vertical-align: top; }
        .totals { width: 300px; margin-left: auto; }
        .totals table { width: 100%; border-collapse: collapse; }
        .totals td { padding: 8px; text-align: right; }
        .total-row { font-weight: bold; font-size: 16px; border-top: 2px solid #333; }
        .footer { margin-top: 50px; font-size: 12px; color: #666; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 3px; font-weight: bold; }
        .status-paid { background: #d4edda; color: #155724; }
        .status-sent { background: #d1ecf1; color: #0c5460; }
        .status-draft { background: #f8d7da; color: #721c24; }
        .bank-details { background: #e8f4f8; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .company-info { float: left; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h1>Albert and Wand Consultancy</h1>
            <p>Professional Training & Consultancy Services</p>
        </div>
        <div class="invoice-info">
            <h2>Invoice {$invoiceNumber}</h2>
            <p>Date: {$date}</p>
            <p>Due Date: {$dueDate}</p>
            <p>Status: <span class="status status-{$invoice->status}">{$status}</span></p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="customer-info">
        <h3>Bill To:</h3>
        <p><strong>{$customerName}</strong></p>
        <p>{$customerEmail}</p>
        <p>{$customerPhone}</p>
        <p>{$customerCompany}</p>
        <p>{$customerAddress}</p>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
HTML;

        foreach ($items as $item) {
            $description = $item->description;
            $quantity = $item->quantity;
            $unitPrice = $item->unit_price;
            $totalPrice = $item->total_price;

            $html .= '            <tr>' . PHP_EOL;
            $html .= '                <td>' . $description . '</td>' . PHP_EOL;
            $html .= '                <td>' . $quantity . '</td>' . PHP_EOL;
            $html .= '                <td>₦' . $unitPrice . '</td>' . PHP_EOL;
            $html .= '                <td>₦' . $totalPrice . '</td>' . PHP_EOL;
            $html .= '            </tr>' . PHP_EOL;
        }

        $html .= <<<HTML
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td>₦{$subtotal}</td>
            </tr>
            <tr>
                <td>Tax:</td>
                <td>₦{$taxAmount}</td>
            </tr>
            <tr>
                <td>Discount:</td>
                <td>-₦{$discountAmount}</td>
            </tr>
            <tr class="total-row">
                <td>Total:</td>
                <td>₦{$totalAmount}</td>
            </tr>
        </table>
    </div>

HTML;

        if ($paymentMethod) {
            $html .= <<<HTML
    <p><strong>Payment Method:</strong> {$paymentMethod}</p>
HTML;
        }

        if ($invoice->payment_method === 'bank_transfer') {
            $html .= <<<HTML
    <div class="bank-details">
        <h4>Bank Transfer Details:</h4>
        <p><strong>Bank Name:</strong> {$bankDetails['bank_name']}</p>
        <p><strong>Account Name:</strong> {$bankDetails['account_name']}</p>
        <p><strong>Account Number:</strong> {$bankDetails['account_number']}</p>
        <p><strong>Reference:</strong> {$invoiceNumber}</p>
    </div>
HTML;
        }

        if ($notes) {
            $html .= <<<HTML
    <div style="margin-top: 30px;">
        <h4>Notes:</h4>
        <p>{$notes}</p>
    </div>
HTML;
        }

        if ($terms) {
            $html .= <<<HTML
    <div style="margin-top: 20px;">
        <h4>Terms & Conditions:</h4>
        <p>{$terms}</p>
    </div>
HTML;
        }

        $html .= <<<HTML
    <div class="footer">
        <p>Thank you for your business!</p>
        <p>If you have any questions about this invoice, please contact us.</p>
        <p>This invoice was generated on {$date}</p>
    </div>
</body>
</html>
HTML;

        return $html;
    }

    public static function getBankDetails(): array
    {
        return [
            'bank_name' => 'ZENITH BANK',
            'account_name' => 'ALBERT AND WAND CONSULTANCY AND PROCUREMENT SERVICES LTD',
            'account_number' => '1311564535',
        ];
    }

    public static function getByNumber(string $invoiceNumber): ?Invoice
    {
        return Invoice::where('invoice_number', $invoiceNumber)
            ->with(['items', 'confirmedBy'])
            ->first();
    }

    public static function getUserInvoices(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return Invoice::where('customer_email', $user->email)
            ->with(['items', 'confirmedBy'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public static function getByDateRange(\Carbon\Carbon $startDate, \Carbon\Carbon $endDate): \Illuminate\Database\Eloquent\Collection
    {
        return Invoice::whereBetween('invoice_date', [$startDate, $endDate])
            ->with(['items', 'confirmedBy'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public static function sendToCustomer(Invoice $invoice): bool
    {
        try {
            if (!$invoice->pdf_path) {
                self::generatePdf($invoice);
            }

            // Validate required data
            if (empty($invoice->customer_email)) {
                Log::warning('Cannot send invoice: customer email is empty');
                return false;
            }

            if (empty($invoice->customer_name)) {
                Log::warning('Cannot send invoice: customer name is empty');
                return false;
            }

            // Build the full file path - handle the correct storage path
            $filePath = storage_path("app/private/public/{$invoice->pdf_path}");

            // Check if file exists
            if (!file_exists($filePath)) {
                Log::error('Invoice PDF file not found: ' . $filePath);
                return false;
            }

            // Build email content
            $emailContent = "Dear {$invoice->customer_name},\n\n";
            $emailContent .= "Please find attached your invoice #{$invoice->invoice_number}.\n\n";
            $emailContent .= "Total Amount: ₦{$invoice->total_amount}\n";
            $emailContent .= "Due Date: " . ($invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A') . "\n\n";
            $emailContent .= "Thank you for your business!\n\n";
            $emailContent .= "Best regards,\nAlbert and Wand Consultancy";

            Mail::raw($emailContent, function ($message) use ($invoice, $filePath) {
                $message->to($invoice->customer_email)
                    ->subject("Invoice #{$invoice->invoice_number} - Albert and Wand Consultancy")
                    ->attach($filePath, [
                        'as' => "invoice_{$invoice->invoice_number}.html",
                        'mime' => 'text/html',
                    ]);
            });

            if (!empty($invoice->customer_phone)) {
                TwilioSmsService::send(
                    $invoice->customer_phone,
                    "Your invoice #{$invoice->invoice_number} has been sent. Total amount: ₦{$invoice->total_amount}."
                );
            }

            $invoice->markAsSent();

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send invoice email: ' . $e->getMessage());
            Log::error('Exception trace: ' . $e->getTraceAsString());
            return false;
        }
    }

    public static function delete(Invoice $invoice): bool
    {
        if ($invoice->pdf_path && Storage::exists("public/{$invoice->pdf_path}")) {
            Storage::delete("public/{$invoice->pdf_path}");
        }

        $invoice->items()->delete();

        return $invoice->delete();
    }
}
