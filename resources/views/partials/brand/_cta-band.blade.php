{{-- Dark brand CTA band. Optional: $ctaTitle, $ctaText --}}
@php $wa = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule.%20Can%20you%20show%20me%20a%20live%20demo%3F'; @endphp
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 py-20 lg:py-24 text-center">
        <h2 class="font-extrabold tracking-tight leading-[1.1]" style="font-size: clamp(2rem, 1.3rem + 2.4vw, 3.1rem);">{!! $ctaTitle ?? 'Stop renting software. <span class="text-shine">Own your booking platform.</span>' !!}</h2>
        <p class="mt-5 text-[17px] text-slate-300 max-w-2xl mx-auto">{{ $ctaText ?? 'Get your branded website, customer, driver and admin panels for a single one-time payment (from ' . \App\Support\Promo::money(\App\Support\Promo::price(999)) . ') — set up for you and live in about 30 minutes.' }}</p>
        <div class="mt-9 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('contact') }}" class="btn-cta btn-primary" style="padding:16px 30px; font-size:16.5px;"><span>Book My Free Demo</span></a>
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-white/20 bg-white/5 px-7 py-4 text-[16px] font-semibold text-white hover:bg-white/10 transition">WhatsApp an Expert</a>
        </div>
        <p class="mt-6 text-[13.5px] text-slate-400">No obligation &middot; We reply within 4 hours &middot; Setup done for you</p>
    </div>
</section>
