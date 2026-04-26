<!-- header-area -->
<header>
    <div id="sticky-header" class="menu__area transparent-header">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="menu__wrap">
                        <nav class="menu__nav">
                            <div class="logo">
                                <a href="/" class="logo_black">
                                    <img loading="lazy"                                         src="{{ asset('frontend/assets/img/logo/logo_black.png') }}"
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
                                        <a href="{{ route('home') }}">{{ __('messages.home') }}</a>
                                    </li>

                                    {{-- 2. ABOUT TAB --}}
                                    {{-- Aktif jika route bernama 'about-full-page' --}}
                                    <li class="{{ Route::is('about-full-page') ? 'active' : '' }}">
                                        <a href="{{ route('about-full-page') }}">{{ __('messages.about') }}</a>
                                    </li>

                                    {{-- 3. PORTFOLIO TAB --}}
                                    {{-- Aktif jika route 'portfolio-full-page' ATAU halaman detail portfolio apapun --}}
                                    <li class="{{ Route::is('portfolio-full-page') || Route::is('portfolio-details*') ? 'active' : '' }}">
                                        <a href="{{ route('portfolio-full-page') }}">{{ __('messages.portfolio') }}</a>
                                    </li>

                                    {{-- 4. BERITA TAB --}}
                                    {{-- Aktif jika route bernama 'blog.list' (dari file blog.php) --}}
                                    <li class="{{ Route::is('blog.list') ? 'active' : '' }}">
                                        <a href="{{ route('blog.list') }}">{{ __('messages.blog') }}</a>
                                    </li>

                                    {{-- 5. PENGHARGAAN TAB --}}
                                    {{-- Aktif jika route bernama 'award.list' (dari file award.php) --}}
                                    <li class="{{ Route::is('award.list') ? 'active' : '' }}">
                                        <a href="{{ route('award.list') }}">{{ __('messages.awards') }}</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="header__action d-flex align-items-center">
                                <div class="header__btn d-none d-md-block" style="margin-right: 20px;">
                                    <a href="/contact" class="btn">{{ __('messages.contact') }}</a>
                                </div>
                                <div class="mobile__nav__toggler"><i class="fas fa-bars"></i></div>
                            </div>
                        </nav>
                    </div>
                    <!-- Mobile Menu  -->
                    <div class="mobile__menu">
                        <nav class="menu__box">
                            <div class="close__btn"><i class="fal fa-times"></i></div>
                            <div class="nav-logo">
                                <a href="index.html" class="logo_black"><img loading="lazy" src="{{asset('frontend')
                                }}/assets/img/logo/logo_black.png" alt=""></a>
                                <!-- <a href="index.html" class="logo_white"><img loading="lazy" src="{{asset('frontend')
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
