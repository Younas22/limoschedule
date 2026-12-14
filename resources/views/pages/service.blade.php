@extends('layouts.public')

@push('styles')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'Organization', '@id' => url('/').'#organization', 'name' => 'LimoSchedule', 'url' => url('/'), 'logo' => url('public/logo/logo-dark.png')],
        [
            '@type' => 'Service',
            'name' => $service['name'].' for Limo, Taxi & Chauffeur Companies',
            'serviceType' => $service['name'],
            'description' => $service['meta'],
            'provider' => ['@id' => url('/').'#organization'],
            'areaServed' => 'Worldwide',
            'audience' => ['@type' => 'BusinessAudience', 'audienceType' => 'Limo, black car, taxi and chauffeur companies'],
            'url' => route($slug),
        ],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $service['name'], 'item' => route($slug)],
        ]],
        ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $service['faqs'])],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('no_footer_cta', '1')

@section('content')
@php
    $s  = $service;
    $wa = 'https://wa.me/923460820722?text=' . rawurlencode("Hi, I'm interested in your {$s['name']} service for my transportation business.");
@endphp

{{-- ═════════ HERO ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400"><a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span> <span class="text-slate-200">{{ $s['name'] }}</span></nav>
    </div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-20 lg:pt-14 lg:pb-24 grid lg:grid-cols-[1.15fr_1fr] gap-12 items-center">
        <div class="text-center lg:text-left pop-in">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">{{ $s['eyebrow'] }}</p>
            <h1 class="mt-4 font-extrabold tracking-tight leading-[1.06]" style="font-size: clamp(2.2rem, 1.3rem + 3.2vw, 3.7rem);">
                {{ $s['h1'] }} <span class="text-shine">{{ $s['h1_shine'] }}</span>
            </h1>
            <p class="mt-6 text-[17.5px] leading-relaxed text-slate-300 max-w-xl mx-auto lg:mx-0">{{ $s['lead'] }}</p>
            <div class="mt-9 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="#audit" class="btn-cta btn-primary" style="padding:16px 30px; font-size:16.5px;"><span>Get My Free Audit</span></a>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-white/20 bg-white/5 px-7 py-4 text-[16px] font-semibold text-white hover:bg-white/10 transition">WhatsApp Us</a>
            </div>
            <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 justify-center lg:justify-start text-[14.5px] text-slate-300">
                @foreach($s['proof'] as $p)
                <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Animated illustration (pure HTML/CSS, no stock imagery) --}}
        <div class="relative pop-in" style="animation-delay:.12s" aria-hidden="true">
            <div class="absolute -inset-8 bg-blue-600/25 blur-3xl rounded-full"></div>
            @if($slug === 'google-ads-management')
            <div class="relative rounded-3xl bg-white text-slate-900 p-6 shadow-2xl">
                <div class="flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-[14px] text-slate-600">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <span data-type-target>airport limo service near me</span><span class="w-px h-4 bg-slate-400 animate-pulse"></span>
                </div>
                <div class="mt-5 rounded-2xl border-2 border-blue-600 p-4">
                    <p class="text-[12px] font-bold text-slate-900">Sponsored</p>
                    <p class="mt-1 text-[13px] text-green-700">yourlimo.com</p>
                    <p class="mt-1 text-[18px] font-semibold text-blue-700 leading-snug">Airport Limo Service &ndash; Book Online in 60 Seconds</p>
                    <p class="mt-1 text-[14px] text-slate-600">Fixed fares, professional chauffeurs, 24/7. See your price instantly and book online.</p>
                    <div class="mt-3 flex flex-wrap gap-2 text-[13px] text-blue-700 font-medium"><span class="rounded-full bg-blue-50 px-3 py-1">Get a Fare</span><span class="rounded-full bg-blue-50 px-3 py-1">Our Fleet</span><span class="rounded-full bg-blue-50 px-3 py-1">Call Now</span></div>
                </div>
                <div class="mt-4 space-y-2.5 opacity-60">
                    <div class="h-3 rounded bg-slate-200 w-2/3"></div><div class="h-3 rounded bg-slate-100 w-full"></div><div class="h-3 rounded bg-slate-100 w-5/6"></div>
                </div>
            </div>
            <div class="float-card absolute -right-3 -bottom-6 rounded-2xl bg-white text-slate-900 px-4 py-3 shadow-2xl flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-green-50 text-green-600 flex items-center justify-center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span>
                <div><p class="text-[12px] text-slate-500 leading-none">Conversion tracked</p><p class="text-[14px] font-bold mt-1">Booking from ad &middot; $120</p></div>
            </div>
            @else
            <div class="relative rounded-3xl bg-white text-slate-900 overflow-hidden shadow-2xl">
                <div class="h-44 relative" style="background: linear-gradient(135deg,#E0E7FF,#F1F5F9); background-image: linear-gradient(rgba(148,163,184,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.35) 1px, transparent 1px); background-size: 28px 28px;">
                    <span class="absolute left-[18%] top-[30%] w-3 h-3 rounded-full bg-slate-400"></span>
                    <span class="absolute left-[70%] top-[60%] w-3 h-3 rounded-full bg-slate-400"></span>
                    <span class="absolute left-[46%] top-[38%] -translate-x-1/2 -translate-y-full text-blue-600 float-card">
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a8 8 0 00-8 8c0 6 8 12 8 12s8-6 8-12a8 8 0 00-8-8zm0 11a3 3 0 110-6 3 3 0 010 6z"/></svg>
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[17px] font-bold">Your Limo Company</p>
                            <p class="mt-0.5 flex items-center gap-1 text-[13.5px] text-slate-600"><span class="font-semibold text-slate-900">5.0</span><span class="text-amber-400">★★★★★</span> &middot; Limousine service</p>
                        </div>
                        <span class="rounded-full bg-green-50 text-green-700 text-[12px] font-bold px-2.5 py-1">Top of Google Maps</span>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-[13px] font-semibold text-blue-700 text-center">
                        <span class="rounded-xl bg-blue-50 py-2">Website</span><span class="rounded-xl bg-blue-50 py-2">Directions</span><span class="rounded-xl bg-blue-50 py-2">Call</span>
                    </div>
                </div>
            </div>
            <div class="float-card d2 absolute -left-3 -bottom-6 rounded-2xl bg-white text-slate-900 px-4 py-3 shadow-2xl flex items-center gap-3">
                <span class="live-dot w-2.5 h-2.5 rounded-full bg-green-500 text-green-500"></span>
                <span class="text-[13.5px] font-semibold">“limo near me” &middot; you&rsquo;re on top</span>
            </div>
            <p class="sr-only">Illustration only.</p>
            @endif
        </div>
    </div>
