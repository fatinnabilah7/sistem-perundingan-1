<?php

namespace App\Http\Controllers\Personel;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

public function index()
{
    $user = auth()->guard('personel')->user();

    // This calls the manual join logic defined above
    $projects = $user->projects()->get(); 
    $totalProjects = $projects->count();

    return view('personel.dashboard', compact('projects', 'totalProjects'));
}
}