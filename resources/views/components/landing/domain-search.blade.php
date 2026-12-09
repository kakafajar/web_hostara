@props(['tlds'])

<section id="domain" class="bg-white py-12 md:py-16">
    <div class="hostara-container">
        <div class="reveal-on-scroll rounded-[16px] border border-[#E4E7EC] bg-white p-6 shadow-[0_8px_28px_rgba(16,24,40,0.07)] md:p-8">
            <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="text-[24px] font-bold leading-[32px] text-[#101828] md:text-[28px] md:leading-[36px]">
                        Temukan domain untuk website Anda
                    </h2>
                    <p class="mt-1 text-sm leading-[22px] text-[#475467]">
                        Masukkan nama domain yang diinginkan untuk memeriksa status integrasi registrar.
                    </p>
                </div>
            </div>

            <form @submit.prevent="checkDomain()" class="mt-6 grid grid-cols-1 gap-3 md:grid-cols-12 md:items-end" novalidate>
                <div class="md:col-span-6">
                    <label for="domain-name-input" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                        Nama Domain
                    </label>
                    <input
                        id="domain-name-input"
                        type="text"
                        x-model="domainName"
                        placeholder="contoh: usahaku"
                        autocomplete="off"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-base text-[#101828] placeholder:text-[#667085] focus:border-[#7047EB] focus:outline-none"
                    >
                </div>

                <div class="md:col-span-3">
                    <label for="domain-tld-select" class="mb-1.5 block text-sm font-semibold text-[#101828]">
                        Ekstensi
                    </label>
                    <select
                        id="domain-tld-select"
                        x-model="domainExtension"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E7EC] bg-white px-4 text-base text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                        @foreach ($tlds as $tld)
                            <option value="{{ $tld }}">{{ $tld }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <button
                        type="submit"
                        class="btn-primary w-full"
                        :disabled="domainStatus === 'loading'"
                    >
                        <span x-show="domainStatus !== 'loading'" class="inline-flex items-center gap-2">
                            <i data-lucide="search" class="h-4 w-4"></i>
                            <span>Cek Domain</span>
                        </span>
                        <span x-show="domainStatus === 'loading'" x-cloak class="inline-flex items-center gap-2">
                            <i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i>
                            <span>Memeriksa...</span>
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-4" aria-live="polite">
                <template x-if="domainStatus === 'idle'">
                    <p class="text-sm text-[#475467]">
                        Status pencarian: siap memeriksa nama domain pilihan Anda.
                    </p>
                </template>

                <template x-if="domainStatus === 'not_configured'">
                    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-[#4F46E5]"></i>
                            <div>
                                <p class="text-sm font-semibold text-[#101828]">
                                    Integrasi Registrar Belum Terhubung
                                </p>
                                <p class="mt-0.5 text-sm text-[#475467]" x-text="domainMessage"></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="useCheckedDomainInOrder()"
                            class="btn-secondary !min-h-[44px] shrink-0 !px-4 !text-sm"
                        >
                            Cantumkan di Form Minat
                        </button>
                    </div>
                </template>

                <template x-if="domainStatus === 'available'">
                    <div class="flex items-start gap-3 rounded-[10px] border border-[#BBF7D0] bg-[#DCFCE7] p-4">
                        <i data-lucide="check" class="mt-0.5 h-5 w-5 shrink-0 text-[#15803D]"></i>
                        <p class="text-sm font-medium text-[#15803D]" x-text="domainMessage"></p>
                    </div>
                </template>

                <template x-if="domainStatus === 'unavailable' || domainStatus === 'error'">
                    <div role="alert" class="flex items-start gap-3 rounded-[10px] border border-[#FECDCA] bg-[#FEF3F2] p-4">
                        <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B42318]"></i>
                        <p class="text-sm font-medium text-[#B42318]" x-text="domainMessage"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>
