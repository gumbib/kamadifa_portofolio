@extends('frontend.layout.app')

@section('page-title', 'KAMADIFA UMPWR - Blog')

@include('frontend.Includes.header')

@section('content')
<main>

    <section class="breadcrumb__wrap">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="breadcrumb__wrap__content">
                        <h2 class="title">Artikel Terbaru</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Berita</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="standard__blog">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    
                    @if(count($data) > 0)
                        @foreach($data as $item)
                        <div class="standard__blog__post">
                            <div class="standard__blog__thumb">
                                <a href="{{ route('blog.details', $item->id) }}">
                                    <img loading="lazy" src="{{ url('uploads/images/blog/'.$item->image) }}" 
                                         alt="{{ $item->title }}"
                                         style="width: 100%; height: 400px; object-fit: cover;">
                                </a>
                                <a href="{{ route('blog.details', $item->id) }}" class="blog__link">
                                    <i class="far fa-long-arrow-right"></i>
                                </a>
                            </div>
                            <div class="standard__blog__content">
                                <h2 class="title">
                                    <a href="{{ route('blog.details', $item->id) }}">{{ $item->title }}</a>
                                </h2>
                                
                                <p>{!! Str::limit(strip_tags($item->post_description), 200) !!}</p>
                                
                                <ul class="blog__post__meta">
                                    <li><i class="fal fa-calendar-alt"></i> {{ $item->created_at->format('d F Y') }}</li>
                                    <li><i class="fal fa-user"></i> {{ optional($item->user)->name ?? 'Admin' }}</li>
                                </ul>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="alert alert-info">Belum ada artikel yang diposting.</div>
                    @endif

                    </div>

                <div class="col-lg-4">
                    <aside class="blog__sidebar">
                        
                        <div class="widget">
                            <form action="{{ route('blog.list') }}" method="GET" class="search-form">
                                <input type="text" name="q" placeholder="Search" value="{{ $searchQuery ?? '' }}">
                                <button type="submit"><i class="fal fa-search"></i></button>
                            </form>
                        </div>

                        <div class="widget">
                            <h4 class="widget-title">Berita Terbaru</h4>
                            <ul class="rc__post">
                                @foreach($data->take(5) as $recent)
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