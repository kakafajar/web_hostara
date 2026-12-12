@extends('layouts.admin')

@section('title', 'Pesanan - Hostara Admin')
@section('page_title', 'Pesanan Layanan')
@section('page_subtitle', $counts['all'] . ' pesanan ditemukan')

@section('content')
    <div
        x-data="{
            editModalOpen: false,
            activeOrder: { id: null, name: '', status: 'new', admin_note: '' },
            openOrderEdit(order) {
                this.activeOrder = {
                    id: order.id,
                    name: order.name,
                    status: order.status,
                    admin_note: order.admin_note || ''
                };
                this.editModalOpen = true;
            }
        }"
        @keydown.escape.window="editModalOpen = false"
    >
        <div class="flex flex-col gap-4 border-b border-[#E4E7EC] pb-3 xl:flex-row xl:items-center xl:justify-between">
            <div class="flex flex-wrap gap-5" role="tablist" aria-label="Filter status pesanan">
                <a
                    href="{{ route('admin.orders.index', array_filter(['q' => $search ?: null])) }}"
                    class="border-b-2 pb-3 text-sm transition-colors {{ $status === 'all' ? 'border-[#7047EB] font-bold text-[#101828]' : 'border-transparent font-medium text-[#475467] hover:text-[#101828]' }}"
                >
                    Semua ({{ $counts['all'] }})
                </a>
                @foreach ($statuses as $key => $label)
                    <a
                        href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $search ?: null])) }}"
                        class="border-b-2 pb-3 text-sm transition-colors {{ $status === $key ? 'border-[#7047EB] font-bold text-[#101828]' : 'border-transparent font-medium text-[#475467] hover:text-[#101828]' }}"
                    >
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-2">
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <label for="order-search" class="sr-only">Cari pesanan</label>
                <input
                    id="order-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, email, domain..."
                    class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-3.5 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                >
                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] px-4 text-sm font-semibold text-[#101828] hover:border-[#7047EB]">
                    Cari
                </button>
            </form>
        </div>

        @if ($orders->isEmpty())
            <div class="mt-6 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-10 text-center">
                <p class="text-base font-bold text-[#101828]">Tidak ada pesanan pada filter ini</p>
                <p class="mt-1 text-sm text-[#475467]">Coba pilih tab status lain atau hapus kata kunci pencarian.</p>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[780px] border-separate border-spacing-y-2.5 text-left text-sm">
                    <thead>
                        <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Pelanggan</th>
                            <th class="px-4 py-2">Paket & Domain</th>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Total</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="group rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition-colors hover:bg-[#7047EB] hover:text-white">
                                <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    #{{ $order->id }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <p class="font-bold">{{ $order->name }}</p>
                                    <p class="text-xs text-[#475467] group-hover:text-white/80">{{ $order->email }}</p>
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <p class="font-semibold capitalize">{{ $order->plan_slug }} ({{ $order->billing_cycle === 'yearly' ? 'Tahunan' : 'Bulanan' }})</p>
                                    <p class="text-xs text-[#475467] group-hover:text-white/80">{{ $order->domain ?: 'Tanpa domain' }}</p>
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 text-xs group-hover:border-[#7047EB]">
                                    {{ $order->created_at?->format('d M Y') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    Rp{{ number_format($order->quoted_amount_idr, 0, ',', '.') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                        <span class="h-2 w-2 rounded-full {{ $order->status === 'active' ? 'bg-[#15803D]' : ($order->status === 'new' ? 'bg-[#7047EB]' : 'bg-[#475467]') }} group-hover:bg-white"></span>
                                        {{ $statuses[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-4 text-right group-hover:border-[#7047EB]">
                                    <button
                                        type="button"
                                        @click='openOrderEdit(@json($order))'
                                        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border border-[#E4E7EC] bg-white px-3 text-xs font-semibold text-[#101828] hover:border-[#7047EB] hover:text-[#7047EB]"
                                    >
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        <span>Kelola</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif

        {{-- Modal Kelola Status Pesanan --}}
        <div
            x-show="editModalOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="edit-order-title"
            class="hostara-modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-[#101828]/70 p-4"
            @click.self="editModalOpen = false"
        >
            <div class="hostara-modal-panel w-full max-w-[460px] rounded-[16px] bg-white p-6 text-[#101828] shadow-xl">
                <div class="flex items-center justify-between border-b border-[#E4E7EC] pb-4">
                    <h2 id="edit-order-title" class="text-lg font-bold">Kelola Pesanan #<span x-text="activeOrder.id"></span></h2>
                    <button type="button" @click="editModalOpen = false" aria-label="Tutup dialog" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#475467]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form method="POST" :action="'/admin/orders/' + activeOrder.id" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="order-status-select" class="mb-1.5 block text-xs font-bold text-[#101828]">Status Pesanan</label>
                        <select id="order-status-select" name="status" x-model="activeOrder.status" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-3 text-sm">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="order-admin-note" class="mb-1.5 block text-xs font-bold text-[#101828]">Catatan Admin (Opsional)</label>
                        <textarea id="order-admin-note" name="admin_note" rows="3" x-model="activeOrder.admin_note" placeholder="Catatan tindak lanjut..." class="w-full rounded-[10px] border border-[#E4E7EC] p-3 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-[#E4E7EC] pt-4">
                        <button type="button" @click="editModalOpen = false" class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-4 text-sm font-semibold">Batal</button>
                        <button type="submit" class="btn-primary !min-h-[44px] !px-5 !text-sm">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
