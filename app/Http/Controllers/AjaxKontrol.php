<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AjaxKontrol extends Controller
{


public function iletisimkaydetfonks(request $request){

// Sadece giriş yapmış kullanıcılar mesaj gönderebilir
if (!Auth::check()) {
    return back()->withErrors(['error' => 'Mesaj göndermek için giriş yapmanız gerekmektedir.']);
}

$validationverileri = $request->validate([
    'isim' => 'required|string|min:3',
    'email' => 'required|email',
    'konu' => 'required',
    'mesaj' => 'required'
], [
    'isim.required' => 'İsim alanı zorunludur.',
    'isim.min' => 'İsim en az 3 karakter olmalıdır.',
    'email.required' => 'Email alanı zorunludur.',
    'email.email' => 'Geçerli bir email adresi giriniz.',
    'konu.required' => 'Konu alanı zorunludur.',
    'mesaj.required' => 'Mesaj alanı zorunludur.'
]);

// Kullanıcı bilgilerini otomatik doldur
$data = $request->all();
$data['isim'] = Auth::user()->name;
$data['email'] = Auth::user()->email;
$data['ip'] = $request->ip();
$data['user_id'] = Auth::id();

$sonkayit = Contact::create($data);

return back()->withSuccess('Formunuz başarıyla gönderilmiştir.');

}


public function logout(){
Auth::logout();
return redirect()->route('anasayfa');

}




}
