<section class="blog">
    <div class="container">
        <div class="row gx-0 justify-content-center">

            @foreach($blogs as $item)
            <div class="col-lg-4 col-md-6 col-sm-9">
                <div class="blog__post__item">
                    <div class="blog__post__thumb">
                        <a href="{{ route('blog.details', $item->id) }}">
                            <img loading="lazy" src="{{ url('uploads/images/blog/'.$item->image) }}" 
                                 alt="{{ $item->title }}"
                                 style="width: 100%; height: 250px; object-fit: cover;">
                        </a>
                        <div class="blog__post__tags">
                            <a href="#">{{ $item->category->blog_category_name ?? 'Blog' }}</a>
                        </div>
                    </div>
                    <div class="blog__post__content">
                        <span class="date">{{ $item->created_at->format('d F Y') }}</span>
                        
                        <h3 class="title">
                            <a href="{{ route('blog.details', $item->id) }}">
                                {{ \Illuminate\Support\Str::limit($item->title, 50) }}
                            </a>
                        </h3>
                        
                        <a href="{{ route('blog.details', $item->id) }}" class="read__more">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        <div class="blog__button text-center">
            <a href="{{ route('blog.list') }}" class="btn">Lihat Semua Berita</a>
        </div>
    </div>
</section>