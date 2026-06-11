<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">My Quizzes</h1>
            <p class="text-neutral-500 dark:text-neutral-400">Test your knowledge and earn certificates</p>
        </div>
    </div>

    <!-- Quiz Result Notification -->
    @if (session()->has('quiz_result'))
        @php $result = session('quiz_result'); @endphp
        <div
            class="rounded-xl {{ $result['passed'] ? 'bg-green-50 border-green-200 dark:bg-green-900/20 dark:border-green-800' : 'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-800' }} border p-4">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6 {{ $result['passed'] ? 'text-green-600' : 'text-amber-600' }}" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="{{ $result['passed'] ? 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z' : 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
                </svg>
                <div>
                    <p
                        class="font-medium {{ $result['passed'] ? 'text-green-800 dark:text-green-200' : 'text-amber-800 dark:text-amber-200' }}">
                        {{ $result['passed'] ? 'Congratulations! You passed!' : 'Quiz Completed' }}
                    </p>
                    <p
                        class="text-sm {{ $result['passed'] ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400' }}">
                        You scored {{ number_format($result['score'], 0) }}%
                        ({{ $result['correct'] }}/{{ $result['total'] }} correct)
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Quizzes Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($this->availableQuizzes as $quiz)
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-lg bg-gradient-to-br from-[#ffbb10] to-[#ffdd00]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="truncate font-semibold text-neutral-900 dark:text-white">
                            {{ $quiz->title }}</h4>
                        <p class="truncate text-sm text-neutral-500">
                            {{ $quiz->lesson->module->course->title ?? 'Unknown Course' }}</p>
                    </div>
                </div>

                @if ($quiz->description)
                    <p class="mt-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $quiz->description }}</p>
                @endif

                <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-lg bg-neutral-50 p-2 dark:bg-neutral-700">
                        <p class="text-xs text-neutral-500">Questions</p>
                        <p class="font-semibold text-neutral-900 dark:text-white">
                            {{ $quiz->questions->count() }}</p>
                    </div>
                    <div class="rounded-lg bg-neutral-50 p-2 dark:bg-neutral-700">
                        <p class="text-xs text-neutral-500">Pass Score</p>
                        <p class="font-semibold text-neutral-900 dark:text-white">{{ $quiz->passing_score }}%
                        </p>
                    </div>
                    <div class="rounded-lg bg-neutral-50 p-2 dark:bg-neutral-700">
                        <p class="text-xs text-neutral-500">Time</p>
                        <p class="font-semibold text-neutral-900 dark:text-white">
                            {{ $quiz->time_limit ? $quiz->time_limit . 'm' : 'Unlimited' }}</p>
                    </div>
                </div>

                <button wire:click="startQuiz({{ $quiz->id }})"
                    class="mt-5 w-full rounded-lg bg-[#ffbb10] py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                    Start Quiz
                </button>
            </div>
        @empty
            <div
                class="col-span-full flex flex-col items-center justify-center rounded-xl border border-neutral-200 bg-white py-16 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="rounded-full bg-neutral-100 p-4 dark:bg-neutral-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="mt-4 text-lg font-medium text-neutral-900 dark:text-white">No quizzes available</h4>
                <p class="mt-1 text-neutral-500">Complete courses to unlock quizzes</p>
                <a href="{{ route('courses.index') }}"
                    class="mt-4 rounded-lg bg-[#ffbb10] px-6 py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                    Browse Courses
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($this->availableQuizzes->hasPages())
        <div class="mt-4">
            {{ $this->availableQuizzes->links() }}
        </div>
    @endif

    <!-- Quiz Modal -->
    @if ($showQuizModal && $selectedQuiz)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-xl bg-white dark:bg-neutral-800">
                <div
                    class="sticky top-0 flex items-center justify-between border-b border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
                    <h3 class="font-semibold text-neutral-900 dark:text-white">{{ $selectedQuiz->title }}</h3>
                    <button wire:click="closeQuizModal"
                        class="rounded-lg p-1 hover:bg-neutral-100 dark:hover:bg-neutral-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-neutral-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    @if ($selectedQuiz->description)
                        <p class="mb-4 text-sm text-neutral-600 dark:text-neutral-400">
                            {{ $selectedQuiz->description }}</p>
                    @endif
                    <div class="space-y-4">
                        @foreach ($selectedQuiz->questions as $index => $question)
                            <div class="rounded-lg border border-neutral-200 p-4 dark:border-neutral-700">
                                <p class="mb-3 font-medium text-neutral-900 dark:text-white">
                                    <span
                                        class="mr-2 inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#ffbb10] text-xs font-bold text-[#525155]">{{ $index + 1 }}</span>
                                    {{ $question->question }}
                                </p>
                                @php $options = json_decode($question->options, true) ?? []; @endphp
                                <div class="space-y-2">
                                    @foreach ($options as $key => $option)
                                        <label
                                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-neutral-200 p-3 hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-700">
                                            <input type="radio" wire:model="quizAnswers.{{ $question->id }}"
                                                value="{{ $key }}"
                                                class="h-4 w-4 text-[#ffbb10] focus:ring-[#ffbb10]">
                                            <span
                                                class="text-sm text-neutral-700 dark:text-neutral-300">{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div
                    class="sticky bottom-0 flex justify-end gap-2 border-t border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
                    <button wire:click="closeQuizModal"
                        class="rounded-lg border border-neutral-200 px-4 py-2 text-sm font-medium hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-700">
                        Cancel
                    </button>
                    <button wire:click="submitQuiz"
                        class="rounded-lg bg-[#ffbb10] px-4 py-2 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90">
                        Submit Quiz
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
