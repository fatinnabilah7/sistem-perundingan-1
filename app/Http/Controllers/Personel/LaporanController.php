<?php

namespace App\Http\Controllers\Personel;

use App\Http\Controllers\Controller;
use App\Models\SppProjekAktiviti;
use App\Models\SppProjek;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::guard('personel')->user();

        // Get activities grouped by project for this user
        $activitySummary = SppProjekAktiviti::where('id_personel', $user->IDPersonel)
            ->with('projek')
            ->selectRaw('id_projek, COUNT(*) as total_logs, MAX(tarikh_kemaskini) as last_update')
            ->groupBy('id_projek')
            ->get();

        return view('personel.laporan.index', compact('activitySummary'));
    }
}