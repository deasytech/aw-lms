<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Invoice - {{ $invoiceNumber }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            color: #333;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content {
            padding: 30px;
        }

        .invoice-details {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .invoice-details h3 {
            margin-top: 0;
            color: #525155;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .invoice-details strong {
            color: #333;
        }

        .course-info {
            background: #fff8e1;
            border: 2px solid #ffbb10;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .course-info h3 {
            margin-top: 0;
            color: #ffbb10;
            font-size: 18px;
        }

        .payment-info {
            background: #e8f5e8;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .payment-info h3 {
            margin-top: 0;
            color: #28a745;
            font-size: 16px;
        }

        .payment-details {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .payment-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .payment-details strong {
            color: #ffbb10;
        }

        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin: 20px 0;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #ffbb10 0%, #ffcc33 100%);
            color: #333;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 5px;
            text-align: center;
        }

        .footer {
            background: #525155;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }

        .footer a {
            color: #ffbb10;
            text-decoration: none;
        }

        .important-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }

        .important-note strong {
            color: #856404;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Course Registration Invoice</h1>
            <p>Invoice #: {{ $invoiceNumber }}</p>
        </div>

        <div class="content">
            <p>Dear {{ $studentName }},</p>

            <p>Thank you for registering for our course! Your invoice has been generated successfully. Please find the
                details below:</p>

            <div class="invoice-details">
                <h3>Invoice Details</h3>
                <p><strong>Invoice Number:</strong> {{ $invoiceNumber }}</p>
                <p><strong>Invoice Date:</strong> {{ now()->format('M d, Y') }}</p>
                <p><strong>Due Date:</strong> {{ $dueDate }}</p>
                <p><strong>Payment Method:</strong> Bank Transfer</p>
            </div>

            @if ($course)
                <div class="course-info">
                    <h3>Course Information</h3>
                    <p><strong>Course Title:</strong> {{ $course->title }}</p>
                    <p><strong>Course Date:</strong> {{ \Carbon\Carbon::parse($course->course_date)->format('M d, Y') }}
                    </p>
                    @if ($course->location)
                        <p><strong>Location:</strong> {{ $course->location }}</p>
                    @endif
                </div>
            @endif

            <div class="total-amount">
                Total Amount: ₦{{ number_format($totalAmount, 2) }}
            </div>

            <div class="payment-info">
                <h3>Payment Instructions</h3>
                <p>Please make payment within 7 days to secure your course registration.</p>

                <div class="payment-details">
                    <p><strong>Bank Name:</strong> ZENITH BANK</p>
                    <p><strong>Account Name:</strong> ALBERT AND WAND CONSULTANCY AND PROCUREMENT SERVICES LTD</p>
                    <p><strong>Account Number:</strong> 1311564535</p>
                    <p><strong>Payment Reference:</strong> {{ $invoiceNumber }}</p>
                    <p><strong>Amount:</strong> ₦{{ number_format($totalAmount, 2) }}</p>
                </div>
            </div>

            <div class="important-note">
                <strong>Important:</strong> Please use your invoice number ({{ $invoiceNumber }}) as the payment
                reference when making the bank transfer. After payment, please upload your payment receipt from your
                dashboard (My Invoices) or the invoice page, or send it to info@albertandwandconsultancy.com
            </div>

            <p style="text-align: center; margin: 20px 0;">
                <a href="{{ route('course.invoice.show', ['invoiceNumber' => $invoiceNumber]) }}" class="cta-button">
                    View Full Invoice Online
                </a>
            </p>

            <p>If you have any questions about this invoice or need assistance with payment, please don't hesitate to
                contact us.</p>

            <p>Best regards,<br>
                The Albert and Wand Consultancy Team</p>
        </div>

        <div class="footer">
            <p>Albert and Wand Consultancy</p>
            <p>Email: <a href="mailto:info@albertandwandconsultancy.com">info@albertandwandconsultancy.com</a></p>
            <p>Website: <a href="{{ config('app.url') }}">{{ config('app.url') }}</a></p>
        </div>
    </div>
</body>

</html>
