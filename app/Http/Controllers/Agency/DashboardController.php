<?php
// FILE: app/Http/Controllers/Agency/DashboardController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SppPermohonan; 
use App\Models\SppPertanyaan; 
use App\Models\SppPmo; 

class DashboardController extends Controller
{
    public function index()
    {
        
        $user = Auth::guard('agensi')->user();
        $baseQuery = SppPermohonan::query()
            ->where('kementerian', $user->kementerian)
            ->forAgency($user->agensi); 
        
        $counts = [
            'baru' => (clone $baseQuery)->byStatus('BARU')->count(),
            'semakan' => (clone $baseQuery)->byStatus('DALAM SEMAKAN')->count(),
            'disokong' => (clone $baseQuery)->byStatus('DISOKONG')->count(),
            'tidak_disokong' => (clone $baseQuery)->byStatus('TIDAK DISOKONG')->count(),
        ];

        // 3. Senarai Permohonan Terkini 
        $permohonanList = (clone $baseQuery)
            ->orderBy('tarikh_mohon', 'desc')
            ->limit(10)
            ->get();

        // 4. Mengambil Soalan Lazim (FAQ)
        // ✅ Hanya memuatkan rekod yang ditandakan sebagai FAQ (di mana 'faq' = 2)
        $faq = SppPertanyaan::where('faq', 2)->get(); 

        // Menggunakan compact() yang betul
        return view('agency.dashboard', compact('counts', 'permohonanList', 'faq'));
    }
}