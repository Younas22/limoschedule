@extends('layouts.public')

@push('styles')
<link rel="preload" as="image" href="{{ asset('public/assets/images/home-showcase/showcase-admin.webp') }}" fetchpriority="high">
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
            "featureList": "Online booking website, Customer panel, Driver panel, Admin dashboard, Fare calculator, Stripe and PayPal payments, Google Maps integration, Multi-language, Multi-currency, Browser push notifications",
            "offers": {
                "@@type": "Offer",
                "price": "1999",
                "priceCurrency": "USD",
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        background: #fff !important; border: 1px solid #CBD5E1 !important; border-radius: 10px !important;
        height: 46px !important; display: flex !important; align-items: center !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: #0F172A !important; line-height: 46px !important; padding-left: 14px !important; font-size: 15px !important; }
    .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #94A3B8 !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 46px !important; right: 10px !important; }
    .select2-container--open .select2-selection--single { border-color: #2563EB !important; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
    .select2-dropdown { border: 1px solid #E2E8F0 !important; border-radius: 10px !important; box-shadow: 0 20px 50px rgba(15,23,42,.12) !important; overflow: hidden; }
    .select2-search--dropdown .select2-search__field { border: 1px solid #CBD5E1 !important; border-radius: 8px !important; padding: 8px 10px !important; font-size: 14px !important; }
    .select2-results__option { font-size: 14px !important; padding: 8px 14px !important; color: #334155; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background: #EFF6FF !important; color: #1D4ED8 !important; }

    .hero-bg {
        background:
            radial-gradient(60rem 30rem at 85% -10%, rgba(37,99,235,.10), transparent 60%),
            radial-gradient(40rem 24rem at -10% 10%, rgba(56,189,248,.08), transparent 60%),
            #fff;
    }
    .mock-chip { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 10px 30px -15px rgba(15,23,42,.3); }
</style>
@endpush

@section('content')
@php
    $waExpert = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule%27s%20white-label%20chauffeur%20platform.%20Can%20I%20talk%20to%20an%20expert%3F';
@endphp

{{-- ═════════════════════════ HERO ═════════════════════════ --}}
<section id="hero" class="hero-bg relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-14 sm:pt-20 lg:pt-24">
        <div class="grid lg:grid-cols-[1.05fr_1fr] gap-12 lg:gap-10 items-center">

            <div class="text-center lg:text-left">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-[12.5px] font-semibold text-blue-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    White-label chauffeur technology
                </span>

                <h1 class="mt-6 text-slate-900 font-extrabold tracking-tight leading-[1.08]" style="font-size: clamp(2.1rem, 1.2rem + 3.4vw, 3.6rem);">
                    Limo, Taxi &amp; Chauffeur <span class="text-blue-600">Booking Software</span> &mdash; Pay Once, Own It
                </h1>

                <p class="mt-6 text-[17px] sm:text-lg leading-relaxed text-slate-600 max-w-xl mx-auto lg:mx-0">
                    Launch your own branded booking platform: a website, customer panel, driver panel and admin dashboard. Ready in about 30 minutes for a <strong class="text-slate-900 font-semibold">$1,999 one-time payment</strong> &mdash; no monthly fees.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="#contact" class="btn-cta btn-primary" style="padding: 15px 28px; font-size: 16px;">
                        <span>Get Started Today</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('demo') }}" class="btn-outline-light" style="padding: 15px 28px; font-size: 16px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 001.5.86l11.04-6.86a1 1 0 000-1.72L9.5 4.28A1 1 0 008 5.14z"/></svg>
                        <span>See the Live Demo</span>
                    </a>
                </div>

                <ul class="mt-8 grid grid-cols-2 sm:grid-cols-3 gap-x-5 gap-y-2.5 text-[14px] text-slate-700 max-w-xl mx-auto lg:mx-0 check-list text-left">
                    <li>One-time payment</li>
                    <li>100% white-label</li>
                    <li>30-minute setup</li>
                    <li>Stripe &amp; PayPal</li>
                    <li>Google Maps</li>
                    <li>Unlimited bookings</li>
                </ul>
            </div>

            <div class="relative">
                <img src="{{ asset('public/assets/images/home-showcase/showcase-admin.webp') }}"
                     alt="LimoSchedule admin dashboard with live dispatch map, bookings and revenue"
                     width="1024" height="683" class="w-full h-auto" loading="eager" fetchpriority="high" decoding="async">
            </div>
        </div>
    </div>

    <div class="mt-6 lg:mt-2 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <img src="{{ asset('public/assets/images/hero/fleet-strip.webp') }}"
             alt="Luxury chauffeur fleet — stretch limousine, executive sedans, SUV and passenger van"
             width="1672" height="225" class="w-full h-auto mix-blend-multiply" loading="lazy" decoding="async">
    </div>
</section>

{{-- ═════════════════════════ INTEGRATIONS STRIP ═════════════════════════ --}}
<section aria-label="Built-in integrations" class="border-y border-slate-200 bg-slate-50">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[14px] font-medium text-slate-600">
        <span class="text-[12px] font-bold uppercase tracking-[0.12em] text-slate-400">Built in</span>
        @foreach(['Stripe & PayPal payments','Google Maps','Browser push notifications','Multi-language','Multi-currency','Mobile responsive'] as $item)
            <span class="inline-flex items-center gap-2">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                {{ $item }}
            </span>
        @endforeach
    </div>
</section>

{{-- ═════════════════════════ WHAT IS ═════════════════════════ --}}
<section id="what-is-limoschedule" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div class="section-fade">
            <p class="eyebrow">What is LimoSchedule?</p>
            <h2 class="section-title mt-3">Limo, taxi &amp; chauffeur booking software, explained</h2>
            <p class="section-lead mt-5">
                Limo booking software lets a limo, black car, taxi or chauffeur business take reservations online, assign drivers, calculate fares automatically and run the whole operation from one dashboard &mdash; instead of phone calls and paper schedules.
            </p>
            <p class="section-lead mt-4">
                LimoSchedule is exactly that, under <strong class="text-slate-900 font-semibold">your</strong> brand and domain, for one <strong class="text-slate-900 font-semibold">$1,999 payment</strong>.
            </p>
        </div>
        <div class="section-fade card p-7 sm:p-9 bg-slate-50">
            <p class="text-slate-900 font-bold text-lg">Everything included in one license</p>
            <ul class="mt-5 space-y-3.5 text-[15.5px] text-slate-700 check-list">
                <li>A branded booking website with live fare quotes</li>
                <li>A customer panel for bookings, payments and invoices</li>
                <li>A driver panel for assigned trips and earnings</li>
                <li>An admin dashboard for bookings, fleet, pricing and reports</li>
                <li>Setup done for you &mdash; your logo, colors and domain</li>
                <li>No per-booking, per-driver or monthly fees</li>
            </ul>
            <p class="mt-6 text-[14px] text-slate-500">Built for limo services, black car operators, taxi companies, chauffeur and airport transfer services, and corporate, wedding, event, hotel, tour and party bus transportation.</p>
        </div>
    </div>
</section>

{{-- ═════════════════════════ FOUR PANELS ═════════════════════════ --}}
<section id="platform-modules" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">One platform, four experiences</p>
            <h2 class="section-title mt-3">Built for the way transportation businesses work</h2>
            <p class="section-lead mt-4">Four connected apps that share the same bookings, drivers and payments &mdash; so nothing gets lost between your website, your team and your customers.</p>
        </div>

        @php
            $panels = [
                ['Public Website', 'Show your fleet, take guest bookings and give live fare quotes — built to turn visitors into customers.', 'showcase-website.webp', 'website-features', 'Website features', 'LimoSchedule booking website shown on a laptop'],
                ['Customer Panel', 'Customers book rides, track drivers, pay and download invoices from any device.', 'showcase-customer.webp', 'customer-panel-features', 'Customer panel features', 'LimoSchedule customer panel on a laptop'],
                ['Driver Panel', 'Drivers see assigned rides, update trip progress and track their earnings.', 'showcase-driver.webp', 'driver-panel-features', 'Driver panel features', 'LimoSchedule driver panel on a laptop'],
                ['Admin Panel', 'Control bookings, fleet, pricing, payments, reports and settings from one place.', 'showcase-admin.webp', 'admin-panel-features', 'Admin panel features', 'LimoSchedule admin panel on a laptop'],
            ];
        @endphp
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($panels as $i => $p)
            <a href="{{ route($p[3]) }}" class="card card-hover group flex flex-col overflow-hidden section-fade" style="transition-delay: {{ $i * 0.05 }}s">
                <div class="bg-gradient-to-b from-blue-50 to-white px-3 pt-4">
                    <img src="{{ asset('public/assets/images/home-showcase/'.$p[2]) }}" alt="{{ $p[5] }}" width="1024" height="683" class="w-full h-auto" loading="lazy" decoding="async">
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="text-slate-900 text-[19px] font-bold">{{ $p[0] }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-slate-600 flex-1">{{ $p[1] }}</p>
                    <span class="mt-5 inline-flex items-center gap-1.5 text-[14.5px] font-semibold text-blue-600 group-hover:gap-2.5 transition-all">
                        {{ $p[4] }}
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════════════════════ HOW IT WORKS ═════════════════════════ --}}
<section id="launch-process" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Done-for-you launch</p>
            <h2 class="section-title mt-3">From setup to your first booking &mdash; fast</h2>
            <p class="section-lead mt-4">We handle the setup so you can focus on running your business. No development project, no complicated configuration.</p>
        </div>

        @php
            $steps = [
                ['Make it yours', 'Send us your logo, brand colors, domain, currency and languages.'],
                ['We set it up', 'We configure your website, customer, driver and admin panels for you.'],
                ['Go live & take bookings', 'Review it, switch it on and start accepting online bookings and payments.'],
            ];
        @endphp
        <ol class="mt-14 grid md:grid-cols-3 gap-5 relative">
            @foreach($steps as $i => $s)
            <li class="card p-7 section-fade" style="transition-delay: {{ $i * 0.08 }}s">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-600 text-white font-bold text-[15px]">{{ $i + 1 }}</span>
                <h3 class="mt-5 text-slate-900 text-[19px] font-bold">{{ $s[0] }}</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">{{ $s[1] }}</p>
            </li>
            @endforeach
        </ol>

        <div class="mt-8 rounded-2xl bg-blue-600 px-6 py-7 sm:px-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left section-fade">
            <div>
                <p class="text-white text-xl sm:text-2xl font-extrabold tracking-tight">Ready in as little as 30 minutes</p>
                <p class="text-blue-100 text-[15px] mt-1">Once your branding and business settings are in place.</p>
            </div>
            <a href="{{ route('how-it-works') }}" class="inline-flex items-center gap-2 rounded-[10px] bg-white px-5 py-3 text-[15px] font-semibold text-blue-700 hover:bg-blue-50">
                How setup works
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═════════════════════════ FEATURES ═════════════════════════ --}}
<section id="capabilities" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Complete feature set</p>
            <h2 class="section-title mt-3">One platform. Every daily operation covered.</h2>
            <p class="section-lead mt-4">Everything your team needs to manage bookings, customers, drivers and payments.</p>
        </div>

        @php
            $features = [
                ['Advanced booking', 'Point-to-point, hourly and airport rides with vehicle choice, passengers and pickup time.', '<path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/>'],
                ['Fare calculator', 'Automatic pricing from base fare, distance and surcharges, based on your rules.', '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01M8 18h8"/>'],
                ['Booking management', 'Every booking in one list with status — confirmed, assigned, on the way, completed.', '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>'],
                ['Customer management', 'Customer profiles, contact details and full booking history in one place.', '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>'],
                ['Driver management', 'Add drivers, assign trips and see who is active or on a ride.', '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><path d="M12 2v7M4.9 19.1L9.9 14M19.1 19.1L14.1 14"/>'],
                ['Online payments', 'Customers pay by card with Stripe or with PayPal when they book.', '<rect x="1" y="4" width="22" height="16" rx="2"/><path d="M1 10h22"/>'],
                ['Multi-language & currency', 'Serve customers in their language and show prices in USD, EUR, GBP, AED and more.', '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>'],
                ['Mobile responsive', 'Works smoothly on desktop, tablet and phone for customers, drivers and staff.', '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>'],
            ];
        @endphp
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($features as $i => $f)
            <div class="card p-6 section-fade" style="transition-delay: {{ ($i % 4) * 0.05 }}s">
                <span class="icon-tile">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $f[2] !!}</svg>
                </span>
                <h3 class="mt-4 text-slate-900 text-[17px] font-bold">{{ $f[0] }}</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-slate-600">{{ $f[1] }}</p>
            </div>
            @endforeach
        </div>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-3 text-center">
            <p class="text-[15px] text-slate-600">Also included: an <a href="{{ route('ai-agent') }}" class="font-semibold text-blue-600 hover:underline">AI voice agent</a> that answers booking calls 24/7.</p>
            <span class="hidden sm:inline text-slate-300">|</span>
            <a href="{{ route('features') }}" class="text-[15px] font-semibold text-blue-600 hover:underline">See all features &rarr;</a>
        </div>
    </div>
