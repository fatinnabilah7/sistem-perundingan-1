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
    // Check if the table does NOT exist before creating it
    if (!Schema::hasTable('spp_personel_projek')) {
        Schema::create('spp_personel_projek', function (Blueprint $table) {
            // Your table columns (id, created_at, updated_at, etc.) go here
            $table->id();
            // Add other columns if you have them
            $table->timestamps();
        });
    }
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SPP_PERSONEL_PROJEK');
    }
};
