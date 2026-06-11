<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\User;
use App\Models\Course;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewRegistrationAdminMail extends Mailable
{
    use SerializesModels;

    public $user;
    public $course;
    public $invoice;
    public $registrationData;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Course $course, Invoice $invoice, array $registrationData = [])
    {
        $this->user = $user;
        $this->course = $course;
        $this->invoice = $invoice;
        $this->registrationData = $registrationData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Course Registration - ' . $this->user->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new-registration',
            with: [
                'user' => $this->user,
                'course' => $this->course,
                'invoice' => $this->invoice,
                'registrationData' => $this->registrationData,
                'studentName' => $this->user->name,
                'courseTitle' => $this->course->title,
                'invoiceNumber' => $this->invoice->invoice_number,
                'totalAmount' => $this->invoice->total_amount,
                'registrationDate' => now()->format('M d, Y H:i'),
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
