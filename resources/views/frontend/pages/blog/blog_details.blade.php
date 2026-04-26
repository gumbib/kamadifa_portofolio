@extends('frontend.layout.app')

@section('page-title', $blog->title)

@include('frontend.Includes.header')

@section('content')
<main>

    <section class="breadcrumb__wrap">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="breadcrumb__wrap__content">
                        <h2 class="title">{{ Str::limit($blog->title, 30) }}</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('blog.list') }}">Berita</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Details</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="standard__blog blog__details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="standard__blog__post">
                        
                        <div class="standard__blog__thumb">
                            <img loading="lazy" src="{{ url('uploads/images/blog/'.$blog->image) }}" 
                                 alt="{{ $blog->title }}"
                                 style="width: 100%; max-height: 500px; object-fit: cover;">
                        </div>

                        <div class="blog__details__content services__details__content">
                            
                            <ul class="blog__post__meta">
                                <li><i class="fal fa-calendar-alt"></i> {{ $blog->created_at->format('d F Y') }}</li>
                                <li><i class="fal fa-user"></i> {{ optional($blog->user)->name ?? 'Admin' }}</li>
                            </ul>

                            <h2 class="title">{{ $blog->title }}</h2>

                            <div class="entry-content">
                                {!! $blog->post_description !!}
                            </div>
                            
                        </div>

                        <div class="blog__details__bottom">
                            <ul class="blog__details__social">
                                <li class="title">Share :</li>
                                <li class="social-icons">
                                    <a href="#"><i class="fab fa-facebook"></i></a>
                                    <a href="#"><i class="fab fa-twitter-square"></i></a>
                                    <a href="#"><i class="fab fa-linkedin"></i></a>
                                </li>
                            </ul>
                        </div>
                        
                        </div>
                </div>

                <div class="col-lg-4">
                    <aside class="blog__sidebar">
                        
                        <div class="widget">
                            <h4 class="widget-title">Berita Terbaru</h4>
                            <ul class="rc__post">
                                @foreach($recent_blogs as $recent)
                                <li class="rc__post__item">
                                    <div class="rc__post__thumb">
                                        <a href="{{ route('blog.details', $recent->id) }}">
                                            <img loading="lazy" src="{{ url('uploads/images/blog/'.$recent->image) }}" 
                                                 alt="{{ $recent->title }}"
                                                 style="width: 90px; height: 90px; object-fit: cover;">
                                        </a>
                                    </div>
                                    <div class="rc__post__content">
                                        <h5 class="title">
                                            <a href="{{ route('blog.details', $recent->id) }}">
                                                {{ Str::limit($recent->title, 40) }}
                                            </a>
                                        </h5>
                                        <span class="post-date"><i class="fal fa-calendar-alt"></i> {{ $recent->created_at->format('d F Y') }}</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="widget">
                            <h4 class="widget-title">Kategori</h4>
                            <ul class="sidebar__cat">
                                @foreach($categories as $cat)
                                <li class="sidebar__cat__item">
                                    <a href="#">{{ $cat->name }}</a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                    </aside>
                </div>
            </div>
        </div>
    </section>
    @include('frontend.pages.contact')

</main>
@endsection