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
        Schema::create('SPP_PERSONEL_PERMOHONAN', function (Blueprint $table) {
            $table->integer('id');
            $table->integer('id personnel');
            $table->integer('id_permohonan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERSONEL_PERMOHONAN');
    }
};
