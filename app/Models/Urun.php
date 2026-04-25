<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Urun extends Model
{
    use HasFactory;
     protected $table = 'uruns';
    protected $fillable = [
    'isim',
    'slug',
    'resim',
    'kategori_id',
    'kisa_yazi',
    'price',
    'beden',
    'renk',
    'adet',
    'status',
    'icerik'
];

 public function kategori() {
    return $this->belongsTo(Kategori::class, 'kategori_id');
}

public function favoriler()
{
    return $this->hasMany(Favori::class);
}

public function favoriKullanicilar()
{
    return $this->belongsToMany(User::class, 'favoriler', 'urun_id', 'user_id');
}

}
