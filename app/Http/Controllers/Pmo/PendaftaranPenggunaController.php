<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use App\Mail\PenggunaDidaftar;
use App\Models\SppPengguna;
use App\Models\SppKementerian;
use App\Models\SppAgensi;
use App\Models\SppSkimPerkhidmatan;

class PendaftaranPenggunaController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna.
     */
    public function index()
    {
        $penggunaList = SppPengguna::with('kementerianRelasi', 'relationAgensi')->latest()->paginate(10);
        return view('pmo.senggara.pendaftaran-pengguna.index', compact('penggunaList'));
    }

    /**
     * Menampilkan formulir untuk membuat pengguna baru.
     */
    public function create()
    {
        $kementerianList = SppKementerian::orderBy('nama_kem', 'asc')->get();
        $skimList = SppSkimPerkhidmatan::whereNotNull('gred')->orderBy('skim_perkhidmatan')->get();
        return view('pmo.senggara.pendaftaran-pengguna.create', compact('kementerianList', 'skimList'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:spp_pengguna,email',
            'noTel' => 'required|string|max:20',
            'kementerian' => 'required|string|exists:spp_kementerian,kod_kem',
            'agensi' => 'required|string|exists:spp_agensi,kod_agensi',
            'jawatan' => 'required|string|max:255',
            'password' => 'required|string|min:12|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&].{11,}$/',
        ]);

        $pengguna = SppPengguna::create([
            'nama_penuh' => strtoupper($validatedData['name']),
            'email' => $validatedData['email'],
            'notel' => $validatedData['noTel'],
            'kementerian' => $validatedData['kementerian'],
            'agensi' => $validatedData['agensi'],
            'jawatan' => $validatedData['jawatan'],
            'kata_laluan' => Hash::make($validatedData['password']),
            'isJPICT' => $request->has('isJPICT'),
            'is_active' => true,
        ]);

        if ($request->has('isEmel')) {
            Mail::to($pengguna->email)->send(new PenggunaDidaftar($pengguna, $validatedData['password']));
        }

        return redirect()->route('pmo.senggara.pendaftaran-pengguna.index')->with('success', 'Pengguna baru berjaya didaftarkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit pengguna.
     */
    public function edit(SppPengguna $pendaftaran_pengguna)
    {
        $kementerianList = SppKementerian::orderBy('nama_kem', 'asc')->get();
        $agensiList = SppAgensi::where('kod_kem', $pendaftaran_pengguna->kementerian)->orderBy('nama_agensi')->get();
        $skimList = SppSkimPerkhidmatan::whereNotNull('gred')->orderBy('skim_perkhidmatan')->get();
        
        // PERBAIKAN: Pastikan variabel 'pengguna' diteruskan ke view.
        return view('pmo.senggara.pendaftaran-pengguna.edit', [
            'pengguna' => $pendaftaran_pengguna,
            'kementerianList' => $kementerianList,
            'agensiList' => $agensiList,
            'skimList' => $skimList
        ]);
    }

    /**
     * Memperbarui pengguna yang ada.
     */
    public function update(Request $request, SppPengguna $pendaftaran_pengguna)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('spp_pengguna', 'email')->ignore($pendaftaran_pengguna->id),
            ],
            'noTel' => 'required|string|max:20',
            'kementerian' => 'required|string|exists:spp_kementerian,kod_kem',
            'agensi' => 'required|string|exists:spp_agensi,kod_agensi',
            'jawatan' => 'required|string|max:255',
        ]);

        $pendaftaran_pengguna->update([
            'nama_penuh' => strtoupper($validatedData['name']),
            'email' => $validatedData['email'],
            'notel' => $validatedData['noTel'],
            'kementerian' => $validatedData['kementerian'],
            'agensi' => $validatedData['agensi'],
            'jawatan' => $validatedData['jawatan'],
            'isJPICT' => $request->has('isJPICT'),
        ]);

        return redirect()->route('pmo.senggara.pendaftaran-pengguna.index')->with('success', 'Maklumat pengguna berjaya dikemaskini.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(SppPengguna $pendaftaran_pengguna)
    {
        $pendaftaran_pengguna->delete();
        return redirect()->route('pmo.senggara.pendaftaran-pengguna.index')->with('success', 'Pengguna berjaya dihapus.');
    }

    /**
     * Mengambil agensi berdasarkan kementerian.
     */
/**
 * Mengambil agensi berdasarkan kementerian.
 */
public function fetchAgensi(Request $request)
{
    // 1. Validate the incoming request
    $data = $request->validate([
        'kementerian_id' => 'required|string|exists:spp_kementerian,kod_kem'
    ]);

    // 2. Find agencies using the validated data
    $agensi = SppAgensi::where('kod_kem', $data['kementerian_id'])
                        ->orderBy('nama_agensi', 'asc')
                        ->get(['kod_agensi', 'nama_agensi']);

    // 3. Return the data as JSON
    return response()->json($agensi);
}
}

