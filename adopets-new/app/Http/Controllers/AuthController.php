<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Generate id_user otomatis misal: USR001
        $lastUser = User::orderBy('id_user', 'desc')->first();
        $newId = $lastUser ? 'USR' . str_pad(((int)substr($lastUser->id_user, 3)) + 1, 3, '0', STR_PAD_LEFT) : 'USR001';

        User::create([
            'id_user' => $newId,
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->name,
            'password' => Hash::make($request->password),
            'telp_number' => '-',
            'address' => '-',
            'fk_role' => 3,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Halaman home setelah login
    public function home()
    {
        return view('home');
    }
}
