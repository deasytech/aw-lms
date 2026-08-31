<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $lesson->title }} - Slideshow</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1f2937;
        }

        .slide {
            page-break-after: always;
            padding: 40px 56px;
            box-sizing: border-box;
        }

        .slide:last-child {
            page-break-after: auto;
        }

        .slide-title {
            font-size: 22px;
            font-weight: bold;
            color: #111827;
            margin: 0 0 18px 0;
            padding-bottom: 8px;
            border-bottom: 3px solid #fbbf24;
        }

        .slide-content {
            font-size: 13px;
            line-height: 1.6;
        }

        .slide-content ul,
        .slide-content ol {
            margin: 0 0 10px 0;
            padding-left: 20px;
        }

        .slide-content li {
            margin-bottom: 4px;
        }

        .slide-content strong {
            color: #111827;
        }

        .slide-content img {
            display: block;
            max-width: 100%;
            max-height: 620px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    @foreach ($slides as $slide)
        <div class="slide">
            @if (!empty($slide['title']))
                <h1 class="slide-title">{{ $slide['title'] }}</h1>
            @endif
            <div class="slide-content">
                @if (!empty($slide['content_image']))
                    <img src="{{ $slide['content_image'] }}" alt="{{ $slide['title'] ?? '' }}">
                @endif
            </div>
        </div>
    @endforeach
</body>
</html>
