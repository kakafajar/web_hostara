@extends('layouts.customer')

@section('title', 'Perpanjang Paket - Hostara')
@section('page_title', 'Perpanjang Paket Hosting')
@section('page_subtitle', 'Ajukan perpanjangan masa aktif untuk layanan hosting yang sudah Anda pesan')

@section('content')
    @if ($orders->isEmpty())
        <div class="rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-10 text-center">
            <p class="text-base font-bold text-[#101828]">Belum ada paket yang dapat diperpanjang</p>
            <p class="mt-1 text-sm text-[#475467]">Anda perlu memesan paket hosting terlebih dahulu sebelum mengajukan perpanjangan.</p>
            <a href="{{ route('landing') }}#hosting" class="btn-primary mt-5 !min-h-[44px] !px-5 !text-sm">
                Pilih Paket Hosting
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="rounded-[16px] border border-[#E4E7EC] bg-white p-6 lg:col-span-7">
                <h2 class="text-lg font-bold text-[#101828]">Formulir Perpanjangan Paket</h2>
                <p class="mt-1 text-sm text-[#475467]">Pilih layanan dan periode perpanjangan. Tarif dihitung otomatis dari katalog resmi.</p>

                <form method="POST" action="{{ route('customer.renew.submit') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="renew-order-id" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Pilih Layanan / Pesanan Sebelumnya
                        </label>
                        <select
                            id="renew-order-id"
                            name="order_id"
                            required
                            class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                        >
                            @foreach ($orders as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->id }} - Paket {{ ucfirst($order->plan_slug) }} ({{ $order->domain ?: 'Tanpa domain' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="renew-billing-cycle" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Periode Perpanjangan
                        </label>
                        <select
                            id="renew-billing-cycle"
                            name="billing_cycle"
                            required
                            class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                        >
                            <option value="monthly">Bulanan (1 Bulan)</option>
                            <option value="yearly">Tahunan (12 Bulan)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary !min-h-[48px] !px-6 !text-sm">
                        Ajukan Perpanjangan Paket
                    </button>
                </form>
            </div>

            <div class="rounded-[16px] border border-[#E4E7EC] bg-[#F8FAFC] p-6 lg:col-span-5">
                <h2 class="text-base font-bold text-[#101828]">Daftar Tarif Perpanjangan Aktif</h2>
                <p class="mt-1 text-xs text-[#475467]">Mengacu pada katalog Hostara saat ini.</p>

                <div class="mt-4 space-y-3">
                    @foreach ($catalog as $plan)
                        <div class="rounded-[12px] border border-[#E4E7EC] bg-white p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-bold text-[#101828]">{{ $plan['name'] }}</p>
                                <span class="text-xs font-semibold text-[#7047EB]">
                                    Rp{{ number_format($plan['monthly_price'], 0, ',', '.') }}/bln
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-[#475467]">
                                Tahunan: Rp{{ number_format($plan['yearly_price'], 0, ',', '.') }}/thn
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
