<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $courses = Course::all();
    $lessons = Lesson::all();

    if ($courses->isEmpty() || $lessons->isEmpty()) {
      $this->command->info('No courses or lessons found. Please run CourseSeeder and LessonSeeder first.');
      return;
    }

    // Create course-level materials (resources)
    $courseMaterials = [
      'Laravel Fundamentals' => [
        ['title' => 'Laravel Documentation', 'file_path' => 'materials/laravel-docs.pdf', 'description' => 'Official Laravel documentation', 'file_size' => '2.5 MB'],
        ['title' => 'Course Slides', 'file_path' => 'materials/laravel-slides.pdf', 'description' => 'Presentation slides for the course', 'file_size' => '1.8 MB'],
        ['title' => 'Code Examples', 'file_path' => 'materials/laravel-examples.zip', 'description' => 'Source code examples from lessons', 'file_size' => '5.2 MB'],
      ],
      'React for Beginners' => [
        ['title' => 'React Cheat Sheet', 'file_path' => 'materials/react-cheatsheet.pdf', 'description' => 'Quick reference for React concepts', 'file_size' => '1.2 MB'],
        ['title' => 'Project Template', 'file_path' => 'materials/react-template.zip', 'description' => 'Starter template for React projects', 'file_size' => '3.7 MB'],
      ],
      'JavaScript Essentials' => [
        ['title' => 'JavaScript Reference', 'file_path' => 'materials/js-reference.pdf', 'description' => 'Complete JavaScript reference guide', 'file_size' => '4.1 MB'],
        ['title' => 'Practice Exercises', 'file_path' => 'materials/js-exercises.pdf', 'description' => 'Exercises to practice JavaScript', 'file_size' => '2.9 MB'],
      ],
    ];

    foreach ($courses as $course) {
      if (isset($courseMaterials[$course->title])) {
        // Create specific course materials
        foreach ($courseMaterials[$course->title] as $materialData) {
          Material::create([
            'course_id' => $course->id,
            'lesson_id' => null,
            'title' => $materialData['title'],
            'file_path' => $materialData['file_path'],
            'description' => $materialData['description'],
            'file_size' => $materialData['file_size'],
          ]);
        }
      } else {
        // Create random course materials
        $materialCount = rand(2, 4);
        for ($i = 1; $i <= $materialCount; $i++) {
          Material::create([
            'course_id' => $course->id,
            'lesson_id' => null,
            'title' => "Course Resource {$i}",
            'file_path' => 'materials/course-' . $course->id . '-resource-' . $i . '.pdf',
            'description' => fake()->sentence(4),
            'file_size' => rand(1, 10) . '.' . rand(0, 9) . ' MB',
          ]);
        }
      }
    }

    // Create lesson-specific materials
    $lessonMaterials = [
      'What is Laravel?' => [
        ['title' => 'Laravel Overview Notes', 'file_path' => 'materials/laravel-overview.pdf', 'file_size' => '1.5 MB'],
        ['title' => 'Installation Guide', 'file_path' => 'materials/installation-guide.pdf', 'file_size' => '800 KB'],
      ],
      'Introduction to React' => [
        ['title' => 'React Concepts', 'file_path' => 'materials/react-concepts.pdf', 'file_size' => '2.1 MB'],
      ],
      'Variables and Data Types' => [
        ['title' => 'Data Types Reference', 'file_path' => 'materials/data-types.pdf', 'file_size' => '1.3 MB'],
        ['title' => 'Practice Code', 'file_path' => 'materials/variables-practice.js', 'file_size' => '45 KB'],
      ],
    ];

    foreach ($lessons as $lesson) {
      if (isset($lessonMaterials[$lesson->title])) {
        // Create specific lesson materials
        foreach ($lessonMaterials[$lesson->title] as $materialData) {
          Material::create([
            'course_id' => $lesson->module->course_id,
            'lesson_id' => $lesson->id,
            'title' => $materialData['title'],
            'file_path' => $materialData['file_path'],
            'description' => fake()->sentence(3),
            'file_size' => $materialData['file_size'],
          ]);
        }
      } else {
        // Create random lesson materials (50% chance)
        if (rand(1, 100) <= 50) {
          $materialCount = rand(1, 3);
          for ($i = 1; $i <= $materialCount; $i++) {
            Material::create([
              'course_id' => $lesson->module->course_id,
              'lesson_id' => $lesson->id,
              'title' => "Lesson Material {$i}",
              'file_path' => 'materials/lesson-' . $lesson->id . '-material-' . $i . '.pdf',
              'description' => fake()->sentence(3),
              'file_size' => rand(100, 5000) . ' KB',
            ]);
          }
        }
      }
    }
  }
}
