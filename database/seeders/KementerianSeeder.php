<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KementerianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Optional: Truncate the table to avoid duplicate entries if you run it multiple times
        DB::table('spp_kementerian')->truncate();

        $kementerianData = [
            ['IDKem' => 1, 'kod_kem' => 101, 'nama_kem' => 'Jabatan Perdana Menteri (JPM)', 'is_active' => 0, 'created_at' => '2025-01-01', 'updated_at' => '2025-05-22', 'created_by' => '1', 'updated_by' => null],
            ['IDKem' => 2, 'kod_kem' => 103, 'nama_kem' => 'Kementerian Kewangan (MOF)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-05-22', 'created_by' => '1', 'updated_by' => null],
            ['IDKem' => 3, 'kod_kem' => 104, 'nama_kem' => 'Kementerian Pengangkutan (MOT)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-05-22', 'created_by' => '1', 'updated_by' => null],
            ['IDKem' => 4, 'kod_kem' => 105, 'nama_kem' => 'Kementerian Kerja Raya (KKR)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 5, 'kod_kem' => 108, 'nama_kem' => 'Kementerian Pelaburan, Perdagangan dan Industri (MITI)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 6, 'kod_kem' => 114, 'nama_kem' => 'Kementerian Sumber Manusia (KESUMA)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 7, 'kod_kem' => 116, 'nama_kem' => 'Kementerian Perumahan dan Kerajaan Tempatan (KPKT)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 8, 'kod_kem' => 117, 'nama_kem' => 'Kementerian Pertahanan (MINDEF)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 9, 'kod_kem' => 119, 'nama_kem' => 'Kementerian Luar Negeri (KLN)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 10, 'kod_kem' => 121, 'nama_kem' => 'Kementerian Belia dan Sukan (KBS)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 11, 'kod_kem' => 123, 'nama_kem' => 'Kementerian Kesihatan Malaysia (KKM)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 12, 'kod_kem' => 132, 'nama_kem' => 'Kementerian Perladangan dan Komoditi (KPK)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 13, 'kod_kem' => 134, 'nama_kem' => 'Kementerian Pertanian dan Keterjaminan Makanan (KPKM)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 14, 'kod_kem' => 135, 'nama_kem' => 'Kementerian Pendidikan Malaysia (KPM)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 15, 'kod_kem' => 136, 'nama_kem' => 'Kementerian Pendidikan Tinggi (KPT)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 16, 'kod_kem' => 138, 'nama_kem' => 'Kementerian Pelancongan, Seni dan Budaya (MOTAC)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 17, 'kod_kem' => 139, 'nama_kem' => 'Kementerian Sains, Teknologi dan Inovasi (MOSTI)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 18, 'kod_kem' => 140, 'nama_kem' => 'Kementerian Kemajuan Desa dan Wilayah (KKDW)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 19, 'kod_kem' => 141, 'nama_kem' => 'Kementerian Tenaga dan Sumber Asli (KeTSA)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 20, 'kod_kem' => 143, 'nama_kem' => 'Kementerian Pembangunan Wanita, Keluarga dan Masyarakat (KPWKM)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 21, 'kod_kem' => 144, 'nama_kem' => 'Kementerian Perdagangan Dalam Negeri dan Kos Sara Hidup (KPDN)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 22, 'kod_kem' => 145, 'nama_kem' => 'Kementerian Komunikasi', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 23, 'kod_kem' => 146, 'nama_kem' => 'Kementerian Dalam Negeri (KDN)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 24, 'kod_kem' => 147, 'nama_kem' => 'Kementerian Sumber Asli dan Kelestarian Alam (NRES)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 25, 'kod_kem' => 148, 'nama_kem' => 'Kementerian Wilayah Persekutuan (KWP)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 26, 'kod_kem' => 149, 'nama_kem' => 'Kementerian Pembangunan Usahawan dan Koperasi (KUSKOP)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 27, 'kod_kem' => 150, 'nama_kem' => 'Kementerian Perpaduan Negara (KPN)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 28, 'kod_kem' => 151, 'nama_kem' => 'Kementerian Peralihan Tenaga dan Transformasi Air (PETRA)', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 29, 'kod_kem' => 152, 'nama_kem' => 'Kementerian Ekonomi', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 30, 'kod_kem' => 153, 'nama_kem' => 'Kementerian Digital', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 31, 'kod_kem' => 201, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Johor', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 32, 'kod_kem' => 202, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Kedah', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 33, 'kod_kem' => 203, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Kelantan', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 34, 'kod_kem' => 204, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Melaka', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 35, 'kod_kem' => 205, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Sembilan', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 36, 'kod_kem' => 206, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Pahang', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 37, 'kod_kem' => 207, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Pulau Pinang', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 38, 'kod_kem' => 208, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Perak', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 39, 'kod_kem' => 209, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Perlis', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 40, 'kod_kem' => 210, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Selangor', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 41, 'kod_kem' => 211, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Terengganu', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 42, 'kod_kem' => 361, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Sabah', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
            ['IDKem' => 43, 'kod_kem' => 481, 'nama_kem' => 'Pentadbiran Kerajaan Negeri Sarawak', 'is_active' => 1, 'created_at' => '2025-01-01', 'updated_at' => '2025-01-01', 'created_by' => null, 'updated_by' => null],
        ];

        // Insert data into the table
        DB::table('spp_kementerian')->insert($kementerianData);
    }
}
