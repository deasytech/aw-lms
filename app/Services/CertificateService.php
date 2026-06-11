<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Str;

class CertificateService
{
  /**
   * Issue a certificate to a user for completing a course
   */
  public static function issue(User $user, Course $course): Certificate
  {
    // Check if user has completed the course
    if (!self::hasCompletedCourse($user, $course)) {
      throw new \Exception('User has not completed the course requirements');
    }

    // Determine certificate type based on course category
    $certificateType = self::getCertificateTypeForCourse($course);

    return Certificate::firstOrCreate([
      'user_id' => $user->id,
      'course_id' => $course->id,
    ], [
      'certificate_code' => self::generateUniqueCode(),
      'certificate_type' => $certificateType,
      'issued_at' => now(),
    ]);
  }

  /**
   * Get the certificate type based on course category
   */
  public static function getCertificateTypeForCourse(Course $course): string
  {
    return match ($course->category) {
      'Bespoke Courses' => 'Certificate of Attendance',
      'Calendar Courses' => 'International Accredited Certificate',
      'Online Courses' => 'Certificate of Completion',
      default => 'Certificate of Completion',
    };
  }

  /**
   * Verify a certificate by its code
   */
  public static function verify(string $code): ?Certificate
  {
    return Certificate::where('certificate_code', $code)
      ->with(['user', 'course'])
      ->first();
  }

  /**
   * Generate a unique certificate code
   */
  public static function generateUniqueCode(): string
  {
    do {
      $code = 'CERT-' . strtoupper(Str::random(10));
    } while (Certificate::where('certificate_code', $code)->exists());

    return $code;
  }

  /**
   * Check if user has completed course requirements
   */
  public static function hasCompletedCourse(User $user, Course $course): bool
  {
    // Check if user is enrolled in the course
    $enrollment = $user->enrollments()
      ->where('course_id', $course->id)
      ->where('status', 'completed')
      ->first();

    return $enrollment !== null;
  }

  /**
   * Revoke a certificate
   */
  public static function revoke(Certificate $certificate): bool
  {
    return $certificate->delete();
  }


  /**
   * Get user certificates
   */
  public static function getUserCertificates(User $user): \Illuminate\Database\Eloquent\Collection
  {
    return Certificate::where('user_id', $user->id)
      ->with('course')
      ->orderBy('issued_at', 'desc')
      ->get();
  }

  /**
   * Get course certificates
   */
  public static function getCourseCertificates(Course $course): \Illuminate\Database\Eloquent\Collection
  {
    return Certificate::where('course_id', $course->id)
      ->with('user')
      ->orderBy('issued_at', 'desc')
      ->get();
  }
}
