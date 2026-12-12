@props(['brand', 'features'])

<header
    class="sticky top-0 z-40 border-b border-[#E4E7EC] bg-white"
    @keydown.escape.window="closeMobileMenu()"
>
    <div class="hostara-container flex h-16 items-center justify-between gap-4 lg:h-[72px]">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 text-[#101828]" aria-label="{{ $brand['name'] }} Beranda">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <rect width="32" height="32" rx="8" fill="#7047EB"/>
                <rect x="7" y="8" width="18" height="6" rx="2" fill="#FFFFFF"/>
                <rect x="7" y="18" width="18" height="6" rx="2" fill="#FFFFFF" fill-opacity="0.85"/>
                <circle cx="10.5" cy="11" r="1.2" fill="#7047EB"/>
                <circle cx="10.5" cy="21" r="1.2" fill="#7047EB"/>
            </svg>
            <span class="text-xl font-extrabold tracking-tight">{{ $brand['name'] }}</span>
            @if ($features['preview_mode'] ?? false)
                <span class="hidden rounded-md border border-[#E4E7EC] bg-[#F8FAFC] px-2 py-0.5 text-xs font-semibold text-[#475467] sm:inline-block">
                    Preview MVP
                </span>
            @endif
        </a>

        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            <a href="#hosting" class="text-sm font-semibold text-[#475467] transition-colors hover:text-[#101828]">Hosting</a>
            <a href="#domain" class="text-sm font-semibold text-[#475467] transition-colors hover:text-[#101828]">Domain</a>
            <a href="#fitur" class="text-sm font-semibold text-[#475467] transition-colors hover:text-[#101828]">Fitur</a>
            <a href="#faq" class="text-sm font-semibold text-[#475467] transition-colors hover:text-[#101828]">FAQ</a>
        </nav>

        <div class="hidden items-center gap-2.5 md:flex">
            <template x-if="!isAuthenticated">
                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex min-h-[44px] items-center rounded-[10px] px-3.5 text-sm font-semibold text-[#101828] transition-colors hover:bg-[#F8FAFC]"
                    >
                        Login
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-sm font-semibold text-[#101828] transition-colors hover:border-[#7047EB] hover:text-[#7047EB]"
                    >
                        Register
                    </a>
                </div>
            </template>

            <template x-if="isAuthenticated">
                <div class="flex items-center gap-2.5">
                    <template x-if="authUser?.is_admin">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#7047EB]/30 bg-[#F3EFFF] px-3.5 text-sm font-semibold text-[#7047EB] transition-colors hover:bg-[#E7DEFF]"
                        >
                            Admin Panel
                        </a>
                    </template>
                    <template x-if="!authUser?.is_admin">
                        <a
                            href="{{ route('customer.dashboard') }}"
                            class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#7047EB]/30 bg-[#F3EFFF] px-3.5 text-sm font-semibold text-[#7047EB] transition-colors hover:bg-[#E7DEFF]"
                        >
                            Dashboard
                        </a>
                    </template>
                    <span class="rounded-[10px] bg-[#F8FAFC] px-3 py-2 text-sm font-semibold text-[#101828]" x-text="authUser?.name"></span>
                    <button
                        type="button"
                        @click="logout()"
                        class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#E4E7EC] bg-white px-3.5 text-sm font-semibold text-[#475467] transition-colors hover:border-[#B42318] hover:text-[#B42318]"
                    >
                        Keluar
                    </button>
                </div>
            </template>

            <a href="#hosting" class="btn-primary !min-h-[44px] !px-5 !text-sm">
                Pilih Hosting
            </a>
        </div>

        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#101828] md:hidden"
            @click="toggleMobileMenu()"
            :aria-expanded="mobileMenuOpen.toString()"
            aria-controls="mobile-nav-panel"
            :aria-label="mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
        >
            <span x-show="!mobileMenuOpen">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </span>
            <span x-show="mobileMenuOpen" x-cloak>
                <i data-lucide="x" class="h-5 w-5"></i>
            </span>
        </button>
    </div>

    <div
        id="mobile-nav-panel"
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-cloak
        class="border-t border-[#E4E7EC] bg-white px-4 py-4 md:hidden"
    >
        <nav class="flex flex-col gap-1" aria-label="Navigasi mobile">
            <a href="#hosting" @click="closeMobileMenu()" class="flex min-h-[44px] items-center rounded-lg px-3 text-base font-semibold text-[#101828] hover:bg-[#F8FAFC]">
                Hosting
            </a>
            <a href="#domain" @click="closeMobileMenu()" class="flex min-h-[44px] items-center rounded-lg px-3 text-base font-semibold text-[#101828] hover:bg-[#F8FAFC]">
                Domain
            </a>
            <a href="#fitur" @click="closeMobileMenu()" class="flex min-h-[44px] items-center rounded-lg px-3 text-base font-semibold text-[#101828] hover:bg-[#F8FAFC]">
                Fitur
            </a>
            <a href="#faq" @click="closeMobileMenu()" class="flex min-h-[44px] items-center rounded-lg px-3 text-base font-semibold text-[#101828] hover:bg-[#F8FAFC]">
                FAQ
            </a>

            <template x-if="!isAuthenticated">
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-[#E4E7EC] pt-3">
                    <a href="{{ route('login') }}" @click="closeMobileMenu()" class="flex min-h-[44px] items-center justify-center rounded-[10px] border border-[#E4E7EC] text-sm font-semibold text-[#101828] hover:bg-[#F8FAFC]">
                        Login
                    </a>
                    <a href="{{ route('register') }}" @click="closeMobileMenu()" class="flex min-h-[44px] items-center justify-center rounded-[10px] border border-[#E4E7EC] text-sm font-semibold text-[#101828] hover:border-[#7047EB] hover:text-[#7047EB]">
                        Register
                    </a>
                </div>
            </template>

            <template x-if="isAuthenticated">
                <div class="mt-2 space-y-2 border-t border-[#E4E7EC] pt-3">
                    <template x-if="authUser?.is_admin">
                        <a href="{{ route('admin.dashboard') }}" class="flex min-h-[44px] items-center justify-center rounded-[10px] bg-[#F3EFFF] text-sm font-semibold text-[#7047EB]">
                            Admin Panel
                        </a>
                    </template>
                    <template x-if="!authUser?.is_admin">
                        <a href="{{ route('customer.dashboard') }}" class="flex min-h-[44px] items-center justify-center rounded-[10px] bg-[#F3EFFF] text-sm font-semibold text-[#7047EB]">
                            Dashboard
                        </a>
                    </template>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#101828]" x-text="authUser?.name"></span>
                        <button type="button" @click="logout()" class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-4 text-sm font-semibold text-[#475467] hover:text-[#B42318]">
                            Keluar
                        </button>
                    </div>
                </div>
            </template>

            <div class="pt-2">
                <a href="#hosting" @click="closeMobileMenu()" class="btn-primary w-full">
                    Pilih Hosting
                </a>
            </div>
        </nav>
    </div>
</header>
