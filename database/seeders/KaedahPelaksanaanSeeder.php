<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaedahPelaksanaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('SPP_KAEDAH_PELAKSANAAN')->insert([
            ['Kaedah_Plksnaan' => 'Jawatankuasa Pemantauan Projek ICT Sektor Awam (JPPI)', 'Keterangan' => ''],
            ['Kaedah_Plksnaan' => 'Program Kepakaran', 'Keterangan' => 'Bootcamp, Seminar dan Taklimat'],
            ['Kaedah_Plksnaan' => 'Penilaian Projek', 'Keterangan' => 'JTISA, BPPD'],
            ['Kaedah_Plksnaan' => 'Penilaian Perolehan', 'Keterangan' => 'Jawatankuasa Penilaian Tender, Jawatankuasa Teknikal Projek ICT, Value Management Kementerian Ekonomi/ UKAS'],
            ['Kaedah_Plksnaan' => 'Mesyuarat / Perbincangan', 'Keterangan' => 'Jawatankuasa Teknikal ICT, Jawatankuasa Pemandu Projek ICT'],
            ['Kaedah_Plksnaan' => 'Jaminan Kualiti', 'Keterangan' => ''],
            ['Kaedah_Plksnaan' => 'Kajian / Penyelidikan', 'Keterangan' => ''],
            ['Kaedah_Plksnaan' => 'Penerbitan', 'Keterangan' => 'Buletin Digital'],
        ]);
    }
}
