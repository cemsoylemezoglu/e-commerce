@extends('backend.layout.app')
@section('content')
<div class="row">
 <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Site Ayar Formu</h4>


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

                 @if (!empty($setting->id))
                  @php
                      $routelink=route('panel.setting.guncelle',$setting->id);
                  @endphp

                 @else
                     @php
                      $routelink=route('panel.setting.ekle');
                  @endphp

                 @endif


                  <form action="{{$routelink}}" class="forms-sample" method="POST" enctype="multipart/form-data">
                    @csrf
                       @if (!empty($setting->id))
                        @method('PUT')
                     @endif



                    <div class="form-group">
                      <label for="exampleInputName1">İsim</label>
                      <input type="text" class="form-control" id="isim" name="isim" value="{{$setting->isim ?? ''}}" placeholder="isim">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Veri</label>
                      <textarea class="form-control" id="veri" name="veri" placeholder="veri" rows="3">{{$setting->veri ?? ''}}</textarea>
                    </div>



                    <button type="submit" class="btn btn-primary mr-2">Kaydet</button>

                  </form>
                </div>
              </div>
            </div>

</div>
            @endsection
