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
                                            You're registered. The join link unlocks 15 minutes before the session starts, and we'll email you reminders 24 hours and 1 hour before it begins.
                                        </div>
                                    @endif
                                @elseif ($this->isFullyBooked)
                                    <div class="alert alert-danger mb-0">
                                        This live training is fully booked.
                                    </div>
                                @else
                                    <h5 class="mb-1">Register for this live training</h5>
                                    <p class="text-muted small mb-3">No website account needed — just tell us who's attending.</p>
                                    <form wire:submit="register" novalidate>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="lt-name">Full Name <span class="text-danger">*</span></label>
                                                <input id="lt-name" type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" autocomplete="name">
                                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="lt-phone">Phone Number <span class="text-danger">*</span></label>
                                                <input id="lt-phone" type="tel" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" autocomplete="tel">
                                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="lt-email">Email Address <span class="text-danger">*</span></label>
                                                <input id="lt-email" type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="lt-company">Company Name <span class="text-muted small">(optional)</span></label>
                                                <input id="lt-company" type="text" wire:model="company" class="form-control @error('company') is-invalid @enderror" autocomplete="organization">
                                                @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <button type="submit" wire:loading.attr="disabled" class="theme-btn style1 border-0 mt-3">
                                            <span wire:loading.remove wire:target="register">
                                                {{ $training->price > 0 ? 'Register & Pay' : 'Register for Free' }}
                                            </span>
                                            <span wire:loading wire:target="register">Processing...</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
