<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Models\Quiz;

class CourseModule extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'order',
        'is_published',
        'module_video',
        'module_pdf',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_published' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_module_id');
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