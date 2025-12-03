<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        try {
            if (Auth::attempt($credentials, $request->remember)) {
                $request->session()->regenerate();
                
                return $this->redirectToDashboard()
                    ->with('success', 'Login berhasil! Selamat datang.');
            }

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput($request->except('password'));

        } catch (\Exception $e) {
            // Handle error hashing password
            if (str_contains($e->getMessage(), 'Bcrypt algorithm')) {
                return back()->withErrors([
                    'email' => 'Terjadi masalah dengan sistem. Silakan reset password atau hubungi administrator.',
                ]);
            }
            
            throw $e;
        }
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'class' => 'nullable|string|max:50',
            'nis' => 'nullable|string|max:20'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Pastikan menggunakan Hash::make
            'role' => 'user',
            'class' => $request->class,
            'nis' => $request->nis,
            'status' => 'active'
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')
            ->with('success', 'Logout berhasil!');
    }

    private function redirectToDashboard()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('home');
        }

        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.']);
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('user.dashboard');
    }
}