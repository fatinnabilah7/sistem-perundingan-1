<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SppPermohonan;
use App\Models\SppPertanyaan;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard PMO dengan data ringkasan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Rekod Permohonan Agensi
        // (Logik ini nampaknya betul berdasarkan kod anda sebelum ini)
        $rekodPermohonan = SppPermohonan::select(
                DB::raw("
                    CASE
                        WHEN status IN ('DALAM SEMAKAN', 'PERBINCANGAN') THEN 'DALAM SEMAKAN'
                        WHEN status IN ('DISOKONG', 'BERJAYA') THEN 'DISOKONG'
                        ELSE status
                    END as status_group"),
                DB::raw("count(*) as total")
            )
            ->groupBy('status_group')
            ->pluck('total', 'status_group');

        // 2. Rekod Pertanyaan
        $rekodPertanyaan = SppPertanyaan::where('jenis', 'PERTANYAAN')
            ->select(
                // FIX: Tukar 'BARU' kepada 0 untuk padan dengan pangkalan data
                DB::raw("CASE WHEN status = 0 THEN 'BARU' ELSE 'TELAH DIJAWAB' END as status_group"),
                DB::raw("count(*) as total")
            )
            ->groupBy('status_group')
            ->pluck('total', 'status_group');

        // 3. Rekod Aduan
        $rekodAduan = SppPertanyaan::where('jenis', 'ADUAN')
            ->select(
                // FIX: Tukar 'BARU' kepada 0 untuk padan dengan pangkalan data
                DB::raw("CASE WHEN status = 0 THEN 'BARU' ELSE 'TELAH DIJAWAB' END as status_group"),
                DB::raw("count(*) as total")
            )
            ->groupBy('status_group')
            ->pluck('total', 'status_group');

        // 4. Soalan Lazim (FAQ)
        // FIX: Tukar 'true' kepada 2 untuk padan dengan pangkalan data ('Ya')
        $soalanLazim = SppPertanyaan::where('faq', 2) 
                                     ->whereNotNull('maklumbalas')
                                     ->orderBy('tarikh', 'desc') // Susun mengikut tarikh
                                     ->get();

        // Return the view with ALL the necessary data in a single call
        return view('pmo.dashboard', compact(
            'rekodPermohonan',
            'rekodPertanyaan',
            'rekodAduan',
            'soalanLazim'
        ));
    }
}
