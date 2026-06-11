<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\LiveTraining;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $users = User::all();
    $courses = Course::where('is_free', false)->get();
    $trainings = LiveTraining::where('price', '>', 0)->get();

    if ($users->isEmpty() || ($courses->isEmpty() && $trainings->isEmpty())) {
      $this->command->info('No users, paid courses, or paid trainings found. Please run UserSeeder, CourseSeeder, and LiveTrainingSeeder first.');
      return;
    }

    // Create specific payments for testing with actual payable relationships
    $sampleCourse = $courses->first();
    $sampleTraining = $trainings->first();

    $paymentsData = [
      [
        'user_id' => $users->where('email', 'student@example.com')->first()->id,
        'amount' => 99.99,
        'currency' => 'USD',
        'reference' => 'PAY-' . uniqid(),
        'gateway' => 'paystack',
        'status' => 'success',
        'paid_at' => now()->subDays(15),
        'provider' => 'paystack',
        'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
        'refunded_at' => null,
        'payable_type' => $sampleCourse ? 'App\Models\Course' : 'App\Models\LiveTraining',
        'payable_id' => $sampleCourse ? $sampleCourse->id : ($sampleTraining ? $sampleTraining->id : 1),
      ],
      [
        'user_id' => $users->where('email', 'premium@example.com')->first()->id,
        'amount' => 79.99,
        'currency' => 'USD',
        'reference' => 'PAY-' . uniqid(),
        'gateway' => 'paystack',
        'status' => 'success',
        'paid_at' => now()->subDays(8),
        'provider' => 'paystack',
        'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
        'refunded_at' => null,
        'payable_type' => $sampleTraining ? 'App\Models\LiveTraining' : 'App\Models\Course',
        'payable_id' => $sampleTraining ? $sampleTraining->id : ($sampleCourse ? $sampleCourse->id : 1),
      ],
      [
        'user_id' => $users->where('email', 'admin@example.com')->first()->id,
        'amount' => 59.99,
        'currency' => 'USD',
        'reference' => 'PAY-' . uniqid(),
        'gateway' => 'paystack',
        'status' => 'success',
        'paid_at' => now()->subDays(5),
        'provider' => 'paystack',
        'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
        'refunded_at' => null,
        'payable_type' => 'App\Models\Course',
        'payable_id' => $sampleCourse ? $sampleCourse->id : 1,
      ],
    ];

    foreach ($paymentsData as $paymentData) {
      Payment::create($paymentData);
    }

    // Create payments for course enrollments
    foreach ($courses as $course) {
      // Create 3-8 payments per course
      $paymentCount = rand(3, 8);
      $randomUsers = $users->random(min($paymentCount, $users->count()));

      foreach ($randomUsers as $user) {
        $statuses = ['success', 'pending', 'failed'];
        $status = $statuses[array_rand($statuses)];

        Payment::create([
          'user_id' => $user->id,
          'amount' => $course->price,
          'currency' => 'USD',
          'reference' => 'PAY-' . uniqid(),
          'gateway' => 'paystack',
          'status' => $status,
          'paid_at' => $status === 'success' ? now()->subDays(rand(1, 30)) : null,
          'provider' => 'paystack',
          'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
          'refunded_at' => rand(1, 100) <= 5 ? now()->subDays(rand(1, 10)) : null, // 5% chance of refund
          'payable_type' => 'App\Models\Course',
          'payable_id' => $course->id,
        ]);
      }
    }

    // Create payments for live training registrations
    foreach ($trainings as $training) {
      // Create 2-6 payments per training
      $paymentCount = rand(2, 6);
      $randomUsers = $users->random(min($paymentCount, $users->count()));

      foreach ($randomUsers as $user) {
        $statuses = ['success', 'pending', 'failed'];
        $status = $statuses[array_rand($statuses)];

        Payment::create([
          'user_id' => $user->id,
          'amount' => $training->price,
          'currency' => 'USD',
          'reference' => 'PAY-' . uniqid(),
          'gateway' => 'paystack',
          'status' => $status,
          'paid_at' => $status === 'success' ? now()->subDays(rand(1, 30)) : null,
          'provider' => 'paystack',
          'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
          'refunded_at' => rand(1, 100) <= 3 ? now()->subDays(rand(1, 10)) : null, // 3% chance of refund
          'payable_type' => 'App\Models\LiveTraining',
          'payable_id' => $training->id,
        ]);
      }
    }

    // Create some pending and failed payments for testing
    for ($i = 1; $i <= 10; $i++) {
      $statuses = ['pending', 'failed'];
      $status = $statuses[array_rand($statuses)];

      // Alternate between Course and LiveTraining for random payments
      $isCourse = rand(0, 1) === 1;
      $payable = $isCourse ? $courses->random() : ($trainings->isEmpty() ? null : $trainings->random());

      if ($payable) {
        Payment::create([
          'user_id' => $users->random()->id,
          'amount' => rand(29, 149),
          'currency' => 'USD',
          'reference' => 'PAY-' . uniqid(),
          'gateway' => 'paystack',
          'status' => $status,
          'paid_at' => null,
          'provider' => 'paystack',
          'provider_reference' => 'PS-' . rand(1000000000, 9999999999),
          'refunded_at' => null,
          'payable_type' => $isCourse ? 'App\Models\Course' : 'App\Models\LiveTraining',
          'payable_id' => $payable->id,
        ]);
      }
    }
  }
}
