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
        // For ...create_spp_pmo_table.php
        Schema::create('SPP_PMO', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username')->unique();
            $table->string('category', 30)->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('name', 150);
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('telephone', 100);
            $table->boolean('is_active')->default(false);
            $table->string('activation_token', 64)->nullable();
            $table->timestamp('activation_token_expires_at')->nullable();
            $table->string('password_reset_token', 64)->nullable();
            $table->dateTime('password_reset_token_expires_at')->nullable();
            $table->timestamps();
            $table->ipAddress('ip_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PMO');
    }
};
