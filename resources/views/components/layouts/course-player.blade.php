<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    <style>
        @keyframes flipbook-flip-left {
            0%   { transform: perspective(800px) rotateY(0deg); opacity: 1; }
            50%  { transform: perspective(800px) rotateY(-90deg); opacity: 0.4; }
            100% { transform: perspective(800px) rotateY(0deg); opacity: 1; }
        }
        @keyframes flipbook-flip-right {
            0%   { transform: perspective(800px) rotateY(0deg); opacity: 1; }
            50%  { transform: perspective(800px) rotateY(90deg); opacity: 0.4; }
            100% { transform: perspective(800px) rotateY(0deg); opacity: 1; }
        }
        .flipbook-flip-left  { animation: flipbook-flip-left  0.36s ease-in-out; }
        .flipbook-flip-right { animation: flipbook-flip-right 0.36s ease-in-out; }
    </style>
</head>

<body class="bg-white overflow-hidden">
    {{ $slot }}
    @fluxScripts
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        function pdfFlipbook(pdfUrl) {
            // Stored outside Alpine's reactive data so it is never wrapped in a Proxy.
            // PDF.js uses private class fields (#d etc.) that break when accessed through a Proxy.
            let _pdfDoc = null;

            return {
                url: pdfUrl,
                currentPage: 1,
                totalPages: 0,
                rendering: false,

                async init() {
                    if (!this.url) return;
                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                    window.addEventListener('resize', () => {
                        this.renderPage(this.currentPage);
                    });

                    try {
                        _pdfDoc = await pdfjsLib.getDocument(this.url).promise;
                        this.totalPages = _pdfDoc.numPages;
                        await this.renderPage(this.currentPage);
                    } catch (e) {
                        console.error('PDF load error:', e);
                    }
                },

                async renderPage(num) {
                    if (!_pdfDoc || this.rendering) return;
                    this.rendering = true;
                    const page = await _pdfDoc.getPage(num);
                    const canvas = this.$refs.pdfCanvas;
                    const ctx = canvas.getContext('2d');
                    const baseViewport = page.getViewport({ scale: 1 });

                    const containerWidth = canvas.parentElement.clientWidth || 700;
                    const scale = Math.min(containerWidth / baseViewport.width, 2);

                    const viewport = page.getViewport({ scale });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    await page.render({ canvasContext: ctx, viewport }).promise;
                    this.rendering = false;
                },

                async flipTo(num, direction) {
                    if (this.rendering) return;
                    const canvas = this.$refs.pdfCanvas;
                    const anim = direction === 'forward' ? 'flipbook-flip-left' : 'flipbook-flip-right';
                    canvas.classList.add(anim);
                    await new Promise(r => setTimeout(r, 180));
                    this.currentPage = num;
                    await this.renderPage(num);
                    canvas.classList.remove(anim);
                },

                async prevPage() {
                    if (this.currentPage <= 1 || this.rendering) return;
                    await this.flipTo(this.currentPage - 1, 'backward');
                },

                async nextPage() {
                    if (this.currentPage >= this.totalPages || this.rendering) return;
                    await this.flipTo(this.currentPage + 1, 'forward');
                },
            };
        }
    </script>
</body>

</html>
