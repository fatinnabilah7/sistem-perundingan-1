<?php

namespace App\Http\Controllers\Personel\Auth;

use App\Http\Controllers\Controller;
use App\Models\SppPersonel;
use App\Models\SppKategoriPerkhidmatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RegisterController extends Controller
{
    public function showRegistrationForm() {
        $catalogData = SppKategoriPerkhidmatan::select('id', 'trek', 'skop')
                        ->orderBy('trek')
                        ->get();

        return view('personel.auth.register', compact('catalogData'));
    }

    public function register(Request $request) {
        // Ambil bahagian depan emel (prefix) sebelum simbol @
        $emailPrefix = explode('@', $request->EmelPer)[0];

        // Masukkan prefix ke dalam request supaya validasi 'unique' menyemak kolum EmelPer dengan tepat
        $request->merge(['EmelPer' => $emailPrefix]);

        // 1. Validate Form Inputs
        $request->validate([
            'NamaPer'      => 'required|string|max:255',
            'NoHPis'       => 'required|string|max:20',
            'JawatanPer'   => 'required|string|max:255',
            'GredPer'      => 'required|string|max:50',
            // Semak keunikan prefix di dalam kolum EmelPer
            'EmelPer'      => 'required|string|unique:spp_personel,EmelPer',
            'password'     => [
                'required',
                'min:12',
                'confirmed',
                'regex:/[a-z]/',      
                'regex:/[A-Z]/',      
                'regex:/[0-9]/',      
                'regex:/[@$!%*?&]/',  
            ],
            'id_catalog'   => 'required|exists:spp_kategori_perkhidmatan,id',
        ], [
            'EmelPer.unique' => 'ID Pengguna / Emel ini telah pun didaftarkan di dalam sistem.',
            'password.min'   => 'Kata laluan hendaklah mempunyai sekurang-kurangnya 12 aksara.',
            'password.regex' => 'Kata laluan mestilah mengandungi huruf besar, huruf kecil, nombor, dan simbol.',
            'password.confirmed' => 'Pengesahan kata laluan tidak sepadan.',
        ]);

        // 2. Create the User
        SppPersonel::create([
            'NamaPer'      => $request->NamaPer,
            'JawatanPer'   => $request->JawatanPer,
            'GredPer'      => $request->GredPer,
            'BahagianPer'  => $request->BahagianPer,
            'SeksyenPer'   => $request->SeksyenPer,
            'UnitPer'      => $request->UnitPer,
            'EmelPer'      => $emailPrefix, // Simpan 'salimah.yusop' sahaja
            'NoHPis'       => $request->NoHPis,
            'password'     => Hash::make($request->password),
            'id_catalog'   => $request->id_catalog, 

            // System Data
            'is_active'    => 1,
            'created_by'   => 'SELF_REGISTRATION',
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        return redirect()->route('personel.login')
            ->with('success', 'Akaun berjaya didaftarkan. Sila log masuk.');
    }

    // Mengendalikan semakan emel real-time melalui AJAX
    public function checkEmail(Request $request) {
        // Ambil prefix sahaja jika input mengandungi domain
        $prefix = explode('@', $request->email)[0];
        $exists = SppPersonel::where('EmelPer', $prefix)->exists();
        return response()->json(['exists' => $exists]);
    }
}