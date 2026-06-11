<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseInvoiceMail extends Mailable
{
    use SerializesModels;

    public $invoice;
    public $course;

    /**
     * Create a new message instance.
     */
    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;

        // Try to find the associated course from invoice items
        $firstItem = $invoice->items->first();
        if ($firstItem && str_contains($firstItem->description, ' - ')) {
            $parts = explode(' - ', $firstItem->description);
            $courseTitle = $parts[0] ?? '';
            $this->course = \App\Models\Course::where('title', $courseTitle)->first();
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Course Registration Invoice - ' . $this->invoice->invoice_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.student.course-invoice',
            with: [
                'invoice' => $this->invoice,
                'course' => $this->course,
                'studentName' => $this->invoice->customer_name,
                'invoiceNumber' => $this->invoice->invoice_number,
                'totalAmount' => $this->invoice->total_amount,
                'dueDate' => $this->invoice->due_date->format('M d, Y'),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
