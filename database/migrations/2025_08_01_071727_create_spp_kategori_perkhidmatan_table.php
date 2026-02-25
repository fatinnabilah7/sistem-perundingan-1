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
          Schema::create('SPP_KATEGORI_PERMOHONAN', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kategori_permohonan', 600);
            $table->string('definisi', 600);
            $table->string('kaedah_pelaksanaan', 3000);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_KATEGORI_PERMOHONAN');
    }
};
