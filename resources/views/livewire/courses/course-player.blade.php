<div>
    <style>
        .cp-layout {
            display: flex;
            min-height: calc(100vh - 80px);
            background: #f8f9fa;
        }

        .cp-sidebar {
            width: 340px;
            min-width: 340px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            overflow-y: auto;
            padding: 20px 0;
        }

        .cp-main {
            flex: 1;
            overflow-y: auto;
            padding: 32px 40px;
        }

        .cp-course-title {
            font-size: 16px;
            font-weight: 700;
            color: #525155;
            padding: 0 20px 16px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 8px;
        }

        .cp-module {
            border-bottom: 1px solid #f0f0f0;
        }

        .cp-module-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #525155;
            cursor: default;
        }

        .cp-module-title i {
            color: #ffbb10;
            font-size: 16px;
        }

        .cp-lesson {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px 10px 44px;
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
        }

        .cp-lesson:hover {
            background: #f9fafb;
            color: #525155;
        }

        .cp-lesson.active {
            background: #fffbeb;
            color: #525155;
            font-weight: 600;
            border-left-color: #ffbb10;
        }

        .cp-lesson i {
            font-size: 14px;
            width: 18px;
            text-align: center;
        }

        .cp-lesson .cp-lesson-title {
            flex: 1;
        }

        .cp-lesson .cp-lesson-duration {
            font-size: 11px;
            color: #9ca3af;
        }

        .cp-content-section {
            margin-bottom: 28px;
        }

        .cp-content-section h5 {
            font-size: 18px;
            font-weight: 700;
            color: #525155;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffbb10;
            display: inline-block;
        }

        .cp-content-section .cp-content-body {
            font-size: 15px;
            line-height: 1.8;
            color: #4b5563;
        }

        .cp-content-body ul,
        .cp-content-body ol {
            padding-left: 24px;
            margin-bottom: 12px;
        }

        .cp-content-body ul {
            list-style: disc;
        }

        .cp-content-body ol {
            list-style: decimal;
        }

        .cp-content-body li {
            margin-bottom: 6px;
        }

        .cp-content-body strong {
            color: #525155;
        }

        .cp-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
            text-decoration: none;
        }

        .cp-back-link:hover {
            color: #ffbb10;
        }

        .cp-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .cp-empty i {
            font-size: 48px;
            margin-bottom: 16px;
        }
    </style>

    <div class="cp-layout">
        <!-- Sidebar: Module & Lesson Navigation -->
        <div class="cp-sidebar">
            <div class="cp-course-title">{{ $course->title }}</div>

            @forelse($modules as $module)
                <div class="cp-module">
                    <div class="cp-module-title">
                        <i class="fa-regular fa-folder-open"></i>
                        {{ $module->title }}
                    </div>
                    @foreach ($module->lessons as $lesson)
                        <div class="cp-lesson {{ $activeLesson && $activeLesson->id === $lesson->id ? 'active' : '' }}"
                            wire:click="selectLesson({{ $lesson->id }})">
                            <i class="fa-regular fa-file-lines"></i>
                            <span class="cp-lesson-title">{{ $lesson->title }}</span>
                            @if ($lesson->duration)
                                <span class="cp-lesson-duration">{{ $lesson->duration }}min</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="cp-empty">
                    <i class="fa-regular fa-folder-open"></i>
                    <p>No modules available yet.</p>
                </div>
            @endforelse

            <!-- Progress summary -->
            <div style="padding: 20px; border-top: 1px solid #e5e7eb; margin-top: auto;">
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#6b7280;margin-bottom:6px;">
                    <span>Progress</span>
                    <span>{{ $enrollment->progress ?? 0 }}%</span>
                </div>
                <div style="height:6px;background:#e5e7eb;border-radius:3px;overflow:hidden;">
                    <div
                        style="height:100%;width:{{ $enrollment->progress ?? 0 }}%;background:#ffbb10;border-radius:3px;transition:width 0.3s;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="cp-main">
            @if ($activeLesson)
                <a href="{{ route('my-courses') }}" class="cp-back-link">
                    <i class="fa-regular fa-arrow-left"></i> Back to My Courses
                </a>

                <h3 style="font-size:24px;font-weight:700;color:#525155;margin-bottom:24px;">
                    {{ $activeLesson->title }}
                </h3>

                @if ($activeLesson->description)
                    <div style="font-size:15px;color:#6b7280;margin-bottom:24px;line-height:1.7;">
                        {{ $activeLesson->description }}
                    </div>
                @endif

                <!-- Content Sections -->
                @forelse ($activeLessonContents as $content)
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
                    <div class="cp-content-section">
                        <h5>{{ $content->title ?: $sectionLabel }}</h5>
                        <div class="cp-content-body">
                            {!! $content->content !!}
                        </div>
                    </div>
                @empty
                    <div class="cp-content-section">
                        <p style="color:#9ca3af;">No content available for this lesson.</p>
                    </div>
                @endforelse

                <!-- Materials -->
                @if ($activeLessonMaterials && $activeLessonMaterials->isNotEmpty())
                    <div class="cp-content-section">
                        <h5>Materials & Resources</h5>
                        <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px;">
                            @foreach ($activeLessonMaterials as $material)
                                <a href="{{ $material->file_url ? asset('storage/' . $material->file_url) : '#' }}"
                                    target="_blank"
                                    style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#fff;border:1px solid #e5e7eb;border-radius:8px;text-decoration:none;color:#525155;font-size:14px;transition:border-color 0.15s;">
                                    <i class="fa-regular fa-file-pdf" style="color:#ffbb10;font-size:20px;"></i>
                                    <span style="flex:1;">{{ $material->title }}</span>
                                    <i class="fa-regular fa-download" style="color:#9ca3af;"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quizzes -->
                @if ($activeLessonQuizzes && $activeLessonQuizzes->isNotEmpty())
                    <div class="cp-content-section">
                        <h5>Quizzes</h5>
                        @foreach ($activeLessonQuizzes as $quiz)
                            <div
                                style="padding:16px;background:#fff;border:1px solid #e5e7eb;border-radius:8px;margin-top:12px;">
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                                    <div>
                                        <strong style="font-size:15px;color:#525155;">{{ $quiz->title }}</strong>
                                        <span style="font-size:13px;color:#9ca3af;margin-left:8px;">
                                            ({{ $quiz->questions->count() }} questions)
                                        </span>
                                    </div>
                                    <span style="font-size:13px;color:#6b7280;">Pass:
                                        {{ $quiz->passing_score }}%</span>
                                </div>
                                <a href="{{ route('my-quizzes') }}" class="theme-btn style1"
                                    style="padding:8px 20px;font-size:13px;display:inline-flex;align-items:center;gap:6px;">
                                    <i class="fa-regular fa-pen-to-square"></i> Take Quiz
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="cp-empty">
                    <i class="fa-regular fa-book-open"></i>
                    <p>Select a lesson from the sidebar to begin learning.</p>
                </div>
            @endif
        </div>
    </div>
</div>
