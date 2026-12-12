@extends('layouts.app')

@section('title', ($initialMode === 'register' ? 'Daftar Akun' : 'Masuk') . ' - ' . $brand['name'])

@section('content')
    @php
        $authConfig = [
            'mode' => $initialMode,
            'planSlug' => $planSlug,
            'redirectUrl' => $planSlug
                ? route('landing', ['plan' => $planSlug]) . '#pesan'
                : route('customer.dashboard'),
        ];
    @endphp

    <main
        id="main-content"
        x-data='hostaraAuthPage(@json($authConfig))'
        class="min-h-screen w-full bg-white"
    >
        <div class="grid min-h-screen w-full grid-cols-1 lg:grid-cols-12">
            <div class="hero-interactive-stage hidden flex-col justify-between overflow-hidden bg-[#F3EFFF]/65 p-6 sm:p-8 lg:col-span-6 lg:flex lg:p-12">
                <div>
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 text-[#101828]" aria-label="Kembali ke beranda {{ $brand['name'] }}">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <rect width="32" height="32" rx="8" fill="#7047EB"/>
                            <rect x="7" y="8" width="18" height="6" rx="2" fill="#FFFFFF"/>
                            <rect x="7" y="18" width="18" height="6" rx="2" fill="#FFFFFF" fill-opacity="0.85"/>
                            <circle cx="10.5" cy="11" r="1.2" fill="#7047EB"/>
                            <circle cx="10.5" cy="21" r="1.2" fill="#7047EB"/>
                        </svg>
                        <span class="text-xl font-extrabold tracking-tight">{{ $brand['name'] }}</span>
                    </a>
                </div>

                <div class="relative my-auto hidden items-center justify-center py-6 lg:flex">
                    <div
                        aria-hidden="true"
                        class="hero-glow-layer pointer-events-none absolute inset-2 rounded-full bg-[#7047EB]/25 blur-3xl"
                    ></div>
                    <div class="hero-artwork-enter relative z-10 flex w-full justify-center">
                        <img
                            src="{{ asset('images/login.png') }}"
                            width="1200"
                            height="900"
                            fetchpriority="high"
                            alt="Pengguna Hostara mengelola layanan web di meja kerja"
                            class="hero-photo-layer block h-auto w-full max-w-[660px] object-contain lg:w-[106%] lg:max-w-none"
                        >
                    </div>
                </div>

                <p class="mt-4 hidden text-sm text-[#475467] lg:block">
                    Shared hosting dengan penyimpanan NVMe, SSL, dan pengelolaan terpusat.
                </p>
            </div>

            <div class="flex flex-col justify-center bg-white p-6 sm:p-12 lg:col-span-6 lg:px-16 lg:py-12">
                <div class="mx-auto w-full max-w-[440px]">
                <div>
                    <h1
                        class="text-2xl font-extrabold tracking-tight text-[#101828] sm:text-[28px] sm:leading-[36px]"
                        x-text="mode === 'otp'
                            ? 'Verifikasi Email Anda'
                            : (mode === 'register' ? 'Daftar Akun ' + '{{ $brand['name'] }}' : 'Selamat Datang di ' + '{{ $brand['name'] }}')"
                    ></h1>
                    <p
                        class="mt-1.5 text-sm leading-[22px] text-[#475467]"
                        x-text="mode === 'otp'
                            ? 'Masukkan kode 6 digit yang dikirim ke email Anda.'
                            : (mode === 'register' ? 'Buat akun untuk mulai memesan paket hosting.' : 'Masuk ke akun Anda untuk melanjutkan pemesanan.')"
                    ></p>
                </div>

                @if (! empty($planSlug))
                    <div class="mt-4 rounded-[10px] border border-[#E4E7EC] bg-[#F3EFFF]/65 px-3.5 py-2.5 text-xs font-medium text-[#475467]">
                        Anda akan melanjutkan pemesanan paket <strong class="capitalize text-[#101828]">{{ $planSlug }}</strong> setelah masuk.
                    </div>
                @endif

                <div aria-live="polite" class="mt-4">
                    <template x-if="authStatus === 'info' && authMessage">
                        <div class="flex items-start gap-2.5 rounded-[10px] border border-[#E4E7EC] bg-[#F3EFFF]/70 p-3 text-sm text-[#101828]">
                            <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#4F46E5]"></i>
                            <span x-text="authMessage"></span>
                        </div>
                    </template>

                    <template x-if="authStatus === 'error' && authMessage">
                        <div role="alert" class="flex items-start gap-2.5 rounded-[10px] border border-[#FECDCA] bg-[#FEF3F2] p-3 text-sm text-[#B42318]">
                            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <span x-text="authMessage"></span>
                        </div>
                    </template>
                </div>

                <form x-show="mode === 'login'" @submit.prevent="submitLogin()" class="mt-6 space-y-4" novalidate>
                    <div>
                        <label for="page-login-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Email
                        </label>
                        <input
                            id="page-login-email"
                            type="email"
                            x-model="loginForm.email"
                            placeholder="email@domainanda.com"
                            autocomplete="email"
                            :aria-invalid="Boolean(authErrors.email).toString()"
                            aria-describedby="page-login-email-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="authErrors.email ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="page-login-email-error" x-show="authErrors.email" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.email"></p>
                    </div>

                    <div>
                        <label for="page-login-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="page-login-password"
                                :type="showLoginPassword ? 'text' : 'password'"
                                x-model="loginForm.password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                :aria-invalid="Boolean(authErrors.password).toString()"
                                aria-describedby="page-login-password-error"
                                class="min-h-[48px] w-full rounded-[10px] border bg-white py-2 pr-12 pl-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                                :class="authErrors.password ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                            >
                            <button
                                type="button"
                                @click="showLoginPassword = !showLoginPassword"
                                :aria-label="showLoginPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#475467] hover:text-[#101828]"
                            >
                                <span x-show="!showLoginPassword"><i data-lucide="eye" class="h-4 w-4"></i></span>
                                <span x-show="showLoginPassword" x-cloak><i data-lucide="eye-off" class="h-4 w-4"></i></span>
                            </button>
                        </div>
                        <p id="page-login-password-error" x-show="authErrors.password" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password"></p>
                    </div>

                    <label for="page-login-remember" class="flex min-h-[44px] items-center gap-2.5">
                        <input id="page-login-remember" type="checkbox" x-model="loginForm.remember" class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                        <span class="text-sm text-[#475467]">Ingat saya</span>
                    </label>

                    <button type="submit" class="btn-primary w-full" :disabled="authStatus === 'loading'">
                        <span x-show="authStatus !== 'loading'">Masuk</span>
                        <span x-show="authStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                            <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                            <span>Memproses...</span>
                        </span>
                    </button>

                    <p class="pt-2 text-center text-sm text-[#475467]">
                        Belum punya akun?
                        <button type="button" @click="switchMode('register')" class="font-semibold text-[#7047EB] hover:underline">
                            Daftar sekarang
                        </button>
                    </p>
                </form>

                <form x-show="mode === 'register'" x-cloak @submit.prevent="submitRegister()" class="mt-6 space-y-4" novalidate>
                    <div>
                        <label for="page-register-name" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Nama Lengkap
                        </label>
                        <input
                            id="page-register-name"
                            type="text"
                            x-model="registerForm.name"
                            placeholder="Nama lengkap Anda"
                            autocomplete="name"
                            :aria-invalid="Boolean(authErrors.name).toString()"
                            aria-describedby="page-register-name-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="authErrors.name ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="page-register-name-error" x-show="authErrors.name" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.name"></p>
                    </div>

                    <div>
                        <label for="page-register-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Email
                        </label>
                        <input
                            id="page-register-email"
                            type="email"
                            x-model="registerForm.email"
                            placeholder="email@domainanda.com"
                            autocomplete="email"
                            :aria-invalid="Boolean(authErrors.email).toString()"
                            aria-describedby="page-register-email-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="authErrors.email ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="page-register-email-error" x-show="authErrors.email" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.email"></p>
                    </div>

                    <div>
                        <label for="page-register-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Kata Sandi (min. 8 karakter)
                        </label>
                        <div class="relative">
                            <input
                                id="page-register-password"
                                :type="showRegisterPassword ? 'text' : 'password'"
                                x-model="registerForm.password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                :aria-invalid="Boolean(authErrors.password).toString()"
                                aria-describedby="page-register-password-error"
                                class="min-h-[48px] w-full rounded-[10px] border bg-white py-2 pr-12 pl-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                                :class="authErrors.password ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                            >
                            <button
                                type="button"
                                @click="showRegisterPassword = !showRegisterPassword"
                                :aria-label="showRegisterPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#475467] hover:text-[#101828]"
                            >
                                <span x-show="!showRegisterPassword"><i data-lucide="eye" class="h-4 w-4"></i></span>
                                <span x-show="showRegisterPassword" x-cloak><i data-lucide="eye-off" class="h-4 w-4"></i></span>
                            </button>
                        </div>
                        <p id="page-register-password-error" x-show="authErrors.password" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password"></p>
                    </div>

                    <div>
                        <label for="page-register-password-confirmation" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Konfirmasi Kata Sandi
                        </label>
                        <input
                            id="page-register-password-confirmation"
                            :type="showRegisterPassword ? 'text' : 'password'"
                            x-model="registerForm.password_confirmation"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            :aria-invalid="Boolean(authErrors.password_confirmation).toString()"
                            aria-describedby="page-register-password-confirm-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="authErrors.password_confirmation ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="page-register-password-confirm-error" x-show="authErrors.password_confirmation" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password_confirmation"></p>
                    </div>

                    <button type="submit" class="btn-primary w-full" :disabled="authStatus === 'loading'">
                        <span x-show="authStatus !== 'loading'">Daftar</span>
                        <span x-show="authStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                            <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                            <span>Mengirim OTP...</span>
                        </span>
                    </button>

                    <p class="pt-2 text-center text-sm text-[#475467]">
                        Sudah punya akun?
                        <button type="button" @click="switchMode('login')" class="font-semibold text-[#7047EB] hover:underline">
                            Masuk di sini
                        </button>
                    </p>
                </form>

                <form x-show="mode === 'otp'" x-cloak @submit.prevent="submitVerifyOtp()" class="mt-6 space-y-4" novalidate>
                    <p class="text-sm leading-[22px] text-[#475467]">
                        Masukkan 6 digit kode verifikasi yang dikirim ke
                        <strong class="text-[#101828]" x-text="otpForm.email"></strong>.
                    </p>

                    <div>
                        <label for="page-otp-code" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Kode OTP (6 Digit)
                        </label>
                        <input
                            id="page-otp-code"
                            type="text"
                            inputmode="numeric"
                            maxlength="6"
                            x-model="otpForm.code"
                            placeholder="000000"
                            autocomplete="one-time-code"
                            :aria-invalid="Boolean(authErrors.otp).toString()"
                            aria-describedby="page-otp-error"
                            class="min-h-[52px] w-full rounded-[10px] border bg-white px-4 text-center text-2xl font-bold tracking-[0.4em] text-[#101828] placeholder:tracking-[0.25em] placeholder:text-[#98A2B3] focus:outline-none"
                            :class="authErrors.otp ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="page-otp-error" x-show="authErrors.otp" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.otp"></p>
                    </div>

                    <button type="submit" class="btn-primary w-full" :disabled="authStatus === 'loading'">
                        <span x-show="authStatus !== 'loading'">Verifikasi & Masuk</span>
                        <span x-show="authStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                            <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                            <span>Memverifikasi...</span>
                        </span>
                    </button>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-sm">
                        <button
                            type="button"
                            @click="resendOtp()"
                            :disabled="otpCooldown > 0 || authStatus === 'loading'"
                            class="min-h-[44px] font-semibold text-[#7047EB] hover:underline disabled:text-[#667085] disabled:no-underline"
                        >
                            <span x-show="otpCooldown === 0">Kirim Ulang OTP</span>
                            <span x-show="otpCooldown > 0" x-cloak x-text="'Kirim ulang dalam ' + otpCooldown + ' detik'"></span>
                        </button>

                        <button
                            type="button"
                            @click="switchMode('register')"
                            class="min-h-[44px] font-medium text-[#475467] hover:text-[#101828]"
                        >
                            Ubah Email
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t border-[#E4E7EC] pt-4 text-center">
                    <a href="{{ route('landing') }}" class="text-xs font-semibold text-[#475467] hover:text-[#101828]">
                        Kembali ke Beranda {{ $brand['name'] }}
                    </a>
                </div>
                </div>
            </div>
        </div>
    </main>
@endsection
