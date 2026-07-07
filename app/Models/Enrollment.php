<?php

namespace App\Models;

use App\Services\CertificateService;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = ['user_id', 'course_id', 'progress', 'completed_at', 'completed_lessons', 'last_lesson_id'];

    protected $casts = [
        'progress' => 'integer',
        'completed_at' => 'datetime',
        'completed_lessons' => 'array',
    ];

    protected static function booted(): void
    {
        static::updated(function (Enrollment $enrollment) {
            $enrollment->completeIfEligible();
        });
    }

    /**
     * Finalize the enrollment and issue a certificate once progress has
     * reached 100%. Safe to call any number of times — a no-op once the
     * enrollment is already marked complete. Called explicitly (rather than
     * relying solely on the "updated" event above) because Eloquent skips
     * that event entirely when an update() call doesn't actually change any
     * attributes, which left already-100%-progress enrollments stuck with
     * no certificate.
     */
    public function completeIfEligible(): void
    {
        if ($this->progress < 100 || $this->completed_at !== null) {
            return;
        }

        $this->forceFill(['completed_at' => now()])->saveQuietly();

        CertificateService::issue($this->user, $this->course);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
