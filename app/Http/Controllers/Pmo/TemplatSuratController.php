<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppTemplatSurat;
use Illuminate\Http\Request;

class TemplatSuratController extends Controller
{
    /**
     * Menampilkan daftar templat surat.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $templates = SppTemplatSurat::orderBy('templat_nama_surat', 'asc')->get();
        return view('pmo.senggara.templat-surat.index', compact('templates'));
    }
}
