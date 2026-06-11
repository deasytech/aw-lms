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
    Schema::table('live_trainings', function (Blueprint $table) {
      $table->unsignedInteger('duration')->nullable()->after('end_time');
      $table->string('meeting_id')->nullable()->after('meeting_link');
      $table->string('meeting_password')->nullable()->after('meeting_id');
      $table->unsignedInteger('max_participants')->default(0)->after('status');
      $table->string('status')->default('upcoming')->change(); // Update to include 'in_progress'
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('live_trainings', function (Blueprint $table) {
      $table->dropColumn(['duration', 'meeting_id', 'meeting_password', 'max_participants']);
      $table->enum('status', ['upcoming', 'completed', 'cancelled'])->default('upcoming')->change();
    });
  }
};
