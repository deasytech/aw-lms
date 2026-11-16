<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminReceiptUploadedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Invoice $invoice)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment receipt uploaded - ' . $this->invoice->invoice_number);
    }

    public function content(): Content
    {
        try {
            $adminUrl = \App\Filament\Resources\InvoiceResource::getUrl('index');
        } catch (\Throwable $e) {
            $adminUrl = url('/');
        }

        $training = $this->invoice->liveTraining;

        return new Content(view: 'emails.admin.receipt-uploaded', with: [
            'invoice' => $this->invoice,
            'for' => $training ? 'Live training: ' . $training->title : ($this->invoice->items->first()->description ?? 'Course registration'),
            'adminUrl' => $adminUrl,
            'receiptUrl' => route('course.invoice.receipt.show', ['invoiceNumber' => $this->invoice->invoice_number]),
        ]);
    }
}
