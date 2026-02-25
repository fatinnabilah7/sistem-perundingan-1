<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
 public function run(): void
    {
        $this->call([
            StatusPermohonanSeeder::class,
            KategoriPermohonanSeeder::class,
            KaedahPelaksanaanSeeder::class,
            KategoriPerkhidmatanSeeder::class,
            UserSeeder::class,
            KementerianSeeder::class,
            BahagianSeeder::class,
            ProjekSeeder::class, 
            AgensiSeeder::class,
            PersonelSeeder::class,
            SppSkimPerkhidmatanSeeder::class
   
        ]);
    }
}
