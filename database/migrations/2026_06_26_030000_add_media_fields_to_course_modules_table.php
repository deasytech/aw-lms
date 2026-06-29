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
        Schema::table('course_modules', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->boolean('is_published')->default(true)->after('order');
            $table->string('module_video')->nullable()->after('is_published');
            $table->string('module_pdf')->nullable()->after('module_video');
            $table->json('module_slides')->nullable()->after('module_pdf');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropColumn(['description', 'is_published', 'module_video', 'module_pdf', 'module_slides']);
        });
    }
};
