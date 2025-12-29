<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Coba login dengan username
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Redirect berdasarkan role
            $user = Auth::user();
            switch ($user->role) {
                case 'user':
                    return redirect()->intended(route('home'))->with('success', 'Selamat datang, ' . $user->name . '! Anda login sebagai User.');
                case 'operator':
                    return redirect()->intended(route('home'))->with('success', 'Selamat datang, ' . $user->name . '! Anda login sebagai Operator.');
                case 'dokter':
                    return redirect()->intended(route('home'))->with('success', 'Selamat datang, ' . $user->name . '! Anda login sebagai Dokter.');
                default:
                    return redirect()->intended(route('home'));
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(6)->letters()->numbers(), 'confirmed'],
        ]);

        User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user', // Default role untuk register adalah user
        ]);

        // Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Register berhasil! Akun Anda telah dibuat dengan role User. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing')->with('success', 'Anda telah logout berhasil.');
    }

    // Method tambahan untuk membuat akun operator dan dokter (bisa digunakan di seeder atau command)
    public function createOperator($name, $username, $email, $password)
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'operator',
        ]);
    }

    public function createDokter($name, $username, $email, $password)
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'dokter',
        ]);
    }
}