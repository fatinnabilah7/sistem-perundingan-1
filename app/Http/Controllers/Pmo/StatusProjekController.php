<?php
namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppStatusProjek; // Pastikan model ini diimport
use Illuminate\Http\Request;

class StatusProjekController extends Controller
{
    public function index()
    {
        $statuses = SppStatusProjek::all();
        return view('pmo.senggara.status-projek.index', compact('statuses'));
    }

   
    public function create()
    {
        return view('pmo.senggara.status-projek.create');
    }

 
    public function store(Request $request)
    {
        $request->validate([
            'nama_status' => 'required|string|max:255|unique:spp_status_projek,nama_status',
        ]);

        SppStatusProjek::create([
            'nama_status' => strtoupper($request->nama_status),
        ]);

        return redirect()->route('pmo.senggara.status-projek.index')
                         ->with('success', 'Status Projek berjaya ditambah.');
    }

    public function destroy($id)
{
    try {
 
        $status = \App\Models\SppStatusProjek::findOrFail($id);
        
    
        $status->delete();

        return redirect()->route('pmo.senggara.status-projek.index')
                         ->with('success', 'Status Projek berjaya dipadam.');
                         
    } catch (\Exception $e) {
        return redirect()->back()
                         ->with('error', 'Gagal memadam data: ' . $e->getMessage());
    }
}

public function edit($id)
{
    // Cari data berdasarkan ID
    $status = \App\Models\SppStatusProjek::findOrFail($id);
    
    // Hantar data ke view edit
    return view('pmo.senggara.status-projek.edit', compact('status'));
}

public function update(Request $request, $id)
{
    // Validasi input
    $request->validate([
        'nama_status' => 'required|string|max:255|unique:spp_status_projek,nama_status,' . $id,
    ]);

    $status = \App\Models\SppStatusProjek::findOrFail($id);
    
    // Kemaskini data
    $status->update([
        'nama_status' => strtoupper($request->nama_status),
    ]);

    return redirect()->route('pmo.senggara.status-projek.index')
                     ->with('success', 'Status Projek berjaya dikemaskini.');
}
}