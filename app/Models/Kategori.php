<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Urun;

class Kategori extends Model
{

protected $fillable = [
    'resim',
    'thumbnail',
    'isim',
    'slug',
    'icerik',
    'cat_ust',
    'status'
];

public function items() {
    // urunler.kategori_id  = kategori.id
    return $this->hasMany(Urun::class, 'kategori_id', 'id');
}



public function altkategoriler(){
    return $this->hasMany(Kategori::class, 'cat_ust', 'id');
}

public function ustKategori(){
    return $this->belongsTo(Kategori::class, 'cat_ust', 'id');
}



}
