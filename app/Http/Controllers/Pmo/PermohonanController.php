<?php
// FILE: app/Http/Controllers/Pmo/PermohonanController.php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppPermohonan;
use App\Models\SppStatusPermohonan;
use App\Models\SppKategoriPermohonan;
use App\Models\SppKategoriPerkhidmatan;
use App\Models\SppKementerian;
use App\Models\SppAgensi;

use App\Models\SppKaedahPelaksanaan;
use App\Models\SppProjek;
use App\Models\SppPersonelPermohonan;
use App\Models\SppPersonel;
use App\Models\SppFailMuatnaik;
use App\Models\SppStatusProjek;
use App\Models\SppImpak;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail; // Added for Email
use App\Mail\PermohonanBaruPmo; // Ensure you create this Mailable
use App\Mail\StatusPermohonanUpdated; // Ensure you create this Mailable
use App\Mail\MaklumanPelantikanPersonel; // Ensure you create this Mailable

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $query = SppPermohonan::with(['projek', 'latestStatus']);

        if ($request->has('status') && !empty($request->status)) {
            $status = $request->input('status');
            if (is_array($status)) {
                $query->whereIn('status', $status);
            }
            else {
                $query->where('status', $status);
            }
        }

        $permohonan = $query->orderBy('tarikh_mohon', 'desc')->get();
        return view('pmo.permohonan.index', compact('permohonan'));
    }
    public function create()    {
        // 1. Fetch all existing lists
        $data['kementerianList'] = SppKementerian::orderBy('nama_kem', 'asc')->get();
        $data['projects'] = SppProjek::where('Prj_Status', 1)->orderBy('Prj_Nama', 'asc')->get();
        $data['kategori_permohonan'] = SppKategoriPermohonan::orderBy('kategori_permohonan', 'asc')->get();
        $data['kaedah_pelaksanaan'] = SppKaedahPelaksanaan::orderBy('Kaedah_Plksnaan', 'asc')->get();
        $data['kategori_perkhidmatan'] = SppKategoriPerkhidmatan::orderBy('skop', 'asc')->get();

        // 2. Add the new Status and Impak lists
        $data['listStatus'] = SppStatusProjek::all();
        $data['listImpak'] = SppImpak::all();

        // 3. Return the correct view (pmo.permohonan.create) with the full $data array
        return view('pmo.permohonan.create', $data);    }

    public function store(Request $request)    {
        $validated = $request->validate([
            // New Fields for Status & Impact
            'status_projek' => 'required',
            'impak' => 'nullable|array',

            // Existing Fields
            'kementerian' => 'required|string',
            'agensi' => 'nullable|string',
            'prj' => 'required|string',
            'prjkbaru' => 'nullable|string|required_if:prj,LAIN-LAIN',
            'tajuk' => 'required|string',
            'catatan' => 'nullable|string',
            'maklumat' => 'required|string',
            'kategori' => 'required|string',
            'kaedahp' => 'nullable|string',
            'kaedahp_baru' => 'nullable|string|max:255|required_if:kaedahp,LAIN-LAIN',
            'bidang' => 'required|array',
            'name' => 'required|string|max:255',
            'jawatan' => 'required|string|max:255',
            'notel' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'bahagian' => 'required|string|max:255',
            'files.*' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240',
            'no_rujukan' => 'nullable|string|max:100',
            'tarikh_mohon' => 'required|date',
            'tarikh_surat' => 'nullable|date',
            'notify_pic' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $kementerianKod = $request->kementerian;
            $agensiKod = $request->agensi;
            $idKaedah = $request->kaedahp;

            // Fetch Ministry Name
            $kementerianNama = SppKementerian::where('kod_kem', $kementerianKod)->value('nama_kem');
            if (!$kementerianNama) {
                throw new \Exception("Kementerian ID tidak sah.");
            }

            // Fetch Agency Name
            $agensiNama = null;
            if ($agensiKod) {
                $agensiNama = SppAgensi::where('kod_agensi', $agensiKod)->value('nama_agensi');
            }

            // Handle "Lain-Lain" Project
            $idProjek = $request->prj;
            if ($idProjek === 'LAIN-LAIN') {
                $newProjek = SppProjek::create([
                    'Prj_Nama' => strtoupper($request->prjkbaru),
                    'Prj_TkhDaftar' => now(),
                    'NamaKem' => $kementerianNama,
                    'NamaAgensi' => $agensiNama,
                    'Prj_Status' => 1,
                ]);
                $idProjek = $newProjek->IDPrj;
            }


            // Handle "Lain-Lain" Implementation Method
            if ($idKaedah === 'LAIN-LAIN') {
                $newKaedah = SppKaedahPelaksanaan::create([
                    'Kaedah_Plksnaan' => strtoupper($request->kaedahp_baru),
                ]);
                $idKaedah = $newKaedah->ID_Kaedah;
            }

            // --- Create Permohonan Entry ---
            $permohonan = SppPermohonan::create([
                'user_id' => Auth::id(),
                'tajuk' => strtoupper($request->tajuk),
                'kategori' => $request->kategori,
                'bidang' => implode(',', $request->bidang),

                // NEW DATA SAVED HERE
                'status_projek' => $request->status_projek,
                'impak_projek' => implode(',', $request->impak),

                'name' => strtoupper($request->name),
                'email' => $request->email,
                'tel' => $request->notel,
                'kementerian' => $kementerianNama,
                'agensi' => $agensiNama,
                'jawatan' => strtoupper($request->jawatan),
                'bahagian' => strtoupper($request->bahagian),
                'catatan' => strtoupper($request->catatan ?? null),
                'maklumat' => strtoupper($request->maklumat),
                'tarikh_mohon' => $request->tarikh_mohon,
                'status' => 'BARU',
                'IDPrj' => $idProjek,
                'ID_Kaedah' => $idKaedah,
                'no_rujukan' => $request->no_rujukan,
                'tarikh_surat' => $request->tarikh_surat,
            ]);

            $permohonanId = $permohonan->id;

            // Handle File Uploads
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('permohonan_files', 'public');
                    SppFailMuatnaik::create([
                        'module' => 'permohonan_baru',
                        'module_id' => $permohonanId,
                        'original_name' => $file->getClientOriginalName(),
                        'encrypted_name' => basename($path),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            // Email Notification Logic
            if ($request->has('notify_pic')) {
                try {
                    $details = [
                        'pic_name' => strtoupper($request->name),
                        'tajuk' => strtoupper($request->tajuk),
                        'kementerian' => $kementerianNama,
                        'agensi' => $agensiNama,
                    ];
                    Mail::to($request->email)->send(new PermohonanBaruPmo($details));
                    Log::info('Permohonan Baru email sent to PIC: ' . $request->email);
                }
                catch (\Exception $e) {
                    Log::error('Failed to send Permohonan Baru email: ' . $e->getMessage());
                }
            }

            return redirect()->route('pmo.permohonan.index')->with('success', 'Permohonan berjaya dihantar.');

        }
        catch (\Exception $e) {
            DB::rollBack();
            Log::error('Ralat menyimpan permohonan: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghantar permohonan. ' . $e->getMessage())->withInput();
        }    }
    public function show(SppPermohonan $permohonan)
    {
        $permohonan->load([
            'projek',
            'kaedahPelaksanaan',
            'statusHistory' => fn($q) => $q->orderBy('id', 'desc'),
            'statusHistory.pmoProfile',
            'assignedPersonnel',
            'statusPermohonan',
            'files',
            'personnel',
            'kementerianInfo',
            'agensiInfo'
        ]);

        $allKategoriPermohonan = SppKategoriPermohonan::all();
        $allKategoriPerkhidmatan = SppKategoriPerkhidmatan::all();

        return view('pmo.permohonan.show', compact(
            'permohonan',
            'allKategoriPermohonan',
            'allKategoriPerkhidmatan'
        ));
    }


    public function update(Request $request, SppPermohonan $permohonan)
    {
        $validated = $request->validate([
            'status_terkini' => 'required|string',
            'catatan2' => 'nullable|string',
            'no_rujukan' => 'nullable|string|max:255',
            'tarikh_keputusan' => 'nullable|date',
            'tajuk_surat' => 'nullable|string|max:255',
            'kgg' => 'nullable|string',
            'catalogpmo' => 'nullable|array',
            'assigned_personnel' => 'nullable|json',
            'files_semakan.*' => 'nullable|file|max:10240',
            'files_keputusan.*' => 'nullable|file|max:10240',
            'chkbox' => 'nullable',
            'tarikh_mesyuarat' => 'nullable|date',
            'ulasan' => 'nullable|string',
            'files_mesyuarat.*' => 'nullable|file|max:10240',
            'notify_pic' => 'nullable', // Added for update notification

        ]);

        DB::beginTransaction();
        try {
            $statusData = [
                'id_permohonan' => $permohonan->id,
                'status' => $validated['status_terkini'],
                'user' => Auth::user()->name,
                'remark' => $validated['catatan2'] ?? null,
                'datetime' => now(),
                'no_ddms' => $validated['no_rujukan'] ?? '',
                'tarikh_keputusan' => $validated['tarikh_keputusan'] ?? null,
                'tajuk_surat' => $validated['tajuk_surat'] ?? '',
                'tarikh_mesyuarat' => $validated['tarikh_mesyuarat'] ?? null,
                'ulasan' => $validated['ulasan'] ?? null,
            ];

            // Handle Files Mesyuarat (Moved outside chkbox to ensure processing if provided)
            if ($request->hasFile('files_mesyuarat')) {
                $meetingPaths = [];
                foreach ($request->file('files_mesyuarat') as $file) {
                    $path = $file->store('pmo_files/mesyuarat', 'public');
                    $meetingPaths[] = ['name' => $file->getClientOriginalName(), 'path' => basename($path)];
                }
                $statusData['fail_mesy'] = json_encode($meetingPaths);
            }

            if ($request->hasFile('files_semakan')) {
                $paths = [];
                foreach ($request->file('files_semakan') as $file) {
                    $path = $file->store('pmo_files/semakan', 'public');
                    $paths[] = ['name' => $file->getClientOriginalName(), 'path' => basename($path)];
                }
                $statusData['file_name'] = json_encode($paths);
            }

            if ($request->hasFile('files_keputusan')) {
                $paths = [];
                foreach ($request->file('files_keputusan') as $file) {
                    $path = $file->store('pmo_files/keputusan', 'public');
                    $paths[] = ['name' => $file->getClientOriginalName(), 'path' => basename($path)];
                }
                $statusData['nama_fail2'] = json_encode($paths);
            }

            if ($validated['status_terkini'] === 'DISOKONG') {
                $statusData['kategori'] = $validated['kgg'] ?? null;
                $statusData['bidang'] = implode(',', $validated['catalogpmo'] ?? []);
            }

            SppStatusPermohonan::create($statusData);

            $permohonan->status = $validated['status_terkini'];
            $permohonan->save();

            // Handle Assigned Personnel with "Peranan" logic
            $assignedPersonnel = json_decode($request->input('assigned_personnel'), true);

            if (!empty($assignedPersonnel)) {
                $syncData = [];
                foreach ($assignedPersonnel as $skopId => $personnelData) {
                    if (!empty($personnelData)) {
                        foreach ($personnelData as $p) {
                            // $p now contains ['id' => x, 'peranan' => y] from Alpine.js
                            $syncData[$p['id']] = [
                                'skop_id' => $skopId,
                                'peranan' => $p['peranan'] ?? 'AHLI'
                            ];
                        }
                    }
                }
                $permohonan->assignedPersonnel()->sync($syncData);
            }
            else {
                $permohonan->assignedPersonnel()->detach();
            }

            DB::commit();

            // === EMAIL NOTIFICATION TO PIC AGENSI (LOGIK ASAL) ===
            if ($request->has('notify_pic')) {
                try {
                    $details = [
                        'pic_name' => $permohonan->name,
                        'tajuk' => $permohonan->tajuk,
                        'status_baru' => $validated['status_terkini'],
                        'ulasan' => $validated['catatan'] ?? 'Tiada ulasan tambahan.',
                    ];
                    Mail::to($permohonan->email)->send(new StatusPermohonanUpdated($details));
                    Log::info('Status Update email sent to PIC: ' . $permohonan->email);
                }
                catch (\Exception $e) {
                    Log::error('Failed to send Status Update email: ' . $e->getMessage());
                }
            }

            // === NEW: EMAIL NOTIFICATION TO SELECTED PERSONNEL ===
            if (!empty($assignedPersonnel)) {
                // Refresh assignedPersonnel to get full objects with Email/Skop info
                $personnelToNotify = $permohonan->assignedPersonnel;

                foreach ($personnelToNotify as $person) {
                    try {
                        // Get official email or generate one based on name
                        $emailAddress = $person->EmelPer
                            ? ($person->EmelPer . '@jdn.gov.my')
                            : (str_replace(' ', '', strtolower($person->NamaPer)) . '@jdn.gov.my');

                        $pDetails = [
                            'nama_personel' => $person->NamaPer,
                            'tajuk_projek' => $permohonan->projek->Prj_Nama,
                            'tajuk_mohon' => $permohonan->tajuk,
                            'peranan' => $person->pivot->peranan ?? 'AHLI',
                            'skop' => $person->skop_nama ?? 'Umum',
                        ];

                        Mail::to($emailAddress)->send(new MaklumanPelantikanPersonel($pDetails));
                        Log::info('Makluman Pelantikan email sent to: ' . $emailAddress);

                    }
                    catch (\Exception $e) {
                        Log::error('Failed to send Makluman Pelantikan email to ' . $person->NamaPer . ': ' . $e->getMessage());
                    }
                }
            }

            return redirect()->route('pmo.permohonan.show', $permohonan->id)
                ->with('success', 'Status permohonan telah berjaya dikemaskini.');

        }
        catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal kemaskini permohonan: " . $e->getMessage());
            return back()->with('error', 'Gagal mengemaskini permohonan. Sila cuba lagi.');
        }
    }

    public function fetchPersonnelByCategory($skopId)
    {
        $kategoriPerkhidmatan = SppKategoriPerkhidmatan::find($skopId);
        if (!$kategoriPerkhidmatan) {
            return response()->json([]);
        }

        $personnel = SppPersonel::where('id_catalog', $skopId)
            ->where('is_active', 1)
            ->get(['IDPersonel as id', 'NamaPer as name', 'JawatanPer as jawatan', 'EmelPer as email']);

        return response()->json($personnel);
    }

    public function fetchAssignedPersonnel(SppPermohonan $permohonan)
    {
        $bidangIds = array_filter(explode(',', $permohonan->bidang));
        if (empty($bidangIds)) {
            return response()->json([]);
        }

        $personnel = SppPersonel::whereIn('id_catalog', $bidangIds)
            ->where('is_active', 1)
            ->get(['IDPersonel as id', 'NamaPer as name', 'JawatanPer as jawatan', 'id_catalog']);

        return response()->json($personnel);
    }

    public function fetchAgencies(Request $request)
    {
        $kementerianId = $request->input('kementerian_id');
        if (!$kementerianId) {
            return response()->json([], 400);
        }

        $agencies = DB::table('spp_agensi')
            ->where('kod_kem', $kementerianId)
            ->select('kod_agensi', 'nama_agensi')
            ->orderBy('nama_agensi')
            ->get();

        return response()->json($agencies);
    }

    public function fetchProjects(Request $request)
    {
        $kementerianCode = $request->input('kementerian_code');
        $agencyCode = $request->input('agency_code');
        $isAgencyRelated = $request->boolean('is_agency_related');

        $query = SppProjek::query()->where('Prj_Status', 1);

        if ($isAgencyRelated) {
            if (empty($kementerianCode)) {
                return response()->json([]);
            }
            $kementerianNama = SppKementerian::where('kod_kem', $kementerianCode)->value('nama_kem');
            if (!$kementerianNama) {
                return response()->json([]);
            }
            $query->where('NamaKem', $kementerianNama);

            if (!empty($agencyCode)) {
                $agencyNama = SppAgensi::where('kod_agensi', $agencyCode)->value('nama_agensi');
                if ($agencyNama) {
                    $query->where('NamaAgensi', $agencyNama);
                }
            }
        }

        $projects = $query->orderBy('Prj_Nama')->get(['IDPrj', 'Prj_Nama']);

        if (!$projects->contains('IDPrj', 'LAIN-LAIN')) {
            $projects->push((object)['IDPrj' => 'LAIN-LAIN', 'Prj_Nama' => 'LAIN-LAIN']);
        }

        return response()->json($projects);
    }
}