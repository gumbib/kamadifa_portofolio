<!-- header-area -->
<header>
    <div id="sticky-header" class="menu__area transparent-header">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="mobile__nav__toggler"><i class="fas fa-bars"></i></div>
                    <div class="menu__wrap">
                        <nav class="menu__nav">
                            <div class="logo">
                                <a href="/" class="logo_black">
                                    <img
                                        src="{{ asset('frontend/assets/img/logo/logo_black.png') }}"
                                        alt=""
                                        style="max-width: 80px; height: auto;"
                                    >
                                </a>
                            </div>
                            <div class="navbar__wrap main__menu d-none d-xl-flex">
                                <ul class="navigation">
                                    {{-- 1. HOME TAB --}}
                                    {{-- Aktif jika route bernama 'home' --}}
                                    <li class="{{ Route::is('home') ? 'active' : '' }}">
                                        <a href="{{ route('home') }}">Home</a>
                                    </li>

                                    {{-- 2. ABOUT TAB --}}
                                    {{-- Aktif jika route bernama 'about-full-page' (dari file about.php) --}}
                                    <li class="{{ Route::is('about-full-page') ? 'active' : '' }}">
                                        <a href="{{ route('about-full-page') }}">About</a>
                                    </li>

                                    {{-- 3. PORTFOLIO TAB --}}
                                    {{-- Aktif jika route 'portfolio-full-page' ATAU halaman detail portfolio apapun --}}
                                    <li class="menu-item-has-children {{ Route::is('portfolio-full-page') || Route::is('portfolio-details*') ? 'active' : '' }}">
                                        <a href="#">Portfolio</a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="{{ route('portfolio-full-page') }}">Portfolio</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('portfolio-details-page-latest') }}">Portfolio Details</a>
                                            </li>
                                        </ul>
                                    </li>

                                    {{-- 4. CONTACT TAB --}}
                                    {{-- Aktif jika route bernama 'contact' (dari file contact.php) --}}
                                    <li class="{{ Route::is('contact') ? 'active' : '' }}">
                                        <a href="{{ route('contact') }}">Contact</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="header__btn d-none d-md-block">
                                <a href="/contact" class="btn">Contact me</a>
                            </div>
                        </nav>
                    </div>
                    <!-- Mobile Menu  -->
                    <div class="mobile__menu">
                        <nav class="menu__box">
                            <div class="close__btn"><i class="fal fa-times"></i></div>
                            <div class="nav-logo">
                                <a href="index.html" class="logo_black"><img src="{{asset('frontend')
                                }}/assets/img/logo/logo_black.png" alt=""></a>
                                <!-- <a href="index.html" class="logo_white"><img src="{{asset('frontend')
                                }}/assets/img/logo/logo_white.png" alt=""></a> -->
                            </div>
                            <div class="menu__outer">
                                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                            </div>
                            <div class="social-links">
                                <ul class="clearfix">
                                    <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                                    <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                                    <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                                    <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                                    <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                    <div class="menu__backdrop"></div>
                    <!-- End Mobile Menu -->
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header-area-end -->
