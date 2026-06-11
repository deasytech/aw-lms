@php
    $services = \App\Models\Service::query()
        ->where('status', true)
        ->orderBy('order')
        ->get(['title', 'slug']);
@endphp

<div class="col-xxl-3 col-xl-4">
    <div class="main-sidebar">
        <div class="single-sidebar-widget">
            <div class="wid-title">
                <h3>Services</h3>
            </div>
            <div class="event-info-widget">
                <ul>
                    @foreach ($services as $service)
                        <li>
                            <a href="{{ route('services.show', $service->slug) }}">
                                <i class="fa-regular fa-check"></i>
                                {{ \Illuminate\Support\Str::words($service->title, 13, '...') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
