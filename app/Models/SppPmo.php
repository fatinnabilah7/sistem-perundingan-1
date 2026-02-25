<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\PmoResetPassword;

class SppPmo extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'spp_pmo'; // Laravel convention is lowercase snake_case

    public $timestamps = true; // Assumes you have created_at and updated_at columns

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'telephone',
        'is_active',
        'activation_token',
        'activation_token_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'activation_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'activation_token_expires_at' => 'datetime',
        'is_active' => 'boolean',

    ];

   public function sendPasswordResetNotification($token)
    {
        $this->notify(new PmoResetPassword($token));
    }
}
