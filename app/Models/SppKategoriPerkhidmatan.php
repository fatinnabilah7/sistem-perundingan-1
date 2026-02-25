<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppKategoriPerkhidmatan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Note: The legacy file used a table named 'catalog'.
     * We are using a more consistent name here.
     * @var string
     */
    protected $table = 'spp_kategori_perkhidmatan';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'trek',
        'skop',
        'keterangan',
    ];

    public function kategoriPermohonan()
{
    return $this->belongsTo(SppKategoriPermohonan::class, 'kategori');
}


// Ambil bidang berdasarkan array id dalam column 'bidang'
public function bidangPerkhidmatan()
{
    return $this->belongsToMany(SppKategoriPerkhidmatan::class, 'status_permohonan_bidang', 'status_permohonan_id', 'catalog_id');
}
}
