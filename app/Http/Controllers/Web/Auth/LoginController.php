<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.pages.login');
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $auth = Auth::attempt($validated);

        if($auth) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.index'));
        }

        return back()->with(['error' => "Vos informations sont incorrectes"]);
    }
}
