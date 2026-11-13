<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureSupabaseLogin;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/login-process', [AuthController::class, 'login'])->name('login.process');
Route::post('/register-process', [AuthController::class, 'register'])->name('register.process');

// GET dipertahankan sementara karena view bawaan template memakai link biasa untuk logout
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman sementara untuk mengetes login. Nanti diganti dashboard Arsipin.
Route::get('/home', function () {
    $nama   = e(session('admin_nama'));
    $email  = e(session('admin_email'));
    $logout = route('logout');

    return response(
        '<body style="font-family:sans-serif;background:#0b1020;color:#e5e7eb;padding:40px">'
        . '<h2>Login berhasil ✅</h2>'
        . "<p>Halo, {$nama} ({$email})</p>"
        . "<a style=\"color:#60a5fa\" href=\"{$logout}\">Keluar</a>"
        . '</body>'
    );
})->middleware(EnsureSupabaseLogin::class)->name('home');