<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function loginPage(){
        return view('pages.login.index');
    }


    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard')->with('initialSuccess','logged in successfully.');
        }
        return back()->with('Loginerror', 'Invalid email or password.')->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login')->with('message', 'You have been logged out successfully.');
    }



    public function forgetPasswordPage(){
        return view('pages.auth.forgetpassword');
    }
}
