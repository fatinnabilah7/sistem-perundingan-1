<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppPmo;
use Illuminate\Http\Request;

class SenaraiPmoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $pmoUsers = SppPmo::orderBy('name', 'asc')->get();
        return view('pmo.senggara.senarai-pmo.index', compact('pmoUsers'));
    }

    /**
     * Toggle the active status of the specified resource.
     *
     * @param  \App\Models\SppPmo  $pmo
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(SppPmo $pmo)
    {
        $pmo->is_active = !$pmo->is_active;
        $pmo->save();

        return redirect()->route('pmo.senggara.senarai-pmo.index')->with('success', 'Status PMO berjaya dikemaskini.');
    }
}

