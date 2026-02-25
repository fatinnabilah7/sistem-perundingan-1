<?php

namespace App\Http\Controllers\Pmo;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Models\SppPersonel;
use App\Models\SppKategoriPerkhidmatan;
use Illuminate\Http\Request;

class PersonelController extends Controller
{
    /**
     * Menampilkan daftar semua personel.
     */
   public function index()
    {
        // Use a join to show Trek/Skop name instead of just ID if needed in the index view
        $personelList = SppPersonel::orderBy('NamaPer', 'asc')->get();
        return view('pmo.senggara.personel.index', compact('personelList'));
    }

    /**
     * Menampilkan formulir untuk membuat personel baru.
     */
    public function create()
    {
        // Fetch unique treks for the first dropdown
        $treks = DB::table('spp_kategori_perkhidmatan')
                    ->select('trek')
                    ->distinct()
                    ->get();

        // Fetch all catalog items for the dynamic JS filtering
        $catalog = DB::table('spp_kategori_perkhidmatan')->get();

        return view('pmo.senggara.personel.create', compact('treks', 'catalog'));
    }

    /**
     * Menyimpan personel yang baru dibuat ke dalam basis data.
     */
public function store(Request $request)
{
    $rules = [
        'NamaPer' => 'required|string|max:255',
        'EmelPer' => 'required|string|max:255|unique:spp_personel,EmelPer',
        'JawatanPer' => 'required|string|max:255',
        'id_catalog' => 'required|exists:spp_kategori_perkhidmatan,id',
    ];

    $messages = [
        'EmelPer.unique' => 'ID Pengguna ini telah berdaftar dalam sistem.',
    ];

    $request->validate($rules, $messages);

    // Strip @ logic before saving
    $usernameOnly = explode('@', $request->EmelPer)[0];

    SppPersonel::create([
        'NamaPer' => strtoupper($request->NamaPer),
        'EmelPer' => $usernameOnly,
        'JawatanPer' => strtoupper($request->JawatanPer),
        'id_catalog' => $request->id_catalog,
        'is_active' => true,
    ]);

    return redirect()->route('pmo.senggara.personel.index')->with('success', 'Personel berjaya ditambah.');
}

    /**
     * Menampilkan formulir untuk mengedit personel yang ada.
     */
    public function edit(SppPersonel $personel)
    {
        $treks = DB::table('spp_kategori_perkhidmatan')->select('trek')->distinct()->get();
        $catalog = DB::table('spp_kategori_perkhidmatan')->get();

        // Find the current trek for the existing record to pre-select the first dropdown
        $currentCatalog = DB::table('spp_kategori_perkhidmatan')->where('id', $personel->id_catalog)->first();

        return view('pmo.senggara.personel.edit', compact('personel', 'treks', 'catalog', 'currentCatalog'));
    }

    /**
     * Memperbarui personel yang ada di dalam basis data.
     */
public function update(Request $request, SppPersonel $personel)
    {
        $messages = ['EmelPer.unique' => 'ID Pengguna ini telah berdaftar dalam sistem.'];

        $request->validate([
            'NamaPer' => 'required|string|max:255',
            'EmelPer' => 'required|string|max:255|unique:spp_personel,EmelPer,' . $personel->IDPersonel . ',IDPersonel',
            'JawatanPer' => 'required|string|max:255',
            'id_catalog' => 'required|exists:spp_kategori_perkhidmatan,id',
            'NoHPis' => 'nullable|string|max:20',
        ], $messages);

        $usernameOnly = explode('@', $request->EmelPer)[0];

        $personel->update([
            'NamaPer' => strtoupper($request->NamaPer),
            'EmelPer' => $usernameOnly,
            'JawatanPer' => strtoupper($request->JawatanPer),
            'id_catalog' => $request->id_catalog,
            'NoHPis' => $request->NoHPis,
        ]);

        return redirect()->route('pmo.senggara.personel.index')->with('success', 'Maklumat personel berjaya dikemaskini.');
    }

    /**
     * Menghapus personel dari basis data.
     */
    public function destroy(SppPersonel $personel)
    {
        try {
            $personel->delete();
            return redirect()->route('pmo.senggara.personel.index')->with('success', 'Personel berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus personel. Rekod mungkin mempunyai data berkaitan.']);
        }
    }

    /**
     * Mengubah status aktif personel.
     */
    public function toggleStatus(SppPersonel $personel)
    {
        $personel->is_active = !$personel->is_active;
        $personel->save();

        return redirect()->route('pmo.senggara.personel.index')->with('success', 'Status personel berjaya dikemaskini.');
    }
}

