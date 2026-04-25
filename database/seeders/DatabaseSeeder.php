<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Database\Factories\UrunFactory;
use Illuminate\Database\Seeder;
use App\Models\Urun;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        $this->call([
            SliderSeeder::class,
            KategoriSeeder::class,
            HakkimizdaSeeder::class,
            SiteAyarSeeder::class,
            //UrunSeeder::class,

        ]);




    }
}
