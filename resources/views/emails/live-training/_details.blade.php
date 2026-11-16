<table style="width:100%;border-collapse:collapse;margin:20px 0;background:#f8f9fa;border-radius:8px;">
    <tr><td style="padding:10px 14px;color:#666;">Training</td><td style="padding:10px 14px;text-align:right;"><strong>{{ $training->title }}</strong></td></tr>
    <tr><td style="padding:10px 14px;color:#666;">Starts</td><td style="padding:10px 14px;text-align:right;"><strong>{{ $training->start_time?->format('l, M d, Y \a\t g:i A') }} ({{ config('app.timezone') }})</strong></td></tr>
    @if ($training->duration)
        <tr><td style="padding:10px 14px;color:#666;">Duration</td><td style="padding:10px 14px;text-align:right;">{{ $training->duration }} minutes</td></tr>
    @endif
</table>
@if ($training->meeting_link)
    <p style="text-align:center;margin:24px 0;">
        <a href="{{ $training->meeting_link }}" style="background:#ffbb10;color:#333;padding:12px 28px;border-radius:6px;text-decoration:none;font-weight:600;">Join Live Training</a>
    </p>
    <p style="font-size:13px;color:#666;">Or copy this link: {{ $training->meeting_link }}</p>
    @if ($training->meeting_password)
        <p style="font-size:13px;color:#666;">Meeting password: {{ $training->meeting_password }}</p>
    @endif
@else
    <p>Your joining link will be shared with you before the session. You can also check <a href="{{ route('live-trainings.show', $training->id) }}">the training page</a>.</p>
@endif
