<x-layouts.main>
    <div class="breadcrumb fix background-image">
        <div class="container">
            <div class="breadcrumb-wrapper">
                <div class="breadcrumb-content">
                    <h3 class="breadcrumb-content__title">Choose Payment Method</h3>
                    <ul class="breadcrumb-content__items">
                        <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                        <li>Payment</li>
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

                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="text-muted small mb-1">Invoice {{ $invoice->invoice_number }}</p>
                            @foreach ($invoice->items as $item)
                                <p class="fw-semibold mb-1">{{ $item->description }}</p>
                            @endforeach
                            <h3 class="mt-2 mb-0">{{ $invoice->formatted_total_amount }}</h3>
                        </div>
                    </div>

                    <p class="mb-3 fw-semibold">How would you like to pay?</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body p-4 d-flex flex-column">
                                    <h4 class="mb-2"><i class="fa-solid fa-credit-card me-2"></i>Pay with Paystack</h4>
                                    <p class="text-muted flex-grow-1">Pay instantly by card, bank or USSD. You'll be taken to Paystack's secure checkout and your access is confirmed automatically.</p>
                                    <a href="{{ route('course.invoice.pay', ['invoiceNumber' => $invoice->invoice_number]) }}"
                                        class="theme-btn style1 text-center">Pay with Paystack</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body p-4 d-flex flex-column">
                                    <h4 class="mb-2"><i class="fa-solid fa-building-columns me-2"></i>Bank Transfer</h4>
                                    <p class="text-muted flex-grow-1">View your invoice and our bank account details, make the transfer, then upload your receipt for verification (within 48 hours).</p>
                                    <a href="{{ route('course.invoice.show', ['invoiceNumber' => $invoice->invoice_number]) }}"
                                        class="theme-btn style1 text-center">Pay by Bank Transfer</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.main>
