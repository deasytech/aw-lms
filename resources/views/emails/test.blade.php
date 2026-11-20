<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email - Resend API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #ffbb10;
            color: #333;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }

        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 0.9em;
        }

        .status-success {
            color: #28a745;
            font-weight: bold;
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>🎉 Test Email Successful!</h1>
        <p>Your Resend API integration is working correctly</p>
    </div>

    <div class="content">
        <h2>Hello from Albert and Wand Consultancy!</h2>

        <p>This is a test email to confirm that your Resend API integration is properly configured and working.</p>

        <div class="info-box">
            <h3>📧 Email Configuration Details:</h3>
            <ul>
                <li><strong>Mailer:</strong> {{ $mailer }}</li>
                <li><strong>From Address:</strong> {{ $from_address }}</li>
                <li><strong>From Name:</strong> {{ $from_name }}</li>
                <li><strong>Timestamp:</strong> {{ $timestamp }}</li>
            </ul>
        </div>

        <p><span class="status-success">✅ Success!</span> Your email configuration is working correctly through Resend
            API.</p>

        <p>You can now send transactional emails, notifications, and other communications through your application.</p>
    </div>

    <div class="footer">
        <p><strong>Albert and Wand Consultancy</strong></p>
        <p>6th floor NumberOne,<br>1, Akin Adesola Street,<br>Victoria Island Lagos.</p>
        <p>Email: info@albertandwandconsultancy.com | Phone: +234 806 841 9080</p>
        <p><em>This email was sent using Resend API</em></p>
    </div>
</body>

</html>
