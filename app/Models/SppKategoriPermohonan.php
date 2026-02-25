<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppKategoriPermohonan extends Model
{
    use HasFactory;
    protected $table = 'spp_kategori_permohonan';
    public $timestamps = false;

     protected $fillable = [
        'kategori_permohonan',
        'definisi',
        'kaedah_pelaksanaan', 
    ];
}
