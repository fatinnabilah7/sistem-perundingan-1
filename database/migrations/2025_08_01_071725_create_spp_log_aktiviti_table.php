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
            Schema::create('SPP_LOG_AKTIVITI', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_ip_address', 50);
            $table->string('user_agent');
            $table->string('page_url');
            $table->string('referrer_url')->nullable();
            $table->string('email', 100);
            $table->dateTime('created_on')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_LOG_AKTIVITI');
    }
};
