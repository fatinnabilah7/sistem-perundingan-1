<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriPermohonanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('SPP_KATEGORI_PERMOHONAN')->insert([
            [
                'kategori_permohonan' => 'Khidmat Nasihat',
                'definisi' => 'Khidmat Nasihat ICT adalah perkhidmatan bimbingan kepada agensi dalam membangunkan pelan,program,projek ICT atau menyelesaikan isu, masalah berkaitan ICT.Khidmat nasihat dilaksanakan dalam tempoh yang singkat atau berkala seperti dikehendaki oleh agensi.Khidmat Nasihat ICT tidak memerlukan kontrak perjanjian, mencukupi kehadiran dalam sesi yang diperlukan oleh pihak agensi.',
                'kaedah_pelaksanaan' => 'Khidmat Nasihat ICT dilaksanakan melalui kaedah berikut:\r\na)Khidmat nasihat ICT melalui Mesyuarat Jawatankuasa Teknikal Projek, Mesyuarat Jawatankuasa Pemandu Projek dan perbincangan Pasukan Projek berdasarkan jemputan dari masa ke semasa daripada agensi.\r\nb)Sebagai penceramah atau fasilitator dalam sesi taklimat, kursus atau bootcamp yang dianjurkan oleh agensi.\r\nc)Sebagai ahli atau penasihat dalam penyediaan Spesifikasi Teknikal perolehan projek ICT.  \r\nd)Khidmat nasihat ICT dalam sesi makmal value management (VM), penyediaan cadangan peruntukan dan cadangan permohonan projek ICT.  \r\ne)Penglibatan dalam kajian projek bermasalah dan mencadangkan cadangan penyelesaian'
            ],
            [
                'kategori_permohonan' => 'Khidmat Perundingan',
                'definisi' => 'Khidmat Perundingan ICT adalah perkhidmatan yang diberikan berbentuk handholding dalam membangunkan pelan/ inisiatif/ program/ projek bagi skop kerja dan dilaksanakan dalam tempoh masa yang panjang bergantung kepada keperluan dipersetujui dalam menyelesaikan sesuatu projek. Pelaksanaan khidmat perundingan ICT berbentuk satu projek.',
                'kaedah_pelaksanaan' => 'Khidmat Perundingan ICT dilaksanakan melalui kaedah analisis proses, perbincangan dan mesyuarat projek, atau sesi bengkel berterusan sehingga mencapai serahan khidmat perundingan yang dipersetujui.'
            ],
        ]);
    }
}
