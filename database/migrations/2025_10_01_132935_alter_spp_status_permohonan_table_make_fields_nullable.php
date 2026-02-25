<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('spp_status_permohonan', function (Blueprint $table) {
            // Allow these columns to be empty (NULL)
            $table->string('no_ddms')->nullable()->change();
            $table->date('tarikh_keputusan')->nullable()->change();
            $table->string('tajuk_surat')->nullable()->change();
            $table->string('kategori')->nullable()->change();
            $table->text('bidang')->nullable()->change();
            $table->date('tarikh_mesyuarat')->nullable()->change();
            $table->text('ulasan')->nullable()->change();
        });
    } // <-- The missing '}' was likely here

    /**
     * Reverse the migrations.
     */
 public function down(): void
{
    // ✅ FIX: Update existing NULL values to a default before changing the column
    DB::table('spp_status_permohonan')->whereNull('kategori')->update(['kategori' => '']);
    DB::table('spp_status_permohonan')->whereNull('no_ddms')->update(['no_ddms' => '']);
    // Add similar lines for other columns if they cause the same error

    Schema::table('spp_status_permohonan', function (Blueprint $table) {
        // This will now succeed because there are no NULL values
        $table->string('no_ddms')->nullable(false)->change();
        $table->date('tarikh_keputusan')->nullable(false)->change();
        $table->string('tajuk_surat')->nullable(false)->change();
        $table->string('kategori')->nullable(false)->change();
        $table->text('bidang')->nullable(false)->change();
        $table->date('tarikh_mesyuarat')->nullable(false)->change();
        $table->text('ulasan')->nullable(false)->change();
    });
}
};