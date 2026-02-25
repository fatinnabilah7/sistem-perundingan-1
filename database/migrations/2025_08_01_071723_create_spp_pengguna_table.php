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
     Schema::create('SPP_PENGGUNA', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_penuh', 100);
            $table->string('email', 100)->unique();
            $table->string('kementerian', 100);
            $table->string('agensi', 100);
            $table->string('jabatan', 100)->nullable();
            $table->string('jawatan', 100);
            $table->string('notel', 15);
            $table->string('kata_laluan', 100);
            $table->string('activation_token')->nullable();
            $table->dateTime('token_expiration')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('isJPICT', 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PENGGUNA');
    }
};
