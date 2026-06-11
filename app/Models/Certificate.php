<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['user_id', 'course_id', 'certificate_code', 'certificate_type', 'issued_at'];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the certificate type based on course category
     */
    public function getCertificateTypeAttribute($value): string
    {
        if ($value) {
            return $value;
        }

        // Determine type based on course category
        $category = $this->course?->category;

        return match ($category) {
            'Bespoke Courses' => 'Certificate of Attendance',
            'Calendar Courses' => 'International Accredited Certificate',
            'Online Courses' => 'Certificate of Completion',
            default => 'Certificate of Completion',
        };
    }
}
