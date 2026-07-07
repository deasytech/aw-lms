<?php

namespace App\Livewire\Courses;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.course-player')]
class CoursePlayer extends Component
{
    public $course;
    public $modules;
    public $activeLesson = null;
    public $activeLessonContents = [];
    public $activeLessonQuizzes = [];
    public $activeQuiz = null;
    public $enrollment;
    public bool $showingIntroVideo = false;
    public bool $showingCompletion = false;
    public array $expandedModules = [];
    public string $searchQuery = '';

    // Quiz attempt tracking
    public bool $quizPassed = false;
    public ?int $quizBestScore = null;
    public int $quizAttemptCount = 0;

    public function mount($slug, $lessonId = null)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'You must be logged in to access course content.');
        }

        $this->course = Course::where('slug', $slug)->firstOrFail();

        $this->enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $this->course->id)
            ->first();

        if (!$this->enrollment) {
            abort(403, 'You must be enrolled in this course to access its content.');
        }

        $this->modules = $this->loadModules();

        // If the course is already complete and no specific lesson was requested,
        // land back on the completion/certificate screen instead of the last lesson.
        if (!$lessonId && $this->enrollment->progress >= 100) {
            // Self-heals enrollments that reached 100% without ever getting
            // a certificate issued (see Enrollment::completeIfEligible()).
            $this->enrollment->completeIfEligible();
            $this->showingCompletion = true;
            return;
        }

        if ($lessonId) {
            $lesson = Lesson::findOrFail($lessonId);
            // Respect locking — only load if module is unlocked
            if (!$this->isModuleLocked($this->modules->firstWhere('id', $lesson->course_module_id))) {
                $this->expandedModules[$lesson->course_module_id] = true;
                $this->loadLesson($lesson);
            }
        }

        if (!$this->activeLesson) {
            // Restore the last visited lesson for this enrollment
            $lastLessonId = $this->enrollment->last_lesson_id;
            if ($lastLessonId) {
                $lastLesson = Lesson::find($lastLessonId);
                if ($lastLesson) {
                    $module = $this->modules->firstWhere('id', $lastLesson->course_module_id);
                    if ($module && !$this->isModuleLocked($module)) {
                        $this->expandedModules[$lastLesson->course_module_id] = true;
                        $this->loadLesson($lastLesson);
                    }
                }
            }
        }

        if (!$this->activeLesson) {
            if ($this->course->intro_video) {
                $this->showingIntroVideo = true;
            } else {
                $firstModule = $this->modules->first();
                if ($firstModule) {
                    $this->expandedModules[$firstModule->id] = true;
                    if ($firstModule->lessons->isNotEmpty()) {
                        $this->loadLesson($firstModule->lessons->first());
                    }
                }
            }
        }
    }

    public function selectIntroVideo(): void
    {
        $this->showingIntroVideo = true;
        $this->showingCompletion = false;
        $this->activeLesson = null;
        $this->activeQuiz = null;
        $this->activeLessonContents = [];
        $this->activeLessonQuizzes = [];
    }

    private function loadModules()
    {
        return $this->course->modules()
            ->with([
                'lessons',
                'quizzes',
                'quizzes.questions',
            ])
            ->get();
    }

    public function loadLesson(Lesson $lesson)
    {
        $moduleInCourse = $this->modules->firstWhere('id', $lesson->course_module_id);
        if (!$moduleInCourse) {
            abort(404);
        }

        $this->activeLesson = $lesson;
        $module = $this->modules->firstWhere('id', $lesson->course_module_id);
        $this->activeLessonContents = $lesson->contents()->active()->ordered()->get();
        $this->activeLessonQuizzes = collect();

        $this->enrollment->updateQuietly(['last_lesson_id' => $lesson->id]);
    }

    public function selectLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $module = $this->modules->firstWhere('id', $lesson->course_module_id);

        if ($module && $this->isModuleLocked($module)) {
            return;
        }

        $this->showingIntroVideo = false;
        $this->showingCompletion = false;
        $this->activeQuiz = null;
        $this->expandedModules[$lesson->course_module_id] = true;
        $this->loadLesson($lesson);
    }

    public function selectQuiz($quizId)
    {
        foreach ($this->modules as $module) {
            if ($this->isModuleLocked($module)) continue;
            foreach ($module->quizzes as $quiz) {
                if ($quiz->id == $quizId) {
                    $this->showingIntroVideo = false;
                    $this->showingCompletion = false;
                    $this->activeLesson = null;
                    $this->activeLessonContents = [];
                    $this->activeLessonQuizzes = [];
                    $this->expandedModules[$module->id] = true;
                    $this->activeQuiz = $quiz->load('questions', 'module');
                    $this->loadQuizAttemptData($quizId);
                    return;
                }
            }
        }
    }

    private function loadQuizAttemptData(int $quizId): void
    {
        $attempts = QuizAttempt::where('quiz_id', $quizId)
            ->where('enrollment_id', $this->enrollment->id)
            ->orderByDesc('score')
            ->get();

        $this->quizAttemptCount = $attempts->count();
        $this->quizPassed       = $attempts->contains('passed', true);
        $this->quizBestScore    = $attempts->isNotEmpty() ? $attempts->max('score') : null;
    }

    public function saveQuizAttempt(array $answers): void
    {
        if (!$this->activeQuiz) return;

        // Re-derive score server-side using DB data — never trust client-sent values
        $questions   = $this->activeQuiz->questions;
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $pts          = $question->points ?? 1;
            $totalPoints += $pts;
            $submitted    = $answers[(string) $question->id] ?? null;
            if ($submitted === $question->correct_option) {
                $earnedPoints += $pts;
            }
        }

        $score  = $totalPoints > 0 ? (int) round(($earnedPoints / $totalPoints) * 100) : 0;
        $passed = $score >= $this->activeQuiz->passing_score;

        $nextAttemptNumber = QuizAttempt::where('quiz_id', $this->activeQuiz->id)
            ->where('enrollment_id', $this->enrollment->id)
            ->count() + 1;

        QuizAttempt::create([
            'user_id'        => Auth::id(),
            'quiz_id'        => $this->activeQuiz->id,
            'enrollment_id'  => $this->enrollment->id,
            'attempt_number' => $nextAttemptNumber,
            'score'          => $score,
            'earned_points'  => $earnedPoints,
            'total_points'   => $totalPoints,
            'passed'         => $passed,
            'answers'        => $answers,
            'completed_at'   => now(),
        ]);

        $this->loadQuizAttemptData($this->activeQuiz->id);
    }

    public function completeModuleAndContinue($quizId)
    {
        // Require a passing attempt before marking complete
        $hasPassed = QuizAttempt::where('quiz_id', $quizId)
            ->where('enrollment_id', $this->enrollment->id)
            ->where('passed', true)
            ->exists();

        if (!$hasPassed) return;

        // Find the module that owns this quiz
        $targetModule = null;
        foreach ($this->modules as $module) {
            foreach ($module->quizzes as $quiz) {
                if ($quiz->id == $quizId) {
                    $targetModule = $module;
                    break 2;
                }
            }
        }

        if (!$targetModule) return;

        // Mark every lesson in the module as complete
        $completed = $this->enrollment->completed_lessons ?? [];
        foreach ($targetModule->lessons as $lesson) {
            if (!in_array($lesson->id, $completed)) {
                $completed[] = $lesson->id;
            }
        }
        $this->enrollment->update(['completed_lessons' => $completed]);
        $this->recalculateProgress($completed);
        $this->enrollment->refresh();

        // Reload modules so locking state is fresh
        $this->modules = $this->loadModules();
        $modules = $this->modules->values();
        $currentIdx = $modules->search(fn($m) => $m->id === $targetModule->id);

        // Navigate to the first lesson of the next module, if one exists
        if ($currentIdx !== false && $currentIdx < $modules->count() - 1) {
            $nextModule = $modules->get($currentIdx + 1);
            $this->expandedModules[$nextModule->id] = true;
            $this->activeQuiz = null;
            $firstLesson = $nextModule->lessons->first();
            if ($firstLesson) {
                $this->loadLesson($firstLesson);
            }
        } else {
            // That was the last module — show the course completion screen
            $this->activeQuiz = null;
            $this->activeLesson = null;
            $this->showingIntroVideo = false;
            $this->showingCompletion = true;
        }
    }

    public function toggleModule($moduleId)
    {
        if (isset($this->expandedModules[$moduleId])) {
            unset($this->expandedModules[$moduleId]);
        } else {
            $this->expandedModules[$moduleId] = true;
        }
    }

    public function completeAndContinue()
    {
        $this->markCurrentLessonComplete();
        $this->advanceToNextLesson();
    }

    public function nextLesson()
    {
        $this->advanceToNextLesson();
    }

    public function markCurrentLessonComplete()
    {
        if (!$this->activeLesson) return;

        $completed = $this->enrollment->completed_lessons ?? [];

        if (!in_array($this->activeLesson->id, $completed)) {
            $completed[] = $this->activeLesson->id;
            $this->enrollment->update(['completed_lessons' => $completed]);
            $this->recalculateProgress($completed);
            $this->enrollment->refresh();
        }
    }

    public function markCurrentLessonIncomplete()
    {
        if (!$this->activeLesson) return;

        $completed = array_values(
            array_filter(
                $this->enrollment->completed_lessons ?? [],
                fn($id) => $id !== $this->activeLesson->id
            )
        );

        $this->enrollment->update(['completed_lessons' => $completed]);
        $this->recalculateProgress($completed);
        $this->enrollment->refresh();
    }

    private function advanceToNextLesson()
    {
        $allLessons = collect();
        foreach ($this->modules as $module) {
            foreach ($module->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        if (!$this->activeLesson) {
            if ($allLessons->isNotEmpty()) {
                $this->loadLesson($allLessons->first());
            }
            return;
        }

        $currentLesson = $this->activeLesson;
        $currentModule = $this->modules->firstWhere('id', $currentLesson->course_module_id);

        // If this is the last lesson in the module and the module has active quizzes, go to the quiz
        if ($currentModule) {
            $isLastInModule = $currentModule->lessons->last()?->id === $currentLesson->id;
            if ($isLastInModule) {
                $activeQuiz = $currentModule->quizzes->firstWhere('is_active', true);
                if ($activeQuiz) {
                    $this->selectQuiz($activeQuiz->id);
                    return;
                }
            }
        }

        $currentIndex = $allLessons->search(fn($l) => $l->id === $currentLesson->id);
        if ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) {
            $next = $allLessons->get($currentIndex + 1);
            $nextModule = $this->modules->firstWhere('id', $next->course_module_id);

            if (!$this->isModuleLocked($nextModule)) {
                $this->expandedModules[$next->course_module_id] = true;
                $this->loadLesson($next);
            }
        } elseif ($currentIndex !== false) {
            // That was the last lesson in the course and there was no quiz to route to
            $this->activeLesson = null;
            $this->showingCompletion = true;
        }
    }

    private function recalculateProgress(array $completedLessonIds): void
    {
        $totalLessons = $this->modules->sum(fn($m) => $m->lessons->count());
        $progress = min((int) round((count($completedLessonIds) / max($totalLessons, 1)) * 100), 100);

        if ($progress !== $this->enrollment->progress) {
            $this->enrollment->update(['progress' => $progress]);
        }

        // Explicit call: update() above is a no-op (and fires no event) when
        // progress was already 100, which would otherwise leave a completed
        // enrollment stuck without a certificate.
        $this->enrollment->completeIfEligible();
    }

    public function isModuleLocked($module): bool
    {
        if (!$module) return false;

        $modules = $this->modules->values();
        $moduleIndex = $modules->search(fn($m) => $m->id === $module->id);

        if ($moduleIndex === 0 || $moduleIndex === false) return false;

        $prevModule = $modules->get($moduleIndex - 1);
        $completedIds = $this->enrollment->completed_lessons ?? [];

        return !$prevModule->lessons->every(fn($l) => in_array($l->id, $completedIds));
    }

    public function render()
    {
        $this->modules = $this->loadModules();

        $completedLessonIds = $this->enrollment->completed_lessons ?? [];
        $lockedModules = $this->lockedModules();

        $certificate = null;
        if ($this->showingCompletion) {
            $certificate = Certificate::where('user_id', $this->enrollment->user_id)
                ->where('course_id', $this->course->id)
                ->first();
        }

        return view('livewire.courses.course-player', [
            'filteredModules' => $this->filteredModules(),
            'moduleCompletions' => $this->moduleCompletions($completedLessonIds),
            'lockedModules' => $lockedModules,
            'completedLessonIds' => $completedLessonIds,
            'moduleQuizzes' => $this->moduleQuizzes(),
            'isCurrentLessonCompleted' => $this->activeLesson
                ? in_array($this->activeLesson->id, $completedLessonIds)
                : false,
            'certificate' => $certificate,
        ]);
    }

    private function moduleQuizzes(): array
    {
        $result = [];
        foreach ($this->modules as $module) {
            $result[$module->id] = $module->quizzes
                ->filter(fn($q) => $q->is_active)
                ->values();
        }
        return $result;
    }

    private function filteredModules()
    {
        if (!$this->searchQuery) {
            return $this->modules;
        }
        return $this->modules->map(function ($module) {
            $clone = clone $module;
            $filtered = $module->lessons->filter(
                fn($l) => str_contains(strtolower($l->title), strtolower($this->searchQuery))
            )->values();
            $clone->setRelation('lessons', $filtered);
            return $clone;
        })->filter(fn($m) => $m->lessons->isNotEmpty());
    }

    private function moduleCompletions(array $completedLessonIds): array
    {
        $result = [];
        foreach ($this->modules as $module) {
            $result[$module->id] = $module->lessons->filter(
                fn($l) => in_array($l->id, $completedLessonIds)
            )->count();
        }
        return $result;
    }

    private function lockedModules(): array
    {
        $locked = [];
        $modules = $this->modules->values();
        $completedIds = $this->enrollment->completed_lessons ?? [];

        foreach ($modules as $idx => $module) {
            if ($idx === 0) {
                $locked[$module->id] = false;
                continue;
            }
            $prevModule = $modules->get($idx - 1);
            $allPrevDone = $prevModule->lessons->every(fn($l) => in_array($l->id, $completedIds));
            $locked[$module->id] = !$allPrevDone;
        }

        return $locked;
    }
}
