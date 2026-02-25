<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SppPersonel;
use Illuminate\Support\Facades\Hash;

class PersonelPasswordSeeder extends Seeder
{
    public function run(): void
    {
        // Define your default password
        $defaultPassword = Hash::make('personel123');

        // Update all personnel records in the spp_personel table
        SppPersonel::query()->update([
            'password' => $defaultPassword
        ]);

        $this->command->info('Semua kata laluan personel telah dikemaskini ke: personel123');
    }
}