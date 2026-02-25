<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppImpak extends Model
{
    use HasFactory;

    protected $table = 'spp_impak';

    // Tambah ini untuk mengelakkan ralat Mass Assignment
    protected $fillable = [
        'keterangan_impak',
    ];

    public $timestamps = true; 
}