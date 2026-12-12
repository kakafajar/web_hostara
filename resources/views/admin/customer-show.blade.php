@extends('layouts.admin')

@section('title', 'Detail Pelanggan - Hostara Admin')
@section('page_title', $customer->name)
@section('page_subtitle', $customer->email)

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#E4E7EC] px-4 text-sm font-semibold text-[#101828] hover:border-[#7047EB]">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Daftar Pelanggan</span>
        </a>

        <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
            @csrf
            @method('PATCH')
            <button
                type="submit"
                class="min-h-[44px] rounded-[10px] px-5 text-sm font-semibold text-white {{ $customer->is_active ? 'bg-[#B42318] hover:bg-[#912018]' : 'bg-[#15803D] hover:bg-[#166534]' }}"
            >
                {{ $customer->is_active ? 'Nonaktifkan Akun Pelanggan' : 'Aktifkan Akun Pelanggan' }}
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-4">
            <p class="text-xs font-semibold uppercase text-[#475467]">Status Akun</p>
            <p class="mt-1.5 text-base font-bold {{ $customer->is_active ? 'text-[#15803D]' : 'text-[#B42318]' }}">
                {{ $customer->is_active ? 'Aktif' : 'Dinonaktifkan' }}
            </p>
        </div>
        <div class="rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-4">
            <p class="text-xs font-semibold uppercase text-[#475467]">Verifikasi Email</p>
            <p class="mt-1.5 text-base font-bold text-[#101828]">
                {{ $customer->email_verified_at ? $customer->email_verified_at->format('d M Y, H:i') : 'Belum terverifikasi' }}
            </p>
        </div>
        <div class="rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-4">
            <p class="text-xs font-semibold uppercase text-[#475467]">Total Pesanan</p>
            <p class="mt-1.5 text-base font-bold text-[#101828]">{{ $orders->count() }} pesanan</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-lg font-bold text-[#101828]">Riwayat Pesanan Pelanggan</h2>

        @if ($orders->isEmpty())
            <div class="mt-4 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-8 text-center">
                <p class="text-sm font-semibold text-[#101828]">Pelanggan ini belum memiliki pesanan</p>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[640px] border-separate border-spacing-y-2.5 text-left text-sm">
                    <thead>
                        <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Paket</th>
                            <th class="px-4 py-2">Domain</th>
                            <th class="px-4 py-2">Total</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)]">
                                <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-3.5 font-bold">#{{ $order->id }}</td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 capitalize">{{ $order->plan_slug }} ({{ $order->billing_cycle }})</td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5">{{ $order->domain ?: '-' }}</td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 font-bold">Rp{{ number_format($order->quoted_amount_idr, 0, ',', '.') }}</td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 font-semibold">{{ \App\Models\Lead::STATUSES[$order->status] ?? $order->status }}</td>
                                <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-3.5 text-xs text-[#475467]">{{ $order->created_at?->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
