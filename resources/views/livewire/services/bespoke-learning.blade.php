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
            background: #2563EB;
        }
    </style>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Bespoke Learning</h3>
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
                            Bespoke Learning
                        </li>
                    </ul>
                </div>
                <div class="breadcrumb-thumb-wrapper">
                    <div class="thumb1">
                        <img src="{{ asset('assets/images/breadcrumb/learning-thumb-1.png') }}" alt="img">
                    </div>
                    <div class="thumb2">
                        <img src="{{ asset('assets/images/breadcrumb/learning-thumb-2.png') }}" alt="img">
                    </div>
                    <!--<div class="shape1">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape1.png') }}" alt="img">
                    </div>
                    <div class="shape2">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape2.png') }}" alt="img">
                    </div>-->
                </div>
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
                                    <div class="consultancy-track">
                                        <div class="consultancy-slide">
                                            <img src="{{ asset('assets/images/event/slide1.jpg') }}" alt="Slide 1">
                                        </div>
                                        <div class="consultancy-slide">
                                            <img src="{{ asset('assets/images/event/slide1.jpg') }}" alt="Slide 2">
                                        </div>
                                        <div class="consultancy-slide">
                                            <img src="{{ asset('assets/images/event/slide1.jpg') }}" alt="Slide 3">
                                        </div>
                                        <div class="consultancy-slide">
                                            <img src="{{ asset('assets/images/event/slide1.jpg') }}" alt="Slide 4">
                                        </div>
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
                            </div>
                            <div class="col-md-6">
                                <div class="event-details-content__text-wrapper">
                                    <h3 class="event-details-content__title">Bespoke Learning</h3>
                                    <p class="event-details-content__text">We provide learning solutions aiming to
                                        improve
                                        knowledge and skills using a blend of approaches
                                        tailored to your organisation and context:
                                    </p>
                                    <ul class="event-details-content__list">
                                        <li>
                                            <span>
                                                <img src="{{ asset('assets/images/event/check.svg') }}" alt="icon">
                                            </span>
                                            Interactive training with group work using a number of
                                            problem-solving tools.
                                        </li>
                                        <li>
                                            <span>
                                                <img src="{{ asset('assets/images/event/check.svg') }}" alt="icon">
                                            </span>
                                            Working together on
                                            live case studies.
                                        </li>
                                        <li>
                                            <span>
                                                <img src="{{ asset('assets/images/event/check.svg') }}" alt="icon">
                                            </span>
                                            Demonstrating
                                            through role plays.
                                        </li>
                                        <li>
                                            <span>
                                                <img src="{{ asset('assets/images/event/check.svg') }}" alt="icon">
                                            </span>
                                            Conducting mock
                                            interviews.
                                        </li>
                                        <li>
                                            <span>
                                                <img src="{{ asset('assets/images/event/check.svg') }}" alt="icon">
                                            </span>
                                            Using action
                                            learning sets for self-reflective learning.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('partials.services')
            </div>
        </div>
    </div>

    <!-- ===== SCRIPT ===== -->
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
