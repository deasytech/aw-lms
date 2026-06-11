<!DOCTYPE html>
<html lang="en">

<head>
    <!--=========== Essential Meta Tags ==========-->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">

    <!--=========== SEO Meta Tags ==========-->
    <meta name="author" content="Albert and Wand Consultancy">
    <meta name="description"
        content="Albert and Wand Consultancy - Premier online learning platform offering high-quality courses in technology, business, and creative skills. Learn from industry experts and advance your career.">
    <meta name="keywords"
        content="online courses, e-learning, education, technology courses, business training, creative skills, professional development, Albert and Wand Consultancy">

    <!--=========== Open Graph Meta Tags ==========-->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Albert and Wand Consultancy - Online Courses & Education Platform">
    <meta property="og:description"
        content="Discover premium online courses at Albert and Wand Consultancy. Learn from industry experts and advance your career with our comprehensive educational programs.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Albert and Wand Consultancy">
    <meta property="og:image" content="{{ asset('assets/images/favicon/android-chrome-512x512.png') }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:locale" content="en_US">

    <!--=========== Twitter Card Meta Tags ==========-->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Albert and Wand Consultancy - Online Courses & Education Platform">
    <meta name="twitter:description"
        content="Discover premium online courses at Albert and Wand Consultancy. Learn from industry experts and advance your career with our comprehensive educational programs.">
    <meta name="twitter:image" content="{{ asset('assets/images/favicon/android-chrome-512x512.png') }}">
    <meta name="twitter:site" content="@AWAcademy">

    <!--=========== Canonical URL ==========-->
    <link rel="canonical" href="{{ url()->current() }}">

    <!--=========== Alternate Languages ==========-->
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}">

    <!--=========== Schema.org Structured Data ==========-->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "Albert and Wand Consultancy",
        "alternateName": "Albert and Wand Consultancy Online Learning Platform",
        "url": "{{ url('/') }}",
        "potentialAction": {
            "@@type": "SearchAction",
            "target": {
                "@@type": "EntryPoint",
                "urlTemplate": "{{ url('/search?q={search_term_string}') }}"
            },
            "query-input": "required name=search_term_string"
        }
    }
    </script>

    <!--=========== Educational Organization Schema ==========-->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "EducationalOrganization",
        "name": "Albert and Wand Consultancy",
        "description": "Premier online learning platform offering high-quality courses in technology, business, and creative skills",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/images/logo/logo.png') }}",
        "sameAs": [
            "https://www.facebook.com/awacademy",
            "https://twitter.com/AWAcademy",
            "https://www.linkedin.com/company/aw-academy",
            "https://www.instagram.com/awacademy"
        ],
        "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "+1-555-123-4567",
            "contactType": "customer service",
            "email": "support@awacademy.com"
        }
    }
    </script>

    <!--============= Page title ============ -->
    <title>Albert and Wand Consultancy - Online Courses & Education Platform</title>

    <!--===== Favicon =====-->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/images/favicon/site.webmanifest') }}">

    <!--===== Preconnect to External Domains =====-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!--===== DNS Prefetch =====-->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <!--===== Bootstrap min.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!--===== All Min Css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!--===== Animate.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!--===== MeanMenu.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
    <!--===== Swiper Bundle.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <!--===== Magnific Popup.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!--===== Text Splitting.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/splitting.css') }}">
    <!--===== Main.css =====-->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>

<body class="bg-white">


    <!--===== Mouse Cursor Start =====-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!--===== Back To Top Start =====-->
    <button id="back-top" class="back-to-top">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    @include('livewire.partials.header')

    {{ $slot }}

    @include('livewire.partials.footer')

    <!--===== All JS Plugins =====-->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <!--===== Bootstrap Js =====-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--===== Waypoints Js =====-->
    <script src="{{ asset('assets/js/jquery.waypoints.js') }}"></script>
    <!--===== Counterup Js =====-->
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <!--===== Viewport Js =====-->
    <script src="{{ asset('assets/js/viewport.jquery.js') }}"></script>
    <!--===== Tilt Js =====-->
    <script src="{{ asset('assets/js/tilt.min.js') }}"></script>
    <!--===== Splitting Animation Js =====-->
    <script src="{{ asset('assets/js/splitting.js') }}"></script>
    <!--===== Swiper Slider Js =====-->
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <!--===== Magnific Js =====-->
    <script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
    <!--===== MeanMenu Js =====-->
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!--===== Wow Animation Js =====-->
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <!--===== Main.js =====-->
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>
