<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPermohonanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('SPP_STATUS_PERMOHONAN')->insert([
            ['status' => 'Baru', 'remark' => 'Initial status', 'user' => 'system', 'kategori' => '', 'no_ddms' => '', 'tajuk_surat' => ''],
            ['status' => 'Dalam Semakan', 'remark' => 'Initial status', 'user' => 'system', 'kategori' => '', 'no_ddms' => '', 'tajuk_surat' => ''],
            ['status' => 'Perlu Perbincangan', 'remark' => 'Initial status', 'user' => 'system', 'kategori' => '', 'no_ddms' => '', 'tajuk_surat' => ''],
            ['status' => 'Lulus', 'remark' => 'Initial status', 'user' => 'system', 'kategori' => '', 'no_ddms' => '', 'tajuk_surat' => ''],
            ['status' => 'Gagal', 'remark' => 'Initial status', 'user' => 'system', 'kategori' => '', 'no_ddms' => '', 'tajuk_surat' => ''],
        ]);
    }
}
