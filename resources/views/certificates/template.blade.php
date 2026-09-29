<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $certificate->certificate_code }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #e9e9ea;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .certificate {
            position: relative;
            width: 1123px;
            height: 794px;
            background: #fcfdfd;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            flex-shrink: 0;
            zoom: var(--scale, 1);
        }

        /* Yellow frame */
        .frame {
            position: absolute;
            top: 60px;
            left: 0;
            right: 0;
            bottom: 60px;
            border: 6px solid #fdc700;
            border-left-width: 0;
        }

        /* Dark corner triangles with yellow diagonal edge */
        .corner {
            position: absolute;
            width: 230px;
            height: 150px;
        }

        .corner.tl {
            top: 60px;
            left: 0;
            background: #45474b;
            clip-path: polygon(0 0, 100% 0, 0 100%);
        }

        .corner.tl::after,
        .corner.br::after {
            content: '';
            position: absolute;
            inset: 0;
            background: #fdc700;
        }

        .corner.tl::after {
            clip-path: polygon(100% 0, 100% 0, 0 100%, 0 calc(100% - 12px));
            transform: translate(-1px, 0);
        }

        .corner.br {
            bottom: 60px;
            right: 0;
            background: #45474b;
            clip-path: polygon(100% 0, 100% 100%, 0 100%);
        }

        .corner.br::after {
            clip-path: polygon(100% 0, 100% 12px, 0 100%, 0 100%);
        }

        .content {
            position: absolute;
            inset: 60px 0;
            padding: 40px 120px 0;
            text-align: center;
        }

        .logo {
            height: 70px;
            margin-bottom: 28px;
        }

        .certificate-title {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 44px;
            line-height: 1.1;
            color: #2f3033;
            text-transform: uppercase;
            font-weight: 500;
            letter-spacing: -1px;
        }

        .certificate-subtitle {
            margin-top: 10px;
            font-size: 14px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #8a6d00;
        }

        .certify {
            margin-top: 36px;
            font-size: 24px;
            color: #45474b;
            font-weight: 300;
        }

        .recipient-name {
            margin: 26px auto 0;
            width: 640px;
            min-height: 54px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #45474b;
            font-size: 36px;
            color: #2f3033;
            font-weight: 600;
        }

        .completed {
            margin-top: 26px;
            font-size: 22px;
            color: #45474b;
            font-weight: 300;
        }

        .course-name {
            margin-top: 4px;
            font-size: 34px;
            color: #2f3033;
            font-weight: 900;
            line-height: 1.2;
        }

        .course-desc {
            margin: 6px auto 0;
            max-width: 620px;
            font-size: 18px;
            color: #45474b;
            font-weight: 300;
            line-height: 1.35;
        }

        .footer {
            position: absolute;
            left: 130px;
            right: 130px;
            bottom: 110px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            text-align: left;
        }

        .date {
            font-size: 22px;
            color: #45474b;
            font-weight: 300;
        }

        .signature {
            width: 380px;
            text-align: center;
            margin-right: 30px;
        }

        .signature-line {
            border-bottom: 1.5px solid #45474b;
            margin-bottom: 6px;
        }

        .signature p {
            font-size: 13px;
            font-weight: 700;
            color: #2f3033;
        }

        .verify {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 22px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #fdc700;
            color: #2f3033;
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
            background: #45474b;
            color: #fdc700;
        }

        body.embed {
            padding: 0;
            background: transparent;
            min-height: 0;
            display: block;
            overflow: hidden;
        }

        body.embed .certificate {
            box-shadow: none;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                display: block;
                min-height: 0;
            }

            .certificate {
                zoom: 1;
                box-shadow: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body @class(['embed' => request()->boolean('embed')])>
    @unless (request()->boolean('embed'))
        <button class="print-button no-print" onclick="window.print()">Print / Save as PDF</button>
    @endunless

    <div class="certificate">
        <div class="frame"></div>
        <div class="corner tl"></div>
        <div class="corner br"></div>

        <div class="content">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Albert & Wand Consultancy" class="logo">

            @php
                $type = $certificate->certificate_type;
                $titleLines = $type === 'International Accredited Certificate'
                    ? ['International Accredited', 'Certificate']
                    : (str_contains($type, ' of ')
                        ? ['Certificate', 'of ' . \Illuminate\Support\Str::after($type, ' of ')]
                        : [$type]);
            @endphp
            <h1 class="certificate-title">{!! implode('<br>', array_map('e', $titleLines)) !!}</h1>

            <p class="certify">This is to certify that</p>
            <h2 class="recipient-name">{{ $certificate->user->name }}</h2>

            <p class="completed">has successfully completed</p>
            <h3 class="course-name">{{ $certificate->course->title }}</h3>
            @if ($certificate->course->duration)
                <p class="course-desc">A {{ $certificate->course->duration }} training programme delivered by Albert &amp; Wand Consultancy and Procurement Services.</p>
            @endif
        </div>

        <div class="footer">
            <div class="date">{{ $certificate->issued_at->format('j F Y') }}</div>
            <div class="signature">
                <div class="signature-line"></div>
                <p>Albert &amp; Wand Consultancy and Procurement Services Ltd</p>
            </div>
        </div>

        <div class="verify">
            Certificate ID: {{ $certificate->certificate_code }} &middot; Verify at {{ url('/certificates/verify/' . $certificate->certificate_code) }}
        </div>
    </div>

    <script>
        (function () {
            var fit = function () {
                var embed = document.body.classList.contains('embed');
                var s = Math.min(1, (window.innerWidth - (embed ? 0 : 32)) / 1123);
                document.querySelector('.certificate').style.setProperty('--scale', s);
            };
            fit();
            window.addEventListener('resize', fit);
        })();
    </script>
</body>

</html>
