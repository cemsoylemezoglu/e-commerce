@extends('backend.layout.app')
@section('content')

  <div class="row">
    <div class="col-md-12 grid-margin">
      <div class="row">
        <div class="col-12 col-xl-8 mb-4 mb-xl-0">
          <h3 class="font-weight-bold">SÖYLEMEZOĞLU Admin Paneli</h3>
          <h6 class="font-weight-normal mb-0">E-ticaret yönetim sistemine hoş geldiniz!</h6>
        </div>

      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 grid-margin transparent">
      <div class="row">
        <div class="col-md-6 mb-4 stretch-card transparent">
          <div class="card card-tale">
            <div class="card-body">
              <p class="mb-4">Toplam Ürün</p>
              <p class="fs-30 mb-2">{{ $toplamUrun }}</p>
              <p></p>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4 stretch-card transparent">
          <div class="card card-dark-blue">
            <div class="card-body">
              <p class="mb-4">Toplam Kullanıcı</p>
              <p class="fs-30 mb-2">{{ $toplamKullanici }}</p>
              <p></p>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
          <div class="card card-light-blue">
            <div class="card-body">
              <p class="mb-4">Toplam Kategori</p>
              <p class="fs-30 mb-2">{{ $toplamKategori }}</p>
              <p></p>
            </div>
          </div>
        </div>
        <div class="col-md-6 stretch-card transparent">
          <div class="card card-light-danger">
            <div class="card-body">
              <p class="mb-4">İletişim Mesajları</p>
              <p class="fs-30 mb-2">{{ $toplamMesaj }}</p>
              <p></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Hızlı İşlemler</h4>
          <div class="row mt-4">
            <div class="col-6">
              <a href="{{ route('panel.product.create') }}" class="btn btn-primary btn-block mb-2">
                <i class="ti-plus"></i> Yeni Ürün Ekle
              </a>
              <a href="{{ route('panel.kategori.create') }}" class="btn btn-success btn-block mb-2">
                <i class="ti-plus"></i> Yeni Kategori Ekle
              </a>
            </div>
            <div class="col-6">
              <a href="{{ route('panel.users.create') }}" class="btn btn-info btn-block mb-2">
                <i class="ti-user"></i> Yeni Kullanıcı Ekle
              </a>
              <a href="{{ route('panel.slider.ekle') }}" class="btn btn-warning btn-block mb-2">
                <i class="ti-image"></i> Slider Ekle
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection