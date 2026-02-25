<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SppKategoriPermohonan; // Make sure this model exists

class kategoripermohonanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $results = SppKategoriPermohonan::orderBy('kategori_permohonan', 'asc')->get();
        return view('pmo.senggara.kategori-permohonan.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('pmo.senggara.kategori-permohonan.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_permohonan' => 'required|string|max:255|unique:spp_kategori_permohonan',
            'definisi' => 'required|string',
            'kaedah_pelaksanaan' => 'required|string|max:255',
        ]);

        SppKategoriPermohonan::create([
            'kategori_permohonan' => strtoupper($request->kategori_permohonan),
            'definisi' => strtoupper($request->definisi),
            'kaedah_pelaksanaan' => strtoupper($request->kaedah_pelaksanaan),
        ]);

        return redirect()->route('pmo.senggara.kategori-permohonan.index')->with('success', 'Kategori berjaya ditambah!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SppKategoriPermohonan  $kategori-permohonan
     * @return \Illuminate\View\View
     */
       public function edit(SppKategoriPermohonan $kategori_permohonan)
    {
        // Route-model binding secara automatik mencari rekod.
        // Variabel $kategori_permohonan kini tersedia untuk dihantar ke view.
        return view('pmo.senggara.kategori-permohonan.edit', [
            'kategoriPermohonan' => $kategori_permohonan
        ]);
    }

    /**
     * Mengemas kini sumber daya yang ditentukan di dalam storan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SppKategoriPermohonan  $kategori_permohonan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, SppKategoriPermohonan $kategori_permohonan)
    {
        $request->validate([
            'kategori_permohonan' => 'required|string|max:255|unique:spp_kategori_permohonan,kategori_permohonan,' . $kategori_permohonan->id,
            'definisi' => 'required|string',
            'kaedah_pelaksanaan' => 'required|string|max:255',
        ]);

        $kategori_permohonan->update([
            'kategori_permohonan' => strtoupper($request->kategori_permohonan),
            'definisi' => strtoupper($request->definisi),
            'kaedah_pelaksanaan' => strtoupper($request->kaedah_pelaksanaan),
        ]);

        return redirect()->route('pmo.senggara.kategori-permohonan.index')->with('success', 'Kategori berjaya dikemaskini!');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SppKategoriPermohonan  $kategori-permohonan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(SppKategoriPermohonan $kategoripermohonan)
    {
        try {
            $kategoripermohonan->delete();
            return redirect()->route('pmo.senggara.kategori-permohonan.index')->with('success', 'Kategori berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus kategori. Rekod mungkin sedang digunakan.']);
        }
    }
}

