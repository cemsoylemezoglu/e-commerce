@extends('frontend.layout.layout')
@section('content')

<div class="bg-light py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-0">
                <a href="{{ route('anasayfa') }}">Ana sayfa</a> <span class="mx-2 mb-0">/</span> 
                <a href="{{ route('sepet') }}">Sepet</a> <span class="mx-2 mb-0">/</span> 
                <strong class="text-black">Ödeme</strong>
            </div>
        </div>
    </div>
</div>

<div class="site-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h2 class="text-success mb-3">Ödeme Tamamlandı!</h2>
                        <p class="lead mb-4">Siparişiniz başarıyla alındı. Teşekkür ederiz!</p>
                        
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Ürün</th>
                                                <th>Adet</th>
                                                <th>Fiyat</th>
                                                <th>Toplam</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cartItem as $item)
                                            <tr>
                                                <td>{{ $item['name'] }}</td>
                                                <td>{{ $item['qty'] }}</td>
                                                <td>{{ number_format($item['price'], 2, ',', '.') }} ₺</td>
                                                <td>{{ number_format($item['price'] * $item['qty'], 2, ',', '.') }} ₺</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-success">
                                                <th colspan="3" class="text-right">Toplam:</th>
                                                <th>{{ number_format($totalprice, 2, ',', '.') }} ₺</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ route('anasayfa') }}" class="btn btn-primary btn-lg">Alışverişe Devam Et</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
