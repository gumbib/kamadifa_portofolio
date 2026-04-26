@extends('frontend.layout.app')

@section('page-title', 'KAMADIFA UMPWR - Portfolio')


@include('frontend.Includes.header')

@section('content')
    <!-- breadcrumb-area -->
    <section class="breadcrumb__wrap">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="breadcrumb__wrap__content">
                        <h2 class="title">Portofolio</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="breadcrumb__wrap__icon">
            {{-- <ul>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon01.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon02.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon03.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon04.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon05.png" alt=""></li>
                <li><img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/breadcrumb_icon06.png" alt=""></li>
            </ul> --}}
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <!-- portfolio-area -->
    <section class="portfolio__inner">
        <div class="container">
            {{-- <div class="row">
                <div class="col-12">
                    <div style="height: 100%; width: 100%;"></div>
                    <div class="portfolio__inner__nav" style="margin-bottom: 0px;">
                        @foreach($categories as $key => $category)
                            <button class="{{$loop->index == 0 ? 'active' : null}}" 
                                    data-filter=".cat-{{$category->id}}">
                                {{$category->category_name}}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div> --}}
            <div class="portfolio__inner__active">
                @foreach($data as $key => $project)
                    <div class="portfolio__inner__item grid-item cat-{{$project->category_id}}" style="margin-bottom: 0% !important; padding-bottom: 0% !important; border: none !important;">
                        <div class="row gx-0 align-items-center">
                            <div class="col-lg-6 col-md-10">
                                <div class="portfolio__inner__thumb" style="margin: 0% !important; padding: 0% !important;">
                                    <a href="{{ route('portfolio-details-page', $project->id) }}">
                                        <img loading="lazy" src="{{ url('uploads/images/portfolio/' . $project->image) }}" 
                                            alt="{{ $project->title }}" 
                                            style="width: 100%; height: 600px; object-fit: cover; object-position: center; border-radius: 5px;margin-top: 80px">
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-10">
                                <div class="portfolio__inner__content">
                                    <h2 class="title"><a href="{{ route('portfolio-details-page', $project->id) }}">{{$project->title}}</a></h2>
                                    
                                    <p>{!! Str::limit(strip_tags($project->description), 200) !!}</p>
                                    
                                    <a href="{{ route('portfolio-details-page', $project->id) }}" class="link">Lihat detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="pagination-wrap">
                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                        <li class="page-item"><a class="page-link" href="#"><i class="far fa-long-arrow-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">...</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="far fa-long-arrow-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>
    <!-- portfolio-area-end -->


    <!-- contact-area -->
    @include('frontend.pages.contact')
    <!-- contact-area-end -->


@endsection

