{!! view_render_event('laravel-store.shop.layout.features.before') !!}

<style>
    @keyframes marquee-scroll {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .marquee-inner {
        display: flex;
        width: max-content;
        animation: marquee-scroll 30s linear infinite;
    }

    .marquee-inner:hover {
        animation-play-state: paused;
    }
</style>

{{-- ══════════════════════════════════════════
PAYMENT BANNER — "ادفع بالطريقة اللي تناسبك"
══════════════════════════════════════════ --}}
<div class="max-w-[1400px] mx-auto px-6 md:px-16 mt-12" dir="rtl">
    <div class="py-20 md:py-24 px-8 flex flex-col items-center shadow-xl mx-6 md:mx-12"
        style="background-color: #17253A; border-radius: 24px; gap: 1rem; padding-top: 2rem; padding-bottom: 2rem; margin: 0 2.5rem;  ">
        <h2 class="text-white text-3xl md:text-4xl font-black text-center m-0"
            style="font-family: 'Tajawal', 'Cairo', sans-serif; font-weight: 900;">
            ادفع بالطريقة اللي تناسبك
        </h2>
        <div class="flex items-center justify-center" style="display: flex; gap: 1rem; align-items: center;">
            {{-- Image 3 --}}
            <div
                class="w-12 h-12 md:w-14 md:h-14 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden p-1.5">
                <img src="/storage/mada.png" alt="Payment 3" class="w-full h-full object-contain"
                    onerror="this.style.display='none'">
            </div>
            {{-- Image 2 --}}
            <div
                class="w-12 h-12 md:w-14 md:h-14 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden p-1.5">
                <img src="/storage/visa.png" alt="Payment 2" class="w-full h-full object-contain"
                    onerror="this.style.display='none'">
            </div>
            {{-- Image 1 --}}
            <div
                class="w-12 h-12 md:w-14 md:h-14 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden p-1.5">
                <img src="/storage/mastercard.png" alt="Payment 1" class="w-full h-full object-contain"
                    onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</div>

{!! view_render_event('laravel-store.shop.layout.features.after') !!}