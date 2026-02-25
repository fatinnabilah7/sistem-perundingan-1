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
           Schema::create('SPP_AGENSI', function (Blueprint $table) {
            $table->increments('IDAgensi');
            $table->integer('kod_agensi');
            $table->string('nama_agensi');
            $table->integer('kod_kem');
            $table->tinyInteger('is_active');
            $table->date('created_at')->nullable();
            $table->date('updated_at')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_AGENSI');
    }
};
