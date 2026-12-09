@props(['plans', 'features'])

<section id="hosting" class="bg-white py-12 md:py-20">
    <div class="hostara-container">
        <div class="mx-auto max-w-[680px] text-center">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Pilih Paket Hosting Anda
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Empat pilihan kapasitas shared hosting dalam mata uang Rupiah.
                @if ($features['preview_mode'] ?? false)
                    Spesifikasi dan tarif di bawah ini merupakan data simulasi MVP sebelum konfirmasi peluncuran.
                @endif
            </p>

            <div class="mt-8 inline-flex rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-1" role="group" aria-label="Pilih periode penagihan">
                <button
                    type="button"
                    @click="setBillingCycle('monthly')"
                    :aria-pressed="(billingCycle === 'monthly').toString()"
                    :class="billingCycle === 'monthly'
                        ? 'bg-[#7047EB] text-white shadow-sm'
                        : 'text-[#475467] hover:text-[#101828]'"
                    class="min-h-[44px] rounded-[8px] px-5 text-sm font-semibold transition-colors"
                >
                    Bulanan
                </button>
                <button
                    type="button"
                    @click="setBillingCycle('yearly')"
                    :aria-pressed="(billingCycle === 'yearly').toString()"
                    :class="billingCycle === 'yearly'
                        ? 'bg-[#7047EB] text-white shadow-sm'
                        : 'text-[#475467] hover:text-[#101828]'"
                    class="min-h-[44px] rounded-[8px] px-5 text-sm font-semibold transition-colors"
                >
                    Tahunan (12 Bulan)
                </button>
            </div>
        </div>

        <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($plans as $plan)
                @php
                    $isRecommended = (bool) ($plan['recommended'] ?? false);
                @endphp
                <article
                    class="reveal-on-scroll interactive-card flex flex-col justify-between rounded-[16px] bg-white p-6 transition-colors {{ $isRecommended ? 'border-2 border-[#7047EB] shadow-[0_8px_28px_rgba(16,24,40,0.07)]' : 'border border-[#E4E7EC]' }}"
                >
                    <div>
                        <div class="flex min-h-[28px] items-center justify-between gap-2">
                            <h3 class="text-[22px] font-bold leading-[30px] text-[#101828]">
                                {{ $plan['name'] }}
                            </h3>
                            @if ($isRecommended && ! empty($plan['badge']))
                                <span class="rounded-md bg-[#F3EFFF] px-2.5 py-1 text-xs font-bold text-[#7047EB]">
                                    {{ $plan['badge'] }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-2 min-h-[52px] text-sm leading-[22px] text-[#475467]">
                            {{ $plan['summary'] }}
                        </p>

                        <div class="mt-5">
                            <div class="flex items-baseline gap-1">
                                <span
                                    class="text-[32px] font-extrabold leading-[40px] tracking-tight text-[#101828]"
                                    x-text="billingCycle === 'yearly' ? '{{ 'Rp' . number_format($plan['yearly_price'], 0, ',', '.') }}' : '{{ 'Rp' . number_format($plan['monthly_price'], 0, ',', '.') }}'"
                                >
                                    Rp{{ number_format($plan['monthly_price'], 0, ',', '.') }}
                                </span>
                                <span
                                    class="text-sm font-medium text-[#475467]"
                                    x-text="billingCycle === 'yearly' ? '/tahun' : '/bulan'"
                                >
                                    /bulan
                                </span>
                            </div>

                            <p class="mt-1.5 text-xs font-medium text-[#475467]">
                                <span x-show="billingCycle === 'monthly'">
                                    Total tagihan: Rp{{ number_format($plan['monthly_price'], 0, ',', '.') }} per bulan
                                </span>
                                <span x-show="billingCycle === 'yearly'" x-cloak>
                                    Setara Rp{{ number_format($plan['monthly_price'], 0, ',', '.') }}/bulan (12x tarif bulanan)
                                </span>
                            </p>
                        </div>

                        <div class="mt-6">
                            <button
                                type="button"
                                @click="selectPlan('{{ $plan['slug'] }}')"
                                :class="selectedPlanSlug === '{{ $plan['slug'] }}'
                                    ? 'bg-[#5935C9] text-white'
                                    : '{{ $isRecommended ? 'bg-[#7047EB] text-white hover:bg-[#5935C9]' : 'border-[1.5px] border-[#7047EB] bg-white text-[#7047EB] hover:bg-[#F3EFFF]' }}'"
                                class="inline-flex min-h-[48px] w-full items-center justify-center rounded-[10px] px-5 text-sm font-semibold transition-colors"
                            >
                                <span x-text="selectedPlanSlug === '{{ $plan['slug'] }}' ? 'Paket Dipilih' : 'Pilih Paket {{ $plan['name'] }}'">
                                    Pilih Paket {{ $plan['name'] }}
                                </span>
                            </button>
                        </div>

                        <hr class="my-6 border-[#E4E7EC]">

                        <ul class="space-y-3" aria-label="Spesifikasi {{ $plan['name'] }}">
                            @foreach ($plan['highlights'] as $highlight)
                                <li class="flex items-start gap-2.5 text-sm leading-[22px] text-[#475467]">
                                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#15803D]"></i>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($features['preview_mode'] ?? false)
                        <p class="mt-5 border-t border-[#E4E7EC] pt-3 text-xs text-[#475467]">
                            CPU, RAM, inode, dan perpanjangan: TBD
                        </p>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
