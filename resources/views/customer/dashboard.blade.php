@extends('layouts.customer')

@section('title', 'Pesanan Saya - Hostara')
@section('page_title', 'Pesanan Saya')
@section('page_subtitle', 'Pantau status layanan dan riwayat pemesanan paket hosting Anda')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Total Pesanan</p>
            <p class="mt-2 text-3xl font-extrabold text-[#101828]">{{ $orders->count() }}</p>
            <p class="mt-1 text-xs text-[#475467]">Seluruh pesanan dari akun Anda</p>
        </div>

        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Menunggu Proses</p>
            <p class="mt-2 text-3xl font-extrabold text-[#7047EB]">{{ $pendingCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">Dalam konfirmasi atau menunggu bayar</p>
        </div>

        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Layanan Aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-[#15803D]">{{ $activeCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">Paket hosting sedang berjalan</p>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-[#101828]">Riwayat Pesanan Paket</h2>
            <a href="{{ route('landing') }}#hosting" class="btn-primary !min-h-[44px] !px-4 !text-sm">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Pesan Paket Baru</span>
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="mt-5 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-10 text-center">
                <p class="text-base font-bold text-[#101828]">Anda belum memiliki pesanan paket</p>
                <p class="mt-1 text-sm text-[#475467]">Pilih paket shared hosting yang sesuai kebutuhan Anda dari halaman utama.</p>
                <a href="{{ route('landing') }}#hosting" class="btn-primary mt-5 !min-h-[44px] !px-5 !text-sm">
                    Lihat Pilihan Paket
                </a>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[700px] border-separate border-spacing-y-2.5 text-left text-sm">
                    <thead>
                        <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Paket & Periode</th>
                            <th class="px-4 py-2">Domain</th>
                            <th class="px-4 py-2">Total Tagihan</th>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="group rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition-colors hover:bg-[#7047EB] hover:text-white">
                                <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    #{{ $order->id }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <p class="font-bold capitalize">{{ $order->plan_slug }}</p>
                                    <p class="text-xs text-[#475467] group-hover:text-white/80">
                                        {{ $order->billing_cycle === 'yearly' ? 'Tahunan (12 Bulan)' : 'Bulanan' }}
                                    </p>
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    {{ $order->domain ?: 'Belum ditentukan' }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    Rp{{ number_format($order->quoted_amount_idr, 0, ',', '.') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 text-xs group-hover:border-[#7047EB]">
                                    {{ $order->created_at?->format('d M Y') }}
                                </td>
                                <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                        <span class="h-2 w-2 rounded-full {{ $order->status === 'active' ? 'bg-[#15803D]' : ($order->status === 'new' ? 'bg-[#7047EB]' : 'bg-[#475467]') }} group-hover:bg-white"></span>
                                        {{ $statuses[$order->status] ?? $order->status }}
                                    </span>
                                    @if (! empty($order->admin_note))
                                        <p class="mt-1 text-[11px] text-[#475467] group-hover:text-white/85">
                                            Catatan: {{ $order->admin_note }}
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
