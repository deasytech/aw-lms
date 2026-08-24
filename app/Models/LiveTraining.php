<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveTraining extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_time',
        'end_time',
        'duration',
        'meeting_link',
        'meeting_id',
        'meeting_password',
        'provider',
        'provider_event_id',
        'price',
        'status',
        'max_participants'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function registrations()
    {
        return $this->hasMany(LiveTrainingRegistration::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}
