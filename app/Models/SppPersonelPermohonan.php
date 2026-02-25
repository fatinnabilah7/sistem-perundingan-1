<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SppPersonelPermohonan extends Pivot
{
    use HasFactory;

    protected $table = 'spp_personel_permohonan';
    
    // Mengekalkan tetapan asal anda
    public $timestamps = false;

    /**
     * UPDATE: Menambah 'peranan' ke dalam fillable agar boleh disimpan.
     */
    protected $fillable = [
        'id_personnel',
        'id_permohonan',
        'skop_id',
        'peranan', // Tambah kolum baru di sini
    ];

    /**
     * Mengekalkan hubungan asal dengan pembetulan pada foreign key 
     * merujuk kepada IDPersonel dalam jadual SppPersonel.
     */
    public function personnel()
    {
        return $this->belongsTo(SppPersonel::class, 'id_personnel', 'IDPersonel');
    }

    /**
     * Mengekalkan hubungan asal ke Permohonan.
     */
    public function permohonan()
    {
        return $this->belongsTo(SppPermohonan::class, 'id_permohonan', 'id');
    }

    /**
     * Mengekalkan hubungan asal ke Kategori Perkhidmatan (Skop).
     */
public function skop()
{
    // Pastikan ini merujuk kepada model SppKategoriPerkhidmatan
    return $this->belongsTo(SppKategoriPerkhidmatan::class, 'skop_id', 'id');
}
}