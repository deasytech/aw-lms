<?php

namespace Database\Seeders;

use App\Models\LiveTraining;
use App\Models\LiveTrainingRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;

class LiveTrainingRegistrationSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $trainings = LiveTraining::all();
    $users = User::all();

    if ($trainings->isEmpty() || $users->isEmpty()) {
      $this->command->info('No live trainings or users found. Please run LiveTrainingSeeder and UserSeeder first.');
      return;
    }

    // Create specific registrations for testing
    $registrationsData = [
      [
        'live_training_id' => $trainings->where('title', 'Laravel Live Workshop')->first()->id,
        'user_id' => $users->where('email', 'student@example.com')->first()->id,
        'payment_id' => null, // Will be set later
        'attendance_status' => 'registered',
        'attendance_time' => null,
        'attendance_note' => null,
      ],
      [
        'live_training_id' => $trainings->where('title', 'JavaScript Q&A Session')->first()->id,
        'user_id' => $users->where('email', 'student@example.com')->first()->id,
        'payment_id' => null,
        'attendance_status' => 'attended',
        'attendance_time' => now()->subDays(3)->setTime(18, 15),
        'attendance_note' => 'Great session, very informative!',
      ],
      [
        'live_training_id' => $trainings->where('title', 'React Masterclass Live')->first()->id,
        'user_id' => $users->where('email', 'premium@example.com')->first()->id,
        'payment_id' => null,
        'attendance_status' => 'registered',
        'attendance_time' => null,
        'attendance_note' => null,
      ],
      [
        'live_training_id' => $trainings->where('title', 'PHP Performance Optimization')->first()->id,
        'user_id' => $users->where('email', 'admin@example.com')->first()->id,
        'payment_id' => null,
        'attendance_status' => 'attended',
        'attendance_time' => now()->subDays(5)->setTime(15, 5),
        'attendance_note' => 'Excellent presentation on optimization techniques',
      ],
    ];

    foreach ($registrationsData as $registrationData) {
      LiveTrainingRegistration::create($registrationData);
    }

    // Create additional random registrations
    foreach ($trainings as $training) {
      // Get random users for registration (30-80% of max participants)
      $maxRegistrations = min(
        intval($training->max_participants * rand(30, 80) / 100),
        $users->count()
      );

      $randomUsers = $users->random(rand(5, $maxRegistrations));

      foreach ($randomUsers as $user) {
        // Check if registration already exists
        if (!LiveTrainingRegistration::where('live_training_id', $training->id)
          ->where('user_id', $user->id)
          ->exists()) {

          // Determine attendance status based on training status and time
          if ($training->status === 'completed') {
            $attendanceStatus = ['attended', 'missed'][array_rand(['attended', 'missed'])];
            $attendanceTime = $attendanceStatus === 'attended'
              ? $training->start_time->addMinutes(rand(0, 15))
              : null;
            $attendanceNote = $attendanceStatus === 'attended'
              ? fake()->sentence(3)
              : null;
          } elseif ($training->status === 'in_progress') {
            $attendanceStatus = 'attended';
            $attendanceTime = now();
            $attendanceNote = 'Currently attending';
          } else {
            $attendanceStatus = 'registered';
            $attendanceTime = null;
            $attendanceNote = null;
          }

          LiveTrainingRegistration::create([
            'live_training_id' => $training->id,
            'user_id' => $user->id,
            'payment_id' => null, // Will be set when PaymentSeeder runs
            'attendance_status' => $attendanceStatus,
            'attendance_time' => $attendanceTime,
            'attendance_note' => $attendanceNote,
          ]);
        }
      }
    }
  }
}
