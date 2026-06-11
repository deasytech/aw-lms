<?php

namespace Database\Seeders;

use App\Models\LiveTraining;
use Illuminate\Database\Seeder;

class LiveTrainingSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Create specific live training sessions
    $trainingsData = [
      [
        'title' => 'Laravel Live Workshop',
        'description' => 'Interactive workshop covering advanced Laravel techniques and best practices.',
        'start_time' => now()->addDays(7)->setTime(14, 0), // Next week at 2 PM
        'end_time' => now()->addDays(7)->setTime(16, 0), // 2 hours duration
        'duration' => 120, // minutes
        'meeting_link' => 'https://zoom.us/j/1234567890',
        'meeting_id' => '123 456 7890',
        'meeting_password' => 'laravel2024',
        'price' => 49.99,
        'status' => 'scheduled',
        'max_participants' => 50,
      ],
      [
        'title' => 'React Masterclass Live',
        'description' => 'Deep dive into React hooks, context, and advanced patterns with live coding.',
        'start_time' => now()->addDays(14)->setTime(10, 0), // In 2 weeks at 10 AM
        'end_time' => now()->addDays(14)->setTime(13, 0), // 3 hours duration
        'duration' => 180, // minutes
        'meeting_link' => 'https://zoom.us/j/2345678901',
        'meeting_id' => '234 567 8901',
        'meeting_password' => 'react2024',
        'price' => 79.99,
        'status' => 'scheduled',
        'max_participants' => 30,
      ],
      [
        'title' => 'JavaScript Q&A Session',
        'description' => 'Open Q&A session about modern JavaScript, ES6+, and best practices.',
        'start_time' => now()->addDays(3)->setTime(18, 0), // In 3 days at 6 PM
        'end_time' => now()->addDays(3)->setTime(19, 30), // 1.5 hours duration
        'duration' => 90, // minutes
        'meeting_link' => 'https://zoom.us/j/3456789012',
        'meeting_id' => '345 678 9012',
        'meeting_password' => 'jsqa2024',
        'price' => 0, // Free session
        'status' => 'scheduled',
        'max_participants' => 100,
      ],
      [
        'title' => 'PHP Performance Optimization',
        'description' => 'Learn how to optimize PHP applications for better performance and scalability.',
        'start_time' => now()->subDays(5)->setTime(15, 0), // 5 days ago (completed)
        'end_time' => now()->subDays(5)->setTime(17, 0), // 2 hours duration
        'duration' => 120, // minutes
        'meeting_link' => 'https://zoom.us/j/4567890123',
        'meeting_id' => '456 789 0123',
        'meeting_password' => 'phpperf2024',
        'price' => 59.99,
        'status' => 'completed',
        'max_participants' => 40,
      ],
      [
        'title' => 'Vue.js Live Coding Session',
        'description' => 'Build a complete Vue.js application from scratch with live coding and explanations.',
        'start_time' => now()->addDays(21)->setTime(11, 0), // In 3 weeks at 11 AM
        'end_time' => now()->addDays(21)->setTime(14, 0), // 3 hours duration
        'duration' => 180, // minutes
        'meeting_link' => 'https://zoom.us/j/5678901234',
        'meeting_id' => '567 890 1234',
        'meeting_password' => 'vue2024',
        'price' => 69.99,
        'status' => 'scheduled',
        'max_participants' => 35,
      ],
    ];

    foreach ($trainingsData as $trainingData) {
      LiveTraining::create($trainingData);
    }

    // Create additional random live trainings
    for ($i = 1; $i <= 5; $i++) {
      $startTime = now()->addDays(rand(1, 60))->setTime(rand(9, 18), rand(0, 59));
      $duration = rand(60, 240); // 1 to 4 hours
      $isFree = rand(1, 100) <= 30; // 30% chance of being free

      LiveTraining::create([
        'title' => fake()->sentence(3) . ' Live Training',
        'description' => fake()->paragraph(2),
        'start_time' => $startTime,
        'end_time' => (clone $startTime)->addMinutes($duration),
        'duration' => $duration,
        'meeting_link' => 'https://zoom.us/j/' . rand(1000000000, 9999999999),
        'meeting_id' => implode(' ', str_split(rand(1000000000, 9999999999), 3)),
        'meeting_password' => 'training' . rand(1000, 9999),
        'price' => $isFree ? 0 : rand(29, 99),
        'status' => ['scheduled', 'in_progress', 'completed'][array_rand(['scheduled', 'in_progress', 'completed'])],
        'max_participants' => rand(20, 100),
      ]);
    }
  }
}
