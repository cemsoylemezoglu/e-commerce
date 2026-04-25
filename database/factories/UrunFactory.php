<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Urun>
 */
class UrunFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('tr_TR');
         $isim = $faker->name();
         $categoryid=[1,2,3,4,5,6,7,8,9];
         $sizeList=['S','L','M','XS','XXL'];
         $renk=['Beyaz','Siyah','Kahverengi','Mor'];
        return [
        'isim'=>$isim,
        'slug'=>Str::slug($isim),
        'kategori_id'=>$categoryid[random_int(0,8)],
        'kisa_yazi'=>'',
        'price'=>random_int(10,500),
        'beden'=>$sizeList[random_int(0,4)],
        'renk'=>$renk[random_int(0,3)],
        'adet'=>1,
        'status'=>'1',
        'icerik'=>'yazılar'
        ];
    }
}
