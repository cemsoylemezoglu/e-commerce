@extends('backend.layout.app')
@section('content')
<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Hakkımızda Formu</h4>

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

        <form action="{{ route('panel.hakkimizda.update') }}" method="POST" enctype="multipart/form-data" class="forms-sample">
          @csrf

          <div class="form-group">
            <label>Resim Yükle</label>
            <input type="file" name="resim" class="file-upload-default">
            <div class="input-group col-xs-12">
              <input type="text" class="form-control file-upload-info" disabled placeholder="Resim Yükle">
              <span class="input-group-append">
                <button class="file-upload-browse btn btn-primary" type="button">Yükle</button>
              </span>
            </div>
            @if(isset($hakkimizda->resim) && $hakkimizda->resim)
              <div class="mt-2">
                <img src="{{ asset('img/hakkimizda/' . $hakkimizda->resim) }}" alt="Mevcut Resim" style="max-height:100px; border:1px solid #ddd; border-radius:4px;">
                <p class="text-muted small mt-1">Mevcut resim: {{ $hakkimizda->resim }}</p>
              </div>
            @endif
          </div>

          <div class="form-group">
            <label for="baslik">Başlık</label>
            <input type="text" class="form-control" id="baslik" name="baslik" value="{{ $hakkimizda->baslik ?? '' }}" placeholder="Başlık">
          </div>

          <div class="form-group">
            <label for="icerik">İçerik</label>
            <textarea class="form-control" id="icerik" name="icerik" placeholder="İçerik" rows="3">{{ $hakkimizda->icerik ?? '' }}</textarea>
          </div>

          <div class="form-group">
            <label for="text1_icon">text1_icon</label>
            <input type="text" class="form-control" id="text1_icon" name="text1_icon" value="{{ $hakkimizda->text1_icon ?? '' }}" placeholder="text1_icon">
          </div>

          <div class="form-group">
            <label for="text1">text1</label>
            <input type="text" class="form-control" id="text1" name="text1" value="{{ $hakkimizda->text1 ?? '' }}" placeholder="text1">
          </div>

          <div class="form-group">
            <label for="text1_icerik">text1_icerik</label>
            <textarea class="form-control" id="text1_icerik" name="text1_icerik" placeholder="text1_icerik" rows="3">{{ $hakkimizda->text1_icerik ?? '' }}</textarea>
          </div>

          <div class="form-group">
            <label for="text2_icon">text2_icon</label>
            <input type="text" class="form-control" id="text2_icon" name="text2_icon" value="{{ $hakkimizda->text2_icon ?? '' }}" placeholder="text2_icon">
          </div>

          <div class="form-group">
            <label for="text2">text2</label>
            <input type="text" class="form-control" id="text2" name="text2" value="{{ $hakkimizda->text2 ?? '' }}" placeholder="text2">
          </div>

          <div class="form-group">
            <label for="text2_icerik">text2_icerik</label>
            <textarea class="form-control" id="text2_icerik" name="text2_icerik" placeholder="text2_icerik" rows="3">{{ $hakkimizda->text2_icerik ?? '' }}</textarea>
          </div>

          <div class="form-group">
            <label for="text3_icon">text3_icon</label>
            <input type="text" class="form-control" id="text3_icon" name="text3_icon" value="{{ $hakkimizda->text3_icon ?? '' }}" placeholder="text3_icon">
          </div>

          <div class="form-group">
            <label for="text3">text3</label>
            <input type="text" class="form-control" id="text3" name="text3" value="{{ $hakkimizda->text3 ?? '' }}" placeholder="text3">
          </div>

          <div class="form-group">
            <label for="text3_icerik">text3_icerik</label>
            <textarea class="form-control" id="text3_icerik" name="text3_icerik" placeholder="text3_icerik" rows="3">{{ $hakkimizda->text3_icerik ?? '' }}</textarea>
          </div>

          <button type="submit" class="btn btn-primary mr-2">Kaydet</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
