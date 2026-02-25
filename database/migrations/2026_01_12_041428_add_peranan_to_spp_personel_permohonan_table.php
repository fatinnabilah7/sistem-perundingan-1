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
    Schema::table('spp_personel_permohonan', function (Blueprint $table) {
        $table->string('peranan')->nullable()->default('AHLI')->after('skop_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spp_personel_permohonan', function (Blueprint $table) {
            //
        });
    }
};
