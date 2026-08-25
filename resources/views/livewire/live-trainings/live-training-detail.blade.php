<div>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">{{ $training->title }}</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li><a href="{{ route('courses.index') }}">Learning</a></li>
                        <li>{{ $training->title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="section-padding fix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if (session('error'))
                        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success mb-3">{{ session('success') }}</div>
                    @endif
                    @if (session('info'))
                        <div class="alert alert-info mb-3">{{ session('info') }}</div>
                    @endif

                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-warning text-dark">{{ \Illuminate\Support\Str::headline($training->status) }}</span>
                                <span class="badge bg-secondary fs-6">
                                    {{ $training->price > 0 ? '₦' . number_format($training->price, 0) : 'Free' }}
                                </span>
                            </div>

                            <p class="text-muted" style="white-space: pre-line;">{{ $training->description }}</p>

                            <div class="row g-3 my-3">
                                <div class="col-sm-4">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted small mb-1">Starts</p>
                                        <p class="fw-semibold mb-0">{{ $training->start_time?->format('M d, Y g:i A') }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted small mb-1">Duration</p>
                                        <p class="fw-semibold mb-0">{{ $training->duration ? $training->duration . ' minutes' : 'N/A' }}</p>
                                    </div>
                                </div>
                                @if($training->max_participants)
                                    <div class="col-sm-4">
                                        <div class="border rounded p-3 h-100">
                                            <p class="text-muted small mb-1">Capacity</p>
                                            <p class="fw-semibold mb-0">
                                                {{ $training->registrations()->where('attendance_status', '!=', 'cancelled')->count() }} / {{ $training->max_participants }} registered
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-4">
                                @if ($registration)
                                    @if ($this->canJoin)
                                        <a href="{{ $training->meeting_link }}" target="_blank" rel="noopener"
                                            class="theme-btn style1">
                                            <i class="fa-solid fa-video me-1"></i> Join Live Training
                                        </a>
                                    @else
                                        <div class="alert alert-secondary mb-0">
                                            You're registered. The join link unlocks 15 minutes before the session starts.
                                        </div>
                                    @endif
                                @elseif ($this->isFullyBooked)
                                    <div class="alert alert-danger mb-0">
                                        This live training is fully booked.
                                    </div>
                                @else
                                    <button wire:click="register" wire:loading.attr="disabled" class="theme-btn style1 border-0">
                                        <span wire:loading.remove wire:target="register">
                                            {{ $training->price > 0 ? 'Register & Pay' : 'Register for Free' }}
                                        </span>
                                        <span wire:loading wire:target="register">Processing...</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
