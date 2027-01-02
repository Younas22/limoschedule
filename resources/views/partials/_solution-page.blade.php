{{--
    Shared body for all 12 "Solutions" pages.
    Content: app/Support/solutions.php (+ solutions_extra.php, merged in
    PublicController::solutionPage()).
--}}
@php $s = $solution; $fromPrice = 'From ' . \App\Support\Promo::money(\App\Support\Promo::price(999)) . ' one-time'; @endphp

{{-- ═════════ HERO ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400">
            <a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span>
            <a href="{{ route('solutions') }}" class="hover:text-white">Solutions</a> <span class="mx-1.5">/</span>
            <span class="text-slate-200">{{ $s['name'] }}</span>
        </nav>
    </div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-20 lg:pt-12 lg:pb-24 grid lg:grid-cols-[1.1fr_1fr] gap-12 items-center">
        <div class="text-center lg:text-left pop-in">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">{{ $s['eyebrow'] }}</p>
            <h1 class="mt-4 font-extrabold tracking-tight leading-[1.08]" style="font-size: clamp(2rem, 1.3rem + 2.6vw, 3.2rem);">{{ $s['heading'] }}</h1>
            <p class="mt-5 text-[17px] leading-relaxed text-slate-300 max-w-xl mx-auto lg:mx-0">{{ $s['intro'] ?? $s['helps'] }}</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="{{ route('contact') }}" class="btn-cta btn-primary" style="padding:15px 26px; font-size:16px;"><span>{{ $s['cta_label'] }}</span></a>
                <a href="{{ route('demo') }}" class="inline-flex items-center justify-center rounded-[10px] border border-white/20 bg-white/5 px-6 py-[15px] text-[16px] font-semibold text-white hover:bg-white/10 transition">See the live demo</a>
            </div>
            <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 justify-center lg:justify-start text-[14.5px] text-slate-300">
                @foreach([$fromPrice, 'No monthly fees', 'Setup done for you'] as $p)
                <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
        </div>
        <div class="relative max-w-md mx-auto lg:max-w-none w-full pop-in" style="animation-delay:.12s">
            <div class="absolute -inset-8 bg-blue-600/25 blur-3xl rounded-full" aria-hidden="true"></div>
            @if($s['image'])
                <div class="relative rounded-2xl overflow-hidden aspect-[4/3] border border-white/10 shadow-2xl">
                    <img src="{{ asset($s['image']) }}" alt="{{ $s['image_alt'] }}" width="1448" height="1086" class="w-full h-full object-cover" loading="eager" fetchpriority="high" decoding="async">
                </div>
            @else
                <img src="{{ asset('public/assets/images/home-showcase/showcase-website.webp') }}" alt="{{ $s['name'] }} booking website built with LimoSchedule" width="1024" height="683" class="relative w-full h-auto drop-shadow-2xl" loading="eager" fetchpriority="high" decoding="async">
            @endif
            <div class="float-card absolute -left-3 bottom-6 rounded-2xl bg-white text-slate-900 px-4 py-3 shadow-2xl hidden sm:flex items-center gap-3" aria-hidden="true">
                <span class="live-dot w-2.5 h-2.5 rounded-full bg-green-500 text-green-500"></span>
                <span class="text-[13.5px] font-semibold">New booking received &middot; paid online</span>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ CHALLENGE → SOLUTION ═════════ --}}
<section class="py-16 lg:py-24 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-5">
        <div class="card p-8">
            <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-slate-400">The challenge</p>
            <h2 class="mt-3 text-slate-900 text-2xl font-bold">{{ $s['challenge'] }}</h2>
            @if(!empty($s['pains']))
            <ul class="mt-6 space-y-3 text-[15.5px] text-slate-600 check-list check-muted">
                @foreach($s['pains'] as $p)<li>{{ $p }}</li>@endforeach
            </ul>
            @endif
        </div>
        <div class="card p-8 border-2 !border-blue-600">
            <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">How LimoSchedule helps</p>
            <h2 class="mt-3 text-slate-900 text-2xl font-bold">{{ $s['helps'] }}</h2>
            <ul class="mt-6 space-y-3 text-[15.5px] text-slate-700 check-list">
                <li>Branded booking website with live fare quotes</li>
                <li>Customer, driver and admin panels in one platform</li>
                <li>Stripe &amp; PayPal payments built in</li>
                <li>{{ $fromPrice }} &mdash; no monthly or per-booking fees</li>
            </ul>
        </div>
    </div>
</section>

