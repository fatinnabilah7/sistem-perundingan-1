<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppKementerian extends Model
{
    use HasFactory;

    protected $table = 'spp_kementerian';
    protected $primaryKey = 'IDKem';
    public $timestamps = false;

    protected $fillable = [
        'kod_kem',
        'nama_kem',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function agensi()
    {
        return $this->hasMany(SppAgensi::class, 'kod_kem', 'kod_kem');
    }
}
