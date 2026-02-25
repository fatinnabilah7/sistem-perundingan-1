<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppKementerian;
use App\Models\SppPermohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SppPersonel;
use App\Models\SppLogAktiviti;
use App\Models\SppAgensi;
use App\Models\SppKategoriPerkhidmatan;
use App\Models\SppProjek;
use App\Models\Projek;

class LaporanController extends Controller
{
    /**
     * Menampilkan formulir laporan status permohonan dan hasilnya.
     */

public function index()
{
    // Fetch all projects using the correct model name
    $allProjects = SppProjek::orderBy('Prj_Nama', 'asc')->get(); 

    // Point this to your actual view file (adjust the path if necessary)
    return view('pmo.laporan.listing-projek', compact('allProjects'));
}
    public function permohonanStatus(Request $request)
    {
        $results = collect();

        if ($request->has('submit')) {
            $query = SppPermohonan::query();

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tarikh_mohon', [$request->start_date, $request->end_date]);
            }

            if ($request->filled('Status')) {
                if ($request->Status === 'DALAM SEMAKAN') {
                    $query->whereIn('status', ['DALAM SEMAKAN', 'PERBINCANGAN']);
                } else {
                    $query->where('status', $request->Status);
                }
            }
            
            $results = $query->orderBy('tarikh_mohon', 'desc')->get();
        }

        return view('pmo.laporan.permohonan-status', [
            'results' => $results,
            'input' => $request->all()
        ]);
    }

    /**
     * Menampilkan formulir laporan agensi/kementerian dan hasilnya.
     */
    // public function permohonanAgensi(Request $request)
    // {
    //     $results = collect();
    //     $kementerianList = SppKementerian::orderBy('nama_kem', 'asc')->get();
        
    //     // FIXED: Fetches all agencies directly from the source table for a complete list.
    //     $agensiList = SppAgensi::orderBy('nama_agensi', 'asc')->get();

    //     if ($request->has('submit')) {
    //         $request->validate([
    //             'start_date' => 'required|date',
    //             'end_date' => 'required|date|after_or_equal:start_date',
    //         ]);

    //         $query = SppPermohonan::query()
    //             ->whereBetween('tarikh_mohon', [$request->start_date, $request->end_date]);

    //         if ($request->filled('kementerian')) {
    //             $query->where('kementerian', $request->kementerian);
    //         }

    //         if ($request->filled('agensi')) {
    //             $query->where('agensi', $request->agensi);
    //         }
            
    //         $results = $query->orderBy('tarikh_mohon', 'desc')->get();
    //     }

    //     return view('pmo.laporan.permohonan-agensi', [
    //         'kementerianList' => $kementerianList,
    //         'agensiList' => $agensiList,
    //         'results' => $results,
    //         'input' => $request->all()
    //     ]);
    // }

