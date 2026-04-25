<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Urun;
use Illuminate\Support\Str;

class UrunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

   Urun::create([

    'isim' => 'Örnek Ürün',
    'slug' => Str::slug('örnekürün1'),
    'resim'=>'images/shoe_1.jpg',
    'kategori_id' => 1,
    'kisa_yazi' => 'Bu bir kısa açıklamadır.',
    'price' => 149.99,
    'beden' => 'Small',
    'renk' => 'Siyah',
    'adet' => 10,
    'status' => '1',
    'icerik' => 'Bu ürünün detaylı açıklaması burada yer alır.'

    ]);

   Urun::create([

    'isim' => 'Başka Ürün',
    'slug' => Str::slug('örnekürün2'),
    'resim'=>'images/cloth_2.jpg',
    'kategori_id' => 2,
    'kisa_yazi' => 'Kısa açıklama',
    'price' => 89.50,
    'beden' => 'Large',
    'renk' => 'Beyaz',
    'adet' => 25,
    'status' => '1',
    'icerik' => 'Detaylı açıklama burada.'

    ]);


Urun::factory()->count(23)->create();



    }


}
