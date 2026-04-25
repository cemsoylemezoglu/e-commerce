@extends('frontend.layout.layout')
@section('content')

    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href="{{route('anasayfa')}}">Ana sayfa</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">Alışveriş</strong></div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">

        <div class="row mb-5">
          <div class="col-md-9 order-2">

            <div class="row">
              <div class="col-md-12 mb-5">
                <div class="float-md-left mb-4"><h2 class="text-black h5">Ürünler</h2></div>
                <div class="d-flex">
                  <div class="dropdown mr-1 ml-md-auto">

                  </div>
                </div>
              </div>
            </div>

    <div class="row">
<div class="col-lg-12">
@if (session()->get('success'))
<div class="alert alert-success">{{session()->get('success')}}</div>
@endif
</div>
</div>

            <div class="row mb-5 productContent">

 @include('frontend.ajax.productList')






            </div>
            <div class="row paginateButtons" data-aos="fade-up">
                {{$urunler->withQueryString()->links('pagination::bootstrap-4')}}

            {{--  <div class="col-md-12 text-center">
                <div class="site-block-27">
                  <ul>
                    <li><a href="#">&lt;</a></li>
                    <li class="active"><span>1</span></li>
                    <li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>
                    <li><a href="#">4</a></li>
                    <li><a href="#">5</a></li>
                    <li><a href="#">&gt;</a></li>
                  </ul>
                </div>
              </div>--}}
            </div>
          </div>

          <div class="col-md-3 order-1 mb-5 mb-md-0">
            <div class="border p-4 rounded mb-4">
              <h3 class="mb-3 h6 text-uppercase text-black d-block">Kategoriler</h3>
              <ul class="list-unstyled mb-0">
            @if (!empty($anakategoriler) && $anakategoriler->count()>0 )

                   @foreach ($anakategoriler as $kategori)
                    <li class="mb-1"><a href="{{url($kategori->slug)}}" class="d-flex"><span>{{$kategori->isim}}</span> <span class="text-black ml-auto">({{$kategori->items_count}})</span></a></li>

                   @endforeach

                   @endif


              </ul>
            </div>

            <div class="border p-4 rounded mb-4">
              <div class="mb-4">
                <h3 class="mb-3 h6 text-uppercase text-black d-block">Fiyata Göre Sıralama</h3>
                <div id="slider-range" class="border-primary"></div>
                <input type="text" name="text" id="amount" class="form-control border-0 pl-0 bg-white" disabled="" />
                <input type="hidden" name="text" id="priceBetween" class="form-control "  />
              </div>

             <div class="mb-4">
    <h3 class="mb-3 h6 text-uppercase text-black d-block">Beden</h3>
    @if (!empty($bedenlisteleme) && count($bedenlisteleme)>0)
        @foreach ($bedenlisteleme as $key => $size)
            <label for="size{{$key}}" class="d-flex">
                <input type="checkbox" id="size{{$key}}" value="{{ $size }}"
                {{ isset(request()->beden) && in_array(strtolower(trim($size)), array_map('strtolower', explode(',', request()->beden))) ? 'checked' : '' }}
                class="mr-2 mt-1 sizeList"> <span class="text-black">{{$size}}</span>
            </label>
        @endforeach
    @endif
</div>

           <div class="mb-4">
    <h3 class="mb-3 h6 text-uppercase text-black d-block">Renk</h3>
    @if (!empty($renkler) && count($renkler)>0)
        @foreach ($renkler as $key => $renk)
            <label for="renk{{$key}}" class="d-flex">
                <input type="checkbox" id="renk{{$key}}" value="{{ $renk }}"
                {{ isset(request()->renk) && in_array(strtolower(trim($renk)), array_map('strtolower', explode(',', request()->renk))) ? 'checked' : '' }}
                class="mr-2 mt-1 renkList"> <span class="text-black">{{$renk}}</span>
            </label>
        @endforeach
    @endif
</div>


       <div class="mb-4">
      <button class="btn btn-block btn-primary filterBtn">Filtrele</button>

        </div>


            </div>
          </div>
        </div>






 {{--     <div class="row">
          <div class="col-md-12">
            <div class="site-section site-blocks-2">
                <div class="row justify-content-center text-center mb-5">

                  <div class="col-md-7 site-section-heading pt-4">
                    <h2>Kategoriler</h2>
                  </div>
                </div>
                <div class="row">
             @if (!empty($anakategoriler) && count($anakategoriler)>0)
                @foreach ($anakategoriler as $kategori)
                    <div class="col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0" data-aos="fade" data-aos-delay="">
                    <a class="block-2-item" href="{{route('urundetay',$kategori->slug)}}">
                      <figure class="image">
                        <img src="{{asset($kategori->resim)}}" alt="" class="img-fluid">
                      </figure>
                      <div class="text">
                        <span class="text-uppercase">Kategoriler</span>
                        <h3>{{$kategori->isim}}</h3>
                      </div>
                    </a>
                  </div>
                @endforeach
             @endif






                </div>

            </div>
          </div>
        </div> --}}















      </div>
    </div>




@endsection



@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('customjs')
<script>

    var maxprice = "{{$maxprice}}";
    var defaultminprice = "{{request()->min ?? 0}}";
    var defaultmaxprice = "{{request()->max ?? $maxprice}}";
    var url = new URL(window.location.href);

     $(document).on('click', '.filterBtn', function(e) {
 e.preventDefault();
filtrele();

});
  function filtrele(){


        let renkList = $(".renkList:checked").map((_, chk) => chk.value).get();
        let sizeList = $(".sizeList:checked").map((_, chk) => chk.value).get();

        if (renkList.length > 0) {
            url.searchParams.set("renk", renkList.join(","));
        } else {
            url.searchParams.delete('renk');
        }

        if (sizeList.length > 0) {
            url.searchParams.set("beden", sizeList.join(","));
        } else {
            url.searchParams.delete('beden');
        }

     var price=$('#priceBetween').val().split('-');
     url.searchParams.set("min",price[0] )
     url.searchParams.set("max",price[1] )

        let newUrl = url.href;
        window.history.pushState({}, '', newUrl);
       // location.reload();



  $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "GET",
        url: newUrl,

        success: function(response){

        $('.productContent').html(response.data);
         $('.paginateButtons').html(response.paginate);
        }

    });

 }

// Favori işlemleri
$(document).ready(function() {
    // Favori durumunu kontrol et
    $('.favori-btn').each(function() {
        var urunId = $(this).data('urun-id');
        kontrolFavori(urunId);
    });

    // Favori ekleme/çıkarma
    $(document).on('click', '.favori-btn', function(e) {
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
