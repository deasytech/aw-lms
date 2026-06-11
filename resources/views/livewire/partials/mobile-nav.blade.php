<!--===== Mobilemenu    S T A R T =====-->
<div class="global-menu-wrapper onepage-nav">
    <div class="global-menu-area text-center">
        <button class="global-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href='{{ route('home') }}'>
                <img src="assets/images/logo/logo-home-1.svg" alt="logo">
            </a>
        </div>
        <nav class="global-mobile-menu">
            <ul>
                <li class="menu-item-has-children">
                    <a class='active' href='{{ route('home') }}'>Home</a>
                </li>
                <li>
                    <a href='{{ route('about') }}'>About Us</a>
                </li>
                <li class="menu-item-has-children">
                    <a href='{{ route('courses.index') }}'>Courses</a>
                </li>
                <li><a href='{{ route('contact') }}'>Contact</a></li>
            </ul>
        </nav>
    </div>
</div>
