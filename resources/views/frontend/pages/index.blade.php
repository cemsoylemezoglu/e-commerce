@extends('frontend.layout.layout')
@section('content')
    <div class="site-blocks-cover" style="background-image: url('{{ $slider && $slider->resim && file_exists(public_path('img/slider/' . $slider->resim)) ? asset('img/slider/' . $slider->resim) : asset('img/slider/default.jpg') }}');" data-aos="fade">
      <div class="container">
        <div class="row align-items-start align-items-md-center justify-content-end">
          <div class="col-md-5 text-center text-md-left pt-5 pt-md-0">
            <h1 class="mb-2">{{ $slider?->isim ?? 'hata' }}</h1>
            <div class="intro-text text-center text-md-left">
              <p class="mb-4">{{ $slider?->icerik ?? '' }}</p>
              <p>
                <a href="{{ url($slider?->link ?? '') }}" class="btn btn-sm btn-primary">Ürünlerimiz</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section site-section-sm site-blocks-1">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up" data-aos-delay="">
            <div class="icon mr-4 align-self-start">
              <span class="{{ $hakkimiz?->text1_icon ?? '' }}"></span>
            </div>
            <div class="text">
              <h2 class="text-uppercase">{{ $hakkimiz?->text1 ?? '' }}</h2>
              <p>{{ $hakkimiz?->icerik ?? '' }}</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up" data-aos-delay="100">
            <div class="icon mr-4 align-self-start">
              <span class="{{ $hakkimiz?->text2_icon ?? '' }}"></span>
            </div>
            <div class="text">
              <h2 class="text-uppercase">{{ $hakkimiz?->text2 ?? '' }}</h2>
              <p>{{ $hakkimiz?->text2_icerik ?? '' }}</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up" data-aos-delay="200">
            <div class="icon mr-4 align-self-start">
              <span class="{{ $hakkimiz?->text3_icon ?? '' }}"></span>
            </div>
            <div class="text">
              <h2 class="text-uppercase">{{ $hakkimiz?->text3 ?? '' }}</h2>
              <p>{{ $hakkimiz?->text3_icerik ?? '' }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section site-blocks-2">
      <div class="container">
        <div class="row">
          <div class="col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0" data-aos="fade" data-aos-delay="">
            <a class="block-2-item" href="{{ route('kadingiyim') }}">
              <figure class="image">
                <img src="images/women.jpg" alt="" class="img-fluid">
              </figure>
              <div class="text">
                <span class="text-uppercase">Giyim</span>
                <h3>Kadın</h3>
              </div>
            </a>
          </div>
          <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0" data-aos="fade" data-aos-delay="100">
            <a class="block-2-item" href="{{ route('cocukgiyim') }}">
              <figure class="image">
                <img src="images/children.jpg" alt="" class="img-fluid">
              </figure>
              <div class="text">
                <span class="text-uppercase">Giyim</span>
                <h3>Çocuk</h3>
              </div>
            </a>
          </div>
          <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0" data-aos="fade" data-aos-delay="200">
            <a class="block-2-item" href="{{ route('erkekgiyim') }}">
              <figure class="image">
                <img src="images/men.jpg" alt="" class="img-fluid">
              </figure>
              <div class="text">
                <span class="text-uppercase">Giyim</span>
                <h3>Erkek</h3>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section block-8">
      <div class="container">
        <div class="row justify-content-center  mb-5">
          <div class="col-md-7 site-section-heading text-center pt-4">
            <h2>Büyük kampanya</h2>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-md-12 col-lg-7 mb-5">
            <a href="#"><img src="images/blog_1.jpg" alt="Image placeholder" class="img-fluid rounded"></a>
          </div>
          <div class="col-md-12 col-lg-5 text-center pl-md-5">
            <h3>Satışta %50 ye varan indirim</h3>

            <p>Yeni sezondaki indirimli ürünleri kaçırmayın</p>
            <p><a href="{{ route('urunlerimiz') }}" class="btn btn-primary btn-sm">İndirimdeki Ürünlerimiz</a></p>
          </div>
        </div>
      </div>
    </div>
@endsection
