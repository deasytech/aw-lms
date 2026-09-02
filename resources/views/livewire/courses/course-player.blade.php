<div class="flex h-screen overflow-hidden bg-white" x-data="{ sidebarOpen: window.matchMedia('(min-width: 768px)').matches }"
    style="font-family: 'Instrument Sans', sans-serif;">

    {{-- Mobile drawer backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 z-30 md:hidden"></div>

    {{-- ===== LEFT SIDEBAR: Course Navigation ===== --}}
    <aside
        class="fixed md:static inset-y-0 left-0 z-40 w-[85%] max-w-[360px] md:w-[360px] md:min-w-[360px] border-r border-gray-200 bg-white flex flex-col overflow-hidden shadow-xl md:shadow-none transition-all duration-300"
        x-show="sidebarOpen" x-cloak>

        {{-- Course Title + Progress --}}
        <div class="px-5 pt-5 pb-4 border-b border-gray-100">
            <h1 class="text-[17px] font-bold text-gray-900 leading-snug mb-3">{{ $course->title }}</h1>
            <div class="h-[3px] bg-gray-200 rounded-full mb-1.5 overflow-hidden">
                <div class="h-full bg-gray-900 rounded-full transition-all duration-300"
                    style="width: {{ $enrollment->progress ?? 0 }}%"></div>
            </div>
            <span class="text-sm font-semibold text-gray-700">
                <strong>{{ $enrollment->progress ?? 0 }}%</strong> complete
            </span>
        </div>

        {{-- Search --}}
        <div class="px-4 py-3 border-b border-gray-100">
            <div class="relative">
                <input wire:model.live.debounce.300ms="searchQuery" type="text" placeholder="Search by lesson title"
                    class="w-full border border-gray-200 rounded px-3 py-2 text-sm bg-white focus:outline-none focus:ring-1 focus:ring-gray-300 pr-8 text-gray-700 placeholder-gray-400" />
                <svg class="absolute right-2.5 top-2.5 w-4 h-4 text-gray-400 pointer-events-none" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        {{-- Module + Lesson Accordion --}}
        <div class="flex-1 overflow-y-auto">

            {{-- Course Introductory Video --}}
            @if ($course->intro_video)
                <div wire:key="intro-video" class="border-b border-gray-100">
                    <button wire:click="selectIntroVideo"
                        @click="if (!window.matchMedia('(min-width: 768px)').matches) sidebarOpen = false"
                        class="w-full flex items-center gap-3 px-4 py-3.5 text-left transition-colors hover:bg-gray-50
                        {{ $showingIntroVideo ? 'bg-amber-50' : '' }}">
                        <div
                            class="shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center
                            {{ $showingIntroVideo ? 'border-gray-900 bg-gray-900' : 'border-gray-300' }}">
                            @if ($showingIntroVideo)
                                <div class="w-2.5 h-2.5 rounded-full bg-white"></div>
                            @endif
                        </div>
                        <span class="flex-1 text-sm font-bold text-gray-900 leading-snug">How to use this course</span>
                        <span
                            class="text-[10px] font-semibold text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded uppercase tracking-wide shrink-0">VIDEO</span>
                    </button>
                </div>
            @endif

            @forelse($filteredModules as $module)
                @php
                    $isExpanded = isset($expandedModules[$module->id]);
                    $total = $module->lessons->count();
                    $done = $moduleCompletions[$module->id] ?? 0;
                    $isLocked = $lockedModules[$module->id] ?? false;
                    $moduleAllDone = $done === $total && $total > 0;
                @endphp

                <div wire:key="module-{{ $module->id }}" class="border-b border-gray-100">
                    {{-- Module Header --}}
                    <button wire:click="toggleModule({{ $module->id }})"
                        class="w-full flex items-start gap-3 px-4 py-3.5 text-left transition-colors
                        {{ $isLocked ? 'hover:bg-gray-50 opacity-70' : 'hover:bg-gray-50' }}">

                        {{-- Circle / Lock icon --}}
                        @if ($isLocked)
                            <div
                                class="mt-0.5 shrink-0 w-5 h-5 rounded-full border-2 border-gray-300 bg-gray-50 flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17 11V7A5 5 0 007 7v4H5a1 1 0 00-1 1v9a1 1 0 001 1h14a1 1 0 001-1v-9a1 1 0 00-1-1h-2zm-5 6a2 2 0 110-4 2 2 0 010 4zm3-6H9V7a3 3 0 016 0v4z" />
                                </svg>
                            </div>
                        @else
                            <div
                                class="mt-0.5 shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center
                                {{ $moduleAllDone ? 'border-gray-900 bg-gray-900' : ($done > 0 ? 'border-gray-900' : 'border-gray-300') }}">
                                @if ($moduleAllDone)
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                @elseif($done > 0)
                                    <div class="w-2.5 h-2.5 rounded-full bg-gray-900"></div>
                                @endif
                            </div>
                        @endif

                        {{-- Title --}}
                        <div class="flex-1 min-w-0">
                            <span
                                class="text-sm font-bold leading-snug {{ $isLocked ? 'text-gray-400' : 'text-gray-900' }}">
                                {{ $module->title }}
                            </span>
                        </div>

                        @if ($isLocked)
                            <span
                                class="text-[10px] font-semibold text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded shrink-0 mt-0.5 uppercase tracking-wide">
                                Locked
                            </span>
                        @else
                            <span
                                class="text-xs text-gray-500 shrink-0 font-medium mt-0.5">{{ $done }}/{{ $total }}</span>
                        @endif

                        <svg class="w-4 h-4 text-gray-400 shrink-0 mt-0.5 transition-transform {{ $isExpanded ? 'rotate-180' : '' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Lessons --}}
                    @if ($isExpanded)
                        <div class="pb-2 relative">
                            {{-- Vertical connector line --}}
                            <div
                                class="absolute left-[27px] top-0 bottom-4 w-px {{ $isLocked ? 'bg-gray-100' : 'bg-gray-200' }}">
                            </div>

                            @foreach ($module->lessons as $lesson)
                                @php
                                    $isCurrent = $activeLesson && $lesson->id === $activeLesson->id;
                                    $isDone = in_array($lesson->id, $completedLessonIds);
                                    $type = $lesson->video_url ? 'VIDEO' : 'TEXT';
                                    $duration = $lesson->duration ? $lesson->duration . ' MIN' : '< 1 MIN';
                                @endphp

                                <div wire:key="lesson-{{ $lesson->id }}">
                                    @if ($isLocked)
                                        {{-- Locked lesson (non-clickable) --}}
                                        <div
                                            class="w-full flex items-start gap-3 px-4 py-2 pl-[50px] cursor-not-allowed">
                                            <div
                                                class="relative z-10 mt-1 shrink-0 w-[14px] h-[14px] rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center">
                                                <svg class="w-2 h-2 text-gray-300" fill="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M17 11V7A5 5 0 007 7v4H5a1 1 0 00-1 1v9a1 1 0 001 1h14a1 1 0 001-1v-9a1 1 0 00-1-1h-2zm-3 6a2 2 0 11-4 0 2 2 0 014 0zm0-6H9V7a3 3 0 016 0v4z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm leading-snug font-medium text-gray-300">
                                                    {{ $lesson->title }}</p>
                                                <p class="text-[11px] text-gray-300 mt-0.5">{{ $type }} ·
                                                    {{ $duration }}</p>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Unlocked lesson (clickable) --}}
                                        <button wire:click="selectLesson({{ $lesson->id }})"
                                            @click="if (!window.matchMedia('(min-width: 768px)').matches) sidebarOpen = false"
                                            class="w-full flex items-start gap-3 px-4 py-2 pl-[50px] text-left hover:bg-gray-50 transition-colors
                                        {{ $isCurrent ? 'bg-amber-50' : '' }}">
                                            <div
                                                class="relative z-10 mt-1 shrink-0 w-[14px] h-[14px] rounded-full border-2 flex items-center justify-center
                                            {{ $isCurrent ? 'border-gray-900 bg-gray-900' : ($isDone ? 'border-green-600 bg-green-600' : 'border-gray-300 bg-white') }}">
                                                @if ($isCurrent)
                                                    <div class="w-[5px] h-[5px] rounded-full bg-white"></div>
                                                @elseif($isDone)
                                                    <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="3" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p
                                                    class="text-sm leading-snug {{ $isCurrent ? 'font-semibold text-gray-900' : 'font-medium text-gray-700' }}">
                                                    {{ $lesson->title }}
                                                </p>
                                                <p class="flex items-center gap-1 text-[11px] text-gray-400 mt-0.5">
                                                    @if ($type === 'VIDEO')
                                                        <svg class="w-3 h-3 shrink-0" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path d="M4 4h10v16H4V4zm12 4l4-2v12l-4-2V8z" />
                                                        </svg>
                                                    @elseif($type === 'QUIZ')
                                                        <svg class="w-3 h-3 shrink-0" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                        </svg>
                                                    @else
                                                        <svg class="w-3 h-3 shrink-0" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    @endif
                                                    {{ $type }} · {{ $duration }}
                                                </p>
                                            </div>
                                        </button>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Module Quizzes (module conclusion) --}}
                            @php
                                $mQuizzes = $moduleQuizzes[$module->id] ?? collect();
                            @endphp
                            @if ($mQuizzes->isNotEmpty())
                                <div class="mx-4 mt-2 mb-1 h-px bg-gray-100"></div>

                                @foreach ($mQuizzes as $quiz)
                                    @php
                                        $isQuizActive = $activeQuiz && $activeQuiz->id === $quiz->id;
                                        $questionCount = $quiz->questions->count();
                                    @endphp
                                    <div wire:key="quiz-{{ $quiz->id }}">
                                        @if ($isLocked)
                                            <div
                                                class="w-full flex items-start gap-3 px-4 py-2 pl-[50px] cursor-not-allowed">
                                                <div
                                                    class="relative z-10 mt-1 shrink-0 w-[14px] h-[14px] rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center">
                                                    <svg class="w-2 h-2 text-gray-300" fill="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path
                                                            d="M17 11V7A5 5 0 007 7v4H5a1 1 0 00-1 1v9a1 1 0 001 1h14a1 1 0 001-1v-9a1 1 0 00-1-1h-2zm-3 6a2 2 0 11-4 0 2 2 0 014 0zm0-6H9V7a3 3 0 016 0v4z" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm leading-snug font-medium text-gray-300">
                                                        {{ $quiz->title }}</p>
                                                    <p class="text-[11px] text-gray-300 mt-0.5">QUIZ ·
                                                        {{ $questionCount }} questions</p>
                                                </div>
                                            </div>
                                        @else
                                            <button wire:click="selectQuiz({{ $quiz->id }})"
                                                @click="if (!window.matchMedia('(min-width: 768px)').matches) sidebarOpen = false"
                                                class="w-full flex items-start gap-3 px-4 py-2 pl-[50px] text-left hover:bg-amber-50 transition-colors {{ $isQuizActive ? 'bg-amber-50' : '' }}">
                                                <div
                                                    class="relative z-10 mt-1 shrink-0 w-[14px] h-[14px] rounded-full border-2 flex items-center justify-center
                                                    {{ $isQuizActive ? 'border-amber-500 bg-amber-500' : 'border-amber-300 bg-white' }}">
                                                    @if ($isQuizActive)
                                                        <div class="w-[5px] h-[5px] rounded-full bg-white"></div>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p
                                                        class="text-sm leading-snug {{ $isQuizActive ? 'font-semibold text-gray-900' : 'font-medium text-gray-700' }}">
                                                        {{ $quiz->title }}
                                                    </p>
                                                    <p
                                                        class="flex items-center gap-1 text-[11px] text-amber-500 font-medium mt-0.5">
                                                        <svg class="w-3 h-3 shrink-0" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                        </svg>
                                                        QUIZ · {{ $questionCount }}
                                                        {{ Str::plural('question', $questionCount) }}
                                                    </p>
                                                </div>
                                            </button>
                                        @endif
                                    </div>
                                @endforeach
                            @endif

                        </div>
                    @endif
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-16 text-gray-400">
                    <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-sm">No modules available yet.</p>
                </div>
            @endforelse
        </div>
    </aside>

    {{-- ===== MAIN CONTENT AREA ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">
        {{-- Mobile Top Bar (always visible) --}}
        <div class="md:hidden flex items-center gap-1 bg-[#334155] px-2 py-2.5 shrink-0">
            <button @click="sidebarOpen = !sidebarOpen"
                class="flex items-center justify-center w-9 h-9 rounded-lg text-white hover:bg-white/10 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="flex-1 text-white text-sm font-semibold truncate text-center px-1">{{ $course->title }}</span>
            <a href="{{ route('my-courses') }}"
                class="flex items-center justify-center w-9 h-9 rounded-lg text-white hover:bg-white/10 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>

        {{-- Dark Navigation Bar (desktop) --}}
        <div class="hidden md:flex bg-[#334155] items-center px-5 py-2.5 shrink-0" x-show="sidebarOpen" x-cloak>
            <a href="{{ route('my-courses') }}"
                class="flex items-center gap-1.5 text-sm text-white hover:text-gray-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Go to Dashboard
            </a>
            <div class="flex-1 text-center">
                <span class="text-white text-sm font-semibold">{{ $course->title }}</span>
            </div>
            <div class="w-36"></div>
        </div>

        {{-- Content Body --}}
        <div class="flex-1 flex gap-3 overflow-hidden transition-all duration-300 p-0 bg-white"
            :class="sidebarOpen ? 'md:p-3 md:bg-gray-100' : 'md:p-0 md:bg-white'">
            <div class="flex-1 bg-white flex flex-col overflow-hidden min-w-0 transition-all duration-300 border-0"
                :class="sidebarOpen ? 'md:rounded-lg md:shadow-sm md:border md:border-gray-100' : 'md:border-0'">

                @if ($showingIntroVideo)
                    {{-- Intro Video Header --}}
                    <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-100 shrink-0">
                        <span class="flex-1 font-semibold text-gray-900 text-sm truncate">How to use this course</span>
                    </div>

                    {{-- Intro Video Content --}}
                    <div class="flex-1 overflow-y-auto">
                        @php
                            $introUrl = $course->intro_video;
                            $introEmbedUrl = null;
                            $isIntroDirectVideo = false;

                            if (
                                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $introUrl, $m)
                            ) {
                                $introEmbedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
                            } elseif (preg_match('/vimeo\.com\/(\d+)/', $introUrl, $m)) {
                                $introEmbedUrl = 'https://player.vimeo.com/video/' . $m[1];
                            } else {
                                $isIntroDirectVideo = true;
                            }
                        @endphp

                        @if ($introEmbedUrl)
                            <div class="relative w-full bg-black" style="padding-top: 56.25%;">
                                <iframe src="{{ $introEmbedUrl }}" class="absolute inset-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                        @elseif ($isIntroDirectVideo)
                            <video src="{{ asset('storage/' . $introUrl) }}" controls
                                class="w-full bg-black"></video>
                        @endif
                    </div>
                @elseif ($showingCompletion)
                    {{-- Course Completion / Certificate --}}
                    <div class="flex-1 overflow-y-auto">
                        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 flex flex-col items-center text-center gap-6">
                            <div
                                class="w-20 h-20 rounded-2xl bg-green-50 border-2 border-green-200 flex items-center justify-center">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Congratulations!</h2>
                                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                    You've completed <span
                                        class="font-semibold text-gray-700">{{ $course->title }}</span>.
                                    @if ($certificate)
                                        Your certificate is ready below.
                                    @else
                                        Your certificate is being generated — refresh in a moment if it doesn't appear.
                                    @endif
                                </p>
                            </div>

                            @if ($certificate)
                                {{-- Certificate Preview --}}
                                <div class="w-full rounded-lg bg-gradient-to-br from-[#fff9e6] via-white to-[#fff9e6] p-6 text-center"
                                    style="border: 12px solid #ffbb10;">
                                    <div class="border-2 border-[#525155] p-6">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="mx-auto h-12 w-12 text-[#ffbb10]" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                        </svg>
                                        <p class="mt-3 text-xs font-bold uppercase tracking-widest text-[#525155]">
                                            {{ $certificate->certificate_type }}</p>
                                        <h3 class="mt-2 text-xl font-bold text-[#525155]">
                                            {{ $certificate->user->name }}</h3>
                                        <p class="mt-1 text-sm text-[#525155]">has successfully completed</p>
                                        <h4 class="mt-2 text-lg font-bold text-[#ffbb10]">{{ $course->title }}</h4>
                                        <div class="mt-4">
                                            <p class="text-xs text-[#525155]">Issued on
                                                {{ $certificate->issued_at->format('F d, Y') }}</p>
                                            <p class="text-[11px] text-[#525155]/70 mt-1">Certificate ID:
                                                {{ $certificate->certificate_code }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row items-center gap-3">
                                    <a href="{{ route('certificates.download', $certificate->certificate_code) }}"
                                        target="_blank"
                                        class="flex items-center gap-2 bg-gray-900 text-white text-sm font-bold uppercase tracking-wide px-6 py-2.5 rounded-lg hover:bg-gray-800 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                        </svg>
                                        Download Certificate
                                    </a>
                                    <a href="{{ route('my-certificates') }}"
                                        class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors">
                                        View All My Certificates
                                    </a>
                                </div>
                            @endif

                            <a href="{{ route('my-courses') }}"
                                class="mt-2 text-sm font-semibold text-gray-500 hover:text-gray-700 transition-colors">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                @elseif ($activeQuiz)
                    @php
                        $quizQuestions = $activeQuiz->questions->sortBy('order')->values();
                        $questionsJson = $quizQuestions
                            ->map(
                                fn($q) => [
                                    'id' => $q->id,
                                    'question' => $q->question,
                                    'option_a' => $q->option_a,
                                    'option_b' => $q->option_b,
                                    'option_c' => $q->option_c,
                                    'option_d' => $q->option_d,
                                    'correct_option' => $q->correct_option,
                                    'explanation' => $q->explanation,
                                    'points' => $q->points ?? 1,
                                ],
                            )
                            ->values()
                            ->toJson();
                    @endphp

                    {{-- Quiz Header --}}
                    <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-100 shrink-0">
                        <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span
                            class="flex-1 font-semibold text-gray-900 text-sm truncate">{{ $activeQuiz->title }}</span>
                        <span
                            class="text-[10px] font-semibold text-amber-600 bg-amber-50 border border-amber-200 rounded px-2 py-0.5 shrink-0 uppercase tracking-wide">Quiz</span>
                    </div>

                    {{-- Inline Quiz Player --}}
                    <div class="flex-1 overflow-y-auto" wire:key="quiz-player-{{ $activeQuiz->id }}"
                        x-data="{
                            stage: 'intro',
                            questions: {{ $questionsJson }},
                            passingScore: {{ $activeQuiz->passing_score }},
                            answers: {},
                            results: [],
                            score: 0,
                            totalPoints: 0,
                            earnedPoints: 0,
                            passed: false,
                            get allAnswered() {
                                return this.questions.length > 0 && this.questions.every(q => this.answers[q.id] !== undefined);
                            },
                            optionLabel(key) {
                                return { option_a: 'A', option_b: 'B', option_c: 'C', option_d: 'D' } [key] ?? key;
                            },
                            submit() {
                                this.results = this.questions.map(q => {
                                    const chosen = this.answers[q.id];
                                    const correct = chosen === q.correct_option;
                                    return { ...q, chosen, correct };
                                });
                                this.totalPoints = this.questions.reduce((s, q) => s + (q.points ?? 1), 0);
                                this.earnedPoints = this.results.filter(r => r.correct).reduce((s, r) => s + (r.points ?? 1), 0);
                                this.score = this.totalPoints > 0 ? Math.round((this.earnedPoints / this.totalPoints) * 100) : 0;
                                this.passed = this.score >= this.passingScore;
                                this.stage = 'results';
                                $wire.saveQuizAttempt(this.answers);
                            },
                            retry() {
                                this.answers = {};
                                this.results = [];
                                this.stage = 'taking';
                            }
                        }">

                        {{-- ── INTRO STAGE ── --}}
                        <div x-show="stage === 'intro'"
                            class="max-w-2xl mx-auto px-4 sm:px-6 py-10 flex flex-col items-center text-center gap-6">
                            <div
                                class="w-20 h-20 rounded-2xl bg-amber-50 border-2 border-amber-200 flex items-center justify-center">
                                <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">
                                    {{ $activeQuiz->module?->title }}</p>
                                <h2 class="text-xl font-bold text-gray-900">{{ $activeQuiz->title }}</h2>
                                @if ($activeQuiz->description)
                                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                        {{ $activeQuiz->description }}</p>
                                @endif
                            </div>

                            {{-- Prior attempt summary --}}
                            @if ($quizAttemptCount > 0)
                                <div
                                    class="w-full flex items-center justify-between bg-gray-50 border border-gray-200 rounded-xl px-5 py-3">
                                    <div class="text-left">
                                        <p class="text-xs text-gray-500">Your best score</p>
                                        <p
                                            class="text-lg font-bold {{ $quizPassed ? 'text-green-600' : 'text-amber-600' }}">
                                            {{ $quizBestScore }}%
                                            @if ($quizPassed)
                                                <span class="text-xs font-semibold text-green-600 ml-1">Passed</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Attempts</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $quizAttemptCount }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="w-full grid grid-cols-3 gap-2 sm:gap-3">
                                <div class="bg-gray-50 border border-gray-100 rounded-xl p-2.5 sm:p-4">
                                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $quizQuestions->count() }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Questions</p>
                                </div>
                                <div class="bg-gray-50 border border-gray-100 rounded-xl p-2.5 sm:p-4">
                                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $activeQuiz->passing_score }}%</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Pass Score</p>
                                </div>
                                <div class="bg-gray-50 border border-gray-100 rounded-xl p-2.5 sm:p-4">
                                    <p class="text-lg sm:text-2xl font-bold text-gray-900">
                                        {{ $activeQuiz->time_limit ? $activeQuiz->time_limit . 'm' : '∞' }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Time Limit</p>
                                </div>
                            </div>
                            @if ($activeQuiz->max_attempts > 0)
                                <p class="text-xs text-gray-400">Max {{ $activeQuiz->max_attempts }}
                                    {{ Str::plural('attempt', $activeQuiz->max_attempts) }}</p>
                            @endif
                            <div class="flex flex-col items-center gap-3 w-full">
                                <button @click="stage = 'taking'"
                                    class="bg-gray-900 text-white text-sm font-bold uppercase tracking-wide px-10 py-3 rounded-lg hover:bg-gray-800 transition-colors">
                                    {{ $quizAttemptCount > 0 ? 'Retake Quiz' : 'Start Quiz' }}
                                </button>
                                @if ($quizPassed)
                                    <button wire:click="completeModuleAndContinue({{ $activeQuiz->id }})"
                                        class="flex items-center gap-2 text-sm font-semibold text-green-700 border border-green-300 bg-green-50 px-6 py-2.5 rounded-lg hover:bg-green-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Continue to Next Module
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- ── TAKING STAGE ── --}}
                        <div x-show="stage === 'taking'" class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">
                            <template x-for="(q, idx) in questions" :key="q.id">
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    {{-- Question header --}}
                                    <div class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex items-center gap-3">
                                        <span
                                            class="shrink-0 w-6 h-6 rounded-full bg-gray-900 text-white text-xs font-bold flex items-center justify-center"
                                            x-text="idx + 1"></span>
                                        <p class="text-sm font-semibold text-gray-900 leading-snug"
                                            x-text="q.question"></p>
                                    </div>
                                    {{-- Options --}}
                                    <div class="divide-y divide-gray-100">
                                        <template x-for="opt in ['option_a','option_b','option_c','option_d']"
                                            :key="opt">
                                            <label x-show="q[opt]"
                                                :class="answers[q.id] === opt ? 'bg-amber-50 border-l-2 border-amber-400' :
                                                    'hover:bg-gray-50'"
                                                class="flex items-center gap-3 px-5 py-3 cursor-pointer transition-colors">
                                                <input type="radio" :name="'q_' + q.id" :value="opt"
                                                    x-model="answers[q.id]" class="accent-gray-900 shrink-0" />
                                                <span
                                                    class="w-5 h-5 shrink-0 rounded-full border border-gray-300 text-xs font-bold text-gray-600 flex items-center justify-center"
                                                    x-text="optionLabel(opt)"></span>
                                                <span class="text-sm text-gray-700" x-text="q[opt]"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{-- Submit --}}
                            <div class="pt-2 pb-8 flex justify-end">
                                <button @click="submit()" :disabled="!allAnswered"
                                    :class="allAnswered ? 'bg-gray-900 hover:bg-gray-800 cursor-pointer' :
                                        'bg-gray-300 cursor-not-allowed'"
                                    class="text-white text-sm font-bold uppercase tracking-wide px-8 py-3 rounded-lg transition-colors">
                                    Submit Answers
                                </button>
                            </div>
                        </div>

                        {{-- ── RESULTS STAGE ── --}}
                        <div x-show="stage === 'results'" class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">

                            {{-- Score card --}}
                            <div :class="passed ? 'bg-green-50 border-green-200' : 'bg-amber-50 border-amber-200'"
                                class="border rounded-xl p-6 text-center">
                                <p class="text-5xl font-extrabold"
                                    :class="passed ? 'text-green-600' : 'text-amber-600'" x-text="score + '%'"></p>
                                <p class="mt-1 text-sm font-semibold"
                                    :class="passed ? 'text-green-700' : 'text-amber-700'"
                                    x-text="passed ? '🎉 Passed!' : 'Not passed — try again'"></p>
                                <p class="mt-1 text-xs text-gray-500"
                                    x-text="earnedPoints + ' / ' + totalPoints + ' points · pass score {{ $activeQuiz->passing_score }}%'">
                                </p>
                            </div>

                            {{-- Per-question review --}}
                            <template x-for="(r, idx) in results" :key="r.id">
                                <div :class="r.correct ? 'border-green-200 bg-green-50/40' : 'border-red-200 bg-red-50/40'"
                                    class="border rounded-xl overflow-hidden">
                                    <div class="flex items-start gap-3 px-5 py-3 border-b"
                                        :class="r.correct ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
                                        <span :class="r.correct ? 'bg-green-600' : 'bg-red-500'"
                                            class="shrink-0 mt-0.5 w-5 h-5 rounded-full text-white text-xs font-bold flex items-center justify-center"
                                            x-text="idx + 1"></span>
                                        <p class="text-sm font-semibold text-gray-900 leading-snug"
                                            x-text="r.question"></p>
                                        <span :class="r.correct ? 'text-green-600' : 'text-red-500'"
                                            class="ml-auto shrink-0 text-lg font-bold"
                                            x-text="r.correct ? '✓' : '✗'"></span>
                                    </div>
                                    <div class="px-5 py-3 space-y-1 text-sm">
                                        <p>
                                            <span class="text-gray-500">Your answer: </span>
                                            <span
                                                :class="r.correct ? 'text-green-700 font-semibold' :
                                                    'text-red-600 font-semibold'"
                                                x-text="optionLabel(r.chosen) + '. ' + r[r.chosen]"></span>
                                        </p>
                                        <template x-if="!r.correct && $wire.quizAttemptCount >= 3">
                                            <p>
                                                <span class="text-gray-500">Correct answer: </span>
                                                <span class="text-green-700 font-semibold"
                                                    x-text="optionLabel(r.correct_option) + '. ' + r[r.correct_option]"></span>
                                            </p>
                                        </template>
                                        <template x-if="!r.correct && $wire.quizAttemptCount < 3">
                                            <p class="text-xs text-amber-600 font-medium">
                                                Correct answer unlocks after 3 attempts
                                                (<span x-text="$wire.quizAttemptCount"></span>/3 used)
                                            </p>
                                        </template>
                                        <template x-if="r.explanation && (r.correct || $wire.quizAttemptCount >= 3)">
                                            <p class="text-gray-500 italic mt-1" x-text="'💡 ' + r.explanation"></p>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{-- Actions --}}
                            <div class="pb-8 flex flex-wrap items-center justify-between gap-3">
                                <button @click="retry()"
                                    class="border border-gray-300 text-gray-700 text-sm font-semibold px-6 py-2.5 rounded-lg hover:bg-gray-50 transition-colors">
                                    Retry Quiz
                                </button>
                                {{-- Only shown when current attempt passed OR a prior passing attempt exists --}}
                                <button x-show="passed || {{ $quizPassed ? 'true' : 'false' }}"
                                    wire:click="completeModuleAndContinue({{ $activeQuiz->id }})"
                                    class="flex items-center gap-2 bg-gray-900 text-white text-sm font-bold uppercase tracking-wide px-6 py-2.5 rounded-lg hover:bg-gray-800 transition-colors">
                                    Mark as Completed
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                                <p x-show="!passed && !{{ $quizPassed ? 'true' : 'false' }}"
                                    class="text-xs text-amber-600 font-semibold">
                                    You need {{ $activeQuiz->passing_score }}% to pass and continue.
                                </p>
                            </div>
                        </div>

                    </div>
                @elseif ($activeLesson)
                    {{-- Player Lesson Header --}}
                    <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100 shrink-0">
                        <span
                            class="flex-1 font-bold text-gray-900 text-base truncate">{{ $activeLesson->title }}</span>
                        @if ($isCurrentLessonCompleted)
                            <span
                                class="flex items-center gap-1.5 text-[11px] font-semibold text-green-700 bg-green-50 border border-green-200 rounded px-2.5 py-1 shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Completed
                            </span>
                        @endif
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="hidden md:flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-colors shrink-0 cursor-pointer"
                            :title="sidebarOpen ? 'Expand' : 'Collapse'">
                            <svg x-show="sidebarOpen" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                            </svg>
                            <svg x-show="!sidebarOpen" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 9V4.5M9 9H4.5M9 9 3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5 5.25 5.25" />
                            </svg>
                        </button>
                    </div>

                    {{-- Scrollable Content --}}
                    <div class="flex-1 overflow-y-auto">

                        {{-- Video Player --}}
                        @php
                            $videoUrl = $activeLesson->video_url;
                            $embedUrl = null;
                            $isDirectVideo = false;

                            if ($videoUrl) {
                                if (
                                    preg_match(
                                        '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/',
                                        $videoUrl,
                                        $m,
                                    )
                                ) {
                                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
                                } elseif (preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $m)) {
                                    $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                                } else {
                                    $isDirectVideo = true;
                                }
                            }
                        @endphp

                        @if ($embedUrl)
                            <div class="relative w-full bg-black" style="padding-top: 56.25%;">
                                <iframe src="{{ $embedUrl }}" class="absolute inset-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                        @elseif($isDirectVideo)
                            <video src="{{ asset('storage/' . $videoUrl) }}" controls
                                class="w-full bg-black"></video>
                        @endif

                        {{-- Lesson Description --}}
                        @if ($activeLesson->description)
                            <div class="px-6 py-4 border-b border-gray-50">
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $activeLesson->description }}</p>
                            </div>
                        @endif

                        {{-- Content Sections --}}
                        @forelse($activeLessonContents as $content)
                            @php
                                $sectionLabel = match ($content->type) {
                                    'lesson_overview' => 'Lesson Overview',
                                    'learning_objective' => 'Learning Objectives',
                                    'lecture_note' => 'Lecture Notes',
                                    'practical_example' => 'Practical Example',
                                    'learner_task' => 'Learner Task',
                                    'key_takeaway' => 'Key Takeaways',
                                    'quiz_question' => 'Quiz Questions',
                                    'video_idea' => 'Video Idea',
                                    'faq' => 'Frequently Asked Question',
                                    'definition' => 'Definition',
                                    default => ucwords(str_replace('_', ' ', $content->type)),
                                };
                            @endphp
                            <div class="px-4 sm:px-6 py-5 border-b border-gray-50">
                                <h5
                                    class="inline-block text-base font-bold text-gray-900 mb-3 pb-1 border-b-2 border-amber-400">
                                    {{ $content->title ?: $sectionLabel }}
                                </h5>
                                <div
                                    class="text-sm text-gray-700 leading-relaxed
                                    [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5
                                    [&_li]:mb-1 [&_strong]:text-gray-900">
                                    {!! $content->content !!}
                                </div>
                            </div>
                        @empty
                        @endforelse

                        {{-- Lesson Notes PDF Flipbook --}}
                        @if ($activeLesson->lesson_notes)
                            <div class="px-4 sm:px-6 py-5 border-b border-gray-50"
                                wire:key="lesson-notes-{{ $activeLesson->id }}">
                                <h5
                                    class="inline-block text-base font-bold text-gray-900 mb-4 pb-1 border-b-2 border-amber-400">
                                    Lesson Notes
                                </h5>

                                <div x-data="pdfFlipbook('{{ asset('storage/' . $activeLesson->lesson_notes) }}')" x-init="init()"
                                    class="flex flex-col items-center gap-4 mt-3">
                                    {{-- Book wrapper with shadow --}}
                                    <div class="relative w-full max-w-3xl mx-auto rounded-lg overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.15)] bg-white border border-gray-200"
                                        style="min-height:200px;">
                                        {{-- Page number badge --}}
                                        <div class="absolute top-3 right-3 z-10 bg-gray-900/70 text-white text-xs font-semibold rounded-full px-2.5 py-0.5 select-none"
                                            x-show="totalPages > 0">
                                            <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
                                        </div>

                                        {{-- Loading state --}}
                                        <div x-show="totalPages === 0"
                                            class="flex items-center justify-center py-20 text-gray-400 gap-3">
                                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4" />
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8v8H4z" />
                                            </svg>
                                            <span class="text-sm">Loading lesson notes…</span>
                                        </div>

                                        {{-- PDF Canvas --}}
                                        <canvas x-ref="pdfCanvas" x-show="totalPages > 0" class="w-full block"
                                            style="transform-origin: center;"></canvas>
                                    </div>

                                    {{-- Navigation controls --}}
                                    <div x-show="totalPages > 0" class="flex flex-wrap items-center gap-3">
                                        <button @click="prevPage()" :disabled="currentPage <= 1 || rendering"
                                            class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed shadow-sm transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 19l-7-7 7-7" />
                                            </svg>
                                            Previous
                                        </button>

                                        {{-- Page jump input --}}
                                        <div class="flex items-center gap-1.5 text-sm text-gray-600">
                                            <span>Page</span>
                                            <input type="number" :min="1" :max="totalPages"
                                                :value="currentPage"
                                                @change="let v = parseInt($event.target.value); if(v >= 1 && v <= totalPages){ let dir = v > currentPage ? 'forward' : 'backward'; flipTo(v, dir); }"
                                                class="w-12 text-center border border-gray-300 rounded px-1 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-amber-400" />
                                            <span>of <span x-text="totalPages"></span></span>
                                        </div>

                                        <button @click="nextPage()" :disabled="currentPage >= totalPages || rendering"
                                            class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed shadow-sm transition-colors">
                                            Next
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </div>

                                    {{-- Download link --}}
                                    <a href="{{ asset('storage/' . $activeLesson->lesson_notes) }}" download
                                        class="flex items-center gap-1.5 text-sm text-amber-600 hover:text-amber-700 font-medium transition-colors">
                                        <i class="fa-regular fa-download"></i>
                                        Download Lesson Notes
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- Lesson Slideshow --}}
                        @if (!empty($activeLesson->slideshow))
                            <div class="px-4 sm:px-6 py-5 border-b border-gray-50"
                                wire:key="slideshow-{{ $activeLesson->id }}">
                                <div class="flex items-center justify-between mb-4">
                                    <h5
                                        class="inline-block text-base font-bold text-gray-900 pb-1 border-b-2 border-amber-400">
                                        Lesson Slideshow
                                    </h5>
                                    <a href="{{ route('lessons.slideshow.pdf', $activeLesson) }}" target="_blank"
                                        class="flex items-center gap-1.5 text-sm text-amber-600 hover:text-amber-700 font-medium transition-colors">
                                        <i class="fa-regular fa-download"></i>
                                        Download Slideshow (PDF)
                                    </a>
                                </div>

                                <div x-data="{ currentSlide: 1, totalSlides: {{ count($activeLesson->slideshow) }}, expanded: false }"
                                    @keydown.escape.window="if (expanded) { expanded = false; sidebarOpen = true }"
                                    class="flex flex-col items-center gap-4 mt-3">
                                    {{-- Fullscreen wrapper --}}
                                    <div class="flex flex-col items-center gap-4"
                                        :class="expanded ? 'fixed inset-0 z-50 bg-white p-6 overflow-y-auto justify-center' :
                                            'w-full'">

                                        {{-- Slide wrapper --}}
                                        <div class="relative rounded-lg overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.15)] bg-white border border-gray-200 mx-auto"
                                            :class="expanded ? 'w-full max-w-5xl h-[75vh]' : 'w-full max-w-3xl h-[320px] sm:h-[420px] md:h-[520px]'">
                                            {{-- Slide number badge + expand toggle --}}
                                            <div class="absolute top-3 right-3 z-10 flex items-center gap-2">
                                                <div
                                                    class="bg-gray-900/70 text-white text-xs font-semibold rounded-full px-2.5 py-0.5 select-none">
                                                    <span x-text="currentSlide"></span> / <span
                                                        x-text="totalSlides"></span>
                                                </div>
                                                <button @click="expanded = !expanded; sidebarOpen = !expanded"
                                                    class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-900/70 text-white hover:bg-gray-900/90 transition-colors cursor-pointer"
                                                    :title="expanded ? 'Exit fullscreen' : 'Expand'">
                                                    <svg x-show="!expanded" class="w-3.5 h-3.5" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                                    </svg>
                                                    <svg x-show="expanded" x-cloak class="w-3.5 h-3.5" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 9V4.5M9 9H4.5M9 9 3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5 5.25 5.25" />
                                                    </svg>
                                                </button>
                                            </div>

                                            @foreach ($activeLesson->slideshow as $index => $slide)
                                                <div x-show="currentSlide === {{ $index + 1 }}" x-cloak
                                                    x-transition:enter="transition ease-out duration-200"
                                                    x-transition:enter-start="opacity-0"
                                                    x-transition:enter-end="opacity-100"
                                                    class="h-full min-h-0 p-8 flex flex-col">
                                                    @if (!empty($slide['title']))
                                                        <h3 class="text-xl font-bold text-gray-900">
                                                            {{ $slide['title'] }}</h3>
                                                    @endif
                                                    <div class="mt-4 flex-1 min-h-0 overflow-hidden rounded-lg">
                                                        <img src="{{ Storage::url($slide['content']) }}"
                                                            alt="{{ $slide['title'] }}"
                                                            class="w-full h-full object-contain" />
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- Navigation controls --}}
                                        <div class="flex flex-wrap items-center gap-3">
                                            <button @click="currentSlide = Math.max(1, currentSlide - 1)"
                                                :disabled="currentSlide <= 1"
                                                class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed shadow-sm transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 19l-7-7 7-7" />
                                                </svg>
                                                Previous
                                            </button>

                                            {{-- Slide jump input --}}
                                            <div class="flex items-center gap-1.5 text-sm text-gray-600">
                                                <span>Slide</span>
                                                <input type="number" min="1" :max="totalSlides"
                                                    x-model.number="currentSlide"
                                                    @change="currentSlide = Math.min(Math.max(1, currentSlide), totalSlides)"
                                                    class="w-12 text-center border border-gray-300 rounded px-1 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-amber-400" />
                                                <span>of <span x-text="totalSlides"></span></span>
                                            </div>

                                            <button @click="currentSlide = Math.min(totalSlides, currentSlide + 1)"
                                                :disabled="currentSlide >= totalSlides"
                                                class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed shadow-sm transition-colors">
                                                Next
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- Fixed bottom navigation --}}
                    <div
                        class="shrink-0 border-t border-gray-200 bg-white px-4 sm:px-5 py-3 flex flex-wrap items-center justify-between gap-2">
                        @if ($isCurrentLessonCompleted)
                            <button wire:click="markCurrentLessonIncomplete"
                                class="text-xs font-semibold border border-gray-300 rounded px-4 py-2 text-gray-600 hover:bg-gray-50 hover:border-gray-400 transition-colors tracking-wide">
                                Mark Incomplete
                            </button>
                            <button wire:click="nextLesson"
                                class="flex items-center gap-2 bg-gray-900 text-white text-xs font-bold uppercase tracking-wide px-5 py-2.5 rounded hover:bg-gray-800 transition-colors">
                                Continue
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        @else
                            <span class="text-xs text-gray-400">Complete this lesson to unlock the next module</span>
                            <button wire:click="completeAndContinue"
                                class="flex items-center gap-2 bg-gray-900 text-white text-xs font-bold uppercase tracking-wide px-5 py-2.5 rounded hover:bg-gray-800 transition-colors">
                                Complete &amp; Continue
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center text-gray-400 p-10">
                        <svg class="w-14 h-14 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <p class="text-sm text-center">Select a lesson from the sidebar to begin learning.</p>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>
