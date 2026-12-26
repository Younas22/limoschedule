@extends('layouts.public')

@push('styles')
<link rel="preload" as="image" href="{{ asset('public/assets/images/home-showcase/showcase-admin.webp') }}" imagesrcset="{{ asset('public/assets/images/home-showcase/showcase-admin-640.webp') }} 640w, {{ asset('public/assets/images/home-showcase/showcase-admin.webp') }} 1024w" imagesizes="(min-width: 1024px) 560px, 92vw" fetchpriority="high">
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@graph": [
        {
            "@@type": "Organization",
            "@@id": "{{ url('/') }}#organization",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "logo": "{{ url('public/logo/logo-dark.png') }}",
            "email": "support@limoschedule.com",
            "contactPoint": {
                "@@type": "ContactPoint",
                "contactType": "sales",
                "email": "support@limoschedule.com",
                "telephone": "+923460820722",
                "availableLanguage": ["English"]
            }
        },
        {
            "@@type": "WebSite",
            "@@id": "{{ url('/') }}#website",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "inLanguage": "en",
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "WebPage",
            "@@id": "{{ url('/') }}#webpage",
            "url": "{{ url('/') }}",
            "name": "{{ $seo['title'] }}",
            "description": "{{ $seo['description'] }}",
            "isPartOf": { "@@id": "{{ url('/') }}#website" },
            "about": { "@@id": "{{ url('/') }}#software" },
            "primaryImageOfPage": "{{ url('public/assets/images/hero/hero-fleet-lineup.jpg') }}",
            "inLanguage": "en"
        },
        {
            "@@type": "SoftwareApplication",
            "@@id": "{{ url('/') }}#software",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "applicationCategory": "BusinessApplication",
            "applicationSubCategory": "Limo, taxi and chauffeur booking software",
            "operatingSystem": "Web",
            "image": "{{ url('public/assets/images/hero/hero-fleet-lineup.jpg') }}",
            "description": "White-label transportation booking software with a booking website, customer panel, driver panel and admin dashboard.",
            "featureList": "Online booking website, Customer panel, Driver panel, Admin dashboard, Fare calculator, Live flight tracking, Stripe and PayPal payments, Google Maps integration, 30+ languages, Multi-currency, Browser push notifications",
            "offers": {
                "@@type": "Offer",
                "price": "{{ \App\Support\Promo::price(999) }}",
                "priceCurrency": "USD",@if(\App\Support\Promo::active())
                "priceValidUntil": "{{ \App\Support\Promo::endsAt()->toDateString() }}",@endif
                "availability": "https://schema.org/InStock",
                "url": "{{ route('pricing') }}"
            },
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "FAQPage",
            "mainEntity": [
                @foreach($faqs as $i => $faq)
                { "@@type": "Question", "name": @json($faq[0]), "acceptedAnswer": { "@@type": "Answer", "text": @json($faq[1]) } }@if(!$loop->last),@endif
                @endforeach
            ]
        }
    ]
}
</script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" media="print" onload="this.media='all'">
<style>
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single { background:#fff !important; border:1px solid #CBD5E1 !important; border-radius:10px !important; height:46px !important; display:flex !important; align-items:center !important; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color:#0F172A !important; line-height:46px !important; padding-left:14px !important; font-size:15px !important; }
    .select2-container--default .select2-selection--single .select2-selection__placeholder { color:#64748B !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height:46px !important; right:10px !important; }
    .select2-container--open .select2-selection--single { border-color:#2563EB !important; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
    .select2-dropdown { border:1px solid #E2E8F0 !important; border-radius:10px !important; box-shadow:0 20px 50px rgba(15,23,42,.12) !important; overflow:hidden; }
    .select2-search--dropdown .select2-search__field { border:1px solid #CBD5E1 !important; border-radius:8px !important; padding:8px 10px !important; font-size:14px !important; }
    .select2-results__option { font-size:14px !important; padding:8px 14px !important; color:#334155; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background:#EFF6FF !important; color:#1D4ED8 !important; }

    /* product tour tabs */
    .tour-tab { border:1px solid #E2E8F0; background:#fff; color:#334155; }
    .tour-tab[aria-selected="true"] { background:#0F172A; color:#fff; border-color:#0F172A; box-shadow: 0 10px 24px -12px rgba(15,23,42,.6); }
    .tour-panel { display:none; } .tour-panel.is-active { display:grid; animation: popin .5s ease both; }

    /* savings calculator */
    input[type=range].calc { -webkit-appearance:none; appearance:none; width:100%; height:8px; border-radius:9999px; background: linear-gradient(90deg,#2563EB var(--p,40%),#E2E8F0 var(--p,40%)); outline:none; }
    input[type=range].calc::-webkit-slider-thumb { -webkit-appearance:none; width:26px; height:26px; border-radius:50%; background:#fff; border:3px solid #2563EB; box-shadow:0 4px 12px rgba(37,99,235,.4); cursor:pointer; }
    input[type=range].calc::-moz-range-thumb { width:22px; height:22px; border-radius:50%; background:#fff; border:3px solid #2563EB; cursor:pointer; }

    /* mobile sticky CTA */
    .sticky-cta { transform: translateY(120%); transition: transform .3s ease; }
    .sticky-cta.show { transform: none; }

</style>
@endpush

@section('no_footer_cta', '1')

@section('content')
@php
    $promoOn  = \App\Support\Promo::active();
    $promoPct = \App\Support\Promo::percent();
    $promoS   = \App\Support\Promo::money(\App\Support\Promo::price(999));
    $waClaim  = \App\Support\Promo::wa($promoOn ? "Hi! I want to claim the {$promoPct}% OFF offer on LimoSchedule. Can you show me how it works?" : "Hi! I'm interested in LimoSchedule. Can I talk to an expert?");
    $waExpert = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule%27s%20white-label%20chauffeur%20platform.%20Can%20I%20talk%20to%20an%20expert%3F';
@endphp

{{-- ═════════════════════════ HERO — brand night drive ═════════════════════════ --}}
<section id="hero" class="hero-night relative overflow-hidden text-white">
    <div class="grid-lines absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <span class="streak" style="top:22%; width:220px; animation-delay:0s"></span>
        <span class="streak red" style="top:38%; width:160px; animation-delay:1.8s; animation-duration:7s"></span>
        <span class="streak" style="top:61%; width:280px; animation-delay:3.2s; animation-duration:5s"></span>
        <span class="streak red" style="top:78%; width:190px; animation-delay:.9s; animation-duration:8s"></span>
        <span class="streak" style="top:88%; width:140px; animation-delay:4.4s; animation-duration:6.5s"></span>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-14 pb-20 sm:pt-20 lg:pt-24 lg:pb-28">
        <div class="grid lg:grid-cols-[1.05fr_1fr] gap-14 lg:gap-8 items-center">
            <div class="text-center lg:text-left pop-in">
                <a href="#pricing" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 pl-1.5 pr-3.5 py-1 text-[13px] text-blue-100 hover:bg-white/10 transition" data-cta="hero-badge">
                    @if($promoOn)
                    <span class="rounded-full bg-red-600 px-2 py-0.5 text-[11.5px] font-bold text-white">{{ $promoPct }}% OFF</span>
                    Half price on every package until {{ \App\Support\Promo::endsAt()->format('j M') }} &middot; Starter now {{ $promoS }}
                    @else
                    <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[11.5px] font-bold text-white">NEW</span>
                    New: live flight tracking &middot; packages from $999
                    @endif
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </a>

                <h1 class="mt-7 font-extrabold tracking-tight leading-[1.06]">
                    <span class="block text-slate-200" style="font-size: clamp(1.5rem, 1rem + 1.6vw, 2.2rem);">Limo, Taxi &amp; Chauffeur Booking Software</span>
                    <span class="block mt-2 text-shine" style="font-size: clamp(2.5rem, 1.3rem + 3.6vw, 3.9rem);">Your Brand.<br>Pay Once.</span>
                </h1>

                <p class="mt-6 text-[17.5px] sm:text-lg leading-relaxed text-slate-300 max-w-xl mx-auto lg:mx-0">
                    Stop losing rides to missed calls and WhatsApp chaos. Get your own booking website, customer app, driver app and admin dashboard &mdash; <strong class="text-white">live in about 30 minutes</strong>, under your brand, for a one-time payment from <strong class="text-white">@include('partials._price', ['amount' => 999])</strong>. $0 per ride, forever.
                </p>

                <div class="mt-9 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ $waClaim }}" target="_blank" rel="noopener" class="btn-cta inline-flex items-center justify-center gap-2 rounded-[10px] bg-green-600 hover:bg-green-700 text-white font-bold shadow-lg shadow-green-900/30 transition" style="padding: 16px 30px; font-size: 16.5px;" data-cta="hero-claim">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                        <span>{{ $promoOn ? 'Claim '.$promoPct.'% Off on WhatsApp' : 'WhatsApp an Expert' }}</span>
                    </a>
                    <a href="#contact" class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-white/20 bg-white/5 px-7 py-4 text-[16px] font-semibold text-white hover:bg-white/10 transition" data-cta="hero-demo">
                        Book My Free Demo
                    </a>
                </div>
                @if($promoOn)
                <p class="mt-4 text-[13.5px] text-slate-400 flex flex-wrap items-center gap-2 justify-center lg:justify-start">Offer ends in
                    <span class="promo-cd" data-countdown="{{ \App\Support\Promo::endsAt()->toIso8601String() }}"><span><b data-d>00</b>d</span><span><b data-h>00</b>h</span><span><b data-m>00</b>m</span><span><b data-s>00</b>s</span></span>
                </p>
                @endif

                <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 justify-center lg:justify-start text-[14px] text-slate-300">
                    <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>Setup done for you</li>
                    <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>0% commission per ride</li>
                    <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>Reply within 4 hours</li>
                </ul>
            </div>

            {{-- Product visual with live, animated booking cards --}}
            <div class="relative">
                <div class="absolute -inset-10 bg-blue-600/25 blur-3xl rounded-full pointer-events-none" aria-hidden="true"></div>
                <img src="{{ asset('public/assets/images/home-showcase/showcase-admin.webp') }}"
                     srcset="{{ asset('public/assets/images/home-showcase/showcase-admin-640.webp') }} 640w, {{ asset('public/assets/images/home-showcase/showcase-admin.webp') }} 1024w" sizes="(min-width: 1024px) 560px, 92vw"
                     alt="LimoSchedule admin dashboard with live dispatch map, bookings and revenue"
                     width="1024" height="683" class="relative w-full h-auto drop-shadow-2xl" loading="eager" fetchpriority="high" decoding="async">

                <div class="float-card absolute -left-2 sm:-left-6 top-[8%] w-[250px] rounded-2xl bg-white text-slate-900 p-3.5 shadow-2xl hidden sm:block" aria-hidden="true">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg></span>
                        <div class="min-w-0">
                            <p class="text-[12px] text-slate-500 leading-none whitespace-nowrap">New booking &middot; just now</p>
                            <p class="text-[13.5px] font-bold mt-1 truncate" data-rotate-booking>JFK &rarr; Manhattan</p>
                        </div>
                        <span class="ml-auto text-[13px] font-bold text-green-600" data-rotate-fare>$120</span>
                    </div>
                </div>

                <div class="float-card d2 absolute -right-2 sm:-right-4 top-[46%] w-[200px] rounded-2xl bg-white text-slate-900 p-3.5 shadow-2xl hidden sm:block" aria-hidden="true">
                    <p class="text-[12px] text-slate-500">Revenue this month</p>
                    <p class="text-[22px] font-extrabold tracking-tight mt-0.5">$<span data-count-to="24580">24,580</span></p>
                    <p class="text-[12px] font-semibold text-green-600">&uarr; paid via Stripe &amp; PayPal</p>
                </div>

                <div class="float-card d3 absolute left-[12%] -bottom-4 rounded-full bg-white text-slate-900 pl-2 pr-4 py-2 shadow-2xl hidden sm:flex items-center gap-2.5" aria-hidden="true">
                    <span class="live-dot w-2.5 h-2.5 rounded-full bg-green-500 text-green-500"></span>
                    <span class="text-[13px] font-semibold">Driver assigned &middot; on the way</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Value strip --}}
    <div class="relative border-t border-white/10 bg-white/[.03]">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-7 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div><p class="text-3xl sm:text-4xl font-extrabold">$<span data-count-to="{{ \App\Support\Promo::price(999) }}">{{ \App\Support\Promo::price(999) }}</span></p><p class="mt-1 text-[13.5px] text-slate-400">{{ $promoOn ? $promoPct.'% off · one-time starting price' : 'one-time, starting price' }}</p></div>
            <div><p class="text-3xl sm:text-4xl font-extrabold"><span data-count-to="4">4</span> apps</p><p class="mt-1 text-[13.5px] text-slate-400">website, customer, driver, admin</p></div>
            <div><p class="text-3xl sm:text-4xl font-extrabold">~<span data-count-to="30">30</span> min</p><p class="mt-1 text-[13.5px] text-slate-400">to go live</p></div>
            <div><p class="text-3xl sm:text-4xl font-extrabold"><span data-count-to="0">0</span>%</p><p class="mt-1 text-[13.5px] text-slate-400">commission on your rides</p></div>
        </div>
    </div>
</section>

{{-- ═════════════════════════ FEATURE MARQUEE ═════════════════════════ --}}
<section aria-label="Built-in features" class="border-b border-slate-200 bg-white py-5">
    <div class="marquee overflow-hidden">
        <div class="marquee-track text-[15px] font-semibold text-slate-500">
            @for($r = 0; $r < 2; $r++)
                @foreach(['Online booking website','Live fare calculator','Stripe & PayPal','Google Maps','Driver app','Customer portal','Admin dashboard','Push notifications','Live flight tracking','30+ languages','Multi-currency','Coupon codes','PDF invoices','AI voice agent','100% white-label'] as $chip)
                <span class="inline-flex items-center gap-2 whitespace-nowrap" @if($r) aria-hidden="true" @endif>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#2563EB" aria-hidden="true"><path d="M12 2l2.4 6.6L21 10l-5 4.6L17.4 21 12 17.4 6.6 21 8 14.6 3 10l6.6-1.4L12 2z"/></svg>{{ $chip }}
                </span>
                @endforeach
            @endfor
        </div>
    </div>
</section>

{{-- ═════════════════════════ PROBLEM ═════════════════════════ --}}
<section id="what-is-limoschedule" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center section-fade">
            <p class="eyebrow">Sound familiar?</p>
            <h2 class="section-title mt-3">Every missed call is a ride your competitor gets.</h2>
            <p class="section-lead mt-4">Most limo, taxi and chauffeur businesses still run on phone calls, WhatsApp and spreadsheets. It works &mdash; until it costs you customers.</p>
        </div>

        <div class="mt-14 grid md:grid-cols-3 gap-5">
            @foreach([
                ['Bookings slip through the cracks', 'Calls after hours go unanswered and messages get buried. Customers simply book someone else.', '<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/><path d="M17 2l5 5M22 2l-5 5"/>'],
                ['Quotes take too long', 'Working out every price by hand means slow replies and inconsistent fares — and lost trust.', '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>'],
                ['Software rent never ends', 'Monthly SaaS fees, per-driver charges and commissions grow every time your business does.', '<path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>'],
            ] as $i => $pain)
            <div class="card p-7 section-fade" style="transition-delay: {{ $i * .08 }}s">
                <span class="icon-tile !bg-red-50 !text-red-600"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $pain[2] !!}</svg></span>
                <h3 class="mt-5 text-slate-900 text-[19px] font-bold">{{ $pain[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $pain[1] }}</p>
            </div>
            @endforeach
        </div>

        <div class="mt-10 rounded-2xl bg-slate-950 text-white p-8 sm:p-10 grid lg:grid-cols-[1fr_auto] gap-6 items-center section-fade">
            <div>
                <p class="text-[13px] font-bold uppercase tracking-[0.12em] text-blue-400">The fix</p>
                <p class="mt-2 text-2xl sm:text-[28px] font-extrabold tracking-tight leading-snug">LimoSchedule takes bookings, prices rides, collects payment and sends trips to drivers &mdash; automatically, 24/7, under your brand.</p>
            </div>
            <a href="{{ route('demo') }}" class="btn-cta btn-primary shrink-0" style="padding: 15px 26px;"><span>See it in action</span></a>
        </div>
    </div>
</section>

{{-- ═════════════════════════ PRODUCT TOUR (tabs) ═════════════════════════ --}}
<section id="platform-modules" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">One platform, four apps</p>
            <h2 class="section-title mt-3">Everything you need to run your business &mdash; already built</h2>
            <p class="section-lead mt-4">Your website, your customers, your drivers and your office, connected in real time.</p>
        </div>

        @php
            $tour = [
                ['website', 'Booking Website', 'showcase-website.webp', 'Turn website visitors into paid bookings', 'A fast, branded booking site that quotes a live fare and takes payment on the spot — even at 2 AM.', ['One-way, round-trip, hourly & airport rides', 'Live fare quote before checkout', 'Stripe & PayPal payments', 'Coupon codes and multi-currency'], 'website-features'],
                ['customer', 'Customer Panel', 'showcase-customer.webp', 'Give clients a 5-star, self-service experience', 'Customers book again in seconds, follow their driver and download invoices — without calling your office.', ['Upcoming rides and trip history', 'Driver tracking', 'Payments and PDF invoices', 'Works on any phone'], 'customer-panel-features'],
                ['driver', 'Driver Panel', 'showcase-driver.webp', 'Drivers always know the next job', 'Assigned trips land straight on the driver’s phone with every detail. No more calls, no more mix-ups.', ['Assigned trips with pickup & drop-off', 'One-tap status updates', 'Earnings overview', 'Google Maps addresses'], 'driver-panel-features'],
                ['admin', 'Admin Dashboard', 'showcase-admin.webp', 'Run the whole operation from one screen', 'See every booking, driver, vehicle and payment in one place — and make decisions with real numbers.', ['Bookings, dispatch & fleet', 'Pricing rules and surge pricing', 'Revenue reports', 'Team access with roles'], 'admin-panel-features'],
            ];
        @endphp

        <div class="mt-12 flex flex-wrap justify-center gap-2.5" role="tablist" aria-label="Product tour">
            @foreach($tour as $i => $t)
            <button type="button" role="tab" id="tab-{{ $t[0] }}" aria-controls="panel-{{ $t[0] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" class="tour-tab rounded-full px-5 py-2.5 text-[15px] font-semibold transition" data-tab="{{ $t[0] }}">{{ $t[1] }}</button>
            @endforeach
        </div>

        <div class="mt-10">
            @foreach($tour as $i => $t)
            <div id="panel-{{ $t[0] }}" role="tabpanel" aria-labelledby="tab-{{ $t[0] }}" class="tour-panel {{ $i === 0 ? 'is-active' : '' }} lg:grid-cols-[1.15fr_1fr] gap-10 items-center rounded-3xl bg-white border border-slate-200 p-6 sm:p-10">
                <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-3">
                    <img src="{{ asset('public/assets/images/home-showcase/'.$t[2]) }}" srcset="{{ asset('public/assets/images/home-showcase/'.str_replace('.webp','-640.webp',$t[2])) }} 640w, {{ asset('public/assets/images/home-showcase/'.$t[2]) }} 1024w" sizes="(min-width: 1024px) 600px, 92vw" alt="LimoSchedule {{ $t[1] }}" width="1024" height="683" class="w-full h-auto" loading="lazy" decoding="async">
                </div>
                <div>
                    <h3 class="text-slate-900 text-2xl sm:text-[28px] font-extrabold tracking-tight leading-snug">{{ $t[3] }}</h3>
                    <p class="mt-3 text-[16.5px] leading-relaxed text-slate-600">{{ $t[4] }}</p>
                    <ul class="mt-6 space-y-3 text-[15.5px] text-slate-700 check-list">
                        @foreach($t[5] as $b)<li>{{ $b }}</li>@endforeach
                    </ul>
                    <a href="{{ route($t[6]) }}" class="mt-7 inline-flex items-center gap-1.5 text-[15px] font-semibold text-blue-600 hover:gap-2.5 transition-all">Explore {{ $t[1] }} <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════════════════════ SAVINGS CALCULATOR ═════════════════════════ --}}
<section id="comparison" class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
        <div class="section-fade">
            <p class="eyebrow">Own it, don&rsquo;t rent it</p>
            <h2 class="section-title mt-3">How much is renting software really costing you?</h2>
            <p class="section-lead mt-4">Publicly listed prices for competing limo platforms run roughly <strong class="text-slate-900">$99&ndash;$349 per month</strong>. That&rsquo;s $1,188&ndash;$4,188 in the first year alone &mdash; and it never stops. LimoSchedule is one payment, from @include('partials._price', ['amount' => 999]).</p>
            <ul class="mt-6 space-y-3 text-[15.5px] text-slate-700 check-list">
                <li>No subscription, no per-driver or per-booking fees</li>
                <li>Same price for a one-car operator and a growing fleet</li>
                <li>Your brand and domain &mdash; not ours</li>
            </ul>
        </div>

        <div class="card p-7 sm:p-9 shadow-[0_30px_60px_-30px_rgba(37,99,235,.4)] section-fade" id="savings-calc">
            <label for="saas-fee" class="flex items-baseline justify-between gap-4">
                <span class="text-slate-900 font-bold text-[17px]">Your monthly software fee</span>
                <span class="text-blue-600 font-extrabold text-2xl">$<span id="fee-out">199</span><span class="text-[14px] font-semibold text-slate-500">/mo</span></span>
            </label>
            <input id="saas-fee" type="range" min="49" max="499" step="10" value="199" class="calc mt-5" aria-describedby="savings-result">
            <div class="mt-2 flex justify-between text-[12.5px] text-slate-400"><span>$49</span><span>$499</span></div>

            <div class="mt-7 grid grid-cols-3 gap-3 text-center" id="savings-result" aria-live="polite">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3"><p class="text-[12.5px] text-slate-500">1 year</p><p class="text-[17px] font-bold text-slate-900">$<span data-years="1"></span></p></div>
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3"><p class="text-[12.5px] text-slate-500">3 years</p><p class="text-[17px] font-bold text-slate-900">$<span data-years="3"></span></p></div>
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3"><p class="text-[12.5px] text-slate-500">5 years</p><p class="text-[17px] font-bold text-slate-900">$<span data-years="5"></span></p></div>
            </div>
            <div class="mt-5 rounded-2xl bg-green-50 border border-green-200 p-5 text-center">
                <p class="text-[14px] font-semibold text-green-700">You keep with LimoSchedule over 5 years</p>
                <p class="mt-1 text-4xl font-extrabold tracking-tight text-green-700">$<span id="save-5">0</span></p>
            </div>
            <a href="#contact" class="btn-cta btn-primary w-full mt-6"><span>Stop renting &mdash; get my demo</span></a>
            <p class="mt-3 text-center text-[12.5px] text-slate-400">Estimate: monthly fee &times; months, minus {{ \App\Support\Promo::money(\App\Support\Promo::price(1999)) }} (Professional{{ \App\Support\Promo::active() ? ', offer price' : '' }}). Hosting and payment-processor fees not included.</p>
        </div>
    </div>
</section>

{{-- ═════════════════════════ HOW IT WORKS ═════════════════════════ --}}
<section id="launch-process" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Done-for-you launch</p>
            <h2 class="section-title mt-3">Live in 3 simple steps. We do the heavy lifting.</h2>
        </div>
        <ol class="mt-14 grid md:grid-cols-3 gap-5 relative">
            <div class="hidden md:block absolute top-[34px] left-[16%] right-[16%] h-[2px] bg-gradient-to-r from-blue-200 via-blue-500 to-blue-200" aria-hidden="true"></div>
            @foreach([
                ['Send your brand', 'Logo, colors, domain, currency and languages. That’s all we need.'],
                ['We set it all up', 'We configure your website, customer, driver and admin panels for you.'],
                ['Start taking bookings', 'Switch it on and accept online bookings and payments the same day.'],
            ] as $i => $s)
            <li class="relative text-center section-fade" style="transition-delay: {{ $i * .1 }}s">
                <span class="relative z-10 mx-auto flex items-center justify-center w-[68px] h-[68px] rounded-full bg-white border-2 border-blue-600 text-blue-600 text-2xl font-extrabold shadow-[0_10px_30px_-10px_rgba(37,99,235,.6)]">{{ $i + 1 }}</span>
                <h3 class="mt-6 text-slate-900 text-[20px] font-bold">{{ $s[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600 max-w-xs mx-auto">{{ $s[1] }}</p>
            </li>
            @endforeach
        </ol>
        <p class="mt-12 text-center text-[15px] text-slate-600 section-fade">Ready in as little as 30 minutes once your branding is in place. <a href="{{ route('how-it-works') }}" class="font-semibold text-blue-600 hover:underline">See how setup works &rarr;</a></p>
    </div>
</section>

{{-- ═════════════════════════ FEATURES ═════════════════════════ --}}
<section id="capabilities" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Complete feature set</p>
            <h2 class="section-title mt-3">Built to win more rides and save hours every day</h2>
        </div>
        @php
            $features = [
                ['Take bookings 24/7', 'Point-to-point, hourly and airport rides with vehicle choice — even while you sleep.', '<path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/>'],
                ['Instant, accurate fares', 'Prices calculated from your base fare, distance and surcharges. No more manual quotes.', '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01M8 18h8"/>'],
                ['Get paid upfront', 'Customers pay by card with Stripe or with PayPal when they book. Fewer no-shows.', '<rect x="1" y="4" width="22" height="16" rx="2"/><path d="M1 10h22"/>'],
                ['Dispatch in a click', 'Assign drivers from the dashboard and see every ride’s status live.', '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><path d="M12 2v7M4.9 19.1L9.9 14M19.1 19.1L14.1 14"/>'],
                ['Never miss a booking', 'Browser push notifications alert your team the moment a ride is booked.', '<path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/>'],
                ['Sell worldwide', 'Multi-language and multi-currency for international travelers.', '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>'],
                ['AI voice agent', 'An AI agent that answers booking calls around the clock.', '<path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"/><path d="M19 10v2a7 7 0 01-14 0v-2M12 19v4M8 23h8"/>'],
                ['100% your brand', 'Your logo, colors and domain. Customers never see our name.', '<path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><path d="M7 7h.01"/>'],
            ];
        @endphp
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($features as $i => $f)
            <div class="card card-hover p-6 section-fade" style="transition-delay: {{ ($i % 4) * .05 }}s">
                <span class="icon-tile"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $f[2] !!}</svg></span>
                <h3 class="mt-4 text-slate-900 text-[17px] font-bold">{{ $f[0] }}</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-slate-600">{{ $f[1] }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-10 text-center"><a href="{{ route('features') }}" class="btn-outline-light">See all features</a></div>
    </div>
</section>

{{-- ═════════════════════════ FLEET + INDUSTRIES ═════════════════════════ --}}
<section id="industries" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200 overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Built for your business</p>
            <h2 class="section-title mt-3">From one sedan to a full fleet</h2>
            <p class="section-lead mt-4">Limousines, sedans, SUVs, vans and party buses &mdash; one platform for every vehicle and every kind of ride.</p>
        </div>
        <img src="{{ asset('public/assets/images/hero/fleet-strip.webp') }}" alt="Luxury chauffeur fleet — stretch limousine, executive sedans, SUV and passenger van" width="1672" height="225" class="mt-10 w-full h-auto mix-blend-multiply section-fade" loading="lazy" decoding="async">

        @php
            $industries = [
                ['Limo Services', 'limo-services', 'limo-services.jpg'],
                ['Black Car Services', 'black-car-services', 'black-car-services.jpg'],
                ['Taxi Companies', 'taxi-companies', 'taxi-companies.jpg'],
                ['Chauffeur Services', 'chauffeur-services', 'chauffeur-services.jpg'],
                ['Airport Transfers', 'airport-transfers', 'airport-transfer.jpg'],
                ['Corporate Travel', 'corporate-travel', 'corporate-travel.jpg'],
            ];
        @endphp
        <div class="mt-12 grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @foreach($industries as $i => $ind)
            <a href="{{ route($ind[1]) }}" class="group relative rounded-2xl overflow-hidden aspect-[4/3] section-fade" style="transition-delay: {{ ($i % 3) * .05 }}s">
                <img src="{{ asset('public/assets/images/industries/'.$ind[2]) }}" alt="{{ $ind[0] }} booking software" width="800" height="600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 flex items-end justify-between gap-3">
                    <h3 class="text-white text-[16px] sm:text-[20px] font-bold">{{ $ind[0] }}</h3>
                    <span class="hidden sm:flex w-9 h-9 rounded-full bg-white/15 backdrop-blur items-center justify-center text-white group-hover:bg-blue-600 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-8 text-center"><a href="{{ route('solutions') }}" class="text-[15px] font-semibold text-blue-600 hover:underline">See all 12 industries we serve &rarr;</a></div>
    </div>
</section>

{{-- ═════════════════════════ MARKETING SERVICES ═════════════════════════ --}}
<section id="marketing-services" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[1fr_1.5fr] gap-10 lg:gap-14 items-center">
            <div class="section-fade">
                <p class="eyebrow">Need more customers too?</p>
                <h2 class="section-title mt-3">We don&rsquo;t just build your booking platform. We fill it.</h2>
                <p class="section-lead mt-4">Our marketing team runs Google Ads and Local SEO for limo, taxi and chauffeur companies &mdash; sending ready-to-book customers straight to your booking website.</p>
                <a href="{{ route('google-ads-management') }}#audit" class="btn-cta btn-primary mt-8"><span>Get a Free Marketing Audit</span></a>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                @foreach([
                    ['google-ads-management', 'Google Ads Management', 'Campaigns that target people searching “airport limo” or “black car service” right now — with booking & call tracking.', '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>'],
                    ['local-seo-services', 'Local SEO', 'Show up on Google Maps and local results in the cities and airports you serve, and get booked directly.', '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>'],
                ] as $i => $svc)
                <a href="{{ route($svc[0]) }}" class="card card-hover group p-7 relative overflow-hidden section-fade" style="transition-delay: {{ $i * .08 }}s">
                    <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-blue-50 group-hover:bg-blue-100 transition" aria-hidden="true"></div>
                    <span class="icon-tile relative !w-12 !h-12 !bg-blue-600 !text-white"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svc[3] !!}</svg></span>
                    <h3 class="relative mt-5 text-slate-900 text-[20px] font-bold">{{ $svc[1] }}</h3>
                    <p class="relative mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $svc[2] }}</p>
                    <span class="relative mt-5 inline-flex items-center gap-1.5 text-[15px] font-semibold text-blue-600 group-hover:gap-2.5 transition-all">Learn more &rarr;</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═════════════════════════ PRICING ═════════════════════════ --}}
{{-- ═════════════════════════ WHAT'S NEW ═════════════════════════ --}}
<section id="whats-new" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">What&rsquo;s new</p>
            <h2 class="section-title mt-3">Flight tracking, 30+ languages and online payments &mdash; built in</h2>
            <p class="section-lead mt-4">The features your competitors charge extra for come inside LimoSchedule.</p>
        </div>
        <div class="mt-14 hl-grid">
            {{-- Flight tracking --}}
            <div class="hl-card hl-card--dark section-fade">
                <p class="text-[12.5px] font-bold uppercase tracking-[0.12em] text-blue-300">Live flight tracking</p>
                <h3 class="mt-2 text-white text-[21px] font-bold">Your chauffeur knows when the plane lands</h3>
                <div class="mt-6 pf-flight__row">
                    <div><p class="pf-flight__code">DXB</p><p class="pf-flight__city">Dubai</p></div>
                    <div class="pf-flight__path" aria-hidden="true">
                        <svg class="pf-flight__plane" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" transform="rotate(90 12 12)"/></svg>
                    </div>
                    <div class="text-right"><p class="pf-flight__code">JFK</p><p class="pf-flight__city">New York</p></div>
                </div>
                <div class="pf-flight__grid">
                    <div><small>Expected</small><b class="ok">13:36</b></div>
                    <div><small>Terminal / Gate</small><b>4 / B22</b></div>
                </div>
                <p class="mt-5 text-[14.5px] text-slate-400">Delays, landing time, terminal, gate and baggage belt &mdash; for the dispatcher, the driver and the passenger.</p>
            </div>

            {{-- Languages --}}
            <div class="hl-card section-fade" style="transition-delay:.08s">
                <p class="text-[12.5px] font-bold uppercase tracking-[0.12em] text-blue-600">30+ languages</p>
                <h3 class="mt-2 text-slate-900 text-[21px] font-bold">Speak your customers&rsquo; language</h3>
                <p class="mt-2 text-[15px] text-slate-600">Run the website and apps in many languages and currencies, including right-to-left Arabic and Urdu.</p>
                <div class="hl-flags">
                    @foreach([['English','gb'],['العربية','sa'],['اردو','pk'],['Deutsch','de'],['Français','fr'],['Español','es'],['Italiano','it'],['Türkçe','tr'],['Nederlands','nl'],['中文','cn']] as $i => $l)
                    <span style="animation-delay: {{ $i * .06 }}s"><img src="https://flagcdn.com/w40/{{ $l[1] }}.png" alt="" width="18" height="13" loading="lazy">{{ $l[0] }}</span>
                    @endforeach
                    <span>+ more</span>
                </div>
            </div>

            {{-- Payments --}}
            <div class="hl-card section-fade" style="transition-delay:.16s">
                <p class="text-[12.5px] font-bold uppercase tracking-[0.12em] text-blue-600">Online payments</p>
                <h3 class="mt-2 text-slate-900 text-[21px] font-bold">Get paid when they book</h3>
                <p class="mt-2 text-[15px] text-slate-600">Stripe and PayPal checkout are built in &mdash; cards, PayPal and PDF invoices for every ride.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <span class="pf-gw"><img src="{{ url('public/assets/images/integrations/stripe.webp') }}" alt="" width="40" height="40">Stripe</span>
                    <span class="pf-gw"><img src="{{ url('public/assets/images/integrations/paypal.webp') }}" alt="" width="40" height="40">PayPal</span>
                </div>
                <img src="{{ url('public/assets/images/integrations/payments.webp') }}" alt="PayPal, Mastercard, Visa, American Express and Discover" width="228" height="38" class="mt-5" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ═════════════════════════ PRICING TEASER ═════════════════════════ --}}
<section id="pricing" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Simple pricing</p>
            <h2 class="section-title mt-3">Pay once. $0 per ride. Yours forever.</h2>
            <p class="section-lead mt-4">Three one-time packages &mdash; start with your website and admin, or get the complete platform.</p>
            @if($promoOn)
            <div class="mt-5 inline-flex flex-wrap items-center justify-center gap-3"><span class="offer-pill">{{ $promoPct }}% off every package</span><span class="text-[14px] text-slate-600">ends in</span><span class="promo-cd promo-cd--light" data-countdown="{{ \App\Support\Promo::endsAt()->toIso8601String() }}"><span><b data-d>00</b>d</span><span><b data-h>00</b>h</span><span><b data-m>00</b>m</span><span><b data-s>00</b>s</span></span></div>
            @endif
        </div>
        <div class="mt-12 pr-cards">
            @foreach([
                ['Starter', 999, 'Booking website + admin dashboard, Stripe & PayPal, your brand.', null],
                ['Professional', 1999, 'Adds the customer & driver panels, flight tracking, 30+ languages, coupons & wallet.', 'Most popular'],
                ['Complete', 2297, 'Professional with lifetime updates and two years of priority support.', null],
            ] as $i => $pk)
            <div class="pr-card {{ $pk[3] ? 'pr-card--pick' : '' }} section-fade" style="transition-delay: {{ $i * .08 }}s">
                @if($pk[3])<span class="pr-badge">{{ $pk[3] }}</span>@endif
                <p class="pr-name">{{ $pk[0] }}</p>
                <p class="pr-price"><b>@include('partials._price', ['amount' => $pk[1]])</b><span>one-time</span></p>
                <span class="pr-zero">$0 per ride &middot; $0 per month</span>
                <p class="mt-5 text-[15px] text-slate-600 flex-1">{{ $pk[2] }}</p>
                <a href="{{ \App\Support\Promo::wa(($promoOn ? "Hi! I want to claim the {$promoPct}% OFF offer on the " : "Hi! I'm interested in the ").$pk[0]." package of LimoSchedule.") }}" target="_blank" rel="noopener" class="btn-cta {{ $pk[3] ? 'btn-primary' : 'btn-outline' }}" style="padding:14px 22px;" data-cta="pricing-{{ strtolower($pk[0]) }}"><span>{{ $promoOn ? 'Claim '.$promoPct.'% off on WhatsApp' : 'Get '.$pk[0].' on WhatsApp' }}</span></a>
                <a href="{{ route('pricing') }}#packages" class="mt-3 text-center text-[13.5px] font-semibold text-blue-600 hover:underline">See what&rsquo;s included &rarr;</a>
            </div>
            @endforeach
        </div>
        <p class="mt-8 text-center text-[14px] text-slate-500">Support from year 2: $149/year &middot; Lifetime updates: $149 once &middot; <a href="{{ route('pricing') }}" class="font-semibold text-blue-600 hover:underline">Full pricing &amp; comparison &rarr;</a></p>
    </div>
</section>

@if(isset($latestPosts) && $latestPosts->count())
{{-- ═════════════════════════ LATEST FROM THE BLOG ═════════════════════════ --}}
<section id="latest-articles" class="py-20 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 section-fade">
            <div class="max-w-2xl">
                <p class="eyebrow">From the blog</p>
                <h2 class="section-title mt-3">Grow your limo &amp; chauffeur business</h2>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn-outline-light shrink-0">All articles</a>
        </div>
        <div class="mt-10 grid md:grid-cols-3 gap-5">
            @foreach($latestPosts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="card card-hover overflow-hidden group section-fade">
                @if($post->featured_image)
                <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                    <img src="{{ url('public/' . $post->featured_image) }}" alt="{{ $post->title }}" width="640" height="360" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                @endif
                <div class="p-6">
                    <p class="text-[13px] text-slate-500">{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</p>
                    <h3 class="mt-2 text-slate-900 text-[17px] font-bold leading-snug group-hover:text-blue-600 line-clamp-2">{{ $post->title }}</h3>
                    @if($post->excerpt)<p class="mt-2 text-[15px] text-slate-600 line-clamp-2">{{ $post->excerpt }}</p>@endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═════════════════════════ FAQ ═════════════════════════ --}}
<section id="quick-faq" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.8fr] gap-10 lg:gap-16">
        <div class="section-fade lg:sticky lg:top-28 self-start">
            <p class="eyebrow">FAQ</p>
            <h2 class="section-title mt-3">Questions before you launch?</h2>
            <p class="section-lead mt-4">Straight answers. If yours isn&rsquo;t here, ask us &mdash; we reply within 4 hours.</p>
            <a href="{{ $waExpert }}" target="_blank" rel="noopener" class="btn-outline-light mt-7">Ask on WhatsApp</a>
        </div>
        <div class="section-fade border-t border-slate-200">
            @foreach($faqs as $i => $faq)
            <details class="faq-d" @if($i === 0) open @endif>
                <summary>{{ $faq[0] }}</summary>
                <p class="faq-a">{{ $faq[1] }}</p>
            </details>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════════════════════ CONTACT (final CTA) ═════════════════════════ --}}
<section id="contact" class="hero-night relative overflow-hidden py-20 lg:py-28 text-white">
    <div class="grid-lines absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.3fr] gap-12 lg:gap-16 items-start">
        <div class="section-fade lg:sticky lg:top-28">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.12em] text-blue-400">Free, no-obligation demo</p>
            <h2 class="mt-3 font-extrabold tracking-tight leading-[1.1]" style="font-size: clamp(2rem, 1.3rem + 2.4vw, 3rem);">See your branded booking platform before you pay a cent.</h2>
            <p class="mt-5 text-[17px] text-slate-300 leading-relaxed">Tell us about your business. We&rsquo;ll show you the website, customer, driver and admin panels and answer every question.</p>
            <ul class="mt-8 space-y-3.5 text-[15.5px] text-slate-200">
                @foreach([($promoOn ? $promoPct.'% off until '.\App\Support\Promo::endsAt()->format('j M').' — from '.$promoS.' one-time' : 'From $999 one-time').' — $0 per ride, no monthly fee', 'We reply within 4 hours — usually faster', 'Setup done for you, live in about 30 minutes'] as $p)
                <li class="flex gap-3"><svg class="mt-0.5 shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
            <a href="{{ $waExpert }}" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/5 px-5 py-3.5 text-[15px] font-semibold hover:bg-white/10 transition">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#22C55E" aria-hidden="true"><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                Prefer WhatsApp? Chat with an expert now
            </a>
        </div>

        <div class="section-fade rounded-3xl bg-white text-slate-900 p-6 sm:p-8 lg:p-10 shadow-2xl">
            <h3 class="text-slate-900 text-[22px] font-bold">Request your private demo</h3>
            <p class="mt-1.5 text-[15px] text-slate-600">Takes less than a minute.</p>

            <form id="contactForm" action="{{ route('demo.store') }}" method="POST" class="mt-7 space-y-5">
                @csrf
                @include('partials._antispam', ['hpId' => 'home', 'tsTheme' => 'dark'])
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="contact-label" for="cf_name">Full name <span class="text-blue-600">*</span></label>
                        <input type="text" id="cf_name" name="name" class="contact-input" placeholder="John Smith" autocomplete="name" required>
                    </div>
                    <div>
                        <label class="contact-label" for="cf_company">Company</label>
                        <input type="text" id="cf_company" name="company" class="contact-input" placeholder="Acme Limo Co." autocomplete="organization">
                    </div>
                    <div>
                        <label class="contact-label" for="cf_email">Email <span class="text-blue-600">*</span></label>
                        <input type="email" id="cf_email" name="email" class="contact-input" placeholder="john@example.com" autocomplete="email" required>
                    </div>
                    <div>
                        <label class="contact-label" for="cf_whatsapp">WhatsApp</label>
                        <input type="tel" id="cf_whatsapp" name="whatsapp" class="contact-input" placeholder="+1 555 000 0000" autocomplete="tel">
                    </div>
                    <div>
                        <label class="contact-label" for="cf_country">Country <span class="text-blue-600">*</span></label>
                        <select id="cf_country" name="country" class="contact-input contact-select" required>
                            <option value="">Select your country…</option>
                            @foreach($countries as $country)
                                @php $cname = str_replace(['├º', 'Ã§'], 'ç', $country->name); @endphp
                                <option value="{{ $cname }}">{{ $cname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="contact-label" for="cf_employees">Team size <span class="text-blue-600">*</span></label>
                        <select id="cf_employees" name="total_employees" class="contact-input contact-select" required>
                            <option value="" disabled selected>Select range…</option>
                            <option value="1-5">1 &ndash; 5</option>
                            <option value="6-10">6 &ndash; 10</option>
                            <option value="11-25">11 &ndash; 25</option>
                            <option value="26-50">26 &ndash; 50</option>
                            <option value="51-100">51 &ndash; 100</option>
                            <option value="100+">100+</option>
                        </select>
                    </div>
                </div>

                <fieldset>
                    <legend class="contact-label !mb-1">Planned investment <span class="text-blue-600">*</span></legend>
                    <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2.5" role="radiogroup" aria-label="Planned investment">
                        @foreach(['USD — Under 1000' => 'Under $1,000', 'USD — 1500 – 2000' => '$1,500 – 2,000', 'USD — 2000 – 2500' => '$2,000 – 2,500', 'USD — 2500 – 3000' => '$2,500 – 3,000', 'USD — 3000 – 3500' => '$3,000 – 3,500', 'USD — 5000+' => '$5,000+'] as $val => $label)
                        <label class="budget-radio-card">
                            <input type="radio" name="budget" value="{{ $val }}" class="sr-only" required>
                            <span class="budget-radio-dot"></span>
                            <span class="budget-radio-label">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label class="contact-label" for="cf_message">Tell us about your business</label>
                    <textarea id="cf_message" name="message" class="contact-input" rows="3" placeholder="Fleet size, services you offer, what you want to launch…" style="resize: vertical; min-height: 96px;"></textarea>
                </div>

                <button type="submit" id="cfSubmitBtn" class="btn-cta btn-primary w-full" style="padding: 17px 28px; font-size: 16.5px;">
                    <span>Get My Free Demo</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
                <p class="text-center text-[13px] text-slate-500">No spam. Your information is private. <a href="{{ route('privacy-policy') }}" class="underline hover:text-slate-900">Privacy Policy</a>.</p>
            </form>
        </div>
    </div>
</section>

@include('partials._conversion-ctas')

{{-- Mobile sticky CTA --}}
<div class="sticky-cta fixed inset-x-0 bottom-0 z-[8000] lg:hidden border-t border-slate-200 bg-white/95 backdrop-blur px-4 py-3 flex gap-2.5" id="stickyCta">
    <a href="{{ $waClaim }}" target="_blank" rel="noopener" class="btn-cta flex-1 justify-center !py-3 !text-[15px] rounded-[10px] bg-green-600 text-white font-bold" data-cta="sticky-claim"><span>{{ $promoOn ? 'Claim '.$promoPct.'% Off' : 'WhatsApp Us' }}</span></a>
    <a href="#contact" class="btn-ghost flex-1 justify-center !py-3 !text-[15px]" data-cta="sticky-demo">Free Demo</a>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
if (window.jQuery) {
    $(function () {
        $('#cf_country').select2({ placeholder: 'Select your country…', allowClear: false, width: '100%' });
    });
}
(function () {
    'use strict';
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Submit loading state
    var form = document.getElementById('contactForm');
    if (form) form.addEventListener('submit', function () {
        var btn = document.getElementById('cfSubmitBtn');
        if (btn) { btn.disabled = true; btn.querySelector('span').textContent = 'Sending…'; }
    });

    // Product tour tabs
    var tabs = document.querySelectorAll('[data-tab]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.setAttribute('aria-selected', 'false'); });
            document.querySelectorAll('.tour-panel').forEach(function (p) { p.classList.remove('is-active'); });
            tab.setAttribute('aria-selected', 'true');
            var panel = document.getElementById('panel-' + tab.dataset.tab);
            if (panel) panel.classList.add('is-active');
        });
        tab.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            var list = Array.prototype.slice.call(tabs), i = list.indexOf(tab);
            var next = list[(i + (e.key === 'ArrowRight' ? 1 : list.length - 1)) % list.length];
            next.focus(); next.click();
        });
    });

    // Savings calculator
    var fee = document.getElementById('saas-fee');
    function fmt(n) { return Math.max(0, Math.round(n)).toLocaleString('en-US'); }
    function calc() {
        if (!fee) return;
        var v = +fee.value;
        document.getElementById('fee-out').textContent = v;
        fee.style.setProperty('--p', ((v - fee.min) / (fee.max - fee.min) * 100) + '%');
        document.querySelectorAll('[data-years]').forEach(function (el) { el.textContent = fmt(v * 12 * +el.dataset.years); });
        document.getElementById('save-5').textContent = fmt(v * 60 - {{ \App\Support\Promo::price(1999) }});
    }
    if (fee) { fee.addEventListener('input', calc); calc(); }

    // Count-up numbers
    var counters = document.querySelectorAll('[data-count-to]');
    if (!reduce && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var el = en.target, to = +el.dataset.countTo, start = null;
                io.unobserve(el);
                if (!to) return;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min(1, (ts - start) / 1200);
                    el.textContent = fmt(to * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }, { threshold: .5 });
        counters.forEach(function (c) { io.observe(c); });
    }

    // Rotating "new booking" card
    var routes = [['JFK → Manhattan', '$120'], ['Heathrow → Mayfair', '£95'], ['DXB → Downtown', 'AED 260'], ['LAX → Beverly Hills', '$140'], ['Hotel → Convention Ctr', '€65']];
    var rb = document.querySelector('[data-rotate-booking]'), rf = document.querySelector('[data-rotate-fare]'), ri = 0;
    if (rb && rf && !reduce) setInterval(function () {
        ri = (ri + 1) % routes.length;
        var card = rb.closest('.float-card');
        card.classList.remove('pop-in'); void card.offsetWidth; card.classList.add('pop-in');
        rb.textContent = routes[ri][0]; rf.textContent = routes[ri][1];
    }, 3200);

    // Mobile sticky CTA: show after hero, hide over the contact form
    var sticky = document.getElementById('stickyCta'), hero = document.getElementById('hero'), contact = document.getElementById('contact');
    if (sticky && hero && contact) {
        var onScroll = function () {
            var y = window.scrollY, show = y > hero.offsetHeight - 80 && y + window.innerHeight < contact.offsetTop + 120;
            sticky.classList.toggle('show', show);
        };
        window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
    }
})();
</script>
@endpush
