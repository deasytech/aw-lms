<div class="user-dashboard">
    <div class="breadcrumb fix" style="background: linear-gradient(135deg, #525155 0%, #6f42c1 100%);">
        <div class="container">
            <div class="breadcrumb-wrapper" style="display: flex; align-items: center;">
                <div class="col-lg-8" style="display: flex; align-items: center;">
                    <div class="user-avatar"
                        style="width: 60px; height: 60px; background: #ffbb10; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 600; color: #525155; margin-right: 15px; flex-shrink: 0;">
                        {{ Auth::user()->initials() }}
                    </div>
                    <div class="breadcrumb-content">
                        <h3 class="breadcrumb-content__title">Welcome back, {{ Auth::user()->name }}!</h3>
                        <ul class="breadcrumb-content__items">
                            <li>Manage your courses and track progress</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('courses.index') }}" class="btn btn-sm"
                        style="background: #ffbb10; color: #525155; font-weight: 500;">
                        <i class="fa-solid fa-plus me-1"></i>Browse Courses
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Navigation -->
    <section class="dashboard-nav py-2 bg-white border-bottom">
        <div class="container">
            <div class="dashboard-tabs d-flex flex-wrap gap-1">
                <button wire:click="setTab('overview')"
                    class="dashboard-tab {{ $activeTab === 'overview' ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie me-1"></i>Overview
                </button>
                <button wire:click="setTab('courses')"
                    class="dashboard-tab {{ $activeTab === 'courses' ? 'active' : '' }}">
                    <i class="fa-solid fa-book-open me-1"></i>Courses
                </button>
                <button wire:click="setTab('invoices')"
                    class="dashboard-tab {{ $activeTab === 'invoices' ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar me-1"></i>Invoices
                </button>
                <button wire:click="setTab('quizzes')"
                    class="dashboard-tab {{ $activeTab === 'quizzes' ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-question me-1"></i>Quizzes
                </button>
                <button wire:click="setTab('certificates')"
                    class="dashboard-tab {{ $activeTab === 'certificates' ? 'active' : '' }}">
                    <i class="fa-solid fa-certificate me-1"></i>Certificates
                </button>
            </div>
        </div>
    </section>

    <!-- Dashboard Content -->
    <section class="dashboard-content py-4" style="background: #f5f6f8; min-height: 600px;">
        <div class="container">
            <!-- Overview Tab -->
            @if ($activeTab === 'overview')
                <div class="overview-tab">
                    <!-- Statistics Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(255,187,16,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-book-open" style="color: #ffbb10; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">{{ $this->stats['total_courses'] }}
                                </h3>
                                <p class="text-muted mb-0 small">Total Courses</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(40,167,69,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-check-circle" style="color: #28a745; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">
                                    {{ $this->stats['completed_courses'] }}</h3>
                                <p class="text-muted mb-0 small">Completed</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(111,66,193,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-spinner" style="color: #6f42c1; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">{{ $this->stats['in_progress'] }}
                                </h3>
                                <p class="text-muted mb-0 small">In Progress</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(255,193,7,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-award" style="color: #ffc107; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">{{ $this->stats['certificates'] }}
                                </h3>
                                <p class="text-muted mb-0 small">Certificates</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(220,53,69,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-file-invoice" style="color: #dc3545; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">
                                    {{ $this->stats['pending_invoices'] }}</h3>
                                <p class="text-muted mb-0 small">Pending</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm h-100 text-center">
                                <div class="stat-icon mx-auto mb-2"
                                    style="width: 40px; height: 40px; background: rgba(23,162,184,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-wallet" style="color: #17a2b8; font-size: 16px;"></i>
                                </div>
                                <h3 class="h5 mb-1 fw-bold" style="color: #525155;">
                                    {{ $this->getUser()?->payments()?->where('status', 'success')?->first()?->currency_symbol ?? '₦' }}{{ number_format($this->stats['total_paid'], 0) }}
                                </h3>
                                <p class="text-muted mb-0 small">Total Spent</p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Recent Courses -->
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div
                                    class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold" style="color: #525155;">
                                        <i class="fa-solid fa-graduation-cap me-2" style="color: #ffbb10;"></i>Recent
                                        Courses
                                    </h6>
                                    <button wire:click="setTab('courses')"
                                        class="btn btn-link text-decoration-none p-0"
                                        style="color: #ffbb10; font-size: 13px;">View All</button>
                                </div>
                                <div class="card-body p-0">
                                    @if ($this->enrollments->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="py-3 px-3">Course</th>
                                                        <th class="py-3 px-3" style="width: 120px;">Progress</th>
                                                        <th class="py-3 px-3" style="width: 100px;">Status</th>
                                                        <th class="py-3 px-3" style="width: 90px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($this->enrollments->take(5) as $enrollment)
                                                        <tr>
                                                            <td class="py-3 px-3">
                                                                <div class="d-flex align-items-center gap-3">
                                                                    <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : asset('assets/images/course/1.png') }}"
                                                                        alt="" class="rounded-2"
                                                                        style="width: 48px; height: 36px; object-fit: cover;">
                                                                    <div>
                                                                        <div class="fw-semibold text-truncate"
                                                                            style="color: #525155; max-width: 200px;">
                                                                            {{ $enrollment->course->title }}</div>
                                                                        <small
                                                                            class="text-muted">{{ $enrollment->course->category }}</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="py-3 px-3">
                                                                <div class="progress"
                                                                    style="height: 6px; width: 100px;">
                                                                    <div class="progress-bar"
                                                                        style="background: #ffbb10; width: {{ $enrollment->progress }}%;">
                                                                    </div>
                                                                </div>
                                                                <small class="text-muted">{{ $enrollment->progress }}%
                                                                    complete</small>
                                                            </td>
                                                            <td class="py-3 px-3">
                                                                @if ($enrollment->completed_at)
                                                                    <span class="badge bg-success">Completed</span>
                                                                @elseif($enrollment->progress > 0)
                                                                    <span class="badge bg-warning text-dark">In
                                                                        Progress</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Not Started</span>
                                                                @endif
                                                            </td>
                                                            <td class="py-3 px-3">
                                                                <a href="{{ route('courses.view', $enrollment->course->slug) }}"
                                                                    class="btn btn-sm"
                                                                    style="background: #ffbb10; color: #525155;">Continue</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fa-solid fa-book-open fa-2x text-muted mb-3"></i>
                                            <p class="text-muted mb-3">You haven't enrolled in any courses yet.</p>
                                            <a href="{{ route('courses.index') }}" class="btn btn-sm"
                                                style="background: #ffbb10; color: #525155;">Browse Courses</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div class="card-header bg-white border-0 py-3 px-3">
                                    <h6 class="mb-0 fw-semibold" style="color: #525155;">
                                        <i class="fa-solid fa-clock-rotate-left me-2"
                                            style="color: #ffbb10;"></i>Recent Activity
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="activity-timeline">
                                        @forelse($this->recentActivities as $activity)
                                            <div
                                                class="activity-item d-flex gap-3 mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                                <div class="activity-icon flex-shrink-0"
                                                    style="width: 36px; height: 36px; background: rgba(255,187,16,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fa-solid fa-{{ $activity['icon'] }}"
                                                        style="color: #ffbb10; font-size: 14px;"></i>
                                                </div>
                                                <div>
                                                    <p class="mb-1 fw-medium" style="color: #525155;">
                                                        {{ $activity['title'] }}</p>
                                                    <small
                                                        class="text-muted">{{ $activity['date']->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center py-4">
                                                <p class="text-muted mb-0">No recent activity</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Courses Tab -->
            @if ($activeTab === 'courses')
                <div class="courses-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-semibold" style="color: #525155;">My Courses</h5>
                    </div>
                    <div class="row g-3">
                        @forelse($this->enrollments as $enrollment)
                            <div class="col-md-6 col-lg-4">
                                <div class="course-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                                    <div class="position-relative">
                                        <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : asset('assets/images/course/1.png') }}"
                                            class="w-100" style="height: 160px; object-fit: cover;"
                                            alt="{{ $enrollment->course->title }}">
                                        <div class="position-absolute top-0 end-0 m-3">
                                            @if ($enrollment->completed_at)
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($enrollment->progress > 0)
                                                <span class="badge bg-warning text-dark">In Progress</span>
                                            @else
                                                <span class="badge bg-secondary">Not Started</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        <h6 class="mb-2 fw-semibold" style="color: #525155;">
                                            {{ $enrollment->course->title }}</h6>
                                        <p class="text-muted small mb-3">
                                            {{ Str::limit($enrollment->course->description, 80) }}</p>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Progress</small>
                                                <small class="fw-semibold"
                                                    style="color: #ffbb10;">{{ $enrollment->progress }}%</small>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar"
                                                    style="background: #ffbb10; width: {{ $enrollment->progress }}%;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">Enrolled
                                                {{ $enrollment->created_at->format('M d, Y') }}</small>
                                            <a href="{{ route('courses.view', $enrollment->course->slug) }}"
                                                class="btn btn-sm" style="background: #ffbb10; color: #525155;">
                                                {{ $enrollment->completed_at ? 'Review' : 'Continue' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                                    <i class="fa-solid fa-book-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No courses found</h5>
                                    <p class="text-muted mb-3">Start your learning journey today</p>
                                    <a href="{{ route('courses.index') }}" class="btn btn-sm"
                                        style="background: #ffbb10; color: #525155;">Browse Courses</a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $this->enrollments->links() }}</div>
                </div>
            @endif

            <!-- Invoices Tab -->
            @if ($activeTab === 'invoices')
                <div class="invoices-tab">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div
                            class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold" style="color: #525155;">
                                <i class="fa-solid fa-file-invoice-dollar me-2" style="color: #ffbb10;"></i>My
                                Invoices
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @if ($this->invoices->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="py-3 px-3">Invoice #</th>
                                                <th class="py-3 px-3">Date</th>
                                                <th class="py-3 px-3">Amount</th>
                                                <th class="py-3 px-3">Status</th>
                                                <th class="py-3 px-3">Due Date</th>
                                                <th class="py-3 px-3">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($this->invoices as $invoice)
                                                <tr>
                                                    <td class="py-3 px-3">
                                                        <span class="fw-semibold"
                                                            style="color: #525155;">{{ $invoice->invoice_number }}</span>
                                                    </td>
                                                    <td class="py-3 px-3">
                                                        {{ $invoice->invoice_date->format('M d, Y') }}</td>
                                                    <td class="py-3 px-3">
                                                        <span class="fw-bold"
                                                            style="color: #525155;">{{ $invoice->formatted_total_amount }}</span>
                                                    </td>
                                                    <td class="py-3 px-3">
                                                        @php
                                                            $statusColors = [
                                                                'paid' => 'success',
                                                                'sent' => 'info',
                                                                'draft' => 'secondary',
                                                                'overdue' => 'danger',
                                                                'cancelled' => 'warning',
                                                            ];
                                                        @endphp
                                                        <span
                                                            class="badge bg-{{ $statusColors[$invoice->status] ?? 'secondary' }}">{{ $invoice->status }}</span>
                                                    </td>
                                                    <td class="py-3 px-3">
                                                        @if ($invoice->isOverdue())
                                                            <span
                                                                class="text-danger">{{ $invoice->due_date->format('M d, Y') }}
                                                                <span class="badge bg-danger">Overdue</span></span>
                                                        @else
                                                            {{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}
                                                        @endif
                                                    </td>
                                                    <td class="py-3 px-3">
                                                        <div class="btn-group">
                                                            <a href="{{ route('course.invoice.show', $invoice->invoice_number) }}"
                                                                class="btn btn-sm btn-outline-primary"
                                                                target="_blank">
                                                                <i class="fa-solid fa-eye"></i>
                                                            </a>
                                                            @if ($invoice->status !== 'paid')
                                                                @php
                                                                    $courseId = null;
                                                                    if ($invoice->items->isNotEmpty()) {
                                                                        $description =
                                                                            $invoice->items->first()->description ?? '';
                                                                        if (
                                                                            preg_match(
                                                                                '/course.*?(\d+)/i',
                                                                                $description,
                                                                                $matches,
                                                                            )
                                                                        ) {
                                                                            $courseId = $matches[1];
                                                                        }
                                                                    }
                                                                @endphp
                                                                @if ($courseId)
                                                                    <a href="{{ route('course.payment.initialize', ['course' => $courseId]) }}"
                                                                        class="btn btn-sm"
                                                                        style="background: #ffbb10; color: #525155;">Pay</a>
                                                                @else
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-secondary"
                                                                        disabled>-</button>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3">{{ $this->invoices->links() }}</div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fa-solid fa-file-invoice fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No invoices found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Quizzes Tab -->
            @if ($activeTab === 'quizzes')
                <div class="quizzes-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0 fw-semibold" style="color: #525155;">Available Quizzes</h5>
                            <p class="text-muted mb-0 small">Test your knowledge and earn certificates</p>
                        </div>
                    </div>

                    @if (session()->has('quiz_result'))
                        @php $result = session('quiz_result'); @endphp
                        <div class="alert {{ $result['passed'] ? 'alert-success' : 'alert-warning' }} mb-3">
                            <div class="d-flex align-items-center">
                                <i
                                    class="fa-solid {{ $result['passed'] ? 'fa-trophy' : 'fa-circle-info' }} fa-lg me-3"></i>
                                <div>
                                    <strong>{{ $result['passed'] ? 'Congratulations! You passed!' : 'Quiz Completed' }}</strong>
                                    <p class="mb-0">You scored {{ number_format($result['score'], 0) }}%
                                        ({{ $result['correct'] }}/{{ $result['total'] }} correct)</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row g-3">
                        @forelse($this->availableQuizzes as $quiz)
                            <div class="col-md-6 col-lg-4">
                                <div class="quiz-card bg-white rounded-3 shadow-sm p-3 h-100">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="quiz-icon"
                                            style="width: 48px; height: 48px; background: linear-gradient(135deg, #ffbb10 0%, #ffdd00 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-clipboard-question text-white fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-semibold" style="color: #525155;">{{ $quiz->title }}
                                            </h6>
                                            <small
                                                class="text-muted">{{ $quiz->lesson->module->course->title ?? 'Unknown Course' }}</small>
                                        </div>
                                    </div>

                                    <div class="row g-2 text-center mb-3">
                                        <div class="col-4">
                                            <div class="p-2 rounded-2" style="background: #f8f9fa;">
                                                <small class="d-block text-muted"
                                                    style="font-size: 11px;">Questions</small>
                                                <span class="fw-bold"
                                                    style="color: #525155;">{{ $quiz->questions->count() }}</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-2" style="background: #f8f9fa;">
                                                <small class="d-block text-muted" style="font-size: 11px;">Pass
                                                    Score</small>
                                                <span class="fw-bold"
                                                    style="color: #525155;">{{ $quiz->passing_score }}%</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-2" style="background: #f8f9fa;">
                                                <small class="d-block text-muted"
                                                    style="font-size: 11px;">Time</small>
                                                <span class="fw-bold"
                                                    style="color: #525155;">{{ $quiz->time_limit ? $quiz->time_limit . 'm' : 'Unlimited' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <button wire:click="startQuiz({{ $quiz->id }})" class="btn w-100"
                                        style="background: #ffbb10; color: #525155; font-weight: 500;">
                                        <i class="fa-solid fa-play me-2"></i>Start Quiz
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                                    <i class="fa-solid fa-clipboard-question fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No quizzes available</h5>
                                    <p class="text-muted mb-3">Complete courses to unlock quizzes</p>
                                    <a href="{{ route('courses.index') }}" class="btn btn-sm"
                                        style="background: #ffbb10; color: #525155;">Browse Courses</a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $this->availableQuizzes->links() }}</div>
                </div>
            @endif

            <!-- Certificates Tab -->
            @if ($activeTab === 'certificates')
                <div class="certificates-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0 fw-semibold" style="color: #525155;">My Certificates</h5>
                            <p class="text-muted mb-0 small">Your achievements and credentials</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        @forelse($this->certificates as $certificate)
                            <div class="col-md-6 col-lg-4">
                                <div class="certificate-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                                    <div class="certificate-preview p-4 text-center"
                                        style="background: linear-gradient(135deg, #ffbb10 0%, #ffdd00 100%);">
                                        <i class="fa-solid fa-certificate fa-3x text-white mb-2"></i>
                                        <h6 class="text-white mb-1 fw-semibold">Certificate</h6>
                                        <p class="text-white opacity-75 mb-0 small">{{ $certificate->course->title }}
                                        </p>
                                    </div>
                                    <div class="p-3">
                                        <div class="mb-2">
                                            <small class="text-muted d-block">Certificate ID</small>
                                            <span class="fw-mono fw-semibold"
                                                style="color: #525155; font-family: monospace; font-size: 13px;">{{ $certificate->certificate_code }}</span>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Issued
                                                {{ $certificate->issued_at->format('F d, Y') }}</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button wire:click="viewCertificate({{ $certificate->id }})"
                                                class="btn btn-outline-primary flex-fill btn-sm">
                                                <i class="fa-solid fa-eye me-2"></i>View
                                            </button>
                                            <button wire:click="downloadCertificate({{ $certificate->id }})"
                                                class="btn flex-fill btn-sm"
                                                style="background: #ffbb10; color: #525155;">
                                                <i class="fa-solid fa-download me-2"></i>PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                                    <i class="fa-solid fa-certificate fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No certificates yet</h5>
                                    <p class="text-muted mb-3">Complete courses to earn certificates</p>
                                    <a href="{{ route('courses.index') }}" class="btn btn-sm"
                                        style="background: #ffbb10; color: #525155;">Browse Courses</a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $this->certificates->links() }}</div>
                </div>
            @endif
        </div>
    </section>

    <!-- Quiz Modal -->
    @if ($showQuizModal && $selectedQuiz)
        <div class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 rounded-3">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-semibold" style="color: #525155;">{{ $selectedQuiz->title }}</h5>
                        <button type="button" class="btn-close" wire:click="closeQuizModal"></button>
                    </div>
                    <div class="modal-body p-3">
                        @if ($selectedQuiz->description)
                            <p class="text-muted mb-3">{{ $selectedQuiz->description }}</p>
                        @endif
                        <div class="quiz-questions">
                            @foreach ($selectedQuiz->questions as $index => $question)
                                <div class="question-card bg-light rounded-3 p-3 mb-3">
                                    <h6 class="mb-3 fw-medium" style="color: #525155;">
                                        <span class="badge me-2"
                                            style="background: #ffbb10; color: #525155;">{{ $index + 1 }}</span>
                                        {{ $question->question }}
                                    </h6>
                                    @php $options = json_decode($question->options, true) ?? []; @endphp
                                    <div class="options">
                                        @foreach ($options as $key => $option)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio"
                                                    wire:model="quizAnswers.{{ $question->id }}"
                                                    value="{{ $key }}"
                                                    id="q{{ $question->id }}_{{ $key }}">
                                                <label class="form-check-label"
                                                    for="q{{ $question->id }}_{{ $key }}">{{ $option }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary btn-sm"
                            wire:click="closeQuizModal">Cancel</button>
                        <button type="button" class="btn btn-sm" wire:click="submitQuiz"
                            style="background: #ffbb10; color: #525155; font-weight: 500;">Submit Quiz</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Certificate Modal -->
    @if ($showCertificateModal && $selectedCertificate)
        <div class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,0.8);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 bg-transparent position-absolute w-100"
                        style="z-index: 10; top: 15px; right: 15px;">
                        <button type="button" class="btn-close btn-close-white ms-auto"
                            wire:click="closeCertificateModal"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="certificate-view p-4 text-center"
                            style="background: linear-gradient(135deg, #fff9e6 0%, #ffffff 50%, #fff9e6 100%); border: 16px solid #ffbb10;">
                            <div class="certificate-border p-4" style="border: 2px solid #525155;">
                                <i class="fa-solid fa-certificate fa-3x mb-3" style="color: #ffbb10;"></i>
                                <h6 class="text-uppercase mb-2"
                                    style="color: #525155; letter-spacing: 3px; font-size: 12px;">
                                    {{ $selectedCertificate->certificate_type }}</h6>
                                <h3 class="mb-2 fw-bold" style="color: #525155;">
                                    {{ $selectedCertificate->user->name }}</h3>
                                <p class="mb-3" style="color: #525155;">has successfully completed</p>
                                <h4 class="mb-3 fw-bold" style="color: #ffbb10;">
                                    {{ $selectedCertificate->course->title }}</h4>
                                <div class="mb-3">
                                    <p class="mb-1" style="color: #525155;">Issued on
                                        {{ $selectedCertificate->issued_at->format('F d, Y') }}</p>
                                    <p class="mb-0" style="color: #525155; font-size: 12px;">Certificate ID:
                                        {{ $selectedCertificate->certificate_code }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-top">
                                    <div class="row align-items-center">
                                        <div class="col-6 text-start">
                                            <div style="border-bottom: 2px solid #525155; display: inline-block;">
                                                <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo"
                                                    style="height: 40px;">
                                            </div>
                                            <p class="mt-2 mb-0 small text-muted">Albert and Wand Consultancy</p>
                                        </div>
                                        <div class="col-6 text-end">
                                            <div
                                                style="border-bottom: 2px solid #525155; display: inline-block; min-width: 120px;">
                                            </div>
                                            <p class="mt-2 mb-0 small text-muted">Authorized Signature</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 justify-content-center bg-transparent">
                        <button wire:click="downloadCertificate({{ $selectedCertificate->id }})" class="btn btn-sm"
                            style="background: #ffbb10; color: #525155; font-weight: 500;">
                            <i class="fa-solid fa-download me-2"></i>Download Certificate
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .user-dashboard {
            min-height: 100vh;
        }

        .dashboard-nav {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: sticky;
            top: 0;
            z-index: 9999;
            background: white !important;
        }

        .dashboard-tabs {
            border-bottom: none;
            display: flex !important;
            visibility: visible !important;
        }

        .dashboard-tab {
            display: inline-flex !important;
            align-items: center;
            padding: 8px 16px;
            border: none;
            background: transparent;
            color: #525155;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.2s ease;
            white-space: nowrap;
            cursor: pointer;
        }

        .dashboard-tab:hover {
            background: rgba(255, 187, 16, 0.1);
            color: #525155;
        }

        .dashboard-tab.active {
            background: #ffbb10;
            color: #525155;
            font-weight: 600;
        }

        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
        }

        .course-card,
        .quiz-card,
        .certificate-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .course-card:hover,
        .quiz-card:hover,
        .certificate-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .progress {
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 4px;
            transition: width 0.4s ease;
        }

        .activity-timeline {
            position: relative;
        }

        .activity-item:last-child {
            border-bottom: none !important;
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }

        .form-check-input:checked {
            background-color: #ffbb10;
            border-color: #ffbb10;
        }

        .btn-outline-primary {
            color: #ffbb10;
            border-color: #ffbb10;
        }

        .btn-outline-primary:hover {
            background-color: #ffbb10;
            border-color: #ffbb10;
            color: #525155;
        }

        .page-link {
            color: #ffbb10;
        }

        .page-link:hover {
            background-color: rgba(255, 187, 16, 0.1);
            color: #ffbb10;
        }

        .page-item.active .page-link {
            background-color: #ffbb10;
            border-color: #ffbb10;
            color: #525155;
        }

        .modal-content {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .question-card {
            transition: all 0.2s ease;
        }

        .question-card:hover {
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
        }

        .certificate-view {
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            .dashboard-tabs {
                overflow-x: auto;
                flex-wrap: nowrap;
                -webkit-overflow-scrolling: touch;
            }

            .stat-card {
                text-align: center;
            }
        }
    </style>
</div>
