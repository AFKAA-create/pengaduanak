<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= REGISTER =================
    public function register()
    {
        return view('auth.register');
    }

    public function registerPost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa'
        ]);

        return redirect()->route('login')
            ->with('success', 'Register berhasil, silakan login.');
    }

    // ================= LOGIN =================
    public function login()
    {
        // kalau sudah login, jangan balik ke login lagi
        if (session('login')) {
            if (session('role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        // ❗ CEK USER ADA ATAU TIDAK
        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan');
        }

        // ❗ CEK PASSWORD
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // ✅ SIMPAN SESSION
        session([
            'login' => true,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role
        ]);

        // ✅ REDIRECT SESUAI ROLE
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login sebagai Admin');
        }

        if ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard')
                ->with('success', 'Login sebagai Siswa');
        }

        return redirect()->route('login')
            ->with('error', 'Role tidak dikenali');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->flush();

        return redirect()->route('login')
            ->with('success', 'Logout berhasil');
    }
}