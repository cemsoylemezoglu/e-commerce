@extends('backend.layout.app')
@section('content')

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Slider Tablosu</h4>
                  <p class="card-description">
                   <a href="{{route('panel.slider.ekle')}}" class="btn btn-primary">Yeni+</a>

                  </p>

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
                          <th>Resim</th>
                          <th>Isim</th>
                          <th>Icerik</th>
                          <th>Link</th>
                          <th>Status</th>
                          <th>Edit</th>
                        </tr>
                      </thead>
                      <tbody>
        @if (!empty($sliders) && $sliders->count()>0)
        @foreach ($sliders as $slider)
                           <tr class="item"  item-id="{{$slider->id}}">
                            <td class="py-1">
                            <img src="{{ asset('img/slider/' . $slider->resim) }}" alt="image"/>
                          </td>
                          <td>{{$slider->isim}}</td>
                          <td>{{$slider->icerik ?? ''}}</td>
                          <td>{{$slider->link}}</td>
                          <td>
                           {{--<label class="badge badge-{{$slider->status == 1 ? 'success' : 'danger'}}">{{$slider->status == 1 ? 'Aktif' : 'Pasif'}}</label>--}}

                            <div class="checkbox">
                            <label>
                                <input type="checkbox" class="durum" data-toggle="toggle" data-on="Aktif" data-off="Pasif" data-onstyle="success" data-offstyle="danger" {{$slider->status == '1' ? 'checked': ''}}>

                            </label>
                            </div>


                        </td>
                          <td class="d-flex">
                            <a href="{{route('panel.slider.edit',$slider->id)}}" class="btn btn-primary mr-2">Düzenleme</a>
                  {{-- <form action="{{route('panel.slider.sil',$slider->id)}}" method="POST">
                          @csrf
                         @method('DELETE')
                        <button type="submit" class="btn btn-danger">Sil</button>

                        </form> --}}

                        <button type="submit" class="silBtn btn btn-danger">Sil</button>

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


@section('customjs')
<script>
$(document).on('change', '.durum', function(e){
    let checkbox = $(this);
    let statu = checkbox.prop('checked');
    let id = checkbox.closest('.item').attr('item-id');

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: "{{ route('panel.slider.status') }}",
        data: {
            id: id,
            statu: statu
        },
        success: function(response){

            if(response.status === "1"){
                alertify.success("Durum Başarıyla Aktif Edildi.");
            } else {
                alertify.error("Durum Başarıyla Pasif Edildi.");
            }
        },
        error: function(){
            alertify.error("Durum güncellenirken bir hata oluştu!");

            checkbox.prop('checked', !checkbox.is(':checked'));
        }
    });
});



$(document).on('click', '.silBtn', function(e){
    e.preventDefault();
     var item=$(this).closest('.item');

       var id = item.attr('item-id');

    alertify.confirm("Uyarı!","Sliderı silmek istediğine emin misin?",
    function(){

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "DELETE",
        url: "{{ route('panel.slider.sil') }}",
        data: {
            id: id,
        },
        success: function(response){
            if(response.error === false){
               item.remove();
                alertify.success(response.message);
            }else{
                    alertify.error("Slider Silinirken bir Hata oluştu.")
            }
        }

    });
    },
    function(){
        alertify.error('Silme İptal edildi.');
    });



});





</script>
@endsection