@if(!empty($s['workflow']))
{{-- ═════════ HOW A BOOKING WORKS ═════════ --}}
<section class="py-16 lg:py-24">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="eyebrow">How it works</p>
            <h2 class="section-title mt-3">How a booking works for {{ strtolower($s['name']) }}</h2>
        </div>
        <ol class="mt-12 grid md:grid-cols-3 gap-5">
            @foreach($s['workflow'] as $i => $step)
            <li class="card p-7">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-600 text-white font-bold">{{ $i + 1 }}</span>
                <h3 class="mt-5 text-slate-900 text-[18px] font-bold">{{ $step[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $step[1] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

@if(!empty($s['features']))
{{-- ═════════ FEATURES ═════════ --}}
<section class="py-16 lg:py-24 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="eyebrow">Features</p>
            <h2 class="section-title mt-3">Built for {{ strtolower($s['name']) }}</h2>
        </div>
        <div class="mt-12 grid sm:grid-cols-2 gap-5">
            @foreach($s['features'] as $f)
            <div class="card p-7 flex gap-4">
                <span class="icon-tile"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg></span>
                <div>
                    <h3 class="text-slate-900 text-[18px] font-bold">{{ $f[0] }}</h3>
                    <p class="mt-1.5 text-[15.5px] leading-relaxed text-slate-600">{{ $f[1] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @if(!empty($s['scenario']))
        <figure class="mt-8 rounded-2xl bg-white border border-slate-200 p-7 sm:p-9">
            <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">Example</p>
            <blockquote class="mt-3 text-slate-700 text-[17px] leading-relaxed">{{ $s['scenario'] }}</blockquote>
        </figure>
        @endif
        <p class="mt-8 text-center text-[15px] text-slate-600">
            See every capability on the <a href="{{ route('features') }}" class="font-semibold text-blue-600 hover:underline">features page</a>
            or the <a href="{{ route('website-features') }}" class="font-semibold text-blue-600 hover:underline">booking website</a>,
            <a href="{{ route('driver-panel-features') }}" class="font-semibold text-blue-600 hover:underline">driver panel</a> and
            <a href="{{ route('admin-panel-features') }}" class="font-semibold text-blue-600 hover:underline">admin panel</a> in detail.
        </p>
    </div>
</section>
@endif

{{-- ═════════ PRICING STRIP ═════════ --}}
<section class="py-16 lg:py-20">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-blue-600 px-7 py-9 sm:px-10 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div>
                <p class="text-white text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $fromPrice }}. No monthly fees.</p>
                <p class="mt-2 text-blue-100 text-[15.5px]">The complete platform for {{ strtolower($s['name']) }} &mdash; website, customer, driver and admin panels.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3.5 text-[15px] font-semibold text-blue-700 hover:bg-blue-50">Get started</a>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-[10px] border border-white/40 px-6 py-3.5 text-[15px] font-semibold text-white hover:bg-white/10">See pricing</a>
            </div>
        </div>
    </div>
</section>

@if(!empty($s['faqs']))
{{-- ═════════ FAQ ═════════ --}}
<section class="pb-16 lg:pb-24">
    <div class="max-w-3xl mx-auto px-5 sm:px-6 lg:px-8">
        <h2 class="section-title text-center">{{ $s['name'] }} questions</h2>
        <div class="mt-8 border-t border-slate-200">
            @foreach($s['faqs'] as $i => $faq)
            <details class="faq-d" @if($i === 0) open @endif>
                <summary>{{ $faq['q'] }}</summary>
                <p class="faq-a">{{ $faq['a'] }}</p>
            </details>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($s['related_items']))
{{-- ═════════ RELATED SOLUTIONS ═════════ --}}
<section class="py-16 lg:py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <h2 class="text-slate-900 text-2xl font-bold">Related solutions</h2>
            <a href="{{ route('solutions') }}" class="text-[15px] font-semibold text-blue-600 hover:underline">See all 12 solutions &rarr;</a>
        </div>
        <div class="mt-6 grid md:grid-cols-3 gap-5">
            @foreach($s['related_items'] as $r)
            <a href="{{ route($r['slug']) }}" class="card card-hover p-6 group">
                <h3 class="text-slate-900 text-[17px] font-bold group-hover:text-blue-600">{{ $r['name'] }}</h3>
                <p class="mt-2 text-[15px] text-slate-600">{{ $r['text'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.brand._cta-band', ['ctaTitle' => 'Ready to automate your <span class="text-shine">'.e(strtolower($s['name'])).' business?</span>'])
