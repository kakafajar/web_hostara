@props(['plans', 'features', 'brand'])

<section id="pesan" class="bg-[#F8FAFC] py-12 md:py-20">
    <div class="hostara-container">
        <div class="reveal-stagger grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="reveal-on-scroll rounded-[16px] border border-[#E4E7EC] bg-white p-6 md:p-8 lg:col-span-5">
                <h2 class="text-[24px] font-bold leading-[32px] text-[#101828]">
                    Ringkasan Paket Dipilih
                </h2>
                <p class="mt-2 text-sm leading-[22px] text-[#475467]">
                    Perhitungan tarif dilakukan sesuai katalog server saat pengiriman.
                </p>

                <div class="mt-6 rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-medium text-[#475467]">Paket</span>
                        <span class="text-base font-bold text-[#101828]" x-text="currentPlan ? currentPlan.name : '-'"></span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <span class="text-sm font-medium text-[#475467]">Periode</span>
                        <span class="text-sm font-semibold text-[#101828]" x-text="billingCycle === 'yearly' ? 'Tahunan (12 Bulan)' : 'Bulanan'"></span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-[#E4E7EC] pt-3">
                        <span class="text-sm font-semibold text-[#101828]">Estimasi Total</span>
                        <span class="text-xl font-extrabold text-[#7047EB]" x-text="formatIdr(currentTotalAmount)"></span>
                    </div>
                </div>

                <div class="mt-6">
                    <label for="order-plan-select" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                        Ubah Paket
                    </label>
                    <select
                        id="order-plan-select"
                        x-model="selectedPlanSlug"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-base text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                        @foreach ($plans as $plan)
                            <option value="{{ $plan['slug'] }}">{{ $plan['name'] }} (Rp{{ number_format($plan['monthly_price'], 0, ',', '.') }}/bulan)</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4 rounded-[10px] border border-[#E4E7EC] bg-[#F3EFFF]/60 p-4 text-xs leading-[20px] text-[#475467]">
                    Formulir ini mencatat minat pemesanan tahap MVP. Tidak ada pemotongan biaya atau aktivasi otomatis yang dilakukan dari halaman ini.
                </div>
            </div>

            <div class="reveal-on-scroll rounded-[16px] border border-[#E4E7EC] bg-white p-6 md:p-8 lg:col-span-7">
                <h3 class="text-[22px] font-bold leading-[30px] text-[#101828]">
                    Kirim Minat Pemesanan
                </h3>
                <p class="mt-1 text-sm leading-[22px] text-[#475467]">
                    Isi data kontak di bawah ini agar tim {{ $brand['name'] }} dapat menindaklanjuti kebutuhan paket Anda.
                </p>

                <div
                    x-show="!isAuthenticated"
                    class="mt-6 rounded-[12px] border border-[#E4E7EC] bg-[#F8FAFC] p-6"
                >
                    <p class="text-base font-bold text-[#101828]">
                        Login Diperlukan untuk Pemesanan Paket
                    </p>
                    <p class="mt-2 text-sm leading-[22px] text-[#475467]">
                        Untuk keamanan dan pencatatan akun Anda, silakan login atau daftar terlebih dahulu sebelum mengirimkan pemesanan paket
                        <strong class="text-[#101828]" x-text="currentPlan ? currentPlan.name : ''"></strong>.
                    </p>
                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <button
                            type="button"
                            @click="openAuthModal('login', true)"
                            class="btn-primary !min-h-[44px] !px-5 !text-sm"
                        >
                            Login Sekarang
                        </button>
                        <button
                            type="button"
                            @click="openAuthModal('register', true)"
                            class="btn-secondary !min-h-[44px] !px-5 !text-sm"
                        >
                            Daftar Akun Baru
                        </button>
                    </div>
                </div>

                @if (! ($features['lead_storage_enabled'] ?? true))
                    <div x-show="isAuthenticated" x-cloak class="mt-6 rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] p-4 text-sm text-[#475467]">
                        Penyimpanan formulir online sedang dinonaktifkan pada konfigurasi saat ini. Silakan hubungi
                        <a href="mailto:{{ $brand['email'] }}" class="font-semibold text-[#7047EB] underline">{{ $brand['email'] }}</a>.
                    </div>
                @endif

                <form x-show="isAuthenticated" x-cloak @submit.prevent="submitLead()" class="mt-6 space-y-5" novalidate>
                    <div>
                        <label for="lead-name" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Nama Lengkap <span class="text-[#B42318]">*</span>
                        </label>
                        <input
                            id="lead-name"
                            type="text"
                            x-model="leadForm.name"
                            placeholder="Nama lengkap Anda"
                            autocomplete="name"
                            :aria-invalid="Boolean(leadErrors.name).toString()"
                            aria-describedby="lead-name-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="leadErrors.name ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="lead-name-error" x-show="leadErrors.name" x-cloak class="mt-1.5 text-sm font-medium text-[#B42318]" x-text="leadErrors.name"></p>
                    </div>

                    <div>
                        <label for="lead-email" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Alamat Email <span class="text-[#B42318]">*</span>
                        </label>
                        <input
                            id="lead-email"
                            type="email"
                            x-model="leadForm.email"
                            placeholder="email@domainanda.com"
                            autocomplete="email"
                            :aria-invalid="Boolean(leadErrors.email).toString()"
                            aria-describedby="lead-email-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="leadErrors.email ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="lead-email-error" x-show="leadErrors.email" x-cloak class="mt-1.5 text-sm font-medium text-[#B42318]" x-text="leadErrors.email"></p>
                    </div>

                    <div>
                        <label for="lead-domain" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                            Nama Domain (Opsional)
                        </label>
                        <input
                            id="lead-domain"
                            type="text"
                            x-model="leadForm.domain"
                            placeholder="contoh: usahaku.id"
                            autocomplete="off"
                            :aria-invalid="Boolean(leadErrors.domain).toString()"
                            aria-describedby="lead-domain-error"
                            class="min-h-[48px] w-full rounded-[10px] border bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:outline-none"
                            :class="leadErrors.domain ? 'border-[#B42318]' : 'border-[#E4E7EC] focus:border-[#7047EB]'"
                        >
                        <p id="lead-domain-error" x-show="leadErrors.domain" x-cloak class="mt-1.5 text-sm font-medium text-[#B42318]" x-text="leadErrors.domain"></p>
                    </div>

                    <div>
                        <label for="lead-consent" class="flex min-h-[44px] items-start gap-3">
                            <input
                                id="lead-consent"
                                type="checkbox"
                                x-model="leadForm.consent"
                                :aria-invalid="Boolean(leadErrors.consent).toString()"
                                aria-describedby="lead-consent-error"
                                class="mt-1 h-5 w-5 shrink-0 rounded border-[#E4E7EC] text-[#7047EB] focus:ring-[#7047EB]"
                            >
                            <span class="text-sm leading-[22px] text-[#475467]">
                                Saya menyetujui data nama, email, dan pilihan paket dicatat untuk menindaklanjuti minat pemesanan ini.
                            </span>
                        </label>
                        <p id="lead-consent-error" x-show="leadErrors.consent" x-cloak class="mt-1 text-sm font-medium text-[#B42318]" x-text="leadErrors.consent"></p>
                    </div>

                    <div aria-live="polite">
                        <template x-if="leadStatus === 'success'">
                            <div class="flex items-start gap-3 rounded-[10px] border border-[#BBF7D0] bg-[#DCFCE7] p-4">
                                <i data-lucide="check" class="mt-0.5 h-5 w-5 shrink-0 text-[#15803D]"></i>
                                <p class="text-sm font-medium text-[#15803D]" x-text="leadMessage"></p>
                            </div>
                        </template>

                        <template x-if="leadStatus === 'error' && leadMessage">
                            <div role="alert" class="flex items-start gap-3 rounded-[10px] border border-[#FECDCA] bg-[#FEF3F2] p-4">
                                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B42318]"></i>
                                <p class="text-sm font-medium text-[#B42318]" x-text="leadMessage"></p>
                            </div>
                        </template>
                    </div>

                    <button
                        type="submit"
                        class="btn-primary w-full sm:w-auto"
                        :disabled="leadStatus === 'loading'"
                    >
                        <span x-show="leadStatus !== 'loading'">Kirim Minat Pemesanan</span>
                        <span x-show="leadStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                            <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                            <span>Mengirim...</span>
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
