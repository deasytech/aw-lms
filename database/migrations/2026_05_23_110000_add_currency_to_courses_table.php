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
      $table->string('currency')->default('NGN')->after('price');
    });

    // Update existing courses to have NGN as default currency
    DB::table('courses')->whereNull('currency')->update(['currency' => 'NGN']);
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('courses', function (Blueprint $table) {
      $table->dropColumn('currency');
    });
  }
};
