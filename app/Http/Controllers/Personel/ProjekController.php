<?php

namespace App\Http\Controllers\Personel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SppProjek;
use App\Models\SppProjekAktiviti;
use Illuminate\Support\Facades\DB;

class ProjekController extends Controller
{
    public function show($id)
    {
        $user = auth()->guard('personel')->user();

        // Verify this user is actually assigned to this project ID via the bridge
        $isAssigned = DB::table('spp_personel_permohonan')
            ->join('spp_permohonan', 'spp_personel_permohonan.id_permohonan', '=', 'spp_permohonan.id')
            ->where('spp_personel_permohonan.id_personnel', $user->IDPersonel)
            ->where('spp_permohonan.IDPrj', $id)
            ->exists();

        if (!$isAssigned) {
            abort(403, 'Anda tidak mempunyai akses ke projek ini.');
        }

        $projek = SppProjek::where('IDPrj', $id)->firstOrFail();

        $logs = SppProjekAktiviti::where('id_projek', $id)
            ->with('personnel')
            ->orderBy('tarikh_kemaskini', 'desc')
            ->get();

        return view('personel.projek.show', compact('projek', 'logs'));
    }

    public function storeAktiviti(Request $request)
    {
        $request->validate([
            'id_projek' => 'required',
            'deskripsi_aktiviti' => 'required',
            'tarikh_kemaskini' => 'required|date',
            'fail_lampiran' => 'nullable|file|mimes:jpg,png,pdf,docx|max:2048',
        ]);

        $data = [
            'id_projek' => $request->id_projek,
            'id_personel' => auth()->guard('personel')->id(),
            'deskripsi_aktiviti' => $request->deskripsi_aktiviti,
            'tarikh_kemaskini' => $request->tarikh_kemaskini,
        ];

        if ($request->hasFile('fail_lampiran')) {
            $file = $request->file('fail_lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/aktiviti', $filename);
            $data['fail_lampiran'] = $filename;
        }

        SppProjekAktiviti::create($data);

        return back()->with('success', 'Aktiviti berjaya direkodkan.');
    }
}