<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppStatusProjek extends Model
{
    use HasFactory;

    // Nama jadual dalam pangkalan data
    protected $table = 'spp_status_projek';

    // Tambahkan 'nama_status' ke dalam fillable
    protected $fillable = [
        'nama_status',
    ];

    // Jika jadual anda tidak mempunyai kolum created_at & updated_at
    public $timestamps = true; 
}