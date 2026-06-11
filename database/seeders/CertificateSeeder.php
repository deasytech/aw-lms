<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CertificateSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $users = User::all();
    $courses = Course::all();
    $completedEnrollments = Enrollment::where('progress', 100)->get();

    if ($users->isEmpty() || $courses->isEmpty()) {
      $this->command->info('No users or courses found. Please run UserSeeder and CourseSeeder first.');
      return;
    }

    // Create specific certificates for testing
    $certificatesData = [
      [
        'user_id' => $users->where('email', 'student@example.com')->first()->id,
        'course_id' => $courses->where('title', 'JavaScript Essentials')->first()->id,
        'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
        'issued_at' => now()->subDays(10),
      ],
      [
        'user_id' => $users->where('email', 'premium@example.com')->first()->id,
        'course_id' => $courses->where('title', 'React for Beginners')->first()->id,
        'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
        'issued_at' => now()->subDays(5),
      ],
      [
        'user_id' => $users->where('email', 'admin@example.com')->first()->id,
        'course_id' => $courses->where('title', 'Laravel Fundamentals')->first()->id,
        'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
        'issued_at' => now()->subDays(15),
      ],
    ];

    foreach ($certificatesData as $certificateData) {
      Certificate::create($certificateData);
    }

    // Create certificates for completed enrollments
    foreach ($completedEnrollments as $enrollment) {
      // Check if certificate already exists
      if (!Certificate::where('user_id', $enrollment->user_id)
        ->where('course_id', $enrollment->course_id)
        ->exists()) {

        Certificate::create([
          'user_id' => $enrollment->user_id,
          'course_id' => $enrollment->course_id,
          'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
          'issued_at' => $enrollment->completed_at ?? now()->subDays(rand(1, 30)),
        ]);
      }
    }

    // Create additional random certificates (30% of users who completed courses)
    $potentialCertificates = [];
    foreach ($users as $user) {
      $completedCourses = $user->enrollments()
        ->where('progress', 100)
        ->pluck('course_id');

      foreach ($completedCourses as $courseId) {
        if (!Certificate::where('user_id', $user->id)
          ->where('course_id', $courseId)
          ->exists()) {
          $potentialCertificates[] = [
            'user_id' => $user->id,
            'course_id' => $courseId,
          ];
        }
      }
    }

    // Create certificates for 30% of potential certificates
    if (!empty($potentialCertificates)) {
      $certificateCount = intval(count($potentialCertificates) * 0.3);
      if ($certificateCount > 0) {
        $randomCertificates = array_rand($potentialCertificates, min($certificateCount, count($potentialCertificates)));

        if (is_array($randomCertificates)) {
          foreach ($randomCertificates as $index) {
            $certData = $potentialCertificates[$index];
            Certificate::create([
              'user_id' => $certData['user_id'],
              'course_id' => $certData['course_id'],
              'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
              'issued_at' => now()->subDays(rand(1, 60)),
            ]);
          }
        } elseif (is_numeric($randomCertificates)) {
          $certData = $potentialCertificates[$randomCertificates];
          Certificate::create([
            'user_id' => $certData['user_id'],
            'course_id' => $certData['course_id'],
            'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
            'issued_at' => now()->subDays(rand(1, 60)),
          ]);
        }
      }
    }

    // Create some certificates with special codes for testing
    $specialCertificates = [
      [
        'user_id' => $users->where('email', 'instructor@example.com')->first()->id,
        'course_id' => $courses->where('title', 'Advanced PHP Techniques')->first()->id,
        'certificate_code' => 'CERT-MASTER-001',
        'issued_at' => now()->subDays(20),
      ],
      [
        'user_id' => $users->random()->id,
        'course_id' => $courses->random()->id,
        'certificate_code' => 'CERT-VIP-2024',
        'issued_at' => now()->subDays(7),
      ],
    ];

    foreach ($specialCertificates as $certificateData) {
      // Check if certificate already exists
      if (!Certificate::where('user_id', $certificateData['user_id'])
        ->where('course_id', $certificateData['course_id'])
        ->exists()) {
        Certificate::create($certificateData);
      }
    }
  }
}