</section>

{{-- ═════════════════════════ INDUSTRIES ═════════════════════════ --}}
<section id="industries" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 section-fade">
            <div class="max-w-2xl">
                <p class="eyebrow">Industries we serve</p>
                <h2 class="section-title mt-3">Built for transportation businesses</h2>
                <p class="section-lead mt-4">From a one-car chauffeur service to a growing fleet, LimoSchedule gives you the tools to operate professionally.</p>
            </div>
            <a href="{{ route('solutions') }}" class="btn-outline-light shrink-0">See all 12 industries</a>
        </div>

        @php
            $industries = [
                ['Limo Services', 'A professional, branded booking experience.', 'limo-services', 'limo-services.jpg'],
                ['Black Car Services', 'Seamless reservations for premium clients.', 'black-car-services', 'black-car-services.jpg'],
                ['Taxi Companies', 'Bookings and daily operations in one platform.', 'taxi-companies', 'taxi-companies.jpg'],
                ['Chauffeur Services', 'Customers, drivers and bookings connected.', 'chauffeur-services', 'chauffeur-services.jpg'],
                ['Airport Transfers', 'Reliable, on-time pickups and drop-offs.', 'airport-transfers', 'airport-transfer.jpg'],
                ['Corporate Travel', 'An always-on booking experience for business clients.', 'corporate-travel', 'corporate-travel.jpg'],
            ];
        @endphp
        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($industries as $i => $ind)
            <a href="{{ route($ind[2]) }}" class="card card-hover group overflow-hidden section-fade" style="transition-delay: {{ ($i % 3) * 0.05 }}s">
                <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                    <img src="{{ asset('public/assets/images/industries/'.$ind[3]) }}" alt="{{ $ind[0] }} booking software" width="800" height="450" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500" loading="lazy" decoding="async">
                </div>
                <div class="p-6 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-slate-900 text-[18px] font-bold">{{ $ind[0] }}</h3>
                        <p class="mt-1.5 text-[15px] text-slate-600">{{ $ind[1] }}</p>
                    </div>
                    <svg class="mt-1 shrink-0 text-slate-400 group-hover:text-blue-600 transition-colors" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════════════════════ OWN vs RENT ═════════════════════════ --}}
