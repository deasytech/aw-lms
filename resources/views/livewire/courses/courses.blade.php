<div>
    <style>
        /* Course List View Styles */
        .course-list-item {
            display: flex;
            flex-direction: row;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-height: 160px;
            /* equal height */
        }

        .course-list-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }

        .course-list-item__thumb {
            flex-shrink: 0;
            width: 200px;
            min-height: 160px;
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            padding: 16px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .course-list-item__content {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 16px;
        }

        .course-list-item__subject {
            font-size: 0.85rem;
            color: #868686;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .course-list-item__details {
            display: flex;
            flex-direction: column;
            /**gap: 8px;*/
            gap: 3px;
            margin-bottom: 10px;
        }

        .course-list-item__detail {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #4F536C;
            border-bottom: 1px dashed var(--border-color1);
        }

        .course-list-item__detail strong {
            color: #1a1a2e;
            font-weight: 500;
            width: 50%;
        }

        .course-list-item__rating {
            color: #ffbb10;
        }

        .course-list-item__learning-option {
            display: inline-block;
            padding: 0px 10px;
            background: rgba(255, 187, 16, 0.15);
            color: #525155;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 500;
            margin-right: 6px;
            margin-bottom: 4px;
        }

        .course-list-item__learning-options {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 4px;
            margin-bottom: 10px;
        }

        .course-list-item__actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
            align-items: center;
            justify-content: space-between;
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

        /* Responsive */
        @media (max-width: 768px) {
            .course-list-item {
                flex-direction: column;
            }

            .course-list-item__thumb {
                width: 100%;
                min-height: 150px;
            }

            .course-list-item__details {
                grid-template-columns: 1fr 1fr;
            }

            .course-list-item__actions {
                flex-direction: column;
            }

            .course-list-btn {
                width: 100%;
            }
        }

        /* Sidebar and other styles */
        .sidebar-enrollment-card {
            background: #ffbb10;
            border-radius: 12px;
            padding: 25px;
            color: #525155;
            text-align: center;
            border: 0px solid #525155;
        }

        .course-categories-list ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .course-categories-list li {
            margin-bottom: 12px;
        }

        .category-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .category-item:hover {
            background: #EEF2FF;
            transform: translateX(5px);
        }

        .course-categories-list .text-primary {
            color: #4F46E5 !important;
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
            font-size: 32px;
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
    </style>

    @if (session('enrollment_success'))
        <div class="aw-modal-overlay" wire:click="$set('showUnderDevelopmentModal', false)">
            <div class="aw-modal-card" wire:click.stop>
                <div class="aw-modal-icon">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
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

    <!-- Breadcrumb Section -->
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Learning</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>Learning</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="course-filter-bar">
        <div class="container">
            @if (session()->has('success'))
                <div class="alert alert-success mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger mb-3">
                    {{ session('error') }}
                </div>
            @endif

            @if (session()->has('info'))
                <div class="alert alert-info mb-3">
                    {{ session('info') }}
                </div>
            @endif

            <div class="filter-bar-inner">
                <div class="search-box-wrapper">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" wire:model.live.debounce.300ms="search" class="search-input"
                            placeholder="Search courses by name, category, or instructor...">
                        @if ($search)
                            <button class="clear-search" wire:click="$set('search', '')" title="Clear search">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="filter-controls-wrapper">
                    <div class="filter-group">
                        <label class="filter-label">Sort by:</label>
                        <div class="custom-select-wrapper">
                            <select wire:model.live="sortBy" class="custom-select">
                                <option value="alphabetical">Alphabetical (A-Z)</option>
                                <option value="latest">Latest</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="rating">Highest Rated</option>
                                <option value="popular">Most Popular</option>
                            </select>
                            <i class="fa-solid fa-chevron-down select-arrow"></i>
                        </div>
                    </div>
                    <button wire:click="resetFilters" class="btn-reset" title="Reset all filters">
                        <i class="fa-solid fa-rotate-right"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>
            @if (
                $search ||
                    $selectedCategory ||
                    $selectedDeliveryType ||
                    $selectedSubCategory ||
                    $selectedLanguage ||
                    $selectedLevel ||
                    $priceMin ||
                    $priceMax)
                <div class="active-filters">
                    <span class="active-filters-label">Active filters:</span>
                    @if ($search)
                        <span class="filter-tag">Search: "{{ $search }}"</span>
                    @endif
                    @if ($selectedCategory)
                        <span class="filter-tag">Category: {{ $selectedCategory }}</span>
                    @endif
                    @if ($selectedDeliveryType)
                        <span class="filter-tag">Delivery Type: {{ $selectedDeliveryType }}</span>
                    @endif
                    @if ($selectedSubCategory)
                        <span class="filter-tag">Subject Area: {{ $selectedSubCategory }}</span>
                    @endif
                    @if ($selectedLanguage)
                        <span class="filter-tag">Language: {{ $selectedLanguage }}</span>
                    @endif
                    @if ($selectedLevel)
                        <span class="filter-tag">Level: {{ $selectedLevel }}</span>
                    @endif
                    @if ($priceMin || $priceMax)
                        <span class="filter-tag">Price: {{ $priceMin ?: '0' }} - {{ $priceMax ?: '∞' }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!--===== Courses Section START =====-->
    <div class="course4 page-style section-padding fix">
        <div class="container">
            <div class="row">
                <!-- Sidebar Cards -->
                <div class="col-xl-3 col-lg-4">
                    <div class="main-sidebar">
                        <!-- Filter by Category -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title">
                                <h3><i class="fa-solid fa-layer-group me-2"></i> Filter by Category</h3>
                            </div>
                            <div class="sidebar-widget-list">
                                <ul>
                                    <li>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" value=""
                                                id="category-all" name="category"
                                                wire:model.live="selectedCategory">
                                            <label class="form-check-label" for="category-all">
                                                All
                                            </label>
                                        </div>
                                    </li>
                                    @foreach ($categories as $category)
                                        <li>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                    value="{{ $category }}" id="category-{{ $loop->index }}"
                                                    name="category" wire:model.live="selectedCategory">
                                                <label class="form-check-label" for="category-{{ $loop->index }}">
                                                    {{ $category }}
                                                </label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Filter by Delivery Type -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title">
                                <h3><i class="fa-solid fa-sliders me-2"></i> Filter by Delivery Type</h3>
                            </div>
                            <div class="sidebar-widget-list">
                                <ul>
                                    <li>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" value=""
                                                id="delivery-type-all" name="delivery_type"
                                                wire:model.live="selectedDeliveryType">
                                            <label class="form-check-label" for="delivery-type-all">
                                                All
                                            </label>
                                        </div>
                                    </li>
                                    @foreach (\App\Livewire\Courses\Courses::DELIVERY_TYPE_OPTIONS as $deliveryType)
                                        <li>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                    value="{{ $deliveryType }}" id="delivery-type-{{ $loop->index }}"
                                                    name="delivery_type" wire:model.live="selectedDeliveryType">
                                                <label class="form-check-label"
                                                    for="delivery-type-{{ $loop->index }}">
                                                    {{ $deliveryType }}
                                                </label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Filter by Subject Area -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title">
                                <h3><i class="fa-solid fa-bookmark me-2"></i> Filter by Subject Area</h3>
                            </div>
                            <div class="sidebar-widget-list">
                                <ul>
                                    <li>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" value=""
                                                id="sub-category-all" name="sub_category"
                                                wire:model.live="selectedSubCategory">
                                            <label class="form-check-label" for="sub-category-all">
                                                All
                                            </label>
                                        </div>
                                    </li>
                                    @foreach ($subCategories as $subCategory)
                                        <li>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                    value="{{ $subCategory }}"
                                                    id="sub-category-{{ $loop->index }}"
                                                    name="sub_category" wire:model.live="selectedSubCategory">
                                                <label class="form-check-label"
                                                    for="sub-category-{{ $loop->index }}">
                                                    {{ $subCategory }}
                                                </label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">
                    <div class="course4-wrapper">
                        <!-- Results Header -->
                        <div class="course4-top">
                            <p class="show-product-count text-heding fw-medium">
                                Showing {{ $courses->firstItem() }}-{{ $courses->lastItem() }} of
                                {{ $courses->total() }} Results
                                @if ($search)
                                    for "{{ $search }}"
                                @endif
                            </p>
                            <!--<div class="sort-item">
                                <div class="nav_select">
                                    <div class="dropdown">
                                        <button class="dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-filter"></i> Filters
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-right">
                                            <li><a class="dropdown-item" href="#"
                                                    wire:click.prevent="$set('sortBy', 'latest')">Latest</a></li>
                                            <li><a class="dropdown-item" href="#"
                                                    wire:click.prevent="$set('sortBy', 'price-low')">Price: Low to
                                                    High</a></li>
                                            <li><a class="dropdown-item" href="#"
                                                    wire:click.prevent="$set('sortBy', 'price-high')">Price: High to
                                                    Low</a></li>
                                            <li><a class="dropdown-item" href="#"
                                                    wire:click.prevent="$set('sortBy', 'rating')">Highest Rated</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"
                                                    wire:click.prevent="$set('sortBy', 'popular')">Most Popular</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <a href="{{ route('courses.index') }}"
                                        class="{{ request()->routeIs('courses.index') ? 'active' : '' }}">
                                        <i class="fa-regular fa-grid-2"></i>
                                    </a>
                                </div>
                            </div>-->
                        </div>

                        <!-- Loading State -->
                        <div wire:loading
                            wire:target="search,sortBy,selectedCategory,selectedDeliveryType,selectedSubCategory,selectedLanguage,selectedLevel,priceMin,priceMax,resetFilters,previousPage,nextPage,gotoPage"
                            class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <!-- Courses List -->
                        <div wire:loading.remove
                            wire:target="search,sortBy,selectedCategory,selectedDeliveryType,selectedSubCategory,selectedLanguage,selectedLevel,priceMin,priceMax,resetFilters,previousPage,nextPage,gotoPage">
                            @forelse($courses as $course)
                                <div class="course-list-item" style="cursor: pointer;"
                                    onclick="window.location.href='{{ route('courses.view', $course->slug) }}'">
                                    <div class="course-list-item__thumb">
                                        {{ $course->title }}
                                    </div>
                                    <div class="course-list-item__content">
                                        <div class="course-list-item__subject">
                                            {{ $course->category }}
                                            @if ($course->sub_category)
                                                <span class="text-muted mx-2">|</span>
                                                <span class="text-muted">{{ $course->sub_category }}</span>
                                            @endif
                                        </div>
                                        <div class="course-list-item__details">
                                            <div class="course-list-item__detail">
                                                <strong>Instructor:</strong>
                                                <span>{{ $course->instructor_name ?: 'AW Academy' }}</span>
                                            </div>
                                            <div class="course-list-item__detail">
                                                <strong>Rating:</strong>
                                                <span class="course-list-item__rating">
                                                    @php
                                                        $stars = $course->ratingStars;
                                                    @endphp
                                                    @for ($i = 0; $i < $stars['full']; $i++)
                                                        <i class="fa-solid fa-star"></i>
                                                    @endfor
                                                    @if ($stars['half'] > 0)
                                                        <i class="fa-regular fa-star-sharp-half-stroke"></i>
                                                    @endif
                                                    @for ($i = 0; $i < $stars['empty']; $i++)
                                                        <i class="fa-regular fa-star"></i>
                                                    @endfor
                                                </span>
                                            </div>
                                            {{-- @if ($course->category === 'Bespoke Courses' && $course->duration) --}}
                                            <div class="course-list-item__detail">
                                                <strong>Duration:</strong>
                                                <span>{{ $course->duration }}</span>
                                            </div>
                                            {{-- @endif --}}
                                            {{-- Commented out --}}
                                            {{-- <div class="course-list-item__detail">
                                                <strong>Date:</strong>
                                                <span>{{ $course->course_date ? $course->course_date->format('M d, Y') : 'TBC' }}</span>
                                            </div>
                                            <div class="course-list-item__detail">
                                                <strong>Venue:</strong>
                                                <span>{{ $course->venue ?: 'TBC' }}</span>
                                            </div>
                                            <div class="course-list-item__detail">
                                                <strong>Fee:</strong>
                                                <span>{{ $course->formatted_price }}</span>
                                            </div> --}}
                                            {{-- Commented out --}}
                                        </div>
                                        {{-- @if ($course->category === 'Bespoke Courses' && $course->learning_options_string !== 'Not specified') --}}
                                        <div class="course-list-item__learning-options">
                                            @php
                                                $options = $course->learning_option;
                                                if (is_array($options)) {
                                                    $flatOptions = [];
                                                    foreach ($options as $option) {
                                                        if (is_array($option)) {
                                                            $flatOptions = array_merge($flatOptions, $option);
                                                        } else {
                                                            $flatOptions[] = $option;
                                                        }
                                                    }
                                                    $flatOptions = array_filter(
                                                        $flatOptions,
                                                        fn($opt) => is_string($opt) || is_numeric($opt),
                                                    );
                                                    foreach ($flatOptions as $option) {
                                                        echo '<span class="course-list-item__learning-option">' .
                                                            e($option) .
                                                            '</span>';
                                                    }
                                                }
                                            @endphp
                                        </div>
                                        {{-- @endif --}}
                                        <div class="course-list-item__actions" onclick="event.stopPropagation();">
                                            <div>
                                                @if ($course->category === 'Online Courses')
                                                    <button type="button"
                                                        class="course-list-btn course-list-btn--enroll"
                                                        wire:click="enrollInCourse({{ $course->id }})"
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
                                                @if ($course->category === 'Bespoke Courses')
                                                    <a href="tel:+2348068419080"
                                                        class="course-list-btn course-list-btn--secondary js-tel-link">
                                                        <i class="fa-solid fa-phone-volume"></i>
                                                        <span class="d-md-none">Give us a Call</span>
                                                        <span class="d-none d-md-inline">+234 806 841 9080</span>
                                                    </a>
                                                @endif
                                                @if ($course->category === 'Calendar Courses')
                                                    <a href="{{ route('course.register', ['course' => $course->id]) }}"
                                                        class="course-list-btn course-list-btn--primary">
                                                        <i class="fa-solid fa-user-plus"></i>
                                                        Register
                                                    </a>
                                                @endif
                                            </div>
                                            <a href="{{ route('courses.view', $course->slug) }}"
                                                class="course-list-btn course-list-btn--secondary">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                @if ($liveTrainings->isEmpty())
                                    <div class="text-center py-5">
                                        <h4>No courses found</h4>
                                        <p>Try adjusting your search criteria or filters.</p>
                                    </div>
                                @endif
                            @endforelse

                            @if ($liveTrainings->isNotEmpty())
                                @foreach ($liveTrainings as $training)
                                    <div class="course-list-item" style="cursor: pointer;"
                                        onclick="window.location.href='{{ route('live-trainings.show', $training->id) }}'">
                                        <div class="course-list-item__thumb">
                                            {{ $training->title }}
                                        </div>
                                        <div class="course-list-item__content">
                                            <div class="course-list-item__subject">
                                                Live Training
                                            </div>
                                            <div class="course-list-item__details">
                                                <div class="course-list-item__detail">
                                                    <strong>Starts:</strong>
                                                    <span>{{ $training->start_time?->format('M d, Y g:i A') }}</span>
                                                </div>
                                                <div class="course-list-item__detail">
                                                    <strong>Duration:</strong>
                                                    <span>{{ $training->duration ? $training->duration . ' min' : 'N/A' }}</span>
                                                </div>
                                                <div class="course-list-item__detail">
                                                    <strong>Fee:</strong>
                                                    <span>{{ $training->price > 0 ? '₦' . number_format($training->price, 0) : 'Free' }}</span>
                                                </div>
                                            </div>
                                            <div class="course-list-item__actions" onclick="event.stopPropagation();">
                                                <div></div>
                                                <a href="{{ route('live-trainings.show', $training->id) }}"
                                                    class="course-list-btn course-list-btn--primary">
                                                    <i class="fa-solid fa-video"></i>
                                                    View &amp; Register
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Pagination -->
                        <div class="row">
                            <div class="col-12">
                                <div class="pagination-wrapper mt-4 d-flex justify-content-center">
                                    @if ($courses->hasPages())
                                        <nav aria-label="Page navigation">
                                            <ul class="pagination">
                                                @if ($courses->onFirstPage())
                                                    <li class="page-item disabled" aria-disabled="true">
                                                        <span class="page-link">← Previous</span>
                                                    </li>
                                                @else
                                                    <li class="page-item">
                                                        <button class="page-link" wire:click="previousPage"
                                                            wire:loading.attr="disabled">← Previous</button>
                                                    </li>
                                                @endif

                                                @foreach ($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)
                                                    @if ($page == $courses->currentPage())
                                                        <li class="page-item active" aria-current="page">
                                                            <span class="page-link">{{ $page }}</span>
                                                        </li>
                                                    @else
                                                        <li class="page-item">
                                                            <button class="page-link"
                                                                wire:click="gotoPage({{ $page }})">{{ $page }}</button>
                                                        </li>
                                                    @endif
                                                @endforeach

                                                @if ($courses->hasMorePages())
                                                    <li class="page-item">
                                                        <button class="page-link" wire:click="nextPage"
                                                            wire:loading.attr="disabled">Next →</button>
                                                    </li>
                                                @else
                                                    <li class="page-item disabled" aria-disabled="true">
                                                        <span class="page-link">Next →</span>
                                                    </li>
                                                @endif
                                            </ul>
                                        </nav>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== Courses Section END =====-->
</div>
