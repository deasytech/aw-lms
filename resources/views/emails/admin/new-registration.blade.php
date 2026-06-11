<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Course Registration - {{ $studentName }}</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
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

        .registration-summary {
            background: #e8f5e8;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .registration-summary h3 {
            margin-top: 0;
            color: #28a745;
            font-size: 18px;
        }

        .registration-summary p {
            margin: 8px 0;
            font-size: 14px;
        }

        .registration-summary strong {
            color: #333;
        }

        .student-details {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .student-details h3 {
            margin-top: 0;
            color: #525155;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .student-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .student-details strong {
            color: #333;
        }

        .course-details {
            background: #fff8e1;
            border: 2px solid #ffbb10;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .course-details h3 {
            margin-top: 0;
            color: #ffbb10;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .course-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .course-details strong {
            color: #333;
        }

        .invoice-details-box {
            background: #fff;
            border: 2px solid #17a2b8;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .invoice-details-box h3 {
            margin-top: 0;
            color: #17a2b8;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-details-box p {
            margin: 5px 0;
            font-size: 14px;
        }

        .invoice-details-box strong {
            color: #333;
        }

        .total-amount {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin: 15px 0;
        }

        .action-buttons {
            text-align: center;
            margin: 25px 0;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 5px;
        }

        .cta-button.secondary {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .footer {
            background: #525155;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }

        .priority-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #ffbb10;
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #6c757d;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🎓 New Course Registration</h1>
            <p>{{ $studentName }} has registered for {{ $courseTitle }}</p>
            <span class="priority-badge">Action Required</span>
        </div>

        <div class="content">
            <p>Hello Admin,</p>

            <p>A new student has successfully registered for a course. Here are the details:</p>

            <div class="registration-summary">
                <h3>📋 Registration Summary</h3>
                <p><strong>Registration Date:</strong> {{ $registrationDate }}</p>
                <p><strong>Student Name:</strong> {{ $studentName }}</p>
                <p><strong>Course:</strong> {{ $courseTitle }}</p>
                <p><strong>Invoice Number:</strong> {{ $invoiceNumber }}</p>
                <p><strong>Payment Status:</strong> <span class="status-badge">Pending Payment</span></p>
                <div class="total-amount">
                    Total: ₦{{ number_format($totalAmount, 2) }}
                </div>
            </div>

            <div class="student-details">
                <h3>👤 Student Information</h3>
                <p><strong>Full Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone ?? 'Not provided' }}</p>
                @if (!empty($registrationData['company']))
                    <p><strong>Organization:</strong> {{ $registrationData['company'] }}</p>
                @endif
                @if (!empty($registrationData['job_title']))
                    <p><strong>Job Title:</strong> {{ $registrationData['job_title'] }}</p>
                @endif
            </div>

            <div class="course-details">
                <h3>📚 Course Details</h3>
                <p><strong>Course Title:</strong> {{ $course->title }}</p>
                <p><strong>Course Date:</strong> {{ \Carbon\Carbon::parse($course->course_date)->format('M d, Y') }}
                </p>
                @if ($course->location)
                    <p><strong>Location:</strong> {{ $course->location }}</p>
                @endif
                @if ($course->duration)
                    <p><strong>Duration:</strong> {{ $course->duration }}</p>
                @endif
                <p><strong>Course Fee:</strong> ₦{{ number_format($course->price ?? 0, 2) }}</p>
            </div>

            <div class="invoice-details-box">
                <h3>📄 Invoice Information</h3>
                <p><strong>Invoice Number:</strong> {{ $invoiceNumber }}</p>
                <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date->format('M d, Y') }}</p>
                <p><strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}</p>
                <p><strong>Payment Method:</strong> Bank Transfer</p>
                <p><strong>Status:</strong> Awaiting Payment</p>
                <div class="total-amount">
                    Invoice Total: ₦{{ number_format($totalAmount, 2) }}
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ route('course.invoice.show', ['invoiceNumber' => $invoiceNumber]) }}" class="cta-button">
                    📄 View Invoice
                </a>
                <a href="{{ config('app.url') }}/admin" class="cta-button secondary">
                    🔐 Admin Dashboard
                </a>
            </div>

            <p><strong>Next Steps:</strong></p>
            <ul>
                <li>Monitor payment status for this registration</li>
                <li>Follow up with student if payment is not received within 7 days</li>
                <li>Confirm course availability and send confirmation once payment is received</li>
                <li>Add student to course roster and send welcome materials</li>
            </ul>

            <p>For full details and to manage this registration, please log in to your admin dashboard.</p>

            <p>Best regards,<br>
                The AW-Academy System</p>
        </div>

        <div class="footer">
            <p>Albert and Wand Consultancy - AW-Academy</p>
            <p>This is an automated notification from the course registration system.</p>
        </div>
    </div>
</body>

</html>
