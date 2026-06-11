<div class="course-registration-page">
    <!-- Breadcrumb -->
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Course Registration</h3>
                    <ul class="breadcrumb-content__items">
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('courses.index') }}">Learning</a>
                        </li>
                        <li>Course Registration</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Form Section -->
    <div class="registration-section section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="registration-form-wrapper">
                        <div class="registration-header mb-5">
                            <h5>Course Registration Form</h5>
                            <p class="text-muted text-center">Complete the form below to register for your chosen
                                training program</p>
                        </div>

                        @if (session()->has('success'))
                            <div class="alert alert-success mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->has('registration'))
                            <div class="alert alert-danger mb-4">
                                {{ $errors->first('registration') }}
                            </div>
                        @endif

                        <form wire:submit="register">
                            <!-- Personal Information -->
                            <div class="registration-section-card mb-4">
                                <h4 class="section-title">
                                    <i class="fa-solid fa-user me-2"></i> Personal Information
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('full_name') is-invalid @enderror"
                                            wire:model="full_name" placeholder="Enter your full name">
                                        @error('full_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            wire:model="email" placeholder="your.email@example.com">
                                        @error('email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                            wire:model="phone" placeholder="+234 800 000 0000">
                                        @error('phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Job Title</label>
                                        <input type="text"
                                            class="form-control @error('job_title') is-invalid @enderror"
                                            wire:model="job_title" placeholder="Your job title">
                                        @error('job_title')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Training Details -->
                            <div class="registration-section-card mb-4">
                                <h4 class="section-title">
                                    <i class="fa-solid fa-graduation-cap me-2"></i> Training Details
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Training Program Interested In <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('course_id') is-invalid @enderror"
                                            wire:model="course_id">
                                            <option value="">Select a training program</option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}">
                                                    {{ $course->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Preferred Training Date <span
                                                class="text-danger">*</span></label>
                                        <select
                                            class="form-select @error('preferred_training_date') is-invalid @enderror"
                                            wire:model="preferred_training_date">
                                            <option value="">Select a date</option>
                                            @foreach ($availableTrainingDates as $date)
                                                <option value="{{ $date['value'] }}">
                                                    {{ $date['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('preferred_training_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Training Needs</label>
                                        <textarea class="form-control @error('training_needs') is-invalid @enderror" wire:model="training_needs" rows="4"
                                            placeholder="Provide information on your training priorities or current challenges. Any specific learning needs or expectations"></textarea>
                                        @error('training_needs')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Organization Information -->
                            <div class="registration-section-card mb-4">
                                <h4 class="section-title">
                                    <i class="fa-solid fa-building me-2"></i> Organization Information
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Organization/Company Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('organization') is-invalid @enderror"
                                            wire:model="organization" placeholder="Your organization name">
                                        @error('organization')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Information -->
                            <div class="registration-section-card mb-4">
                                <h4 class="section-title">
                                    <i class="fa-solid fa-credit-card me-2"></i> Payment Information
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Payment Method <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('payment_method') is-invalid @enderror"
                                            wire:model="payment_method">
                                            <option value="paystack">Paystack</option>
                                            <option value="invoice">Invoice</option>
                                        </select>
                                        @error('payment_method')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="alert alert-info mt-3">
                                    <i class="fa-solid fa-info-circle me-2"></i>
                                    <strong>Payment Options:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li><strong>Paystack:</strong> Online payment with card (temporarily
                                            unavailable)</li>
                                        <li><strong>Invoice:</strong> Bank transfer payment with professional invoice
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Consent -->
                            <div class="registration-section-card mb-4">
                                <h4 class="section-title">
                                    <i class="fa-solid fa-handshake me-2"></i> Consent
                                </h4>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" wire:model="consent">
                                            <label class="form-check-label">
                                                I agree to be contacted regarding this training program
                                            </label>
                                            @error('consent')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if (session()->has('success'))
                                <div class="alert alert-success mb-4">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->has('registration'))
                                <div class="alert alert-danger mb-4">
                                    {{ $errors->first('registration') }}
                                </div>
                            @endif

                            <!-- Submit Button -->
                            <div class="text-center mt-5">
                                <button type="submit" class="btn btn-primary btn-lg px-5"
                                    wire:loading.attr="disabled">
                                    <span wire:loading.remove>
                                        <i class="fa-solid fa-user-plus me-2"></i> Complete Registration
                                    </span>
                                    <span wire:loading>
                                        <i class="fa-solid fa-spinner fa-spin me-2"></i> Processing...
                                    </span>
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <p class="text-muted">
                                    Already have an account? <a href="{{ route('login') }}">Login here</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Paystack Unavailable Modal -->
    @if ($showPaystackModal)
        <div class="modal-overlay" wire:click.self="closePaystackModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-icon">
                    <i class="fa-solid fa-exclamation-triangle" style="color: #ffc107;"></i>
                </div>
                <h3>Paystack Temporarily Unavailable</h3>
                <p class="modal-text">
                    Online card payment is currently under maintenance.
                </p>
                <p class="modal-subtext">
                    Please select <strong>Invoice</strong> as your payment method to proceed with bank transfer.
                </p>
                <div class="modal-buttons">
                    <button type="button" class="btn btn-primary" wire:click="closePaystackModal">
                        <i class="fa-solid fa-arrow-right me-2"></i> Switch to Invoice
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Invoice Generation Modal -->
    @if ($showInvoiceModal && !$generatedInvoice)
        <div class="modal-overlay" wire:click.self="closeInvoiceModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-icon">
                    <i class="fa-solid fa-file-invoice" style="color: #17a2b8;"></i>
                </div>
                <h3>Invoice Payment Selected</h3>
                <p class="modal-text">
                    You have selected to pay by invoice.
                </p>
                <p class="modal-subtext">
                    A professional invoice will be generated for bank transfer payment.
                </p>
                <div class="modal-buttons">
                    <button type="button" class="btn btn-primary" wire:click="proceedWithInvoice">
                        <i class="fa-solid fa-check me-2"></i> Proceed with Invoice
                    </button>
                    <button type="button" class="btn btn-secondary" wire:click="closeInvoiceModal">
                        <i class="fa-solid fa-times me-2"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Invoice Display Modal -->
    @if ($generatedInvoice && $invoiceHtml)
        <div class="modal-overlay" style="z-index: 100000;">
            <div class="modal-content" style="max-width: 900px; width: 95%; max-height: 90vh; overflow-y: auto;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">
                        <i class="fa-solid fa-file-invoice me-2"></i>
                        Course Registration Invoice
                    </h3>
                    <button type="button" class="btn-close" wire:click="closeInvoiceModal"></button>
                </div>

                <div class="invoice-display-container">
                    {!! $invoiceHtml !!}
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div>
                        <button type="button" class="btn btn-secondary" onclick="window.print();">
                            <i class="fa-solid fa-print me-2"></i> Print Invoice
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary"
                            onclick="window.location.href='mailto:info@albertandwandconsultancy.com?subject=Payment Confirmation for Invoice {{ $generatedInvoice->invoice_number }}&body=Hello, I have made payment for invoice {{ $generatedInvoice->invoice_number }}. Please confirm receipt.';">
                            <i class="fa-solid fa-envelope me-2"></i> Confirm Payment
                        </button>
                        <button type="button" class="btn btn-success" wire:click="closeInvoiceModal">
                            <i class="fa-solid fa-check me-2"></i> Payment Complete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Modal -->
    @if ($showSuccessModal)
        <div class="modal-overlay" wire:click.self="$set('showSuccessModal', false)">
            <div class="modal-content">
                <div class="modal-icon">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <h3>Registration Successful!</h3>
                <p class="modal-text">
                    Welcome, <strong>{{ $registeredUserName }}</strong>!<br>
                    Your account has been created successfully.
                </p>
                <p class="modal-subtext">
                    You can now login with your email: <strong>{{ $registeredUserEmail }}</strong>
                </p>
                <div class="modal-buttons">
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">
                        <i class="fa-solid fa-graduation-cap me-2"></i> Browse Courses
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-sign-in-alt me-2"></i> Login Now
                    </a>
                </div>
            </div>
        </div>
    @endif

    <style>
        .registration-section-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            color: #1a1a2e;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .course-checkbox-card {
            transition: all 0.2s ease;
        }

        .course-checkbox-card:hover {
            background: #f8f9fa;
        }

        .course-checkbox-card.border-primary {
            background: #eef2ff !important;
        }

        .selected-courses-list .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
        }

        /* Success Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }

        .modal-content h3 {
            color: #1a1a2e;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .modal-text {
            color: #4F536C;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .modal-subtext {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .modal-buttons .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .modal-buttons .btn-primary {
            background: #ffbb10;
            color: #fff;
            border: none;
        }

        .modal-buttons .btn-primary:hover {
            background: #525155;
            color: #fff;
        }

        .modal-buttons .btn-secondary {
            background: #525155;
            color: #fff;
            border: none;
        }

        .modal-buttons .btn-secondary:hover {
            background: #ffbb10;
            color: #fff;
        }

        @media (max-width: 480px) {
            .modal-content {
                padding: 30px 20px;
            }

            .modal-buttons {
                flex-direction: column;
            }
        }
    </style>
</div>
