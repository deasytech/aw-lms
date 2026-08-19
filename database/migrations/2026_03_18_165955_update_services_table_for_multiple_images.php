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
    if (Schema::hasColumn('services', 'images')) {
      return;
    }

    Schema::table('services', function (Blueprint $table) {
      // Add the new images field
      $table->json('images')->nullable()->after('content');

      // If there are existing images in the old image field, we'll handle them in the seeder
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    if (! Schema::hasColumn('services', 'images')) {
      return;
    }

    Schema::table('services', function (Blueprint $table) {
      $table->dropColumn('images');
    });
  }
};
