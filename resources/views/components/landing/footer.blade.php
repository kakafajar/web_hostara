@props(['brand'])

<footer class="bg-[#101828] py-12 text-white md:py-16" @keydown.escape.window="closeLegalModal()">
    <div class="hostara-container">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xl font-extrabold tracking-tight text-white">{{ $brand['name'] }}</p>
                <p class="mt-3 text-sm leading-[22px] text-[#D0D5DD]">
                    {{ $brand['tagline'] }}. Halaman MVP untuk pengenalan paket shared hosting dan pencatatan minat pemesanan.
                </p>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Produk</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-[#D0D5DD]">
                    <li><a href="#hosting" class="hover:text-white">Paket Shared Hosting</a></li>
                    <li><a href="#perbandingan" class="hover:text-white">Perbandingan Paket</a></li>
                    <li><a href="#domain" class="hover:text-white">Pencarian Domain</a></li>
                    <li><a href="#fitur" class="hover:text-white">Fitur Layanan</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Bantuan</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-[#D0D5DD]">
                    <li><a href="#faq" class="hover:text-white">Pertanyaan Umum (FAQ)</a></li>
                    <li><a href="#pesan" class="hover:text-white">Formulir Minat</a></li>
                    <li>
                        <a href="mailto:{{ $brand['email'] }}" class="hover:text-white">
                            {{ $brand['email'] }}
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Legal & Kebijakan</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-[#D0D5DD]">
                    <li>
                        <button
                            type="button"
                            @click="openLegalModal('Kebijakan Privasi MVP', 'Data nama, alamat email, pilihan paket, dan domain opsional yang Anda kirimkan melalui formulir minat hanya digunakan untuk menindaklanjuti permintaan informasi atau pemesanan paket Hostara. Halaman ini tidak mengumpulkan data kartu kredit atau pembayaran.')"
                            class="text-left hover:text-white"
                        >
                            Kebijakan Privasi
                        </button>
                    </li>
                    <li>
                        <button
                            type="button"
                            @click="openLegalModal('Ketentuan Layanan MVP', 'Seluruh harga dan spesifikasi paket pada tahap MVP bersifat simulasi awal hingga dikonfirmasi secara resmi saat peluncuran sistem billing. Pengiriman formulir minat belum merupakan aktivasi hosting atau tagihan lunas.')"
                            class="text-left hover:text-white"
                        >
                            Ketentuan Layanan MVP
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-white/15 pt-6 text-xs text-[#98A2B3]">
            <p>&copy; {{ date('Y') }} {{ $brand['name'] }}. Seluruh hak cipta dilindungi.</p>
        </div>
    </div>

    <div
        x-show="legalModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="legal-modal-title"
        class="hostara-modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-[#101828]/70 p-4"
        @click.self="closeLegalModal()"
    >
        <div class="hostara-modal-panel w-full max-w-[520px] rounded-[16px] bg-white p-6 text-[#101828] shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <h3 id="legal-modal-title" class="text-lg font-bold text-[#101828]" x-text="legalModalTitle"></h3>
                <button
                    type="button"
                    @click="closeLegalModal()"
                    aria-label="Tutup dialog"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#475467] hover:bg-[#F8FAFC]"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <p class="mt-4 text-sm leading-[22px] text-[#475467]" x-text="legalModalContent"></p>
            <div class="mt-6 flex justify-end">
                <button type="button" @click="closeLegalModal()" class="btn-primary !min-h-[44px] !px-5 !text-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</footer>
