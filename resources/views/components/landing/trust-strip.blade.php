@props(['items'])

<section class="border-y border-[#E4E7EC] bg-[#F8FAFC] py-8">
    <div class="hostara-container">
        <div class="reveal-stagger grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($items as $item)
                <div class="reveal-on-scroll flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#F3EFFF] text-[#7047EB]">
                        <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-[#101828]">{{ $item['label'] }}</p>
                        <p class="mt-0.5 text-sm leading-[20px] text-[#475467]">{{ $item['detail'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
