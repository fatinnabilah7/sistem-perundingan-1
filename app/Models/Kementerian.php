<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kementerian extends Model
{
    protected $table = 'spp_kementerian';
    protected $primaryKey = 'IDKem';
    public $timestamps = true;

    protected $fillable = [
        'kod_kem', 'nama_kem', 'is_active',
        'created_by', 'updated_by'
    ];

    public function agensi()
    {
        return $this->hasMany(Agensi::class, 'kod_kem', 'kod_kem');
    }
}
