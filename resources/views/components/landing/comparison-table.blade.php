@props(['plans'])

<section id="perbandingan" class="bg-[#F8FAFC] py-12 md:py-20">
    <div class="hostara-container">
        <div class="mx-auto max-w-[680px] text-center">
            <h2 class="text-[28px] font-bold leading-[36px] text-[#101828] md:text-[36px] md:leading-[44px]">
                Bandingkan Spesifikasi Paket
            </h2>
            <p class="mt-3 text-base leading-[26px] text-[#475467]">
                Lihat perbedaan kapasitas website, penyimpanan NVMe, email, SSL, dan backup secara langsung.
            </p>
        </div>

        <div class="reveal-on-scroll mt-10 overflow-x-auto rounded-[16px] border border-[#E4E7EC] bg-white">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-[#E4E7EC] bg-[#F8FAFC]">
                        <th scope="col" class="sticky left-0 z-10 min-w-[170px] bg-[#F8FAFC] px-5 py-4 font-bold text-[#101828]">
                            Fitur Utama
                        </th>
                        @foreach ($plans as $plan)
                            <th scope="col" class="px-5 py-4 text-center font-bold text-[#101828]">
                                <span>{{ $plan['name'] }}</span>
                                @if ($plan['recommended'] ?? false)
                                    <span class="mt-1 block text-xs font-semibold text-[#7047EB]">Rekomendasi</span>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E7EC]">
                    <tr>
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-semibold text-[#101828]">
                            Jumlah Website
                        </th>
                        @foreach ($plans as $plan)
                            <td class="px-5 py-4 text-center text-[#475467]">{{ $plan['specs']['websites'] }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-semibold text-[#101828]">
                            Penyimpanan NVMe
                        </th>
                        @foreach ($plans as $plan)
                            <td class="px-5 py-4 text-center text-[#475467]">{{ $plan['specs']['nvme'] }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-semibold text-[#101828]">
                            Akun Email
                        </th>
                        @foreach ($plans as $plan)
                            <td class="px-5 py-4 text-center text-[#475467]">{{ $plan['specs']['email'] }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-semibold text-[#101828]">
                            Sertifikat SSL
                        </th>
                        @foreach ($plans as $plan)
                            <td class="px-5 py-4 text-center text-[#475467]">{{ $plan['specs']['ssl'] }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-semibold text-[#101828]">
                            Backup
                        </th>
                        @foreach ($plans as $plan)
                            <td class="px-5 py-4 text-center text-[#475467]">{{ $plan['specs']['backup'] }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
