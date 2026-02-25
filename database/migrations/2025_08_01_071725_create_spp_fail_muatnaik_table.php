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
            Schema::create('SPP_FAIL_MUATNAIK', function (Blueprint $table) {
            $table->increments('id');
            $table->string('module');
            $table->integer('module_id');
            $table->string('original_name');
            $table->string('encrypted_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_FAIL_MUATNAIK');
    }
};
