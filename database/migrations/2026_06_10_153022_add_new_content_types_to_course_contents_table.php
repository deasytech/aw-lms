<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Convert ENUM to VARCHAR to allow flexible content types
     * (quiz_question, faq, definition, etc.) without needing
     * future migrations to alter the column.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE course_contents MODIFY COLUMN type VARCHAR(50) NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * Restore the original ENUM constraint with the previous set of values.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE course_contents MODIFY COLUMN type ENUM(
            'lesson_overview',
            'learning_objective',
            'lecture_note',
            'practical_example',
            'key_takeaway',
            'learner_task',
            'video_idea'
        ) NOT NULL");
    }
};
