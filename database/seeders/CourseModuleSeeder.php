<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Database\Seeder;

class CourseModuleSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $courses = Course::all();

    if ($courses->isEmpty()) {
      $this->command->info('No courses found. Please run CourseSeeder first.');
      return;
    }

    // Create specific modules for each course
    $modulesData = [
      'Laravel Fundamentals' => [
        ['title' => 'Introduction to Laravel', 'order' => 1],
        ['title' => 'Routing and Controllers', 'order' => 2],
        ['title' => 'Database and Eloquent', 'order' => 3],
        ['title' => 'Views and Blade Templates', 'order' => 4],
        ['title' => 'Authentication and Authorization', 'order' => 5],
      ],
      'React for Beginners' => [
        ['title' => 'React Basics', 'order' => 1],
        ['title' => 'Components and Props', 'order' => 2],
        ['title' => 'State and Lifecycle', 'order' => 3],
        ['title' => 'Handling Events', 'order' => 4],
        ['title' => 'Conditional Rendering', 'order' => 5],
      ],
      'JavaScript Essentials' => [
        ['title' => 'JavaScript Fundamentals', 'order' => 1],
        ['title' => 'Functions and Scope', 'order' => 2],
        ['title' => 'Objects and Arrays', 'order' => 3],
        ['title' => 'ES6+ Features', 'order' => 4],
        ['title' => 'Async Programming', 'order' => 5],
      ],
      'Advanced PHP Techniques' => [
        ['title' => 'Object-Oriented PHP', 'order' => 1],
        ['title' => 'Design Patterns', 'order' => 2],
        ['title' => 'Advanced Features', 'order' => 3],
        ['title' => 'Performance Optimization', 'order' => 4],
        ['title' => 'Security Best Practices', 'order' => 5],
      ],
      'Vue.js Masterclass' => [
        ['title' => 'Vue.js Basics', 'order' => 1],
        ['title' => 'Components and Props', 'order' => 2],
        ['title' => 'Vue Router', 'order' => 3],
        ['title' => 'Vuex State Management', 'order' => 4],
        ['title' => 'Advanced Vue.js', 'order' => 5],
      ],
    ];

    foreach ($courses as $course) {
      if (isset($modulesData[$course->title])) {
        // Create specific modules for known courses
        foreach ($modulesData[$course->title] as $moduleData) {
          CourseModule::create([
            'course_id' => $course->id,
            'title' => $moduleData['title'],
            'order' => $moduleData['order'],
          ]);
        }
      } else {
        // Create random modules for other courses
        $moduleCount = rand(3, 6);
        for ($i = 1; $i <= $moduleCount; $i++) {
          CourseModule::create([
            'course_id' => $course->id,
            'title' => "Module {$i}: " . fake()->sentence(3),
            'order' => $i,
          ]);
        }
      }
    }
  }
}
