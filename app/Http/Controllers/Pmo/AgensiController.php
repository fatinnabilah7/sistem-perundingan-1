<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppAgensi;
use App\Models\SppKementerian;
use Illuminate\Http\Request;

class AgensiController extends Controller
{
    /**
     * Menampilkan daftar agensi.
     */
    public function index()
    {
        // Mengambil agensi bersama dengan relasi kementerian untuk ditampilkan
        $agensiList = SppAgensi::with('kementerian')->orderBy('nama_agensi', 'asc')->get();
        return view('pmo.senggara.agensi.index', compact('agensiList'));
    }

    /**
     * Menampilkan formulir untuk membuat agensi baru.
     */
    public function create()
    {
        // Mengambil semua kementerian yang aktif untuk dropdown
        $kementerianList = SppKementerian::where('is_active', true)->orderBy('nama_kem', 'asc')->get();
        return view('pmo.senggara.agensi.create', compact('kementerianList'));
    }

    /**
     * Menyimpan agensi yang baru dibuat ke dalam basis data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kod_agensi' => 'required|string|max:100|unique:spp_agensi,kod_agensi',
            'nama_agensi' => 'required|string|max:255|unique:spp_agensi,nama_agensi',
            'kod_kem' => 'required|exists:spp_kementerian,kod_kem',
        ]);

        SppAgensi::create([
            'kod_agensi' => strtoupper($request->kod_agensi),
            'nama_agensi' => strtoupper($request->nama_agensi),
            'kod_kem' => $request->kod_kem,
            'is_active' => true, // Default ke aktif saat dibuat
        ]);

        return redirect()->route('pmo.senggara.agensi.index')->with('success', 'Agensi baharu berjaya ditambah.');
    }

    /**
     * Menampilkan formulir untuk mengedit agensi yang ada.
     */
    public function edit(SppAgensi $agensi)
    {
        $kementerianList = SppKementerian::where('is_active', true)->orderBy('nama_kem', 'asc')->get();
        return view('pmo.senggara.agensi.edit', compact('agensi', 'kementerianList'));
    }

    /**
     * Memperbarui agensi yang ada di dalam basis data.
     */
    public function update(Request $request, SppAgensi $agensi)
    {
        $request->validate([
            'kod_agensi' => 'required|string|max:100|unique:spp_agensi,kod_agensi,' . $agensi->IDAgensi . ',IDAgensi',
            'nama_agensi' => 'required|string|max:255|unique:spp_agensi,nama_agensi,' . $agensi->IDAgensi . ',IDAgensi',
            'kod_kem' => 'required|exists:spp_kementerian,kod_kem',
        ]);

        $agensi->update([
            'kod_agensi' => strtoupper($request->kod_agensi),
            'nama_agensi' => strtoupper($request->nama_agensi),
            'kod_kem' => $request->kod_kem,
        ]);

        return redirect()->route('pmo.senggara.agensi.index')->with('success', 'Maklumat agensi berjaya dikemaskini.');
    }

    /**
     * Menghapus agensi dari basis data.
     */
    public function destroy(SppAgensi $agensi)
    {
        try {
            $agensi->delete();
            return redirect()->route('pmo.senggara.agensi.index')->with('success', 'Agensi berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus agensi. Rekod mungkin mempunyai data berkaitan.']);
        }
    }

    /**
     * Mengubah status aktif agensi.
     */
    public function toggleStatus(SppAgensi $agensi)
    {
        $agensi->is_active = !$agensi->is_active;
        $agensi->save();

        return redirect()->route('pmo.senggara.agensi.index')->with('success', 'Status agensi berjaya dikemaskini.');
    }
}
