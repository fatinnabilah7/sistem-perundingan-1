<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppLogAktiviti extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'spp_log_aktiviti'; // Sesuaikan dengan nama tabel Anda

    /**
     * Menonaktifkan stempel waktu 'updated_at' karena tidak relevan untuk log.
     */
    const UPDATED_AT = null;

    /**
     * Atribut-atribut yang harus di-cast ke tipe data asli.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Atribut-atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_name',
        'email',
        'activity',
        'ip_address',
        'user_agent',
        'created_at',
    ];
}
