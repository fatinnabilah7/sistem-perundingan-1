<?php

namespace App\Models;

// IMPORTANT: We use these to enable login capability
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\SppKategoriPerkhidmatan;
use App\Models\SppProjek;

class SppPersonel extends Authenticatable // Changed from Model to Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'spp_personel'; 
    protected $primaryKey = 'IDPersonel';
    public $timestamps = false; 

    protected $fillable = [
        'NamaPer',
        'JawatanPer',
        'GredPer',      
        'BahagianPer',  
        'SeksyenPer',
        'UnitPer',
        'EmelPer',
        'NoHPis',
        'password',
        'is_active',
        'created_date', 
        'updated_date', 
        'created_by',   
        'id_catalog',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Authentication Overrides
    |--------------------------------------------------------------------------
    | Laravel looks for 'email' and 'password' by default. 
    | We point it to your specific column names if they differ.
    */

    public function getAuthPassword()
    {
        return $this->password;
    }

    /*
    |--------------------------------------------------------------------------
    | New Relationships for Activity Tracking
    |--------------------------------------------------------------------------
    */

    public function aktivitiLogs()
    {
        return $this->hasMany(SppProjekAktiviti::class, 'id_personel', 'IDPersonel');
    }

    public function aktivitiProjek()
    {
        return $this->hasMany(SppProjekAktiviti::class, 'id_personel', 'IDPersonel');
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Relationships (Maintained for backward compatibility)
    |--------------------------------------------------------------------------
    */

    public function permohonan()
    {
        // UPDATE: Added 'peranan' to withPivot to support the new role selection
        return $this->belongsToMany(
            SppPermohonan::class,
            'spp_personel_permohonan',
            'id_personnel',
            'id_permohonan'
        )->withPivot('skop_id', 'peranan');
    }

    public function projek()
    {
        return $this->belongsToMany(
            \App\Models\SppProjek::class,
            'spp_personel_projek',
            'IDPersonel',
            'idPrj'
        );
    }

    public function projects()
    {
        // Instead of belongsToMany, we use a manual join starting from SppProjek
        return SppProjek::query()
            ->join('spp_permohonan', 'spp_projek.IDPrj', '=', 'spp_permohonan.IDPrj')
            ->join('spp_personel_permohonan', 'spp_permohonan.id', '=', 'spp_personel_permohonan.id_permohonan')
            ->where('spp_personel_permohonan.id_personnel', $this->IDPersonel)
            ->select('spp_projek.*');
    }

    public function skop()
    {
        return $this->belongsTo(SppKategoriPerkhidmatan::class, 'pivot_skop_id', 'id');
    }

    public function getEmailForPasswordReset()
    {
        return $this->EmelPer . '@jdn.gov.my';
    }

    public function routeNotificationForMail($notification)
    {
        return $this->EmelPer . '@jdn.gov.my';
    }

    public function sendPasswordResetNotification($token)
    {
        // Use the custom notification class we just created
        $this->notify(new \App\Notifications\PersonelResetPassword($token));
    }
}