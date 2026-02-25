<?php
// FILE: database/seeders/KategoriPerkhidmatanSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriPerkhidmatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('SPP_KATEGORI_PERKHIDMATAN')->insert([
            [
                'id' => 3,
                'trek' => 'TREK STRATEGIS',
                'skop' => 'PERANCANGAN STRATEGIK ICT',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam pengurusan strategik ICT meliputi perkara berikut iaitu :
•	Pelan Strategik Pendigitalan (PSP);
•	Kajian Separuh Penggal (KSP) PSP; dan 
•	Enterprise Architecture (EA) Agensi 
supaya selaras dengan Pelan Strategik Pendigitalan Sektor Awam (PSPSA) berdasarkan Garis Panduan Penyediaan Perancangan Pelan Strategik Pendigitalan Sektor Awam (PerSPSA) dan MyGovEA.'
            ],
            [
                'id' => 4,
                'trek' => 'TREK STRATEGIS',
                'skop' => 'PENGURUSAN PROJEK ICT',
                'keterangan' => 'Memberi khidmat perundingan dan nasihat dalam pengurusan projek-projek ICT sector  sector awam berdasarkan Pekeliling Transformasi Perkhidmatan Awam (PTPA) Bilangan 3 Tahun 2018 dan amalan terbaik pengurusan projek ICT.'
            ],
            [
                'id' => 5,
                'trek' => 'TREK STRATEGIS',
                'skop' => 'PENGURUSAN MAKLUMAT',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat bagi projek berkaitan Sains Data, Pengurusan Pengetahuan dan Maklumat Digital.'
            ],
            [
                'id' => 6,
                'trek' => 'TREK PEMBANGUNAN SISTEM',
                'skop' => 'PEMBANGUNAN SISTEM',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam aplikasi dalam talian termasuk kajian keperluan, analisis sistem, reka bentuk sistem pemprograman, pengujian, pelaksanaan dan penyenggaraan.'
            ],
            [
                'id' => 7,
                'trek' => 'TREK PEMBANGUNAN SISTEM',
                'skop' => 'PENGURUSAN PANGKALAN DATA	',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam reka bentuk dan pengurusan pangkalan data termasuk integrasi dan migrasi.'
            ],
            [
                'id' => 8,
                'trek' => 'TREK PEMBANGUNAN SISTEM',
                'skop' => 'PENGURUSAN JAMINAN KUALITI',
                'keterangan' => 'Memberikan khidmat perundingan dan nasihat berkenaan jaminan kualiti dalam projek pembangunan sistem agensi sektor awam seperti pengujian prestasi, verification and validation dan kaedah penganggaran kos berdasarkan fungsi sistem.'
            ],
            [
                'id' => 9,
                'trek' => 'TREK TEKNIKAL',
                'skop' => 'PENGURUSAN PUSAT DATA	',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam perancangan, pembangunan dan pengoperasian pusat data.'
            ],
            [
                'id' => 10,
                'trek' => 'TREK TEKNIKAL',
                'skop' => 'PENGURUSAN RANGKAIAN ICT',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam reka bentuk, pengurusan prestasi, trouble shooting dan pengurusan konfigurasi rangkaian.'
            ],
            [
                'id' => 11,
                'trek' => 'TREK TEKNIKAL',
                'skop' => 'PENGURUSAN KESELAMATAN MAKLUMAT',
                'keterangan' => 'Menyediakan khidmat pembangunan, perundingan dan nasihat dalam pengurusan keselamatan maklumat seperti tadbir urus keselamatan maklumat, Polisi Keselamatan Siber (PKS) Agensi/Jabatan, Pelan Pengurusan Keselamatan Maklumat (Information Security Management Plan, ISMP) bagi pengurusan mitigasi risiko keselamatan maklumat projek ICT, penilaian tahap keselamatan rangkaian dan sistem ICT serta Pelan Pemulihan Bencana ICT (Disaster Recovery Plan, DRP) bagi kesinambungan perkhidmatan ICT.'
            ],
        ]);
    }
}
