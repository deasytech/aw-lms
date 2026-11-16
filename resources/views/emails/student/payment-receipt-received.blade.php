<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt Received</title>
</head>
<body style="margin:0;padding:20px;background:#f8f9fa;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:#333;line-height:1.6;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <div style="background:#ffbb10;padding:28px 30px;">
            <h1 style="margin:0;font-size:22px;color:#333;">Payment Receipt Received</h1>
        </div>
        <div style="padding:30px;">
            <p>Dear {{ $invoice->customer_name }},</p>
            <p>Thank you for submitting your payment evidence. We confirm that we have <strong>successfully received your payment receipt</strong> for invoice <strong>{{ $invoice->invoice_number }}</strong>.</p>
            <table style="width:100%;border-collapse:collapse;margin:20px 0;background:#f8f9fa;border-radius:8px;">
                <tr><td style="padding:10px 14px;color:#666;">Invoice number</td><td style="padding:10px 14px;text-align:right;"><strong>{{ $invoice->invoice_number }}</strong></td></tr>
                <tr><td style="padding:10px 14px;color:#666;">Amount</td><td style="padding:10px 14px;text-align:right;"><strong>{{ $invoice->formatted_total_amount }}</strong></td></tr>
                <tr><td style="padding:10px 14px;color:#666;">Status</td><td style="padding:10px 14px;text-align:right;"><strong>Pending verification</strong></td></tr>
            </table>
            <p>Your payment is now <strong>pending verification</strong>. Our team will review it and you will receive confirmation within <strong>48 hours</strong>.</p>
            <p>If you have any questions, contact us at <a href="mailto:info@albertandwandconsultancy.com">info@albertandwandconsultancy.com</a>.</p>
            <p>Kind regards,<br><strong>Albert and Wand Consultancy</strong></p>
        </div>
    </div>
</body>
</html>
