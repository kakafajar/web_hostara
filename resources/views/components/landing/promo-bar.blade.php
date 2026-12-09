@props(['features'])

@if (($features['promo_active'] ?? false) && ! empty($features['promo_text']))
    <div class="min-h-[36px] bg-[#4C2DB0] px-4 py-2 text-center text-sm font-medium text-white">
        <div class="hostara-container flex flex-wrap items-center justify-center gap-2">
            <span>{{ $features['promo_text'] }}</span>
            <a href="#hosting" class="underline decoration-white/80 underline-offset-4 hover:text-white/90">
                Lihat Paket
            </a>
        </div>
    </div>
@endif
