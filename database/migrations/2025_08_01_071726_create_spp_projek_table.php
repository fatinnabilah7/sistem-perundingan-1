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
           Schema::create('SPP_PROJEK', function (Blueprint $table) {
            $table->increments('IDPrj');
            $table->text('Prj_Nama');
            $table->date('Prj_TkhDaftar')->nullable();
            $table->string('NamaKem', 100)->nullable();
            $table->string('NamaAgensi', 100)->nullable();
            $table->dateTime('Prj_TkhKemaskini')->nullable();
            $table->string('Prj_UsrKemaskini', 30)->nullable();
            $table->integer('Prj_Status')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PROJEK');
    }
};
