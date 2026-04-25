@extends('frontend.layout.layout')
@section('content')

    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href="{{ route('anasayfa') }}">Ana Sayfa</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">{{$urunler->kategori->icerik}}</strong></div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
<div class="row">
<div class="col-lg-12">
@if (session()->get('success'))
<div class="alert alert-success">{{session()->get('success')}}</div>
@endif
</div>
</div>

        <div class="row">
          <div class="col-md-6">
            <div class="position-relative">
              @if($urunler->resim && file_exists(public_path('img/urunler/' . $urunler->resim)))
                <img src="{{ asset('img/urunler/' . $urunler->resim) }}" alt="Ürün Detay Resmi" class="img-fluid">
              @else
                <div style="width: 100%; height: 400px; background: #f8f9fa; border: 1px solid #dee2e6; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                  <i class="fas fa-image" style="font-size: 5rem;"></i>
                </div>
              @endif
              <div class="position-absolute" style="top: 10px; right: 10px;">
                @auth
                  <button class="btn btn-sm btn-outline-danger favori-btn" data-urun-id="{{$urunler->id}}" style="border-radius: 50%; width: 40px; height: 40px; padding: 0;">
                    <i class="icon-heart-o favori-icon" data-urun-id="{{$urunler->id}}"></i>
                  </button>
                @else
                  <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger" style="border-radius: 50%; width: 40px; height: 40px; padding: 0;">
                    <i class="icon-heart-o"></i>
                  </a>
                @endauth
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <h2 class="text-black">{{ $urunler->isim }}</h2>
            <p>{{ $urunler->icerik ?? '' }}</p>

            <p><strong class="text-primary h4">{{ number_format($urunler->price, 2, ',', '.') }} ₺</strong></p>
              <form action="{{route('sepet.ekle')}}" method="POST">
                @csrf
                <input type="hidden" name="urun_id" value="{{$urunler->id}}">
           <div class="mb-1 d-flex">

               <label for="option-xs" class="d-flex mr-3 mb-3">
                <span class="d-inline-block mr-2" style="top:-2px; position: relative;"><input type="radio" id="option-xs" name="beden" {{$urunler->beden == 'XS' ? 'checked' : ''}} value="XS"></span> <span class="d-inline-block text-black">XS</span>
              </label>
              <label for="option-s" class="d-flex mr-3 mb-3">
                <span class="d-inline-block mr-2" style="top:-2px; position: relative;"><input type="radio" id="option-s" name="beden" {{$urunler->beden == 'S' ? 'checked' : ''}} value="S"></span> <span class="d-inline-block text-black">S</span>
              </label>
              <label for="option-m" class="d-flex mr-3 mb-3">
                <span class="d-inline-block mr-2" style="top:-2px; position: relative;"><input type="radio" id="option-m" name="beden" {{$urunler->beden == 'M' ? 'checked' : ''}} value="M"></span> <span class="d-inline-block text-black">M</span>
              </label>
              <label for="option-l" class="d-flex mr-3 mb-3">
                <span class="d-inline-block mr-2" style="top:-2px; position: relative;"><input type="radio" id="option-l" name="beden" {{$urunler->beden == 'L' ? 'checked' : ''}} value="L"></span> <span class="d-inline-block text-black">L</span>
              </label>
              <label for="option-xxl" class="d-flex mr-3 mb-3">
                <span class="d-inline-block mr-2" style="top:-2px; position: relative;"><input type="radio" id="option-xxl" name="beden" {{$urunler->beden == 'XXL' ? 'checked' : ''}} value="XXL"></span> <span class="d-inline-block text-black">XXL</span>
              </label>

            </div>

            <div class="mb-5">
              <div class="input-group mb-3" style="max-width: 120px;">
              <div class="input-group-prepend">
                <button class="btn btn-outline-primary js-btn-minus" type="button">&minus;</button>
              </div>
              <input type="text" class="form-control text-center" value="1" name="qty" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
              <div class="input-group-append">
                <button class="btn btn-outline-primary js-btn-plus" type="button">&plus;</button>
              </div>
            </div>

            </div>
            <p><button type="submit"  class="buy-now btn btn-sm btn-primary">Sepete Ekle</button></p>
            </form>
          </div>
        </div>
      </div>
    </div>
@if (!empty($urunlerim) && $urunlerim->count() > 0)
    <div class="site-section block-3 site-blocks-2 bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-7 site-section-heading text-center pt-4">
            <h2>Diğer Ürünlerimiz</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="nonloop-block-3 owl-carousel">

            @foreach ($urunlerim as $urun)
            <div class="item">
                <div class="block-4 text-center">
                  <figure class="block-4-image">
                    <img src="{{ asset($urun->resim) }}" alt="{{$urun->isim}}" class="img-fluid">
                  </figure>
                  <div class="block-4-text p-4">
                    <h3><a href="{{route('urundetay',$urun->slug)}}">{{$urun->isim}}</a></h3>

                    <p class="text-primary font-weight-bold">{{ number_format($urun->price, 2, ',', '.') }} ₺</p>
                  </div>
                </div>
              </div>
            @endforeach





            </div>
          </div>
        </div>
      </div>
    </div>
@endif
@endsection

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Favori durumunu kontrol et
    var urunId = {{ $urunler->id }};
    kontrolFavori(urunId);

    // Favori ekleme/çıkarma
    $('.favori-btn').click(function(e) {
        e.preventDefault();
        var urunId = $(this).data('urun-id');
        var $btn = $(this);
        var $icon = $btn.find('.favori-icon');
        
        if ($icon.hasClass('icon-heart-o')) {
            // Favorilere ekle
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('favori.ekle') }}",
                type: "POST",
                data: {
                    urun_id: urunId
                },
                success: function(response) {
                    if (response.success) {
                        $icon.removeClass('icon-heart-o').addClass('icon-heart');
                        $btn.removeClass('btn-outline-danger').addClass('btn-danger');
                        // Favori sayısını güncelle
                        if (typeof window.favoriSayisiniGuncelle === 'function') {
                            window.favoriSayisiniGuncelle();
                        }
                    }
                },
                error: function() {
                    alert('Bir hata oluştu!');
                }
            });
        } else {
            // Favorilerden çıkar
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('favori.cikar') }}",
                type: "POST",
                data: {
                    urun_id: urunId
                },
                success: function(response) {
                    if (response.success) {
                        $icon.removeClass('icon-heart').addClass('icon-heart-o');
                        $btn.removeClass('btn-danger').addClass('btn-outline-danger');
                        // Favori sayısını güncelle
                        if (typeof window.favoriSayisiniGuncelle === 'function') {
                            window.favoriSayisiniGuncelle();
                        }
                    }
                },
                error: function() {
                    alert('Bir hata oluştu!');
                }
            });
        }
    });

    function kontrolFavori(urunId) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('favori.kontrol') }}",
            type: "POST",
            data: {
                urun_id: urunId
            },
            success: function(response) {
                if (response.success && response.favori) {
                    $('.favori-btn[data-urun-id="' + urunId + '"]').find('.favori-icon').removeClass('icon-heart-o').addClass('icon-heart');
                    $('.favori-btn[data-urun-id="' + urunId + '"]').removeClass('btn-outline-danger').addClass('btn-danger');
                }
            }
        });
    }
});
</script>
@endsection
