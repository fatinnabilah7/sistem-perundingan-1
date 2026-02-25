<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomVerifyEmail;

class SppPengguna extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $table = 'spp_pengguna';
    public $timestamps = true;


    protected $fillable = [
        'nama_penuh',
        'email',
        'notel',
        'kementerian',
        'agensi',
        'jawatan',
        'kata_laluan',
        'isJPICT',
       'activation_token',
    'token_expiration',
    'is_active',
    'email_verified_at',
    ];

    protected $hidden = [
        'kata_laluan',
    ];

protected $casts = [
    'is_active' => 'integer',
    'isJPICT' => 'boolean',
    'token_expiration' => 'datetime',
    'email_verified_at' => 'datetime',
];

    public function getAuthPassword()
    {
        return $this->kata_laluan;
    }

    public function kementerianRelasi()
    {
        return $this->belongsTo(SppKementerian::class, 'kementerian', 'kod_kem');
    }

    public function relationAgensi()
    {
        return $this->belongsTo(SppAgensi::class, 'agensi', 'kod_agensi');
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail());
    }

    public function getEmailForVerification()
    {
        return $this->email;
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->is_active == 1;
    }

public function markEmailAsVerified(): bool
{
    // forceFill memastikan is_active dikemaskini terus ke database
    return $this->forceFill([
        'is_active' => 1,
        'email_verified_at' => now(),
    ])->save();
}

}
