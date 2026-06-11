<div>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Our Services</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href='{{ route('home') }}'>
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>Our Services</li>
                    </ul>
                </div>
                <!--<div class="breadcrumb-thumb-wrapper">
                    <div class="thumb1">
                        <img src="{{ asset('assets/images/breadcrumb/services-thumb-1.png') }}" alt="img" />
                    </div>
                    <div class="thumb2">
                        <img src="{{ asset('assets/images/breadcrumb/services-thumb-2.png') }}" alt="img" />
                    </div>
                    <div class="shape1">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape1.png') }}" alt="img" />
                    </div>
                    <div class="shape2">
                        <img src="{{ asset('assets/images/breadcrumb/breadcrumb-shape2.png') }}" alt="img" />
                    </div>
                </div>-->
            </div>
        </div>
    </div>

    <div class="blog3 page-style section-padding fix">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 col-xl-12">
                    <div class="blog3-wrapper">
                        <div class="row">
                            @foreach ($services as $service)
                                <div class="col-xxl-3 col-md-6">
                                    <div class="blog2-card">
                                        <div class="blog2-card__thumb">
                                            @if ($service->thumbnail)
                                                <img src="{{ asset('storage/' . $service->thumbnail) }}"
                                                    alt="{{ $service->title }}" />
                                            @else
                                                <img src="{{ asset('assets/images/services/default.jpg') }}"
                                                    alt="thumb" />
                                            @endif

                                            <!--<div class="blog2-card__thumb-badge">
                                                Our Services
                                            </div>-->
                                        </div>

                                        <a href="{{ route('services.show', $service->slug) }}">
                                            <h4 class="blog2-card__title">
                                                {{ $service->title }}
                                            </h4>
                                        </a>
                                        <p class="text_services">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 100, '...') }}
                                        </p>
                                        <a class="theme-btn style1"
                                            href="{{ route('services.show', $service->slug) }}"> View More <i
                                                class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
