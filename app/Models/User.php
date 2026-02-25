<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'spp_pengguna'; // <-- pakai table spp_pengguna

    protected $fillable = [
        'nama', 'email', 'password', // ikut column dalam spp_pengguna
    ];

    protected $hidden = [
        'password',
    ];
}
