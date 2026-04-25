<?php

use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\HakkımızdaController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\KategoriController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\UrunlerController;
use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;



Route::group(['middleware'=>'panelsetting','prefix'=>'panel','as'=>'panel.'],function(){

Route::get('/',[DashboardController::class,'index'])->name('dashboard');
Route::get('/panel',[DashboardController::class,'index'])->name('panel');

// Kullanıcı Yönetimi
Route::resource('users', UserController::class);
Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

Route::get('/slider',[SliderController::class,'index'])->name('slider.index');
Route::get('/slider/ekle',[SliderController::class,'ekle'])->name('slider.ekle');
Route::get('/slider/{id}/edit',[SliderController::class,'edit'])->name('slider.edit');
Route::post('/slider/olustur',[SliderController::class,'olustur'])->name('slider.olustur');
Route::put('/slider/{id}/guncelle',[SliderController::class,'guncelle'])->name('slider.guncelle');
Route::delete('/slider/sil',[SliderController::class,'sil'])->name('slider.sil');
Route::post('/slider-durum/guncelleme',[SliderController::class,'status'])->name('slider.status');

Route::resource('/kategori', KategoriController::class)->except('destroy');
Route::delete('/kategori/sil', [KategoriController::class, 'destroy'])->name('kategori.destroy');
Route::post('/kategori-durum/guncelleme', [KategoriController::class, 'status'])->name('kategori.status');


Route::get('/hakkimizda',[HakkımızdaController::class,'index'])->name('hakkimizda.index');
Route::post('/hakkimizda/guncelle',[HakkımızdaController::class,'update'])->name('hakkimizda.update');


Route::get('/iletisim',[ContactController::class,'index'])->name('contact.index');
Route::delete('/iletisim/sil', [ContactController::class, 'destroy'])->name('contact.destroy');



Route::get('/setting',[SettingController::class,'index'])->name('setting.index');


Route::get('/setting/{id}/edit',[SettingController::class,'edit'])->name('setting.edit');
Route::put('/setting/{id}/guncelle',[SettingController::class,'guncelle'])->name('setting.guncelle');

    Route::resource('product', ProductController::class)->except(['show', 'destroy']);

    Route::post('product-status-update', [ProductController::class, 'status'])->name('product.status');
    Route::delete('product-delete', [ProductController::class, 'destroy'])->name('product.destroy');


});



