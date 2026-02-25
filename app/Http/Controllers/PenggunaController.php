<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\SppPmo; // Model untuk pengguna PMO
use App\Models\SppPersonel; // Model untuk personel

class PenggunaController extends Controller
{
    /**
     * Menampilkan formulir untuk mengedit profil pengguna yang sedang login.
     */
    public function profil()
    {
        $user = Auth::user(); // Mendapatkan pengguna PMO yang sedang diautentikasi
        
        // Mencari data personel berdasarkan email pengguna yang sedang login
        $personel = SppPersonel::where('EmelPer', $user->email)->first();

        return view('pmo.pengguna.profil', compact('user', 'personel'));
    }

    /**
     * Memperbarui profil pengguna yang sedang login.
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('spp_pmo')->ignore($user->id),
            ],
            'telephone' => 'required|string|max:20',
        ]);

        $user->update([
            'name' => strtoupper($request->name),
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);
        
        // Opsional: Perbarui juga tabel personel jika ada data yang cocok
        $personel = SppPersonel::where('EmelPer', $user->email)->first();
        if ($personel) {
            $personel->update([
                'NamaPer' => strtoupper($request->name),
                'NoHPis' => $request->telephone,
            ]);
        }

        return redirect()->route('pmo.pengguna.profil')->with('success', 'Profil berjaya dikemaskini.');
    }

    /**
     * Menampilkan formulir untuk mengubah kata sandi.
     */
    public function kataLaluan()
    {
        return view('pmo.pengguna.kata-laluan');
    }

    /**
     * Memperbarui kata sandi pengguna.
     */
    public function updateKataLaluan(Request $request)
    {
        $request->validate([
            'current_password' => 'required|password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('pmo.pengguna.kata-laluan')->with('success', 'Kata laluan berjaya dikemaskini.');
    }
}

