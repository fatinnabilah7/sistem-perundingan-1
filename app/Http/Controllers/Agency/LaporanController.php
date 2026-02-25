<?php
// FILE: app/Http/Controllers/Agency/LaporanController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = Auth::guard('agensi')->user();

        // Start building the query
        $query = DB::table('spp_permohonan')
            ->where(function ($q) use ($user) {
                $q->where('agensi', $user->agensi)
                  ->orWhere(function ($q2) use ($user) {
                      $q2->whereNull('agensi')
                         ->where('kementerian', $user->kementerian);
                  });
            });

        // Apply date filter if both dates are provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tarikh_mohon', [$request->start_date, $request->end_date]);
        }

        // Apply status filter
        if ($request->filled('Status') && $request->Status !== 'SEMUA') {
            if ($request->Status === 'DALAM SEMAKAN') {
                $query->whereIn('status', ['DALAM SEMAKAN', 'PERBINCANGAN']);
            } else {
                $query->where('status', $request->Status);
            }
        }

        // Get the results
        $permohonan = $query->orderBy('id', 'desc')->get();

        return view('agency.laporan.index', [
            'permohonan' => $permohonan
        ]);
    }
}
