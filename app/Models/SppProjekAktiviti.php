<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppProjekAktiviti extends Model
{
    protected $table = 'spp_projek_aktiviti';

    // Allow these fields to be saved via SppProjekAktiviti::create()
    protected $fillable = [
        'id_projek',
        'id_personel',
        'deskripsi_aktiviti',
        'tarikh_kemaskini',
        'fail_lampiran'
    ];

    // Relationship to show who recorded the activity
    public function personnel()
    {
        return $this->belongsTo(SppPersonel::class, 'id_personel', 'IDPersonel');
    }

    public function projek()
    {
        return $this->belongsTo(SppProjek::class, 'id_projek', 'IDPrj');
    }
}