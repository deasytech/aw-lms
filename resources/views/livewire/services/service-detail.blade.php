<div>
    <!-- ===== STYLES ===== -->
    <style>
        .consultancy-slider {
            overflow: hidden;
            position: relative;
        }

        .consultancy-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .consultancy-slide {
            min-width: 100%;
        }

        .consultancy-slide img {
            width: 100%;
            display: block;
            border-radius: 8px;
        }

        .consultancy-slider-controls {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 10px;
        }

        .consultancy-slider-controls button {
            background: rgba(0, 0, 0, 0.6);
            border: none;
            color: #fff;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 50%;
            transition: 0.3s;
        }

        .consultancy-slider-controls button:hover {
            background: #ffbb10;
        }
    </style>
    <div class="breadcrumb fix">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">{{ $service->title }}</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href='{{ route('home') }}'>
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href='{{ route('services') }}'>
                                Our Services
                            </a>
                        </li>
                        <li>
                            {{ $service->title }}
                        </li>
                    </ul>
                </div>
                <!--<div class="breadcrumb-thumb-wrapper">
                    <div class="thumb1">
                        <img src="{{ asset('assets/images/breadcrumb/services-thumb-1.png') }}" alt="img">
                    </div>
                    <div class="thumb2">
                        <img src="{{ asset('assets/images/breadcrumb/services-thumb-2.png') }}" alt="img">
                    </div>
                    <div class="shape1">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape1.png') }}" alt="img">
                    </div>
                    <div class="shape2">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape2.png') }}" alt="img">
                    </div>
                </div>-->
            </div>
        </div>
    </div>

    <div class="event-details page-style section-padding fix">
        <div class="container">
            <div class="row">
                <div class="col-xxl-9 col-xl-8">
                    <div class="event-details-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="event-details-content__thumb">
                                    @if ($service->images && count($service->images) > 0)
                                        <div class="consultancy-slider">
                                            <div class="consultancy-track">
                                                @foreach ($service->images as $image)
                                                    <div class="consultancy-slide">
                                                        <img src="{{ asset('storage/' . $image) }}"
                                                            alt="{{ $service->title }}"
                                                            style="width: 100%; border-radius: 8px;">
                                                    </div>
                                                @endforeach
                                            </div>

                                            <!-- Controls -->
                                            <div class="consultancy-slider-controls">
                                                <button class="consultancy-prev-btn">
                                                    <i class="fa-solid fa-chevron-left"></i>
                                                </button>
                                                <button class="consultancy-next-btn">
                                                    <i class="fa-solid fa-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <img src="{{ asset('assets/images/services/default.jpg') }}" alt="Service Image"
                                            style="width: 100%; border-radius: 8px;">
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="event-details-content__text-wrapper">
                                    <h3 class="event-details-content__title">{{ $service->title }}</h3>
                                    @php
                                        $paragraphOnlyContent = preg_replace(
                                            '/<ul\b[^>]*>.*?<\/ul>/is',
                                            '',
                                            $service->content,
                                        );
                                        $paragraphOnlyContent = preg_replace(
                                            '/<p(?![^>]*class=)([^>]*)>/',
                                            '<p class="event-details-content__text"$1>',
                                            $paragraphOnlyContent,
                                        );
                                        $paragraphOnlyContent = preg_replace(
                                            '/<p([^>]*class=["\'])([^"\']*)(["\'][^>]*)>/',
                                            '<p$1$2 event-details-content__text$3>',
                                            $paragraphOnlyContent,
                                        );
                                    @endphp

                                    {!! $paragraphOnlyContent !!}
                                    @if (str_contains($service->content, '<ul>'))
                                        <ul class="event-details-content__list">
                                            @php
                                                // Extract list items from content
                                                preg_match_all('/<li[^>]*>(.*?)<\/li>/s', $service->content, $matches);
                                                $listItems = $matches[1] ?? [];
                                            @endphp

                                            @foreach ($listItems as $item)
                                                <li>
                                                    <span>
                                                        <img src="{{ asset('assets/images/event/check.svg') }}"
                                                            alt="icon">
                                                    </span>
                                                    {!! $item !!}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('partials.services')
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const track = document.querySelector('.consultancy-track');
            const slides = document.querySelectorAll('.consultancy-slide');
            const prevBtn = document.querySelector('.consultancy-prev-btn');
            const nextBtn = document.querySelector('.consultancy-next-btn');

            let currentIndex = 0;
            const totalSlides = slides.length;

            function updateSlider() {
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
            }

            nextBtn.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % totalSlides;
                updateSlider();
            });

            prevBtn.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                updateSlider();
            });

            // Auto slide every 4 seconds
            setInterval(() => {
                currentIndex = (currentIndex + 1) % totalSlides;
                updateSlider();
            }, 4000);

        });
    </script>
</div>
