<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage; 
use Carbon\Carbon;
use App\Models\SppKementerian;
use App\Models\SppAgensi;
use App\Models\SppPengguna;


class SppPertanyaan extends Model
{
    use HasFactory;

    /**
     * Beritahu Eloquent bahawa jadual ini tidak mempunyai lajur created_at/updated_at.
     */
    public $timestamps = false;

    /**
     * Nama jadual yang terhubung.
     */
    protected $table = 'spp_pertanyaan';

    /**
     * Atribut-atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'kementerian',
        'agensi',
        'bahagian',
        'emel',
        'nopejabat',
        'nobimbit',
        'jenis',
        'tajuk',
        'butiran',
        'fileName',     
        'fileName2',    
        'id_pengguna',
        'status',
        'maklumbalas', 
        'faq',
        'tarikh'
    ];

    /**
     * Atribut-atribut yang harus di-cast ke tipe bawaan.
     */
    protected $casts = [
        'tarikh' => 'datetime', // Memaksa 'tarikh' menjadi objek Carbon
    ];

    // --- Hubungan (Relationships) ---

    /**
     * Mendefinisikan relasi ke model SppKementerian.
     */
    public function kementerianRelasi()
    {
        // Mengandaikan SppKementerian::class diimport di atas
        return $this->belongsTo(SppKementerian::class, 'kementerian', 'IDKem');
    }

    /**
     * Mendefinisikan relasi ke model SppAgensi.
     */
    public function agensiRelasi()
    {
        // Mengandaikan SppAgensi::class diimport di atas
        return $this->belongsTo(SppAgensi::class, 'agensi', 'IDAgensi');
    }

    /**
     * Mendefinisikan relasi ke model Pengguna.
     */
    public function pengguna()
    {
        // Mengandaikan SppPengguna::class diimport di atas
        return $this->belongsTo(SppPengguna::class, 'id_pengguna');
    }

    // --- Accessors & Mutators (Accessors) ---

    // Mengubah lajur 'status' (integer) kepada boolean/enum status
    protected function statusEnum(): Attribute
    {
        // Mengubah kepada integer untuk pemprosesan di Controller/Logic
        return Attribute::make(
            get: fn ($value, $attributes) => (int) ($attributes['status'] ?? 0)
        );
    }
    
    // Memberi boolean mudah jika ini adalah FAQ (faq == 2)
    protected function isFaq(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => (int) ($attributes['faq'] ?? 0) === 2,
        );
    }

    /**
     * Accessor untuk Status FAQ (Teks)
     * Guna: $pertanyaan->status_faq
     */
    protected function statusFaq(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                $faq = (int) ($attributes['faq'] ?? 0);
                if ($faq === 2) return 'Ya';
                if ($faq === 1) return 'Tidak';
                return '-';
            }
        );
    }

    /**
     * Accessor untuk URL fail sokongan (dari pengguna).
     * Lajur: 'fileName'. Mengandaikan fail disimpan di storage/app/public/pertanyaan_files/
     */
    protected function failSokonganUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (empty($attributes['fileName'])) {
                    return null;
                }
                // Anda mungkin perlu menukar laluan di sini bergantung pada lokasi sebenar
                // Jika fail disimpan di 'pertanyaan_files/encrypted_name.ext'
                return Storage::url($attributes['fileName']); 
            }
        );
    }


    protected function namaFailAsalSokongan(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (empty($attributes['fileName'])) {
                    return 'Fail Tidak Dilampirkan';
                }
                // Jika fileName adalah laluan penuh, gunakan basename() untuk mendapatkan nama fail
                $filename = basename($attributes['fileName']);
                // Mengalih keluar cap masa/hash jika ada (seperti '123456789_')
                return preg_replace('/^[0-9]+_/', '', $filename);
            }
        );
    }

    /**
     * Accessor untuk URL fail maklumbalas PMO.
     * Lajur: 'fileName2'.
     *
     * ✅ PEMBETULAN: Menggunakan Storage::url jika PMO menyimpan fail di public storage
     * Jika fail disimpan di folder 'uploads/PMO2' yang bukan di public storage, 
     * tukar semula kepada asset()
     */
    protected function failMaklumbalasUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (empty($attributes['fileName2'])) {
                    return null;
                }
                // 🛑 PENTING: Guna Storage::url jika folder 'uploads/PMO2' 
                // adalah symbolic link ke storage/app/public/...
                // Jika tidak, kekalkan asset('uploads/PMO2/' . $attributes['fileName2'])
                
                // Jika anda menyimpan nama fail sahaja dalam DB:
                return asset('uploads/PMO2/' . $attributes['fileName2']); 
            }
        );
    }

    
    protected function namaFailAsalMaklumbalas(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (empty($attributes['fileName2'])) {
                    return 'Fail Tidak Dilampirkan';
                }
                $filename = basename($attributes['fileName2']);
                // Mengalih keluar cap masa/hash
                return preg_replace('/^[0-9]+_/', '', $filename);
            }
        );
    }
}