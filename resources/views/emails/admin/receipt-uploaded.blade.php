<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Payment receipt uploaded</title></head>
<body style="margin:0;padding:20px;background:#f8f9fa;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:#333;line-height:1.6;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <div style="background:#ffbb10;padding:28px 30px;"><h1 style="margin:0;font-size:22px;color:#333;">Payment receipt uploaded</h1></div>
        <div style="padding:30px;">
            <p>A bank transfer receipt is awaiting verification (the customer was told to expect confirmation within 48 hours).</p>
            <table style="width:100%;border-collapse:collapse;margin:20px 0;background:#f8f9fa;">
                <tr><td style="padding:8px 14px;color:#666;">Invoice</td><td style="padding:8px 14px;text-align:right;"><strong>{{ $invoice->invoice_number }}</strong></td></tr>
                <tr><td style="padding:8px 14px;color:#666;">For</td><td style="padding:8px 14px;text-align:right;">{{ $for }}</td></tr>
                <tr><td style="padding:8px 14px;color:#666;">Amount</td><td style="padding:8px 14px;text-align:right;"><strong>{{ $invoice->formatted_total_amount }}</strong></td></tr>
                <tr><td style="padding:8px 14px;color:#666;">Customer</td><td style="padding:8px 14px;text-align:right;">{{ $invoice->customer_name }}</td></tr>
                <tr><td style="padding:8px 14px;color:#666;">Email</td><td style="padding:8px 14px;text-align:right;">{{ $invoice->customer_email }}</td></tr>
                <tr><td style="padding:8px 14px;color:#666;">Phone</td><td style="padding:8px 14px;text-align:right;">{{ $invoice->customer_phone ?: '—' }}</td></tr>
                @if ($invoice->customer_company)
                    <tr><td style="padding:8px 14px;color:#666;">Company</td><td style="padding:8px 14px;text-align:right;">{{ $invoice->customer_company }}</td></tr>
                @endif
            </table>
            <p style="text-align:center;">
                <a href="{{ $receiptUrl }}" style="background:#ffbb10;color:#333;padding:10px 22px;border-radius:6px;text-decoration:none;font-weight:600;">View Receipt</a>
                &nbsp;
                <a href="{{ $adminUrl }}" style="background:#525155;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-weight:600;">Open Invoices</a>
            </p>
            <p style="font-size:13px;color:#666;">Log in to the admin dashboard, then use “Confirm Bank Payment” on the invoice once verified.</p>
        </div>
    </div>
</body>
</html>
