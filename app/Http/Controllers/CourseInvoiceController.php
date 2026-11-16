<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Services\CourseInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CourseInvoiceController extends Controller
{
    /**
     * Generate invoice for course registration
     */
    public function generateInvoice(Request $request, Course $course)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Please login to generate an invoice'
                ], 401);
            }

            // Validate registration data
            $validatedData = $request->validate([
                'company' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:1000',
                'phone' => 'nullable|string|max:20',
                'payment_method' => 'required|in:bank_transfer',
            ]);

            // Add user data to registration data
            $registrationData = array_merge($validatedData, [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ]);

            // Generate course registration invoice
            $result = CourseInvoiceService::generateCourseInvoice($user, $course, $registrationData);

            if ($result['status']) {
                return response()->json([
                    'status' => true,
                    'invoice' => $result['invoice'],
                    'html' => CourseInvoiceService::displayCourseInvoice($result['invoice']),
                    'message' => 'Course registration invoice generated successfully'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Course invoice generation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to generate invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display standalone invoice page
     */
    public function showInvoice(Request $request, $invoiceNumber)
    {
        // Add comprehensive debugging
        Log::info('=== INVOICE DISPLAY DEBUG START ===', [
            'invoice_number' => $invoiceNumber,
            'request_url' => $request->fullUrl(),
            'request_method' => $request->method(),
            'request_headers' => $request->headers->all(),
            'request_ip' => $request->ip(),
            'timestamp' => now()->toDateTimeString()
        ]);

        try {
            Log::info('Step 1: Starting invoice lookup', ['invoice_number' => $invoiceNumber]);

            $invoice = \App\Models\Invoice::where('invoice_number', $invoiceNumber)
                ->with(['items', 'confirmedBy'])
                ->first();

            Log::info('Step 2: Invoice lookup result', [
                'found' => $invoice !== null,
                'invoice_number' => $invoiceNumber,
                'query_result' => $invoice ? 'Found' : 'Not found'
            ]);

            if (!$invoice) {
                Log::warning('Step 3: Invoice not found', ['invoice_number' => $invoiceNumber]);
                throw new \Exception('Invoice not found: ' . $invoiceNumber);
            }

            Log::info('Step 4: Invoice found', [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'customer_name' => $invoice->customer_name,
                'total_amount' => $invoice->total_amount,
                'item_count' => $invoice->items->count()
            ]);

            Log::info('Step 5: Starting HTML generation');
            $html = CourseInvoiceService::displayCourseInvoice($invoice);

            Log::info('Step 6: HTML generation completed', [
                'html_length' => strlen($html),
                'html_preview' => substr($html, 0, 200) . '...',
                'contains_html_tag' => strpos($html, '<html') !== false,
                'contains_company_name' => strpos($html, 'Albert and Wand Consultancy') !== false
            ]);

            Log::info('Step 7: Preparing response', [
                'content_type' => 'text/html',
                'response_length' => strlen($html)
            ]);

            $response = response($html, 200, [
                'Content-Type' => 'text/html',
            ]);

            Log::info('=== INVOICE DISPLAY DEBUG END ===', [
                'status' => 'success',
                'response_status' => 200,
                'content_length' => strlen($html)
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('=== INVOICE DISPLAY DEBUG ERROR ===', [
                'error_message' => $e->getMessage(),
                'error_class' => get_class($e),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'error_trace' => substr($e->getTraceAsString(), 0, 1000),
                'invoice_number' => $invoiceNumber ?? 'unknown'
            ]);

            // Return detailed error information
            $invoiceNum = $invoiceNumber ?? 'unknown';
            $errorMessage = htmlspecialchars($e->getMessage());
            $errorFile = htmlspecialchars($e->getFile());
            $errorLine = htmlspecialchars((string)$e->getLine());
            $errorTime = now()->toDateTimeString();
            $errorTrace = htmlspecialchars(substr($e->getTraceAsString(), 0, 1000));

            $errorHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Error - Albert and Wand Consultancy</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8f9fa; }
        .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; }
        .error-title { color: #dc3545; margin-bottom: 20px; }
        .error-details { background: #f8f9fa; padding: 15px; border-radius: 4px; margin: 20px 0; font-family: monospace; font-size: 14px; }
        .debug-info { background: #e9ecef; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .invoice-number { font-weight: bold; color: #ffbb10; }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-title">Invoice Display Error</h1>
        <p>We encountered an issue while displaying your invoice.</p>
        <div class="error-details">
            <strong>Error:</strong> {$errorMessage}<br>
            <strong>Invoice Number:</strong> <span class="invoice-number">{$invoiceNum}</span><br>
            <strong>Time:</strong> {$errorTime}
        </div>
        <div class="debug-info">
            <strong>Debug Information:</strong><br>
            File: {$errorFile}<br>
            Line: {$errorLine}<br>
            <strong>Stack Trace:</strong><br>
            <pre style="white-space: pre-wrap; font-size: 12px;">{$errorTrace}</pre>
        </div>
        <p>Please try again or contact support at info@albertandwandconsultancy.com</p>
    </div>
</body>
</html>
HTML;

            return response($errorHtml, 500, [
                'Content-Type' => 'text/html',
            ]);
        }
    }

    /**
     * Handle course registration with invoice payment
     */
    public function handleInvoiceRegistration(Request $request, Course $course)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Please login to register for courses.');
            }

            // Validate registration data
            $validatedData = $request->validate([
                'company' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:1000',
                'phone' => 'nullable|string|max:20',
                'payment_method' => 'required|in:invoice',
            ]);

            // Generate course registration invoice
            $result = CourseInvoiceService::generateCourseInvoice($user, $course, $validatedData);

            if ($result['status']) {
                // Redirect to invoice display page (standalone route)
                return redirect()->route('course.invoice.payment-options', ['invoiceNumber' => $result['invoice']->invoice_number])
                    ->with('success', 'Course registration invoice generated successfully. Please proceed with payment.');
            } else {
                return back()->with('error', 'Failed to generate invoice: ' . $result['message']);
            }
        } catch (\Exception $e) {
            Log::error('Course registration with invoice failed: ' . $e->getMessage());

            return back()->with('error', 'An error occurred while processing your registration.');
        }
    }
}
