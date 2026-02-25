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
          Schema::create('SPP_KAEDAH_PELAKSANAAN', function (Blueprint $table) {
            $table->increments('ID_Kaedah');
            $table->text('Kaedah_Plksnaan');
            $table->text('Keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_KAEDAH_PELAKSANAAN');
    }
};
