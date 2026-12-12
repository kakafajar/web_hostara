@extends('layouts.admin')

@section('title', 'Ringkasan Admin - Hostara')
@section('page_title', 'Ringkasan Admin')
@section('page_subtitle', 'Statistik langsung dari database Hostara')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Paket Aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-[#101828]">{{ $activePlansCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">Dari {{ $totalPlansCount }} total paket di katalog</p>
        </div>

        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Akun Pelanggan</p>
            <p class="mt-2 text-3xl font-extrabold text-[#101828]">{{ $customersCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">{{ $activeCustomersCount }} akun berstatus aktif</p>
        </div>

        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Pesanan Baru</p>
            <p class="mt-2 text-3xl font-extrabold text-[#7047EB]">{{ $newOrdersCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">Menunggu tindak lanjut admin</p>
        </div>

        <div class="rounded-[14px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#475467]">Total Pesanan</p>
            <p class="mt-2 text-3xl font-extrabold text-[#101828]">{{ $totalOrdersCount }}</p>
            <p class="mt-1 text-xs text-[#475467]">Seluruh riwayat permintaan masuk</p>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-[#101828]">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-[#7047EB] hover:underline">
                Kelola Semua Pesanan
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="mt-4 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-8 text-center">
                <p class="text-sm font-semibold text-[#101828]">Belum ada pesanan masuk</p>
                <p class="mt-1 text-sm text-[#475467]">Pesanan yang dikirim pelanggan dari halaman utama akan muncul di sini.</p>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[680px] border-separate border-spacing-y-2.5 text-left text-sm">
                    <thead>
                        <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Pelanggan</th>
                            <th class="px-4 py-2">Paket</th>
                            <th class="px-4 py-2">Total</th>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr class="group rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition-colors hover:bg-[#7047EB] hover:text-white">
                                <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-3.5 font-bold group-hover:border-[#7047EB]">
                                    #{{ $order->id }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 group-hover:border-[#7047EB]">
                                    <p class="font-semibold">{{ $order->name }}</p>
                                    <p class="text-xs text-[#475467] group-hover:text-white/80">{{ $order->email }}</p>
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 capitalize group-hover:border-[#7047EB]">
                                    {{ $order->plan_slug }} ({{ $order->billing_cycle === 'yearly' ? 'Tahunan' : 'Bulanan' }})
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 font-bold group-hover:border-[#7047EB]">
                                    Rp{{ number_format($order->quoted_amount_idr, 0, ',', '.') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-3.5 text-xs group-hover:border-[#7047EB]">
                                    {{ $order->created_at?->format('d M Y') }}
                                </td>
                                <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-3.5 group-hover:border-[#7047EB]">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                        <span class="h-2 w-2 rounded-full {{ $order->status === 'active' ? 'bg-[#15803D]' : ($order->status === 'new' ? 'bg-[#7047EB]' : 'bg-[#475467]') }} group-hover:bg-white"></span>
                                        {{ \App\Models\Lead::STATUSES[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
