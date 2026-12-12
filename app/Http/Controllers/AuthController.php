<?php

namespace App\Http\Controllers;

use App\Mail\RegisterOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Throwable;

class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 10;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('landing');
        }

        return view('auth.index', [
            'brand' => config('hosting.brand'),
            'initialMode' => 'login',
            'planSlug' => $request->query('plan'),
        ]);
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('landing');
        }

        return view('auth.index', [
            'brand' => config('hosting.brand'),
            'initialMode' => 'register',
            'planSlug' => $request->query('plan'),
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = strtolower(trim($credentials['email']));
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Email atau kata sandi tidak sesuai.',
                'errors' => [
                    'email' => ['Email atau kata sandi tidak sesuai.'],
                ],
            ], 422);
        }

        if (! $user->is_active) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Akun Anda sedang dinonaktifkan oleh admin. Silakan hubungi tim Hostara.',
                'errors' => [
                    'email' => ['Akun ini sedang dinonaktifkan.'],
                ],
            ], 403);
        }

        if ($user->email_verified_at === null) {
            $existingOtp = EmailOtp::where('user_id', $user->id)->latest('id')->first();
            $cooldownRemaining = $this->getCooldownRemaining($existingOtp);

            if (! $existingOtp || $existingOtp->expires_at->isPast() || $cooldownRemaining === 0) {
                try {
                    $this->issueAndSendOtp($user);
                    $cooldownRemaining = self::OTP_RESEND_COOLDOWN_SECONDS;
                } catch (Throwable $e) {
                    report($e);

                    return response()->json([
                        'authenticated' => false,
                        'message' => 'Gagal mengirim kode OTP ke email Anda. Periksa konfigurasi SMTP.',
                    ], 500);
                }
            }

            return response()->json([
                'authenticated' => false,
                'requires_otp' => true,
                'email' => $user->email,
                'resend_cooldown' => $cooldownRemaining,
                'message' => 'Email Anda belum diverifikasi. Masukkan kode OTP 6 digit yang dikirim ke email Anda.',
            ], 403);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->isAdmin(),
            ],
            'redirect_url' => $user->isAdmin()
                ? route('admin.dashboard')
                : route('customer.dashboard'),
            'csrf_token' => csrf_token(),
            'message' => 'Berhasil masuk ke akun Anda.',
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = strtolower(trim($validated['email']));
        $existingUser = User::where('email', $email)->first();

        if ($existingUser && $existingUser->email_verified_at !== null) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Email ini sudah terdaftar dan terverifikasi. Silakan login.',
                'errors' => [
                    'email' => ['Email ini sudah terdaftar dan terverifikasi. Silakan login.'],
                ],
            ], 422);
        }

        if ($existingUser) {
            $existingOtp = EmailOtp::where('user_id', $existingUser->id)->latest('id')->first();
            $cooldown = $this->getCooldownRemaining($existingOtp);
            if ($cooldown > 0) {
                return response()->json([
                    'authenticated' => false,
                    'requires_otp' => true,
                    'email' => $existingUser->email,
                    'resend_cooldown' => $cooldown,
                    'message' => "Kode OTP sudah dikirim sebelumnya. Tunggu {$cooldown} detik untuk mengirim ulang atau masukkan kode yang sudah diterima.",
                ], 200);
            }

            $existingUser->update([
                'name' => trim($validated['name']),
                'password' => $validated['password'],
            ]);
            $user = $existingUser;
        } else {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => $email,
                'password' => $validated['password'],
            ]);
        }

        try {
            $this->issueAndSendOtp($user);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'authenticated' => false,
                'message' => 'Akun belum dapat mengirim email OTP. Periksa konfigurasi layanan email (SMTP) pada server.',
            ], 500);
        }

        return response()->json([
            'authenticated' => false,
            'requires_otp' => true,
            'email' => $user->email,
            'resend_cooldown' => self::OTP_RESEND_COOLDOWN_SECONDS,
            'message' => "Kode OTP 6 digit telah dikirim ke {$user->email}. Berlaku 10 menit.",
        ], 201);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'otp' => ['required', 'digits:6'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Akun tidak ditemukan. Silakan daftar ulang.',
                'errors' => ['otp' => ['Akun tidak ditemukan.']],
            ], 422);
        }

        if ($user->email_verified_at !== null) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Email sudah terverifikasi sebelumnya. Silakan login.',
            ], 422);
        }

        $record = EmailOtp::where('user_id', $user->id)->latest('id')->first();

        if (! $record || $record->expires_at->isPast()) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.',
                'errors' => ['otp' => ['Kode OTP sudah kedaluwarsa.']],
            ], 422);
        }

        if ($record->attempts >= self::OTP_MAX_ATTEMPTS) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Batas percobaan salah tercapai. Silakan kirim ulang kode OTP baru.',
                'errors' => ['otp' => ['Terlalu banyak percobaan salah. Kirim ulang OTP baru.']],
            ], 429);
        }

        if (! Hash::check($validated['otp'], $record->code_hash)) {
            $record->increment('attempts');
            $remaining = max(0, self::OTP_MAX_ATTEMPTS - $record->attempts);

            return response()->json([
                'authenticated' => false,
                'message' => "Kode OTP tidak sesuai. Sisa percobaan: {$remaining}.",
                'errors' => ['otp' => ["Kode OTP salah. Sisa percobaan: {$remaining}."]],
            ], 422);
        }

        $user->forceFill(['email_verified_at' => now()])->save();
        EmailOtp::where('user_id', $user->id)->delete();

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'csrf_token' => csrf_token(),
            'message' => 'Email berhasil diverifikasi dan Anda sudah masuk.',
        ]);
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Alamat email belum terdaftar.',
            ], 422);
        }

        if ($user->email_verified_at !== null) {
            return response()->json([
                'message' => 'Email ini sudah terverifikasi. Silakan login.',
            ], 422);
        }

        $existingOtp = EmailOtp::where('user_id', $user->id)->latest('id')->first();
        $cooldown = $this->getCooldownRemaining($existingOtp);

        if ($cooldown > 0) {
            return response()->json([
                'requires_otp' => true,
                'resend_cooldown' => $cooldown,
                'message' => "Mohon tunggu {$cooldown} detik sebelum meminta kode OTP baru.",
            ], 429);
        }

        try {
            $this->issueAndSendOtp($user);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal mengirim ulang kode OTP. Periksa konfigurasi SMTP.',
            ], 500);
        }

        return response()->json([
            'requires_otp' => true,
            'email' => $user->email,
            'resend_cooldown' => self::OTP_RESEND_COOLDOWN_SECONDS,
            'message' => "Kode OTP baru telah dikirim ke {$user->email}.",
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'authenticated' => false,
            'csrf_token' => csrf_token(),
            'message' => 'Anda telah keluar dari akun.',
        ]);
    }

    private function issueAndSendOtp(User $user): void
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::where('user_id', $user->id)->delete();

        EmailOtp::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'code_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES),
            'last_sent_at' => now(),
        ]);

        Mail::to($user->email)->send(new RegisterOtpMail(
            userName: $user->name,
            otpCode: $otp,
            expiresMinutes: self::OTP_EXPIRES_MINUTES,
        ));
    }

    private function getCooldownRemaining(?EmailOtp $record): int
    {
        if (! $record || ! $record->last_sent_at) {
            return 0;
        }

        $elapsed = (int) $record->last_sent_at->diffInSeconds(now());

        return max(0, self::OTP_RESEND_COOLDOWN_SECONDS - $elapsed);
    }
}
