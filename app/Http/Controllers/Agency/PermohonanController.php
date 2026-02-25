<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\SppPermohonan;

use App\Models\SppPertanyaan;

use App\Models\SppFailMuatnaik;
use App\Models\SppKaedahPelaksanaan;
use App\Models\SppStatusProjek;
use App\Models\SppImpak;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\SppProjek;
use Illuminate\Support\Facades\Mail; // Ditambah untuk fungsi Emel
use App\Mail\MaklumanPermohonanBaruKePMO; // Pastikan anda cipta Mailable ini
use App\Models\SppPmo; // Diandaikan model untuk Pegawai PMO
use Illuminate\Support\Facades\Log;

class PermohonanController extends Controller
{
    /**
     * Menampilkan SEMUA permohonan untuk Agensi yang log masuk.
     */
    public function index()
    {
        $user = Auth::guard('agensi')->user();

        $permohonanList = SppPermohonan::forAgency($user->agensi)
            ->orderBy('tarikh_mohon', 'desc')
            ->get();

        return view('agency.permohonan.index', ['permohonan' => $permohonanList]);
    }

    /**
     * Show the form for creating a new resource.
     */public function create(): View
    {
        $projects = DB::table('spp_projek')->where('Prj_Status', 1)->get();
        $kategori_permohonan = DB::table('spp_kategori_permohonan')->get();
        $kaedah_pelaksanaan = DB::table('spp_kaedah_pelaksanaan')->get();
        $kategori_perkhidmatan = DB::table('spp_kategori_perkhidmatan')->get();
        $listImpak = DB::table('spp_impak')->get();
        $listStatus = DB::table('spp_status_projek')->get();

        // Pastikan NamaKem wujud dalam table spp_projek
        $kementerianList = DB::table('spp_projek')
            ->select('NamaKem')
            ->whereNotNull('NamaKem')
            ->distinct()
            ->orderBy('NamaKem', 'asc')
            ->get();

        return view('agency.permohonan.create', [
            'projects' => $projects,
            'kategori_permohonan' => $kategori_permohonan,
            'kaedah_pelaksanaan' => $kaedah_pelaksanaan,
            'kategori_perkhidmatan' => $kategori_perkhidmatan,
            'listStatus' => $listStatus,
            'listImpak' => $listImpak,
            'kementerianList' => $kementerianList,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate the incoming data
        $validated = $request->validate([
            'prj' => 'required|string',
            'prjkbaru' => 'nullable|string|required_if:prj,LAIN-LAIN',
            'tajuk' => 'required|string',
            'catatan' => 'nullable|string',
            'maklumat' => 'required|string',
            'status_projek' => 'required|integer',
            'impak' => 'nullable|array',
            'kategori_permohonan_id' => 'required|integer',
            'kaedahp' => 'nullable|string',
            'kaedahp_baru' => 'nullable|string|max:255|required_if:kaedahp,LAIN-LAIN',
            'bidang' => 'required|array',
            'pic_name' => 'required|string|max:255',
            'pic_jawatan' => 'required|string|max:255',
            'pic_notel' => 'required|string|max:20',
            'pic_email' => 'required|email|max:255',
            'pic_bahagian' => 'required|string|max:255',
            'files.*' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240',
            'no_rujukan' => 'nullable|string|max:100',
            'tarikh_mohon' => 'required|date',
            'tarikh_surat' => 'nullable|date',
        ]);

        $user = Auth::guard('agensi')->user();
        $projectId = $validated['prj'];
        $idKaedah = $request->kaedahp;

        DB::beginTransaction();
        try {
            // 2. Handle 'Lain-lain' project creation
            if ($validated['prj'] === 'LAIN-LAIN' && !empty($validated['prjkbaru'])) {
                $projectId = DB::table('spp_projek')->insertGetId([
                    'Prj_Nama' => strtoupper($validated['prjkbaru']),
                    'Prj_TkhDaftar' => now(),
                    'NamaKem' => $user->kementerian,
                    'NamaAgensi' => $user->agensi,
                    'Prj_UsrKemaskini' => $user->nama_penuh,
                    'Prj_TkhKemaskini' => now(),
                    'Prj_Status' => 1,
                ]);
            }



            if ($idKaedah === 'LAIN-LAIN') {
                $newKaedah = SppKaedahPelaksanaan::create([
                    'Kaedah_Plksnaan' => strtoupper($request->kaedahp_baru),
                ]);
                // Ambil ID integer yang baru dicipta
                $idKaedah = $newKaedah->ID_Kaedah;
            }

            // 3. Insert the main application data
            $permohonan = SppPermohonan::create([
                'user_id' => $user->id,
                'kementerian' => $user->kementerian,
                'agensi' => $user->agensi,
                'jabatan' => $user->jabatan,
                'IDPrj' => ($projectId !== 'LAIN-LAIN') ? $projectId : null,
                'tajuk' => strtoupper($validated['tajuk']),
                'catatan' => strtoupper($validated['catatan'] ?? null),
                'maklumat' => strtoupper($validated['maklumat']),
                'status_projek' => $validated['status_projek'],
                'impak_projek' => isset($validated['impak']) ? implode(',', $validated['impak']) : null,
                'kategori' => $validated['kategori_permohonan_id'],
                'ID_Kaedah' => $idKaedah,
                'bidang' => implode(',', $validated['bidang']),
                'name' => strtoupper($validated['pic_name']),
                'jawatan' => strtoupper($validated['pic_jawatan']),
                'tel' => $validated['pic_notel'],
                'email' => $validated['pic_email'],
                'bahagian' => strtoupper($validated['pic_bahagian']),
                'tarikh_mohon' => $validated['tarikh_mohon'],
                'no_rujukan' => $validated['no_rujukan'] ?? null,
                'tarikh_surat' => $validated['tarikh_surat'] ?? null,
                'status' => 'BARU',
            ]);

            $permohonanId = $permohonan->id;

            // 4. Handle file uploads
            if ($request->hasFile('files')) {
                $fileRecords = [];
                foreach ($request->file('files') as $file) {
                    $path = $file->store('permohonan_files', 'public');

                    $fileRecords[] = [
                        'module' => 'permohonan_baru',
                        'module_id' => $permohonanId,
                        'original_name' => $file->getClientOriginalName(),
                        'encrypted_name' => basename($path),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('spp_fail_muatnaik')->insert($fileRecords);
            }

            DB::commit();

            // 5. HANTAR EMEL MAKUMAN KEPADA SEMUA PEGAWAI PMO
            $pmoEmails = SppPmo::where('is_active', true)->pluck('email');

            if ($pmoEmails->isNotEmpty()) {
                try {
                    Mail::to($pmoEmails)->send(new MaklumanPermohonanBaruKePMO($permohonan));
                    Log::info("Email makluman permohonan baru dihantar kepada PMO.");
                }
                catch (\Exception $e) {
                    Log::error("Gagal menghantar email kepada PMO: " . $e->getMessage());
                }
            }

            return redirect()->route('agency.dashboard')->with('success', 'Permohonan anda telah berjaya dihantar.');

        }
        catch (\Exception $e) {
            DB::rollBack();
            Log::error("Ralat dalam store permohonan: " . $e->getMessage());
            return back()->with('error', 'Gagal menghantar permohonan. Sila cuba lagi.')->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::guard('agensi')->user();

        try {
            $permohonan = SppPermohonan::with([
                'projek',
                'files',
                'kaedahPelaksanaan',
                'statusHistory',
            ])
                ->where('agensi', $user->agensi)
                ->findOrFail($id);

            $projects = DB::table('spp_projek')->where('Prj_Status', 1)->get();

            // Ambil senarai kategori untuk dropdown edit
            $kategori_permohonan_options = DB::table('spp_kategori_permohonan')->get();
            $kaedah_pelaksanaan_options = DB::table('spp_kaedah_pelaksanaan')->get();

            $savedBidang = [];
            if (!empty($permohonan->bidang)) {
                $savedBidang = array_map('trim', explode(',', $permohonan->bidang));
            }

            return view('agency.permohonan.show', [
                'permohonan' => $permohonan,
                'projects' => $projects,
                'kategori_permohonan_options' => $kategori_permohonan_options,
                'kaedah_pelaksanaan_options' => $kaedah_pelaksanaan_options,
                'savedBidang' => $savedBidang,
            ]);

        }
        catch (ModelNotFoundException $e) {
            return redirect()->route('agency.dashboard')
                ->with('error', 'Permohonan tidak ditemui.');
        }
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = SppPermohonan::where('agensi', $user->agensi)->findOrFail($id);

        $isPmoResponded = $permohonan->status_bersih != 'BARU';

        // Rules untuk PIC (Sentiasa boleh edit)
        $rules = [
            'name' => 'required|string|max:255',
            'jawatan' => 'required|string|max:255',
            'tel' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'bahagian' => 'required|string|max:255',
        ];

        // Rules tambahan jika PMO belum respon
        if (!$isPmoResponded) {
            $rules = array_merge($rules, [
                'tajuk' => 'required|string|max:255',
                'catatan' => 'nullable|string',
                'maklumat' => 'required|string',
                'tarikh_mohon' => 'required|date',
                'no_rujukan' => 'nullable|string|max:100',
                'tarikh_surat' => 'nullable|date',
                'kategori_permohonan_id' => 'required|integer',
                'prj' => 'required|integer',
                'kaedahp' => 'required', // Pastikan nama input sepadan (kaedahp)
                'bidang' => 'nullable|array', // Ubah ke nullable jika anda tak mahu wajibkan edit bidang
            ]);
        }

        $validated = $request->validate($rules);

        // Sediakan data untuk update
        $updateData = [
            'name' => strtoupper($request->name),
            'jawatan' => strtoupper($request->jawatan),
            'tel' => $request->tel,
            'email' => $request->email,
            'bahagian' => strtoupper($request->bahagian),
        ];

        if (!$isPmoResponded) {
            $updateData['tajuk'] = strtoupper($request->tajuk);
            $updateData['catatan'] = strtoupper($request->catatan);
            $updateData['maklumat'] = strtoupper($request->maklumat);
            $updateData['tarikh_mohon'] = $request->tarikh_mohon;
            $updateData['no_rujukan'] = $request->no_rujukan;
            $updateData['tarikh_surat'] = $request->tarikh_surat;
            $updateData['kategori'] = $request->kategori_permohonan_id;
            $updateData['IDPrj'] = $request->prj;
            $updateData['ID_Kaedah'] = $request->kaedahp;

            if ($request->has('bidang')) {
                $updateData['bidang'] = implode(',', $request->bidang);
            }
        }

        // Proses Fail Baru
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('permohonan_files', 'public');
                DB::table('spp_fail_muatnaik')->insert([
                    'module' => 'permohonan_baru',
                    'module_id' => $permohonan->id,
                    'original_name' => $file->getClientOriginalName(),
                    'encrypted_name' => basename($path),
                    'created_at' => now(),
                ]);
            }
        }

        $permohonan->update($updateData);

        return redirect()->route('agency.permohonan.show', $permohonan->id)
            ->with('success', 'Maklumat permohonan telah berjaya dikemaskini.');
    }

    public function baru()
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = SppPermohonan::forAgency($user->agensi)
            ->byStatus('BARU')
            ->orderBy('tarikh_mohon', 'desc')
            ->get();

        return view('agency.permohonan.index', compact('permohonan'));
    }

    public function semakan()
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = SppPermohonan::forAgency($user->agensi)
            ->byStatus('DALAM SEMAKAN')
            ->orderBy('tarikh_mohon', 'desc')
            ->get();

        return view('agency.permohonan.index', compact('permohonan'));
    }

    public function disokong()
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = SppPermohonan::forAgency($user->agensi)
            ->byStatus('DISOKONG')
            ->orderBy('tarikh_mohon', 'desc')
            ->get();

        return view('agency.permohonan.index', compact('permohonan'));
    }

