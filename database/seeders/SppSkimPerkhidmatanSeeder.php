<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SppSkimPerkhidmatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('spp_skim_perkhidmatan')->insert([
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F54 / F14'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F52 / F13'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F48 / F12'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F44 / F10'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F41 / F9'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Penolong Pegawai Teknologi Maklumat', 'gred' => 'FA40 / FA8'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Penolong Pegawai Teknologi Maklumat', 'gred' => 'FA38 / FA7'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Penolong Pegawai Teknologi Maklumat', 'gred' => 'FA32 / FA6'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Penolong Pegawai Teknologi Maklumat', 'gred' => 'FA29 / FA5'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Juruteknik Komputer', 'gred' => 'FT26 / F4'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Juruteknik Komputer', 'gred' => 'FT26 / F3'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Juruteknik Komputer', 'gred' => 'FT22 / F2'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Juruteknik Komputer', 'gred' => 'FT19 / F1'],
            ['kategori_perkhidmatan' => 'Teknologi Maklumat', 'skim_perkhidmatan' => 'Lain-lain', 'gred' => null],
        ]);
    }
}