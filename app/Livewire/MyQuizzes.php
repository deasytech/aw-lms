<?php

namespace App\Livewire;

use App\Models\Quiz;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class MyQuizzes extends Component
{
    use WithPagination;

    public $selectedQuiz = null;
    public $quizAnswers = [];
    public $showQuizModal = false;

    public function getUser()
    {
        return Auth::user();
    }

    /**
     * Get available quizzes for enrolled courses
     *
     * @return LengthAwarePaginator<Quiz>
     */
    public function getAvailableQuizzesProperty(): LengthAwarePaginator
    {
        $user = $this->getUser();

        if (!$user) {
            return new LengthAwarePaginator([], 0, 9);
        }

        $enrolledCourseIds = $user->enrollments()->pluck('course_id');

        // Get lesson IDs that belong to enrolled courses through modules
        $lessonIds = \App\Models\Lesson::whereHas('module', function ($query) use ($enrolledCourseIds) {
            $query->whereIn('course_id', $enrolledCourseIds);
        })->pluck('id');

        return Quiz::whereIn('lesson_id', $lessonIds)
            ->where('is_active', true)
            ->with(['lesson.module.course', 'questions'])
            ->latest()
            ->paginate(9, pageName: 'quizzes_page');
    }

    public function startQuiz($quizId)
    {
        $this->selectedQuiz = Quiz::with('questions')->findOrFail($quizId);
        $this->quizAnswers = [];
        $this->showQuizModal = true;
    }

    public function submitQuiz()
    {
        $quiz = $this->selectedQuiz;
        $questions = $quiz->questions;
        $correctAnswers = 0;
        $totalQuestions = $questions->count();

        foreach ($questions as $question) {
            $userAnswer = $this->quizAnswers[$question->id] ?? null;
            if ($userAnswer === $question->correct_answer) {
                $correctAnswers++;
            }
        }

        $score = ($correctAnswers / $totalQuestions) * 100;
        $passed = $score >= $quiz->passing_score;

        // Store quiz result in session
        session()->flash('quiz_result', [
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $passed,
            'correct' => $correctAnswers,
            'total' => $totalQuestions,
        ]);

        $this->showQuizModal = false;
        $this->selectedQuiz = null;
        $this->quizAnswers = [];
    }

    public function closeQuizModal()
    {
        $this->showQuizModal = false;
        $this->selectedQuiz = null;
        $this->quizAnswers = [];
    }

    /**
     * Render the component
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var \Illuminate\View\View $view */
        $view = view('my-quizzes');
        return $view->layout('components.layouts.app');
    }
}