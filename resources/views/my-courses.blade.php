<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">My Courses</h1>
            <p class="text-neutral-500 dark:text-neutral-400">Manage your enrolled courses and track your progress</p>
        </div>
        <a href="{{ route('courses.index') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-[#ffbb10] px-4 py-2 text-sm font-medium text-[#525155] transition hover:bg-[#ffbb10]/90">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                    clip-rule="evenodd" />
            </svg>
            Browse More Courses
        </a>
    </div>

    <!-- Courses Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($this->enrollments as $enrollment)
            <div
                class="rounded-xl border border-neutral-200 bg-white overflow-hidden dark:border-neutral-700 dark:bg-neutral-800">
                <div class="relative">
                    <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : asset('assets/images/course/1.png') }}"
                        class="h-48 w-full object-cover" alt="{{ $enrollment->course->title }}">
                    <div class="absolute right-3 top-3">
                        @if ($enrollment->completed_at)
                            <span
                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700 dark:bg-green-900/30 dark:text-green-400">Completed</span>
                        @elseif($enrollment->progress > 0)
                            <span
                                class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">In
                                Progress</span>
                        @else
                            <span
                                class="rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 dark:bg-neutral-700 dark:text-neutral-400">Not
                                Started</span>
                        @endif
                    </div>
                </div>
                <div class="p-5">
                    <h4 class="text-lg font-semibold text-neutral-900 dark:text-white">
                        {{ $enrollment->course->title }}</h4>
                    <p class="mt-2 line-clamp-2 text-sm text-neutral-500">
                        {{ Str::limit(strip_tags($enrollment->course->description), 150) }}</p>

                    <!-- Progress Section -->
                    <div class="mt-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-neutral-500">Progress</span>
                            <span class="font-semibold text-[#ffbb10]">{{ $enrollment->progress }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-neutral-200 dark:bg-neutral-700">
                            <div class="h-2.5 rounded-full bg-[#ffbb10] transition-all duration-300"
                                style="width: {{ $enrollment->progress }}%"></div>
                        </div>
                        @if ($enrollment->completed_at)
                            <p class="mt-2 text-xs text-green-600 dark:text-green-400">
                                Completed on {{ $enrollment->completed_at->format('M d, Y') }}
                            </p>
                        @endif
                    </div>

                    <!-- Action Button -->
                    <div class="mt-5 flex items-center justify-between">
                        <span class="text-xs text-neutral-500">Enrolled
                            {{ $enrollment->created_at->format('M d, Y') }}</span>
                        <a href="{{ route('courses.learn', $enrollment->course->slug) }}"
                            class="rounded-lg bg-[#ffbb10] px-4 py-2 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                            {{ $enrollment->completed_at ? 'Review Course' : 'Continue Learning' }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div
                class="col-span-full flex flex-col items-center justify-center rounded-xl border border-neutral-200 bg-white py-16 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="rounded-full bg-neutral-100 p-4 dark:bg-neutral-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h4 class="mt-4 text-lg font-medium text-neutral-900 dark:text-white">No courses found</h4>
                <p class="mt-1 text-neutral-500">Start your learning journey today</p>
                <a href="{{ route('courses.index') }}"
                    class="mt-4 rounded-lg bg-[#ffbb10] px-6 py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                    Browse Courses
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($this->enrollments->hasPages())
        <div class="mt-4">
            {{ $this->enrollments->links() }}
        </div>
    @endif
</div>
