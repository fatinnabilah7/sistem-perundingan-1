<?php
// FILE: app/Http/Controllers/Agency/KatalogController.php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $katalogItems = DB::table('spp_kategori_perkhidmatan')->get();

        return view('agency.katalog.index', [
            'katalogItems' => $katalogItems
        ]);
    }

    /**
     * Display a listing of the Kategori Permohonan.
     */
    public function kategoriPermohonan(): View
    {
        $kategoriPermohonanItems = DB::table('spp_kategori_permohonan')->get();

        return view('agency.katalog.kategori-permohonan', [
            'kategoriPermohonanItems' => $kategoriPermohonanItems
        ]);
    }
}
