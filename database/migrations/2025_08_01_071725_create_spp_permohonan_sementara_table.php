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
            Schema::create('SPP_PERMOHONAN_SEMENTARA', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('tajuk', 500)->nullable();
            $table->string('kategori');
            $table->string('bidang');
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
            $table->longText('catatan')->nullable();
            $table->string('fileName', 100);
            $table->dateTime('tarikh_mohon')->useCurrent();
            $table->string('status', 15)->default('BARU');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERMOHONAN_SEMENTARA');
    }
};
