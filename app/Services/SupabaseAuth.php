<?php

// Letakkan di: app/Services/SupabaseAuth.php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SupabaseAuth
{
    /**
     * Daftarkan akun baru ke Supabase Auth.
     * Nama lengkap disimpan di user_metadata, lalu trigger database
     * otomatis membuat baris di tabel profiles.
     */
    public function signUp(string $email, string $password, string $fullName): array
    {
        return $this->post('/auth/v1/signup', [
            'email'    => $email,
            'password' => $password,
            'data'     => ['full_name' => $fullName],
        ]);
    }

    /** Masuk dengan email dan kata sandi. */
    public function signIn(string $email, string $password): array
    {
        return $this->post('/auth/v1/token?grant_type=password', [
            'email'    => $email,
            'password' => $password,
        ]);
    }

    /** Perpanjang sesi memakai refresh token. */
    public function refresh(string $refreshToken): array
    {
        return $this->post('/auth/v1/token?grant_type=refresh_token', [
            'refresh_token' => $refreshToken,
        ]);
    }

    /** Keluar di sisi Supabase (kegagalan diabaikan, sesi lokal tetap dihapus). */
    public function signOut(string $accessToken): void
    {
        $this->post('/auth/v1/logout', [], $accessToken);
    }

    /** Simpan hasil login/refresh ke session Laravel. */
    public function remember(array $data): void
    {
        $user = $data['user'] ?? [];

        session([
            'is_logged_in'     => true,
            'sb_access_token'  => $data['access_token'] ?? session('sb_access_token'),
            'sb_refresh_token' => $data['refresh_token'] ?? session('sb_refresh_token'),
            'sb_expires_at'    => time() + (int) ($data['expires_in'] ?? 3600),
            'sb_user_id'       => $user['id'] ?? session('sb_user_id'),
            // Dua key di bawah dipertahankan karena dipakai view bawaan template
            'admin_email'      => $user['email'] ?? session('admin_email'),
            'admin_nama'       => $user['user_metadata']['full_name'] ?? ($user['email'] ?? session('admin_nama')),
        ]);
    }

    /** Kirim request POST ke Supabase dan kembalikan ['ok' => bool, 'data'|'error' => ...]. */
    private function post(string $path, array $payload = [], ?string $accessToken = null): array
    {
        if (config('supabase.url') === '' || config('supabase.anon_key') === '') {
            return ['ok' => false, 'error' => 'Konfigurasi Supabase belum diisi di file .env.'];
        }

        try {
            $request = Http::baseUrl(config('supabase.url'))
                ->withHeaders(['apikey' => config('supabase.anon_key')])
                ->acceptJson()
                ->asJson()
                ->timeout(15);

            if ($accessToken) {
                $request = $request->withToken($accessToken);
            }

            $response = $request->post($path, $payload);
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.'];
        }

        if ($response->successful()) {
            return ['ok' => true, 'data' => $response->json() ?? []];
        }

        return ['ok' => false, 'error' => $this->translateError($response->json() ?? [])];
    }

    /** Ubah pesan error Supabase menjadi pesan Bahasa Indonesia. */
    private function translateError(array $body): string
    {
        $code    = (string) ($body['error_code'] ?? $body['code'] ?? '');
        $message = (string) ($body['msg'] ?? $body['error_description'] ?? $body['message'] ?? '');

        return match ($code) {
            'invalid_credentials'                              => 'Email atau kata sandi salah.',
            'user_already_exists', 'email_exists'              => 'Email ini sudah terdaftar. Silakan masuk.',
            'weak_password'                                    => 'Kata sandi terlalu lemah. Gunakan minimal 8 karakter.',
            'email_not_confirmed'                              => 'Email belum dikonfirmasi.',
            'over_request_rate_limit',
            'over_email_send_rate_limit'                       => 'Terlalu banyak percobaan. Coba lagi beberapa saat lagi.',
            'validation_failed'                                => 'Format email atau kata sandi tidak valid.',
            default => $message !== '' ? $message : 'Terjadi kesalahan. Silakan coba lagi.',
        };
    }
}
