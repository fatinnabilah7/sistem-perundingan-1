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
         Schema::create('SPP_PERMOHONAN', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id', 6)->nullable();
            $table->string('tajuk')->nullable();
            $table->string('kategori')->nullable();
            $table->integer('ID_Kaedah');
            $table->string('bidang')->nullable();
            $table->string('sumber', 100)->nullable();
            $table->string('name', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('tel', 100)->nullable();
            $table->string('hp', 100)->nullable();
            $table->string('kementerian', 100)->nullable();
            $table->string('agensi', 100)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('jawatan', 100)->nullable();
            $table->string('bahagian', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->text('maklumat');
            $table->string('fileName', 100)->nullable();
            $table->string('fileName2', 100)->nullable();
            $table->dateTime('tarikh_mohon')->useCurrent();
            $table->string('status', 15)->default('BARU');
            $table->string('no_rujukan')->nullable();
            $table->date('tarikh_surat')->nullable();
            $table->string('IDPrj', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERMOHONAN');
    }
};
