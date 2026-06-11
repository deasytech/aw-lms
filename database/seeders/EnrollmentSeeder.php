<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $students = User::where('role', 'student')->get();
    $courses = Course::where('status', 'published')->get();

    if ($students->isEmpty() || $courses->isEmpty()) {
      $this->command->info('No students or published courses found. Please run UserSeeder and CourseSeeder first.');
      return;
    }

    // Create specific enrollments for testing
    $enrollmentsData = [
      [
        'user_id' => $students->where('email', 'student@example.com')->first()->id,
        'course_id' => $courses->where('title', 'Laravel Fundamentals')->first()->id,
        'progress' => 75,
        'completed_at' => null,
      ],
      [
        'user_id' => $students->where('email', 'student@example.com')->first()->id,
        'course_id' => $courses->where('title', 'JavaScript Essentials')->first()->id,
        'progress' => 100,
        'completed_at' => now()->subDays(10),
      ],
      [
        'user_id' => $students->where('email', 'premium@example.com')->first()->id,
        'course_id' => $courses->where('title', 'React for Beginners')->first()->id,
        'progress' => 50,
        'completed_at' => null,
      ],
      [
        'user_id' => $students->where('email', 'premium@example.com')->first()->id,
        'course_id' => $courses->where('title', 'Advanced PHP Techniques')->first()->id,
        'progress' => 25,
        'completed_at' => null,
      ],
    ];

    foreach ($enrollmentsData as $enrollmentData) {
      Enrollment::create($enrollmentData);
    }

    // Create additional random enrollments
    foreach ($students as $student) {
      // Each student enrolls in 1-4 random courses
      $enrollmentCount = rand(1, 4);
      $availableCourses = $courses->random(min($enrollmentCount, $courses->count()));

      foreach ($availableCourses as $course) {
        // Check if enrollment already exists
        if (!Enrollment::where('user_id', $student->id)
          ->where('course_id', $course->id)
          ->exists()) {

          $progress = rand(0, 100);
          $completedAt = $progress === 100 ? now()->subDays(rand(1, 30)) : null;

          Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'progress' => $progress,
            'completed_at' => $completedAt,
          ]);
        }
      }
    }

    // Create some enrollments for other users (non-students can also enroll)
    $otherUsers = User::whereNotIn('role', ['student'])->take(5)->get();
    foreach ($otherUsers as $user) {
      $courseCount = rand(1, 2);
      $randomCourses = $courses->random(min($courseCount, $courses->count()));

      foreach ($randomCourses as $course) {
        if (!Enrollment::where('user_id', $user->id)
          ->where('course_id', $course->id)
          ->exists()) {

          Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'progress' => rand(0, 50),
            'completed_at' => null,
          ]);
        }
      }
    }
  }
}
