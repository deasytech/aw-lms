<div class="flex h-full w-full flex-1 flex-col gap-6 p-2">
    <!-- Welcome Hero Section -->
    <div
        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#525155] via-[#525155] to-[#ffbb10] p-8 text-white shadow-xl">
        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRoLTJ2LTRoMnY0em0wLTZ2LTRoLTJ2NGgyem0tNiA2aC00djJoNHYtMnptMC02di00aC00djRoNHptLTYgNmgtNHYyaDR2LTJ6bTAtNnYtNGgtNHY0aDR6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-30">
        </div>
        <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-5">
                <div class="relative">
                    <div
                        class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm text-2xl font-bold text-white shadow-lg ring-4 ring-white/10">
                        {{ Auth::user()->initials() }}
                    </div>
                    <div
                        class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#ffbb10] text-xs font-bold text-[#525155] ring-2 ring-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-white/80">Welcome back,</p>
                    <h1 class="text-3xl font-bold tracking-tight">{{ Auth::user()->name }}</h1>
                    <p class="mt-1 text-sm text-white/70">Track your progress and achieve your goals</p>
                </div>
            </div>
            <a href="{{ route('courses.index') }}"
                class="group inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-[#525155] shadow-lg transition-all hover:bg-[#ffbb10] hover:shadow-xl hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:rotate-12"
                    viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                        clip-rule="evenodd" />
                </svg>
                Explore Courses
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Courses -->
        <div
            class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-sm transition-all hover:shadow-md dark:bg-neutral-800">
            <div
                class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-[#ffbb10]/10 transition-transform group-hover:scale-110">
            </div>
            <div class="relative">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#ffbb10]/10 text-[#ffbb10]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <p class="mt-3 text-2xl font-bold text-neutral-900 dark:text-white">{{ $this->stats['total_courses'] }}
                </p>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Courses</p>
                <div class="mt-2 flex items-center gap-1 text-xs text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Enrolled</span>
                </div>
            </div>
        </div>

        <!-- Completed -->
        <div
            class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-sm transition-all hover:shadow-md dark:bg-neutral-800">
            <div
                class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-green-500/10 transition-transform group-hover:scale-110">
            </div>
            <div class="relative">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-900/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="mt-3 text-2xl font-bold text-neutral-900 dark:text-white">
                    {{ $this->stats['completed_courses'] }}</p>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Completed</p>
                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-neutral-100 dark:bg-neutral-700">
                    <div class="h-full rounded-full bg-green-500 transition-all duration-500"
                        style="width: {{ $this->stats['total_courses'] > 0 ? ($this->stats['completed_courses'] / $this->stats['total_courses']) * 100 : 0 }}%">
                    </div>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div
            class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-sm transition-all hover:shadow-md dark:bg-neutral-800">
            <div
                class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-purple-500/10 transition-transform group-hover:scale-110">
            </div>
            <div class="relative">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="mt-3 text-2xl font-bold text-neutral-900 dark:text-white">{{ $this->stats['in_progress'] }}
                </p>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">In Progress</p>
                <div class="mt-2 flex items-center gap-1 text-xs text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Keep learning!</span>
                </div>
            </div>
        </div>

        <!-- Certificates -->
        <div
            class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-sm transition-all hover:shadow-md dark:bg-neutral-800">
            <div
                class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-amber-500/10 transition-transform group-hover:scale-110">
            </div>
            <div class="relative">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-100 text-amber-600 dark:bg-amber-900/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <p class="mt-3 text-2xl font-bold text-neutral-900 dark:text-white">{{ $this->stats['certificates'] }}
                </p>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Certificates</p>
                <a href="{{ route('my-certificates') }}"
                    class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[#ffbb10] hover:underline">
                    View all
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Recent Courses Section -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Recent Courses</h2>
                <a href="{{ route('my-courses') }}"
                    class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-sm font-medium text-[#525155] bg-[#ffbb10]/10 hover:bg-[#ffbb10]/20 transition-colors">
                    View All
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            @if ($this->enrollments->count() > 0)
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($this->enrollments->take(4) as $enrollment)
                        <div
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm transition-all hover:shadow-md dark:bg-neutral-800">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : asset('assets/images/course/1.png') }}"
                                    alt=""
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-3 left-3 right-3">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                        @if ($enrollment->completed_at) bg-green-100 text-green-800
                                        @elseif($enrollment->progress > 0) bg-amber-100 text-amber-800
                                        @else bg-neutral-100 text-neutral-800 @endif">
                                        @if ($enrollment->completed_at)
                                            Completed
                                        @elseif($enrollment->progress > 0)
                                            In Progress
                                        @else
                                            Not Started
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-neutral-900 dark:text-white line-clamp-1">
                                    {{ $enrollment->course->title }}</h3>
                                <p class="mt-1 text-xs text-neutral-500">{{ $enrollment->course->category }}</p>

                                <div class="mt-3">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="text-neutral-500">Progress</span>
                                        <span class="font-medium text-[#ffbb10]">{{ $enrollment->progress }}%</span>
                                    </div>
                                    <div
                                        class="h-1.5 w-full overflow-hidden rounded-full bg-neutral-100 dark:bg-neutral-700">
                                        <div class="h-full rounded-full bg-[#ffbb10] transition-all duration-500"
                                            style="width: {{ $enrollment->progress }}%"></div>
                                    </div>
                                </div>
                                <a href="{{ route('courses.learn', $enrollment->course->slug) }}"
                                    class="mt-4 flex w-full items-center justify-center gap-1 rounded-lg bg-neutral-100 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-[#ffbb10] hover:text-[#525155] dark:bg-neutral-700 dark:text-neutral-300 dark:hover:bg-[#ffbb10] dark:hover:text-[#525155]">
                                    @if ($enrollment->completed_at)
                                        Review Course
                                    @else
                                        Continue Learning
                                    @endif
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="flex flex-col items-center justify-center rounded-xl bg-white py-12 shadow-sm dark:bg-neutral-800">
                    <div class="rounded-full bg-neutral-100 p-4 dark:bg-neutral-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-neutral-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-medium text-neutral-900 dark:text-white">No courses yet</h3>
                    <p class="mt-1 text-sm text-neutral-500">Start your learning journey today</p>
                    <a href="{{ route('courses.index') }}"
                        class="mt-4 rounded-lg bg-[#ffbb10] px-5 py-2 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90">
                        Browse Courses
                    </a>
                </div>
            @endif
        </div>

        <!-- Sidebar Content -->
        <div class="space-y-6">
            <!-- Activity Feed -->
            <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-neutral-800">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Recent Activity</h2>
                <div class="mt-4 space-y-4">
                    @forelse($this->recentActivities->take(5) as $activity)
                        <div class="flex gap-3">
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg 
                                @if ($activity['icon'] === 'book-open') bg-blue-100 text-blue-600 dark:bg-blue-900/30
                                @elseif($activity['icon'] === 'credit-card') bg-green-100 text-green-600 dark:bg-green-900/30
                                @else bg-amber-100 text-amber-600 dark:bg-amber-900/30 @endif">
                                @if ($activity['icon'] === 'book-open')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                @elseif($activity['icon'] === 'credit-card')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-neutral-900 dark:text-white">
                                    {{ $activity['title'] }}</p>
                                <p class="text-xs text-neutral-500">{{ $activity['date']->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500 text-center py-4">No recent activity</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Links -->
            <div class="rounded-xl bg-gradient-to-br from-[#525155] to-[#525155] p-5 text-white">
                <h2 class="text-lg font-semibold">Quick Actions</h2>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('my-quizzes') }}"
                        class="flex items-center gap-3 rounded-lg bg-white/10 p-3 transition-colors hover:bg-white/20">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Take a Quiz</p>
                            <p class="text-xs text-white/70">Test your knowledge</p>
                        </div>
                    </a>
                    <a href="{{ route('my-invoices') }}"
                        class="flex items-center gap-3 rounded-lg bg-white/10 p-3 transition-colors hover:bg-white/20">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium">View Invoices</p>
                            <p class="text-xs text-white/70">{{ $this->stats['pending_invoices'] }} pending</p>
                        </div>
                    </a>
                    <a href="{{ route('my-certificates') }}"
                        class="flex items-center gap-3 rounded-lg bg-white/10 p-3 transition-colors hover:bg-white/20">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Certificates</p>
                            <p class="text-xs text-white/70">{{ $this->stats['certificates'] }} earned</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
