@php
    $navItems = [
        [
            'route' => 'customer.dashboard',
            'active' => request()->routeIs('customer.dashboard'),
            'icon' => 'shopping-cart',
            'label' => 'Pesanan Saya',
        ],
        [
            'route' => 'customer.renew',
            'active' => request()->routeIs('customer.renew*'),
            'icon' => 'refresh-cw',
            'label' => 'Perpanjang Paket',
        ],
        [
            'route' => 'customer.panel',
            'active' => request()->routeIs('customer.panel'),
            'icon' => 'sliders-horizontal',
            'label' => 'Admin Panel',
        ],
        [
            'route' => 'customer.profile',
            'active' => request()->routeIs('customer.profile'),
            'icon' => 'users',
            'label' => 'Profil & Akun',
        ],
    ];
@endphp

<nav class="space-y-2" aria-label="Menu utama pelanggan">
    @foreach ($navItems as $item)
        <a
            href="{{ route($item['route']) }}"
            class="flex min-h-[48px] items-center gap-3 px-4 text-sm transition-colors {{ $item['active']
                ? 'admin-nav-active font-bold'
                : 'rounded-l-full font-semibold text-white/85 hover:bg-white/10 hover:text-white' }}"
        >
            <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0"></i>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach

    <div class="pt-3 lg:hidden">
        <a href="{{ route('landing') }}#hosting" class="flex min-h-[44px] items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/90 hover:bg-white/10">
            <i data-lucide="external-link" class="h-4 w-4"></i>
            <span>Pesan Paket Baru</span>
        </a>
    </div>
</nav>
