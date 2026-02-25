<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppKategoriPerkhidmatan;
use Illuminate\Http\Request;

class KategoriPerkhidmatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = SppKategoriPerkhidmatan::orderBy('trek', 'asc')->get();
        return view('pmo.senggara.kategori-perkhidmatan.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pmo.senggara.kategori-perkhidmatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'trek' => 'required|string|max:255',
            'skop' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        SppKategoriPerkhidmatan::create([
            'trek' => strtoupper($request->trek),
            'skop' => strtoupper($request->skop),
            'keterangan' => strtoupper($request->keterangan),
        ]);

        return redirect()->route('pmo.senggara.kategori-perkhidmatan.index')->with('success', 'Kategori Perkhidmatan berjaya ditambah!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SppKategoriPerkhidmatan $kategoriPerkhidmatan)
    {
        return view('pmo.senggara.kategori-perkhidmatan.edit', compact('kategoriPerkhidmatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SppKategoriPerkhidmatan $kategoriPerkhidmatan)
    {
        $request->validate([
            'trek' => 'required|string|max:255',
            'skop' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        $kategoriPerkhidmatan->update([
            'trek' => strtoupper($request->trek),
            'skop' => strtoupper($request->skop),
            'keterangan' => strtoupper($request->keterangan),
        ]);

        return redirect()->route('pmo.senggara.kategori-perkhidmatan.index')->with('success', 'Kategori Perkhidmatan berjaya dikemaskini!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SppKategoriPerkhidmatan $kategoriPerkhidmatan)
    {
        try {
            $kategoriPerkhidmatan->delete();
            return redirect()->route('pmo.senggara.kategori-perkhidmatan.index')->with('success', 'Kategori Perkhidmatan berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus rekod. Rekod mungkin sedang digunakan.']);
        }
    }
}
