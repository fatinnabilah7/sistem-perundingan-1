<?php

namespace App\Http\Controllers;

use App\Models\Kementerian;
use App\Models\Agensi;
use Illuminate\Http\Request;

class AgensiController extends Controller
{
    public function getKementerian()
    {
        return response()->json(
            Kementerian::select('kod_kem', 'nama_kem')
                ->where('is_active', 1)
                ->orderBy('nama_kem')
                ->get()
        );
    }

    public function getAgensi(Request $request)
    {
        return response()->json(
            Agensi::select('kod_agensi', 'nama_agensi')
                ->where('kod_kem', $request->kementerian_id)
                ->where('is_active', 1)
                ->orderBy('nama_agensi')
                ->get()
        );
    }
}