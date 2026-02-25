<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahagianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Assuming your table is named 'spp_bahagian' as requested.
        // If the actual table name is 'bahagian', change it below.
        $tableName = 'spp_bahagian';

        // Optional: Truncate the table to start fresh.
        DB::table($tableName)->truncate();

        $bahagianData = [
            ['Id' => 3, 'Nama' => 'BAHAGIAN PERANCANGAN DAN KOMUNIKASI KORPORAT', 'Status' => 1],
            ['Id' => 4, 'Nama' => 'BAHAGIAN KHIDMAT PENGURUSAN', 'Status' => 1],
            ['Id' => 8, 'Nama' => 'BAHAGIAN PERUNDINGAN DIGITAL', 'Status' => 1],
            ['Id' => 9, 'Nama' => 'BAHAGIAN PEMBANGUNAN STRATEGIK DAN ARKITEKTUR DIGITAL', 'Status' => 1],
            ['Id' => 10, 'Nama' => 'BAHAGIAN PEMBANGUNAN APLIKASI', 'Status' => 1],
            ['Id' => 11, 'Nama' => 'BAHAGIAN PEMBANGUNAN PERKHIDMATAN GUNASAMA INFRASTRUKTUR DAN KESELAMATAN DIGITAL', 'Status' => 1],
            ['Id' => 12, 'Nama' => 'BAHAGIAN KERAJAAN DIGITAL', 'Status' => 1],
            ['Id' => 13, 'Nama' => 'UNIT INTEGRITI', 'Status' => 1],
            ['Id' => 16, 'Nama' => 'UNIT PENYELARASAN DAN KHIDMAT SOKONGAN(UPKS) DIGITAL', 'Status' => 1],
            ['Id' => 19, 'Nama' => 'PEJABAT KETUA PENGARAH', 'Status' => 1],
        ];

        // Insert data into the table
        DB::table($tableName)->insert($bahagianData);
    }
}
