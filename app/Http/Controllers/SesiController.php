<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    //
    public function index(){
        return view('login');
    }

    function login(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ],
        [
            'email.required' => 'email wajib diisi',
            'password.required' => 'password wajib diisi'
        ]);

        $ceklogin = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if(Auth::attempt($ceklogin)){
            $request->session()->regenerate();

            $user = Auth::user();

            return redirect('/admin');
        } else{
            return redirect('/saya-admin')->withErrors('email dan password salah')->withInput();
        }
    }

    function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/saya-admin');
    }
}
