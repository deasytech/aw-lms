<?php

namespace App\Http\Controllers;

use App\Mail\AdminReceiptUploadedMail;
use App\Mail\PaymentReceiptReceivedMail;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class InvoicePaymentController extends Controller
{
    /**
     * Step 1 of paying an invoice: choose Paystack or Bank Transfer.
     */
    public function options(string $invoiceNumber)
    {
        $invoice = $this->ownedInvoice($invoiceNumber);

        if ($invoice->status === 'paid') {
            return redirect()->route('course.invoice.show', ['invoiceNumber' => $invoice->invoice_number])
                ->with('success', 'This invoice has already been paid.');
        }

        return view('payments.options', ['invoice' => $invoice->load('items')]);
    }

    /**
     * Upload proof of a bank transfer against an invoice.
     */
    public function uploadReceipt(Request $request, string $invoiceNumber)
    {
        $invoice = $this->ownedInvoice($invoiceNumber);

        if ($invoice->status === 'paid') {
            return back()->with('error', 'This invoice has already been paid.');
        }

        $request->validate([
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'receipt.required' => 'Please choose your payment receipt to upload.',
            'receipt.mimes' => 'The receipt must be a JPG, PNG or PDF file.',
            'receipt.max' => 'The receipt may not be larger than 5MB.',
        ]);

        $file = $request->file('receipt');
        $oldPath = $invoice->receipt_path;
        $path = $file->store('payment-receipts/' . $invoice->id, 'local');

        $invoice->forceFill([
            'receipt_path' => $path,
            'receipt_original_name' => $file->getClientOriginalName(),
            'receipt_uploaded_at' => now(),
            'payment_method' => 'bank_transfer',
        ]);

        // A draft invoice with proof of payment is now awaiting admin
        // verification, which is what the "Confirm Bank Payment" action expects.
        if ($invoice->status === 'draft') {
            $invoice->status = 'sent';
            $invoice->sent_at = now();
        }

        $invoice->save();

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('local')->delete($oldPath);
        }

        try {
            Mail::to($invoice->customer_email)->send(new PaymentReceiptReceivedMail($invoice));
        } catch (\Throwable $e) {
            Log::error('Failed to send payment receipt acknowledgement', [
                'invoice_number' => $invoice->invoice_number,
                'error' => $e->getMessage(),
            ]);
        }

        // Alert the admin team so the receipt can be reviewed and verified.
        try {
            Mail::to('maureenimade@albertandwandconsultancy.com')
                ->cc('damolaakinlabi@albertandwandconsultancy.com')
                ->send(new AdminReceiptUploadedMail($invoice));
        } catch (\Throwable $e) {
            Log::error('Failed to send admin receipt alert', [
                'invoice_number' => $invoice->invoice_number,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Payment receipt uploaded. We will verify it and confirm within 48 hours.');
    }

    /**
     * Stream an uploaded receipt to the invoice owner or an admin.
     */
    public function showReceipt(string $invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();
        $user = Auth::user();

        abort_unless(($user && $user->role === 'admin') || $invoice->isAccessibleBy($user), 403);
        abort_unless($invoice->receipt_path && Storage::disk('local')->exists($invoice->receipt_path), 404);

        return Storage::disk('local')->response(
            $invoice->receipt_path,
            $invoice->receipt_original_name ?: basename($invoice->receipt_path),
        );
    }

    protected function ownedInvoice(string $invoiceNumber): Invoice
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        abort_unless($invoice->isAccessibleBy(Auth::user()), 403);

        return $invoice;
    }
}
