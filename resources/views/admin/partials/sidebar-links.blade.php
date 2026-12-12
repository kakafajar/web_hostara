@php
    $navItems = [
        [
            'route' => 'admin.dashboard',
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => 'layout-dashboard',
            'label' => 'Ringkasan',
        ],
        [
            'route' => 'admin.orders.index',
            'active' => request()->routeIs('admin.orders.*'),
            'icon' => 'shopping-cart',
            'label' => 'Pesanan',
        ],
        [
            'route' => 'admin.plans.index',
            'active' => request()->routeIs('admin.plans.*'),
            'icon' => 'package',
            'label' => 'Paket & Harga',
        ],
        [
            'route' => 'admin.customers.index',
            'active' => request()->routeIs('admin.customers.*'),
            'icon' => 'users',
            'label' => 'Pelanggan',
        ],
    ];
@endphp

<nav class="space-y-2" aria-label="Menu utama admin">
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
        <a href="{{ route('landing') }}" class="flex min-h-[44px] items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/90 hover:bg-white/10">
            <i data-lucide="external-link" class="h-4 w-4"></i>
            <span>Lihat Website</span>
        </a>
    </div>
</nav>
