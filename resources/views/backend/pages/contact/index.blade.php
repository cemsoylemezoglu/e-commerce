@extends('backend.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">İletişim Tablosu</h4>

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
                                <th>İsim</th>
                                <th>Email</th>
                                <th>Konu</th>
                                <th>Mesaj</th>
                                <th>İP</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($contacts) && $contacts->count() > 0)
                                @foreach ($contacts as $contact)
                                    <tr class="item" item-id="{{$contact->id}}">
                                        <td>{{$contact->isim ?? '' }}</td>
                                        <td>{{$contact->email ?? ''}}</td>
                                        <td>{{$contact->konu ?? ''}}</td>
                                        <td>{{$contact->mesaj ?? ''}}</td>
                                        <td>{{$contact->ip ?? ''}}</td>
                                        <td>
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
$(document).on('click', '.silBtn', function(e){
    e.preventDefault();
    var item = $(this).closest('.item');
    var id = item.attr('item-id');

    alertify.confirm("Uyarı!","Kaydı silmek istediğine emin misin?",
        function(){
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "DELETE",
                url: "{{ route('panel.contact.destroy') }}",
                data: { id: id },
                success: function(response){
                    if(response.error === false){
                        item.remove();
                        alertify.success(response.message);
                    } else {
                        alertify.error("Kayıt silinirken bir hata oluştu.");
                    }
                }
            });
        },
        function(){
            alertify.error('Silme işlemi iptal edildi.');
        }
    );
});
</script>
@endsection
