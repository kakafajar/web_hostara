@props(['useCases'])

<section class="bg-white py-12 md:py-20">
    <div class="hostara-container">
        <div class="mx-auto max-w-[640px] text-center">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Sesuaikan dengan Kebutuhan Website Anda
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Pilih skenario penggunaan yang paling mendekati proyek Anda untuk langsung menandai paket yang relevan.
            </p>
        </div>

        <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($useCases as $item)
                <article class="reveal-on-scroll interactive-card flex flex-col justify-between rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7047EB]">
                            {{ $item['persona'] }}
                        </p>
                        <h3 class="mt-2 text-lg font-bold leading-[26px] text-[#101828]">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-[22px] text-[#475467]">
                            {{ $item['description'] }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <button
                            type="button"
                            @click="selectPlan('{{ $item['recommended_plan'] }}')"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-sm font-semibold text-[#101828] transition-colors hover:border-[#7047EB] hover:text-[#7047EB]"
                        >
                            {{ $item['plan_label'] }}
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
