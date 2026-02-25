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
        Schema::create('SPP_STATUS_PERMOHONAN', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_permohonan')->nullable();
            $table->string('status', 50);
            $table->string('file_name', 100)->nullable();
            $table->text('remark');
            $table->string('user', 100);
            $table->timestamp('datetime')->useCurrent()->useCurrentOnUpdate();
            $table->string('kategori');
            $table->string('bidang')->nullable();
            $table->string('no_ddms');
            $table->date('tarikh_keputusan')->nullable();
            $table->string('tajuk_surat');
            $table->string('nama_fail2')->nullable();
            $table->date('tarikh_mesyuarat')->nullable();
            $table->string('fail_mesy', 100)->nullable();
            $table->text('ulasan')->nullable();
            $table->date('tarikh_taklimat')->nullable();
            $table->string('ulasan_taklimat')->nullable();
            $table->string('personel')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_STATUS_PERMOHONAN');
    }
};
