<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CourseModule extends Model
{
    protected $fillable = ['course_id', 'title', 'order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Get the module details (lecture notes for the module).
     */
    public function details(): HasMany
    {
        return $this->hasMany(CourseModuleDetails::class);
    }

    /**
     * Get all content items for this module.
     */
    public function contents(): MorphMany
    {
        return $this->morphMany(CourseContent::class, 'contentable');
    }
}
