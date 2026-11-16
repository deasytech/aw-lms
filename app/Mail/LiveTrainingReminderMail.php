<?php

namespace App\Mail;

use App\Models\LiveTrainingRegistration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LiveTrainingReminderMail extends Mailable
{
    use SerializesModels;

    /** @param int $hoursBefore 24 or 1 */
    public function __construct(public LiveTrainingRegistration $registration, public int $hoursBefore)
    {
    }

    public function envelope(): Envelope
    {
        $title = $this->registration->liveTraining->title;

        return new Envelope(
            subject: $this->hoursBefore >= 24
                ? "Reminder: {$title} starts in 24 hours"
                : "Starting soon: {$title} begins in 1 hour",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.live-training.reminder', with: [
            'registration' => $this->registration,
            'training' => $this->registration->liveTraining,
            'hoursBefore' => $this->hoursBefore,
        ]);
    }
}