<section id="comparison" class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto section-fade">
            <p class="eyebrow">Own it, don&rsquo;t rent it</p>
            <h2 class="section-title mt-3">Why keep renting your software?</h2>
            <p class="section-lead mt-4">
                Most limo dispatch software is rented. Publicly listed prices for competing platforms run roughly <strong class="text-slate-900">$99&ndash;$349 per month</strong> &mdash; <strong class="text-slate-900">$1,188&ndash;$4,188</strong> in the first year alone. LimoSchedule is a single $1,999 payment.
            </p>
        </div>

        <div class="mt-14 grid md:grid-cols-2 gap-5">
            <div class="card p-8 section-fade">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-slate-400">Typical SaaS platform</p>
                <p class="mt-3 text-slate-900 text-3xl font-extrabold">$99&ndash;$349<span class="text-base font-semibold text-slate-500"> / month</span></p>
                <ul class="mt-6 space-y-3 text-[15.5px] text-slate-600 check-list check-muted">
                    <li>Monthly subscription, forever</li>
                    <li>Generic platform experience</li>
                    <li>Limited branding flexibility</li>
                    <li>Pay more as your business grows</li>
                    <li>Ongoing dependency on the vendor</li>
                </ul>
            </div>
            <div class="card p-8 border-2 !border-blue-600 relative section-fade" style="transition-delay:.08s">
                <span class="absolute -top-3 left-8 rounded-full bg-blue-600 px-3 py-1 text-[12px] font-bold text-white">Complete solution</span>
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">LimoSchedule</p>
                <p class="mt-3 text-slate-900 text-3xl font-extrabold">$1,999<span class="text-base font-semibold text-slate-500"> one time</span></p>
                <ul class="mt-6 space-y-3 text-[15.5px] text-slate-700 check-list">
                    <li>One-time payment, no subscription</li>
                    <li>Complete white-label platform</li>
                    <li>Your brand, your domain</li>
                    <li>Website + Customer + Driver + Admin</li>
                    <li>Setup done for you, ready to launch fast</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ═════════════════════════ PRICING ═════════════════════════ --}}
