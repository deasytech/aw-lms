<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Live Training Reminder</title></head>
<body style="margin:0;padding:20px;background:#f8f9fa;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:#333;line-height:1.6;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <div style="background:#ffbb10;padding:28px 30px;">
            <h1 style="margin:0;font-size:22px;color:#333;">{{ $hoursBefore >= 24 ? 'Your live training is tomorrow' : 'Your live training starts in 1 hour' }}</h1>
        </div>
        <div style="padding:30px;">
            <p>Dear {{ $registration->participant_name }},</p>
            @if ($hoursBefore >= 24)
                <p>This is a reminder that you're registered for a live training starting in about 24 hours. Please make a note of the details below.</p>
            @else
                <p>Your live training is about to begin — it starts in about 1 hour. Please use the link below to join.</p>
            @endif
            @include('emails.live-training._details')
            <p>Kind regards,<br><strong>Albert and Wand Consultancy</strong></p>
        </div>
    </div>
</body>
</html>
