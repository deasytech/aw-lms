<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    DB::table('courses')
      ->whereNotNull('learning_option')
      ->get()
      ->each(function ($course) {
        $value = $course->learning_option;

        if (! is_string($value) || $value === '') {
          return;
        }

        DB::table('courses')
          ->where('id', $course->id)
          ->update([
            'learning_option' => json_encode([$value]),
          ]);
      });

    DB::statement('ALTER TABLE courses MODIFY learning_option JSON NULL');
  }

  public function down(): void
  {
    DB::table('courses')
      ->whereNotNull('learning_option')
      ->get()
      ->each(function ($course) {
        $value = json_decode($course->learning_option, true);

        DB::table('courses')
          ->where('id', $course->id)
          ->update([
            'learning_option' => is_array($value) ? ($value[0] ?? null) : $course->learning_option,
          ]);
      });

    DB::statement('ALTER TABLE courses MODIFY learning_option VARCHAR(255) NULL');
  }
};
