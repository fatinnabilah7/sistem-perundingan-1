<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppProjek extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'spp_projek';

    /**
     * Kunci utama yang terkait dengan tabel.
     *
     * @var string
     */
    protected $primaryKey = 'IDPrj';
    public $incrementing = true; // or false if it's not auto-increment
    protected $keyType = 'int';

    /**
     * Menunjukkan apakah model harus diberi stempel waktu.
     *
     * @var bool
     */
    public $timestamps = false; // tiada created_at / updated_at dalam table

    /**
     * Atribut-atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'Prj_Nama',
        'Prj_TkhDaftar',
        'NamaKem',
        'NamaAgensi',
        'Prj_TkhKemaskini',
        'Prj_UsrKemaskini',
        'Prj_Status'
    ];

    /**
     * Atribut yang harus di-cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'Prj_TkhDaftar' => 'date',
    ];

    /**
     * Relasi many-to-many dengan model SppPersonel.
     */
  public function personel()
{
   return $this->belongsToMany(
        SppPersonel::class,
        'spp_personel_permohonan', // Jadual perantaraan
        'id_permohonan',           // FK merujuk ke spp_permohonan.id
        'id_personnel',            // FK merujuk ke spp_personel.IDPersonel
        'id_permohonan',           // Key dalam spp_projek (sesuaikan jika berbeza)
        'IDPersonel'               // Key dalam spp_personel
    );
    
}




public function aktivitiLogs()
{
    // Menggunakan id_projek sebagai foreign key di jadual spp_projek_aktiviti
    return $this->hasMany(SppProjekAktiviti::class, 'id_projek', 'IDPrj');
}

public function personnel() // Renamed to plural 'personnel' for clarity
{
    return $this->belongsToMany(
        SppPersonel::class,
        'spp_personel_permohonan', 
        'id_permohonan',           
        'id_personnel',            
        'IDPrj',                   
        'IDPersonel'               
    )
    ->join('spp_permohonan', 'spp_personel_permohonan.id_permohonan', '=', 'spp_permohonan.id')
    ->whereColumn('spp_permohonan.IDPrj', 'spp_projek.IDPrj');
}

public function permohonan()
{
    // Ensure 'IDPrj' matches the column name in both tables
    return $this->hasMany(SppPermohonan::class, 'IDPrj', 'IDPrj');
}
}

