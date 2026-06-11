<div>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">{{ $aboutData?->title ?? 'About Us' }}</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href='{{ route('home') }}'>
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="about2 section-padding fix">
        <div class="container">
            <div class="row g-0 align-items-center">
                <!--<div class="col-lg-4">
                    <div class="about2-thumb-wrapper">
                        <div class="thumb22">
                            <img src="{{ $aboutData?->image ? asset('storage/' . $aboutData->image) : 'assets/images/about/about2_2.png' }}"
                                alt="About Us">
                        </div>
                    </div>
                </div>-->
                <div class="col-lg-12">
                    <div class="about2-content">
                        <div class="section-top2">
                            <div class="section-top2__subtitle text-start">
                                {{ $aboutData?->title }}
                            </div>
                            {!! $aboutData?->content
                                ? preg_replace(
                                    '/<h3[^>]*>(.*?)<\/h3>/i',
                                    '<div class="section-top2__title text-start">$1</div>',
                                    preg_replace('/<p[^>]*>(.*?)<\/p>/i', '<p class="section-top2__text">$1</p>', $aboutData->content),
                                )
                                : '<div class="section-top2__title text-start">Albert & Wand has established itself as a shining example of proficiency and originality within the ever-changing realm of the training industry. Since our establishment in 2012, we have emerged as a pioneering force, transforming the approach of organizations to learning and development.</div><p class="section-top2__text">Albert & Wand Limited has been creating expert training solutions for public sector organizations, private companies and individuals for more than 10 years.</p><div class="section-top2__title text-start">Our Legacy of Excellence</div><p class="section-top2__text">At the heart of Albert & Wand\'s success is a legacy built on a foundation of excellence. We have meticulously crafted a reputation for delivering top-notch training solutions that transcend industry boundaries. From the outset, our commitment to setting and exceeding the highest standards has propelled us to the forefront of the training industry.</p><div class="section-top2__title text-start">Our Specialization</div><p class="section-top2__text">We specialize in providing comprehensive training solutions to companies across various industries. Our training programs cover a wide range of topics, including leadership development, team building, technical skills enhancement, and more.</p><p class="section-top2__text">We tailor our programs to meet the unique needs and goals of each client, ensuring a personalized and effective learning experiences propelled us to the forefront of the training industry.</p>' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== Course Section (Vision & Mission) =====-->
    <div class="course2 section-padding fix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 text-center">
                    <div class="section-top2">
                        <div class="section-top2__title">Vision & Mission</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-6 col-md-6">
                    <div class="course3-card card1">
                        <div class="course3-card__icon icon">
                            <img src="assets/images/icon/icon-1.png" alt="img" />
                        </div>
                        <h4 class="course3-card__title">{{ $aboutData?->vision_title ?? 'Vision' }}</h4>
                        <p class="course3-card__text">{!! $aboutData?->vision_content
                            ? nl2br(e($aboutData->vision_content))
                            : 'To become a trusted corporate training and professional development partner recognized for delivering structured, impactful learning solutions and procurement services that drive workforce excellence, organizational efficiency, and operational success.' !!}</p>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="course3-card card2">
                        <div class="course3-card__icon icon">
                            <img src="assets/images/icon/icon-1.png" alt="img" />
                        </div>
                        <h4 class="course3-card__title">{{ $aboutData?->mission_title ?? 'Mission' }}</h4>
                        <p class="course3-card__text">{!! $aboutData?->mission_content
                            ? nl2br(e($aboutData->mission_content))
                            : 'To equip professionals and organizations with structured training programs, practical consultancy solutions, and reliable procurement services that improve performance, strengthen operational systems, and support continuous professional and organizational development.' !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== Course Module Details Section =====-->
    <section class="testimonial2 style3 section-padding fix">
        <div class="container">
            <div class="row gy-5 d-flex justify-content-center align-items-center">
                <div class="col-xl-6 text-center">
                    <div class="section-top2">
                        <div class="section-top2__subtitle">
                            Course Module Details
                        </div>
                        <div class="section-top2__title">Explore Our <span>Learning Modules</span></div>
                    </div>
                </div>
            </div>

            <div class="row gy-5 align-items-stretch">
                <div class="col-xl-3">
                    <div class="testimonial2-card1">
                        <p class="testimonial2-card1__title">
                            Course Modules
                        </p>

                        <div class="module-highlights-list">
                            @forelse ($courseModuleDetails as $index => $detail)
                                <div class="module-highlight-item {{ $index === 0 ? 'active' : '' }}"
                                    data-slide-index="{{ $index }}"
                                    onclick="updateModuleContent({{ $index }})">
                                    {{ $detail->title ?? 'Module ' . ($index + 1) }}
                                </div>
                            @empty
                                <div class="module-highlight-item active">
                                    No modules available
                                </div>
                            @endforelse
                        </div>

                        <div class="swiper-arrow">
                            <div class="swiper-nav swiper-next" tabindex="0" role="button" aria-label="Next slide"><i
                                    class="fa-regular fa-arrow-left"></i>
                            </div>
                            <div class="swiper-nav swiper-prev" tabindex="0" role="button"
                                aria-label="Previous slide">
                                <i class="fa-regular fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9">
                    <div class="testimonial2-slider">
                        <div class="module-details-wrapper">
                            @forelse ($courseModuleDetails as $detail)
                                <div class="module-detail-slide {{ $loop->first ? 'active' : '' }}">
                                    <div class="testimonial2-card module-detail-card">
                                        @if ($detail->image)
                                            <div class="module-detail-card__image">
                                                <img src="{{ asset('storage/' . $detail->image) }}"
                                                    alt="{{ $detail->title }}">
                                            </div>
                                        @endif
                                        @if ($detail->title)
                                            <div class="testimonial2-card-content"
                                                style="min-height: 290px; width: 100%; padding-left: 50px; padding-right: 50px;">
                                                <h4 class="module-detail-card__title">{{ $detail->title }}</h4>
                                                <p class="testimonial2-card-content__desc"
                                                    style="font-size: 13px; line-height: 36px; padding-top: 5px;">
                                                    {{ trim(str_replace("\xc2\xa0", ' ', html_entity_decode(strip_tags($detail->content), ENT_QUOTES, 'UTF-8'))) }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="module-detail-slide active">
                                    <div class="testimonial2-card module-detail-card">
                                        <div class="testimonial2-card-content">
                                            <h4 class="module-detail-card__title">Course module details coming soon</h4>
                                            <p class="testimonial2-card-content__desc">
                                                We are preparing structured module information to help you better
                                                understand
                                                our learning experience.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <style>
        .about2-thumb-wrapper .thumb22 img {
            border: 6px solid #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .module-detail-card {
            overflow: hidden;
            height: 100%;
        }

        .module-detail-card__image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-radius: 16px 16px 0 0;
        }

        .module-detail-card__title {
            font-size: 18px;
            line-height: 1.35;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--title-color);
        }

        .module-detail-card .testimonial2-card-content__desc {
            display: -webkit-box;
            /** -webkit-line-clamp: 5;*/
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .module-highlights-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .module-highlight-item {
            padding: 0px 5px;
            background: none;
            /**background: #f8f9fa;*/
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #fff;
            color: #fff;
            font-size: 12px;
        }

        .module-highlight-item:hover {
            color: #ffbb10;
        }

        .module-highlight-item.active {
            background: #ffbb10;
            color: white;
            border-color: #ffbb10;
        }

        .testimonial2-card1 {
            padding: 20px !important;
        }

        .testimonial2-slider {
            overflow: hidden;
        }

        .module-details-wrapper {
            position: relative;
            width: 100%;
        }

        /* Smooth fade + slide animation */
        .module-detail-slide {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }

        .module-detail-slide.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        /* Optional subtle floating animation */
        .module-detail-card {
            animation: floatCard 4s ease-in-out infinite;
        }

        @keyframes floatCard {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>

    <script>
        let currentModuleIndex = 0;
        let autoSlideInterval = null;
        let isPaused = false;

        document.addEventListener('DOMContentLoaded', function() {
            const highlightItems = document.querySelectorAll('.module-highlight-item');
            const moduleSlides = document.querySelectorAll('.module-detail-slide');
            const nextButton = document.querySelector('.swiper-next');
            const prevButton = document.querySelector('.swiper-prev');

            function setActiveModule(index, userAction = false) {
                if (!moduleSlides.length) return;

                currentModuleIndex = index;

                highlightItems.forEach((item, i) => {
                    item.classList.toggle('active', i === index);
                });

                moduleSlides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });

                // ✅ STOP animation completely when user interacts
                if (userAction) {
                    pauseAutoSlide();
                }
            }

            function nextSlide() {
                if (!moduleSlides.length || isPaused) return;

                let nextIndex = (currentModuleIndex + 1) % moduleSlides.length;
                setActiveModule(nextIndex);
            }

            function startAutoSlide() {
                // prevent multiple intervals
                if (autoSlideInterval) return;

                autoSlideInterval = setInterval(() => {
                    nextSlide();
                }, 4000);
            }

            function pauseAutoSlide() {
                isPaused = true;

                if (autoSlideInterval) {
                    clearInterval(autoSlideInterval);
                    autoSlideInterval = null;
                }

                console.log("Auto slide paused"); // debug
            }

            // 👇 CLICK ON LEFT LIST (modules)
            highlightItems.forEach((item, index) => {
                item.addEventListener('click', function() {
                    setActiveModule(index, true);
                });
            });

            // 👇 CLICK ON WHITE BOX (THIS WAS MISSING)
            moduleSlides.forEach((slide, index) => {
                slide.addEventListener('click', function() {
                    setActiveModule(index, true);
                });
            });

            // 👇 NAV BUTTONS
            nextButton?.addEventListener('click', function() {
                pauseAutoSlide();
                nextSlide();
            });

            prevButton?.addEventListener('click', function() {
                pauseAutoSlide();

                let prevIndex = currentModuleIndex === 0 ?
                    moduleSlides.length - 1 :
                    currentModuleIndex - 1;

                setActiveModule(prevIndex);
            });

            // INIT
            setActiveModule(0);
            startAutoSlide();
        });
        // let currentModuleIndex = 0;

        // document.addEventListener('DOMContentLoaded', function() {
        //     const highlightItems = document.querySelectorAll('.module-highlight-item');
        //     const moduleSlides = document.querySelectorAll('.module-detail-slide');
        //     const nextButton = document.querySelector('.swiper-next');
        //     const prevButton = document.querySelector('.swiper-prev');

        //     function setActiveModule(index) {
        //         if (!moduleSlides.length) {
        //             return;
        //         }

        //         currentModuleIndex = index;

        //         highlightItems.forEach((item, itemIndex) => {
        //             item.classList.toggle('active', itemIndex === index);
        //         });

        //         moduleSlides.forEach((slide, slideIndex) => {
        //             slide.classList.toggle('active', slideIndex === index);
        //         });
        //     }

        //     highlightItems.forEach((item, index) => {
        //         item.addEventListener('click', function() {
        //             setActiveModule(index);
        //         });
        //     });

        //     nextButton?.addEventListener('click', function() {
        //         if (!moduleSlides.length) {
        //             return;
        //         }

        //         const nextIndex = currentModuleIndex === 0 ? moduleSlides.length - 1 : currentModuleIndex -
        //             1;
        //         setActiveModule(nextIndex);
        //     });

        //     prevButton?.addEventListener('click', function() {
        //         if (!moduleSlides.length) {
        //             return;
        //         }

        //         const nextIndex = currentModuleIndex === moduleSlides.length - 1 ? 0 : currentModuleIndex +
        //             1;
        //         setActiveModule(nextIndex);
        //     });

        //     setActiveModule(0);
        // });

        // function updateModuleContent(index) {
        //     const highlightItems = document.querySelectorAll('.module-highlight-item');
        //     const moduleSlides = document.querySelectorAll('.module-detail-slide');

        //     currentModuleIndex = index;

        //     highlightItems.forEach((item, itemIndex) => {
        //         item.classList.toggle('active', itemIndex === index);
        //     });

        //     moduleSlides.forEach((slide, slideIndex) => {
        //         slide.classList.toggle('active', slideIndex === index);
        //     });

        //     if (highlightItems[index]) {
        //         highlightItems[index].scrollIntoView({
        //             block: 'nearest',
        //             behavior: 'smooth'
        //         });
        //     }
        // }
    </script>
</div>
