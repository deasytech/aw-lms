<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $certificate->certificate_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            background: linear-gradient(135deg, #fff9e6 0%, #ffffff 50%, #fff9e6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .certificate-container {
            max-width: 900px;
            width: 100%;
            background: white;
            border: 20px solid #ffbb10;
            padding: 60px;
            position: relative;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .certificate-container::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 3px solid #525155;
            pointer-events: none;
        }

        .certificate-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            width: 120px;
            margin-bottom: 20px;
        }

        .certificate-title {
            font-size: 42px;
            color: #525155;
            text-transform: uppercase;
            letter-spacing: 8px;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .certificate-subtitle {
            font-size: 18px;
            color: #ffbb10;
            font-weight: 600;
        }

        .certificate-body {
            text-align: center;
            padding: 40px 0;
        }

        .presented-text {
            font-size: 20px;
            color: #525155;
            margin-bottom: 30px;
            font-style: italic;
        }

        .recipient-name {
            font-size: 48px;
            color: #525155;
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 3px solid #ffbb10;
            display: inline-block;
            padding-bottom: 10px;
        }

        .completion-text {
            font-size: 18px;
            color: #525155;
            margin-bottom: 20px;
        }

        .course-name {
            font-size: 28px;
            color: #ffbb10;
            font-weight: 700;
            margin-bottom: 40px;
        }

        .certificate-details {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            padding-top: 40px;
            border-top: 2px solid #e9ecef;
        }

        .detail-item {
            text-align: center;
        }

        .detail-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .detail-value {
            font-size: 16px;
            color: #525155;
            font-weight: 600;
        }

        .signature-line {
            width: 200px;
            border-bottom: 2px solid #525155;
            margin-bottom: 10px;
        }

        .certificate-code {
            position: absolute;
            bottom: 20px;
            right: 30px;
            font-size: 11px;
            color: #999;
        }

        .seal {
            position: absolute;
            bottom: 80px;
            right: 80px;
            width: 100px;
            height: 100px;
            background: #ffbb10;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
            text-align: center;
            transform: rotate(-15deg);
            box-shadow: 0 5px 15px rgba(255, 187, 16, 0.4);
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .certificate-container {
                border: 15px solid #ffbb10;
                box-shadow: none;
            }

            .no-print {
                display: none;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ffbb10;
            color: #525155;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .print-button:hover {
            background: #525155;
            color: #ffbb10;
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fa-solid fa-print"></i> Print / Save as PDF
    </button>

    <div class="certificate-container">
        <div class="certificate-header">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Albert and Wand Consultancy" class="logo">
            @if ($certificate->certificate_type === 'International Accredited Certificate')
                <h1 class="certificate-title">{{ $certificate->certificate_type }}</h1>
            @else
                <h1 class="certificate-title">Certificate</h1>
                <p class="certificate-subtitle">{{ $certificate->certificate_type }}</p>
            @endif
        </div>

        <div class="certificate-body">
            <p class="presented-text">This is to certify that</p>
            <h2 class="recipient-name">{{ $certificate->user->name }}</h2>
            <p class="completion-text">has successfully completed the course</p>
            <h3 class="course-name">{{ $certificate->course->title }}</h3>

            <p style="color: #525155; font-size: 16px; line-height: 1.8;">
                demonstrating dedication, commitment, and mastery of the subject matter.
                This certificate acknowledges the successful fulfillment of all course requirements.
            </p>
        </div>

        <div class="certificate-details">
            <div class="detail-item">
                <p class="detail-label">Issue Date</p>
                <p class="detail-value">{{ $certificate->issued_at->format('F d, Y') }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Certificate ID</p>
                <p class="detail-value">{{ $certificate->certificate_code }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Authorized Signature</p>
                <div class="signature-line"></div>
                <p class="detail-value">Albert & Wand Consultancy</p>
            </div>
        </div>

        <div class="seal">
            OFFICIAL<br>SEAL
        </div>

        <div class="certificate-code">
            Verify at: {{ url('/certificates/verify/' . $certificate->certificate_code) }}
        </div>
    </div>
</body>

</html>
