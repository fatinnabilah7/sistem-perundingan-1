<?php
namespace App\Http\Controllers\Personel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
  
 public function showLoginForm()
{
    // Make sure this points to the file we created in Step 1
    return view('personel.auth.personel-login'); 
}

public function login(Request $request)
{
  
    $request->validate([
        'EmelPer' => 'required', 
        'password' => 'required',
    ]);


    if (Auth::guard('personel')->attempt(['EmelPer' => $request->EmelPer, 'password' => $request->password], $request->filled('remember'))) {
        
 
        return redirect()->route('personel.dashboard');
    }


    return back()->withErrors([
        'EmelPer' => 'Maklumat log masuk tidak sah.',
    ])->withInput($request->only('EmelPer'));
}

    public function logout(Request $request)
    {
        Auth::guard('personel')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/personel/login');
    }
}