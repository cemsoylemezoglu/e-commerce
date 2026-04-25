        @if (!empty($urunler) && $urunler->count()>0)
         @foreach ($urunler as $urun)
          <div class="col-sm-6 col-lg-4 mb-4" data-aos="fade-up">
            <div class="block-4 text-center border">
            <figure class="block-4-image">
            <a href="{{route('urundetay',$urun->slug)}}">
              @if($urun->resim && file_exists(public_path('img/urunler/' . $urun->resim)))
                <img src="{{ asset('img/urunler/' . $urun->resim) }}" alt="Ürün Resmi" class="img-fluid">
              @else
                <div style="width: 100%; height: 200px; background: #f8f9fa; border: 1px solid #dee2e6; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                  <i class="fas fa-image" style="font-size: 3rem;"></i>
                </div>
              @endif
            </a>
            <div class="position-absolute" style="top: 10px; right: 10px;">
              @auth
                <button class="btn btn-sm btn-outline-danger favori-btn" data-urun-id="{{$urun->id}}" style="border-radius: 50%; width: 35px; height: 35px; padding: 0;">
                  <i class="icon-heart-o favori-icon" data-urun-id="{{$urun->id}}"></i>
                </button>
              @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger" style="border-radius: 50%; width: 35px; height: 35px; padding: 0;">
                  <i class="icon-heart-o"></i>
                </a>
              @endauth
            </div>
            </figure>
            <div class="block-4-text p-4">
            <h3><a href="{{route('urundetay',$urun->slug)}}">{{$urun->isim}}</a></h3>
            <p class="mb-0">{{$urun->kisa_yazi}}</p>
            <p class="text-primary font-weight-bold">{{ number_format($urun->price, 2, ',', '.') }} ₺</p>

            <form action="{{route('sepet.ekle')}}" method="POST">
                @csrf
                 <input type="hidden" name="urun_id" value="{{$urun->id}}">
                  <input type="hidden" name="beden" value="{{$urun->beden}}">
                <button type="submit"  class="buy-now btn btn-sm btn-primary">Sepete Ekle</button>
            </form>

                    </div>
                </div>
                </div>
            @endforeach


            @endif

<script>
// AJAX sonrası favori butonlarını yeniden bağla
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
