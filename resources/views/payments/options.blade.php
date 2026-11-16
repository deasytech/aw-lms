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

    <style>
        .pay-wrap { max-width: 760px; margin: 0 auto; }
        .pay-summary { display: flex; justify-content: space-between; align-items: center; gap: 16px; background: #fff; border: 1px solid #e6e6e9; border-radius: 12px; padding: 18px 22px; }
        .pay-summary .ref { font-size: 12px; color: #8a8a92; letter-spacing: .02em; margin: 0 0 2px; }
        .pay-summary .item { font-size: 15px; font-weight: 600; color: #2b2b30; margin: 0; line-height: 1.4; }
        .pay-summary .amount { font-size: 24px; font-weight: 700; color: #2b2b30; white-space: nowrap; margin: 0; line-height: 1.2; }
        .pay-heading { font-size: 15px; font-weight: 600; color: #2b2b30; margin: 26px 0 12px; line-height: 1.3; }
        .pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .pay-card { display: flex; flex-direction: column; background: #fff; border: 1px solid #e6e6e9; border-radius: 12px; padding: 20px; transition: border-color .15s, box-shadow .15s; }
        .pay-card:hover { border-color: #ffbb10; box-shadow: 0 4px 16px rgba(0,0,0,.06); }
        .pay-icon { width: 42px; height: 42px; border-radius: 10px; background: #fff6dc; color: #b27d00; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 12px; }
        .pay-card h4 { font-size: 16px; font-weight: 700; color: #2b2b30; margin: 0 0 6px; line-height: 1.3; }
        .pay-card p { font-size: 13.5px; line-height: 1.55; color: #6b6b73; margin: 0 0 16px; flex-grow: 1; }
        .pay-btn { display: block; text-align: center; padding: 10px 14px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; background: #ffbb10; color: #2b2b30; transition: background .15s; }
        .pay-btn:hover { background: #f0ac00; color: #2b2b30; }
        .pay-btn.alt { background: #fff; border: 1px solid #d5d5da; }
        .pay-btn.alt:hover { background: #f6f6f8; border-color: #bdbdc4; }
        .pay-note { font-size: 12.5px; color: #8a8a92; text-align: center; margin-top: 18px; }
        @media (max-width: 575px) {
            .pay-grid { grid-template-columns: 1fr; }
            .pay-summary { flex-direction: column; align-items: flex-start; gap: 6px; }
        }
    </style>

    <div class="section-padding fix">
        <div class="container">
            <div class="pay-wrap">
                @if (session('error'))
                    <div class="alert alert-danger mb-3">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success mb-3">{{ session('success') }}</div>
                @endif

                <div class="pay-summary">
                    <div>
                        <p class="ref">Invoice {{ $invoice->invoice_number }}</p>
                        @foreach ($invoice->items as $item)
                            <p class="item">{{ rtrim(trim($item->description), ' -') }}</p>
                        @endforeach
                    </div>
                    <p class="amount">{{ $invoice->formatted_total_amount }}</p>
                </div>

                <p class="pay-heading">How would you like to pay?</p>
                <div class="pay-grid">
                    <div class="pay-card">
                        <div class="pay-icon"><i class="fa-solid fa-credit-card"></i></div>
                        <h4>Pay with Paystack</h4>
                        <p>Pay instantly by card, bank or USSD on Paystack's secure checkout. Confirmed automatically.</p>
                        <a href="{{ route('course.invoice.pay', ['invoiceNumber' => $invoice->invoice_number]) }}" class="pay-btn">Pay with Paystack</a>
                    </div>
                    <div class="pay-card">
                        <div class="pay-icon"><i class="fa-solid fa-building-columns"></i></div>
                        <h4>Bank Transfer</h4>
                        <p>See our account details, make the transfer, then upload your receipt. Verified within 48 hours.</p>
                        <a href="{{ route('course.invoice.show', ['invoiceNumber' => $invoice->invoice_number]) }}" class="pay-btn alt">Pay by Bank Transfer</a>
                    </div>
                </div>
                <p class="pay-note"><i class="fa-solid fa-lock me-1"></i>You can change your payment method at any time before paying.</p>
            </div>
        </div>
    </div>
</x-layouts.main>
