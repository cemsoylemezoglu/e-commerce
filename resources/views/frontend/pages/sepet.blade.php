@extends('frontend.layout.layout')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')

    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href="{{route('anasayfa')}}">Ana Sayfa</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">Sepet</strong></div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">

        <div class="row mb-5">
        <div class="col-lg-12">
        @if (session()->get('success'))
        <div class="alert alert-success">{{session()->get('success')}}</div>
        @endif
        </div>
        </div>

        <div class="row mb-5">
            <div class="col-lg-12 site-blocks-table">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="product-thumbnail">Resim</th>
                    <th class="product-name">Ürün</th>
                    <th class="product-price">Fiyat</th>
                    <th class="product-quantity">Adet</th>
                    <th class="product-total">Tutar</th>
                    <th class="product-remove">Sil</th>
                  </tr>
                </thead>
                <tbody>


                @if (!empty($cartItem))
                @foreach ($cartItem as $key=>$cart)
                    <tr>
                    <td class="product-thumbnail">
                        <img src="{{asset('img/urunler/' . $cart['resim'])}}" alt="resim" class="img-fluid">
                    </td>
                    <td class="product-name">
                        <h2 class="h5 text-black">{{$cart['name'] ?? ''}}</h2>
                    </td>
                    <td>{{ number_format($cart['price'], 2, ',', '.') }} ₺</td>
                    <td>
                        <div class="input-group mb-3" style="max-width: 120px;">
                        <div class="input-group-prepend">
                            <button class="btn btn-outline-primary js-btn-minus" type="button" data-product-id="{{$key}}" data-qty="{{$cart['qty']}}">&minus;</button>
                        </div>
                        <input type="text" class="form-control text-center qty-input" value="{{$cart['qty']}}" data-product-id="{{$key}}" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
                        <div class="input-group-append">
                            <button class="btn btn-outline-primary js-btn-plus" type="button" data-product-id="{{$key}}" data-qty="{{$cart['qty']}}">&plus;</button>
                        </div>
                        </div>

                    </td>
                    <td>{{ number_format($cart['price'] * $cart['qty'], 2, ',', '.') }} ₺</td>
                    <td>
                        <form action="{{route('sepet.sil')}}" method="POST">
                          @csrf
                         <input type="text" hidden name="urun_id" value={{$key}}>
                        <button type="submit" class="btn btn-primary btn-sm">X</button>
                        </form>
                    </td>
                    </tr>
                @endforeach
                @endif


                </tbody>
              </table>
            </div>

        </div>

        <div class="row">
          <div class="col-md-6">
            <!-- İndirim kuponu kaldırıldı -->
          </div>
          <div class="col-md-6 pl-5">
            <div class="row justify-content-end">
              <div class="col-md-7">
                <div class="row">
                  <div class="col-md-12 text-right border-bottom mb-5">
                    <h3 class="text-black h4 text-uppercase">Toplam Tutar</h3>
                  </div>
                </div>

                <div class="row mb-5">
                  <div class="col-md-6">
                    <span class="text-black">Toplam</span>
                  </div>
                  <div class="col-md-6 text-right">
                    <strong class="text-black">{{ number_format($totalprice, 2, ',', '.') }} ₺</strong>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg py-3 btn-block">Ödemeyi Tamamlayınız</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    @endsection

@section('customjs')
<script>
$(document).ready(function() {
    // Adet artırma
    $(document).on('click', '.js-btn-plus', function() {
        var productId = $(this).data('product-id');
        var currentQty = parseInt($(this).data('qty'));
        var newQty = currentQty + 1;
        
        updateCart(productId, newQty);
    });
    
    // Adet azaltma
    $(document).on('click', '.js-btn-minus', function() {
        var productId = $(this).data('product-id');
        var currentQty = parseInt($(this).data('qty'));
        var newQty = currentQty - 1;
        
        if (newQty >= 1) {
            updateCart(productId, newQty);
        }
    });
    
    // Input değişikliği
    $(document).on('change', '.qty-input', function() {
        var productId = $(this).data('product-id');
        var newQty = parseInt($(this).val());
        
        if (newQty >= 1) {
            updateCart(productId, newQty);
        }
    });
    
    function updateCart(productId, qty) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('sepet.guncelle') }}",
            type: "POST",
            data: {
                urun_id: productId,
                qty: qty
            },
            success: function(response) {
                if (response.success) {
                    // Input değerini güncelle
                    $('input[data-product-id="' + productId + '"]').val(qty);
                    
                    // Buton data-qty değerlerini güncelle
                    $('button[data-product-id="' + productId + '"]').data('qty', qty);
                    
                    // Toplam fiyatı güncelle
                    $('.text-black strong').text(response.totalprice);
                    
                    // Ürün toplamını güncelle
                    $('tr').each(function() {
                        var rowProductId = $(this).find('input[data-product-id="' + productId + '"]').data('product-id');
                        if (rowProductId == productId) {
                            $(this).find('td:eq(4)').text(response.itemTotal);
                        }
                    });
                    
                    // Sepet sayısını güncelle
                    var cartCount = $('.qty-input').length;
                    $('.site-cart .count').text(cartCount);
                }
            },
            error: function() {
                alert('Bir hata oluştu!');
            }
        });
    }
});
</script>
@endsection
