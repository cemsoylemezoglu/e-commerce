@extends('backend.layout.app')
@section('content')

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">setting Tablosu</h4>


                <div>
               @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

                </div>

                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                            <th>Isim</th>
                            <th>veri</th>
                            <th>Edit</th>
                        </tr>
                        </thead>
                        <tbody>



        @if (!empty($settings) && $settings->count()>0)
        @foreach ($settings as $setting)
                           <tr class="item"  item-id="{{$setting->id}}">

                          <td>{{$setting->isim}}</td>
                          <td>{{$setting->veri ?? ''}}</td>


                          <td class="d-flex">
                            <a href="{{route('panel.setting.edit',$setting->id)}}" class="btn btn-primary mr-2">Düzenleme</a>




                        </td>
                        </tr>
        @endforeach
        @endif



                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>



          </div>


@endsection





