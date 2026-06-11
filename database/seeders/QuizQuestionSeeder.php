<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizQuestionSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $quizzes = Quiz::all();

    if ($quizzes->isEmpty()) {
      $this->command->info('No quizzes found. Please run QuizSeeder first.');
      return;
    }

    // Create specific questions for known quizzes
    $questionsData = [
      'Laravel Basics Quiz' => [
        [
          'question' => 'What is Laravel?',
          'option_a' => 'A JavaScript framework',
          'option_b' => 'A PHP web application framework',
          'option_c' => 'A database management system',
          'option_d' => 'A CSS preprocessor',
          'correct_option' => 'B',
          'explanation' => 'Laravel is a PHP web application framework with expressive, elegant syntax.',
          'points' => 10,
          'order' => 1,
        ],
        [
          'question' => 'Which of the following is NOT a Laravel feature?',
          'option_a' => 'Eloquent ORM',
          'option_b' => 'Blade templating engine',
          'option_c' => 'Built-in authentication',
          'option_d' => 'Server-side rendering for React',
          'correct_option' => 'D',
          'explanation' => 'Laravel does not provide built-in server-side rendering for React.',
          'points' => 10,
          'order' => 2,
        ],
        [
          'question' => 'What is the latest stable version of Laravel?',
          'option_a' => 'Laravel 8',
          'option_b' => 'Laravel 9',
          'option_c' => 'Laravel 10',
          'option_d' => 'Laravel 11',
          'correct_option' => 'D',
          'explanation' => 'Laravel 11 is the latest stable version as of 2024.',
          'points' => 10,
          'order' => 3,
        ],
      ],
      'React Introduction Quiz' => [
        [
          'question' => 'What is React?',
          'option_a' => 'A database',
          'option_b' => 'A JavaScript library for building user interfaces',
          'option_c' => 'A CSS framework',
          'option_d' => 'A PHP framework',
          'correct_option' => 'B',
          'explanation' => 'React is a JavaScript library for building user interfaces, particularly web applications.',
          'points' => 10,
          'order' => 1,
        ],
        [
          'question' => 'What is JSX?',
          'option_a' => 'A JavaScript extension',
          'option_b' => 'A syntax extension for JavaScript',
          'option_c' => 'A CSS preprocessor',
          'option_d' => 'A database query language',
          'correct_option' => 'B',
          'explanation' => 'JSX is a syntax extension for JavaScript that allows you to write HTML-like code in JavaScript.',
          'points' => 10,
          'order' => 2,
        ],
      ],
      'JavaScript Variables Quiz' => [
        [
          'question' => 'Which keyword is used to declare a variable in JavaScript?',
          'option_a' => 'var',
          'option_b' => 'let',
          'option_c' => 'const',
          'option_d' => 'All of the above',
          'correct_option' => 'D',
          'explanation' => 'JavaScript has three keywords for declaring variables: var, let, and const.',
          'points' => 10,
          'order' => 1,
        ],
        [
          'question' => 'What is the difference between let and const?',
          'option_a' => 'let is for numbers, const is for strings',
          'option_b' => 'let can be reassigned, const cannot',
          'option_c' => 'const can be reassigned, let cannot',
          'option_d' => 'There is no difference',
          'correct_option' => 'B',
          'explanation' => 'Variables declared with let can be reassigned, while const variables cannot be reassigned.',
          'points' => 10,
          'order' => 2,
        ],
      ],
    ];

    foreach ($quizzes as $quiz) {
      if (isset($questionsData[$quiz->title])) {
        // Create specific questions for known quizzes
        foreach ($questionsData[$quiz->title] as $questionData) {
          QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $questionData['question'],
            'option_a' => $questionData['option_a'],
            'option_b' => $questionData['option_b'],
            'option_c' => $questionData['option_c'],
            'option_d' => $questionData['option_d'],
            'correct_option' => $questionData['correct_option'],
            'explanation' => $questionData['explanation'],
            'points' => $questionData['points'],
            'order' => $questionData['order'],
          ]);
        }
      } else {
        // Create random questions for other quizzes (5-8 questions per quiz)
        $questionCount = rand(5, 8);
        for ($i = 1; $i <= $questionCount; $i++) {
          $options = ['A', 'B', 'C', 'D'];
          $correctOption = $options[array_rand($options)];

          QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => fake()->sentence(6) . '?',
            'option_a' => fake()->sentence(2),
            'option_b' => fake()->sentence(2),
            'option_c' => fake()->sentence(2),
            'option_d' => fake()->sentence(2),
            'correct_option' => $correctOption,
            'explanation' => fake()->sentence(4),
            'points' => rand(5, 15),
            'order' => $i,
          ]);
        }
      }
    }
  }
}
