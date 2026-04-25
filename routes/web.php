<?php

use App\Http\Controllers\AjaxKontrol;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Anasayfa;
use App\Http\Controllers\KartController;
use App\Http\Controllers\FavoriController;
use App\Http\Controllers\SayfaControlu;
use App\Http\Controllers\Auth\AdminLoginController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return redirect()->route('anasayfa');
});

// Admin Giriş Route'ları
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

Route::group(['middleware'=>'siteayar'],function(){

Route::get('/anasayfa',[Anasayfa::class,'anasayfafonks'])->name('anasayfa');
Route::get('/hakkimizda',[SayfaControlu::class,'hakkimizdafonks'])->name('hakkimizda');
Route::get('/iletisim/sayfası',[SayfaControlu::class,'iletisimfonks'])->name('iletisim');
Route::post('/iletisim/kaydet',[AjaxKontrol::class,'iletisimkaydetfonks'])->name('iletisimKayit');

Route::get('/urunlerimiz',[SayfaControlu::class,'urunlerimizfonks'])->name('urunlerimiz');

Route::get('/erkek/{slug?}',[SayfaControlu::class,'urunlerimizfonks'])->name('erkekgiyim');
Route::get('/kadin/{slug?}',[SayfaControlu::class,'urunlerimizfonks'])->name('kadingiyim');
Route::get('/cocuk/{slug?}',[SayfaControlu::class,'urunlerimizfonks'])->name('cocukgiyim');
Route::get('/indirimli-urunler',[SayfaControlu::class,'indirimurunfonks'])->name('indirimdekiurunler');

Route::get('urun/{slug}',[SayfaControlu::class,'urundetayfonks'])->name('urundetay');
Route::get('/sepet',[KartController::class,'index'])->name('sepet');
Route::post('/sepet/ekle',[KartController::class,'ekle'])->name('sepet.ekle');
Route::post('/sepet/sil',[KartController::class,'sil'])->name('sepet.sil');
Route::post('/sepet/guncelle',[KartController::class,'guncelle'])->name('sepet.guncelle');

Route::get('/checkout',[KartController::class,'checkout'])->name('checkout');

// Favoriler
Route::get('/favoriler',[FavoriController::class,'index'])->name('favoriler');
Route::post('/favori/ekle',[FavoriController::class,'ekle'])->name('favori.ekle');
Route::post('/favori/cikar',[FavoriController::class,'cikar'])->name('favori.cikar');
Route::post('/favori/kontrol',[FavoriController::class,'kontrol'])->name('favori.kontrol');
Route::get('/favori/sayi',[FavoriController::class,'sayi'])->name('favori.sayi');

Auth::routes();

Route::match(['GET', 'POST'], '/cikis',[AjaxKontrol::class,'logout'])->name('cikis');

});





