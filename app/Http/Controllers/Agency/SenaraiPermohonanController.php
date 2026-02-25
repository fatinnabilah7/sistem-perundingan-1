<?php
// FILE: app/Http/Controllers/Agency/SenaraiPermohonanController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SenaraiPermohonanController extends Controller
{
    /**
     * Display a listing of all applications.
     */
    public function index(): View
    {
        $user = Auth::guard('agensi')->user();

        $permohonan = DB::table('spp_permohonan')
            ->where(function ($query) use ($user) {
                $query->where('agensi', $user->agensi)
                      ->orWhere(function ($subQuery) use ($user) {
                          $subQuery->whereNull('agensi')
                                   ->where('kementerian', $user->kementerian);
                      });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('agency.permohonan.index', [
            'permohonan' => $permohonan
        ]);
    }

    /**
     * Display a listing of applications with 'BARU' status.
     */
    public function baru(): View
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = $this->getPermohonanByStatus($user, ['BARU']);
        return view('agency.permohonan.baru', ['permohonan' => $permohonan]);
    }

    /**
     * Display a listing of applications under review.
     */
    public function semakan(): View
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = $this->getPermohonanByStatus($user, ['DALAM SEMAKAN', 'PERBINCANGAN']);
        return view('agency.permohonan.semakan', ['permohonan' => $permohonan]);
    }

    /**
     * Display a listing of approved applications.
     */
    public function disokong(): View
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = $this->getPermohonanByStatus($user, ['DISOKONG']);
        return view('agency.permohonan.disokong', ['permohonan' => $permohonan]);
    }

    /**
     * Display a listing of rejected applications.
     */
    public function tidakDisokong(): View
    {
        $user = Auth::guard('agensi')->user();
        $permohonan = $this->getPermohonanByStatus($user, ['TIDAK DISOKONG']);
        return view('agency.permohonan.tidak-disokong', ['permohonan' => $permohonan]);
    }

    /**
     * Helper function to fetch applications by status for the current user.
     */
    private function getPermohonanByStatus($user, array $statuses)
    {
        return DB::table('spp_permohonan')
            ->whereIn('status', $statuses)
            ->where(function ($query) use ($user) {
                $query->where('agensi', $user->agensi)
                      ->orWhere(function ($subQuery) use ($user) {
                          $subQuery->whereNull('agensi')
                                   ->where('kementerian', $user->kementerian);
                      });
            })
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $permohonan = DB::table('spp_permohonan')->where('id', $id)->first();

        $project = DB::table('spp_projek')->where('IDPrj', $permohonan->IDPrj)->first();
        $permohonan->project_name = $project->Prj_Nama ?? null;

        $selected_kategori = DB::table('spp_kategori_permohonan')->where('id', $permohonan->kategori)->first();
        $selected_kaedah = DB::table('spp_kaedah_pelaksanaan')->where('ID_Kaedah', $permohonan->ID_Kaedah)->first();
        
        $selected_bidang_ids = explode(',', $permohonan->bidang);
        $selected_perkhidmatan = DB::table('spp_kategori_perkhidmatan')->whereIn('id', $selected_bidang_ids)->get();

        return view('permohonan.show', [
            'permohonan' => $permohonan,
            'selected_kategori' => $selected_kategori,
            'selected_kaedah' => $selected_kaedah,
            'selected_perkhidmatan' => $selected_perkhidmatan,
        ]);
    }
}
