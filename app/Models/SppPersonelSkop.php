<?php
// FILE: app/Models/SppPersonelSkop.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SppPersonel; // <-- Use the model you just sent
use App\Models\SppKategoriPerkhidmatan; // <-- Use the 'skop' model

class SppPersonelSkop extends Model
{
    use HasFactory;

    // 1. Set the correct table name from your screenshot
    protected $table = 'spp_personel_permohonan';

    public $timestamps = false;

    /**
     * Get the personnel (user) associated with this assignment.
     */
    public function personnel()
    {
        // 2. This is the main fix.
        // It links 'id_personnel' (from this table)
        // to 'IDPersonel' (from the 'spp_personel' table)
        return $this->belongsTo(SppPersonel::class, 'id_personnel', 'IDPersonel');
    }

    /**
     * Get the scope of work.
     */
    public function skop()
    {
        // 3. This links 'skop_id' (from this table)
        // to the 'id' of the 'spp_kategori_perkhidmatan' table.
        // (Assuming 'id' is the primary key of the kategori table)
        return $this->belongsTo(SppKategoriPerkhidmatan::class, 'skop_id', 'id');
    }
}