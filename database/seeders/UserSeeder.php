<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a PMO user
        DB::table('SPP_PMO')->insert([
            'name' => 'PMO Admin',
            'username' => 'pmo_admin',
            'email' => 'pmo@example.com',
            'password' => Hash::make('password'), // Hash the password
            'telephone' => '0123456789',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create an Agency user
        DB::table('SPP_PENGGUNA')->insert([
            'nama_penuh' => 'Agensi User',
            'email' => 'agensi@example.com',
            'kementerian' => 'KEMENTERIAN DIGITAL',
            'agensi' => 'JABATAN DIGITAL NEGARA (JDN)',
            'jawatan' => 'Pegawai',
            'notel' => '0987654321',
            'kata_laluan' => Hash::make('password'), // Hash the password
            'is_active' => 1,
            'isJPICT' => 'N',
        ]);
    }
}
