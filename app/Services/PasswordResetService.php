<?php

namespace App\Services;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PasswordResetService
{
    /**
     * Kirim kode OTP 6-digit & tautan reset password ke email pengguna
     */
    public function sendResetToken(string $email): array
    {
        $email = strtolower(trim($email));

        $user = User::where('email', $email)->first();
        if (!$user) {
            return [
                'success' => false,
                'message' => "Alamat email '{$email}' tidak terdaftar di sistem kami.",
            ];
        }

        // Generate 6-digit verification code / token
        $token = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $expireMinutes = (int) env('RESET_PASSWORD_EXPIRE_MINUTES', 60);

        // Simpan token ke tabel password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // Buat URL Reset Password untuk Browser Web
        $customBaseUrl = env('RESET_PASSWORD_URL');
        if (empty($customBaseUrl)) {
            $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($email));
        } else {
            $resetUrl = rtrim($customBaseUrl, '/') . '/' . $token . '?email=' . urlencode($email);
        }

        $emailSent = false;
        $mailError = null;

        // Coba kirimkan email menggunakan konfigurasi mail di .env
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $token, $resetUrl, $expireMinutes));
            $emailSent = true;
        } catch (\Throwable $e) {
            $mailError = $e->getMessage();
            Log::warning("Gagal mengirim email reset password via mail transport: {$mailError}", [
                'email' => $email,
                'token' => $token,
            ]);
        }

        // Jika logging fallback diaktifkan atau driver adalah log / mail gagal
        if (env('RESET_PASSWORD_LOG_FALLBACK', true) || !$emailSent || config('mail.default') === 'log') {
            Log::info("🔐 [RESET PASSWORD] Email: {$email} | Kode 6-Digit: {$token} | URL: {$resetUrl}");
        }

        $message = "Kode verifikasi 6-digit dan tautan reset kata sandi telah dikirim ke {$email}. Silakan periksa kotak masuk atau folder spam email Anda.";

        // Jika email gagal dikirim karena SMTP lokal belum tersetting
        if (!$emailSent && config('mail.default') !== 'log') {
            if (config('app.debug')) {
                $message .= " (Catatan Debug: Pengiriman SMTP gagal: {$mailError}. Kode verifikasi Anda adalah: {$token})";
            }
        }

        return [
            'success' => true,
            'message' => $message,
            'email' => $email,
            'token_debug' => config('app.debug') ? $token : null,
            'reset_url' => config('app.debug') ? $resetUrl : null,
            'email_sent' => $emailSent,
        ];
    }

    /**
     * Verifikasi kode token dan ubah kata sandi pengguna
     */
    public function resetPassword(string $email, string $token, string $password): array
    {
        $email = strtolower(trim($email));
        $token = trim($token);

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record) {
            return [
                'success' => false,
                'message' => 'Permintaan reset kata sandi tidak ditemukan atau sudah digunakan. Silakan ajukan permintaan baru.',
            ];
        }

        // Cek masa berlaku token
        $expireMinutes = (int) env('RESET_PASSWORD_EXPIRE_MINUTES', 60);
        $createdAt = Carbon::parse($record->created_at);

        if ($createdAt->addMinutes($expireMinutes)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return [
                'success' => false,
                'message' => 'Kode atau tautan reset kata sandi telah kedaluwarsa. Silakan minta kode baru.',
            ];
        }

        // Cek kecocokan token (Hash::check atau plain check)
        $isValidToken = Hash::check($token, $record->token) || $token === $record->token;

        if (!$isValidToken) {
            return [
                'success' => false,
                'message' => 'Kode verifikasi 6-digit atau token yang Anda masukkan tidak valid.',
            ];
        }

        // Cari user
        $user = User::where('email', $email)->first();
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Pengguna tidak ditemukan dalam sistem.',
            ];
        }

        // Update password baru
        $user->update([
            'password' => Hash::make($password),
        ]);

        // Hapus token setelah berhasil digunakan
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        Log::info("✅ [RESET PASSWORD SUKSES] Pengguna '{$email}' telah berhasil mengubah kata sandi.");

        return [
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.',
        ];
    }
}
