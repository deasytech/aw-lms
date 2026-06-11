<div>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Learning</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href='{{ route('home') }}'>
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>Learning</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @php
        $sectionColors = ['#ffbb10', '#525155', '#ffbb10'];
        $oilAndGasIcon = asset('assets/images/icon/oil-and-gas.png');

        $subCategoryIcons = [
            'Leadership Courses' => <<<'HTML'
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="white">
                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                </svg>
            HTML
            ,
            'Administrative Courses' => <<<'HTML'
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="white">
                    <path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z" />
                </svg>
            HTML
        ,
        ];

        $defaultIcon = <<<'HTML'
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="white">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-8 14H7v-2h4v2zm6-4H7v-2h10v2zm0-4H7V7h10v2z" />
            </svg>
        HTML;
    @endphp

    @foreach ($categoryData as $index => $category)
        <div class="section-padding fix bg-white">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-12 text-center">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-4 py-2 rounded-pill">
                            {{ $category['badge'] }}
                        </span>
                        <div class="section-top2__title mb-1">{{ $category['title'] }}</div>
                        <p class="text-muted mx-auto"
                            style="max-width: 75%; text-align: center; font-size: 13px; line-height: 26px;">
                            {{ $category['description'] }}
                        </p>
                        <div class="d-flex justify-content-center mt-4">
                            <div style="width: 80px; height: 4px; background: #525155; border-radius: 2px;"></div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    @forelse ($category['sub_categories'] as $subIndex => $subCategory)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('courses.index', ['category' => $category['name'], 'sub_category' => $subCategory['name']]) }}"
                                class="text-decoration-none">
                                <div class="card h-100 border-0 rounded-4 overflow-hidden position-relative"
                                    style="background: {{ $sectionColors[$subIndex % count($sectionColors)] }}; transition: all 0.3s ease;">
                                    <div class="card-body p-4 position-relative">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center text-white fw-bold"
                                                style="background: rgba(255,255,255,0.25); width: 64px; height: 64px; font-size: 24px;">
                                                @if ($subCategory['name'] === 'Oil and Gas Course')
                                                    <img src="{{ $oilAndGasIcon }}" alt="Oil and Gas"
                                                        style="max-width: 36px; max-height: 36px;">
                                                @else
                                                    {!! $subCategoryIcons[$subCategory['name']] ?? $defaultIcon !!}
                                                @endif
                                            </div>
                                            <span
                                                class="badge bg-white bg-opacity-20 text-primary px-3 py-2 rounded-pill">
                                                {{ $subCategory['count'] }} courses
                                            </span>
                                        </div>
                                        <h4 class="card-title text-white fw-bold"
                                            style="font-size: 28px; line-height: 32px; padding-top: 25px;">
                                            {{ str_replace(' Courses', '', $subCategory['name']) }}
                                        </h4>
                                        <p class="text-white mb-3 small">{{ $category['name'] }}</p>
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
                    @empty
                        <div class="col-12 text-center text-muted">
                            No subcategories available.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach

    <style>
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
    </style>
</div>