<section id="pricing" class="py-20 lg:py-28">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Pricing</p>
            <h2 class="section-title mt-3">Launch your platform. Pay once.</h2>
            <p class="section-lead mt-4">One-time payment &middot; No monthly fees &middot; No hidden costs</p>
        </div>

        <div class="mt-14 grid lg:grid-cols-[1.25fr_1fr] gap-5">
            <div class="card p-8 sm:p-10 shadow-[0_30px_60px_-30px_rgba(37,99,235,.35)] section-fade">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h3 class="text-slate-900 text-xl font-bold">Complete Platform License</h3>
                        <p class="mt-1.5 text-[15px] text-slate-600">Everything you need to run your transportation business under your own brand.</p>
                    </div>
                    <span class="rounded-full bg-green-50 border border-green-200 px-3 py-1 text-[12.5px] font-semibold text-green-700">No subscription, ever</span>
                </div>
                <p class="mt-7 flex items-baseline gap-2">
                    <span class="text-slate-900 text-5xl sm:text-6xl font-extrabold tracking-tight">$1,999</span>
                    <span class="text-slate-500 font-medium">one-time</span>
                </p>
                <ul class="mt-7 grid sm:grid-cols-2 gap-3 text-[15.5px] text-slate-700 check-list">
                    <li>Website, Customer, Driver &amp; Admin</li>
                    <li>Your branding and your domain</li>
                    <li>Ready to launch in ~30 minutes</li>
                    <li>No limits on bookings</li>
                    <li>Stripe &amp; PayPal built in</li>
                    <li>Multi-language &amp; multi-currency</li>
                </ul>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="#contact" class="btn-cta btn-primary"><span>Get Started Today</span></a>
                    <a href="{{ route('pricing') }}" class="btn-outline-light">Full pricing details</a>
                </div>
            </div>

            <div class="card p-8 sm:p-10 bg-slate-50 section-fade" style="transition-delay:.08s">
                <h3 class="text-slate-900 text-xl font-bold">Need something custom?</h3>
                <p class="mt-2 text-[15.5px] leading-relaxed text-slate-600">Multi-fleet deployments, custom integrations or specific business requirements &mdash; let&rsquo;s talk about what your business needs.</p>
                <ol class="mt-6 space-y-3 text-[15px] text-slate-700">
                    <li class="flex gap-3"><span class="font-bold text-blue-600">1.</span>Tell us about your business and requirements</li>
                    <li class="flex gap-3"><span class="font-bold text-blue-600">2.</span>We walk you through what&rsquo;s included and how it fits</li>
                    <li class="flex gap-3"><span class="font-bold text-blue-600">3.</span>Get clear answers before you decide &mdash; no pressure</li>
                </ol>
                <a href="{{ $waExpert }}" target="_blank" rel="noopener" class="btn-outline-light mt-8 w-full">Talk to an Expert</a>
            </div>
        </div>
    </div>
