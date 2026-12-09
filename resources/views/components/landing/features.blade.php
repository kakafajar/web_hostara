@props(['benefits'])

<section id="fitur" class="bg-white py-12 md:py-20">
    <div class="hostara-container">
        <div class="max-w-[640px]">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Fondasi Layanan untuk Kebutuhan Website Anda
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Setiap fitur disusun sesuai spesifikasi paket yang transparan agar Anda mudah menentukan kapasitas sejak awal.
            </p>
        </div>

        <div class="reveal-stagger mt-10 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($benefits as $benefit)
                <div class="reveal-on-scroll interactive-card rounded-[12px] border border-[#E4E7EC] bg-white p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-[12px] bg-[#F3EFFF] text-[#7047EB]">
                        <i data-lucide="{{ $benefit['icon'] }}" class="h-6 w-6"></i>
                    </div>
                    <h3 class="mt-5 text-[20px] font-bold leading-[28px] text-[#101828]">
                        {{ $benefit['title'] }}
                    </h3>
                    <p class="mt-2 text-base leading-[26px] text-[#475467]">
                        {{ $benefit['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
