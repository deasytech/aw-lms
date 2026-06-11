<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CourseContent extends Model
{
    public const TYPES = [
        'lesson_overview',
        'learning_objective',
        'lecture_note',
        'practical_example',
        'learner_task',
        'key_takeaway',
        'video_idea',
        'quiz_question',
        'faq',
        'definition',
    ];

    protected $fillable = [
        'contentable_id',
        'contentable_type',
        'type',
        'title',
        'content',
        'order',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the parent contentable model (lesson or course module).
     */
    public function contentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope for specific content types.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for active content only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Order by order column.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}
