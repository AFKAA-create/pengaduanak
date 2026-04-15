<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && $user->password == $request->password) {
            session([
                'user_id' => $user->id,
                'role' => $user->role
            ]);

            if ($user->role == 'siswa') {
                return redirect()->route('siswa.pengaduan.index');
            }

            return redirect('/');
        }

        return back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}