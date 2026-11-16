<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use App\Models\Payment;
use App\Mail\CourseInvoiceMail;
use App\Mail\NewRegistrationAdminMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CourseInvoiceService
{
    /**
     * Generate an invoice for course registration
     */
    public static function generateCourseInvoice(User $user, Course $course, array $registrationData): array
    {
        try {
            // Calculate pricing with VAT
            $coursePrice = $course->price ?? 0;
            $vatRate = 0.075; // 7.5% VAT
            $taxAmount = $coursePrice * $vatRate; // Calculate VAT
            $subtotal = $coursePrice;
            $totalAmount = $subtotal + $taxAmount;

            // Create invoice with course registration details
            $invoice = Invoice::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone ?? '',
                'customer_company' => $registrationData['company'] ?? '',
                'customer_address' => $registrationData['address'] ?? '',
                'invoice_date' => now(),
                'due_date' => now()->addDays(7), // 7 days to pay
                'status' => 'draft',
                'payment_method' => 'bank_transfer',
                'currency' => 'NGN',
                'tax_amount' => $taxAmount,
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'notes' => 'Course registration invoice for ' . $course->title,
                'terms' => 'Payment due within 7 days. Bank transfer details provided below.',
            ]);

            // Add course as invoice item (limit description length including title)
            $titlePrefix = $course->title . ' - ';
            $maxDescriptionLength = 255 - strlen($titlePrefix);
            $courseDescription = $course->description;

            if (strlen($courseDescription) > $maxDescriptionLength) {
                $courseDescription = substr($courseDescription, 0, $maxDescriptionLength - 3) . '...';
            }

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $titlePrefix . $courseDescription,
                'quantity' => 1,
                'unit_price' => $coursePrice,
                'total_price' => $subtotal,
            ]);

            // Generate PDF for the invoice
            $pdfPath = InvoiceService::generatePdf($invoice);

            // Send emails after successful invoice generation using EmailService
            try {
                Log::info('Preparing course registration emails', [
                    'invoice_number' => $invoice->invoice_number,
                    'student_email' => $user->email,
                    'admin_to' => 'maureenimade@albertandwandconsultancy.com',
                    'admin_cc' => 'damolaakinlabi@albertandwandconsultancy.com',
                ]);

                // Send invoice email to student
                $studentEmailResult = EmailService::sendCourseInvoiceEmail($invoice, $user->email);
                if ($studentEmailResult['status']) {
                    Log::info('Student invoice email sent successfully', [
                        'invoice_number' => $invoice->invoice_number,
                        'recipient' => $user->email,
                    ]);
                } else {
                    Log::warning('Failed to send student invoice email', [
                        'invoice_number' => $invoice->invoice_number,
                        'error' => $studentEmailResult['message'],
                    ]);
                }

                // Send notification email to admin with CC
                $adminEmailResult = EmailService::sendAdminRegistrationNotification($user, $course, $invoice, $registrationData);
                if ($adminEmailResult['status']) {
                    Log::info('Admin registration notification sent successfully', [
                        'invoice_number' => $invoice->invoice_number,
                        'admin_to' => 'maureenimade@albertandwandconsultancy.com',
                        'admin_cc' => 'damolaakinlabi@albertandwandconsultancy.com',
                    ]);
                } else {
                    Log::warning('Failed to send admin registration notification', [
                        'invoice_number' => $invoice->invoice_number,
                        'error' => $adminEmailResult['message'],
                    ]);
                }

                Log::info('Email process completed for invoice ' . $invoice->invoice_number);
            } catch (\Exception $e) {
                Log::error('Failed to send emails for invoice ' . $invoice->invoice_number . ': ' . $e->getMessage());
                // Don't fail the invoice generation if emails fail
            }

            return [
                'status' => true,
                'invoice' => $invoice,
                'pdf_path' => $pdfPath,
                'message' => 'Course registration invoice generated successfully',
            ];
        } catch (\Exception $e) {
            Log::error('Failed to generate course registration invoice: ' . $e->getMessage());
            return [
                'status' => false,
                'invoice' => null,
                'pdf_path' => null,
                'message' => 'Failed to generate invoice: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Display invoice for course registration with clean UI
     */
    public static function displayCourseInvoice(Invoice $invoice): string
    {
        // Generate professional HTML invoice for frontend display
        return self::generateCourseInvoiceHtml($invoice);
    }

    /**
     * Generate professional HTML invoice for frontend display
     */
    private static function generateCourseInvoiceHtml(Invoice $invoice): string
    {
        $firstItem = $invoice->items->first();
        $course = null;
        // Try to find the associated course from invoice items
        if ($firstItem) {
            if (str_contains($firstItem->description, ' - ')) {
                $parts = explode(' - ', $firstItem->description);
                $courseTitle = $parts[0] ?? '';
                // Try to find the course by title
                $course = Course::where('title', $courseTitle)->first();
            }
        }
        $coursesUrl = route('courses.index');

        $date = $invoice->invoice_date->format('Y-m-d');
        $dueDate = $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A';
        $subtotal = $invoice->subtotal;
        $taxAmount = $invoice->tax_amount;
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

        $bankDetails = InvoiceService::getBankDetails();

        $logoUrl = asset('assets/images/logo/logo.png');

        // The invoice page is the Bank Transfer page; Paystack lives on the
        // separate payment-options page. Link back there while unpaid.
        $payNowHtml = '';
        $receiptHtml = '';
        $viewer = \Illuminate\Support\Facades\Auth::user();
        $isOwner = $invoice->isAccessibleBy($viewer);

        if ($invoice->status !== 'paid' && ($invoice->course_id || $invoice->live_training_id) && $isOwner) {
            $optionsUrl = route('course.invoice.payment-options', ['invoiceNumber' => $invoice->invoice_number]);
            $payNowHtml = <<<HTML
                    <a href="{$optionsUrl}" class="btn btn-secondary header-pay-btn">
                        <span>↩</span> Change payment method
                    </a>
HTML;
        }

        if ($isOwner) {
            $flash = '';
            foreach (['success' => '#198754', 'error' => '#dc3545'] as $key => $color) {
                if (session($key)) {
                    $flash .= '<p style="color:' . $color . ';font-weight:600;">' . e(session($key)) . '</p>';
                }
            }
            if ($errors = session('errors')) {
                foreach ($errors->all() as $message) {
                    $flash .= '<p style="color:#dc3545;font-weight:600;">' . e($message) . '</p>';
                }
            }

            $existing = '';
            if ($invoice->receipt_path) {
                $viewUrl = route('course.invoice.receipt.show', ['invoiceNumber' => $invoice->invoice_number]);
                $uploadedAt = $invoice->receipt_uploaded_at?->format('M d, Y g:i A');
                $existing = '<p>Receipt received' . ($uploadedAt ? " on {$uploadedAt}" : '') . ' (<a href="' . $viewUrl . '" target="_blank">view</a>). Awaiting verification — we will confirm within 48 hours. You can upload a new file to replace it.</p>';
            }

            if ($invoice->status !== 'paid') {
                $uploadUrl = route('course.invoice.receipt.upload', ['invoiceNumber' => $invoice->invoice_number]);
                $csrf = csrf_token();
                $receiptHtml = <<<HTML
            <div class="payment-instructions" style="margin-top:20px;">
                <h4>Upload Payment Receipt</h4>
                {$flash}
                {$existing}
                <p>After making your transfer, upload your receipt (JPG, PNG or PDF, max 5MB) so we can verify your payment.</p>
                <form method="POST" action="{$uploadUrl}" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{$csrf}">
                    <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" required style="margin:8px 0;">
                    <br>
                    <button type="submit" class="btn btn-primary" style="cursor:pointer;">Upload Receipt</button>
                </form>
            </div>
HTML;
            }
        }

        // Generate items HTML
        $itemsHtml = '';
        foreach ($invoice->items as $item) {
            $itemsHtml .= <<<HTML
            <tr>
                <td>{$item->description}</td>
                <td>{$item->quantity}</td>
                <td>₦{$item->unit_price}</td>
                <td>₦{$item->total_price}</td>
            </tr>
HTML;
        }

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Invoice - {$invoiceNumber}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
            padding: 20px;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .invoice-header {
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            color: #333;
            padding: 30px;
            position: relative;
        }
        
        .invoice-header h1 {
            font-size: 2.5rem;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        .invoice-number {
            font-size: 0.9rem;
            color: #333;
            text-transform: uppercase;
        }
        
        .invoice-status {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 25px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(255, 255, 255, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.5);
            color: #333;
        }
        
        .invoice-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .invoice-header-right {
            text-align: right;
        }
        
        .invoice-body {
            padding: 40px;
        }
        
        .invoice-header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .company-info {
            text-align: left;
        }
        
        .company-logo {
            max-width: 200px;
            max-height: 60px;
            object-fit: contain;
        }

        .header-pay-now {
            margin-top: 15px;
        }

        .header-pay-btn {
            padding: 10px 18px;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .company-info h2 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .company-info p {
            color: #525155;
            font-size: 1rem;
            margin: 0;
        }
        
        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .invoice-info {
            background: #f5f5f5;
            padding: 20px 20px 10px 20px;
            border-radius: 10px;
            border-left: 4px solid #d5d5d5;
        }
        
        .invoice-info h3 {
            color: #525155;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .invoice-info p {
            margin: 3px 0;
            font-size: 12px;
        }
        
        .invoice-info strong {
            color: #525155;
            font-weight: 600;
        }
        
        .customer-info {
            background: #fff;
            padding: 20px 20px 10px 20px;
            border-radius: 10px;
            border: 0px solid #525155;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        .customer-info h3 {
            color: #525155;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .customer-info p {
            margin: 3px 0;
            font-size: 12px;
        }
        
        .customer-info strong {
            color: #ffbb10;
            font-weight: 600;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .items-table thead {
            /**background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);*/
            color: #333;
            background-color: #525155;
        }
        
        .items-table th {
            padding: 5px 20px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
            color: #fff;
        }
        
        .items-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #fff8e1;
            font-size: 12px;
            line-height: 24px;
        }
        
        .items-table tbody tr:hover {
            background: #fff8e1;
        }
        
        .totals-section {
            background: #fdf9e9;
            padding: 0px;
            border-radius: 10px;
            margin: 10px 0;
            /**border: 2px solid #fff8e1;*/
        }
        
        .totals-table {
            width: 100%;
            max-width: 200px;
            margin-left: auto;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 5px 10px;
            border-bottom: 0px solid #fff;
            font-size: 12px;
            line-height: 24px;
            font-weight: 800;
        }
        
        .totals-table .total-row {
            font-weight: 700;
            font-size: 18px;
            color: #000;
            /**border-top: 2px solid #525155;*/
            border-bottom: none;
            background-color: #ffbb10;
        }
        
        .bank-details {
            padding: 15px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .bank-details h4 {
            font-size: 0.8rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .bank-details p {
            margin: 8px 0;
            font-size: 12px;
        }
        
        .bank-details strong {
            color: #ffbb10;
            font-weight: 600;
            font-size: 12px;
        }
        
        .footer {
            text-align: center;
            padding: 30px;
            background: #ffbb10;
            color: #333;
            margin-top: 40px;
            border-radius: 0 0 12px 12px;
        }
        
        .footer p {
            margin: 5px 0;
            font-size: 0.9rem;
            color: #333;
            opacity: 0.9;
        }
        
        .back-link {
            text-align: center;
            margin: 30px 0 10px;
        }

        .back-link a {
            display: inline-block;
            padding: 12px 30px;
            background: #525155;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            background: #6c757d;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(82, 81, 85, 0.4);
        }

        .payment-instructions {
            background: #fff8e1;
            border: 2px solid #ffbb10;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .payment-instructions h4 {
            color: #ffbb10;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        
        .payment-instructions p {
            color: #ffbb10;
            margin: 5px 0;
            font-size: 0.95rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            color: #333;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #ffcc33 0%, #ffbb10 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 187, 16, 0.4);
        }
        
        .btn-secondary {
            background: #525155;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .status-draft {
            background: #6c757d;
            color: white;
        }
        
        .status-sent {
            background: #17a2b8;
            color: white;
        }
        
        .status-paid {
            background: #28a745;
            color: white;
        }
        
        @media (max-width: 768px) {
            .invoice-container {
                margin: 10px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            }
            
            /* Responsive invoice header */
            .invoice-header {
                padding: 20px 15px;
                text-align: center;
            }
            
            .invoice-header h1 {
                font-size: 1.8rem;
                margin-bottom: 8px;
            }
            
            .invoice-number {
                font-size: 1rem;
                margin-bottom: 8px;
            }
            
            .invoice-status {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
            
            .invoice-header-content {
                flex-direction: column;
                gap: 20px;
                margin-bottom: 15px;
            }
            
            .company-info {
                text-align: center;
                width: 100%;
            }
            
            .company-info h2 {
                font-size: 1.5rem;
                margin-bottom: 3px;
            }
            
            .company-info p {
                font-size: 0.9rem;
            }
            
            .invoice-body {
                padding: 20px 15px;
            }
            
            .invoice-details {
                grid-template-columns: 1fr;
                gap: 15px;
                margin-bottom: 25px;
            }
            
            .invoice-info,
            .customer-info {
                padding: 15px;
                border-radius: 8px;
            }
            
            .invoice-info h3,
            .customer-info h3 {
                font-size: 1.1rem;
                margin-bottom: 12px;
            }
            
            .invoice-info p,
            .customer-info p {
                margin: 3px 0;
                font-size: 12px;
            }
            
            .course-details {
                padding: 20px 15px;
                margin-bottom: 20px;
                border-radius: 8px;
            }
            
            .course-details h3 {
                font-size: 1.2rem;
                margin-bottom: 12px;
            }
            
            .course-details p {
                margin: 8px 0;
                font-size: 0.95rem;
                line-height: 1.5;
            }
            
            /* Responsive items table */
            .items-table {
                margin: 20px 0;
                border-radius: 8px;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
                overflow-x: auto;
                display: block;
                width: 100%;
            }
            
            .items-table thead {
                display: table-header-group;
            }
            
            .items-table tbody {
                display: table-row-group;
            }
            
            .items-table tr {
                display: table-row;
            }
            
            .items-table th,
            .items-table td {
                padding: 10px 12px;
                font-size: 0.85rem;
                white-space: nowrap;
                min-width: 80px;
            }
            
            .items-table th {
                font-size: 0.8rem;
                position: sticky;
                top: 0;
                background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
                z-index: 1;
            }
            
            .items-table td:first-child {
                white-space: normal;
                min-width: 120px;
                max-width: 200px;
                word-wrap: break-word;
            }
            
            .totals-section {
                padding: 20px 15px;
                margin: 20px 0;
                border-radius: 8px;
            }
            
            .totals-table {
                max-width: 100%;
            }
            
            .totals-table td {
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            
            .totals-table .total-row {
                font-size: 1.1rem;
            }
            
            .bank-details {
                padding: 20px 15px;
                margin: 20px 0;
                border-radius: 8px;
            }
            
            .bank-details h4 {
                font-size: 1.1rem;
                margin-bottom: 12px;
            }
            
            .bank-details p {
                margin: 6px 0;
                font-size: 0.9rem;
            }
            
            .payment-instructions {
                padding: 15px;
                margin: 15px 0;
                border-radius: 8px;
            }
            
            .payment-instructions h4 {
                font-size: 1rem;
                margin-bottom: 8px;
            }
            
            .payment-instructions p {
                margin: 4px 0;
                font-size: 0.85rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
                gap: 10px;
                margin-top: 20px;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
                padding: 10px 16px;
                font-size: 0.9rem;
                justify-content: center;
            }
            
            .footer {
                padding: 20px 15px;
                border-radius: 0 0 8px 8px;
            }
            
            .footer p {
                margin: 4px 0;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
                font-size: 14px;
            }
            
            .invoice-header {
                padding: 15px 10px;
            }
            
            .invoice-header h1 {
                font-size: 1.5rem;
            }
            
            .invoice-number {
                font-size: 0.9rem;
            }
            
            .invoice-body {
                padding: 15px 10px;
            }
            
            .company-info h2 {
                font-size: 1.3rem;
            }
            
            .course-details h3,
            .invoice-info h3,
            .customer-info h3,
            .bank-details h4 {
                font-size: 1rem;
            }
            
            .items-table th,
            .items-table td {
                padding: 8px 10px;
                font-size: 0.8rem;
            }
            
            .totals-table td {
                padding: 6px 8px;
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 8px 12px;
                font-size: 0.85rem;
            }
        }

        /* Print styles for better mobile printing */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 12px !important;
            }
            
            .invoice-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            
            .invoice-header {
                background: #ffbb10 !important;
                color: #333 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .action-buttons {
                display: none !important;
            }
            
            .items-table thead {
                background: #ffbb10 !important;
                color: #333 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .totals-table .total-row {
                color: #ffbb10 !important;
                border-top: 2px solid #ffbb10 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        /* Touch-friendly improvements */
        @media (hover: none) and (pointer: coarse) {
            .btn {
                min-height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .invoice-status,
            .status-badge {
                min-height: 32px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="invoice-header-content">
                <div class="company-info">
                    <img src="{$logoUrl}" alt="Albert and Wand Consultancy" class="company-logo">
                    <div class="header-pay-now">
{$payNowHtml}
                    </div>
                </div>
                <div class="invoice-header-right">
                    <h1>INVOICE</h1>
                    <div class="invoice-number">INVOICE #: {$invoiceNumber}</div>
                    <div class="invoice-status status-{$invoice->status}">{$status}</div>
                </div>
            </div>
        </div>

        <div class="invoice-body">
            <div class="invoice-details">
                <div class="invoice-info">
                    <h3>Invoice Details</h3>
                    <p><strong>Invoice Date:</strong> {$date}</p>
                    <p><strong>Due Date:</strong> {$dueDate}</p>
                    <p><strong>Payment Method:</strong> {$paymentMethod}</p>
                    <p><strong>Currency:</strong> {$invoice->currency}</p>
                </div>

                <div class="customer-info">
                    <h3>Bill To</h3>
                    <p><strong>{$customerName}</strong></p>
                    <p>{$customerEmail}</p>
                    <p>{$customerPhone}</p>
                    <p>{$customerCompany}</p>
                    <p>{$customerAddress}</p>
                </div>
            </div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    {$itemsHtml}
                </tbody>
            </table>

            <div class="totals-section">
                <div style="display: flex; gap: 30px; align-items: flex-start;">
                    <!-- Bank Details on Left Side -->
                    <div class="bank-details" style="flex: 1; margin: 0;">
                        <h4>Bank Transfer Details</h4>
                        <p><strong>Bank Name:</strong> {$bankDetails['bank_name']}</p>
                        <p><strong>Account Name:</strong> {$bankDetails['account_name']}</p>
                        <p><strong>Account Number:</strong> {$bankDetails['account_number']}</p>
                        <p><strong>Reference:</strong> {$invoiceNumber}</p>
                        <p><strong>Amount:</strong> ₦{$totalAmount}</p>
                    </div>
                    
                    <!-- Totals on Right Side -->
                    <div style="flex: 0 0 auto;">
                        <table class="totals-table">
                            <tr>
                                <td><strong>Subtotal:</strong></td>
                                <td>₦{$subtotal}</td>
                            </tr>
                            <tr>
                                <td><strong>Tax:</strong></td>
                                <td>₦{$taxAmount}</td>
                            </tr>
                            <tr class="total-row">
                                <td><strong>Total:</strong></td>
                                <td>₦{$totalAmount}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

HTML;

        if ($notes) {
            $html .= <<<HTML
            <div style="margin-top: 20px;">
                <h4>Notes</h4>
                <p>{$notes}</p>
            </div>
HTML;
        }

        if ($terms) {
            $html .= <<<HTML
            <div style="margin-top: 20px;">
                <h4>Terms & Conditions</h4>
                <p>{$terms}</p>
            </div>
HTML;
        }

        $html .= <<<HTML
            <div class="payment-instructions">
                <h4>Payment Instructions</h4>
                <p><strong>Important:</strong> Please make payment within 7 days to secure your course registration.</p>
                <p>Use the invoice number ({$invoiceNumber}) as payment reference when making bank transfer.</p>
                <p>Send payment confirmation to: info@albertandwandconsultancy.com</p>
            </div>

            {$receiptHtml}

            <!-- <div class="action-buttons">
                <a href="#" class="btn btn-primary" onclick="window.print(); return false;">
                    <span>🖨️</span> Print Invoice
                </a>
                <a href="#" class="btn btn-secondary" onclick="window.location.href='mailto:info@albertandwandconsultancy.com?subject=Payment Confirmation for Invoice {$invoiceNumber}&body=Hello, I have made payment for invoice {$invoiceNumber}. Please confirm receipt.'; return false;">
                    <span>📧</span> Confirm Payment
                </a>
            </div> -->

            <div class="back-link">
                <a href="{$coursesUrl}">← Back to Courses</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>Albert and Wand Consultancy</strong></p>
            <p>ADDRESS: 6th floor NumberOne,<br>1, Akin Adesola Street,<br>Victoria Island Lagos.</p>
            <p>PHONE: +234 70 3557 1646 | E-MAIL: info@albertandwandconsultancy.com</p>
            <p>WEBSITE: www.albertandwandconsultancy.com</p>
            <p style="margin-top: 15px; font-size: 0.8rem; opacity: 0.8;">Thank you for choosing Albert and Wand Consultancy!</p>
            <p style="font-size: 0.8rem; opacity: 0.8;">This invoice was generated on {$date}</p>
        </div>
    </div>
</body>
</html>
HTML;

        return $html;
    }
}
