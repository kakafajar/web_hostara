@props(['features'])

<section class="bg-[#F3EFFF]/60 py-12 md:py-16 lg:py-20">
    <div class="hostara-container grid grid-cols-1 items-center gap-10 lg:min-h-[480px] lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-7">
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

        <div class="lg:col-span-5">
            <img
                src="{{ asset('images/hero-server.svg') }}"
                width="600"
                height="450"
                fetchpriority="high"
                alt="Ilustrasi server shared hosting Hostara dengan penyimpanan NVMe dan proteksi SSL"
                class="hero-artwork-enter mx-auto h-auto w-full max-w-[520px] rounded-[20px] border border-[#E4E7EC] bg-white"
            >
        </div>
    </div>
</section>
