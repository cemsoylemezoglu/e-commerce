@extends('backend.layout.app')

@section('content')
<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">{{ isset($product) ? 'Ürün Düzenle' : 'Yeni Ürün Ekle' }}</h4>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          @foreach($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
          @endforeach
        @endif

        @php
          $route = isset($product) ? route('panel.product.update', $product->id) : route('panel.product.store');
        @endphp

        <form action="{{ $route }}" method="POST" enctype="multipart/form-data" class="forms-sample">
          @csrf
          @if(isset($product))
            @method('PUT')
          @endif

          <div class="form-group">
            <label>Resim Yükle</label>
            <input type="file" name="resim" class="file-upload-default">
            <div class="input-group col-xs-12">
              <input type="text" class="form-control file-upload-info" disabled placeholder="Resim Yükle">
              <span class="input-group-append">
                <button class="file-upload-browse btn btn-primary" type="button">Seç</button>
              </span>
            </div>
            @if(isset($product->resim) && $product->resim)
              <div class="mt-2">
                <img src="{{ asset('img/urunler/' . $product->resim) }}" alt="Mevcut Resim" style="max-height:100px; border:1px solid #ddd; border-radius:4px;">
                <p class="text-muted small mt-1">Mevcut resim: {{ $product->resim }}</p>
              </div>
            @endif
          </div>

          <div class="form-group">
            <label for="isim">İsim</label>
            <input type="text" id="isim" name="isim" class="form-control" value="{{ old('isim', $product->isim ?? '') }}" placeholder="Ürün ismi">
          </div>

          <div class="form-group">
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-control">
              <option value="">Kategori Seçiniz</option>
              @foreach($kategoriler as $kat)
                <option value="{{ $kat->id }}" {{ (old('kategori_id', $product->kategori_id ?? '') == $kat->id) ? 'selected' : '' }}>{{ $kat->isim }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="kisa_yazi">Kısa Yazı</label>
            <input type="text" id="kisa_yazi" name="kisa_yazi" class="form-control" value="{{ old('kisa_yazi', $product->kisa_yazi ?? '') }}" placeholder="Kısa Yazı">
          </div>

          <div class="form-group">
            <label for="price">Fiyat</label>
            <input type="number" step="0.01" id="price" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" placeholder="Fiyat">
          </div>

          <div class="form-group">
            <label for="beden">Beden</label>
            <select id="beden" name="beden" class="form-control">
              <option value="">Beden Seçiniz</option>
              <option value="XS" {{ (old('beden', $product->beden ?? '') == 'XS') ? 'selected' : '' }}>XS</option>
              <option value="S" {{ (old('beden', $product->beden ?? '') == 'S') ? 'selected' : '' }}>S</option>
              <option value="M" {{ (old('beden', $product->beden ?? '') == 'M') ? 'selected' : '' }}>M</option>
              <option value="L" {{ (old('beden', $product->beden ?? '') == 'L') ? 'selected' : '' }}>L</option>
              <option value="XL" {{ (old('beden', $product->beden ?? '') == 'XL') ? 'selected' : '' }}>XL</option>
              <option value="XXL" {{ (old('beden', $product->beden ?? '') == 'XXL') ? 'selected' : '' }}>XXL</option>
            </select>
          </div>

          <div class="form-group">
            <label for="renk">Renk</label>
            <select id="renk" name="renk" class="form-control">
              <option value="">Renk Seçiniz</option>
              <option value="Kırmızı" {{ (old('renk', $product->renk ?? '') == 'Kırmızı') ? 'selected' : '' }}>Kırmızı</option>
              <option value="Mavi" {{ (old('renk', $product->renk ?? '') == 'Mavi') ? 'selected' : '' }}>Mavi</option>
              <option value="Yeşil" {{ (old('renk', $product->renk ?? '') == 'Yeşil') ? 'selected' : '' }}>Yeşil</option>
              <option value="Sarı" {{ (old('renk', $product->renk ?? '') == 'Sarı') ? 'selected' : '' }}>Sarı</option>
              <option value="Siyah" {{ (old('renk', $product->renk ?? '') == 'Siyah') ? 'selected' : '' }}>Siyah</option>
              <option value="Beyaz" {{ (old('renk', $product->renk ?? '') == 'Beyaz') ? 'selected' : '' }}>Beyaz</option>
              <option value="Gri" {{ (old('renk', $product->renk ?? '') == 'Gri') ? 'selected' : '' }}>Gri</option>
              <option value="Kahverengi" {{ (old('renk', $product->renk ?? '') == 'Kahverengi') ? 'selected' : '' }}>Kahverengi</option>
            </select>
          </div>

          <div class="form-group">
            <label for="adet">Adet</label>
            <input type="number" id="adet" name="adet" class="form-control" value="{{ old('adet', $product->adet ?? '') }}" placeholder="Adet">
          </div>

          <div class="form-group">
            <label for="icerik">İçerik</label>
            <textarea id="icerik" name="icerik" rows="4" class="form-control" placeholder="İçerik">{{ old('icerik', $product->icerik ?? '') }}</textarea>
          </div>

          <div class="form-group">
            <label for="status">Durum</label>
            <select id="status" name="status" class="form-control">
              <option value="1" {{ (old('status', $product->status ?? 1) == 1) ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ (old('status', $product->status ?? 1) == 0) ? 'selected' : '' }}>Pasif</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary mr-2">Kaydet</button>

        </form>

      </div>
    </div>
  </div>
</div>
@endsection
