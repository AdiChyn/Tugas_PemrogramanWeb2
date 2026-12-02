<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function doLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Ubah dari 'users' menjadi 'pengguna'
        $user = DB::table('pengguna')
            ->where('username', $request->username)
            ->where('password', md5($request->password))
            ->first();

        if ($user) {
            Session::put('user_id', $user->id);
            Session::put('username', $user->username);
            Session::put('nama_lengkap', $user->nama_lengkap);
            Session::put('role', $user->role);
            return redirect('/dashboard');
        }

        return redirect('/')->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}