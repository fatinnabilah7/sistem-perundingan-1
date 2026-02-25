<?php

namespace App\Http\Controllers\Pmo;

use App\Http\Controllers\Controller;
use App\Models\SppPengguna;
use Illuminate\Http\Request;

class SenaraiPenggunaController extends Controller
{
    /**
     * Display a listing of all registered users.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $senaraiPengguna = SppPengguna::orderBy('nama_penuh', 'asc')->get();
        return view('pmo.senggara.senarai-pengguna.index', compact('senaraiPengguna'));
    }

    /**
     * Toggle the active status of a user.
     *
     * @param  \App\Models\SppPengguna  $pengguna
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(SppPengguna $pengguna)
    {
        $pengguna->is_active = !$pengguna->is_active;
        $pengguna->save();

        $status = $pengguna->is_active ? 'diaktifkan' : 'dinyahaktifkan';
        return redirect()->route('pmo.senggara.senarai-pengguna.index')->with('success', "Status pengguna berjaya {$status}.");
    }
}
