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
    Schema::table('spp_personel', function (Blueprint $table) {
        // Adding password after EmelPer and remember_token for persistent login
        $table->string('password')->nullable()->after('EmelPer');
        $table->rememberToken()->after('password');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spp_personel', function (Blueprint $table) {
            //
        });
    }
};
