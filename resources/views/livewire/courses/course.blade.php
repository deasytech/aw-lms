<div>
    <style>
        /* Course Image Replacement Styling */
        .course-details-thumb-wrapper {
            position: relative;
            height: 180px;
            /* Adjust height as needed */
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            font-size: 16px;
            line-height: 30px;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            padding-left: 50px;
            padding-right: 50px;
        }

        .course-details-right__thumb {
            position: relative;
            height: 120px;
            /* Adjust height as needed */
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            font-size: 14px;
            line-height: 26px;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .course-details-thumb-wrapper img,
        .course-details-right__thumb img {
            display: none;
        }

        .course-details__video,
        .course-details-right__video {
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 10;
        }

        .aw-modal-overlay {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 99999;
            backdrop-filter: blur(4px);
        }

        .aw-modal-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 18px;
            padding: 36px 32px;
            text-align: center;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.22);
            position: relative;
            z-index: 100000;
            animation: awModalFadeIn 0.25s ease-out;
        }

        .aw-modal-icon {
            font-size: 52px;
            line-height: 1;
            color: #28a745;
            margin-bottom: 16px;
        }

        .aw-modal-title {
            font-size: 32px;
            margin-bottom: 12px;
            color: #525155;
            font-weight: 700;
        }

        .aw-modal-text {
            color: #525155;
            margin-bottom: 24px;
            font-size: 16px;
            line-height: 1.7;
        }

        .aw-modal-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .aw-modal-actions .share-btn {
            border: none;
            cursor: pointer;
        }

        @keyframes awModalFadeIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 575px) {
            .aw-modal-card {
                padding: 28px 20px;
            }

            .aw-modal-actions {
                flex-direction: column;
            }

            .aw-modal-actions .theme-btn,
            .aw-modal-actions .share-btn {
                width: 100%;
                justify-content: center;
            }
        }

        .course-share {
            position: relative;
            display: inline-block;
        }

        .course-share__panel {
            position: absolute;
            bottom: calc(100% + 12px);
            left: 50%;
            transform: translateX(-50%);
            width: 280px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
            padding: 16px;
            z-index: 20;
        }

        .course-share__panel::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 8px solid transparent;
            border-top-color: #ffffff;
        }

        .course-share__link {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .course-share__link input {
            flex: 1;
            min-width: 0;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
            color: #525155;
        }

        .course-share__link button {
            flex-shrink: 0;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--theme-color3, #ffbb10);
            color: #ffffff;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .course-share__link button.is-copied {
            background: #28a745;
        }

        .course-share__socials {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .course-share__socials a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f5f5f5;
            color: #525155;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .course-share__socials a:hover {
            background: var(--theme-color3, #ffbb10);
            color: #ffffff;
        }

        .course-details-right__labels {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .course-details-right__label {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 187, 16, 0.14);
            color: #8f5f00;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }

        .course-details-right__extra {
            margin-top: 24px;
            padding: 24px 22px;
            border-radius: 18px;
            background: #e1e1e2;
            border: 1px solid #eceff5;
            box-shadow: 0 12px 24px rgba(20, 28, 45, 0.06);
        }

        .course-details-right__extra-title {
            font-size: 16px;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .course-details-right__extra-text {
            font-size: 12px;
            line-height: 1.8;
            color: #525155;
            margin-bottom: 18px;
            text-align: justify;
        }

        .course-details-right__list li span {
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .course-details-content-section {
            margin-bottom: 32px;
            padding: 24px;
            background: #fff;
            /**border-radius: 12px;
            border-left: 4px solid #ffbb10;*/
            box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.15);
        }

        .course-details-content-title {
            font-size: 18px;
            font-weight: 600;
            color: #525155;
            margin-bottom: 5px;
            padding-left: 8px;
            border-bottom: 2px dashed #d0dae9;
            text-align: left;
        }

        .course-details-content-description {
            font-size: 16px;
            line-height: 1.7;
            color: #525155;
            padding-left: 8px;
        }

        .course-details-content-description h1,
        .course-details-content-description h2,
        .course-details-content-description h3,
        .course-details-content-description h4,
        .course-details-content-description h5,
        .course-details-content-description h6 {
            color: #525155;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .course-details-content-description p {
            margin-bottom: 5px;
            font-size: 14px;
            line-height: 32px;
            color: #525155;
        }

        .course-details-content-description ul,
        .course-details-content-description ol {
            margin-bottom: 16px;
            padding-left: 24px;
        }

        .course-details-content-description ul {
            list-style: disc;
        }

        .course-details-content-description ol {
            list-style: decimal;
        }

        .course-details-content-description li {
            display: list-item;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .course-details-content-description a {
            color: #ffbb10;
            text-decoration: underline;
        }

        .course-details-content-description strong {
            font-weight: 600;
            color: #525155;
        }

        .course-details-content-description em {
            font-style: italic;
        }

        .course-details-content-description blockquote {
            border-left: 4px solid #ffbb10;
            padding-left: 16px;
            margin: 16px 0;
            font-style: italic;
            color: #666;
        }

        .course-details-content-description img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 16px 0;
        }

        .course-details-content-description table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
        }

        .course-details-content-description th,
        .course-details-content-description td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
        }

        .course-details-content-description th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
    </style>

    @if (session()->has('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session('enrollment_success'))
        <div class="aw-modal-overlay" id="enrollment-success-modal">
            <div class="aw-modal-card">
                <div class="aw-modal-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h4 class="aw-modal-title">Enrollment Successful</h4>
                <p class="aw-modal-text">
                    {{ session('success_message', 'You have been successfully enrolled in this course.') }}
                </p>
                <div class="aw-modal-actions">
                    <a href="{{ route('my-courses') }}" class="theme-btn style1">
                        My Courses
                    </a>

                    <button type="button" class="share-btn"
                        onclick="document.getElementById('enrollment-success-modal').style.display='none'">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">{{ $course->title }}</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href='{{ route('home') }}'>
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href='{{ route('courses.index') }}'>
                                Learning
                            </a>
                        </li>
                        <li>
                            {{ $course->title }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!--===== Courses Section    S T A R T =====-->
    <div class="course-details section-padding fix">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <div class="course-details-thumb-wrapper">
                        {{ $course->title }}
                        <div class="course-details__video">
                            @if ($course->video_url)
                                <a href="{{ $course->video_url }}" class="course-details__video-btn popup-video">
                                    <img src="{{ asset('assets/images/course/youtube.svg') }}" alt="icon">
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="course-details-top">
                        <div class="d-flex align-items-center">
                            <div class="course-details-top__subject">{{ $course->category ?? 'General' }}</div>
                            <div class="course-details-top__rating">
                                <ul>
                                    @for ($i = 0; $i < 5; $i++)
                                        @if ($i < floor($course->rating ?? 5))
                                            <li><i class="fa-solid fa-star-sharp"></i></li>
                                        @elseif($i < ($course->rating ?? 5))
                                            <li><i class="fa-regular fa-star-sharp-half-stroke"></i></li>
                                        @else
                                            <li><i class="fa-regular fa-star-sharp"></i></li>
                                        @endif
                                    @endfor
                                </ul>
                                <div class="course-details-top__text">({{ number_format($course->rating ?? 5, 1) }})
                                </div>
                            </div>
                        </div>
                        <h4 class="course-details-top__title">{{ $course->title }}</h4>
                        <div class="course-details-top__profile">
                            <div class="course-details-top-auth">
                                <div class="course-details-top-auth__title">Duration</div>
                                <div class="course-details-top-auth__info">{{ $course->duration ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="course-details-top-auth">
                                <div class="course-details-top-auth__title">Language</div>
                                <div class="course-details-top-auth__info">{{ $course->language ?? 'English' }}
                                </div>
                            </div>
                            <div class="course-details-top-auth">
                                <div class="course-details-top-auth__title">Subject</div>
                                <div class="course-details-top-auth__info">{{ $course->sub_category ?? 'General' }}
                                </div>
                            </div>
                            <div class="course-details-top-auth">
                                <div class="course-details-top-auth__title">Latest Updated</div>
                                <div class="course-details-top-auth__info">{{ $course->updated_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                    </div>
                    {{-- <h4 class="course-details__title">About Course</h4> --}}
                    @if ($course->description)
                        <div class="course-details-content-section">
                            <div class="course-details-content-description">
                                {!! $course->description !!}
                            </div>
                        </div>
                    @endif

                    @if (filled($course->content))
                        <h4 class="course-details__title">Course Content</h4>
                        @foreach ($course->content as $index => $content)
                            <div class="course-details-content-section">
                                <h5 class="course-details-content-title">{{ $content['title'] }}</h5>
                                <div class="course-details-content-description">
                                    {!! $content['description'] ?? '' !!}
                                </div>
                            </div>
                        @endforeach
                    @endif

                    {{-- Course Curriculum Section --}}
                    @if (
                        $course->has_curriculum &&
                            filled($course->curriculum) &&
                            in_array($course->category, ['Bespoke Courses', 'Online Courses']))
                        <h4 class="course-details__title">Course Curriculum</h4>
                        <div class="course-details-content-section">
                            <div class="course-details-content-description">
                                {!! $course->curriculum !!}
                            </div>
                        </div>
                    @endif

                    {{-- <h4 class="course-details__title">Course Curriculum</h4>
                    @forelse($modules as $module)
                        <div class="course-details-curriculum">
                            <div class="course-details-curriculum__title">
                                <h4>{{ $module->title }}</h4>
                            </div>
                            <ul class="course-details-curriculum-list">
                                @forelse($module->lessons as $index => $lesson)
                                    <li>
                                        <span>
                                            <img src="{{ asset('assets/images/course/frame.svg') }}" alt="icon" />
                                            Lesson {{ $index + 1 }}: {{ $lesson->title }}
                                        </span>
                                        <span>
                                            @if ($lesson->is_free)
                                                <i class="fa-regular fa-eye"></i>
                                            @else
                                                <i class="fa-light fa-lock-keyhole"></i>
                                            @endif
                                        </span>
                                    </li>
                                @empty
                                    <li><span>No lessons available in this module</span></li>
                                @endforelse
                            </ul>
                        </div>
                    @empty
                        <div class="course-details-curriculum">
                            <div class="course-details-curriculum__title">
                                <h4>No curriculum available</h4>
                            </div>
                        </div>
                    @endforelse --}}
                    {{-- <h4 class="course-details__title">Course Instructor</h4>
                    <div class="team2-card">
                        <div class="team2-card__thumb">
                            <img src="{{ $course->instructor_avatar
                                ? Storage::url($course->instructor_avatar)
                                : asset('assets/images/avatar/default-avatar-image.jpg') }}"
                                alt="{{ $course->instructor_name ?? 'Unknown Instructor' }}">
                        </div>
                        <div class="team2-card-content">
                            <div class="team2-card-content__head">
                                <p class="team2-card-content__head-name">
                                    {{ $course->instructor_name ?? 'Unknown Instructor' }}</p>
                                <p class="team2-card-content__head-title">{{ $course->category ?? 'Instructor' }}</p>
                            </div>
                            <div class="team2-card-content__meta">
                                <div class="team2-card-content-rating">
                                    <ul class="team2-card-content-rating__list">
                                        @for ($i = 0; $i < 5; $i++)
                                            @if ($i < floor($course->rating ?? 5))
                                                <li><i class="fa-solid fa-star-sharp"></i></li>
                                            @elseif($i < ($course->rating ?? 5))
                                                <li><i class="fa-regular fa-star-sharp-half-stroke"></i></li>
                                            @else
                                                <li><i class="fa-regular fa-star-sharp"></i></li>
                                            @endif
                                        @endfor
                                    </ul>
                                    <div class="team2-card-content-amount">
                                        ({{ number_format($course->rating ?? 5, 1) }})</div>
                                </div>
                            </div>
                            <p class="team2-card-content__text">
                                {{ $course->description ?? 'No instructor bio available.' }}</p>
                            <div class="team2-card-content__social">
                                <a class="share" href="#!"><i class="fa-regular fa-share-nodes"></i></a>
                                <ul class="team2-card-content__social-list">
                                    <li><a href="#!"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#!"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#!"><i class="fa-brands fa-facebook-f"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <h4 class="course-details__title">Review</h4>
                    <div class="course-details-review-wrapper">
                        <div class="course-details-review-box">
                            <h5 class="course-details-review-box__count">{{ number_format($course->rating ?? 5, 1) }}
                            </h5>
                            <ul class="course-details-review-box__rating">
                                @for ($i = 0; $i < 5; $i++)
                                    @if ($i < floor($course->rating ?? 5))
                                        <li><i class="fa-solid fa-star-sharp"></i></li>
                                    @elseif($i < ($course->rating ?? 5))
                                        <li><i class="fa-regular fa-star-sharp-half-stroke"></i></li>
                                    @else
                                        <li><i class="fa-regular fa-star-sharp"></i></li>
                                    @endif
                                @endfor
                            </ul>
                        </div>
                        <div class="course-details-review-card">
                            <div class="course-details-review-card__profile">
                                <img src="{{ asset('assets/images/course/course-details-profile1.png') }}"
                                    alt="img">
                            </div>
                            <div class="course-details-review-card__content">
                                <p class="course-details-review-card__content-name">Student Review</p>
                                <p class="course-details-review-card__content-date">
                                    {{ $course->updated_at->format('F d, Y') }}</p>
                                <p class="course-details-review-card__content-text">This course has received
                                    {{ $course->students_count ?? 0 }} enrollments with an average rating of
                                    {{ number_format($course->rating ?? 5, 1) }} stars.</p>
                                <ul class="course-details-review-card__content-rating">
                                    @for ($i = 0; $i < 5; $i++)
                                        @if ($i < floor($course->rating ?? 5))
                                            <li><i class="fa-solid fa-star-sharp"></i></li>
                                        @elseif($i < ($course->rating ?? 5))
                                            <li><i class="fa-regular fa-star-sharp-half-stroke"></i></li>
                                        @else
                                            <li><i class="fa-regular fa-star-sharp"></i></li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <div class="col-xl-3">
                    <div class="course-details-right">
                        <div class="course-details-right__thumb" style="border-radius: 3%;">
                            <h4 class="course-details-right__title">Course Information</h4>
                        </div>

                        {{-- <div class="course-details-right__thumb" style="border-radius: 3%;">
                            {{ $course->title }}
                            <div class="course-details-right__video">
                                @if ($course->video_url)
                                    <a href="{{ $course->video_url }}"
                                        class="course-details-right__video-btn ripple popup-video">
                                        <i class="fa-solid fa-play"></i>
                                    </a>
                                @endif
                            </div>
                        </div> --}}

                        <!--<h4 class="course-details-right__title">Course Information</h4>-->
                        <ul class="course-details-right__list">
                            <li style="display: block;">
                                <span class="title d-block"><i class="fa-regular fa-file-lines"></i> Learning
                                    Options:</span>
                                <span class="course-details-right__labels">
                                    @php
                                        $learningOptions = collect($course->learning_option ?? [])
                                            ->flatten()
                                            ->filter(fn($option) => filled($option));
                                    @endphp

                                    @forelse ($learningOptions as $option)
                                        <span class="course-details-right__label">{{ $option }}</span>
                                    @empty
                                        <span class="course-details-right__label">Not specified</span>
                                    @endforelse
                                </span>
                            </li>
                            <li><span class="title"><i class="fa-regular fa-bookmark"></i> Subject:</span>
                                <span>{{ $course->sub_category ?? ($course->category ?? 'General') }}</span>
                            </li>
                            <li><span class="title"><i class="fa-regular fa-clock"></i> Course Duration:</span>
                                <span>{{ $course->duration ?? 'N/A' }}</span>
                            </li>
                            <li><span class="title"><i class="fa-regular fa-certificate"></i> Certificate:</span>
                                <span>Yes</span>
                            </li>
                            <li><span class="title"><i class="fa-regular fa-calendar"></i> Date:</span>
                                <span>{{ $course->course_date ? $course->course_date->format('M d, Y') : 'TBD' }}</span>
                            </li>
                            <li><span class="title"><i class="fa-regular fa-location-dot"></i> Venue:</span>
                                <span>{{ $course->venue ?: 'N/A' }}</span>
                            </li>
                            @if ($course->category !== 'Bespoke Courses')
                                <li><span class="title"><i class="fa-regular fa-money-bill-1"></i> Fee:</span>
                                    <span>{{ $course->formatted_price }}</span>
                                </li>
                            @endif
                        </ul>
                        <div class="course-details-right__btn-wrapper">
                            @if ($course->category === 'Online Courses')
                                @if ($isEnrolled)
                                    <button class="theme-btn style1" type="button" wire:click="goToCourse"
                                        style="width: 100%; margin-bottom: 10px;">
                                        <i class="fa-regular fa-play"></i> Continue Learning
                                    </button>
                                @else
                                    <button class="theme-btn style1" wire:click="enrollInCourse({{ $course->id }})"
                                        style="width: 100%; margin-bottom: 10px;">
                                        <i class="fa-solid fa-user-graduate"></i> Enroll
                                    </button>
                                @endif
                            @elseif($course->category === 'Bespoke Courses')
                                <a class="theme-btn style1" href="tel:+2347035571646"
                                    style="width: 100%; margin-bottom: 10px;">
                                    <i class="fa-solid fa-phone-volume"></i> Give us a Call
                                </a>
                            @elseif($course->category === 'Calendar Courses')
                                <a class="theme-btn style1"
                                    href="{{ route('course.register', ['course' => $course->id]) }}"
                                    style="width: 100%; margin-bottom: 10px;">
                                    <i class="fa-solid fa-user-plus"></i> Register
                                </a>
                            @else
                                <a class="theme-btn style1" href="#!" style="width: 100%; margin-bottom: 10px;">
                                    {{ $course->formatted_price }} Join This Course
                                </a>
                            @endif
                            <div class="course-share">
                                <button type="button" class="share-btn" id="course-share-toggle"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="fa-regular fa-share-nodes"></i> Share this Course
                                </button>
                                <div class="course-share__panel" id="course-share-panel" hidden>
                                    <div class="course-share__link">
                                        <input type="text" readonly value="{{ url()->current() }}"
                                            id="course-share-url" onclick="this.select()">
                                        <button type="button" id="course-share-copy" title="Copy link">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                    <div class="course-share__socials">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                            target="_blank" rel="noopener" title="Share on Facebook">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($course->title) }}"
                                            target="_blank" rel="noopener" title="Share on X">
                                            <i class="fa-brands fa-twitter"></i>
                                        </a>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                                            target="_blank" rel="noopener" title="Share on LinkedIn">
                                            <i class="fa-brands fa-linkedin-in"></i>
                                        </a>
                                        <a href="https://wa.me/?text={{ urlencode($course->title . ' - ' . url()->current()) }}"
                                            target="_blank" rel="noopener" title="Share on WhatsApp">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                        <a href="mailto:?subject={{ urlencode($course->title) }}&body={{ urlencode('Check out this course: ' . url()->current()) }}"
                                            title="Share via Email">
                                            <i class="fa-regular fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (in_array($course->category, ['Online Courses', 'Calendar Courses']))
                        <div class="course-details-right__extra">
                            <h5 class="course-details-right__extra-title">Additional Information</h5>
                            <p class="course-details-right__extra-text">
                                This course is also available upon request as a private, on-site seminar. Contact
                                us for details and pricing.
                            </p>
                            <a class="theme-btn style1" href="{{ route('contact') }}" style="width: 100%;">
                                Request In-House Training
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.__courseShareBound) {
                return;
            }
            window.__courseShareBound = true;

            document.addEventListener('click', function(event) {
                var toggle = event.target.closest('#course-share-toggle');
                var copyBtn = event.target.closest('#course-share-copy');
                var panel = document.getElementById('course-share-panel');

                if (toggle && panel) {
                    var isHidden = panel.hasAttribute('hidden');
                    panel.toggleAttribute('hidden', !isHidden);
                    toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    return;
                }

                if (copyBtn) {
                    var input = document.getElementById('course-share-url');
                    if (!input) {
                        return;
                    }

                    var finishCopy = function() {
                        copyBtn.classList.add('is-copied');
                        copyBtn.innerHTML = '<i class="fa-solid fa-check"></i>';
                        setTimeout(function() {
                            copyBtn.classList.remove('is-copied');
                            copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i>';
                        }, 2000);
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(input.value).then(finishCopy);
                    } else {
                        input.select();
                        document.execCommand('copy');
                        finishCopy();
                    }
                    return;
                }

                if (panel && !panel.hasAttribute('hidden') && !event.target.closest('.course-share')) {
                    panel.setAttribute('hidden', '');
                    var shareToggle = document.getElementById('course-share-toggle');
                    if (shareToggle) {
                        shareToggle.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });
    </script>
</div>
