<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SppProjek;

class GeneralController extends Controller
{
    /**
     * Fetches projects based on Kementian and Agensi codes.
     */
    public function fetchProjects(Request $request)
    {
        $kementerianCode = $request->input('kementerian_code');
        $agencyCode = $request->input('agency_code');

        if (empty($kementerianCode)) {
            return response()->json([]);
        }

        $query = SppProjek::query()->where('Prj_Status', 1)
            ->where('NamaKem', $kementerianCode); // Always filter by Kementerian

        // 1. Jika Agensi dipilih, tapis berdasarkan Agensi dan Kementerian
        if (!empty($agencyCode)) {
            $query->where('NamaAgensi', $agencyCode);
        } 
        
        // 2. Jika Agensi BLANK, ia akan menyenaraikan SEMUA projek di bawah Kementerian tersebut 
        //    (termasuk yang tidak mempunyai Agensi, jika ada).
        //    *Note: The initial filter $query->where('NamaKem', $kementerianCode) handles this.*

        $projects = $query->orderBy('Prj_Nama')->get(['IDPrj', 'Prj_Nama']);

        return response()->json($projects);
    }
}