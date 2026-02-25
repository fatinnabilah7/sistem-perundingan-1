<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppImpak;
use Illuminate\Http\Request;

class ImpakController extends Controller
{
    public function index()
    {
        $listImpak = SppImpak::all();
        return view('pmo.senggara.impak.index', compact('listImpak'));
    }

    public function create()
    {
        return view('pmo.senggara.impak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan_impak' => 'required|string|unique:spp_impak,keterangan_impak',
        ]);

        SppImpak::create([
            'keterangan_impak' => strtoupper($request->keterangan_impak),
        ]);

        return redirect()->route('pmo.senggara.impak.index')
                         ->with('success', 'Impak Projek berjaya ditambah.');
    }

    public function edit($id)
    {
        $impak = SppImpak::findOrFail($id);
        return view('pmo.senggara.impak.edit', compact('impak'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan_impak' => 'required|string|unique:spp_impak,keterangan_impak,' . $id,
        ]);

        $impak = SppImpak::findOrFail($id);
        $impak->update([
            'keterangan_impak' => strtoupper($request->keterangan_impak),
        ]);

        return redirect()->route('pmo.senggara.impak.index')
                         ->with('success', 'Impak Projek berjaya dikemaskini.');
    }

    public function destroy($id)
    {
        $impak = SppImpak::findOrFail($id);
        $impak->delete();

        return redirect()->route('pmo.senggara.impak.index')
                         ->with('success', 'Impak Projek berjaya dipadam.');
    }
}