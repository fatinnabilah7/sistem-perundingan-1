<?php
// FILE: app/Http/Controllers/Auth/RegisteredUserController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SppPengguna; // Use your custom model
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    
    public function create(): View
    {
        $kementerian = DB::table('spp_kementerian')->orderBy('nama_kem')->get();
        $jawatan = DB::table('spp_personel')->select('JawatanPer', 'GredPer')->distinct()->get();

        return view('auth.register', [
            'kementerian' => $kementerian,
            'jawatan' => $jawatan,
        ]);
    }

    
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.SppPengguna::class],
            'kementerian' => ['required', 'string'],
            'agensi' => ['required', 'string'],
            'jawatan' => ['required', 'string'],
            'notel' => ['required', 'string', 'max:15'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'isJPICT' => ['nullable', 'string'],
        ]);

        $kementerian = DB::table('spp_kementerian')->where('kod_kem', $request->kementerian)->first();
        $agensi = DB::table('spp_agensi')->where('kod_agensi', $request->agensi)->first();

   $user = SppPengguna::create([
    'nama_penuh' => $request->name,
    'email' => $request->email,
    'kementerian' => $kementerian->nama_kem,
    'agensi' => $agensi ? $agensi->nama_agensi : $request->agensi,
    'jawatan' => $request->jawatan,
    'notel' => $request->notel,
    'kata_laluan' => Hash::make($request->password),
    'isJPICT' => $request->has('isJPICT') ? 'Y' : 'N',
    'is_active' => 0, 
    'activation_token' => Str::random(60), // Jana token 60 aksara
    'token_expiration' => now()->addHours(24), // Set luput 24 jam
]);

    event(new Registered($user));

    return redirect()->route('agency.login')->with('status', 'Pendaftaran berjaya! Sila semak emel untuk aktifkan akaun.');
}


    public function fetchAgencies(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kod_kem' => 'required|string|exists:spp_kementerian,kod_kem' 
        ]);

        $agencies = DB::table('spp_agensi') 
                        ->where('kod_kem', $data['kod_kem'])
                        ->orderBy('nama_agensi', 'asc')
                        ->get(['kod_agensi', 'nama_agensi']);

        return response()->json($agencies);
    }
}