</section>

{{-- ═════════ PAINS ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">The problem</p>
            <h2 class="section-title mt-3">{{ $s['pains_title'] }}</h2>
        </div>
        <div class="mt-12 grid md:grid-cols-3 gap-5">
            @foreach($s['pains'] as $i => $p)
            <div class="card p-7 section-fade" style="transition-delay: {{ $i * .08 }}s">
                <span class="icon-tile !bg-red-50 !text-red-600"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg></span>
                <h3 class="mt-5 text-slate-900 text-[19px] font-bold">{{ $p[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $p[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ DELIVERABLES ═════════ --}}
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">{{ $s['short'] }}, done for you</p>
            <h2 class="section-title mt-3">{{ $s['deliverables_title'] }}</h2>
        </div>
        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($s['deliverables'] as $i => $d)
            <div class="card card-hover p-7 section-fade" style="transition-delay: {{ ($i % 3) * .06 }}s">
                <span class="icon-tile"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['icon'] !!}</svg></span>
                <h3 class="mt-5 text-slate-900 text-[18px] font-bold">{{ $d[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $d[1] }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-10 rounded-2xl bg-white border-2 border-blue-600 p-7 sm:p-8 flex flex-col md:flex-row items-center gap-6 section-fade">
            <img src="{{ asset('public/assets/images/home-showcase/showcase-website.webp') }}" alt="LimoSchedule booking website" width="1024" height="683" class="w-full md:w-64 h-auto" loading="lazy" decoding="async">
            <div class="text-center md:text-left">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">Better together</p>
                <p class="mt-2 text-slate-900 text-[18px] font-semibold leading-snug">{{ $s['combo'] }}</p>
                <a href="{{ route('website-features') }}" class="mt-3 inline-block text-[15px] font-semibold text-blue-600 hover:underline">See the booking website &rarr;</a>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ PROCESS ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">How it works</p>
            <h2 class="section-title mt-3">A simple, transparent process</h2>
        </div>
        <ol class="mt-12 grid md:grid-cols-4 gap-5">
            @foreach($s['steps'] as $i => $st)
            <li class="card p-6 section-fade" style="transition-delay: {{ $i * .06 }}s">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-600 text-white font-bold">{{ $i + 1 }}</span>
                <h3 class="mt-4 text-slate-900 text-[17px] font-bold">{{ $st[0] }}</h3>
                <p class="mt-1.5 text-[15px] text-slate-600">{{ $st[1] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ═════════ FAQ ═════════ --}}
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.8fr] gap-10 lg:gap-16">
        <div class="section-fade lg:sticky lg:top-28 self-start">
            <p class="eyebrow">FAQ</p>
            <h2 class="section-title mt-3">{{ $s['short'] }} questions</h2>
            <p class="section-lead mt-4">Also see our <a href="{{ route($related['slug']) }}" class="font-semibold text-blue-600 hover:underline">{{ $related['name'] }}</a> service.</p>
        </div>
        <div class="section-fade border-t border-slate-200">
            @foreach($s['faqs'] as $i => $f)
            <details class="faq-d" @if($i === 0) open @endif><summary>{{ $f[0] }}</summary><p class="faq-a">{{ $f[1] }}</p></details>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ AUDIT FORM ═════════ --}}
<section id="audit" class="hero-night relative overflow-hidden py-20 lg:py-28 text-white">
    <div class="grid-lines absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.25fr] gap-12 lg:gap-16 items-start">
        <div class="section-fade">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.12em] text-blue-400">Free {{ $s['short'] }} audit</p>
            <h2 class="mt-3 font-extrabold tracking-tight leading-[1.1]" style="font-size: clamp(2rem, 1.3rem + 2.4vw, 3rem);">Find out where your next bookings are hiding.</h2>
            <p class="mt-5 text-[17px] text-slate-300 leading-relaxed">Tell us about your business. We&rsquo;ll review your market and send you a clear, no-obligation plan.</p>
            <ul class="mt-8 space-y-3.5 text-[15.5px] text-slate-200">
                @foreach(['No obligation — keep the plan either way', 'We reply within 4 hours — usually faster', 'Clear pricing before you commit'] as $p)
                <li class="flex gap-3"><svg class="mt-0.5 shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section-fade rounded-3xl bg-white text-slate-900 p-6 sm:p-8 lg:p-10 shadow-2xl">
            <h3 class="text-[22px] font-bold">Request your free audit</h3>
            <form action="{{ route('demo.store') }}" method="POST" class="mt-6 space-y-5" data-service-form>
                @csrf
                @include('partials._antispam', ['hpId' => 'svc', 'tsTheme' => 'light'])
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="contact-label" for="sv_name">Full name <span class="text-blue-600">*</span></label><input id="sv_name" name="name" class="contact-input" autocomplete="name" required></div>
                    <div><label class="contact-label" for="sv_company">Company</label><input id="sv_company" name="company" class="contact-input" autocomplete="organization"></div>
                    <div><label class="contact-label" for="sv_email">Email <span class="text-blue-600">*</span></label><input id="sv_email" type="email" name="email" class="contact-input" autocomplete="email" required></div>
                    <div><label class="contact-label" for="sv_wa">WhatsApp</label><input id="sv_wa" type="tel" name="whatsapp" class="contact-input" autocomplete="tel"></div>
                    <div>
                        <label class="contact-label" for="sv_country">Country <span class="text-blue-600">*</span></label>
                        <select id="sv_country" name="country" class="contact-input contact-select" required>
                            <option value="">Select your country…</option>
                            @foreach($countries as $c)@php $cn = str_replace(['├º', 'Ã§'], 'ç', $c->name); @endphp<option value="{{ $cn }}">{{ $cn }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="contact-label" for="sv_team">Team size <span class="text-blue-600">*</span></label>
                        <select id="sv_team" name="total_employees" class="contact-input contact-select" required>
                            <option value="" disabled selected>Select range…</option>
                            @foreach(['1-5','6-10','11-25','26-50','51-100','100+'] as $t)<option value="{{ $t }}">{{ str_replace('-', ' – ', $t) }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <fieldset>
                    <legend class="contact-label">{{ $s['budget_label'] }} <span class="text-blue-600">*</span></legend>
                    <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($s['budgets'] as $b)
                        <label class="budget-radio-card"><input type="radio" name="budget" value="{{ $s['short'] }}: {{ $b }}" class="sr-only" required><span class="budget-radio-dot"></span><span class="budget-radio-label">{{ $b }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <div>
                    <label class="contact-label" for="sv_msg">Your website & the cities you serve</label>
                    <textarea id="sv_msg" name="message" class="contact-input" rows="3" placeholder="e.g. mylimo.com — Dallas, Fort Worth, DFW airport">[{{ $s['name'] }}] </textarea>
                </div>
                <button type="submit" class="btn-cta btn-primary w-full" style="padding:17px 28px; font-size:16.5px;"><span>Get My Free Audit</span></button>
                <p class="text-center text-[13px] text-slate-500">No spam. <a href="{{ route('privacy-policy') }}" class="underline">Privacy Policy</a>.</p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var el = document.querySelector('[data-type-target]');
    if (!el || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
    var words = ['airport limo service near me', 'black car service dallas', 'chauffeur service london', 'party bus rental tonight'], w = 0, i = 0, del = false;
    setInterval(function () {
        var t = words[w];
        i += del ? -1 : 1;
        el.textContent = t.slice(0, i);
        if (!del && i === t.length) { del = true; i += 12; }
        else if (del && i <= 0) { del = false; w = (w + 1) % words.length; }
    }, 70);
})();
document.querySelectorAll('[data-service-form]').forEach(function (f) {
    f.addEventListener('submit', function () { var b = f.querySelector('button[type=submit]'); b.disabled = true; b.querySelector('span').textContent = 'Sending…'; });
});
</script>
@endpush
