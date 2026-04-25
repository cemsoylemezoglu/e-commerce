@extends('backend.layout.app')

@section('content')
<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Ürünler</h4>
        <p class="card-description">
          <a href="{{ route('panel.product.create') }}" class="btn btn-primary">Yeni Ürün Ekle</a>
        </p>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Resim</th>
                <th>İsim</th>
                <th>Kategori</th>
                <th>Durum</th>
                <th>İşlemler</th>
              </tr>
            </thead>
            <tbody>
              @forelse($products as $item)
                <tr class="item" item-id="{{ $item->id }}">
                  <td>
                    @if($item->resim && file_exists(public_path('img/urunler/' . $item->resim)))
                      <img src="{{ asset('img/urunler/' . $item->resim) }}" alt="{{ $item->isim }}" style="max-height: 60px; max-width: 60px; object-fit: cover;">
                    @else
                      <div style="width: 60px; height: 60px; background: #f8f9fa; border: 1px solid #dee2e6; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 12px;">
                        Resim Yok
                      </div>
                    @endif
                  </td>
                  <td>{{ $item->isim }}</td>
                  <td>{{ $item->kategori->isim ?? '-' }}</td>
                  <td>
                    <input type="checkbox" class="durum" data-toggle="toggle" data-on="Aktif" data-off="Pasif" data-onstyle="success" data-offstyle="danger" {{ $item->status == 1 ? 'checked' : '' }}>
                  </td>
                  <td>
                    <a href="{{ route('panel.product.edit', $item->id) }}" class="btn btn-sm btn-primary">Düzenle</a>
                    <button type="button" class="silBtn btn btn-sm btn-danger">Sil</button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">Kayıt bulunamadı.</td>
                </tr>
              @endforelse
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
$(document).ready(function() {

  $(document).on('change', '.durum', function() {
    var checkbox = $(this);
    var statu = checkbox.prop('checked') ? 1 : 0;
    var id = checkbox.closest('tr.item').attr('item-id');

    $.ajax({
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      url: "{{ route('panel.product.status') }}",
      type: "POST",
      data: {id: id, statu: statu},
      success: function(res) {
        if(res.success){
          alertify.success("Durum başarıyla güncellendi.");
        } else {
          alertify.error("Durum güncellenirken bir hata oluştu.");
          checkbox.prop('checked', !checkbox.prop('checked'));
        }
      },
      error: function() {
        alertify.error("Sunucu hatası.");
        checkbox.prop('checked', !checkbox.prop('checked'));
      }
    });
  });


  $(document).on('click', '.silBtn', function() {
    var item = $(this).closest('tr.item');
    var id = item.attr('item-id');

    alertify.confirm('Uyarı!', 'Ürünü silmek istediğinize emin misiniz?',
      function() {
        $.ajax({
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
          url: "{{ route('panel.product.destroy') }}",
          type: "DELETE",
          data: {id: id},
          success: function(res) {
            if(res.error === false){
              item.remove();
              alertify.success(res.message);
            } else {
              alertify.error('Silme işlemi sırasında hata oluştu.');
            }
          },
          error: function() {
            alertify.error('Sunucu ile iletişim kurulamadı.');
          }
        });
      },
      function() {
        alertify.error('Silme işlemi iptal edildi.');
      }
    );
  });
});
</script>
@endsection
