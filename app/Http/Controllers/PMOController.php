<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PMOController extends Controller
{
     public function dashboard()
    {
        return view('pmo.dashboard');
    }
}

