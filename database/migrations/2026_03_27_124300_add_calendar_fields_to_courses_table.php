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
      $table->date('course_date')->nullable()->after('sub_category');
      $table->string('venue')->nullable()->after('course_date');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('courses', function (Blueprint $table) {
      $table->dropColumn(['course_date', 'venue']);
    });
  }
};
