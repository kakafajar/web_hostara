@extends('layouts.admin')

@section('title', 'Pelanggan - Hostara Admin')
@section('page_title', 'Pelanggan Pembeli Paket')
@section('page_subtitle', $counts['all'] . ' pelanggan yang sudah memesan paket hosting')

@section('content')
    <div class="flex flex-col gap-4 border-b border-[#E4E7EC] pb-3 md:flex-row md:items-center md:justify-between">
        <div class="flex flex-wrap gap-6" role="tablist" aria-label="Filter status pelanggan">
            @foreach (['all' => 'Semua', 'active' => 'Aktif', 'inactive' => 'Nonaktif', 'unverified' => 'Belum Verifikasi'] as $key => $label)
                <a
                    href="{{ route('admin.customers.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
                    class="border-b-2 pb-3 text-sm transition-colors {{ $status === $key ? 'border-[#7047EB] font-bold text-[#101828]' : 'border-transparent font-medium text-[#475467] hover:text-[#101828]' }}"
                >
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-2">
            @if ($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <label for="customer-search" class="sr-only">Cari pelanggan</label>
            <input
                id="customer-search"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama atau email..."
                class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-3.5 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
            >
            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] px-4 text-sm font-semibold text-[#101828] hover:border-[#7047EB]">
                Cari
            </button>
        </form>
    </div>

    @if ($customers->isEmpty())
        <div class="mt-6 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-10 text-center">
            <p class="text-base font-bold text-[#101828]">Belum ada pelanggan yang membeli paket</p>
            <p class="mt-1 text-sm text-[#475467]">Daftar ini hanya menampilkan akun yang sudah memiliki pesanan paket hosting.</p>
        </div>
    @else
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[760px] border-separate border-spacing-y-2.5 text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Pelanggan</th>
                        <th class="px-4 py-2">Verifikasi Email</th>
                        <th class="px-4 py-2">Pesanan</th>
                        <th class="px-4 py-2">Terdaftar</th>
                        <th class="px-4 py-2">Status Akun</th>
                        <th class="px-4 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr class="group rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition-colors hover:bg-[#7047EB] hover:text-white">
                            <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                #{{ $customer->id }}
                            </td>
                            <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                <p class="font-bold">{{ $customer->name }}</p>
                                <p class="text-xs text-[#475467] group-hover:text-white/80">{{ $customer->email }}</p>
                            </td>
                            <td class="border-y border-[#E4E7EC] px-4 py-4 text-xs font-semibold group-hover:border-[#7047EB]">
                                @if ($customer->email_verified_at)
                                    <span class="text-[#15803D] group-hover:text-white">Terverifikasi</span>
                                @else
                                    <span class="text-[#B42318] group-hover:text-white">Belum Verifikasi</span>
                                @endif
                            </td>
                            <td class="border-y border-[#E4E7EC] px-4 py-4 font-semibold group-hover:border-[#7047EB]">
                                {{ $customer->leads_count }} pesanan
                            </td>
                            <td class="border-y border-[#E4E7EC] px-4 py-4 text-xs group-hover:border-[#7047EB]">
                                {{ $customer->created_at?->format('d M Y') }}
                            </td>
                            <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                    <span class="h-2 w-2 rounded-full {{ $customer->is_active ? 'bg-[#15803D]' : 'bg-[#B42318]' }} group-hover:bg-white"></span>
                                    {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-4 text-right group-hover:border-[#7047EB]">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.customers.show', $customer) }}"
                                        class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E4E7EC] bg-white px-3 text-xs font-semibold text-[#101828] hover:border-[#7047EB] hover:text-[#7047EB]"
                                    >
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E4E7EC] bg-white px-3 text-xs font-semibold {{ $customer->is_active ? 'text-[#B42318]' : 'text-[#15803D]' }} hover:bg-[#F8FAFC]"
                                        >
                                            {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    @endif
@endsection
