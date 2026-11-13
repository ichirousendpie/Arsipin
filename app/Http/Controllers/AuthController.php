<?php

// Letakkan di: app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Services\SupabaseAuth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private SupabaseAuth $supabase)
    {
    }

    public function showLogin()
    {
        if (session('is_logged_in') === true) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function showRegister()
    {
        if (session('is_logged_in') === true) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function login(Request $request)
    {
        $email    = trim((string) $request->input('email'));
        $password = (string) $request->input('password');

        if ($email === '' || $password === '') {
            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->with('error', 'Email dan kata sandi wajib diisi.');
        }

        $result = $this->supabase->signIn($email, $password);

        if (! $result['ok']) {
            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->with('error', $result['error']);
        }

        $request->session()->regenerate();
        $this->supabase->remember($result['data']);

        return redirect()->route('home');
    }

    public function register(Request $request)
    {
        $name     = trim((string) $request->input('name'));
        $email    = trim((string) $request->input('email'));
        $password = (string) $request->input('password');
        $confirm  = (string) $request->input('password_confirmation');

        $back = fn (string $message) => redirect()->route('register')
            ->withInput($request->only('name', 'email'))
            ->with('error', $message);

        if ($name === '' || $email === '' || $password === '') {
            return $back('Semua kolom wajib diisi.');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $back('Format email tidak valid.');
        }
        if (mb_strlen($password) < 8) {
            return $back('Kata sandi minimal 8 karakter.');
        }
        if ($password !== $confirm) {
            return $back('Konfirmasi kata sandi tidak cocok.');
        }

        $result = $this->supabase->signUp($email, $password, $name);

        if (! $result['ok']) {
            return $back($result['error']);
        }

        // Kalau "Confirm email" dimatikan, Supabase langsung mengembalikan sesi
        if (! empty($result['data']['access_token'])) {
            $request->session()->regenerate();
            $this->supabase->remember($result['data']);

            return redirect()->route('home');
        }

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan cek email untuk konfirmasi, lalu masuk.');
    }

    public function logout(Request $request)
    {
        if ($token = session('sb_access_token')) {
            $this->supabase->signOut($token);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Setelah keluar, arahkan ke landing page
        return redirect()->route('landing');
    }
}