<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::table('courses', function (Blueprint $table) {
      $table->string('sub_category')->nullable()->after('category');
    });

    DB::table('courses')
      ->whereNotNull('category')
      ->update([
        'sub_category' => DB::raw('category'),
      ]);

    DB::table('courses')
      ->whereIn('sub_category', [
        'Administrative Courses',
        'Leadership Courses',
        'Oil and Gas Courses',
      ])
      ->update([
        'category' => 'Bespoke Courses',
      ]);

    DB::table('courses')
      ->where('sub_category', 'Online Courses')
      ->update([
        'category' => 'Online Courses',
      ]);

    DB::table('courses')
      ->whereIn('sub_category', ['Calendar Courses', 'Training Calendar/Schedule'])
      ->update([
        'category' => 'Calendar Courses',
      ]);
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('courses', function (Blueprint $table) {
      $table->dropColumn('sub_category');
    });
  }
};
