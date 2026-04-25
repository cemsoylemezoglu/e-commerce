@extends('frontend.layout.layout')
@section('content')

    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href={{route('anasayfa')}}>Ana sayfa</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">İletişim</strong></div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h2 class="h3 mb-3 text-black">İletişim Formu</h2>
          </div>
          <div class="col-md-7">

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

              @if ($errors->any())
                  @foreach ($errors->all() as $error)
                      <div class="alert alert-danger">{{$error}}</div>
                  @endforeach
              @endif

            @auth
              <form action="{{route('iletisimKayit')}}" method="post">
                  @csrf

                <div class="p-3 p-lg-5 border">
                  <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_fname" class="text-black">Ad Soyad: <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="c_fname" name="isim" value="{{ auth()->user()->name }}" readonly>
                    </div>

                  </div>
                  <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_email" class="text-black">Email:<span class="text-danger">*</span></label>
                      <input type="email" class="form-control" id="c_email" name="email" value="{{ auth()->user()->email }}" readonly>
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_subject" class="text-black">Konu: </label>
                      <input type="text" class="form-control" id="c_subject" name="konu">
                    </div>
                  </div>

                  <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_message" class="text-black">Mesaj: </label>
                      <textarea name="mesaj" id="c_message" cols="30" rows="7" class="form-control"></textarea>
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-lg-12">

                      <button type="submit" class="btn btn-primary btn-lg btn-block">Gönder</button>
                    </div>
                  </div>
                </div>
              </form>
            @else
              <div class="p-3 p-lg-5 border">
                <div class="alert alert-info">
                  <h5>Mesaj göndermek için giriş yapmanız gerekmektedir.</h5>
                  <p>İletişim formunu kullanabilmek için lütfen önce <a href="{{ route('login') }}" class="alert-link">giriş yapın</a> veya <a href="{{ route('register') }}" class="alert-link">kayıt olun</a>.</p>
                </div>
                <div class="text-center">
                  <a href="{{ route('login') }}" class="btn btn-primary">Giriş Yap</a>
                  <a href="{{ route('register') }}" class="btn btn-outline-primary ml-2">Kayıt Ol</a>
                </div>
              </div>
            @endauth
          </div>
          <div class="col-md-5 ml-auto">
            <div class="p-4 border mb-3">
              <span class="d-block text-primary h6 text-uppercase">Adres</span>
              <p class="mb-0">{{$ayarlar['Adres']}}</p>
            </div>


          </div>
        </div>
      </div>
    </div>


@endsection


