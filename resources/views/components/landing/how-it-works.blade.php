@props(['steps'])

<section class="bg-[#F8FAFC] py-12 md:py-20">
    <div class="hostara-container">
        <div class="max-w-[640px]">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Alur Pemesanan Tahap MVP
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Empat langkah sederhana dari memilih paket hingga pencatatan minat pemesanan.
            </p>
        </div>

        <ol class="reveal-stagger mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <li class="reveal-on-scroll rounded-[12px] border border-[#E4E7EC] bg-white p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#F3EFFF] text-base font-extrabold text-[#7047EB]">
                        {{ $step['number'] }}
                    </span>
                    <h3 class="mt-4 text-lg font-bold leading-[26px] text-[#101828]">
                        {{ $step['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-[22px] text-[#475467]">
                        {{ $step['description'] }}
                    </p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
