@props(['plans'])

<section id="perbandingan" class="overflow-hidden bg-[#F8FAFC] py-12 md:py-20">
    <div class="hostara-container">
        <div class="mx-auto max-w-[680px] text-center">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Bandingkan Spesifikasi Paket
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Lihat perbedaan kapasitas website, penyimpanan NVMe, email, SSL, dan backup secara langsung.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 items-end gap-8 lg:grid-cols-12 lg:items-center">
            <div class="reveal-on-scroll relative hidden items-end justify-center lg:col-span-5 lg:-mb-20 lg:flex lg:self-end">
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-4 bottom-0 top-6 rounded-full bg-[#7047EB]/25 blur-3xl"
                ></div>
                <img
                    src="{{ asset('images/berpikir.png') }}"
                    width="1200"
                    height="800"
                    loading="lazy"
                    alt="Pengguna mempertimbangkan pilihan spesifikasi paket hosting Hostara"
                    class="relative z-10 block h-auto w-full max-w-[620px] object-contain object-bottom transition-transform duration-300 ease-out hover:scale-[1.03] lg:w-[195%] lg:max-w-none lg:-translate-x-8"
                >
            </div>

            <div class="reveal-on-scroll overflow-x-auto rounded-[16px] border border-[#E4E7EC] bg-white lg:col-span-7">
                <table class="w-full min-w-[540px] border-collapse text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] bg-[#F8FAFC]">
                            <th scope="col" class="sticky left-0 z-10 min-w-[135px] bg-[#F8FAFC] px-3.5 py-3.5 font-bold text-[#101828]">
                                Fitur Utama
                            </th>
                            @foreach ($plans as $plan)
                                <th scope="col" class="px-3 py-3.5 text-center font-bold text-[#101828]">
                                    <span>{{ $plan['name'] }}</span>
                                    @if ($plan['recommended'] ?? false)
                                        <span class="mt-0.5 block text-[11px] font-semibold text-[#7047EB]">Rekomendasi</span>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC]">
                        <tr>
                            <th scope="row" class="sticky left-0 z-10 bg-white px-3.5 py-3.5 font-semibold text-[#101828]">
                                Jumlah Website
                            </th>
                            @foreach ($plans as $plan)
                                <td class="px-3 py-3.5 text-center text-[#475467]">{{ $plan['specs']['websites'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="sticky left-0 z-10 bg-white px-3.5 py-3.5 font-semibold text-[#101828]">
                                Penyimpanan NVMe
                            </th>
                            @foreach ($plans as $plan)
                                <td class="px-3 py-3.5 text-center text-[#475467]">{{ $plan['specs']['nvme'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="sticky left-0 z-10 bg-white px-3.5 py-3.5 font-semibold text-[#101828]">
                                Akun Email
                            </th>
                            @foreach ($plans as $plan)
                                <td class="px-3 py-3.5 text-center text-[#475467]">{{ $plan['specs']['email'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="sticky left-0 z-10 bg-white px-3.5 py-3.5 font-semibold text-[#101828]">
                                Sertifikat SSL
                            </th>
                            @foreach ($plans as $plan)
                                <td class="px-3 py-3.5 text-center text-[#475467]">{{ $plan['specs']['ssl'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="sticky left-0 z-10 bg-white px-3.5 py-3.5 font-semibold text-[#101828]">
                                Backup
                            </th>
                            @foreach ($plans as $plan)
                                <td class="px-3 py-3.5 text-center text-[#475467]">{{ $plan['specs']['backup'] }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
