<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use App\Models\SppPersonelPermohonan;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
// Pastikan model-model lain diimport
use App\Models\SppKategoriPermohonan; 
use App\Models\SppKategoriPerkhidmatan; 
use App\Models\SppPersonel; 
use App\Models\SppKementerian; 
use App\Models\SppAgensi;
use App\Models\SppStatusPermohonan;
use App\Models\SppFailMuatnaik;
use App\Models\SppPersonelSkop;


class SppPermohonan extends Model
{
    use HasFactory;

    protected $table = 'spp_permohonan'; // Nama jadual utama
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = [
        'tarikh_mohon' => 'datetime',
        'tarikh_surat' => 'date',
    ];

    // --- Hubungan (Relationships) ---

    public function projek()
    {
        return $this->belongsTo(\App\Models\SppProjek::class, 'IDPrj', 'IDPrj');
    }

    public function kaedahPelaksanaan()
    {
        return $this->belongsTo(SppKaedahPelaksanaan::class, 'ID_Kaedah', 'ID_Kaedah');
    }

    public function latestStatus()
    {
        return $this->hasOne(\App\Models\SppStatusPermohonan::class, 'id_permohonan', 'id')->latest('id');
    }

    public function assignments()
    {
        // Menyertakan kolum peranan jika wujud di jadual SppPersonelSkop
        return $this->hasMany(SppPersonelSkop::class, 'id_permohonan', 'id');
    }

    public function statusPermohonan()
    {
        return $this->hasOne(\App\Models\SppStatusPermohonan::class, 'id_permohonan', 'id')->latestOfMany();
    }
    
    // For multiple records (history)
    public function statusHistory()
    {
        return $this->hasMany(SppStatusPermohonan::class, 'id_permohonan', 'id')
                    ->orderBy('id', 'desc'); 
    }

 public function assignedPersonnel()
{
    return $this->belongsToMany(
        SppPersonel::class,
        'spp_personel_permohonan',
        'id_permohonan', 
        'id_personnel' 
    )
    ->withPivot('skop_id', 'peranan')
    // Pembetulan: Gunakan nama jadual yang betul (spp_kategori_perkhidmatan)
    ->join('spp_kategori_perkhidmatan', 'spp_personel_permohonan.skop_id', '=', 'spp_kategori_perkhidmatan.id')
    ->select(
        'spp_personel.*', 
        'spp_kategori_perkhidmatan.skop as skop_nama', 
        'spp_personel_permohonan.peranan', 
        'spp_personel_permohonan.skop_id'
    );
}

    public function personnel()
    {
        // UPDATE: Ditambah 'peranan' ke dalam withPivot
        return $this->belongsToMany(
            SppPersonel::class,
            'spp_personel_permohonan',
            'id_permohonan',
            'id_personnel'
        )
        ->withPivot('skop_id', 'peranan')
        ->using(SppPersonelPermohonan::class);
    }

    public function personel()
{
    return $this->belongsToMany(
        SppPersonel::class,
        'spp_personel_permohonan', // Nama jadual pivot
        'id_permohonan', 
        'id_personnel' 
    )
    ->withPivot('skop_id', 'peranan')
    ->using(SppPersonelPermohonan::class);
}

    public function kategoriPermohonan()
    {
        return $this->belongsTo(SppKategoriPermohonan::class, 'kategori', 'id');
    }

    public function bidangKepakaran()
    {
        return $this->belongsTo(SppKategoriPerkhidmatan::class, 'bidang', 'id');
    }

    public function kementerianInfo()
    {
        return $this->belongsTo(SppKementerian::class, 'kementerian', 'kod_kem');
    }

    public function agensiInfo()
    {
        return $this->belongsTo(SppAgensi::class, 'agensi', 'kod_agensi');
    }

    public function files()
    {
        return $this->hasMany(SppFailMuatnaik::class, 'module_id', 'id')
                    ->where('module', 'permohonan_baru');
    }

    // --- Scopes ---

    public function scopeForAgency(Builder $query, $agensiKod): void
    {
        $query->where('agensi', $agensiKod);
    } 

    public function scopeByStatus(Builder $query, string $status): void
    {
        if (strtoupper($status) === 'BARU') {
             $query->whereIn('status', ['NEW', 'BARU']);
        } elseif (strtoupper($status) === 'DALAM SEMAKAN') {
            $query->whereIn('status', ['PERBINCANGAN', 'IN PROGRESS', 'DALAM SEMAKAN']);
        } elseif (strtoupper($status) === 'DISOKONG') {
            $query->whereIn('status', ['DISOKONG', 'BERJAYA']);
        } elseif (strtoupper($status) === 'TIDAK DISOKONG') {
            $query->whereIn('status', ['REJECT', 'TIDAK DISOKONG']);
        } else {
            $query->where('status', $status);
        }
    }

    // --- Accessors ---

