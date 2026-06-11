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
    Schema::table('live_training_registrations', function (Blueprint $table) {
      $table->string('attendance_status')->default('registered')->after('payment_id');
      $table->timestamp('attendance_time')->nullable()->after('attendance_status');
      $table->text('attendance_note')->nullable()->after('attendance_time');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('live_training_registrations', function (Blueprint $table) {
      $table->dropColumn(['attendance_status', 'attendance_time', 'attendance_note']);
    });
  }
};
