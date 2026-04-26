<section class="portfolio">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
                <div class="section__title text-center">
                    <span class="sub-title">Portfolio</span>
                    <h2 class="title">Kegiatan Kami</h2>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12">
                <ul class="nav nav-tabs portfolio__nav" id="portfolioTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button"
                                role="tab" aria-controls="all" aria-selected="true">Semua</button>
                    </li>

                    @foreach($categories as $cat)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cat-{{$cat->id}}-tab" data-bs-toggle="tab" 
                                data-bs-target="#cat-{{$cat->id}}" type="button" role="tab" 
                                aria-controls="cat-{{$cat->id}}" aria-selected="false">
                            {{ $cat->category_name }}
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content" id="portfolioTabContent">
        
        <div class="tab-pane show active" id="all" role="tabpanel" aria-labelledby="all-tab">
            <div class="container">
                <div class="row gx-0 justify-content-center">
                    <div class="col">
                        <div class="portfolio__active">
                            
                            @foreach($portfolios as $item)
                            <div class="portfolio__item">
                                <div class="portfolio__thumb">
                                    <img loading="lazy" src="{{ url('uploads/images/portfolio/'.$item->image) }}" 
                                        alt="{{ $item->title }}" 
                                        style="width: 100%; height: 480px; object-fit: cover; object-position: center;">
                                </div>
                                <div class="portfolio__overlay__content">
                                    <span>{{ $item->category->category_name ?? 'Kegiatan' }}</span>
                                    <h4 class="title"><a href="{{ route('portfolio-details-page', $item->id) }}">{{ $item->title }}</a></h4>
                                    <a href="{{ route('portfolio-details-page', $item->id) }}" class="link">Lihat Lebih Detail</a>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>

        @foreach($categories as $cat)
        <div class="tab-pane" id="cat-{{$cat->id}}" role="tabpanel" aria-labelledby="cat-{{$cat->id}}-tab">
            <div class="container">
                <div class="row gx-0 justify-content-center">
                    <div class="col">
                        <div class="portfolio__active">
                            
                            @php
                                $catProjects = $portfolios->where('category_id', $cat->id);
                            @endphp

                            @if($catProjects->count() > 0)
                                @foreach($catProjects as $item)
                                <div class="portfolio__item">
                                    <div class="portfolio__thumb">
                                        <img loading="lazy" src="{{ url('uploads/images/portfolio/'.$item->image) }}" 
                                            alt="{{ $item->title }}" 
                                            style="width: 100%; height: 480px; object-fit: cover; object-position: center;">
                                    </div>
                                    <div class="portfolio__overlay__content">
                                        <span>{{ $cat->category_name }}</span>
                                        <h4 class="title"><a href="{{ route('portfolio-details-page', $item->id) }}">{{ $item->title }}</a></h4>
                                        <a href="{{ route('portfolio-details-page', $item->id) }}" class="link">Lihat Detail</a>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-center mt-4">Belum ada dokumentasi untuk kategori ini.</p>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</section>