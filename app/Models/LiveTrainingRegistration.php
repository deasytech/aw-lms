<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveTrainingRegistration extends Model
{
    protected $fillable = ['live_training_id', 'user_id', 'payment_id', 'attendance_status', 'attendance_time', 'attendance_note'];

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
