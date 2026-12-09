@props(['faqs'])

<section id="faq" class="bg-white py-12 md:py-20">
    <div class="hostara-container">
        <div class="mx-auto max-w-[800px]">
            <div class="text-center">
                <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="mt-3 text-base leading-[26px] text-[#475467]">
                    Jawaban ringkas mengenai layanan shared hosting, kapasitas paket, dan alur MVP Hostara.
                </p>
            </div>

            <div class="reveal-on-scroll mt-10 divide-y divide-[#E4E7EC] border-t border-b border-[#E4E7EC]" x-data="{ openIndex: 0 }">
                @foreach ($faqs as $index => $faq)
                    <div>
                        <h3>
                            <button
                                type="button"
                                @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="(openIndex === {{ $index }}).toString()"
                                aria-controls="faq-panel-{{ $index }}"
                                id="faq-button-{{ $index }}"
                                class="flex min-h-[56px] w-full items-center justify-between gap-4 py-4 text-left text-base font-bold text-[#101828] transition-colors hover:text-[#7047EB]"
                            >
                                <span>{{ $faq['question'] }}</span>
                                <span class="shrink-0 text-[#475467]" aria-hidden="true">
                                    <span x-show="openIndex !== {{ $index }}">
                                        <i data-lucide="plus" class="h-5 w-5"></i>
                                    </span>
                                    <span x-show="openIndex === {{ $index }}" x-cloak>
                                        <i data-lucide="minus" class="h-5 w-5"></i>
                                    </span>
                                </span>
                            </button>
                        </h3>
                        <div
                            id="faq-panel-{{ $index }}"
                            role="region"
                            aria-labelledby="faq-button-{{ $index }}"
                            class="faq-accordion-body"
                            :data-open="(openIndex === {{ $index }}).toString()"
                            :inert="openIndex !== {{ $index }}"
                        >
                            <div class="faq-accordion-inner">
                                <p class="pb-5 pr-8 text-base leading-[26px] text-[#475467]">
                                    {{ $faq['answer'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
