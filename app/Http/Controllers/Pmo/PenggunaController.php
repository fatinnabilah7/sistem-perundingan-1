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
    // public function updateKataLaluan(Request $request)
    // {
    //     $request->validate([
    //         'current_password' => 'required|current_password',
    //         'new_password' => 'required|string|min:12|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/',
    //     ], [
    //         'new_password.regex' => 'Kata laluan mesti sekurang-kurangnya 12 aksara dan mengandungi huruf besar, huruf kecil, nombor, dan simbol.'
    //     ]);

    //     $user = Auth::user();
    //     $user->update([
    //         'password' => Hash::make($request->new_password),
    //     ]);

    //     return redirect()->route('pmo.pengguna.kata-laluan')->with('success', 'Kata laluan berjaya dikemaskini.');
    // }


    public function updateKataLaluan(Request $request)
{
    $request->validate([
        'current_password' => 'required|current_password',
        // Gunakan tatasusunan (array) untuk peraturan yang mengandungi simbol khas atau regex
        'new_password' => [
            'required',
            'string',
            'min:12',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/',
        ],
    ], [
        'new_password.regex' => 'Kata laluan mesti sekurang-kurangnya 12 aksara dan mengandungi huruf besar, huruf kecil, nombor, dan simbol.'
    ]);

    $user = Auth::user();
    
    // Pastikan password di-hash sebelum disimpan
    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect()->route('pmo.pengguna.kata-laluan')->with('success', 'Kata laluan berjaya dikemaskini.');
}
}

