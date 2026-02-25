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
               Schema::create('SPP_PERTANYAAN', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kementerian');
            $table->string('agensi');
            $table->string('tajuk');
            $table->string('jenis');
            $table->text('butiran');
            $table->string('bahagian')->nullable();
            $table->string('emel');
            $table->string('nopejabat', 12)->nullable();
            $table->string('nobimbit', 12)->nullable();
            $table->text('maklumbalas')->nullable();
            $table->integer('status');
            $table->timestamp('tarikh', 6)->useCurrent()->useCurrentOnUpdate();
            $table->string('fileName')->nullable();
            $table->string('fileName2', 100)->nullable();
            $table->integer('faq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERTANYAAN');
    }
};
