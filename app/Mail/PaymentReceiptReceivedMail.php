<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptReceivedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Invoice $invoice)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment Receipt Received - ' . $this->invoice->invoice_number);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student.payment-receipt-received', with: [
            'invoice' => $this->invoice,
        ]);
    }
}
