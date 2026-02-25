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
          Schema::create('SPP_SEJARAH_PERMOHONAN', function (Blueprint $table) {
            $table->increments('IDHstry');
            $table->integer('IDMohon');
            $table->string('Hstry_Nama', 80);
            $table->string('Hstry_Bhgn', 80);
            $table->string('Hstry_Jwtn', 80);
            $table->string('Hstry_Emel', 80);
            $table->dateTime('Hstry_Trkh');
            $table->string('Hstry_User', 30);
            $table->string('Hstry_Agensi', 30);
            $table->string('Hstry_Kem', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_SEJARAH_PERMOHONAN');
    }
};
