<?php
// FILE: app/Http/Controllers/Agency/PenggunaController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    /**
     * Display a listing of users from the same agency.
     */
    public function index(): View
    {
        $currentUser = Auth::guard('agensi')->user();

        $pengguna = DB::table('spp_pengguna')
            ->where(function ($query) use ($currentUser) {
                $query->where('agensi', $currentUser->agensi)
                      ->orWhere(function ($query) use ($currentUser) {
                          $query->whereNull('agensi')
                                ->where('kementerian', $currentUser->kementerian);
                      });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('agency.pengguna.semakan', [
            'pengguna' => $pengguna
        ]);
    }

    /**
     * Show the form for editing the user's own profile.
     */
    public function edit(): View
    {
        $user = Auth::guard('agensi')->user();

        return view('agency.pengguna.kemaskini-profil', [
            'user' => $user
        ]);
    }

    /**
     * Update the user's own profile in storage.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::guard('agensi')->user();

        $validated = $request->validate([
            'jawatan' => 'required|string|max:100',
            'notel' => 'required|string|max:15',
            'isJPICT' => 'nullable|string|in:Y',
        ]);

        DB::table('spp_pengguna')
            ->where('id', $user->id)
            ->update([
                'jawatan' => strtoupper($validated['jawatan']),
                'notel' => $validated['notel'],
                'isJPICT' => $request->has('isJPICT') ? 'Y' : 'N',
            ]);

        return redirect()->route('agency.pengguna.profil.edit')->with('success', 'Profil anda telah berjaya dikemaskini.');
    }

    /**
     * Show the form for editing the user's password.
     */
    public function passwordEdit(): View
    {
        $user = Auth::guard('agensi')->user();
        return view('agency.pengguna.kemaskini-katalaluan', ['user' => $user]);
    }

    /**
     * Update the user's password.
     */
    public function passwordUpdate(Request $request): RedirectResponse
    {
        $user = Auth::guard('agensi')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->symbols()],
        ]);

        // Check if the current password is correct
        if (!Hash::check($validated['current_password'], $user->getAuthPassword())) {
            return back()->withErrors(['current_password' => 'Kata laluan semasa tidak sepadan.']);
        }

        // Update the password
        DB::table('spp_pengguna')
            ->where('id', $user->id)
            ->update(['kata_laluan' => Hash::make($validated['password'])]);

        return redirect()->route('agency.pengguna.password.edit')->with('success', 'Kata laluan anda telah berjaya dikemaskini.');
    }
}
