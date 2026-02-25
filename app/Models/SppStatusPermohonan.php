<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\User;


class SppStatusPermohonan extends Model
{
    use HasFactory;
    
    protected $table = 'spp_status_permohonan';
    public $timestamps = false;
    
    // Pastikan kedua-dua lajur fail ada dalam fillable
     protected $fillable = [
        'id_permohonan',
        'status',
        'remark',
        'user',
        'datetime',
        'no_ddms',
        'tarikh_keputusan',
        'tajuk_surat',
        'kategori',
        'bidang',
        'tarikh_mesyuarat',
        'ulasan',
        'file_name', // Corresponds to 'files_semakan'
        'nama_fail2', // Corresponds to 'files_keputusan'
        'fail_mesy'

    ];
    
    protected $casts = [
        'files_semakan' => 'array',
        'files_keputusan' => 'array',
        'files_mesyuarat' => 'array',
        'created_at' => 'datetime', // Anda mungkin sudah ada ini
        'updated_at' => 'datetime', // Anda mungkin sudah ada ini
    ];


 

   
    public function permohonan()
{
    return $this->belongsTo(\App\Models\SppPermohonan::class, 'id_permohonan', 'id');
}

  
    public function getFilesSemakanAttribute(): array
    {
        // Baris dd() telah dipadam. Ini adalah kod akhir.
        $files = json_decode($this->attributes['file_name'] ?? '[]', true);
        if (!is_array($files)) return [];

        return collect($files)->map(fn($file) => [
            'name' => $file['name'] ?? 'Nama tidak diketahui',
            'url'  => Storage::url($file['path'] ?? ''),
        ])->toArray();
    }

    /**
     * Accessor untuk fail KEPUTUSAN.
     */
    public function getFilesKeputusanAttribute(): array
    {
        $files = json_decode($this->attributes['nama_fail2'] ?? '[]', true);
        if (!is_array($files)) return [];
        
        return collect($files)->map(fn($file) => [
            'name' => $file['name'] ?? 'Nama tidak diketahui',
            'url'  => Storage::url($file['path'] ?? ''),
        ])->toArray();
    }
    
    /**
     * Accessor untuk fail MESYUARAT.
     */
    public function getFilesMesyuaratAttribute(): array
    {
        $files = json_decode($this->attributes['fail_mesy'] ?? '[]', true);
        if (!is_array($files)) return [];
        
        return collect($files)->map(fn($file) => [
            'name' => $file['name'] ?? 'Nama tidak diketahui',
            'url'  => Storage::url($file['path'] ?? ''),
        ])->toArray();
    }

    public function kategoriPermohonan()
{
    return $this->belongsTo(SppKategoriPermohonan::class, 'kategori', 'id');
}
  public function getBidangListAttribute()
    {
        if (empty($this->bidang)) {
            return collect();
        }

        $ids = array_map('trim', explode(',', $this->bidang));

        return SppKategoriPerkhidmatan::whereIn('id', $ids)->get(['id', 'skop']);
    }

    public function pmoProfile()
    {
        // Jika sejarah simpan NAMA, gunakan 'user' sebagai foreign key
        // Jika sejarah simpan ID, sila tukar 'user' kepada 'user_id'
        return $this->belongsTo(SppPmo::class, 'user', 'name'); 
    }


}
