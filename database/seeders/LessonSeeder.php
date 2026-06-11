<?php

namespace Database\Seeders;

use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $modules = CourseModule::all();

    if ($modules->isEmpty()) {
      $this->command->info('No course modules found. Please run CourseModuleSeeder first.');
      return;
    }

    // Create specific lessons for known modules
    $lessonsData = [
      'Introduction to Laravel' => [
        ['title' => 'What is Laravel?', 'video_url' => 'https://example.com/laravel-intro.mp4', 'duration' => 900, 'order' => 1, 'is_free' => true],
        ['title' => 'Installing Laravel', 'video_url' => 'https://example.com/laravel-install.mp4', 'duration' => 1200, 'order' => 2, 'is_free' => true],
        ['title' => 'Laravel Directory Structure', 'video_url' => 'https://example.com/laravel-structure.mp4', 'duration' => 800, 'order' => 3, 'is_free' => false],
      ],
      'React Basics' => [
        ['title' => 'Introduction to React', 'video_url' => 'https://example.com/react-intro.mp4', 'duration' => 1000, 'order' => 1, 'is_free' => true],
        ['title' => 'Setting up React', 'video_url' => 'https://example.com/react-setup.mp4', 'duration' => 1100, 'order' => 2, 'is_free' => true],
        ['title' => 'Your First Component', 'video_url' => 'https://example.com/react-component.mp4', 'duration' => 1300, 'order' => 3, 'is_free' => false],
      ],
      'JavaScript Fundamentals' => [
        ['title' => 'Variables and Data Types', 'video_url' => 'https://example.com/js-variables.mp4', 'duration' => 900, 'order' => 1, 'is_free' => true],
        ['title' => 'Operators and Expressions', 'video_url' => 'https://example.com/js-operators.mp4', 'duration' => 800, 'order' => 2, 'is_free' => true],
        ['title' => 'Control Structures', 'video_url' => 'https://example.com/js-control.mp4', 'duration' => 1200, 'order' => 3, 'is_free' => true],
      ],
    ];

    foreach ($modules as $module) {
      if (isset($lessonsData[$module->title])) {
        // Create specific lessons for known modules
        foreach ($lessonsData[$module->title] as $lessonData) {
          Lesson::create([
            'course_module_id' => $module->id,
            'title' => $lessonData['title'],
            'video_url' => $lessonData['video_url'],
            'duration' => $lessonData['duration'],
            'order' => $lessonData['order'],
            'thumbnail' => 'lessons/' . str_replace(' ', '-', strtolower($lessonData['title'])) . '.jpg',
            'is_free' => $lessonData['is_free'],
            'description' => fake()->paragraph(2),
          ]);
        }
      } else {
        // Create random lessons for other modules
        $lessonCount = rand(3, 8);
        for ($i = 1; $i <= $lessonCount; $i++) {
          Lesson::create([
            'course_module_id' => $module->id,
            'title' => "Lesson {$i}: " . fake()->sentence(3),
            'video_url' => 'https://example.com/video-' . fake()->uuid() . '.mp4',
            'duration' => rand(300, 1800), // 5 to 30 minutes
            'order' => $i,
            'thumbnail' => 'lessons/lesson-' . $i . '.jpg',
            'is_free' => $i <= 2 ? true : false, // First 2 lessons are free
            'description' => fake()->paragraph(2),
          ]);
        }
      }
    }
  }
}
