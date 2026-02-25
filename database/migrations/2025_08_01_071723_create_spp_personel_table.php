<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */ public function up(): void
    {
    Schema::create('SPP_PERSONEL', function (Blueprint $table) {
            $table->increments('IDPersonel');
            $table->string('NamaPer')->nullable();
            $table->string('JawatanPer')->nullable();
            $table->string('GredPer', 50)->nullable();
            $table->string('BahagianPer')->nullable();
            $table->string('SeksyenPer')->nullable();
            $table->string('UnitPer')->nullable();
            $table->string('EmelPer', 20)->nullable();
            $table->string('NoHPis', 20)->nullable();
            $table->boolean('is_active')->nullable();
            $table->dateTime('created_date')->nullable();
            $table->dateTime('updated_date')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('id_catalog');
        });

    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERSONEL');
    }
};