public function permohonanAgensi(Request $request)
{
    
    // Start query
    $query = DB::table('spp_permohonan')
        ->leftJoin('spp_projek', 'spp_permohonan.IDPrj', '=', 'spp_projek.IDPrj')
        ->select(
            'spp_permohonan.*',
            'spp_projek.Prj_Nama'
        );

    // Apply date filter if both dates provided
    if ($request->filled('tarikh_mula') && $request->filled('tarikh_akhir')) {
        $tarikhMula = date('Y-m-d 00:00:00', strtotime($request->tarikh_mula));
        $tarikhAkhir = date('Y-m-d 23:59:59', strtotime($request->tarikh_akhir));

        $query->whereBetween('spp_permohonan.tarikh_mohon', [$tarikhMula, $tarikhAkhir]);
    }

    // Filter by Kementerian
    if ($request->filled('kementerian')) {
        $query->where('spp_permohonan.kementerian', $request->kementerian);
    }

    // Filter by Agensi
    if ($request->filled('agensi')) {
        $query->where('spp_permohonan.agensi', $request->agensi);
    }

    // Get final data
    $data = $query->orderBy('spp_permohonan.tarikh_mohon', 'desc')->get();

    // Dropdown data
    $kementerianList = DB::table('spp_permohonan')
        ->select('kementerian')
        ->whereNotNull('kementerian')
        ->distinct()
        ->orderBy('kementerian')
        ->pluck('kementerian');

    $agensiList = DB::table('spp_permohonan')
        ->select('agensi')
        ->whereNotNull('agensi')
        ->distinct()
        ->orderBy('agensi')
        ->pluck('agensi');

    return view('pmo.laporan.permohonan-agensi', compact('data', 'kementerianList', 'agensiList'));
}


    /**
     * Menampilkan formulir laporan projek mengikut personel dan hasilnya.
     */
    // public function projekPersonel(Request $request)
    // {
    //     $personelList = SppPersonel::orderBy('NamaPer', 'asc')->get();
    //     $results = collect();
    //     $selectedPersonel = null;

    //     if ($request->filled('Personel')) {
    //         $personelId = $request->input('Personel');
    //         $selectedPersonel = SppPersonel::find($personelId);
    //         if ($selectedPersonel) {
    //             $results = $selectedPersonel->projek()->orderBy('Prj_Nama')->get();
    //         }
    //     }

    //     return view('pmo.laporan.projek-personel', [
    //         'personelList' => $personelList,
    //         'results' => $results,
    //         'selectedPersonelId' => $request->input('Personel'),
    //         'selectedPersonel' => $selectedPersonel,
    //     ]);
    // }


      public function projekPersonel(Request $request)
    {
        // Always get the list of personnel for the dropdown
        $personelList = SppPersonel::orderBy('NamaPer', 'asc')->get();

        $selectedPersonel = null;
        // **CHANGE**: Use 'permohonanList' instead of 'projects'
        $permohonanList = collect(); 
        $input = $request->all();

        if ($request->isMethod('post')) {
            $request->validate(['personel_id' => 'required|exists:spp_personel,IDPersonel']);
            $selectedPersonel = SppPersonel::find($request->input('personel_id'));

            if ($selectedPersonel) {
                // **THE FIX**: Use the correct 'permohonan' relationship name
                // This will fetch all the applications associated with the personnel
                $permohonanList = $selectedPersonel->permohonan;
            }
        }

        return view('pmo.laporan.projek-personel', compact(
            'personelList',
            'selectedPersonel',
            'permohonanList', // **CHANGE**: Pass the correct variable
            'input'
        ));
    }
    /**
     * Menampilkan halaman statistik permohonan dengan bagan.
     */
    public function statistikPermohonan(Request $request)
    {
        $dataPointsStatus = [];
        $dataPointsAgensi = [];
        $dataPointsMonthly = [];

        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            // --- Kueri untuk Bagan Status ---
            $statusQuery = SppPermohonan::query()
                ->select(DB::raw("CASE WHEN status IN ('PERBINCANGAN', 'DALAM SEMAKAN') THEN 'DALAM SEMAKAN' ELSE status END as display_status, COUNT(*) as count"))
                ->when($startDate, fn($query) => $query->whereDate('tarikh_mohon', '>=', $startDate))
                ->when($endDate, fn($query) => $query->whereDate('tarikh_mohon', '<=', $endDate))
                ->groupBy('display_status')
                ->get();

            foreach ($statusQuery as $row) {
                if($row->display_status) {
                    $dataPointsStatus[] = ["label" => $row->display_status, "y" => $row->count];
                }
            }

            // --- Kueri untuk Bagan Agensi/Kementerian ---
            $agensiQuery = SppPermohonan::query()
                ->select(DB::raw("COALESCE(agensi, kementerian) as agensi_kementerian, COUNT(*) as count"))
                ->when($startDate, fn($query) => $query->whereDate('tarikh_mohon', '>=', $startDate))
                ->when($endDate, fn($query) => $query->whereDate('tarikh_mohon', '<=', $endDate))
                ->groupBy('agensi_kementerian')
                ->orderBy('count', 'desc')
                ->get();

            foreach ($agensiQuery as $row) {
                 if($row->agensi_kementerian) {
                    $dataPointsAgensi[] = ["label" => $row->agensi_kementerian, "y" => $row->count];
                }
            }
            
            // --- Kueri untuk Bagan Bulanan ---
            $monthlyQuery = SppPermohonan::query()
                ->select(DB::raw("MONTHNAME(tarikh_mohon) as bulan, YEAR(tarikh_mohon) as tahun, COUNT(*) as count"))
                ->when($startDate, fn($query) => $query->whereDate('tarikh_mohon', '>=', $startDate))
                ->when($endDate, fn($query) => $query->whereDate('tarikh_mohon', '<=', $endDate))
                ->groupBy('tahun', 'bulan')
                ->orderByRaw('YEAR(tarikh_mohon) ASC, MONTH(tarikh_mohon) ASC')
                ->get();

            foreach ($monthlyQuery as $row) {
                $dataPointsMonthly[] = ["label" => $row->bulan . " " . $row->tahun, "y" => $row->count];
            }
        }

        return view('pmo.laporan.statistik-permohonan', [
            'dataPointsStatus' => $dataPointsStatus,
            'dataPointsAgensi' => $dataPointsAgensi,
            'dataPointsMonthly' => $dataPointsMonthly,
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post')
        ]);
    }

    /**
     * Menampilkan log capaian pengguna dengan pemfilteran.
     */
    public function logCapaian(Request $request)
    {
        $query = SppLogAktiviti::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('pmo.laporan.log-capaian', [
            'logs' => $logs,
            'input' => $request->all()
        ]);
    }

    public function statistikKementerian(Request $request)
    {
        $labels = [];
        $data = [];

        $query = SppPermohonan::query()
            ->select('kementerian', DB::raw('count(*) as total'))
            ->whereNotNull('kementerian')
            ->groupBy('kementerian')
            ->orderBy('kementerian', 'asc');

        if ($request->isMethod('post')) {
             $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);
            
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            if ($startDate) {
                $query->whereDate('tarikh_mohon', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('tarikh_mohon', '<=', $endDate);
            }
        }

        $results = $query->get();

        $labels = $results->pluck('kementerian');
        $data = $results->pluck('total');

        return view('pmo.laporan.statistik-kementerian', [
            'labels' => $labels,
            'data' => $data,
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post'),
        ]);
    }

    public function statistikSkop(Request $request)
    {
        $query = SppPermohonan::query()
            ->join('spp_kategori_perkhidmatan', 'spp_permohonan.bidang', '=', 'spp_kategori_perkhidmatan.id')
            ->select('spp_kategori_perkhidmatan.skop', DB::raw('count(*) as total'))
            ->whereNotNull('spp_kategori_perkhidmatan.skop')
            ->groupBy('spp_kategori_perkhidmatan.skop')
            ->orderBy('spp_kategori_perkhidmatan.skop', 'asc');

        if ($request->isMethod('post')) {
             $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);
            
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            // FIXED: Specify table name to avoid ambiguous column error.
            if ($startDate) {
                $query->whereDate('spp_permohonan.tarikh_mohon', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('spp_permohonan.tarikh_mohon', '<=', $endDate);
            }
        }

        $results = $query->get();

        $labels = $results->pluck('skop');
        $data = $results->pluck('total');

        return view('pmo.laporan.statistik-skop', [
            'labels' => $labels,
            'data' => $data,
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post'),
        ]);
    }

    public function statistikKategori(Request $request)
    {
        $query = SppPermohonan::query()
            ->join('spp_kaedah_pelaksanaan', 'spp_permohonan.ID_Kaedah', '=', 'spp_kaedah_pelaksanaan.ID_Kaedah')
            ->select('spp_kaedah_pelaksanaan.Kaedah_Plksnaan as kategori', DB::raw('count(*) as total'))
            ->groupBy('spp_kaedah_pelaksanaan.Kaedah_Plksnaan')
            ->orderBy('kategori', 'asc');

        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);
            
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            
            // FIXED: Specify table name to avoid ambiguous column error.
            if ($startDate) {
                $query->whereDate('spp_permohonan.tarikh_mohon', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('spp_permohonan.tarikh_mohon', '<=', $endDate);
            }
        }

        $results = $query->get();

        $labels = $results->pluck('kategori');
        $data = $results->pluck('total');

        return view('pmo.laporan.statistik-kategori', [
            'labels' => $labels,
            'data' => $data,
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post'),
        ]);
    }

    public function statistikKepakaran(Request $request)
    {
        $query = SppPermohonan::query();

        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            if ($startDate) {
                $query->whereDate('tarikh_mohon', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('tarikh_mohon', '<=', $endDate);
            }
        }

        $bidangStrings = $query->pluck('bidang')->filter();

        $idCounts = [];
        foreach ($bidangStrings as $bidangStr) {
            $ids = array_filter(array_map('trim', explode(',', $bidangStr)));
            foreach ($ids as $id) {
                if (is_numeric($id)) {
                    $idCounts[$id] = ($idCounts[$id] ?? 0) + 1;
                }
            }
        }

        $labels = [];
        $data = [];

        if (!empty($idCounts)) {
            $kategoriServices = SppKategoriPerkhidmatan::whereIn('id', array_keys($idCounts))
                ->pluck('skop', 'id');

            foreach ($idCounts as $id => $count) {
                if (isset($kategoriServices[$id])) {
                    $labels[] = $kategoriServices[$id];
                    $data[] = $count;
                }
            }
            
            array_multisort($data, SORT_DESC, $labels);
        }

        return view('pmo.laporan.statistik-kepakaran', [
            'labels' => $labels,
            'data' => $data,
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post'),
        ]);
    }

    public function statistikStatusPerundingan(Request $request)
    {
        $statusQuery = SppPermohonan::query()
            ->select(DB::raw("
                CASE 
                    WHEN status IN ('BERJAYA', 'DISOKONG') THEN 'Disokong'
                    WHEN status IN ('DALAM SEMAKAN', 'PERBINCANGAN') THEN 'Dalam Semakan'
                    WHEN status = 'TIDAK DISOKONG' THEN 'Tidak Disokong'
                    ELSE 'Baru'
                END as status_grouped
            "), DB::raw('count(*) as total'))
            ->groupBy('status_grouped');

        $kategoriQuery = SppPermohonan::query()
            ->join('spp_kategori_permohonan', 'spp_permohonan.kategori', '=', 'spp_kategori_permohonan.id')
            ->select('spp_kategori_permohonan.kategori_permohonan', DB::raw('count(*) as total'))
            ->groupBy('spp_kategori_permohonan.kategori_permohonan');

        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            if ($startDate) {
                $statusQuery->whereDate('tarikh_mohon', '>=', $startDate);
                $kategoriQuery->whereDate('spp_permohonan.tarikh_mohon', '>=', $startDate); // Also specify table here
            }
            if ($endDate) {
                $statusQuery->whereDate('tarikh_mohon', '<=', $endDate);
                $kategoriQuery->whereDate('spp_permohonan.tarikh_mohon', '<=', $endDate); // And here
            }
        }

        $statusResults = $statusQuery->pluck('total', 'status_grouped');
        $kategoriResults = $kategoriQuery->pluck('total', 'kategori_permohonan');

        return view('pmo.laporan.statistik-status-perundingan', [
            'statusLabels' => $statusResults->keys(),
            'statusData' => $statusResults->values(),
            'kategoriLabels' => $kategoriResults->keys(),
            'kategoriData' => $kategoriResults->values(),
            'input' => $request->all(),
            'isPostRequest' => $request->isMethod('post'),
        ]);
    }

    public function statistikRundinganNasihat(Request $request)
    {
        $kementerianOptions = SppKementerian::orderBy('nama_kem')->pluck('nama_kem');
        $agensiOptions = SppAgensi::orderBy('nama_agensi')->pluck('nama_agensi');
        $yearOptions = SppPermohonan::select(DB::raw('YEAR(tarikh_mohon) as tahun'))
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');
        $trekOptions = SppKategoriPerkhidmatan::whereNotNull('trek')->distinct()->orderBy('trek')->pluck('trek');
        $unitOptions = SppKategoriPerkhidmatan::whereNotNull('skop')->distinct()->orderBy('skop')->pluck('skop');

        $query = SppPermohonan::with([
            'projek',
            'kategoriPermohonan',
            'bidangKepakaran'
        ]);

        $query->when($request->filled('kementerian'), function ($q) use ($request) {
            return $q->where('kementerian', $request->kementerian);
        });

        $query->when($request->filled('agensi'), function ($q) use ($request) {
            return $q->where('agensi', $request->agensi);
        });
        
        $query->when($request->filled('projek'), function ($q) use ($request) {
            return $q->whereHas('projek', function ($subq) use ($request) {
                $subq->where('Prj_Nama', 'like', '%' . $request->projek . '%');
            });
        });

        $query->when($request->filled('tahun'), function ($q) use ($request) {
            return $q->whereYear('tarikh_mohon', $request->tahun);
        });

        $query->when($request->filled('trek'), function ($q) use ($request) {
            return $q->whereHas('bidangKepakaran', function ($subq) use ($request) {
                $subq->where('trek', $request->trek);
            });
        });

        $query->when($request->filled('unit'), function ($q) use ($request) {
            return $q->whereHas('bidangKepakaran', function ($subq) use ($request) {
                $subq->where('skop', $request->unit);
            });
        });

        $results = $query->get();

        return view('pmo.laporan.statistik-rundingan-nasihat', [
            'results' => $results,
            'kementerianOptions' => $kementerianOptions,
            'agensiOptions' => $agensiOptions,
            'yearOptions' => $yearOptions,
            'trekOptions' => $trekOptions,
            'unitOptions' => $unitOptions,
            'input' => $request->all(),
        ]);
    }

    public function aktivitiProjek(Request $request)
    {
        $projekOptions = SppProjek::orderBy('Prj_Nama')->pluck('Prj_Nama');

        $query = SppPermohonan::with([
            'projek', 
            'kategoriPermohonan', 
            'bidangKepakaran'
        ]);

        $query->when($request->filled('projek'), function ($q) use ($request) {
            return $q->whereHas('projek', function ($subq) use ($request) {
                $subq->where('Prj_Nama', $request->projek);
            });
        });

        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            return $q->where(function ($subq) use ($search) {
                $subq->where('kementerian', 'like', "%{$search}%")
                    ->orWhere('agensi', 'like', "%{$search}%")
                    ->orWhere('tajuk', 'like', "%{$search}%")
                    ->orWhere('maklumat', 'like', "%{$search}%")
                    ->orWhereHas('projek', function ($s) use ($search) {
                        $s->where('Prj_Nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kategoriPermohonan', function ($s) use ($search) {
                        $s->where('kategori_permohonan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('bidangKepakaran', function ($s) use ($search) {
                        $s->where('trek', 'like', "%{$search}%")
                          ->orWhere('skop', 'like', "%{$search}%");
                    });
            });
        });
        
        $results = $query->get();

        return view('pmo.laporan.aktiviti-projek', [
            'results' => $results,
            'projekOptions' => $projekOptions,
            'input' => $request->all(),
        ]);
    }


    public function generatePermohonanAgensiReport(Request $request)
{
    // Existing code to get all ministries for the dropdown
    $kementerianList = SppKementerian::orderBy('nama_kem')->get();
    
    // Existing code to get form input and query for results
    $input = $request->all();
    $results = yourQueryLogicFunction($input); // Your existing query for the table data

    // --- START: ADD THIS LOGIC ---

    $kementerianName = null;
    $agensiName = null;

    // Find the Ministry name if a ministry was selected
    if (!empty($input['kementerian'])) {
        $kementerian = SppKementerian::where('kod_kem', $input['kementerian'])->first();
        // Set the name, or keep it null if not found
        $kementerianName = $kementerian ? $kementerian->nama_kem : $input['kementerian'];
    }

    // Find the Agency name if an agency was selected
    if (!empty($input['agensi'])) {
        $agensi = SppAgensi::where('kod_agensi', $input['agensi'])->first();
        // Set the name, or keep it null if not found
        $agensiName = $agensi ? $agensi->nama_agensi : $input['agensi'];
    }

    // --- END: ADD THIS LOGIC ---

    // Now, pass the new name variables to the view
    return view('pmo.laporan.permohonan-agensi', compact(
        'results',
        'input',
        'kementerianList',
        'kementerianName', // <-- Pass the ministry name
        'agensiName'       // <-- Pass the agency name
    ));

    
    
}



public function projekPersonelAktiviti(Request $request)
{
    $allProjects = SppProjek::orderBy('Prj_Nama', 'asc')->get();

    // This nested 'with' is what makes the personnel and logs appear in the table
    $query = SppProjek::with(['permohonan.personel.aktivitiLogs', 'aktivitiLogs']);

    if ($request->filled('id_prj')) {
        $query->where('IDPrj', $request->id_prj);
    }

    $projects = $query->get();

    return view('pmo.laporan.listing-projek', compact('projects', 'allProjects'));
}





public function showProjekDetail($id)
{
    // Mengambil data projek dengan permohonan, personel, dan sejarah aktiviti
    $projek = SppProjek::with(['permohonan', 'personel', 'aktivitiLogs' => function($query) {
        $query->orderBy('tarikh_kemaskini', 'desc');
    }])->findOrFail($id);

    return view('pmo.laporan.projek-detail', compact('projek'));
}

}