    public function tidakDisokong()
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = SppPermohonan::forAgency($user->agensi)
            ->byStatus('TIDAK DISOKONG')
            ->orderBy('tarikh_mohon', 'desc')
            ->get();

        return view('agency.permohonan.index', compact('permohonan'));
    }

    public function destroyFile($fileId)
    {
        $user = Auth::guard('agensi')->user();
        $file = SppFailMuatnaik::find($fileId);

        if (!$file) {
            return response()->json(['success' => false, 'message' => 'Fail tidak dijumpai.'], 404);
        }

        $permohonan = SppPermohonan::find($file->module_id);

        if (!$permohonan || $permohonan->agensi !== $user->agensi) {
            return response()->json(['success' => false, 'message' => 'Tidak dibenarkan.'], 403);
        }

        $filePath = 'permohonan_files/' . $file->encrypted_name;
        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        $file->delete();

        return response()->json(['success' => true, 'message' => 'Fail telah berjaya dipadam.']);
    }

    public function fetchProjects(Request $request)
    {
        $kementerian = $request->kementerian;
        $agensi = $request->agensi;

        Log::info('FetchProjects Request', ['kementerian' => $kementerian, 'agensi' => $agensi]);

        $query = SppProjek::query();

        if ($kementerian) {
            $query->where('NamaKem', $kementerian);
        }

        if ($agensi) {
            $query->where('NamaAgensi', $agensi);
        }

        $projects = $query->select('IDPrj', 'Prj_Nama')->get();

        Log::info('Projects returned', $projects->toArray());

        return response()->json($projects);
    }
    public function process(Request $request, $permohonan)
    {


        // RAKAM LOG AKTIVITI
        \App\Models\SppLogAktiviti::create([
            'id_personel' => auth()->user()->IDPersonel ?? auth()->user()->id,
            'halaman' => 'Pemprosesan Permohonan',
            'tindakan' => 'UPDATE',
            'keterangan' => 'Telah mengemaskini status permohonan ID: ' . $permohonan . ' kepada ' . $request->status,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Status berjaya dikemaskini.');
    }
    public function statusProjekInfo()
    {

        return $this->belongsTo(StatusProjek::class , 'status_projek', 'id');
    }
}