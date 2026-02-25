<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('spp_status_permohonan', function (Blueprint $table) {
            // Tukar jenis lajur kepada TEXT untuk membenarkan data yang panjang
            $table->text('file_name')->nullable()->change();
            $table->text('nama_fail2')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spp_status_permohonan', function (Blueprint $table) {
            // Kembalikan kepada string jika migrasi diundur (rollback)
            $table->string('file_name')->nullable()->change();
            $table->string('nama_fail2')->nullable()->change();
        });
    }
};