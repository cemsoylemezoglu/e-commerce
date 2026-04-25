@extends('backend.layout.app')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Kullanıcı Yönetimi</h4>
                        <div class="d-flex justify-content-between mb-3">
                            <p class="card-description">Sistemdeki tüm kullanıcıları yönetin</p>
                            <a href="{{ route('panel.users.create') }}" class="btn btn-primary">Yeni Kullanıcı Ekle</a>
                        </div>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Ad Soyad</th>
                                        <th>E-posta</th>
                                        <th>Durum</th>
                                        <th>Kayıt Tarihi</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr class="item" item-id="{{ $user->id }}">
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" class="durum" data-toggle="toggle" data-on="Aktif" data-off="Pasif" data-onstyle="success" data-offstyle="danger" {{ $user->status == '1' ? 'checked' : '' }}>
                                                </label>
                                            </div>
                                        </td>
                                        <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('panel.users.edit', $user->id) }}" class="btn btn-sm btn-primary">Düzenle</a>
                                                <button type="button" class="silBtn btn btn-sm btn-danger">Sil</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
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
        url: "{{ route('panel.users.toggle-status', ':id') }}".replace(':id', id),
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response){
            if(statu){
                alertify.success("Kullanıcı başarıyla aktif edildi.");
            } else {
                alertify.success("Kullanıcı başarıyla pasif edildi.");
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

    alertify.confirm("Uyarı!", "Bu kullanıcıyı silmek istediğinizden emin misiniz?",
        function() {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "DELETE",
                url: "{{ route('panel.users.destroy', ':id') }}".replace(':id', id),
                success: function(response) {
                    item.remove();
                    alertify.success("Kullanıcı başarıyla silindi.");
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
