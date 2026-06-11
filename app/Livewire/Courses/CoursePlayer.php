<?php

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\CourseContent;
use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class CoursePlayer extends Component
{
  public $course;
  public $modules;
  public $activeLesson = null;
  public $activeLessonContents = [];
  public $activeLessonMaterials = [];
  public $activeLessonQuizzes = [];
  public $enrollment;

  public function mount($slug, $lessonId = null)
  {
    $user = Auth::user();

    if (!$user) {
      abort(403, 'You must be logged in to access course content.');
    }

    $this->course = Course::where('slug', $slug)
      ->with(['modules.lessons.contents', 'modules.lessons.materials', 'modules.lessons.quizzes'])
      ->firstOrFail();

    // Verify user is enrolled
    $this->enrollment = Enrollment::where('user_id', $user->id)
      ->where('course_id', $this->course->id)
      ->first();

    if (!$this->enrollment) {
      abort(403, 'You must be enrolled in this course to access its content.');
    }

    $this->modules = $this->course->modules;

    // Load the first lesson by default, or the specified lesson
    if ($lessonId) {
      $this->loadLesson(Lesson::findOrFail($lessonId));
    } else {
      $firstModule = $this->modules->first();
      if ($firstModule && $firstModule->lessons->isNotEmpty()) {
        $this->loadLesson($firstModule->lessons->first());
      }
    }
  }

  public function loadLesson(Lesson $lesson)
  {
    // Verify the lesson belongs to this course
    if ($lesson->course_module_id !== $this->modules->pluck('id')->contains($lesson->course_module_id)) {
      // Cross-check by loading module
      $moduleInCourse = $this->modules->firstWhere('id', $lesson->course_module_id);
      if (!$moduleInCourse) {
        abort(404);
      }
    }

    $this->activeLesson = $lesson;
    $this->activeLessonContents = $lesson->contents()->active()->ordered()->get();
    $this->activeLessonMaterials = $lesson->materials;
    $this->activeLessonQuizzes = $lesson->quizzes()->where('is_active', true)->with('questions')->get();

    // Update enrollment progress
    $totalLessons = $this->modules->sum(fn($m) => $m->lessons->count());
    $lessonIndex = 0;
    foreach ($this->modules as $module) {
      foreach ($module->lessons as $idx => $l) {
        $lessonIndex++;
        if ($l->id === $lesson->id) {
          break 2;
        }
      }
    }
    $progress = min(round(($lessonIndex / max($totalLessons, 1)) * 100), 100);

    if ($this->enrollment && $progress > $this->enrollment->progress) {
      $this->enrollment->update(['progress' => $progress]);
    }
  }

  public function selectLesson($lessonId)
  {
    $lesson = Lesson::findOrFail($lessonId);
    $this->loadLesson($lesson);
  }

  public function render()
  {
    return view('livewire.courses.course-player');
  }
}
