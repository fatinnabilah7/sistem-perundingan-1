<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppKementerian;
use Illuminate\Http\Request;

class KementerianController extends Controller
{
    /**
     * Menampilkan daftar kementerian.
     */
    public function index()
    {
        $kementerianList = SppKementerian::orderBy('nama_kem', 'asc')->get();
        return view('pmo.senggara.kementerian.index', compact('kementerianList'));
    }

    /**
     * Menampilkan formulir untuk membuat kementerian baru.
     */
    public function create()
    {
        return view('pmo.senggara.kementerian.create');
    }

    /**
     * Menyimpan kementerian yang baru dibuat ke dalam basis data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kod_kem' => 'required|string|max:100|unique:spp_kementerian,kod_kem',
            'nama_kem' => 'required|string|max:255|unique:spp_kementerian,nama_kem',
        ]);

        SppKementerian::create([
            'kod_kem' => strtoupper($request->kod_kem),
            'nama_kem' => strtoupper($request->nama_kem),
            'is_active' => true, // Default ke aktif saat dibuat
        ]);

        return redirect()->route('pmo.senggara.kementerian.index')->with('success', 'Kementerian baharu berjaya ditambah.');
    }

    /**
     * Menampilkan formulir untuk mengedit kementerian yang ada.
     */
    public function edit(SppKementerian $kementerian)
    {
        return view('pmo.senggara.kementerian.edit', compact('kementerian'));
    }

    /**
     * Memperbarui kementerian yang ada di dalam basis data.
     */
    public function update(Request $request, SppKementerian $kementerian)
    {
        $request->validate([
            'kod_kem' => 'required|string|max:100|unique:spp_kementerian,kod_kem,' . $kementerian->IDKem . ',IDKem',
            'nama_kem' => 'required|string|max:255|unique:spp_kementerian,nama_kem,' . $kementerian->IDKem . ',IDKem',
        ]);

        $kementerian->update([
            'kod_kem' => strtoupper($request->kod_kem),
            'nama_kem' => strtoupper($request->nama_kem),
        ]);

        return redirect()->route('pmo.senggara.kementerian.index')->with('success', 'Maklumat kementerian berjaya dikemaskini.');
    }

    /**
     * Menghapus kementerian dari basis data.
     */
    public function destroy(SppKementerian $kementerian)
    {
        try {
            $kementerian->delete();
            return redirect()->route('pmo.senggara.kementerian.index')->with('success', 'Kementerian berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus kementerian. Rekod mungkin mempunyai data berkaitan.']);
        }
    }

    /**
     * Mengubah status aktif kementerian.
     */
    public function toggleStatus(SppKementerian $kementerian)
    {
        $kementerian->is_active = !$kementerian->is_active;
        $kementerian->save();

        return redirect()->route('pmo.senggara.kementerian.index')->with('success', 'Status kementerian berjaya dikemaskini.');
    }
}
