<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
$erkek = Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => null,
    'isim' => 'Erkek',
    'slug' => Str::slug('Erkek'),
    'icerik' => 'Erkek Giyim',
    'status' => '1',
]);

 Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $erkek->id,
    'isim' => 'Erkek kazak',
    'slug' => Str::slug('Erkek-kazak'),
    'icerik' => 'Erkek kazaklar',
    'status' => '1',
]);


 Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $erkek->id,
    'isim' => 'Erkek Pantolon',
    'slug' => Str::slug('Erkek-pantolon'),
    'icerik' => 'Erkek Pantolonlar',
    'status' => '1',
]);





$kadin= Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => null,
    'isim' => 'Kadın',
    'slug' => Str::slug('Kadın'),
    'icerik' => 'Kadın Giyim',
    'status' => '1',
]);

Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $kadin->id,
    'isim' => 'Kadın Çanta',
    'slug' => Str::slug('Kadın-canta'),
    'icerik' => 'Kadın Çantalar',
    'status' => '1',
]);

Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $kadin->id,
    'isim' => 'Kadın Pantolon',
    'slug' => Str::slug('Kadın-pantolon'),
    'icerik' => 'Kadın pantolonlar',
    'status' => '1',
]);




 $cocuk= Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => null,
    'isim' => 'Çocuk',
    'slug' => Str::slug('Çocuk'),
    'icerik' => 'Çocuk Giyim',
    'status' => '1',
]);


Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $cocuk->id,
    'isim' => 'Çocuk oyuncak',
    'slug' => Str::slug('Çocuk-oyuncak'),
    'icerik' => 'Çocuk oyuncaklar',
    'status' => '1',
]);



Kategori::create([
    'resim' => null,
    'thumbnail' => null,
    'cat_ust' => $cocuk->id,
    'isim' => 'Çocuk Pantolon',
    'slug' => Str::slug('Çocuk-pantolon'),
    'icerik' => 'Çocuk Pantolonlar',
    'status' => '1',
]);







    }
}
