<?php
// FILE: app/Http/Controllers/Pmo/LogReportController.php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity; // <-- Import model Activity
use Carbon\Carbon; // <-- Import Carbon untuk urusan tarikh
use Illuminate\View\View;

class LogReportController extends Controller
{
    /**
     * Paparkan senarai log aktiviti.
     */
    public function index(Request $request): View
    {
        // Mulakan query asas
        $query = Activity::query()
                    ->with('causer') // 'causer' adalah pautan kepada model User (Pengguna)
                    ->latest();     // Susun dari yang terbaru

        // --- Logik Tapisan Tarikh ---

        // 1. Jika ada Tarikh Mula
        if ($request->filled('tarikh_mula')) {
            try {
                // Tukar format dd/mm/yyyy (dari form) kepada Y-m-d (untuk database)
                $tarikhMula = Carbon::createFromFormat('d/m/Y', $request->tarikh_mula)->startOfDay();
                $query->where('created_at', '>=', $tarikhMula);
            } catch (\Exception $e) {
                // Abaikan jika format tarikh tidak sah
            }
        }

        // 2. Jika ada Tarikh Akhir
        if ($request->filled('tarikh_akhir')) {
            try {
                // Tukar format dd/mm/yyyy kepada Y-m-d
                $tarikhAkhir = Carbon::createFromFormat('d/m/Y', $request->tarikh_akhir)->endOfDay();
                $query->where('created_at', '<=', $tarikhAkhir);
            } catch (\Exception $e) {
                // Abaikan jika format tarikh tidak sah
            }
        }

        // --- Dapatkan data ---
        // Paginate: Tunjuk 20 rekod setiap mukasurat
        // withQueryString: Kekalkan parameter tapisan (tarikh_mula, dll) semasa tukar mukasurat
        $logs = $query->paginate(20)->withQueryString(); 

        // Hantar data ke view
        return view('pmo.laporan.log-capaian', [
            'logs' => $logs,
            // Hantar balik input asal untuk paparkan dalam borang tapisan
            'input' => $request->only(['tarikh_mula', 'tarikh_akhir']) 
        ]);
    }
}