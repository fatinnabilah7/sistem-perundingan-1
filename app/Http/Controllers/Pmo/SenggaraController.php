<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SppProjek;
use App\Models\SppKementerian;
use App\Models\SppAgensi;

class SenggaraController extends Controller
{
    public function index()
    {
        $projekList = SppProjek::orderBy('Prj_Nama', 'asc')->paginate(15);
        return view('pmo.senggara.projek.index', compact('projekList'));
    }

    public function create()
    {
        $kementerianList = SppKementerian::orderBy('nama_kem')->get();
        return view('pmo.senggara.projek.create', compact('kementerianList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Prj_Nama'   => 'required|string|max:255|unique:spp_projek,Prj_Nama',
            'NamaKem'    => 'required|string|exists:spp_kementerian,kod_kem',
            'NamaAgensi' => 'required|string|exists:spp_agensi,kod_agensi',
            'Prj_Status' => 'required|boolean',
        ]);

        SppProjek::create([
            'Prj_Nama'      => strtoupper($request->Prj_Nama),
            'Prj_TkhDaftar' => now(),
            'NamaKem'       => $request->NamaKem,
            'NamaAgensi'    => $request->NamaAgensi,
            'Prj_Status'    => $request->Prj_Status,
        ]);

        return redirect()->route('pmo.senggara.projek.index')->with('success', 'Projek baru berjaya ditambah.');
    }

    public function edit(SppProjek $projek)
    {
        $kementerianList = SppKementerian::orderBy('nama_kem')->get();
        return view('pmo.senggara.projek.edit', compact('projek', 'kementerianList'));
    }

    public function update(Request $request, SppProjek $projek)
    {
        $request->validate([
            'Prj_Nama'   => 'required|string|max:255|unique:spp_projek,Prj_Nama,' . $projek->IDPrj . ',IDPrj',
            'NamaKem'    => 'required|string|exists:spp_kementerian,kod_kem',
            'NamaAgensi' => 'required|string|exists:spp_agensi,kod_agensi',
            'Prj_Status' => 'required|boolean',
        ]);

        $projek->update([
            'Prj_Nama'        => strtoupper($request->Prj_Nama),
            'NamaKem'         => $request->NamaKem,
            'NamaAgensi'      => $request->NamaAgensi,
            'Prj_Status'      => $request->Prj_Status,
            'Prj_TkhKemaskini'=> now(),
        ]);

        return redirect()->route('pmo.senggara.projek.index')->with('success', 'Maklumat projek berjaya dikemaskini.');
    }

    public function destroy(SppProjek $projek)
    {
        try {
            $projek->delete();
            return redirect()->route('pmo.senggara.projek.index')->with('success', 'Projek berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus projek. Mungkin ada data terkait yang menggunakannya.']);
        }
    }

    public function fetchAgensi(Request $request)
    {
        $data = $request->validate([
            'kod_kem' => 'required|string|exists:spp_kementerian,kod_kem'
        ]);

        $agensi = SppAgensi::where('kod_kem', $data['kod_kem'])
                        ->orderBy('nama_agensi', 'asc')
                        ->get(['kod_agensi', 'nama_agensi']);

        return response()->json($agensi);
    }

        public function fetchAgensiApi($kod_kem)
    {
        $agensi = SppAgensi::where('kod_kem', $kod_kem)
                            ->orderBy('nama_agensi', 'asc')
                            ->get(['kod_agensi', 'nama_agensi']);

        return response()->json($agensi);
    }
}
