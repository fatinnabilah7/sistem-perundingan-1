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
         Schema::create('SPP_KATEGORI_PERKHIDMATAN', function (Blueprint $table) {
            $table->increments('id');
            $table->string('trek', 1000);
            $table->string('skop', 1000);
            $table->string('keterangan', 1000);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_KATEGORI_PERKHIDMATAN');
    }
};
