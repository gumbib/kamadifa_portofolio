@php use App\Models\aboutModel; @endphp
@php
$data = aboutModel::all()->first();
@endphp

@if($data)
<section id="aboutSection" class="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                    <img loading="lazy" style="height: 543px; width: 660px" src="{{url('uploads/images/about/' . $data->about_image)}}"
                         alt="about
                    image">
            </div>
            <div class="col-lg-6">
                <div class="about__content">
                    <div class="section__title">
                        <span class="sub-title">About me</span>
                        <h2 class="title">{{$data->title}}</h2>
                    </div>
                    <div class="about__exp">
                        <div class="about__exp__icon">
                            <img loading="lazy" src="{{asset('frontend')}}/assets/img/icons/about_icon.png" alt="">
                        </div>
                        <div class="about__exp__content">
                            <p> {{$data->sub_title}} </p>
                        </div>
                    </div>
                    <p class="desc">{{$data->description}} </p>

                </div>
            </div>
        </div>
    </div>
</section>
@else
<section id="aboutSection" class="about">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section__title">
                    <span class="sub-title">About</span>
                    <h2 class="title">Tentang Kami</h2>
                </div>
                <p>Informasi tentang kami belum diatur. Silakan tambahkan melalui admin dashboard.</p>
            </div>
        </div>
    </div>
</section>
@endif
