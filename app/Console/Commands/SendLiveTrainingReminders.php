<?php

namespace App\Console\Commands;

use App\Mail\LiveTrainingReminderMail;
use App\Models\LiveTrainingRegistration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendLiveTrainingReminders extends Command
{
    protected $signature = 'live-trainings:send-reminders';

    protected $description = 'Email registered participants 24 hours and 1 hour before a live training starts';

    public function handle(): int
    {
        $sent = $this->send(24) + $this->send(1);

        $this->info("Sent {$sent} live training reminder(s).");

        return self::SUCCESS;
    }

    /**
     * Reminders are tracked per registration, so each person gets each
     * reminder once even if the scheduler is delayed or runs repeatedly.
     */
    protected function send(int $hoursBefore): int
    {
        $column = $hoursBefore >= 24 ? 'reminder_24h_sent_at' : 'reminder_1h_sent_at';
        $now = now();
        $windowEnd = $now->copy()->addHours($hoursBefore);

        $query = LiveTrainingRegistration::query()
            ->whereNull($column)
            ->where('attendance_status', '!=', 'cancelled')
            ->whereHas('liveTraining', function ($q) use ($now, $windowEnd, $hoursBefore) {
                $q->where('start_time', '>', $now)->where('start_time', '<=', $windowEnd);

                // Don't send "24 hours" if the session is nearly here — the 1h
                // reminder covers that.
                if ($hoursBefore >= 24) {
                    $q->where('start_time', '>', $now->copy()->addHours(2));
                }

                $q->whereNotIn('status', ['cancelled', 'completed']);
            })
            ->with(['liveTraining', 'user']);

        $count = 0;

        $query->each(function (LiveTrainingRegistration $registration) use ($hoursBefore, $column, &$count) {
            // Someone who registered inside the 24h window just got their
            // confirmation; a "24 hours" reminder would be inaccurate.
            if ($hoursBefore >= 24 && $registration->created_at->greaterThan($registration->liveTraining->start_time->copy()->subHours(24))) {
                $registration->forceFill([$column => now()])->saveQuietly();
                return;
            }

            $email = $registration->participant_email;

            if (!$email) {
                return;
            }

            try {
                Mail::to($email)->send(new LiveTrainingReminderMail($registration, $hoursBefore));
                $registration->forceFill([$column => now()])->saveQuietly();
                $count++;
            } catch (\Throwable $e) {
                Log::error('Failed to send live training reminder', [
                    'registration_id' => $registration->id,
                    'hours_before' => $hoursBefore,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        return $count;
    }
}
