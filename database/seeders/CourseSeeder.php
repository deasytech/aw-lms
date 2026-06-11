<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Get instructors and admin users
    $instructors = User::whereIn('role', ['instructor', 'admin'])->get();

    if ($instructors->isEmpty()) {
      // Fallback to first user if no instructors found
      $instructors = User::take(3)->get();
    }

    // Create specific courses
    $courses = [
      [
        'title' => 'Laravel Fundamentals',
        'slug' => 'laravel-fundamentals',
        'description' => 'Learn the basics of Laravel framework including routing, controllers, models, and views.',
        'thumbnail' => 'courses/laravel-fundamentals.jpg',
        'price' => 99.99,
        'is_free' => false,
        'status' => 'published',
        'created_by' => $instructors->first()->id,
      ],
      [
        'title' => 'React for Beginners',
        'slug' => 'react-for-beginners',
        'description' => 'Master React.js from scratch. Build modern web applications with components and hooks.',
        'thumbnail' => 'courses/react-beginners.jpg',
        'price' => 79.99,
        'is_free' => false,
        'status' => 'published',
        'created_by' => $instructors->first()->id,
      ],
      [
        'title' => 'JavaScript Essentials',
        'slug' => 'javascript-essentials',
        'description' => 'Comprehensive JavaScript course covering ES6+, async programming, and modern features.',
        'thumbnail' => 'courses/javascript-essentials.jpg',
        'price' => 0,
        'is_free' => true,
        'status' => 'published',
        'created_by' => $instructors->last()->id,
      ],
      [
        'title' => 'Advanced PHP Techniques',
        'slug' => 'advanced-php-techniques',
        'description' => 'Deep dive into advanced PHP concepts, design patterns, and best practices.',
        'thumbnail' => 'courses/advanced-php.jpg',
        'price' => 149.99,
        'is_free' => false,
        'status' => 'published',
        'created_by' => $instructors->last()->id,
      ],
      [
        'title' => 'Vue.js Masterclass',
        'slug' => 'vue-js-masterclass',
        'description' => 'Complete Vue.js course from basics to advanced concepts including Vuex and Vue Router.',
        'thumbnail' => 'courses/vue-masterclass.jpg',
        'price' => 89.99,
        'is_free' => false,
        'status' => 'draft',
        'created_by' => $instructors->first()->id,
      ],
    ];

    foreach ($courses as $courseData) {
      Course::create($courseData);
    }

    // Create additional random courses
    foreach ($instructors as $instructor) {
      $courseCount = rand(2, 4);
      for ($i = 1; $i <= $courseCount; $i++) {
        Course::create([
          'title' => fake()->sentence(3),
          'slug' => fake()->slug(),
          'description' => fake()->paragraph(2),
          'thumbnail' => 'courses/course-' . fake()->uuid() . '.jpg',
          'price' => rand(0, 1) === 1 ? rand(29, 149) : 0,
          'is_free' => rand(0, 1) === 1 ? true : false,
          'status' => ['published', 'draft'][array_rand(['published', 'draft'])],
          'created_by' => $instructor->id,
        ]);
      }
    }
  }
}
