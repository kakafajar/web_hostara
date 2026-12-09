@props(['brand'])

<div
    x-show="authModalOpen"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-labelledby="auth-modal-title"
    class="hostara-modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-[#101828]/70 p-4"
    @keydown.escape.window="closeAuthModal()"
    @click.self="closeAuthModal()"
>
    <div class="hostara-modal-panel w-full max-w-[460px] rounded-[16px] bg-white p-6 text-[#101828] shadow-xl">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2
                    id="auth-modal-title"
                    class="text-xl font-bold text-[#101828]"
                    x-text="authTab === 'otp'
                        ? 'Verifikasi Email Anda'
                        : (authTab === 'register' ? 'Daftar Akun ' + '{{ $brand['name'] }}' : 'Masuk ke ' + '{{ $brand['name'] }}')"
                ></h2>
                <p class="mt-1 text-xs font-medium text-[#475467]">
                    Akun terverifikasi diperlukan sebelum memesan paket hosting.
                </p>
            </div>
            <button
                type="button"
                @click="closeAuthModal()"
                aria-label="Tutup dialog akun"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#475467] hover:bg-[#F8FAFC]"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div
            x-show="pendingOrderAfterAuth"
            x-cloak
            class="mt-4 rounded-[10px] border border-[#E4E7EC] bg-[#F3EFFF]/70 px-3.5 py-2.5 text-xs font-medium text-[#475467]"
        >
            Silakan login atau daftar terlebih dahulu untuk melanjutkan paket
            <strong class="text-[#101828]" x-text="currentPlan ? currentPlan.name : ''"></strong>.
        </div>

        <div
            x-show="authTab !== 'otp'"
            class="mt-4 grid grid-cols-2 gap-1 rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] p-1"
            role="tablist"
            aria-label="Pilih Login atau Register"
        >
            <button
                type="button"
                role="tab"
                @click="switchAuthTab('login')"
                :aria-selected="(authTab === 'login').toString()"
                :class="authTab === 'login' ? 'bg-white text-[#101828] shadow-sm' : 'text-[#475467] hover:text-[#101828]'"
                class="min-h-[44px] rounded-[8px] text-sm font-semibold transition-colors"
            >
                Login
            </button>
            <button
                type="button"
                role="tab"
                @click="switchAuthTab('register')"
                :aria-selected="(authTab === 'register').toString()"
                :class="authTab === 'register' ? 'bg-white text-[#101828] shadow-sm' : 'text-[#475467] hover:text-[#101828]'"
                class="min-h-[44px] rounded-[8px] text-sm font-semibold transition-colors"
            >
                Register
            </button>
        </div>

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

        <form x-show="authTab === 'login'" @submit.prevent="submitLogin()" class="mt-4 space-y-4" novalidate>
            <div>
                <label for="login-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Alamat Email
                </label>
                <input
                    id="login-email"
                    type="email"
                    x-model="loginForm.email"
                    placeholder="email@domainanda.com"
                    autocomplete="email"
                    :aria-invalid="Boolean(authErrors.email).toString()"
                    aria-describedby="login-email-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.email ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="login-email-error" x-show="authErrors.email" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.email"></p>
            </div>

            <div>
                <label for="login-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Kata Sandi
                </label>
                <input
                    id="login-password"
                    type="password"
                    x-model="loginForm.password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    :aria-invalid="Boolean(authErrors.password).toString()"
                    aria-describedby="login-password-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.password ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="login-password-error" x-show="authErrors.password" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password"></p>
            </div>

            <label for="login-remember" class="flex min-h-[44px] items-center gap-2.5">
                <input id="login-remember" type="checkbox" x-model="loginForm.remember" class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                <span class="text-sm text-[#475467]">Ingat sesi saya di perangkat ini</span>
            </label>

            <button type="submit" class="btn-primary w-full" :disabled="authStatus === 'loading'">
                <span x-show="authStatus !== 'loading'">Masuk</span>
                <span x-show="authStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                    <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                    <span>Memproses...</span>
                </span>
            </button>
        </form>

        <form x-show="authTab === 'register'" x-cloak @submit.prevent="submitRegister()" class="mt-4 space-y-4" novalidate>
            <div>
                <label for="register-name" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Nama Lengkap
                </label>
                <input
                    id="register-name"
                    type="text"
                    x-model="registerForm.name"
                    placeholder="Nama lengkap Anda"
                    autocomplete="name"
                    :aria-invalid="Boolean(authErrors.name).toString()"
                    aria-describedby="register-name-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.name ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="register-name-error" x-show="authErrors.name" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.name"></p>
            </div>

            <div>
                <label for="register-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Alamat Email
                </label>
                <input
                    id="register-email"
                    type="email"
                    x-model="registerForm.email"
                    placeholder="email@domainanda.com"
                    autocomplete="email"
                    :aria-invalid="Boolean(authErrors.email).toString()"
                    aria-describedby="register-email-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.email ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="register-email-error" x-show="authErrors.email" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.email"></p>
            </div>

            <div>
                <label for="register-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Kata Sandi (min. 8 karakter)
                </label>
                <input
                    id="register-password"
                    type="password"
                    x-model="registerForm.password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    :aria-invalid="Boolean(authErrors.password).toString()"
                    aria-describedby="register-password-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.password ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="register-password-error" x-show="authErrors.password" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password"></p>
            </div>

            <div>
                <label for="register-password-confirmation" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Konfirmasi Kata Sandi
                </label>
                <input
                    id="register-password-confirmation"
                    type="password"
                    x-model="registerForm.password_confirmation"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    :aria-invalid="Boolean(authErrors.password_confirmation).toString()"
                    aria-describedby="register-password-confirm-error"
                    class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                    :class="authErrors.password_confirmation ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="register-password-confirm-error" x-show="authErrors.password_confirmation" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.password_confirmation"></p>
            </div>

            <button type="submit" class="btn-primary w-full" :disabled="authStatus === 'loading'">
                <span x-show="authStatus !== 'loading'">Kirim Kode OTP & Daftar</span>
                <span x-show="authStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                    <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                    <span>Mengirim OTP...</span>
                </span>
            </button>
        </form>

        <form x-show="authTab === 'otp'" x-cloak @submit.prevent="submitVerifyOtp()" class="mt-4 space-y-4" novalidate>
            <p class="text-sm leading-[22px] text-[#475467]">
                Masukkan 6 digit kode verifikasi yang dikirim ke
                <strong class="text-[#101828]" x-text="otpForm.email"></strong>.
            </p>

            <div>
                <label for="register-otp-code" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                    Kode OTP (6 Digit)
                </label>
                <input
                    id="register-otp-code"
                    type="text"
                    inputmode="numeric"
                    maxlength="6"
                    x-model="otpForm.code"
                    placeholder="000000"
                    autocomplete="one-time-code"
                    :aria-invalid="Boolean(authErrors.otp).toString()"
                    aria-describedby="register-otp-error"
                    class="min-h-[52px] w-full rounded-[10px] border bg-white px-4 text-center text-2xl font-bold tracking-[0.4em] text-[#101828] placeholder:tracking-[0.25em] placeholder:text-[#98A2B3] focus:outline-none"
                    :class="authErrors.otp ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                >
                <p id="register-otp-error" x-show="authErrors.otp" x-cloak class="mt-1 text-xs font-medium text-[#B42318]" x-text="authErrors.otp"></p>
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
                    @click="switchAuthTab('register')"
                    class="min-h-[44px] font-medium text-[#475467] hover:text-[#101828]"
                >
                    Ubah Email
                </button>
            </div>
        </form>
    </div>
</div>
