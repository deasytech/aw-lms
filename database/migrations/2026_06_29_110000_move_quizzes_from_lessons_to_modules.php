<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('quizzes', 'course_module_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->foreignId('course_module_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });
        }

        // Drop the old lesson foreign key and column
        if (Schema::hasColumn('quizzes', 'lesson_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->dropForeign(['lesson_id']);
                $table->dropColumn('lesson_id');
            });
        }

        // Remove orphaned quizzes (no module assigned) before enforcing NOT NULL
        DB::table('quizzes')->whereNull('course_module_id')->delete();

        // Make course_module_id required now that lesson_id is gone
        Schema::table('quizzes', function (Blueprint $table) {
            $table->foreignId('course_module_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('quizzes', 'lesson_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->foreignId('lesson_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });
        }

        if (Schema::hasColumn('quizzes', 'course_module_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->dropForeign(['course_module_id']);
                $table->dropColumn('course_module_id');
            });
        }

        Schema::table('quizzes', function (Blueprint $table) {
            $table->foreignId('lesson_id')->nullable(false)->change();
        });
    }
};
