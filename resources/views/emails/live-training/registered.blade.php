<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Live Training Registration</title></head>
<body style="margin:0;padding:20px;background:#f8f9fa;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:#333;line-height:1.6;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <div style="background:#ffbb10;padding:28px 30px;"><h1 style="margin:0;font-size:22px;color:#333;">You're registered</h1></div>
        <div style="padding:30px;">
            <p>Dear {{ $registration->participant_name }},</p>
            <p>Thank you for registering. Your place on the live training below is confirmed. We'll email you a reminder 24 hours and 1 hour before it begins.</p>
            @include('emails.live-training._details')
            <p>Kind regards,<br><strong>Albert and Wand Consultancy</strong></p>
        </div>
    </div>
</body>
</html>
