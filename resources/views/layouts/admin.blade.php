<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - Hostara')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#7047EB] text-[#101828] antialiased" x-data="{ mobileNavOpen: false }" @keydown.escape.window="mobileNavOpen = false">
    <a
        href="#admin-main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-[#7047EB]"
    >
        Langsung ke konten admin
    </a>

    <div class="flex min-h-screen w-full flex-col lg:flex-row">
        {{-- Mobile top bar --}}
        <header class="flex h-16 items-center justify-between px-4 text-white lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-extrabold tracking-tight text-white">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-[#7047EB]">
                    <i data-lucide="server" class="h-4 w-4"></i>
                </span>
                <span class="text-lg">Hostara Admin</span>
            </a>
            <button
                type="button"
                @click="mobileNavOpen = !mobileNavOpen"
                :aria-expanded="mobileNavOpen.toString()"
                aria-controls="admin-mobile-drawer"
                aria-label="Buka menu admin"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-white/25 text-white hover:bg-white/10"
            >
                <span x-show="!mobileNavOpen"><i data-lucide="menu" class="h-5 w-5"></i></span>
                <span x-show="mobileNavOpen" x-cloak><i data-lucide="x" class="h-5 w-5"></i></span>
            </button>
        </header>

        {{-- Mobile drawer --}}
        <div
            id="admin-mobile-drawer"
            x-show="mobileNavOpen"
            x-cloak
            class="border-b border-white/15 bg-[#7047EB] px-4 pb-4 lg:hidden"
        >
            @include('admin.partials.sidebar-links')
        </div>

        {{-- Desktop sidebar --}}
        <aside class="hidden w-[240px] shrink-0 flex-col justify-between py-7 pl-5 text-white lg:flex" aria-label="Navigasi Admin">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="mb-9 flex items-center gap-2.5 pr-5 font-extrabold tracking-tight text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-[#7047EB]">
                        <i data-lucide="server" class="h-4 w-4"></i>
                    </span>
                    <span class="text-xl">Hostara</span>
                </a>

                @include('admin.partials.sidebar-links')
            </div>

            <div class="space-y-2 pr-5 pt-6 text-xs text-white/80">
                <a href="{{ route('landing') }}" class="flex min-h-[44px] items-center gap-2.5 rounded-lg px-3 font-semibold text-white/90 hover:bg-white/10 hover:text-white">
                    <i data-lucide="external-link" class="h-4 w-4"></i>
                    <span>Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" onsubmit="event.preventDefault(); fetch('{{ route('logout') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } }).then(() => window.location.href = '{{ route('login') }}');">
                    @csrf
                    <button type="submit" class="flex min-h-[44px] w-full items-center gap-2.5 rounded-lg px-3 text-left font-semibold text-white/90 hover:bg-white/10 hover:text-white">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main white content canvas --}}
        <main id="admin-main" class="flex-1 bg-white p-5 sm:p-8 lg:p-10">
            <div class="mx-auto max-w-[1160px]">
                <div class="flex flex-col gap-4 border-b border-[#E4E7EC] pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#101828] sm:text-[28px] sm:leading-[36px]">
                            @yield('page_title', 'Dashboard Admin')
                        </h1>
                        @hasSection('page_subtitle')
                            <p class="mt-1 text-sm text-[#475467]">@yield('page_subtitle')</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2.5 rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] px-3.5 py-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#7047EB] text-xs font-bold text-white">
                                {{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <div class="text-left">
                                <p class="text-xs font-bold text-[#101828]">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] font-medium text-[#475467]">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if (session('success'))
                    <div role="status" class="mt-5 flex items-start gap-3 rounded-[12px] border border-[#BBF7D0] bg-[#DCFCE7] p-4 text-sm font-medium text-[#15803D]">
                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mt-5 flex items-start gap-3 rounded-[12px] border border-[#FECDCA] bg-[#FEF3F2] p-4 text-sm font-medium text-[#B42318]">
                        <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-[12px] border border-[#FECDCA] bg-[#FEF3F2] p-4 text-sm text-[#B42318]">
                        <p class="font-bold">Periksa kembali data yang Anda masukkan:</p>
                        <ul class="mt-1.5 list-disc pl-5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>
