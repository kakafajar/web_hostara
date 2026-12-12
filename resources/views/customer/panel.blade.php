@extends('layouts.customer')

@section('title', 'Admin Panel - Hostara')
@section('page_title', 'Admin Panel Hosting')
@section('page_subtitle', 'Akses pengelolaan control panel server hosting Anda')

@section('content')
    <div class="mx-auto max-w-[640px] rounded-[16px] border border-[#E4E7EC] bg-[#F8FAFC] p-8 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3EFFF] text-[#7047EB]">
            <i data-lucide="wrench" class="h-7 w-7"></i>
        </div>

        <span class="mt-5 inline-block rounded-md border border-[#E4E7EC] bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#7047EB]">
            Sedang Maintenance
        </span>

        <h2 class="mt-4 text-xl font-extrabold text-[#101828]">
            Halaman Admin Panel Sedang Dalam Pemeliharaan
        </h2>

        <p class="mt-2 text-sm leading-[22px] text-[#475467]">
            Integrasi panel kontrol hosting (pengelolaan file, database, dan akun email) sedang dalam tahap pemeliharaan dan penyiapan. Untuk saat ini, Anda tetap dapat memantau status pesanan atau mengajukan perpanjangan paket melalui dashboard ini.
        </p>

        <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('customer.dashboard') }}" class="btn-primary !min-h-[44px] !px-5 !text-sm">
                Kembali ke Pesanan Saya
            </a>
            <a href="{{ route('customer.renew') }}" class="btn-secondary !min-h-[44px] !px-5 !text-sm">
                Perpanjang Paket
            </a>
        </div>
    </div>
@endsection
