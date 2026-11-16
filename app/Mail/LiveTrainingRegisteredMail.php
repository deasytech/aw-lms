<?php

namespace App\Mail;

use App\Models\LiveTrainingRegistration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LiveTrainingRegisteredMail extends Mailable
{
    use SerializesModels;

    public function __construct(public LiveTrainingRegistration $registration)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "You're registered: " . $this->registration->liveTraining->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.live-training.registered', with: [
            'registration' => $this->registration,
            'training' => $this->registration->liveTraining,
        ]);
    }
}
