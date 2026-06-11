<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseModuleDetails extends Model
{
    protected $fillable = [
        'course_module_id',
        'title',
        'content',
        'image',
        'is_active',
    ];

    /**
     * Get the course module that owns these details.
     */
    public function courseModule(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class);
    }
}
