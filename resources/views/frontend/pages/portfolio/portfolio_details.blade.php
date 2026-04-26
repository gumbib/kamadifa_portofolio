@section('PageTitle', $portfolio->title)

<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('PageTitle')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{asset('frontend')}}/assets/img/favicon.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/animate.min.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/slick.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/default.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/style.css">
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/responsive.css">
</head>
<body>

<!-- preloader-start -->
<div id="preloader">
    <div class="rasalina-spin-box"></div>
</div>
<!-- preloader-end -->

<!-- Scroll-top -->
<button class="scroll-top scroll-to-target" data-target="html">
    <i class="fas fa-angle-up"></i>
</button>
<!-- Scroll-top-end-->

<!-- header-area -->
@include('frontend.Includes.header')
<!-- header-area-end -->

<!-- main-area -->
<main>

    <!-- breadcrumb-area -->
    <section class="breadcrumb__wrap">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="breadcrumb__wrap__content">
                        <h2 class="title">Portfolio</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="breadcrumb__wrap__icon">
            <ul>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon01.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon02.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon03.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon04.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon05.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon06.png" alt=""></li>
            </ul>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <!-- portfolio-details-area -->
    <section class="services__details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="services__details__thumb">
                        <img loading="lazy" src="{{ url('uploads/images/portfolio/' . $portfolio->image) }}" 
                            alt="{{ $portfolio->title }}" 
                            style="width: 100%; object-fit: cover;">
                    </div>
                    
                    <div class="services__details__content">
                        <h2 class="title">{{ $portfolio->title }}</h2>
                        
                        <div class="portfolio-description">
                            {!! $portfolio->description !!}
                        </div>
                        
                        </div>
                </div>
                <div class="col-lg-4">
                    <aside class="services__sidebar">
                        <div class="widget">
                            <h5 class="title">Informasi</h5>
                            <ul class="sidebar__contact__info">
                                <li><span>Dibuat Pada :</span> {{ $portfolio->created_at->format('d F Y') }}</li>
                                
                                <li class="cagegory"><span>Kategori :</span>
                                    <a href="#">{{ $portfolio->category->category_name ?? 'Web Development' }}</a>
                                </li>

                                {{-- 
                                <li><span>Location :</span> East Meadow NY 11554</li>
                                <li><span>Client :</span> American</li>
                                <li><span>Project Link :</span> <a href="#">https://www.yournews.com/</a></li> 
                                --}}
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- portfolio-details-area-end -->

    <!-- contact-area -->
    @include('frontend.pages.contact')
    <!-- contact-area-end -->

</main>
<!-- main-area-end -->

@include('frontend.Includes.footer')




<!-- JS here -->
<script src="{{asset('frontend')}}/assets/js/vendor/jquery-3.6.0.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/bootstrap.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/isotope.pkgd.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/imagesloaded.pkgd.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/jquery.magnific-popup.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/element-in-view.js"></script>
<script src="{{asset('frontend')}}/assets/js/slick.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/ajax-form.js"></script>
<script src="{{asset('frontend')}}/assets/js/wow.min.js"></script>
<script src="{{asset('frontend')}}/assets/js/plugins.js"></script>
<script src="{{asset('frontend')}}/assets/js/main.js"></script>
</body>
</html>
