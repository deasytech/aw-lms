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
    Schema::table('quizzes', function (Blueprint $table) {
      $table->text('description')->nullable()->after('title');
      $table->unsignedInteger('time_limit')->default(0)->after('passing_score');
      $table->unsignedInteger('max_attempts')->default(0)->after('time_limit');
      $table->boolean('is_active')->default(true)->after('max_attempts');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('quizzes', function (Blueprint $table) {
      $table->dropColumn(['description', 'time_limit', 'max_attempts', 'is_active']);
    });
  }
};
