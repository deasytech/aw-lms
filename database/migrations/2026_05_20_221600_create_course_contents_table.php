<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_contents', function (Blueprint $table) {
            $table->id();
            $table->morphs('contentable'); // contentable_id and contentable_type
            $table->enum('type', [
                'lesson_overview',
                'learning_objective',
                'lecture_note',
                'practical_example',
                'key_takeaway',
                'learner_task',
                'video_idea'
            ]);
            $table->string('title')->nullable();
            $table->longText('content');
            $table->unsignedInteger('order')->default(0);
            $table->json('metadata')->nullable(); // For type-specific fields
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['contentable_type', 'contentable_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_contents');
    }
};