@extends('backend.layout.app')
@section('content')

<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Kategori Tablosu</h4>
        <p class="card-description">
          <a href="{{ route('panel.kategori.create') }}" class="btn btn-primary">Yeni+</a>
        </p>

        @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Resim</th>
                <th>İsim</th>
                <th>Üst Kategori</th>
                <th>Durum</th>
                <th>Düzenle</th>
              </tr>
            </thead>
            <tbody>
              @if(!empty($kategoriler) && $kategoriler->count() > 0)
                @foreach($kategoriler as $kategori)
                  <tr class="item" item-id="{{ $kategori->id }}">
                    <td class="py-1">
                      @if($kategori->resim && file_exists(public_path('img/kategori/' . $kategori->resim)))
                        <img src="{{ asset('img/kategori/' . $kategori->resim) }}" alt="image" style="max-height: 60px; max-width: 60px; object-fit: cover;"/>
                      @else
                        <div style="width: 60px; height: 60px; background: #f8f9fa; border: 1px solid #dee2e6; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 12px;">
                          Resim Yok
                        </div>
                      @endif
                    </td>
                    <td>{{ $kategori->isim }}</td>
                    <td>{{ $kategori->ustKategori->isim ?? '-' }}</td>
                    <td>
                      <div class="checkbox">
                        <label>
                          <input type="checkbox" class="durum" data-toggle="toggle" data-on="Aktif" data-off="Pasif" data-onstyle="success" data-offstyle="danger" {{ $kategori->status == '1' ? 'checked' : '' }}>
                        </label>
                      </div>
                    </td>
                    <td class="d-flex">
                      <a href="{{ route('panel.kategori.edit', $kategori->id) }}" class="btn btn-primary mr-2">Düzenle</a>
                      @if($kategori->cat_ust !== null)
                        <button type="submit" class="silBtn btn btn-danger">Sil</button>
                      @else
                        <span class="badge badge-warning">Ana Kategori</span>
                      @endif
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
        url: "{{ route('panel.kategori.status') }}",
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

    var item = $(this).closest('.item');
    var id = item.attr('item-id');

    alertify.confirm("Uyarı!", "Kategoriyi silmek istediğine emin misin?",
        function() {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "DELETE",
                url: "{{ route('panel.kategori.destroy') }}",
                data: { id: id },
                success: function(response) {
                    if(response.error === false){
                        item.remove();
                        alertify.success(response.message);
                    } else {
                        alertify.error(response.message);
                    }
                },
                error: function() {
                    alertify.error("Sunucu ile iletişim kurulamadı.");
                }
            });
        },
        function() {
            alertify.error('Silme işlemi iptal edildi.');
        }
    );
});
</script>
@endsection
