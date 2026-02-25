<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    // Semak jika kolum belum wujud baru tambah
    if (!Schema::hasColumn('spp_projek_aktiviti', 'fail_lampiran')) {
        Schema::table('spp_projek_aktiviti', function (Blueprint $table) {
            $table->string('fail_lampiran')->nullable()->after('tarikh_kemaskini');
        });
    }
}

public function down(): void
{
    if (Schema::hasColumn('spp_projek_aktiviti', 'fail_lampiran')) {
        Schema::table('spp_projek_aktiviti', function (Blueprint $table) {
            $table->dropColumn('fail_lampiran');
        });
    }
}
};