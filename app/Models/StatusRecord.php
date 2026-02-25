<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

class StatusRecord extends Model
{
    /**
     * Nama jadual pangkalan data anda.
     */
    protected $table = 'status_record';

    /**
     * Hubungkan rekod sejarah ini kepada pegawai PMO
     */
    public function pmo()
    {
        // 'user' = lajur dalam status_record
        // 'username' = lajur dalam pmo
        return $this->belongsTo(Pmo::class, 'user', 'username');
    }

    /**
     * Format tarikh keputusan
     */
    protected function tarikhKeputusanFormatted(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                $tarikh = $attributes['tarikh_keputusan'] ?? null;
                if ($tarikh && $tarikh != '1970-01-01') {
                    return Carbon::parse($tarikh)->format('d/m/Y');
                }
                return 'N/A';
            }
        );
    }
}