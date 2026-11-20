<div>
    @php
        $reminderCourses = collect($calendarReminderCourses ?? [])
            ->map(function ($course) {
                $courseDate = $course->course_date?->copy()?->startOfDay();
                $courseEndDate = $courseDate?->copy();
                $duration = trim((string) ($course->duration ?? ''));

                if ($courseEndDate && $duration !== '') {
                    if (
                        preg_match(
                            '/(\d+)\s*(day|days|week|weeks|month|months|year|years|hour|hours)/i',
                            $duration,
                            $matches,
                        )
                    ) {
                        $value = (int) $matches[1];
                        $unit = strtolower($matches[2]);

                        if ($value > 0) {
                            match ($unit) {
                                'day', 'days' => $courseEndDate->addDays($value - 1),
                                'week', 'weeks' => $courseEndDate->addWeeks($value)->subDay(),
                                'month', 'months' => $courseEndDate->addMonths($value)->subDay(),
                                'year', 'years' => $courseEndDate->addYears($value)->subDay(),
                                'hour', 'hours' => $courseEndDate,
                                default => $courseEndDate,
                            };
                        }
                    }
                }

                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'description' => strip_tags($course->description ?? ''),
                    'short_description' => \Illuminate\Support\Str::limit(
                        strip_tags($course->description ?? ''),
                        160,
                        '...',
                    ),
                    'category' => $course->category,
                    'start_date_label' => $courseDate?->format('M d, Y'),
                    'end_date_label' => $courseEndDate?->format('M d, Y'),
                    'date_iso' => $courseDate?->toIso8601String(),
                    'date_label' => $courseDate?->format('M d, Y'),
                    'duration' => $course->duration,
                    'venue' => $course->venue,
                    'price' => $course->price ?? 0,
                    'price_formatted' => $course->price ? '₦' . number_format($course->price) : 'Contact for Price',
                    'international_certificate' => (bool) ($course->international_certificate ?? false),
                    'objectives' => strip_tags($course->objectives ?? ''),
                    'who_should_attend' => strip_tags($course->who_should_attend ?? ''),
                    'prerequisites' => strip_tags($course->prerequisites ?? ''),
                    'methodology' => strip_tags($course->methodology ?? ''),
                    'url' => route('courses.view', $course->slug),
                    'image' => $course->image ?? null,
                    'status' => $course->status ?? 'published',
                ];
            })
            ->values();
    @endphp
    <style>
        .intro1__thumb img {
            width: auto !important;
        }

        /* Course Cards Equal Height */
        .course1-slider .swiper-slide {
            height: auto !important;
        }

        .course1-slider .course1-card {
            height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .course1-slider .course1-card__thumb {
            flex-shrink: 0;
        }

        .course1-slider .course1-card-content {
            flex: 1 1 auto !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .course1-slider .course1-card__title {
            flex: 1 1 auto !important;
        }

        .course1-slider .course1-card-bottom {
            flex-shrink: 0;
            margin-top: auto !important;
        }

        .course-reminder-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .course-reminder-modal.is-visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .course-reminder-modal__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(16, 18, 27, 0.72);
            backdrop-filter: blur(4px);
        }

        .course-reminder-modal__dialog {
            position: relative;
            width: min(100%, 760px);
            max-height: 90vh;
            overflow: hidden;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.24);
        }

        .course-reminder-modal__header {
            padding: 28px 32px 20px;
            /**background: linear-gradient(135deg, #525155 0%, #363945 100%);*/
            background-color: #525155;
            color: #fff;
            text-align: center;
        }

        .course-reminder-modal__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            /**background: rgba(255, 255, 255, 0.12);*/
            background-color: #fff;
            color: #525155;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .course-reminder-modal__title {
            /**font-size: clamp(1.7rem, 2vw, 2.3rem);*/
            font-size: 14px;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 10px;
            color: #fff;
        }

        .course-reminder-modal__text {
            margin: 0;
            /**color: rgba(255, 255, 255, 0.82);*/
            color: #fff;
            ;
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
            padding-left: 75px;
            padding-right: 75px;
        }

        .course-reminder-modal__close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 20px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .course-reminder-modal__close:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: scale(1.04);
        }

        .course-reminder-modal__body {
            padding: 30px 50px 30px 50px;
            max-height: calc(90vh - 170px);
            overflow-y: auto;
            background: #f7f8fb;
        }

        .course-reminder-list {
            display: grid;
            gap: 16px;
        }


        .course-reminder-card {
            background: #fff;
            border: 1px solid #e9ebf2;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 14px 28px rgba(12, 18, 38, 0.06);
        }

        .course-reminder-card__top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .course-reminder-card__title {
            font-size: 12px;
            line-height: 1.8;
            font-weight: 700;
            color: #525155;
            margin-bottom: 5px;
        }

        .course-reminder-card__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            color: #5f6678;
            font-size: 11px;
        }

        .course-reminder-card__description {
            margin: 12px 0 0;
            color: #5f6678;
            font-size: 12px;
            line-height: 1.7;
        }

        .course-reminder-card__section-title {
            font-size: 13px;
            font-weight: 600;
            color: #525155;
            margin: 16px 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .course-reminder-card__full-description,
        .course-reminder-card__objectives,
        .course-reminder-card__audience,
        .course-reminder-card__prerequisites,
        .course-reminder-card__methodology {
            margin: 12px 0;
        }

        .course-reminder-card__objectives-text,
        .course-reminder-card__audience-text,
        .course-reminder-card__prerequisites-text,
        .course-reminder-card__methodology-text {
            color: #5f6678;
            font-size: 11px;
            line-height: 1.6;
            margin: 0;
        }

        .course-reminder-card__international-certificate {
            font-size: 14px;
            font-weight: bold;
            color: #000000;
            margin: 12px 0 0 0;
        }

        .course-reminder-card__badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 90px;
            padding: 0px 6px;
            border-radius: 999px;
            background: rgba(74, 74, 74, 0.14);
            color: #525155;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }

        .course-reminder-card__countdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(68px, 1fr));
            gap: 10px;
            margin-bottom: 16px;
            padding-left: 75px;
            padding-right: 75px;
        }

        .course-reminder-card__time {
            background: #ffffff;
            color: #fff;
            border-radius: 16px;
            padding: 10px 5px;
            /**border-bottom: 3px solid #525155;*/
            border-bottom: 0px solid #525155;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .course-reminder-card__time strong {
            display: block;
            font-size: 28px;
            line-height: 1;
            letter-spacing: 1px margin-bottom: 2px;
            color: #525155;
        }

        .course-reminder-card__time span {
            display: block;
            font-size: 10px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffbb10;
            font-weight: 600;
            font-size: 500;
            /**color: rgba(255, 255, 255, 0.7);*/
        }

        .course-reminder-card__footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .course-reminder-card__actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .course-list-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 11px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .course-list-btn--primary {
            background: #ffbb10;
            color: #fff;
        }

        .course-list-btn--primary:hover {
            background: #525155;
            color: #fff;
        }

        .course-list-btn--secondary {
            background: #525155;
            color: #fff;
        }

        .course-list-btn--secondary:hover {
            background: #ffbb10;
            color: #fff;
        }

        .course-list-btn--enroll {
            background: #ffbb10;
            color: #fff;
        }

        .course-list-btn--enroll:hover {
            background: #525155;
            color: #fff;
        }

        .course-list-btn--enroll[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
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
        }

        .aw-modal-icon {
            font-size: 52px;
            line-height: 1;
            color: #ffbb10;
            margin-bottom: 16px;
        }

        .aw-modal-title {
            margin-bottom: 12px;
            color: #1a1a2e;
            font-weight: 700;
        }

        .aw-modal-text {
            color: #4F536C;
            margin-bottom: 24px;
            font-size: 16px;
            line-height: 1.7;
        }

        .aw-modal-actions {
            display: flex;
            justify-content: center;
        }

        .course-reminder-card__hint {
            color: #6a7387;
            font-size: 12px;
            margin: 0;
        }

        @media (max-width: 767px) {

            .course-reminder-modal__header,
            .course-reminder-modal__body {
                padding-left: 20px;
                padding-right: 20px;
            }

            .course-reminder-card__top {
                flex-direction: column;
            }
        }
    </style>
    @if ($showUnderDevelopmentModal)
        <div class="aw-modal-overlay" wire:click="$set('showUnderDevelopmentModal', false)">
            <div class="aw-modal-card" wire:click.stop>
                <div class="aw-modal-icon">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <h4 class="aw-modal-title">Under Development</h4>
                <p class="aw-modal-text">
                    The online enrollment and payment flow is currently under development. Please check back shortly.
                </p>
                <div class="aw-modal-actions">
                    <button type="button" class="course-list-btn course-list-btn--primary"
                        wire:click="$set('showUnderDevelopmentModal', false)">
                        Okay, got it
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!--===== Intro Section    S T A R T =====-->
    <!--<div class="intro1 background-image" style="background-image: url(assets/images/bg/bg1.jpg);">-->
    <div class="intro1 background-image-home-slider"
        @if ($heroBanner?->background_image) style="background-image: url('{{ asset('storage/' . $heroBanner->background_image) }}'); background-size: cover; background-position: center;" @endif>
        <div class="container-1520">
            <div class="intro1-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="intro1-content">
                            <h6 class="intro1-content__subtitle">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                        viewBox="0 0 26 26" fill="none">
                                        <path
                                            d="M13.0199 5.604C9.33997 5.604 6.3335 8.61048 6.3335 12.2904C6.3335 14.2145 7.17531 16.0665 8.59437 17.3172C9.65264 18.3755 9.55644 20.6364 9.53239 20.6604C9.53239 20.7807 9.55644 20.8769 9.65265 20.9731C9.7248 21.0453 9.84506 21.0934 9.94127 21.0934H16.0745C16.1947 21.0934 16.2909 21.0453 16.3631 20.9731C16.4353 20.901 16.4834 20.7807 16.4834 20.6604C16.4834 20.6364 16.3631 18.3755 17.4214 17.3172L17.4935 17.2451C18.8885 15.9703 19.7063 14.1664 19.7063 12.2904C19.7063 8.61048 16.6998 5.604 13.0199 5.604ZM16.8682 16.6919C16.8441 16.7159 16.796 16.764 16.796 16.7881C15.858 17.7983 15.6896 19.4578 15.6656 20.2516H10.3501C10.3261 19.4578 10.1577 17.7261 9.14756 16.6919C7.87281 15.5855 7.12721 13.974 7.12721 12.2664C7.12721 9.01936 9.74885 6.39771 12.9958 6.39771C16.2428 6.39771 18.8645 9.01936 18.8645 12.2664C18.8645 13.974 18.1429 15.5855 16.8682 16.6919Z"
                                            fill="white" />
                                        <path
                                            d="M12.9957 7.31175C12.7793 7.31175 12.5869 7.50416 12.5869 7.72063C12.5869 7.9371 12.7793 8.12951 12.9957 8.12951C15.425 8.12951 17.3732 10.1018 17.3732 12.5069C17.3732 12.7234 17.5656 12.9158 17.782 12.9158C17.9985 12.9158 18.1909 12.7234 18.1909 12.5069C18.215 9.64477 15.882 7.31175 12.9957 7.31175ZM15.6655 21.5504H10.326C9.7728 21.5504 9.31581 22.0074 9.31581 22.5606C9.31581 23.1138 9.7728 23.5708 10.326 23.5708H15.6414C16.2187 23.5467 16.6757 23.1138 16.6757 22.5606C16.6757 22.0074 16.2187 21.5504 15.6655 21.5504ZM15.6655 22.729H10.326C10.2298 22.729 10.1336 22.6568 10.1336 22.5365C10.1336 22.4163 10.2057 22.3441 10.326 22.3441H15.6414C15.7376 22.3441 15.8339 22.4163 15.8339 22.5365C15.8339 22.6568 15.7617 22.729 15.6655 22.729ZM14.8718 23.9796H11.1197C10.5665 23.9796 10.1095 24.4366 10.1095 24.9898C10.1095 25.543 10.5665 26 11.1197 26H14.8718C15.425 26 15.882 25.543 15.882 24.9898C15.882 24.4126 15.425 23.9796 14.8718 23.9796ZM14.8718 25.1582H11.1197C11.0235 25.1582 10.9273 25.086 10.9273 24.9658C10.9273 24.8455 10.9994 24.7734 11.1197 24.7734H14.8718C14.968 24.7734 15.0642 24.8455 15.0642 24.9658C15.0642 25.086 14.968 25.1582 14.8718 25.1582ZM12.9957 3.60777C13.2363 3.60777 13.4046 3.41536 13.4046 3.19889V0.408881C13.4046 0.192414 13.2122 0 12.9957 0C12.7793 0 12.5869 0.192414 12.5869 0.408881V3.19889C12.5869 3.41536 12.7793 3.60777 12.9957 3.60777ZM19.8024 2.06846C19.61 1.92414 19.3695 1.9963 19.2492 2.16466L17.7099 4.47364C17.5656 4.66605 17.6137 4.93062 17.8061 5.05088C17.8783 5.09898 17.9504 5.12303 18.0226 5.12303C18.1669 5.12303 18.2871 5.05088 18.3593 4.93062L19.8986 2.62165C20.0429 2.45328 19.9948 2.18871 19.8024 2.06846ZM8.11322 5.02683C8.18538 5.02683 8.25753 5.00278 8.32969 4.95467C8.5221 4.83441 8.57021 4.56984 8.44995 4.37743L6.95874 2.0444C6.83848 1.85199 6.57391 1.80389 6.38149 1.92414C6.18908 2.0444 6.14097 2.30897 6.26123 2.50139L7.75245 4.83441C7.84865 4.97872 7.96891 5.02683 8.11322 5.02683ZM5.20295 7.57632L2.77372 6.25347C2.58131 6.15726 2.31674 6.22942 2.22053 6.42183C2.10027 6.61425 2.17243 6.87882 2.38889 6.97502L4.81813 8.29787C4.89028 8.32192 4.93838 8.34598 5.01054 8.34598C5.15485 8.34598 5.29916 8.27382 5.37132 8.12951C5.46752 7.9371 5.39537 7.67253 5.20295 7.57632ZM23.795 6.42183C23.6988 6.22942 23.4342 6.15726 23.2418 6.25347L20.7885 7.57632C20.5961 7.67253 20.524 7.9371 20.6202 8.12951C20.6923 8.27382 20.8366 8.34598 20.9809 8.34598C21.0531 8.34598 21.1252 8.32192 21.1734 8.29787L23.6266 6.97502C23.8191 6.87882 23.8912 6.61425 23.795 6.42183Z"
                                            fill="white" />
                                    </svg>
                                </span>
                                {{ $heroBanner?->subtitle ?: 'The Leader in Online Learning' }}
                            </h6>
                            <h1 class="intro1-content__title">
                                {{ $heroBanner?->title ?: 'Albert & Wand' }}
                                <span class="text-color">{{ $heroBanner?->highlight_one ?: 'Consultancy' }}</span>
                                &amp;
                                <span
                                    class="text-color">{{ $heroBanner?->highlight_two ?: 'Procurement Services' }}</span>
                            </h1>
                            <p class="intro1-content__text">
                                {{ $heroBanner?->description ?: 'Empowering professionals with world-class training and certifications. We offer expert-led courses, live training sessions, and recognized certifications to help you advance your career.' }}
                            </p>
                            <!--<p class="intro1-content__text">Albert and Wand Consultancy and Procurement Services has
                                been creating expert training solutions for public sector organisations, private
                                companies and individuals for more than 10 years.</p>-->

                            <!--<p class="intro1-content__text">Albert and Wand and Wand Consultancy and Procurement
                                Services has established itself as a shining example of proficiency and originality
                                within the ever-changing realm of the training industry. Since our establishment in
                                2012, we have emerged as a pioneering force, transforming the approach of organisations
                                to learning and development</p>-->
                            <form wire:submit.prevent="searchCourses" class="intro1-content__form">
                                <div class="nav_select d-none d-xxl-block">
                                    <div class="dropdown">
                                        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-sharp fa-solid fa-grid-2"></i>
                                            {{ $selectedCategory ? $selectedCategory : 'Category' }}
                                            <i class="ion-ios-arrow-down"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-right">
                                            <li>
                                                <a class="dropdown-item {{ $selectedCategory == '' ? 'active' : '' }}"
                                                    href="#" wire:click.prevent="$set('selectedCategory', '')">
                                                    All Categories
                                                </a>
                                            </li>
                                            @foreach ($this->categories as $category)
                                                <li>
                                                    <a class="dropdown-item {{ $selectedCategory == $category ? 'active' : '' }}"
                                                        href="#"
                                                        wire:click.prevent="$set('selectedCategory', '{{ $category }}')">
                                                        {{ $category }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <input class="intro1-content__form-input" type="text"
                                    wire:model.live.debounce.300ms="search" placeholder="Find Your Course">
                                <button class="intro1-content__form-btn theme-btn style1" type="submit">
                                    search
                                </button>
                            </form>
                        </div>
                    </div>
                    <!--<div class="col-lg-5">
                        <div class="intro1-thumb-wrapper">
                            <div class="intro1__thumb">
                                <img src="assets/images/intro/intro_img.png" alt="img">
                            </div>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
    </div>

    <!--===== Course Section    S T A R T =====-->
    {{-- <div class="course1 section-padding fix">
        <div class="container">
            <!--  -->
            <div class="row gy-4 gy-xxl-0 d-flex align-items-center justify-content-between mb-60">
                <div class="col-xl-5">
                    <div class="section-top mb-0">
                        <div class="section-top__subtitle justify-content-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27"
                                fill="none">
                                <g clip-path="url(#clip0_24575_1131)">
                                    <path
                                        d="M13.0198 6.104C9.33986 6.104 6.33338 9.11048 6.33338 12.7904C6.33338 14.7145 7.17519 16.5665 8.59425 17.8172C9.65253 18.8755 9.55632 21.1364 9.53227 21.1604C9.53227 21.2807 9.55632 21.3769 9.65253 21.4731C9.72469 21.5453 9.84494 21.5934 9.94115 21.5934H16.0744C16.1946 21.5934 16.2908 21.5453 16.363 21.4731C16.4351 21.401 16.4832 21.2807 16.4832 21.1604C16.4832 21.1364 16.363 18.8755 17.4213 17.8172L17.4934 17.7451C18.8884 16.4703 19.7062 14.6664 19.7062 12.7904C19.7062 9.11048 16.6997 6.104 13.0198 6.104ZM16.8681 17.1919C16.844 17.2159 16.7959 17.264 16.7959 17.2881C15.8579 18.2983 15.6895 19.9578 15.6655 20.7516H10.35C10.326 19.9578 10.1576 18.2261 9.14744 17.1919C7.8727 16.0855 7.12709 14.474 7.12709 12.7664C7.12709 9.51936 9.74874 6.89771 12.9957 6.89771C16.2427 6.89771 18.8644 9.51936 18.8644 12.7664C18.8644 14.474 18.1428 16.0855 16.8681 17.1919Z"
                                        fill="#fcd818" />
                                    <path
                                        d="M12.9957 7.81175C12.7793 7.81175 12.5869 8.00416 12.5869 8.22063C12.5869 8.4371 12.7793 8.62951 12.9957 8.62951C15.425 8.62951 17.3732 10.6018 17.3732 13.0069C17.3732 13.2234 17.5656 13.4158 17.782 13.4158C17.9985 13.4158 18.1909 13.2234 18.1909 13.0069C18.215 10.1448 15.8819 7.81175 12.9957 7.81175ZM15.6655 22.0504H10.326C9.77279 22.0504 9.31581 22.5074 9.31581 23.0606C9.31581 23.6138 9.77279 24.0708 10.326 24.0708H15.6414C16.2187 24.0467 16.6757 23.6138 16.6757 23.0606C16.6757 22.5074 16.2187 22.0504 15.6655 22.0504ZM15.6655 23.229H10.326C10.2298 23.229 10.1336 23.1568 10.1336 23.0365C10.1336 22.9163 10.2057 22.8441 10.326 22.8441H15.6414C15.7376 22.8441 15.8338 22.9163 15.8338 23.0365C15.8338 23.1568 15.7617 23.229 15.6655 23.229ZM14.8718 24.4796H11.1197C10.5665 24.4796 10.1095 24.9366 10.1095 25.4898C10.1095 26.043 10.5665 26.5 11.1197 26.5H14.8718C15.425 26.5 15.8819 26.043 15.8819 25.4898C15.8819 24.9126 15.425 24.4796 14.8718 24.4796ZM14.8718 25.6582H11.1197C11.0235 25.6582 10.9273 25.586 10.9273 25.4658C10.9273 25.3455 10.9994 25.2734 11.1197 25.2734H14.8718C14.968 25.2734 15.0642 25.3455 15.0642 25.4658C15.0642 25.586 14.968 25.6582 14.8718 25.6582ZM12.9957 4.10777C13.2362 4.10777 13.4046 3.91536 13.4046 3.69889V0.908881C13.4046 0.692414 13.2122 0.5 12.9957 0.5C12.7793 0.5 12.5869 0.692414 12.5869 0.908881V3.69889C12.5869 3.91536 12.7793 4.10777 12.9957 4.10777ZM19.8024 2.56846C19.61 2.42414 19.3695 2.4963 19.2492 2.66466L17.7099 4.97364C17.5656 5.16605 17.6137 5.43062 17.8061 5.55088C17.8782 5.59898 17.9504 5.62303 18.0226 5.62303C18.1669 5.62303 18.2871 5.55088 18.3593 5.43062L19.8986 3.12165C20.0429 2.95328 19.9948 2.68871 19.8024 2.56846ZM8.11322 5.52683C8.18537 5.52683 8.25753 5.50278 8.32968 5.45467C8.5221 5.33441 8.5702 5.06984 8.44994 4.87743L6.95873 2.5444C6.83847 2.35199 6.5739 2.30389 6.38149 2.42414C6.18907 2.5444 6.14097 2.80897 6.26123 3.00139L7.75244 5.33441C7.84865 5.47872 7.9689 5.52683 8.11322 5.52683ZM5.20295 8.07632L2.77371 6.75347C2.5813 6.65726 2.31673 6.72942 2.22052 6.92183C2.10026 7.11425 2.17242 7.37882 2.38889 7.47502L4.81812 8.79787C4.89027 8.82192 4.93838 8.84598 5.01053 8.84598C5.15484 8.84598 5.29915 8.77382 5.37131 8.62951C5.46752 8.4371 5.39536 8.17253 5.20295 8.07632ZM23.795 6.92183C23.6988 6.72942 23.4342 6.65726 23.2418 6.75347L20.7885 8.07632C20.5961 8.17253 20.5239 8.4371 20.6202 8.62951C20.6923 8.77382 20.8366 8.84598 20.9809 8.84598C21.0531 8.84598 21.1252 8.82192 21.1733 8.79787L23.6266 7.47502C23.819 7.37882 23.8912 7.11425 23.795 6.92183Z"
                                        fill="#fcd818" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_24575_1131">
                                        <rect width="26" height="26" fill="white"
                                            transform="translate(0 0.5)" />
                                    </clipPath>
                                </defs>
                            </svg>
                            Top Popular Course
                        </div>
                        <div class="section-top__title mb-0 text-start">Most Popular <span>
                                Courses
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3">
                    <div class="course1__btn-wrapper">
                        <a class='theme-btn style1' href='{{ route('courses.index') }}'>View All Courses <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <!--  -->

            <div class="row">
                <div class="col-12">
                    <div class="swiper course1-slider">
                        <div class="swiper-wrapper">
                            @forelse($popularCourses as $course)
                                <div class="swiper-slide">
                                    <div class="course1-card">
                                        <div class="course1-card__thumb">
                                            <img class="w-100"
                                                src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : 'assets/images/course/course-thumb1_1.jpg' }}"
                                                alt="{{ $course->title }}">
                                        </div>
                                        <div class="course1-card-content">
                                            <div class="course1-card-content-top">
                                                <div class="course1-card-content-top__subject">
                                                    {{ $course->category ?? 'General' }}</div>
                                                <div class="course1-card-content-top__price">
                                                    {{ $course->formatted_price }}</div>
                                            </div>
                                            <a class='course1-card__title'
                                                href='{{ route('courses.view', $course->slug) }}'>{{ $course->title }}</a>
                                            <div class="course1-card-meta">
                                                <div class="course1-card-meta-item">
                                                    <div class="course1-card-meta__icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" viewBox="0 0 16 16" fill="none">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M7.99992 3.29184C7.74738 2.8023 7.36499 2.3917 6.89463 2.10502C6.42427 1.81834 5.88409 1.66662 5.33325 1.6665C3.67759 1.6665 2.33325 3.01084 2.33325 4.6665C2.33325 6.32217 3.67759 7.6665 5.33325 7.6665C5.88409 7.66638 6.42427 7.51467 6.89463 7.22799C7.36499 6.94131 7.74738 6.53071 7.99992 6.04117C8.2524 6.53076 8.63478 6.9414 9.10515 7.22809C9.57552 7.51478 10.1157 7.66646 10.6666 7.6665C12.3223 7.6665 13.6666 6.32217 13.6666 4.6665C13.6666 3.01084 12.3223 1.6665 10.6666 1.6665C10.1157 1.66662 9.57556 1.81834 9.10521 2.10502C8.63485 2.3917 8.25246 2.8023 7.99992 3.29184ZM10.6666 2.33317C11.9543 2.33317 12.9999 3.37884 12.9999 4.6665C12.9999 5.95417 11.9543 6.99984 10.6666 6.99984C9.37892 6.99984 8.33325 5.95417 8.33325 4.6665C8.33325 3.37884 9.37892 2.33317 10.6666 2.33317ZM5.33325 2.33317C6.62092 2.33317 7.66659 3.37884 7.66659 4.6665C7.66659 5.95417 6.62092 6.99984 5.33325 6.99984C4.04559 6.99984 2.99992 5.95417 2.99992 4.6665C2.99992 3.37884 4.04559 2.33317 5.33325 2.33317ZM7.99992 8.58317C8.41325 8.42184 8.86292 8.33317 9.33325 8.33317H11.9999C14.0249 8.33317 15.6666 9.97484 15.6666 11.9998V13.3332C15.6666 13.5984 15.5612 13.8527 15.3737 14.0403C15.1862 14.2278 14.9318 14.3332 14.6666 14.3332H1.33325C1.06804 14.3332 0.813682 14.2278 0.626145 14.0403C0.438609 13.8527 0.333252 13.5984 0.333252 13.3332V11.9998C0.333252 9.97484 1.97492 8.33317 3.99992 8.33317H6.66659C7.13692 8.33317 7.58659 8.42184 7.99992 8.58317ZM9.66659 11.9998V13.3332C9.66659 13.4216 9.63147 13.5064 9.56895 13.5689C9.50644 13.6314 9.42166 13.6665 9.33325 13.6665H1.33325C1.24485 13.6665 1.16006 13.6314 1.09755 13.5689C1.03504 13.5064 0.999919 13.4216 0.999919 13.3332V11.9998C0.999919 11.2042 1.31599 10.4411 1.8786 9.87852C2.44121 9.31591 3.20427 8.99984 3.99992 8.99984H6.66659C7.46223 8.99984 8.2253 9.31591 8.78791 9.87852C9.35051 10.4411 9.66659 11.2042 9.66659 11.9998ZM10.2763 13.6665H14.6666C14.755 13.6665 14.8398 13.6314 14.9023 13.5689C14.9648 13.5064 14.9999 13.4216 14.9999 13.3332V11.9998C14.9999 11.2042 14.6838 10.4411 14.1212 9.87852C13.5586 9.31591 12.7956 8.99984 11.9999 8.99984H9.33325C9.16292 8.99984 8.99559 9.01417 8.83292 9.0415C9.29823 9.38169 9.67664 9.82693 9.93735 10.341C10.1981 10.8551 10.3337 11.4234 10.3333 11.9998V13.3332C10.3333 13.4502 10.3133 13.5622 10.2763 13.6665Z"
                                                                fill="#4F536C" />
                                                        </svg>
                                                    </div>
                                                    <div class="course1-card-meta__text">
                                                        {{ number_format($course->students_count ?? 0) }} Students
                                                    </div>
                                                </div>
                                                <div class="course1-card-meta-item">
                                                    <div class="course1-card-meta__icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" viewBox="0 0 16 16" fill="none">
                                                            <path
                                                                d="M11.1515 15.7573H3.00607C2.32728 15.7573 1.79395 15.224 1.79395 14.5452V1.45431C1.79395 0.775521 2.32728 0.242188 3.00607 0.242188H12.9939C13.6727 0.242188 14.2061 0.775521 14.2061 1.45431V12.7755C14.2061 12.921 14.1091 13.0179 13.9636 13.0179C13.8182 13.0179 13.7212 12.921 13.7212 12.7755V1.45431C13.7212 1.04219 13.4061 0.727036 12.9939 0.727036H3.00607C2.59395 0.727036 2.27879 1.04219 2.27879 1.45431V14.5452C2.27879 14.9573 2.59395 15.2725 3.00607 15.2725H11.1515C11.297 15.2725 11.3939 15.3695 11.3939 15.5149C11.3939 15.6604 11.297 15.7573 11.1515 15.7573Z"
                                                                fill="#4F536C" />
                                                            <path
                                                                d="M11.2001 15.7571H11.1758C11.0304 15.7571 10.9334 15.6601 10.9334 15.5147V13.6723C10.9334 13.042 11.4425 12.5329 12.0728 12.5329H13.9395C14.0364 12.5329 14.1334 12.5813 14.1576 12.6783C14.2061 12.7753 14.1819 12.8723 14.1092 12.945L11.3698 15.6844C11.3213 15.7329 11.2728 15.7571 11.2001 15.7571ZM12.0728 13.0177C11.7092 13.0177 11.4182 13.3086 11.4182 13.6723V14.9571L13.3576 13.0177H12.0728ZM8.0243 4.24195C8.00006 4.24195 7.97582 4.24195 7.95158 4.21771L4.55764 3.07831C4.46067 3.05407 4.38794 2.9571 4.38794 2.86013C4.38794 2.76316 4.46067 2.66619 4.55764 2.64195L7.95158 1.50256C8.00006 1.47831 8.04855 1.47831 8.09703 1.50256L11.394 2.64195C11.491 2.66619 11.5637 2.76316 11.5637 2.86013C11.5637 2.9571 11.491 3.05407 11.394 3.07831L8.09703 4.21771C8.07279 4.24195 8.04855 4.24195 8.0243 4.24195ZM5.38188 2.86013L8.0243 3.73286L10.5698 2.86013L8.0243 1.98741L5.38188 2.86013Z"
                                                                fill="#4F536C" />
                                                            <path
                                                                d="M8.00002 5.59972C7.22426 5.59972 6.42426 5.55123 5.60002 5.45426C5.47881 5.43002 5.38184 5.33305 5.38184 5.21184V3.22396C5.38184 3.07851 5.47881 2.98154 5.62426 2.98154C5.76971 2.98154 5.86668 3.07851 5.86668 3.22396V4.99366C7.29699 5.13911 8.70305 5.16336 10.0364 4.99366V3.22396C10.0364 3.07851 10.1334 2.98154 10.2788 2.98154C10.4243 2.98154 10.5212 3.07851 10.5212 3.22396V5.21184C10.5212 5.33305 10.4243 5.43002 10.303 5.45426C9.57578 5.55123 8.80002 5.59972 8.00002 5.59972ZM11.2 5.09063C11.0546 5.09063 10.9576 4.99366 10.9576 4.8482V3.03002C10.9576 2.88457 11.0546 2.7876 11.2 2.7876C11.3455 2.7876 11.4424 2.88457 11.4424 3.03002V4.8482C11.4424 4.99366 11.3455 5.09063 11.2 5.09063Z"
                                                                fill="#4F536C" />
                                                            <path
                                                                d="M11.3697 5.18749H11.0545C10.9091 5.18749 10.8121 5.09052 10.8121 4.94506C10.8121 4.79961 10.9091 4.70264 11.0545 4.70264H11.3697C11.5151 4.70264 11.6121 4.79961 11.6121 4.94506C11.6121 5.09052 11.5151 5.18749 11.3697 5.18749ZM11.8303 7.539H6.86058C6.71512 7.539 6.61816 7.44203 6.61816 7.29658C6.61816 7.15112 6.71512 7.05415 6.86058 7.05415H11.8303C11.9757 7.05415 12.0727 7.15112 12.0727 7.29658C12.0727 7.44203 11.9757 7.539 11.8303 7.539ZM11.8303 9.55112H6.86058C6.71512 9.55112 6.61816 9.45415 6.61816 9.3087C6.61816 9.16324 6.71512 9.06627 6.86058 9.06627H11.8303C11.9757 9.06627 12.0727 9.16324 12.0727 9.3087C12.0727 9.45415 11.9757 9.55112 11.8303 9.55112ZM11.8303 11.5632H6.86058C6.71512 11.5632 6.61816 11.4663 6.61816 11.3208C6.61816 11.1754 6.71512 11.0784 6.86058 11.0784H11.8303C11.9757 11.0784 12.0727 11.1754 12.0727 11.3208C12.0727 11.4663 11.9757 11.5632 11.8303 11.5632ZM9.35755 13.5754H6.86058C6.71512 13.5754 6.61816 13.4784 6.61816 13.3329C6.61816 13.1875 6.71512 13.0905 6.86058 13.0905H9.35755C9.503 13.0905 9.59997 13.1875 9.59997 13.3329C9.59997 13.4784 9.503 13.5754 9.35755 13.5754ZM5.06664 7.97536H4.16967C4.02422 7.97536 3.92725 7.87839 3.92725 7.73294V6.83597C3.92725 6.69052 4.02422 6.59355 4.16967 6.59355H5.06664C5.21209 6.59355 5.30906 6.69052 5.30906 6.83597V7.73294C5.30906 7.87839 5.21209 7.97536 5.06664 7.97536ZM4.41209 7.49052H4.82422V7.07839H4.41209V7.49052ZM5.06664 9.98749H4.16967C4.02422 9.98749 3.92725 9.89052 3.92725 9.74506V8.84809C3.92725 8.70264 4.02422 8.60567 4.16967 8.60567H5.06664C5.21209 8.60567 5.30906 8.70264 5.30906 8.84809V9.74506C5.30906 9.89052 5.21209 9.98749 5.06664 9.98749ZM4.41209 9.50264H4.82422V9.09052H4.41209V9.50264ZM5.06664 11.9996H4.16967C4.02422 11.9996 3.92725 11.9026 3.92725 11.7572V10.8602C3.92725 10.7148 4.02422 10.6178 4.16967 10.6178H5.06664C5.21209 10.6178 5.30906 10.7148 5.30906 10.8602V11.7572C5.30906 11.9026 5.21209 11.9996 5.06664 11.9996ZM4.41209 11.5148H4.82422V11.1026H4.41209V11.5148ZM5.06664 14.0117H4.16967C4.02422 14.0117 3.92725 13.9148 3.92725 13.7693V12.8723C3.92725 12.7269 4.02422 12.6299 4.16967 12.6299H5.06664C5.21209 12.6299 5.30906 12.7269 5.30906 12.8723V13.7693C5.30906 13.9148 5.21209 14.0117 5.06664 14.0117ZM4.41209 13.5269H4.82422V13.1148H4.41209V13.5269Z"
                                                                fill="#4F536C" />
                                                        </svg>
                                                    </div>
                                                    <div class="course1-card-meta__text">
                                                        {{ $course->lessons_count ?? 0 }} Lessons</div>
                                                </div>
                                            </div>
                                            <div class="course1-card-bottom">
                                                <div class="course1-card__profile">
                                                    {{ $course->instructor_name ?? 'Unknown Instructor' }}
                                                </div>
                                                <div class="course1-card__icon">
                                                    @for ($i = 0; $i < 5; $i++)
                                                        @if ($i < ($course->rating ?? 5))
                                                            <i class="fa-solid fa-star"></i>
                                                        @else
                                                            <i class="fa-regular fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="swiper-slide">
                                    <div class="course1-card">
                                        <div class="course1-card-content">
                                            <div class="course1-card-content-top">
                                                <div class="course1-card-content-top__subject">No Courses</div>
                                            </div>
                                            <a class='course1-card__title' href='#'>No popular courses available
                                                at the moment</a>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}


    <!--===== Course Category Section  S T A R T =====-->
    <div class="section-padding fix bg-white">
        <div class="container">
            <!-- Section Header -->
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-4 py-2 rounded-pill">Browse
                        Categories</span>
                    <div class="section-top2__title mb-1">Explore Course Categories</div>
                    <p class="text-muted mx-auto" style="max-width: 600px; text-align: center; font-size: 17px;">
                        Discover our wide range of
                        professional courses designed to enhance your skills and advance your career</p>
                    <div class="d-flex justify-content-center mt-4">
                        <div style="width: 80px; height: 4px; background: #525155; border-radius: 2px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Cards Grid -->
            <div class="row g-4 justify-content-center">
                <!-- Leadership -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('courses.index', ['sub_category' => 'Leadership Course']) }}"
                        class="text-decoration-none">
                        <div class="card h-100 border-0 rounded-4 overflow-hidden position-relative"
                            style="background: #ffbb10; transition: all 0.3s ease;">
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255,255,255,0.25); width: 64px; height: 64px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                            viewBox="0 0 24 24" fill="white">
                                            <path
                                                d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                        </svg>
                                    </div>
                                    <span class="badge bg-white bg-opacity-20 text-primary px-3 py-2 rounded-pill">
                                        {{ $categoryData['Leadership Course']['count'] ?? 0 }} courses
                                    </span>
                                </div>
                                <h4 class="card-title text-white fw-bold"
                                    style="font-size: 28px; line-height: 32px; padding-top:25px;">Leadership</h4>
                                <p class="text-white mb-3 small">Leadership & Management Training</p>
                                <div class="d-flex align-items-center text-white small fw-semibold">
                                    Browse courses
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="white" class="ms-2">
                                        <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Oil & Gas -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('courses.index', ['sub_category' => 'Oil and Gas Course']) }}"
                        class="text-decoration-none">
                        <div class="card h-100 border-0 rounded-4 overflow-hidden position-relative"
                            style="background: #525155; transition: all 0.3s ease;">
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255,255,255,0.25); width: 64px; height: 64px;">
                                        <img src="assets/images/icon/oil-and-gas.png" />
                                    </div>
                                    <span class="badge bg-white bg-opacity-20 text-primary px-3 py-2 rounded-pill">
                                        {{ $categoryData['Oil and Gas Course']['count'] ?? 0 }} courses
                                    </span>
                                </div>
                                <h4 class="card-title text-white fw-bold"
                                    style="font-size: 28px; line-height: 32px; padding-top:25px;">Oil & Gas</h4>
                                <p class="text-white mb-3 small">Energy Sector & Operations</p>
                                <div class="d-flex align-items-center text-white small fw-semibold">
                                    Browse courses
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="white" class="ms-2">
                                        <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Administrative -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('courses.index', ['sub_category' => 'Administrative Course']) }}"
                        class="text-decoration-none">
                        <div class="card h-100 border-0 rounded-4 overflow-hidden position-relative"
                            style="background: #ffbb10; transition: all 0.3s ease;">
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255,255,255,0.25); width: 64px; height: 64px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                            viewBox="0 0 24 24" fill="white">
                                            <path
                                                d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z" />
                                        </svg>
                                    </div>
                                    <span class="badge bg-white bg-opacity-20 text-primary px-3 py-2 rounded-pill">
                                        {{ $categoryData['Administrative Course']['count'] ?? 0 }} courses
                                    </span>
                                </div>
                                <h4 class="card-title text-white fw-bold"
                                    style="font-size: 28px; line-height: 32px; padding-top:25px;">Administrative
                                </h4>
                                <p class="text-white mb-3 small">Office Management & Operations</p>
                                <div class="d-flex align-items-center text-white small fw-semibold">
                                    Browse courses
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="white" class="ms-2">
                                        <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Online -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('courses.index', ['category' => 'Online Courses']) }}"
                        class="text-decoration-none">
                        <div class="card h-100 border-0 rounded-4 overflow-hidden position-relative"
                            style="background: #525155; transition: all 0.3s ease;">
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255,255,255,0.25); width: 64px; height: 64px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                            viewBox="0 0 24 24" fill="white">
                                            <path
                                                d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z" />
                                        </svg>
                                    </div>
                                    <span class="badge bg-white bg-opacity-20 text-primary px-3 py-2 rounded-pill">
                                        {{ $categoryData['Online Course']['count'] ?? 0 }} courses
                                    </span>
                                </div>
                                <h4 class="card-title text-white fw-bold"
                                    style="font-size: 28px; line-height: 32px; padding-top:25px;">Online</h4>
                                <p class="text-white mb-3 small">Virtual Learning & E-Learning</p>
                                <div class="d-flex align-items-center text-white small fw-semibold">
                                    Browse courses
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="white" class="ms-2">
                                        <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- View All Button -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg px-5 rounded-pill">
                        View All Courses <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <style>
            .category1 .card:hover {
                transform: translateY(-8px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            }

            .category1 .card:hover .fa-arrow-right {
                transform: translateX(4px);
            }
        </style>
    </div>

    <!--===== About Section    S T A R T =====-->
    <!--<div class="about2 section-padding fix">
       
        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6">
                    <div class="about2-thumb-wrapper">
                        <div class="thumb1">
                            <img src="assets/images/about/about2_1.png" alt="img">
                        </div>
                        <div class="thumb2">
                            <img src="assets/images/about/about2_2.png" alt="img">
                        </div>

                       
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about2-content">
                       
                        <div class="section-top2">
                            <div class="section-top2__subtitle text-start">
                                About The Company
                            </div>
                            <div class="section-top2__title text-start">Albert &amp; Wand Consultancy &amp; Procurement
                                Services</div>
                            <p class="section-top2__text">Albert &amp; Wand has established itself as a shining example
                                of proficiency and originality within the ever-changing realm of the training industry.
                                Since our establishment in 2012, we have emerged as a pioneering force, transforming the
                                approach of organizations to learning and development.</p>

                            <p class="section-top2__text">Albert &amp; Wand Limited has been creating expert training
                                solutions for public sector organizations, private companies and individuals for more
                                than 10 years.</p>
                        </div>
                        
                        
                        <div class="about2-content__btn-wrapper">
                            <a class='theme-btn style1' href="{{ route('about') }}">About Us<i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->

    <!--===== Category Banner Section  S T A R T =====-->
    <div class="category1-banner-item__wrapper fix" style="margin-bottom: 30px; padding-top:100px;">
        <div class="container">
            <div class="row gy-5">
                <div class="col-xl-6">
                    <div class="category1-banner-item bg-theme-yellow">
                        <div class="category1-banner-item__shape1"><img
                                src="assets/images/categories/category-musk-thumb-shape1_1.png" alt="shape"></div>
                        <!--<div class="category1-banner-item__shape2"><img
                                src="assets/images/categories/category-card-shape1_1.png" alt="shape"></div>
                        <div class="category1-banner-item__shape3"><img
                                src="assets/images/categories/category-card-shape1_2.png" alt="shape"></div>-->
                        <div class="category1-banner-item__thumb"
                            data-mask-src="assets/images/categories/category-musk-thumb1_1.png">
                            <img src="assets/images/categories/category-thumb1_1.jpg" alt="thumb">
                        </div>
                        <div class="category1-banner-item-content">
                            <div class="category1-banner-item-content__subtitle">
                                <div class="category1-banner-item-content__subtitle-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                        viewBox="0 0 26 26" fill="none">
                                        <g clip-path="url(#clip0_20444_169)">
                                            <path
                                                d="M13.0199 5.604C9.33997 5.604 6.3335 8.61048 6.3335 12.2904C6.3335 14.2145 7.17531 16.0665 8.59437 17.3172C9.65264 18.3755 9.55644 20.6364 9.53239 20.6604C9.53239 20.7807 9.55644 20.8769 9.65265 20.9731C9.7248 21.0453 9.84506 21.0934 9.94127 21.0934H16.0745C16.1947 21.0934 16.2909 21.0453 16.3631 20.9731C16.4353 20.901 16.4834 20.7807 16.4834 20.6604C16.4834 20.6364 16.3631 18.3755 17.4214 17.3172L17.4935 17.2451C18.8885 15.9703 19.7063 14.1664 19.7063 12.2904C19.7063 8.61048 16.6998 5.604 13.0199 5.604ZM16.8682 16.6919C16.8441 16.7159 16.796 16.764 16.796 16.7881C15.858 17.7983 15.6896 19.4578 15.6656 20.2516H10.3501C10.3261 19.4578 10.1577 17.7261 9.14756 16.6919C7.87281 15.5855 7.12721 13.974 7.12721 12.2664C7.12721 9.01936 9.74885 6.39771 12.9958 6.39771C16.2428 6.39771 18.8645 9.01936 18.8645 12.2664C18.8645 13.974 18.1429 15.5855 16.8682 16.6919Z"
                                                fill="white" />
                                            <path
                                                d="M12.9957 7.31175C12.7793 7.31175 12.5869 7.50416 12.5869 7.72063C12.5869 7.9371 12.7793 8.12951 12.9957 8.12951C15.425 8.12951 17.3732 10.1018 17.3732 12.5069C17.3732 12.7234 17.5656 12.9158 17.782 12.9158C17.9985 12.9158 18.1909 12.7234 18.1909 12.5069C18.215 9.64477 15.882 7.31175 12.9957 7.31175ZM15.6655 21.5504H10.326C9.7728 21.5504 9.31581 22.0074 9.31581 22.5606C9.31581 23.1138 9.7728 23.5708 10.326 23.5708H15.6414C16.2187 23.5467 16.6757 23.1138 16.6757 22.5606C16.6757 22.0074 16.2187 21.5504 15.6655 21.5504ZM15.6655 22.729H10.326C10.2298 22.729 10.1336 22.6568 10.1336 22.5365C10.1336 22.4163 10.2057 22.3441 10.326 22.3441H15.6414C15.7376 22.3441 15.8339 22.4163 15.8339 22.5365C15.8339 22.6568 15.7617 22.729 15.6655 22.729ZM14.8718 23.9796H11.1197C10.5665 23.9796 10.1095 24.4366 10.1095 24.9898C10.1095 25.543 10.5665 26 11.1197 26H14.8718C15.425 26 15.882 25.543 15.882 24.9898C15.882 24.4126 15.425 23.9796 14.8718 23.9796ZM14.8718 25.1582H11.1197C11.0235 25.1582 10.9273 25.086 10.9273 24.9658C10.9273 24.8455 10.9994 24.7734 11.1197 24.7734H14.8718C14.968 24.7734 15.0642 24.8455 15.0642 24.9658C15.0642 25.086 14.968 25.1582 14.8718 25.1582ZM12.9957 3.60777C13.2363 3.60777 13.4046 3.41536 13.4046 3.19889V0.408881C13.4046 0.192414 13.2122 0 12.9957 0C12.7793 0 12.5869 0.192414 12.5869 0.408881V3.19889C12.5869 3.41536 12.7793 3.60777 12.9957 3.60777ZM19.8024 2.06846C19.61 1.92414 19.3695 1.9963 19.2492 2.16466L17.7099 4.47364C17.5656 4.66605 17.6137 4.93062 17.8061 5.05088C17.8783 5.09898 17.9504 5.12303 18.0226 5.12303C18.1669 5.12303 18.2871 5.05088 18.3593 4.93062L19.8986 2.62165C20.0429 2.45328 19.9948 2.18871 19.8024 2.06846ZM8.11322 5.02683C8.18538 5.02683 8.25753 5.00278 8.32969 4.95467C8.5221 4.83441 8.57021 4.56984 8.44995 4.37743L6.95874 2.0444C6.83848 1.85199 6.57391 1.80389 6.38149 1.92414C6.18908 2.0444 6.14097 2.30897 6.26123 2.50139L7.75245 4.83441C7.84865 4.97872 7.96891 5.02683 8.11322 5.02683ZM5.20295 7.57632L2.77372 6.25347C2.58131 6.15726 2.31674 6.22942 2.22053 6.42183C2.10027 6.61425 2.17243 6.87882 2.38889 6.97502L4.81813 8.29787C4.89028 8.32192 4.93838 8.34598 5.01054 8.34598C5.15485 8.34598 5.29916 8.27382 5.37132 8.12951C5.46752 7.9371 5.39537 7.67253 5.20295 7.57632ZM23.795 6.42183C23.6988 6.22942 23.4342 6.15726 23.2418 6.25347L20.7885 7.57632C20.5961 7.67253 20.524 7.9371 20.6202 8.12951C20.6923 8.27382 20.8366 8.34598 20.9809 8.34598C21.0531 8.34598 21.1252 8.32192 21.1734 8.29787L23.6266 6.97502C23.8191 6.87882 23.8912 6.61425 23.795 6.42183Z"
                                                fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_20444_169">
                                                <rect width="26" height="26" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                                <div class="category1-banner-item-content__subtitle-text">Learning & Development</div>
                            </div>
                            <div class="category1-banner-item-content__title">Bespoke Training & Coaching Solutions
                            </div>
                            <p class="category1-banner-item-content__desc">Expert-led workshops, team coaching,
                                webinars, and one-to-one sessions tailored to your organisation's goals. We blend
                                interactive learning, case studies, simulations, and practical exercises to ensure
                                measurable impact.</p>
                            <a class='theme-btn style1' href='{{ route('courses.index') }}'>Explore Training
                                Programmes
                                <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="category1-banner-item bg-theme">
                        <div class="category1-banner-item__shape1"><img
                                src="assets/images/categories/category-musk-thumb-shape1_1.png" alt="shape"></div>
                        <!--<div class="category1-banner-item__shape2"><img
                                src="assets/images/categories/category-card-shape1_1.png" alt="shape"></div>
                        <div class="category1-banner-item__shape3"><img
                                src="assets/images/categories/category-card-shape1_4.png" alt="shape"></div>
                        <div class="category1-banner-item__shape4"><img
                                src="assets/images/categories/category-card-shape1_3.png" alt="shape"></div>-->
                        <div class="category1-banner-item__thumb"
                            data-mask-src="assets/images/categories/category-musk-thumb1_2.png">
                            <img src="assets/images/categories/category-thumb1_2.jpg" alt="thumb">
                        </div>
                        <div class="category1-banner-item-content">
                            <div class="category1-banner-item-content__subtitle">
                                <div class="category1-banner-item-content__subtitle-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                        viewBox="0 0 26 26" fill="none">
                                        <g clip-path="url(#clip0_20444_170)">
                                            <path
                                                d="M13.0199 5.604C9.33997 5.604 6.3335 8.61048 6.3335 12.2904C6.3335 14.2145 7.17531 16.0665 8.59437 17.3172C9.65264 18.3755 9.55644 20.6364 9.53239 20.6604C9.53239 20.7807 9.55644 20.8769 9.65265 20.9731C9.7248 21.0453 9.84506 21.0934 9.94127 21.0934H16.0745C16.1947 21.0934 16.2909 21.0453 16.3631 20.9731C16.4353 20.901 16.4834 20.7807 16.4834 20.6604C16.4834 20.6364 16.3631 18.3755 17.4214 17.3172L17.4935 17.2451C18.8885 15.9703 19.7063 14.1664 19.7063 12.2904C19.7063 8.61048 16.6998 5.604 13.0199 5.604ZM16.8682 16.6919C16.8441 16.7159 16.796 16.764 16.796 16.7881C15.858 17.7983 15.6896 19.4578 15.6656 20.2516H10.3501C10.3261 19.4578 10.1577 17.7261 9.14756 16.6919C7.87281 15.5855 7.12721 13.974 7.12721 12.2664C7.12721 9.01936 9.74885 6.39771 12.9958 6.39771C16.2428 6.39771 18.8645 9.01936 18.8645 12.2664C18.8645 13.974 18.1429 15.5855 16.8682 16.6919Z"
                                                fill="white" />
                                            <path
                                                d="M12.9957 7.31175C12.7793 7.31175 12.5869 7.50416 12.5869 7.72063C12.5869 7.9371 12.7793 8.12951 12.9957 8.12951C15.425 8.12951 17.3732 10.1018 17.3732 12.5069C17.3732 12.7234 17.5656 12.9158 17.782 12.9158C17.9985 12.9158 18.1909 12.7234 18.1909 12.5069C18.215 9.64477 15.882 7.31175 12.9957 7.31175ZM15.6655 21.5504H10.326C9.7728 21.5504 9.31581 22.0074 9.31581 22.5606C9.31581 23.1138 9.7728 23.5708 10.326 23.5708H15.6414C16.2187 23.5467 16.6757 23.1138 16.6757 22.5606C16.6757 22.0074 16.2187 21.5504 15.6655 21.5504ZM15.6655 22.729H10.326C10.2298 22.729 10.1336 22.6568 10.1336 22.5365C10.1336 22.4163 10.2057 22.3441 10.326 22.3441H15.6414C15.7376 22.3441 15.8339 22.4163 15.8339 22.5365C15.8339 22.6568 15.7617 22.729 15.6655 22.729ZM14.8718 23.9796H11.1197C10.5665 23.9796 10.1095 24.4366 10.1095 24.9898C10.1095 25.543 10.5665 26 11.1197 26H14.8718C15.425 26 15.882 25.543 15.882 24.9898C15.882 24.4126 15.425 23.9796 14.8718 23.9796ZM14.8718 25.1582H11.1197C11.0235 25.1582 10.9273 25.086 10.9273 24.9658C10.9273 24.8455 10.9994 24.7734 11.1197 24.7734H14.8718C14.968 24.7734 15.0642 24.8455 15.0642 24.9658C15.0642 25.086 14.968 25.1582 14.8718 25.1582ZM12.9957 3.60777C13.2363 3.60777 13.4046 3.41536 13.4046 3.19889V0.408881C13.4046 0.192414 13.2122 0 12.9957 0C12.7793 0 12.5869 0.192414 12.5869 0.408881V3.19889C12.5869 3.41536 12.7793 3.60777 12.9957 3.60777ZM19.8024 2.06846C19.61 1.92414 19.3695 1.9963 19.2492 2.16466L17.7099 4.47364C17.5656 4.66605 17.6137 4.93062 17.8061 5.05088C17.8783 5.09898 17.9504 5.12303 18.0226 5.12303C18.1669 5.12303 18.2871 5.05088 18.3593 4.93062L19.8986 2.62165C20.0429 2.45328 19.9948 2.18871 19.8024 2.06846ZM8.11322 5.02683C8.18538 5.02683 8.25753 5.00278 8.32969 4.95467C8.5221 4.83441 8.57021 4.56984 8.44995 4.37743L6.95874 2.0444C6.83848 1.85199 6.57391 1.80389 6.38149 1.92414C6.18908 2.0444 6.14097 2.30897 6.26123 2.50139L7.75245 4.83441C7.84865 4.97872 7.96891 5.02683 8.11322 5.02683ZM5.20295 7.57632L2.77372 6.25347C2.58131 6.15726 2.31674 6.22942 2.22053 6.42183C2.10027 6.61425 2.17243 6.87882 2.38889 6.97502L4.81813 8.29787C4.89028 8.32192 4.93838 8.34598 5.01054 8.34598C5.15485 8.34598 5.29916 8.27382 5.37132 8.12951C5.46752 7.9371 5.39537 7.67253 5.20295 7.57632ZM23.795 6.42183C23.6988 6.22942 23.4342 6.15726 23.2418 6.25347L20.7885 7.57632C20.5961 7.67253 20.524 7.9371 20.6202 8.12951C20.6923 8.27382 20.8366 8.34598 20.9809 8.34598C21.0531 8.34598 21.1252 8.32192 21.1734 8.29787L23.6266 6.97502C23.8191 6.87882 23.8912 6.61425 23.795 6.42183Z"
                                                fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_20444_170">
                                                <rect width="26" height="26" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                                <div class="category1-banner-item-content__subtitle-text">Procurement Services</div>
                            </div>
                            <div class="category1-banner-item-content__title">Reliable Procurement & Supply Solutions
                            </div>
                            <p class="category1-banner-item-content__desc">Strategic sourcing, vendor verification,
                                supply coordination, and delivery management tailored to organisational needs. We ensure
                                quality, compliance, transparency, and cost-effective execution.</p>
                            <a class='theme-btn style1'
                                href='{{ route('services.show', 'procurement-services') }}'>View Procurement
                                Services
                                <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== Testimonial Section    S T A R T =====-->
    <section class="testimonial2 style3 section-padding fix">
        <div class="container">
            <div class="row gy-5 d-flex justify-content-center align-items-center">
                <div class="col-xl-6 text-center">
                    <div class="section-top2">
                        <div class="section-top2__subtitle">
                            Testimonials
                        </div>
                        <div class="section-top2__title">What Our <span>Clients</span> Says</div>
                    </div>
                </div>
            </div>
            <div class="row gy-5">
                <div class="col-xl-4 col-md-8">
                    <div class="testimonial2-card1">
                        <p class="testimonial2-card1__title"><span><i class="fa-solid fa-star-sharp"></i></span>Client
                            Reviews</p>

                        <p class="testimonial2-card1__text">Trusted by organizations across sectors for impactful
                            learning outcomes.</p>

                        <div class="swiper-arrow">
                            <div class="swiper-nav swiper-next" tabindex="0" role="button"
                                aria-label="Next slide"><i class="fa-regular fa-arrow-left"></i>
                            </div>
                            <div class="swiper-nav swiper-prev" tabindex="0" role="button"
                                aria-label="Previous slide">
                                <i class="fa-regular fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="swiper testimonial2-slider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-header">
                                        <div class="testimonial2-card-header__quote">
                                            <img src="assets/images/icon/quote-lg.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            We appreciate the role of Albert &Wand has played in enhancing the skills of
                                            our workforce. Their
                                            Training programs have contributed to the overall development and efficiency
                                            of our government
                                            services.
                                        </p>
                                        <div class="fancy-box1">

                                            <div class="fancy-box1__item">
                                                <h6>Lagos State Government, Nigeria</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-header">
                                        <div class="testimonial2-card-header__quote">
                                            <img src="assets/images/icon/quote-lg.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            Albert &amp; Wand has been a trusted partner in
                                            providing training solutions that align with our government’s vision. Their
                                            commitment to
                                            equality has made a significant impact on the
                                            skills and capabilities of workforce.
                                        </p>
                                        <div class="fancy-box1">

                                            <div class="fancy-box1__item">
                                                <h6>Osun State Government, Nigeria</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-header">
                                        <div class="testimonial2-card-header__quote">
                                            <img src="assets/images/icon/quote-lg.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            We have been working with Albert & Wand for
                                            several years, and their commitment to excellence is unparalleled. Their
                                            training programs have been
                                            instrumental in fostering a culture of continuous
                                            learning within our organization.
                                        </p>
                                        <div class="fancy-box1">

                                            <div class="fancy-box1__item">
                                                <h6>Nahco Aviance</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-header">
                                        <div class="testimonial2-card-header__quote">
                                            <img src="assets/images/icon/quote-lg.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            Albert & Wand has played a pivotal role in
                                            enhancing the skills and knowledge of our team. Their customized training
                                            programs have
                                            significantly contributed to our business success.
                                        </p>
                                        <div class="fancy-box1">

                                            <div class="fancy-box1__item">
                                                <h6>Sifax Group</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!--<div class="testimonial2__shape1">
                <img src="assets/images/testimonial/testimonial-shape2_1.png" alt="shape">
            </div>
            <div class="testimonial2__shape2">
                <img src="assets/images/testimonial/testimonial-shape2_2.png" alt="shape">
            </div>-->
        </div>
    </section>
    <style>
        .testimonial2 .row.gy-5 {
            align-items: stretch;
        }

        .testimonial2 .testimonial2-card1 {
            height: 100%;
            /** min-height: 360px;*/
            padding: 22px 32px;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 18px;
            background: linear-gradient(180deg, #23262f 0%, #1c1f27 100%);
            box-shadow: 0 18px 36px rgba(14, 16, 22, 0.16);
        }

        .testimonial2 .testimonial2-card1__title {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: clamp(1.4rem, 1.2vw, 1.9rem);
            line-height: 1.25;
            font-weight: 700;
        }

        .testimonial2 .testimonial2-card1__title span {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(252, 215, 23, 0.16);
            color: #fcd717;
            font-size: 15px;
        }

        .testimonial2 .testimonial2-card1__text {
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            line-height: 1.75;
            text-align: center;
        }

        .testimonial2 .testimonial2-card1 .swiper-arrow {
            margin-top: 0px;
            margin-bottom: 0px;
            gap: 10px;
        }

        .testimonial2 .testimonial2-card1 .swiper-arrow .swiper-nav {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.03);
            color: #fff;
            transition: all 0.25s ease;
        }

        .testimonial2 .testimonial2-card1 .swiper-arrow .swiper-nav:hover {
            background: #fcd717;
            border-color: #fcd717;
            color: #171717;
        }

        @media (max-width: 991px) {
            .aw-about-story p {
                max-width: 100%;
            }

            .testimonial2 .testimonial2-card1 {
                min-height: auto;
                padding: 30px 24px;
            }

            .testimonial2 .testimonial2-card1__text {
                max-width: 100%;
            }
        }
    </style>

    @if ($reminderCourses->isNotEmpty())
        <div class="course-reminder-modal" id="courseReminderModal" aria-hidden="true">
            <div class="course-reminder-modal__backdrop" data-reminder-close></div>
            <div class="course-reminder-modal__dialog" role="dialog" aria-modal="true"
                aria-labelledby="courseReminderTitle">
                <button type="button" class="course-reminder-modal__close" aria-label="Close reminder"
                    data-reminder-close>
                    &times;
                </button>

                <div class="course-reminder-modal__header">
                    <!--<div class="course-reminder-modal__eyebrow">Calendar Courses Reminder</div>-->
                    <h3 class="course-reminder-modal__title" id="courseReminderTitle">Upcoming courses you should not
                        miss</h3>
                    <!--<p class="course-reminder-modal__text">
                        These reminders appear from 6 weeks before each course date and stop automatically 24 hours
                        before the course begins.
                    </p>-->
                </div>

                <div class="course-reminder-modal__body">
                    <div class="course-reminder-list" id="courseReminderList">
                        @foreach ($reminderCourses as $index => $course)
                            <article class="course-reminder-card" data-course-reminder-card
                                data-course-date="{{ $course['date_iso'] }}">
                                <div class="course-reminder-card__top">
                                    <div>
                                        <h4 class="course-reminder-card__title">{{ $course['title'] }}</h4>
                                        <div class="course-reminder-card__meta">
                                            <span><i class="fa-regular fa-calendar-days me-1"></i>Date:
                                                {{ $course['start_date_label'] ?? $course['date_label'] }}
                                                @if (
                                                    $course['start_date_label'] &&
                                                        $course['end_date_label'] &&
                                                        $course['start_date_label'] !== $course['end_date_label']
                                                )
                                                    - {{ $course['end_date_label'] }}
                                                @endif
                                            </span>
                                            @if (!empty($course['venue']))
                                                <span><i
                                                        class="fa-solid fa-location-dot me-1"></i>{{ $course['venue'] }}</span>
                                            @endif
                                            @if (!empty($course['duration']))
                                                <span><i
                                                        class="fa-regular fa-clock me-1"></i>{{ $course['duration'] }}</span>
                                            @endif
                                            @if (!empty($course['price_formatted']))
                                                <span><i
                                                        class="fa-solid fa-naira-sign me-1"></i>{{ $course['price_formatted'] }}</span>
                                            @endif
                                        </div>

                                        <!-- Full Course Description -->
                                        @if (!empty($course['description']))
                                            <div class="course-reminder-card__full-description">
                                                {{-- <h5 class="course-reminder-card__section-title">Course Overview</h5> --}}
                                                <p class="course-reminder-card__description">
                                                    {{ $course['description'] }}</p>
                                            </div>
                                        @endif

                                        <!-- Course Objectives -->
                                        @if (!empty($course['objectives']))
                                            <div class="course-reminder-card__objectives">
                                                <h5 class="course-reminder-card__section-title">Learning Objectives
                                                </h5>
                                                <p class="course-reminder-card__objectives-text">
                                                    {{ $course['objectives'] }}</p>
                                            </div>
                                        @endif

                                        <!-- Who Should Attend -->
                                        @if (!empty($course['who_should_attend']))
                                            <div class="course-reminder-card__audience">
                                                <h5 class="course-reminder-card__section-title">Who Should Attend</h5>
                                                <p class="course-reminder-card__audience-text">
                                                    {{ $course['who_should_attend'] }}</p>
                                            </div>
                                        @endif

                                        <!-- Prerequisites -->
                                        @if (!empty($course['prerequisites']))
                                            <div class="course-reminder-card__prerequisites">
                                                <h5 class="course-reminder-card__section-title">Prerequisites</h5>
                                                <p class="course-reminder-card__prerequisites-text">
                                                    {{ $course['prerequisites'] }}</p>
                                            </div>
                                        @endif

                                        <!-- Methodology -->
                                        @if (!empty($course['methodology']))
                                            <div class="course-reminder-card__methodology">
                                                <h5 class="course-reminder-card__section-title">Training Methodology
                                                </h5>
                                                <p class="course-reminder-card__methodology-text">
                                                    {{ $course['methodology'] }}</p>
                                            </div>
                                        @endif

                                        @if ($course['international_certificate'])
                                            <p class="course-reminder-card__international-certificate">
                                                <i class="fa-solid fa-certificate me-2"></i>International
                                                Recognised
                                                Certificate
                                            </p>
                                        @endif
                                    </div>
                                    <div class="course-reminder-card__badge" data-course-status>
                                        Reminder active
                                    </div>
                                </div>

                                <div class="course-reminder-card__countdown">
                                    <div class="course-reminder-card__time">
                                        <strong class="digital-font" data-countdown-days>00</strong>
                                        <span>Days</span>
                                    </div>
                                    <div class="course-reminder-card__time">
                                        <strong class="digital-font" data-countdown-hours>00</strong>
                                        <span>Hours</span>
                                    </div>
                                    <div class="course-reminder-card__time">
                                        <strong class="digital-font" data-countdown-minutes>00</strong>
                                        <span>Minutes</span>
                                    </div>
                                    <div class="course-reminder-card__time">
                                        <strong class="digital-font" data-countdown-seconds>00</strong>
                                        <span>Seconds</span>
                                    </div>
                                </div>

                                <div class="course-reminder-card__footer">
                                    <div class="course-reminder-card__actions">
                                        @if ($course['category'] === 'Online Courses')
                                            <button type="button" class="course-list-btn course-list-btn--enroll"
                                                wire:click="enrollInCourse({{ $course['id'] }})"
                                                wire:loading.attr="disabled" wire:target="enrollInCourse">
                                                <span wire:loading.remove wire:target="enrollInCourse">
                                                    <i class="fa-solid fa-user-graduate"></i>
                                                    Enroll
                                                </span>
                                                <span wire:loading wire:target="enrollInCourse">
                                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                                    Processing...
                                                </span>
                                            </button>
                                        @endif

                                        @if ($course['category'] === 'Bespoke Courses')
                                            <a href="tel:+2348068419080"
                                                class="course-list-btn course-list-btn--secondary">
                                                <i class="fa-solid fa-phone-volume"></i>
                                                Give us a Call
                                            </a>
                                        @endif

                                        @if ($course['category'] === 'Calendar Courses')
                                            <a href="{{ route('course.register', ['course' => $course['id']]) }}"
                                                class="course-list-btn course-list-btn--primary">
                                                <i class="fa-solid fa-user-plus"></i>
                                                Register
                                            </a>
                                        @endif

                                        <!--<a href="{{ $course['url'] }}"
                                            class="course-list-btn course-list-btn--secondary">
                                            View Details
                                        </a>-->
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('courseReminderModal');

                if (!modal) {
                    return;
                }

                const courseData = @js($reminderCourses);
                const cards = Array.from(modal.querySelectorAll('[data-course-reminder-card]'));
                const closeTriggers = modal.querySelectorAll('[data-reminder-close]');
                const sessionKey = 'aw_course_reminder_seen';
                const inactivityDelay = 10 * 60 * 1000;
                let inactivityTimer = null;
                let countdownTimer = null;

                const pad = (value) => String(value).padStart(2, '0');

                const hideModal = () => {
                    modal.classList.remove('is-visible');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                };

                const showModal = () => {
                    if (!cards.length) {
                        return;
                    }

                    modal.classList.add('is-visible');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                };

                const getActiveCourses = () => {
                    const now = new Date();

                    return courseData.filter((course) => {
                        const courseDate = new Date(course.date_iso);
                        const displayStart = new Date(courseDate.getTime() - (6 * 7 * 24 * 60 * 60 * 1000));
                        const expiry = new Date(courseDate.getTime() - (24 * 60 * 60 * 1000));

                        return now >= displayStart && now < expiry;
                    });
                };

                const syncCards = () => {
                    const activeCourseDates = new Set(getActiveCourses().map((course) => course.date_iso));
                    let visibleCards = 0;

                    cards.forEach((card) => {
                        const courseDate = card.dataset.courseDate;
                        const isActive = activeCourseDates.has(courseDate);
                        card.style.display = isActive ? '' : 'none';

                        if (isActive) {
                            visibleCards += 1;
                        }
                    });

                    if (!visibleCards) {
                        hideModal();
                    }

                    return visibleCards > 0;
                };

                const updateCountdowns = () => {
                    const now = new Date();

                    cards.forEach((card) => {
                        if (card.style.display === 'none') {
                            return;
                        }

                        const courseDate = new Date(card.dataset.courseDate);
                        const expiry = new Date(courseDate.getTime() - (24 * 60 * 60 * 1000));
                        const diff = expiry.getTime() - now.getTime();
                        const status = card.querySelector('[data-course-status]');

                        if (diff <= 0) {
                            card.style.display = 'none';
                            if (status) {
                                status.textContent = 'Reminder expired';
                            }
                            return;
                        }

                        const totalSeconds = Math.floor(diff / 1000);
                        const days = Math.floor(totalSeconds / 86400);
                        const hours = Math.floor((totalSeconds % 86400) / 3600);
                        const minutes = Math.floor((totalSeconds % 3600) / 60);
                        const seconds = totalSeconds % 60;

                        card.querySelector('[data-countdown-days]').textContent = pad(days);
                        card.querySelector('[data-countdown-hours]').textContent = pad(hours);
                        card.querySelector('[data-countdown-minutes]').textContent = pad(minutes);
                        card.querySelector('[data-countdown-seconds]').textContent = pad(seconds);

                        if (status) {
                            status.textContent = days > 0 ? `${days} day${days === 1 ? '' : 's'} left` :
                                'Less than 24 hours left';
                        }
                    });

                    syncCards();
                };

                const restartInactivityTimer = () => {
                    window.clearTimeout(inactivityTimer);

                    inactivityTimer = window.setTimeout(() => {
                        if (syncCards()) {
                            showModal();
                        }
                    }, inactivityDelay);
                };

                closeTriggers.forEach((trigger) => {
                    trigger.addEventListener('click', hideModal);
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        hideModal();
                    }
                });

                ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach((eventName) => {
                    document.addEventListener(eventName, restartInactivityTimer, {
                        passive: true
                    });
                });

                if (syncCards()) {
                    updateCountdowns();
                    countdownTimer = window.setInterval(updateCountdowns, 1000);

                    if (!window.sessionStorage.getItem(sessionKey)) {
                        showModal();
                        window.sessionStorage.setItem(sessionKey, '1');
                    }

                    restartInactivityTimer();
                }
            });
        </script>
    @endif
</div>
