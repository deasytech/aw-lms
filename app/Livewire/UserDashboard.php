<?php

namespace App\Livewire;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class UserDashboard extends Component
{
  use WithPagination;

  public $activeTab = 'overview';
  public $selectedCourse = null;
  public $selectedQuiz = null;
  public $quizAnswers = [];
  public $showQuizModal = false;
  public $showCertificateModal = false;
  public $selectedCertificate = null;

  protected $queryString = ['activeTab'];

  public function mount()
  {
    $this->activeTab = request()->query('tab', 'overview');
  }

  public function setTab($tab)
  {
    $this->activeTab = $tab;
    $this->resetPage();
  }

  /**
   * Get the authenticated user
   *
   * @return User|null
   */
  private function getUser(): ?User
  {
    /** @var User|null $user */
    $user = Auth::user();
    return $user;
  }

  /**
   * Get dashboard statistics
   *
   * @return array<string, mixed>
   */
  public function getStatsProperty(): array
  {
    $user = $this->getUser();

    if (!$user) {
      return [
        'total_courses' => 0,
        'completed_courses' => 0,
        'in_progress' => 0,
        'certificates' => 0,
        'total_paid' => 0,
        'pending_invoices' => 0,
      ];
    }

    return [
      'total_courses' => $user->enrollments()->count(),
      'completed_courses' => $user->enrollments()->whereNotNull('completed_at')->count(),
      'in_progress' => $user->enrollments()->whereNull('completed_at')->where('progress', '>', 0)->count(),
      'certificates' => $user->certificates()->count(),
      'total_paid' => $user->payments()->where('status', 'success')->sum('amount'),
      'pending_invoices' => Invoice::where('customer_email', $user->email)
        ->where('status', '!=', 'paid')
        ->count(),
    ];
  }

  /**
   * Get user enrollments
   *
   * @return LengthAwarePaginator<Enrollment>
   */
  public function getEnrollmentsProperty(): LengthAwarePaginator
  {
    $user = $this->getUser();

    if (!$user) {
      return new LengthAwarePaginator([], 0, 6);
    }

    return $user
      ->enrollments()
      ->with('course')
      ->latest()
      ->paginate(6, pageName: 'enrollments_page');
  }

  /**
   * Get user invoices
   *
   * @return LengthAwarePaginator<Invoice>
   */
  public function getInvoicesProperty(): LengthAwarePaginator
  {
    $user = $this->getUser();

    if (!$user) {
      return new LengthAwarePaginator([], 0, 6);
    }

    return Invoice::where('customer_email', $user->email)
      ->with('items')
      ->latest()
      ->paginate(6, pageName: 'invoices_page');
  }

  /**
   * Get user certificates
   *
   * @return LengthAwarePaginator<Certificate>
   */
  public function getCertificatesProperty(): LengthAwarePaginator
  {
    $user = $this->getUser();

    if (!$user) {
      return new LengthAwarePaginator([], 0, 6);
    }

    return $user
      ->certificates()
      ->with('course')
      ->latest()
      ->paginate(6, pageName: 'certificates_page');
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
      return new LengthAwarePaginator([], 0, 6);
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
      ->paginate(6, pageName: 'quizzes_page');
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

    if (!$quiz) {
      return;
    }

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

    // Store quiz result in session or database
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

    $this->activeTab = 'results';
  }

  public function closeQuizModal()
  {
    $this->showQuizModal = false;
    $this->selectedQuiz = null;
    $this->quizAnswers = [];
  }

  public function viewCertificate($certificateId)
  {
    $this->selectedCertificate = Certificate::with(['course', 'user'])->findOrFail($certificateId);
    $this->showCertificateModal = true;
  }

  public function closeCertificateModal()
  {
    $this->showCertificateModal = false;
    $this->selectedCertificate = null;
  }

  public function downloadCertificate($certificateId)
  {
    $certificate = Certificate::with(['course', 'user'])->findOrFail($certificateId);

    // Generate PDF or redirect to download
    return redirect()->route('certificates.download', $certificate->certificate_code);
  }

  /**
   * Get recent user activities
   *
   * @return Collection<int, array<string, mixed>>
   */
  public function getRecentActivitiesProperty(): Collection
  {
    $user = $this->getUser();

    if (!$user) {
      return collect();
    }

    $activities = collect();

    // Add enrollments
    $enrollments = $user->enrollments()
      ->with('course')
      ->latest()
      ->take(5)
      ->get()
      ->map(fn($e) => [
        'type' => 'enrollment',
        'title' => "Enrolled in {$e->course->title}",
        'date' => $e->created_at,
        'icon' => 'book-open',
        'color' => 'blue',
      ]);

    // Add payments
    $payments = $user->payments()
      ->latest()
      ->take(5)
      ->get()
      ->map(fn($p) => [
        'type' => 'payment',
        'title' => "Payment of ₦" . number_format($p->amount, 0),
        'date' => $p->created_at,
        'icon' => 'credit-card',
        'color' => 'green',
      ]);

    // Add certificates
    $certificates = $user->certificates()
      ->with('course')
      ->latest()
      ->take(5)
      ->get()
      ->map(fn($c) => [
        'type' => 'certificate',
        'title' => "Earned certificate for {$c->course->title}",
        'date' => $c->issued_at,
        'icon' => 'award',
        'color' => 'yellow',
      ]);

    return $activities
      ->merge($enrollments)
      ->merge($payments)
      ->merge($certificates)
      ->sortByDesc('date')
      ->take(10);
  }

  /**
   * Render the component
   *
   * @return \Illuminate\View\View
   */
  public function render()
  {
    /** @var \Illuminate\View\View $view */
    $view = view('dashboard');
    return $view->layout('components.layouts.app');
  }
}
