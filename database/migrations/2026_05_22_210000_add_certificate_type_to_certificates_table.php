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
    Schema::table('certificates', function (Blueprint $table) {
      $table->string('certificate_type')->nullable()->after('certificate_code');
    });

    // Update existing certificates based on course category
    $certificates = DB::table('certificates')
      ->join('courses', 'certificates.course_id', '=', 'courses.id')
      ->select('certificates.id', 'courses.category')
      ->get();

    foreach ($certificates as $cert) {
      $type = 'Certificate of Completion'; // Default

      if ($cert->category === 'Bespoke Courses') {
        $type = 'Certificate of Attendance';
      } elseif ($cert->category === 'Calendar Courses') {
        $type = 'International Accredited Certificate';
      } elseif ($cert->category === 'Online Courses') {
        $type = 'Certificate of Completion';
      }

      DB::table('certificates')
        ->where('id', $cert->id)
        ->update(['certificate_type' => $type]);
    }
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('certificates', function (Blueprint $table) {
      $table->dropColumn('certificate_type');
    });
  }
};
