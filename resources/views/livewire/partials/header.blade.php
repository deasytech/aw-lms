<!--===== Header Section    S T A R T =====-->
<style>
    .header-logo img {
        height: 70px;
    }

    .menu-underline {
        /**text-decoration: underline !important;*/
        background-color: #ffbb10;
        padding: 2px 10px;
        text-underline-offset: 4px;
    }

    /* Active menu item styling with yellow bottom border */
    .main-menu ul li a.active,
    .main-menu3 ul li a.active,
    .global-mobile-menu ul li a.active {
        border-bottom: 3px solid #ffffff;
        padding-bottom: 2px;
        color: #ffffff;
    }

    /* Ensure consistent styling for mobile menu */
    .global-mobile-menu ul li a.active {
        display: inline-block;
        margin-bottom: 5px;
        color: #ffbb10;
        border-bottom-color: #ffbb10;
    }

    @media (max-width: 1199px) {
        .global-header .menu-area .row {
            flex-wrap: nowrap;
            --bs-gutter-y: 0;
        }

        .global-header .menu-area .row > .col-auto {
            margin-top: 0;
        }

        .global-header .menu-area .row > .col-auto:last-child {
            display: none;
        }

        .global-header .menu-area .row > .col-auto:nth-child(2) {
            margin-left: auto;
        }

        .header-logo img {
            height: 44px;
        }

        .header-layout1 .menu-area .header-logo,
        .header-layout3 .menu-area .header-logo {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .mouse-cursor {
            display: none !important;
        }
    }

    .drawer-auth {
        margin: 24px 20px 0;
        padding-top: 20px;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    .drawer-auth .drawer-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px 20px;
        border: 0;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        background-color: #ffbb10;
        color: #1a1a1a;
    }

    .drawer-auth .drawer-btn.logout {
        margin-top: 10px;
    }

    .logout {
        background-color: #ff0000 !important;
        color: #ffffff !important;
    }
</style>

<!--===== Mobilemenu    S T A R T =====-->
<div class="global-menu-wrapper onepage-nav">
    <div class="global-menu-area text-center">
        <button class="global-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href='{{ route('home') }}'>
                <img src="{{ asset('assets/images/logo/logo-white.png') }}" style="height: 50px" alt="logo">
            </a>
        </div>
        <nav class="global-mobile-menu">
            <ul>
                <li>
                    <a class='{{ request()->routeIs('home') ? 'active' : '' }}' href='{{ route('home') }}'>Home</a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href='{{ route('about') }}'>About
                        Us</a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('services') ? 'active' : '' }}" href='{{ route('services') }}'>Our
                        Services</a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('courses.index') ? 'active' : '' }} underline"
                        href='{{ route('courses.index') }}'>Learning</a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                        href='{{ route('contact') }}'>Contact</a>
                </li>
            </ul>
        </nav>
        <div class="drawer-auth">
            @auth
                <a class="drawer-btn" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-user me-1"></i>Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="drawer-btn logout">
                        <i class="fa-solid fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            @else
                <a class="drawer-btn" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</div>

<header class="global-header @if (request()->routeIs('home')) header-layout1 @else header-layout3 @endif">
    @if (!request()->routeIs('home'))
        <div class="container-1680">
            <div class="header-top-area">
                <div class="container-1680">
                    <div class="header-top-wrapper">
                        <div class="content">
                            <ul>
                                <li>
                                    <i class="fa-solid fa-envelope"></i>
                                    <a
                                        href="mailto:info@albertandwandconsultancy.com">info@albertandwandconsultancy.com</a>
                                </li>
                                <li>
                                    <i class="fa-solid fa-phone-volume"></i>
                                    <a class="js-tel-link" href="tel:+2347035571646">+234 703 557 1646</a>
                                </li>
                            </ul>
                        </div>
                        <!--<div class="social-content">
                            <div class="title">Follow Us:</div>
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
                            </ul>
                        </div>-->
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="sticky-wrapper2 @if (!request()->routeIs('home')) white-bg @endif">
        <!--=====Main Menu Area -->
        <div class="container-1520">
            <div class="menu-area">
                <div class="row gy-5 align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href='{{ route('home') }}'>
                                @if (request()->routeIs('home'))
                                    <img src="{{ asset('assets/images/logo/logo-white.png') }}" alt="logo">
                                @else
                                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="logo">
                                @endif
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <nav
                            class="@if (request()->routeIs('home')) main-menu @else main-menu3 @endif d-none d-xl-inline-block">
                            <ul>
                                <li>
                                    <a class='{{ request()->routeIs('home') ? 'active' : '' }}'
                                        href='{{ route('home') }}'>Home</a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('about') ? 'active' : '' }}"
                                        href='{{ route('about') }}'>About Us</a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('services') ? 'active' : '' }} underline"
                                        href='{{ route('services') }}'>Our Services</a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('courses.index') ? 'active' : '' }} menu-underline"
                                        href='{{ route('courses.index') }}'>Learning</a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                                        href='{{ route('contact') }}'>Contact</a>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-button d-flex d-xl-none">
                            <button type="button" class="global-menu-toggle sidebar-btn">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-option d-flex align-items-center gap-2">
                            @auth
                                <a class="theme-btn style1" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-user me-1"></i>Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                                    @csrf
                                    <button type="submit" class="theme-btn style1 border-0 logout">
                                        <i class="fa-solid fa-sign-out-alt me-1"></i>Logout
                                    </button>
                                </form>
                            @else
                                <a class="theme-btn login style1" href="{{ route('login') }}">Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('a.js-tel-link').forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (window.matchMedia('(min-width: 768px)').matches) {
                    event.preventDefault();
                }
            });
        });
    });
</script>
