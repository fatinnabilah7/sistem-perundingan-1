<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppAgensi extends Model
{
    use HasFactory;

    protected $table = 'spp_agensi';
    protected $primaryKey = 'IDAgensi';
    public $timestamps = false;

    protected $fillable = [
        'kod_agensi',
        'nama_agensi',
        'kod_kem',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kementerian()
    {
        return $this->belongsTo(SppKementerian::class, 'kod_kem', 'kod_kem');
    }
}
