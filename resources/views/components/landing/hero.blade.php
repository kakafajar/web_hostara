@props(['features'])

<section class="relative overflow-hidden bg-[#F3EFFF]/60 py-12 md:py-16 lg:py-20">
    <div class="hostara-container grid grid-cols-1 items-center gap-10 lg:min-h-[480px] lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-6">
            <p class="text-sm font-bold uppercase tracking-wider text-[#7047EB]">
                Shared Hosting
            </p>

            <h1 class="mt-3 text-[34px] font-extrabold leading-[42px] tracking-tight text-[#101828] md:text-[46px] md:leading-[54px] lg:text-[56px] lg:leading-[64px]">
                Onlinekan Ide Besarmu dengan Hosting yang Tepat
            </h1>

            <p class="mt-4 max-w-[560px] text-base leading-[26px] text-[#475467] md:text-lg md:leading-[28px]">
                Bangun website portfolio, blog, profil UMKM, maupun proyek klien dengan alokasi penyimpanan NVMe, SSL, dan pengelolaan terpusat.
            </p>

            <div class="mt-6 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <span class="text-sm font-medium text-[#475467]">Mulai dari</span>
                <span class="text-2xl font-extrabold text-[#101828]">Rp10.000<span class="text-base font-semibold text-[#475467]">/bulan</span></span>
                @if ($features['preview_mode'] ?? false)
                    <span class="text-xs font-medium text-[#475467]">(Harga simulasi preview MVP)</span>
                @endif
            </div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="#hosting" class="btn-primary">
                    <span>Pilih Hosting</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="#perbandingan" class="btn-secondary">
                    Bandingkan Paket
                </a>
            </div>
        </div>

        <div class="hero-interactive-stage relative -mb-12 flex items-end justify-center self-end md:-mb-16 lg:col-span-6 lg:-mb-20">
            <div
                aria-hidden="true"
                class="hero-glow-layer pointer-events-none absolute inset-x-0 bottom-0 top-8 rounded-full bg-[#7047EB]/30 blur-3xl"
            ></div>
            <div class="hero-artwork-enter relative z-10 flex w-full justify-center lg:translate-x-4">
                <img
                    src="{{ asset('images/hero.png') }}"
                    width="1200"
                    height="800"
                    fetchpriority="high"
                    alt="Pengguna Hostara mengelola website bersama menggunakan laptop"
                    class="hero-photo-layer block h-auto w-full max-w-[780px] object-contain object-bottom lg:w-[152%] lg:max-w-none"
                >
            </div>
        </div>
    </div>
</section>
