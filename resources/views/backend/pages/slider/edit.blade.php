@extends('backend.layout.app')
@section('content')
<div class="row">
 <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Slider Ekleme Formu</h4>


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

                 @if (!empty($slider->id))
                  @php
                      $routelink=route('panel.slider.guncelle',$slider->id);
                  @endphp

                 @else
                     @php
                      $routelink=route('panel.slider.olustur');
                  @endphp

                 @endif


                  <form action="{{$routelink}}" class="forms-sample" method="POST" enctype="multipart/form-data">
                    @csrf
                       @if (!empty($slider->id))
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
                      @if(isset($slider->resim) && $slider->resim)
                        <div class="mt-2">
                          <img src="{{ asset('img/slider/' . $slider->resim) }}" alt="Mevcut Resim" style="max-height:100px; border:1px solid #ddd; border-radius:4px;">
                          <p class="text-muted small mt-1">Mevcut resim: {{ $slider->resim }}</p>
                        </div>
                      @endif
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">İsim</label>
                      <input type="text" class="form-control" id="isim" name="isim" value="{{$slider->isim ?? ''}}" placeholder="isim">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">İçerik</label>
                      <textarea class="form-control" id="icerik" name="icerik" placeholder="İçerik" rows="3">{{$slider->icerik ?? ''}}</textarea>
                    </div>
                    <div class="form-group">
                      <label for="link">Link</label>
                      <input type="text" class="form-control" id="link" name="link" value="{{$slider->link ?? ''}}"  placeholder="Link" >
                    </div>


                     <div class="form-group">
                      <label for="status">Durum</label>
                       @php
                           $status=$slider->status ?? '1';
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
