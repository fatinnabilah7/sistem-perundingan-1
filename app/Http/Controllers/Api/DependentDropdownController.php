<?php
// FILE: app/Http/Controllers/Api/DependentDropdownController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DependentDropdownController extends Controller
{
    public function fetchAgencies(Request $request)
    {
        $kementerianId = $request->input('kod_kem');

        $agencies = DB::table('SPP_AGENSI')
            ->where('kod_kem', $kementerianId)
            ->orderBy('nama_agensi')
            ->get(['kod_agensi','nama_agensi']);

        return response()->json($agencies);
    }
}

