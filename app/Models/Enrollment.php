<?php

namespace App\Models;

use App\Services\CertificateService;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = ['user_id', 'course_id', 'progress', 'completed_at', 'completed_lessons', 'last_lesson_id'];

    protected $casts = [
        'completed_at' => 'datetime',
        'completed_lessons' => 'array',
    ];

    protected static function booted(): void
    {
        static::updated(function (Enrollment $enrollment) {
            if (
                $enrollment->progress === 100 &&
                $enrollment->completed_at === null
            ) {
                // Prevent infinite loop
                $enrollment->forceFill([
                    'completed_at' => now(),
                ])->saveQuietly();

                CertificateService::issue(
                    $enrollment->user,
                    $enrollment->course
                );
            }
        });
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
