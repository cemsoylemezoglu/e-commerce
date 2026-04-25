<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    Slider::create([
                'resim' => 'https://picsum.photos/250/100',
                'isim' => 'Slider1',
                'icerik' => 'Eticaret sitemize hoşgeldiniz',
                'link'=> 'urunlerimiz',
                'status'=>'1'


    ]);


    }
}
