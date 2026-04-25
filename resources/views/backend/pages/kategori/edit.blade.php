@extends('backend.layout.app')
@section('content')
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Alt Kategori Ekleme/Düzenleme Formu</h4>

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

                {{-- Dinamik form action URL'si oluşturuldu --}}
                @php
                    $routelink = isset($kategori) && $kategori->id ? route('panel.kategori.update', $kategori->id) : route('panel.kategori.store');
                @endphp

                <form action="{{$routelink}}" class="forms-sample" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (isset($kategori) && $kategori->id)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Resim Yükle</label>
                        <input type="file" name="resim" class="file-upload-default">
                        <div class="input-group col-xs-12">
                            <input type="text" class="form-control file-upload-info" disabled placeholder="Resim Yükle">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-primary" type="button">Yükle</button>
                            </span>
                        </div>
                        @if(isset($kategori->resim) && $kategori->resim)
                            <div class="mt-2">
                                <img src="{{ asset('img/kategori/' . $kategori->resim) }}" alt="Mevcut Resim" style="max-height:100px; border:1px solid #ddd; border-radius:4px;">
                                <p class="text-muted small mt-1">Mevcut resim: {{ $kategori->resim }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="isim">Alt Kategori İsmi</label>
                        <input type="text" class="form-control" id="isim" name="isim" value="{{$kategori->isim ?? ''}}" placeholder="Alt kategori ismi">
                    </div>

                    @if(!isset($kategori) || $kategori->cat_ust != null)
                    <div class="form-group">
                        <label for="cat_ust">Ana Kategori Seçin</label>
                        <select name="cat_ust" id="cat_ust" class="form-control" required>
                            <option value="">Ana Kategori Seçiniz</option>
                            @if (!empty($anaKategoriler))
                                @foreach ($anaKategoriler as $anaKategori)
                                    <option value="{{$anaKategori->id}}" 
                                        @if(isset($kategori) && $kategori->cat_ust == $anaKategori->id) 
                                            selected 
                                        @endif>
                                        {{$anaKategori->isim}}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        <small class="form-text text-muted">Sadece ana kategoriler (Erkek, Kadın, Çocuk) seçilebilir.</small>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <strong>Bu bir ana kategoridir</strong> (Erkek, Kadın, Çocuk) - Kategori seçimi yapılamaz.
                    </div>
                    @endif


                       <div class="form-group">
                        <label for="isim">İçerik</label>
                       <textarea class="form-control" id="icerik" name="icerik" rows="3" placeholder="İçerik Yazısı">{{ $kategori->icerik ?? '' }}</textarea>

                       </div>

                    <div class="form-group">
                        <label for="status">Durum</label>

                        @php
                            $status = isset($kategori->status) ? $kategori->status : '1';
                        @endphp
                        <select name="status" id="status" class="form-control">
                            <option value="0" {{ $status == '0' ? 'selected' : '' }}>Pasif</option>
                            <option value="1" {{ $status == '1' ? 'selected' : '' }}>Aktif</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Kaydet</button>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
