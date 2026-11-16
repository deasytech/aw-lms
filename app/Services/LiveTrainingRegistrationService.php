<?php

namespace App\Services;

use App\Mail\LiveTrainingRegisteredMail;
use App\Models\LiveTraining;
use App\Models\LiveTrainingRegistration;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LiveTrainingRegistrationService
{
    /**
     * Find an existing active registration for this person (by linked account
     * or by the email they registered with).
     */
    public static function findExisting(LiveTraining $training, ?int $userId, ?string $email): ?LiveTrainingRegistration
    {
        return LiveTrainingRegistration::where('live_training_id', $training->id)
            ->where('attendance_status', '!=', 'cancelled')
            ->where(function ($q) use ($userId, $email) {
                if ($userId) {
                    $q->orWhere('user_id', $userId);
                }
                if ($email) {
                    $q->orWhereRaw('LOWER(email) = ?', [mb_strtolower($email)]);
                }
            })
            ->first();
    }

    /**
     * Register a participant (account holder or guest) for a live training.
     * Idempotent: an existing registration is returned untouched. A
     * confirmation email is sent only for newly created registrations.
     *
     * @param array{name: string, email: string, phone?: ?string, company?: ?string} $details
     */
    public static function register(LiveTraining $training, array $details, ?User $user = null, ?Payment $payment = null): LiveTrainingRegistration
    {
        $existing = self::findExisting($training, $user?->id, $details['email'] ?? null);

        if ($existing) {
            if ($payment && !$existing->payment_id) {
                $existing->update(['payment_id' => $payment->id]);
            }

            return $existing;
        }

        $registration = LiveTrainingRegistration::create([
            'live_training_id' => $training->id,
            'user_id' => $user?->id,
            'name' => $details['name'],
            'email' => $details['email'],
            'phone' => $details['phone'] ?? null,
            'company' => $details['company'] ?? null,
            'payment_id' => $payment?->id,
            'attendance_status' => 'registered',
        ]);

        try {
            Mail::to($registration->email)->send(new LiveTrainingRegisteredMail($registration));
        } catch (\Throwable $e) {
            Log::error('Failed to send live training registration email', [
                'registration_id' => $registration->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $registration;
    }

    /** Remember the registration in this browser so a guest can see the join button. */
    public static function rememberInSession(LiveTrainingRegistration $registration): void
    {
        session(['live_training_registrations.' . $registration->live_training_id => $registration->id]);
    }
}