    protected function statusBersih(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                $status = $attributes['status'] ?? 'BARU';
                
                if (in_array($status, ['NEW', 'BARU'])) return 'BARU';
                if (in_array($status, ['DISOKONG', 'BERJAYA'])) return 'DISOKONG';
                if (in_array($status, ['REJECT', 'TIDAK DISOKONG'])) return 'TIDAK DISOKONG';
                if (in_array($status, ['PERBINCANGAN', 'IN PROGRESS', 'DALAM SEMAKAN'])) return 'DALAM SEMAKAN';
                
                return strtoupper($status); 
            }
        );
    }

    protected function tarikhMohonFormatted(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => 
                isset($attributes['tarikh_mohon']) ? Carbon::parse($attributes['tarikh_mohon'])->format('d-m-Y') : 'N/A'
        );
    }
    
    public function getKategoriPermohonanListAttribute(): Collection
    {
        if (empty($this->kategori)) {
            return new Collection();
        }
        $ids = explode(',', $this->kategori);
        return SppKategoriPermohonan::whereIn('id', $ids)->get();
    }

    public function getSkopPerkhidmatanListAttribute(): Collection
    {
        if (empty($this->bidang)) {
            return new Collection();
        }
        $ids = explode(',', $this->bidang);
        return SppKategoriPerkhidmatan::whereIn('id', $ids)->get();
    }
    
    // --- FILE AGGREGATION ACCESSORS ---

    /**
     * Mengumpulkan SEMUA fail (Agency Submission + PMO Feedback)
     * Guna: $permohonan->all_files
     */
    public function getAllFilesAttribute()
    {
        // 1. Fail yang dimuat naik oleh Agensi (dari relationship files())
        $agencyFiles = $this->files->map(function ($file) {
            return [
                'id' => $file->id, 
                'original_name' => $file->original_name,
                'encrypted_name' => $file->encrypted_name,
                'path' => asset('storage/permohonan_files/' . $file->encrypted_name),
                'type' => 'agency_submission',
                'can_delete' => true,
            ];
        })->toArray();
        
        // 2. Fail dari Status PMO (dari accessor sedia ada)
        $pmoFiles = $this->getAllPmoFilesAttribute(); 

        // 3. Gabungkan dan pastikan fail PMO diisytiharkan sebagai tidak boleh dipadam (can_delete=false)
        $mergedPmoFiles = array_map(function($file) {
            $file['can_delete'] = false; // PMO files cannot be deleted by Agency via AJAX
            return $file;
        }, $pmoFiles);

        // Gabungkan kedua-dua senarai
        return array_merge($agencyFiles, $mergedPmoFiles);
    }
    
    // Accessor sedia ada untuk mendapatkan fail dari status terkini PMO
    public function getAllPmoFilesAttribute()
    {
        $files = [];
        $uploaded_files = $this->statusPermohonan; 
        
        // Laluan fail melalui asset('storage/...')
        $base_url_semakan = asset('storage/pmo_files/semakan/'); 
        $base_url_keputusan = asset('storage/pmo_files/keputusan/'); 
        $base_url_mesyuarat = asset('storage/pmo_files/mesyuarat/'); 

        foreach ($uploaded_files?->files_semakan ?? [] as $f) {
            $files[] = [
                'id' => null, // PMO files have no ID in spp_fail_muatnaik
                'type' => 'pmo_semakan',
                'path' => $base_url_semakan . '/' . $f,
                'name' => $f,
                'original_name' => $f,
            ];
        }

        foreach ($uploaded_files?->files_keputusan ?? [] as $f) {
            $files[] = [
                'id' => null, 
                'type' => 'pmo_keputusan',
                'path' => $base_url_keputusan . '/' . $f,
                'name' => $f,
                'original_name' => $f,
            ];
        }

        foreach ($uploaded_files?->files_mesyuarat ?? [] as $f) {
            $files[] = [
                'id' => null, 
                'type' => 'pmo_mesyuarat',
                'path' => $base_url_mesyuarat . '/' . $f,
                'name' => $f,
                'original_name' => $f,
            ];
        }

        return $files;
    }

    // Accessor sedia ada untuk sejarah fail
    public function getAllHistoryFilesAttribute() 
    {
        $files = [];
        $all_history_records = $this->statusHistory; 

        // Logik pengumpulan sejarah jika diperlukan secara manual
        return $files; 
    }


    // --- Hubungan (Relationships) ---

// Relationship to the new Status Projek table
public function statusProjekInfo()
{
    // Make sure 'status_projek' column in spp_permohonan stores the ID
    return $this->belongsTo(SppStatusProjek::class, 'status_projek', 'id');
}

// --- Accessors ---

/**
 * Get the list of Impacts as a Collection of SppImpak objects
 * Usage: $permohonan->impak_projek_list
 */
public function getImpakProjekListAttribute(): Collection
{
    if (empty($this->impak_projek)) {
        return new Collection();
    }
    
    // Converts "1,2,5" into [1, 2, 5]
    $ids = explode(',', $this->impak_projek);
    
    return SppImpak::whereIn('id', $ids)->get();
}

/**
 * Get the Impact names as a single string
 * Usage: $permohonan->impak_string
 */
public function getImpakStringAttribute(): string
{
    return $this->impak_projek_list->pluck('keterangan_impak')->implode(', ');
}
}