@extends('layouts.customer')

@section('title', 'Profil & Akun - Hostara')
@section('page_title', 'Profil & Keamanan Akun')
@section('page_subtitle', 'Perbarui nama tampilan dan kata sandi akun Anda')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-[16px] border border-[#E4E7EC] bg-white p-6">
            <h2 class="text-lg font-bold text-[#101828]">Informasi Profil</h2>
            <p class="mt-1 text-sm text-[#475467]">Email akun terverifikasi tidak dapat diubah secara langsung.</p>

            <form method="POST" action="{{ route('customer.profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="customer-name" class="mb-1.5 block text-sm font-semibold text-[#101828]">Nama Lengkap</label>
                    <input
                        id="customer-name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="customer-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">Email Terdaftar</label>
                    <input
                        id="customer-email"
                        type="email"
                        value="{{ $user->email }}"
                        disabled
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] px-4 text-sm text-[#475467]"
                    >
                </div>

                <button type="submit" class="btn-primary !min-h-[44px] !px-5 !text-sm">
                    Simpan Nama Profil
                </button>
            </form>
        </div>

        <div class="rounded-[16px] border border-[#E4E7EC] bg-white p-6">
            <h2 class="text-lg font-bold text-[#101828]">Ganti Kata Sandi</h2>
            <p class="mt-1 text-sm text-[#475467]">Gunakan kata sandi minimal 8 karakter untuk keamanan akun.</p>

            <form method="POST" action="{{ route('customer.password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="current-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">Kata Sandi Saat Ini</label>
                    <input
                        id="current-password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new-password" class="mb-1.5 block text-sm font-semibold text-[#101828]">Kata Sandi Baru</label>
                    <input
                        id="new-password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new-password-confirm" class="mb-1.5 block text-sm font-semibold text-[#101828]">Konfirmasi Kata Sandi Baru</label>
                    <input
                        id="new-password-confirm"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                </div>

                <button type="submit" class="btn-primary !min-h-[44px] !px-5 !text-sm">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
@endsection
