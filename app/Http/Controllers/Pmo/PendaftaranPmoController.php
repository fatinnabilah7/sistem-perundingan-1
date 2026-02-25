<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppPmo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; // Added to fix the "Class Not Found" error
use App\Mail\PmoDidaftar;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PendaftaranPmoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $senaraiPmo = SppPmo::orderBy('name', 'asc')->get();
        return view('pmo.senggara.pendaftaran-pmo.index', compact('senaraiPmo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pmo.senggara.pendaftaran-pmo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:spp_pmo,email',
            'username' => 'required|string|max:255|unique:spp_pmo,username',
            'telephone' => 'required|string|max:20',
            'password' => ['required', 'string', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        $pmo = SppPmo::create([
            'name' => strtoupper($request->name),
            'email' => $request->email,
            'username' => $request->username,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'activation_token' => Str::random(40),
            'activation_token_expires_at' => now()->addHours(48),
            'is_active' => false, // Start as inactive until activated
        ]);

        // Fixed: Use 'send_email' to match your form's input name
        if ($request->has('send_email')) {
            try {
                Log::info('Triggering email for: ' . $pmo->email);
                Mail::to($pmo->email)->send(new PmoDidaftar($pmo));
            } catch (\Exception $e) {
                Log::error('Email failed: ' . $e->getMessage());
                return back()->withInput()->withErrors(['email_error' => 'Gagal menghantar e-mel pengaktifan. Sila cuba lagi.']);
            }
        } else {
            Log::info('Email checkbox was not checked for user: ' . $pmo->email);
        }

        return redirect()->route('pmo.senggara.pendaftaran-pmo.index')->with('success', 'Pengguna PMO berjaya didaftarkan!');
    }
    
 /**
 * Activate the user account using the token from email.
 */
public function activate($token)
{
    $pmo = SppPmo::where('activation_token', $token)
                ->where('activation_token_expires_at', '>', now())
                ->first();

    if (!$pmo) {
        return redirect()->route('login')
            ->with('error', 'Pautan pengaktifan tidak sah atau telah tamat tempoh.');
    }

    $pmo->update([
        'is_active' => true,
        'activation_token' => null, // Clear token after use
        'activation_token_expires_at' => null,
    ]);

    return redirect()->route('login')
        ->with('success', 'Akaun anda telah berjaya diaktifkan. Sila log masuk.');
}
    public function edit(SppPmo $pendaftaranPmo)
    {
        return view('pmo.senggara.pendaftaran-pmo.edit', ['pmo' => $pendaftaranPmo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SppPmo $pendaftaranPmo)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:spp_pmo,email,' . $pendaftaranPmo->id,
            'username' => 'required|string|max:255|unique:spp_pmo,username,' . $pendaftaranPmo->id,
            'telephone' => 'required|string|max:20',
            'password' => ['nullable', 'string', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        $data = $request->only(['name', 'email', 'username', 'telephone']);
        $data['name'] = strtoupper($data['name']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pendaftaranPmo->update($data);

        return redirect()->route('pmo.senggara.pendaftaran-pmo.index')->with('success', 'Maklumat pengguna PMO berjaya dikemaskini!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SppPmo $pendaftaranPmo)
    {
        try {
            $pendaftaranPmo->delete();
            return redirect()->route('pmo.senggara.pendaftaran-pmo.index')->with('success', 'Pengguna PMO berjaya dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus pengguna PMO.']);
        }
    }
}