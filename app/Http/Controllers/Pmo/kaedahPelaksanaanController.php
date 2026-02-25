<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SppKaedahPelaksanaan; // We will create this model next

class KaedahPelaksanaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = SppKaedahPelaksanaan::orderBy('Kaedah_Plksnaan', 'asc')->get();
        return view('pmo.senggara.kaedah-pelaksanaan.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pmo.senggara.kaedah-pelaksanaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Kaedah_Plksnaan' => 'required|string|max:255|unique:spp_kaedah_pelaksanaan',
            'Keterangan' => 'required|string',
        ]);

        SppKaedahPelaksanaan::create([
            'Kaedah_Plksnaan' => strtoupper($request->Kaedah_Plksnaan),
            'Keterangan' => strtoupper($request->Keterangan),
        ]);

        return redirect()->route('pmo.senggara.kaedah-pelaksanaan.index')->with('success', 'Kaedah Pelaksanaan berjaya ditambah!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SppKaedahPelaksanaan $kaedahPelaksanaan)
    {
        return view('pmo.senggara.kaedah-pelaksanaan.edit', compact('kaedahPelaksanaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SppKaedahPelaksanaan $kaedahPelaksanaan)
    {
        $request->validate([
            'Kaedah_Plksnaan' => 'required|string|max:255|unique:spp_kaedah_pelaksanaan,Kaedah_Plksnaan,' . $kaedahPelaksanaan->ID_Kaedah . ',ID_Kaedah',
            'Keterangan' => 'required|string',
        ]);

        $kaedahPelaksanaan->update([
            'Kaedah_Plksnaan' => strtoupper($request->Kaedah_Plksnaan),
            'Keterangan' => strtoupper($request->Keterangan),
        ]);

        return redirect()->route('pmo.senggara.kaedah-pelaksanaan.index')->with('success', 'Kaedah Pelaksanaan berjaya dikemaskini!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SppKaedahPelaksanaan $kaedahPelaksanaan)
    {
        try {
            $kaedahPelaksanaan->delete();
            return redirect()->route('pmo.senggara.kaedah-pelaksanaan.index')->with('success', 'Kaedah Pelaksanaan berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus rekod. Rekod mungkin sedang digunakan.']);
        }
    }
}
