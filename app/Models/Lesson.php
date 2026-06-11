<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Lesson extends Model
{
    protected $fillable = ['course_module_id', 'title', 'video_url', 'duration', 'order', 'thumbnail', 'is_free', 'description'];

    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            CourseModule::class,
            'id',
            'id',
            'course_module_id',
            'course_id'
        );
    }

    public function courseThroughModule()
    {
        return $this->module->course();
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    /**
     * Get all content items for this lesson.
     */
    public function contents(): MorphMany
    {
        return $this->morphMany(CourseContent::class, 'contentable');
    }

    /**
     * Get learning objectives for this lesson.
     */
    public function learningObjectives(): MorphMany
    {
        return $this->contents()->ofType('learning_objective');
    }

    /**
     * Get lecture notes for this lesson.
     */
    public function lectureNotes(): MorphMany
    {
        return $this->contents()->ofType('lecture_note');
    }

    /**
     * Get practical examples for this lesson.
     */
    public function practicalExamples(): MorphMany
    {
        return $this->contents()->ofType('practical_example');
    }

    /**
     * Get key takeaways for this lesson.
     */
    public function keyTakeaways(): MorphMany
    {
        return $this->contents()->ofType('key_takeaway');
    }

    /**
     * Get learner tasks for this lesson.
     */
    public function learnerTasks(): MorphMany
    {
        return $this->contents()->ofType('learner_task');
    }

    /**
     * Get video ideas for this lesson.
     */
    public function videoIdeas(): MorphMany
    {
        return $this->contents()->ofType('video_idea');
    }

    /**
     * Get suggested quiz questions for this lesson.
     */
    public function quizQuestions(): MorphMany
    {
        return $this->contents()->ofType('quiz_question');
    }

    /**
     * Get FAQ entries for this lesson.
     */
    public function faqs(): MorphMany
    {
        return $this->contents()->ofType('faq');
    }

    /**
     * Get glossary definitions for this lesson.
     */
    public function definitions(): MorphMany
    {
        return $this->contents()->ofType('definition');
    }
}
