<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hakkimizda;

class HakkimizdaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     Hakkimizda::create([
    'baslik'=>'SÖYLEMEZOĞLU',
    'icerik'=>'Şirketin Hakkımızda Kısmına Buradan Erişebilirsiniz',
    'text1_icon'=>'icon-truck',
    'text1'=>'Ücretsiz Kargo',
    'text1_icerik'=>'Ürünlerinize ücretsiz kargo sağlanır',
    'text2_icon'=>'icon-refresh2',
    'text2'=>'Geri İade',
    'text2_icerik'=>'7 gün içinde geri iade sağlarız.',
    'text3_icon'=>'icon-help',
    'text3'=>'Destek',
    'text3_icerik'=>'7/24 Bize ulaşabilirsiniz.',

     ]);


    }
}
