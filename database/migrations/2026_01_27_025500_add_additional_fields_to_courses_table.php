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
    Schema::table('courses', function (Blueprint $table) {
      $table->string('category')->nullable()->after('status');
      $table->string('level')->nullable()->after('category');
      $table->string('language')->default('English')->after('level');
      $table->string('duration')->nullable()->after('language');
      $table->string('instructor_name')->nullable()->after('duration');
      $table->string('instructor_avatar')->nullable()->after('instructor_name');
      $table->float('rating')->default(0)->after('instructor_avatar');
      $table->integer('students_count')->default(0)->after('rating');
      $table->integer('lessons_count')->default(0)->after('students_count');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('courses', function (Blueprint $table) {
      $table->dropColumn([
        'category',
        'level',
        'language',
        'duration',
        'instructor_name',
        'instructor_avatar',
        'rating',
        'students_count',
        'lessons_count'
      ]);
    });
  }
};
