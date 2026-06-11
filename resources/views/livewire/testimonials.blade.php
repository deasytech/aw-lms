<section class="testimonial2 style3 section-padding fix">
    <div class="container">
        <div class="row gy-5 d-flex justify-content-center align-items-center">
            <div class="col-xl-6 text-center">
                <div class="section-top2">
                    <div class="section-top2__subtitle">
                        {{ $subtitle }}
                    </div>
                    <div class="section-top2__title">{!! $title !!}</div>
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

                    @if ($showControls)
                        <div class="swiper-arrow">
                            <div class="swiper-nav swiper-next" tabindex="0" role="button" aria-label="Next slide"><i
                                    class="fa-regular fa-arrow-left"></i>
                            </div>
                            <div class="swiper-nav swiper-prev" tabindex="0" role="button"
                                aria-label="Previous slide">
                                <i class="fa-regular fa-arrow-right"></i>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-xl-8">
                <div class="swiper testimonial2-slider">
                    <div class="swiper-wrapper">
                        @forelse($testimonials as $testimonial)
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-header">
                                        <div class="testimonial2-card-header__quote">
                                            <img src="assets/images/icon/quote-lg.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            {{ $testimonial->content }}
                                        </p>
                                        <div class="fancy-box1">
                                            <div class="fancy-box1__item">
                                                {{--<h6>{{ $testimonial->name }}</h6>--}}
                                                <span>{{ $testimonial->company }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="swiper-slide">
                                <div class="testimonial2-card">
                                    <div class="testimonial2-card-content">
                                        <p class="testimonial2-card-content__desc">
                                            No testimonials available at the moment.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="testimonial2__shape1">
            <img src="assets/images/testimonial/testimonial-shape2_1.png" alt="shape">
        </div>
        <div class="testimonial2__shape2">
            <img src="assets/images/testimonial/testimonial-shape2_2.png" alt="shape">
        </div>
    </div>
</section>
