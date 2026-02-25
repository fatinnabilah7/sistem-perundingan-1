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
        // Menambah kolum peranan selepas skop_id
        $table->string('peranan')->nullable()->default('AHLI')->after('skop_id');
    });
}

public function down(): void
{
    Schema::table('spp_personel_permohonan', function (Blueprint $table) {
        $table->dropColumn('peranan');
    });
}
};