</section>

@if(isset($latestPosts) && $latestPosts->count())
{{-- ═════════════════════════ LATEST FROM THE BLOG ═════════════════════════ --}}
<section id="latest-articles" class="py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 section-fade">
            <div class="max-w-2xl">
                <p class="eyebrow">From the blog</p>
                <h2 class="section-title mt-3">Guides for limo &amp; chauffeur businesses</h2>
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
            <p class="section-lead mt-4">Everything you need to know before getting your LimoSchedule platform.</p>
            <p class="mt-6 text-[15px] text-slate-600">Still unsure? <a href="{{ $waExpert }}" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:underline">Ask an expert on WhatsApp</a> or see the <a href="{{ route('faq') }}" class="font-semibold text-blue-600 hover:underline">full FAQ</a>.</p>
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

{{-- ═════════════════════════ CONTACT ═════════════════════════ --}}
<section id="contact" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.35fr] gap-12 lg:gap-16">

        <div class="section-fade">
            <p class="eyebrow">Contact</p>
            <h2 class="section-title mt-3">Get started with LimoSchedule</h2>
            <p class="section-lead mt-4">Tell us about your transportation business and we&rsquo;ll show you how LimoSchedule fits your operations &mdash; no obligation.</p>
            <ul class="mt-8 space-y-3.5 text-[15.5px] text-slate-700 check-list">
                <li>$1,999 one-time payment &mdash; no monthly SaaS fee</li>
                <li>We reply within 4 hours &mdash; usually faster</li>
                <li>Complete white-label platform &mdash; no obligation</li>
            </ul>
            <div class="mt-8 card p-5 flex items-center gap-4">
                <span class="icon-tile !bg-green-50 !text-green-600">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                </span>
                <div>
                    <p class="text-slate-900 font-semibold">Prefer WhatsApp?</p>
                    <a href="{{ $waExpert }}" target="_blank" rel="noopener" class="text-[15px] font-semibold text-blue-600 hover:underline">Talk to an expert now &rarr;</a>
                </div>
            </div>
        </div>

        <div class="section-fade card p-6 sm:p-8 lg:p-10 bg-slate-50 shadow-[0_30px_80px_-40px_rgba(15,23,42,.35)]">
            <h3 class="text-slate-900 text-[22px] font-bold">Request your private demo</h3>
            <p class="mt-1.5 text-[15px] text-slate-600">Share a few details and we&rsquo;ll walk you through how LimoSchedule can run your business.</p>

            <form id="contactForm" action="{{ route('demo.store') }}" method="POST" class="mt-7 space-y-5">
                @csrf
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
                    <p class="text-[13px] text-slate-500 mb-3">Helps us suggest the right setup for your business.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" role="radiogroup" aria-label="Planned investment">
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

                <button type="submit" id="cfSubmitBtn" class="btn-cta btn-primary w-full" style="padding: 16px 28px; font-size: 16px;">
                    <span>Request My Demo</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
                <p class="text-center text-[13px] text-slate-500">Your information is private and never shared. See our <a href="{{ route('privacy-policy') }}" class="underline hover:text-slate-900">Privacy Policy</a>.</p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    $('#cf_country').select2({ placeholder: 'Select your country…', allowClear: false, width: '100%' });
    $('#contactForm').on('submit', function () {
        var btn = document.getElementById('cfSubmitBtn');
        if (btn) { btn.disabled = true; btn.querySelector('span').textContent = 'Sending…'; }
    });
});
</script>
@endpush
