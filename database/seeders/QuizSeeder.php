<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $lessons = Lesson::all();

    if ($lessons->isEmpty()) {
      $this->command->info('No lessons found. Please run LessonSeeder first.');
      return;
    }

    // Create specific quizzes for known lessons
    $quizzesData = [
      'What is Laravel?' => [
        'title' => 'Laravel Basics Quiz',
        'description' => 'Test your understanding of Laravel fundamentals',
        'passing_score' => 70,
        'time_limit' => 600, // 10 minutes
        'max_attempts' => 3,
        'is_active' => true,
      ],
      'Installing Laravel' => [
        'title' => 'Installation Quiz',
        'description' => 'Quiz about Laravel installation process',
        'passing_score' => 75,
        'time_limit' => 300, // 5 minutes
        'max_attempts' => 2,
        'is_active' => true,
      ],
      'Introduction to React' => [
        'title' => 'React Introduction Quiz',
        'description' => 'Basic concepts of React.js',
        'passing_score' => 70,
        'time_limit' => 480, // 8 minutes
        'max_attempts' => 3,
        'is_active' => true,
      ],
      'Variables and Data Types' => [
        'title' => 'JavaScript Variables Quiz',
        'description' => 'Test your knowledge of JavaScript variables and data types',
        'passing_score' => 80,
        'time_limit' => 420, // 7 minutes
        'max_attempts' => 2,
        'is_active' => true,
      ],
    ];

    foreach ($lessons as $lesson) {
      if (isset($quizzesData[$lesson->title])) {
        // Create specific quiz for known lessons
        $quizData = $quizzesData[$lesson->title];
        Quiz::create([
          'course_module_id' => $lesson->course_module_id,
          'title' => $quizData['title'],
          'description' => $quizData['description'],
          'passing_score' => $quizData['passing_score'],
          'time_limit' => $quizData['time_limit'],
          'max_attempts' => $quizData['max_attempts'],
          'is_active' => $quizData['is_active'],
        ]);
      } else {
        // Create random quizzes for other lessons (70% chance)
        if (rand(1, 100) <= 70) {
          Quiz::create([
            'course_module_id' => $lesson->course_module_id,
            'title' => fake()->sentence(3) . ' Quiz',
            'description' => fake()->paragraph(1),
            'passing_score' => rand(60, 80),
            'time_limit' => rand(300, 900), // 5 to 15 minutes
            'max_attempts' => rand(2, 5),
            'is_active' => rand(0, 1) === 1,
          ]);
        }
      }
    }
  }
}
