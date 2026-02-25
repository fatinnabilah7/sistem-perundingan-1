<?php
// FILE: app/Http/Controllers/Agency/PertanyaanController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\SppPertanyaan; 

class PertanyaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = Auth::guard('agensi')->user();

        // (FIX 2) Guna Eloquent untuk memuatkan relasi
        $pertanyaan = SppPertanyaan::with(['kementerianRelasi', 'agensiRelasi'])
            ->where('agensi', $user->agensi)
            ->orWhere(function ($query) use ($user) {
                $query->whereNull('agensi')
                      ->where('kementerian', $user->kementerian);
            })
            ->orderBy('tarikh', 'desc') // Guna 'tarikh' seperti dalam store()
            ->get();

        return view('agency.pertanyaan.index', [
            'pertanyaan' => $pertanyaan
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('agency.pertanyaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bahagian' => 'required|string|max:255',
            'emel' => 'required|email',
            'nopejabat' => 'required|string|max:12',
            'nobimbit' => 'nullable|string|max:12',
            'jenis' => 'required|string|in:ADUAN,PERTANYAAN',
            'tajuk' => 'required|string|max:255',
            'uploadFile' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240', // 10MB
            'butiran' => 'nullable|string',
        ]);

        $user = Auth::guard('agensi')->user();
        $fileName = null;

        if ($request->hasFile('uploadFile')) {
            // Guna nama fail asal untuk Accessor
            $file = $request->file('uploadFile');
            $originalName = $file->getClientOriginalName();
            $fileName = $file->storeAs('pertanyaan_files', time() . '_' . $originalName, 'public');
        }

        // (FIX 3) Guna Eloquent 'create' untuk menyimpan
        SppPertanyaan::create([
            'kementerian' => $user->kementerian,
            'agensi' => $user->agensi,
            'bahagian' => $validated['bahagian'],
            'emel' => $validated['emel'],
            'nopejabat' => $validated['nopejabat'],
            'nobimbit' => $validated['nobimbit'],
            'jenis' => $validated['jenis'],
            'tajuk' => $validated['tajuk'],
            'butiran' => $validated['butiran'],
            'fileName' => $fileName,
            'status' => 0, // Set status to 0 for BARU
            'faq' => 0, // 0 = Belum diproses
            'tarikh' => now(),
            'id_pengguna' => $user->id // Pastikan anda menyimpan ID pengguna yang menciptanya
        ]);

        return redirect()->route('agency.pertanyaan.create')->with('success', 'Pertanyaan/Aduan anda telah berjaya dihantar.');
    }


     public function show($id)
    {
        // (FIX 4) Guna Eloquent 'findOrFail' dan muatkan relasi
        // Ini akan menghantar Model SppPertanyaan, bukan stdClass
        $pertanyaan = SppPertanyaan::with(['kementerianRelasi', 'agensiRelasi'])
                                    ->findOrFail($id);

        // Abort jika agensi pengguna tidak sepadan
        $user = Auth::guard('agensi')->user();
        if ($pertanyaan->agensi != $user->agensi && $pertanyaan->kementerian != $user->kementerian) {
             abort(403, 'Akses tidak dibenarkan.');
        }

        // Kembalikan view dengan Model Eloquent yang lengkap
        return view('agency.pertanyaan.show', compact('pertanyaan'));
    }


    // (FIX 5) Alih keluar kaedah 'update' yang salah. 
    // Pengguna agensi tidak sepatutnya mengemas kini maklumbalas PMO.
}
