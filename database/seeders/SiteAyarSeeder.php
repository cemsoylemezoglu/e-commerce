<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SiteAyar;

class SiteAyarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

  SiteAyar::create([
  'isim'=>'Adres',
  'veri'=>'Elazığ Adres bilgileri'


  ]);


    SiteAyar::create([
  'isim'=>'Telefon numarı',
  'veri'=>'05555551297'


  ]);


  SiteAyar::create([
  'isim'=>'Mail Adresi',
  'veri'=>'info@soylemezoglu.com'


  ]);



  SiteAyar::create([
  'isim'=>'Harita',
  'veri'=>null


  ]);







    }
}
