<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppKementerian;
use App\Models\SppAgensi;
use App\Models\SppPertanyaan; // Guna model anda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\File; 

class PertanyaanController extends Controller
{
    /**
     * Memaparkan senarai pertanyaan/aduan.
     * DIKEMASKINI: Kini menerima penapis 'jenis' dan 'status'.
     */
    public function index(Request $request)
    {
        $query = SppPertanyaan::with(['kementerianRelasi', 'agensiRelasi']);

        // --- MULA LOGIK PENAPISAN BARU ---
        
        // 1. Tapis mengikut Jenis (ADUAN / PERTANYAAN)
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis', $request->jenis);
        }

        // 2. Tapis mengikut Status (0 / 1)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // --- TAMAT LOGIK PENAPISAN BARU ---

        $pertanyaanList = $query->orderBy('tarikh', 'desc') // Guna lajur 'tarikh' anda
                                ->paginate(10); // Guna pagination

        return view('pmo.pertanyaan-aduan.index', compact('pertanyaanList'));
    }

    /**
     * Memaparkan borang untuk cipta aduan baru.
     */
    public function create()
    {
        $kementerianList = SppKementerian::orderBy('nama_kem', 'asc')->get();
        return view('pmo.pertanyaan-aduan.create', compact('kementerianList'));
    }

    /**
     * Menyimpan aduan baru ke pangkalan data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kementerian' => 'required|integer|exists:spp_kementerian,IDKem',
            'agensi' => 'required|integer|exists:spp_agensi,IDAgensi',
            'bahagian' => 'required|string|max:255',
            'emel' => 'required|email|max:255',
            'no_pejabat' => 'required|string|max:20', // Tukar 'nopejabat'
            'no_bimbit' => 'nullable|string|max:20', // Tukar 'nobimbit'
            'jenis' => 'required|in:ADUAN,PERTANYAAN',
            'tajuk' => 'required|string|max:255',
            'keterangan' => 'nullable|string', // Tukar 'butiran'
            'fail_sokongan' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('fail_sokongan')) {
            $file = $request->file('fail_sokongan');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('pertanyaan_files', $fileName, 'public');
        }

        SppPertanyaan::create([
            'kementerian' => $request->kementerian, // Simpan IDKem
            'agensi' => $request->agensi, // Simpan IDAgensi
            'bahagian' => strtoupper($request->bahagian),
            'emel' => $request->emel,
            'nopejabat' => $request->no_pejabat,
            'nobimbit' => $request->no_bimbit,
            'jenis' => $request->jenis,
            'tajuk' => strtoupper($request->tajuk),
            'butiran' => strtoupper($request->keterangan), // Simpan ke 'butiran'
            'fileName' => $filePath, // Simpan laluan fail ke 'fileName'
            'id_pengguna' => Auth::id(),
            'status' => 0, // '0' = BARU
            'faq' => 0,    // '0' = Belum diproses
            'tarikh' => now() // Tetapkan tarikh semasa
        ]);

        return redirect()->route('pmo.pertanyaan-aduan.index')
                         ->with('success', 'Pertanyaan/Aduan anda telah berjaya dihantar.');
    }

    /**
     * Memaparkan butiran aduan (dan borang maklumbalas).
     */
    public function show(SppPertanyaan $pertanyaan_aduan)
    {
        return view('pmo.pertanyaan-aduan.show', compact('pertanyaan_aduan'));
    }

    /**
     * Mengemas kini maklumbalas untuk aduan.
     */
    public function update(Request $request, SppPertanyaan $pertanyaan_aduan)
    {
        $data = $request->validate([
            'maklumbalas' => 'required|string',
            'fail_maklumbalas' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240',
        ]);

        $data['status'] = 1; // 1 = TELAH DIJAWAB
        $data['maklumbalas'] = $request->maklumbalas;
        
        if ($pertanyaan_aduan->status == 0) {
            $data['faq'] = 1; // 1 = Tidak
        }

        if ($request->hasFile('fail_maklumbalas')) {
            $file = $request->file('fail_maklumbalas');
            $fileName2 = time() . '_mb_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/PMO2'), $fileName2);

            if ($pertanyaan_aduan->fileName2) {
                // --- MULA PEMBETULAN ---
                // Teks 'VScode' yang salah telah dibuang
                @File::delete(public_path('uploads/PMO2/' . $pertanyaan_aduan->fileName2));
                // --- TAMAT PEMBETULAN ---
            }
            $data['fileName2'] = $fileName2;
        }

        $pertanyaan_aduan->update($data);

        return redirect()->route('pmo.pertanyaan-aduan.show', $pertanyaan_aduan->id)
                         ->with('success', 'Maklumbalas telah berjaya dikemaskini.');
    }

    /**
     * Menukar status FAQ (Ya/Tidak).
     */
    public function toggleFaq(SppPertanyaan $pertanyaan_aduan)
    {
        if ($pertanyaan_aduan->status == 1) { 
            $pertanyaan_aduan->faq = ($pertanyaan_aduan->faq == 2) ? 1 : 2; 
            $pertanyaan_aduan->save();
            return back()->with('success', 'Status FAQ telah dikemaskini.');
        }
        return back()->with('error', 'Hanya aduan yang telah dijawab boleh dijadikan FAQ.');
    }

    /**
     * Fetch agensi berdasarkan kementerian untuk dropdown.
     */
    public function fetchAgensi(Request $request)
    {
        $request->validate(['kementerian_id' => 'required|integer|exists:spp_kementerian,IDKem']);
        $kementerian = SppKementerian::find($request->kementerian_id);

        if (!$kementerian) {
            return response()->json([], 404);
        }

        $agensi = SppAgensi::where('kod_kem', $kementerian->kod_kem)
                        ->orderBy('nama_agensi')
                        ->get(['IDAgensi as id', 'nama_agensi']);

        return response()->json($agensi);
    }
}

