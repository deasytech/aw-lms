<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveTrainingRegistration extends Model
{
    protected $fillable = [
        'live_training_id',
        'user_id',
        'name',
        'email',
        'phone',
        'company',
        'payment_id',
        'attendance_status',
        'attendance_time',
        'attendance_note',
        'reminder_24h_sent_at',
        'reminder_1h_sent_at',
    ];

    protected $casts = [
        'reminder_24h_sent_at' => 'datetime',
        'reminder_1h_sent_at' => 'datetime',
    ];

    /** Name to show for this participant (guest details or linked account). */
    public function getParticipantNameAttribute(): string
    {
        return $this->name ?: ($this->user?->name ?? 'Participant');
    }

    /** Email reminders are sent to: the one given at registration, else the account's. */
    public function getParticipantEmailAttribute(): ?string
    {
        return $this->email ?: $this->user?->email;
    }

    public function liveTraining()
    {
        return $this->belongsTo(LiveTraining::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
