@extends('frontend.layout.app')

@section('page-title', 'KAMADIFA UMPWR - Penghargaan & Prestasi')

@include('frontend.Includes.header')

@section('content')

    <!-- breadcrumb-area -->
    <section class="breadcrumb__wrap">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="breadcrumb__wrap__content">
                        <h2 class="title">Penghargaan & Prestasi</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Penghargaan</li>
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

    <!-- awards-area -->
    <section class="portfolio__inner">
        <div class="container">

            @if(count($data) > 0)
            <div class="row justify-content-center">
                @foreach($data as $item)
                <div class="col-lg-6 col-md-6 col-sm-10" style="margin-bottom: 40px;">
                    <div class="about__award__item" style="background: #fff; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); overflow: hidden; height: 100%;">
                        
                        @if($item->image)
                        <div style="width: 100%; height: 280px; overflow: hidden;">
                            <img loading="lazy" src="{{ url('uploads/images/awards/'.$item->image) }}" 
                                 alt="{{ $item->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
                        </div>
                        @endif

                        <div style="padding: 25px 30px;">
                            @if($item->award_date)
                            <span style="display: inline-block; background: #f0f0f0; color: #666; padding: 4px 12px; border-radius: 20px; font-size: 13px; margin-bottom: 12px;">
                                <i class="fal fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($item->award_date)->format('d F Y') }}
                            </span>
                            @endif
                            
                            <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 10px; color: #1a1a2e;">{{ $item->title }}</h4>
                            
                            @if($item->description)
                            <p style="color: #666; font-size: 15px; line-height: 1.7;">
                                {!! Str::limit(strip_tags($item->description), 200) !!}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center" style="padding: 80px 0;">
                        <i class="fas fa-trophy" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                        <h4 style="color: #999; font-weight: 400;">Belum ada data penghargaan.</h4>
                        <p style="color: #bbb;">Data penghargaan dan prestasi akan segera ditambahkan.</p>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </section>
    <!-- awards-area-end -->

    <!-- contact-area -->
    @include('frontend.pages.contact')
    <!-- contact-area-end -->

@endsection
