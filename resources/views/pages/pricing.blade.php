@extends('layouts.public')

@php
    // Three one-time packages. Starter is the booking website + admin only;
    // Professional adds the passenger and driver apps and every extra;
    // Complete is Professional with lifetime updates and 2 years of support.
    $support = 149;   // support from year 2, per year
    $updates = 149;   // lifetime updates, once
    $packages = [
        [
            'key' => 'starter', 'name' => 'Starter', 'price' => 999,
            'for' => 'Take bookings on your own branded website and run them from one admin dashboard.',
            'inherit' => null,
            'yes' => ['Booking website with live fare quotes', 'Admin dashboard & dispatch', 'Dynamic pricing rules', 'Stripe & PayPal payments', 'Google Maps address search', 'PDF invoices', 'Your brand & domain', '1 year support & updates'],
            'no' => ['Customer panel', 'Driver panel', 'Live flight tracking', '30+ languages & multi-currency', 'Coupons, wallet & reviews'],
            'after' => 'After year 1 (optional): support $'.$support.'/year · lifetime updates $'.$updates.' once.',
        ],
        [
            'key' => 'professional', 'name' => 'Professional', 'price' => 1999, 'pick' => 'Most popular',
            'for' => 'The complete platform: passengers, drivers and dispatch working together.',
            'inherit' => 'Everything in Starter, plus',
            'yes' => ['Customer panel', 'Driver panel', 'Live flight tracking', '30+ languages & multi-currency', 'Coupons, wallet & reviews', 'Push & WhatsApp notifications', '1 year support & updates'],
            'no' => [],
            'after' => 'After year 1 (optional): support $'.$support.'/year · lifetime updates $'.$updates.' once.',
        ],
        [
            'key' => 'complete', 'name' => 'Complete', 'price' => 1999 + $updates + $support,
            'for' => 'Professional with every future update and two full years of support.',
            'inherit' => 'Everything in Professional, plus',
            'yes' => ['Lifetime updates', '2 years of support', 'Priority WhatsApp support'],
            'no' => [],
            'after' => 'From year 3 (optional): support $'.$support.'/year. Updates stay free forever.',
        ],
    ];

    $panels = [
        ['Booking Website', 'globe', null, ['One-way, round trip, hourly, airport & corporate', 'Instant fare quote with full breakdown', 'Google Maps address search & extra stops', 'Flight number for airport pickups', 'Coupon codes at checkout', 'Mobile-first, dark & light mode']],
        ['Admin Dashboard', 'chart', null, ['Bookings, dispatch & live fleet map', 'Dynamic pricing: night, weekend, airport, tolls', 'Pickup & return-to-base distance charges', 'Vehicles, drivers & customers', 'Reports, revenue & charts', 'Website pages, blog & SEO, team roles']],
        ['Customer Panel', 'user', 'Professional', ['Upcoming & past trips', 'Driver, car & ETA for the next ride', 'Live flight status for airport pickups', 'PDF invoices, wallet & saved addresses', 'Rebook in one tap, reviews & support', 'Works like an app on the phone']],
        ['Driver Panel', 'car', 'Professional', ['Go online / offline', 'Assigned rides with route & call passenger', 'Flight status before airport pickups', 'Earnings & commission overview', 'Ratings and reviews', 'Push notifications for new rides']],
    ];

    $integrations = [
        ['Stripe', 'stripe', '#635BFF', 'Cards'],
        ['PayPal', 'paypal', '#003087', 'Checkout'],
        ['Google Maps', 'google-maps', '#34A853', 'Places & distance'],
        ['AeroDataBox', 'aerodatabox', '#14B8A6', 'Flight tracking'],
        ['WhatsApp', 'whatsapp', '#25D366', 'Booking alerts'],
        ['Web Push', 'web-push', '#F59E0B', 'Notifications'],
        ['Email (SMTP)', 'smtp', '#2563EB', 'Confirmations'],
        ['Wallet', 'wallet', '#0F172A', 'Customer credit'],
    ];
    $languages = [
        ['English', 'gb'], ['العربية', 'sa'], ['اردو', 'pk'], ['Deutsch', 'de'], ['Français', 'fr'],
        ['Español', 'es'], ['Italiano', 'it'], ['Português', 'pt'], ['Nederlands', 'nl'], ['Türkçe', 'tr'],
        ['Русский', 'ru'], ['Polski', 'pl'], ['Svenska', 'se'], ['हिन्दी', 'in'], ['中文', 'cn'],
        ['日本語', 'jp'], ['한국어', 'kr'], ['فارسی', 'ir'], ['עברית', 'il'], ['Bahasa Indonesia', 'id'],
    ];

    $faqs = [
        ['Do you charge per ride or per booking?', 'No. LimoSchedule charges $0 per ride, $0 per booking and $0 per driver — on every package, forever. You pay once for the software and keep 100% of your fares.'],
        ['What is the difference between the three packages?', 'Starter ($999) is your branded booking website plus the admin dashboard. Professional ($1,999) adds the customer panel, driver panel, live flight tracking, 30+ languages, coupons, wallet and notifications. Complete ($2,297) is Professional with lifetime updates, two years of support and priority support.'],
        ['Is LimoSchedule a monthly subscription?', 'No. Every package is a one-time payment, from $999. The only recurring option is support from year 2 at $149 a year, and it is optional — your platform keeps working without it.'],
        ['What happens after the first year?', 'Your platform keeps running and stays yours. Support after year 1 is $149 a year, and lifetime updates are $149 once. Both are optional, and Complete already includes lifetime updates and a second year of support.'],
        ['What is included in support and in updates?', 'Support is help from our team by WhatsApp and email with setup, settings and any problem in the software. Updates are new versions of LimoSchedule — new features (like live flight tracking), improvements and fixes.'],
        ['Can I start with Starter and upgrade later?', 'Yes. You can move from Starter to Professional when you are ready for customer and driver apps — contact us and we will upgrade your platform.'],
        ['Which languages and payment methods are supported?', 'Professional and Complete let you add 30+ languages, including right-to-left languages such as Arabic and Urdu, and run the site in several currencies. Every package takes online payments with Stripe and PayPal.'],
        ['Do I pay more as my bookings grow?', "No. There are no limits on bookings, drivers or vehicles, and the price never changes as your business grows."],
        ['Can I see the platform before I pay?', 'Yes. Book a free demo and we will walk you through the booking website, customer panel, driver panel and admin dashboard before you buy.'],
    ];
    $money = fn ($n) => '$'.number_format($n);
@endphp

@push('styles')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@graph": [
        {
            "@@type": "Organization",
            "@@id": "{{ url('/') }}#organization",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "logo": "{{ url('public/logo/logo-dark.png') }}"
        },
        {
            "@@type": "WebSite",
            "@@id": "{{ url('/') }}#website",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "SoftwareApplication",
            "name": "LimoSchedule",
            "url": "{{ route('pricing') }}",
            "applicationCategory": "BusinessApplication",
            "operatingSystem": "Web",
            "description": "White-label transportation booking platform with a booking website, customer panel, driver panel and admin dashboard. One-time payment, no monthly fee and no per-ride fee.",
            "offers": [
@foreach ($packages as $i => $pkg)
                {
                    "@@type": "Offer",
                    "name": "{{ $pkg['name'] }}",
                    "price": "{{ \App\Support\Promo::price($pkg['price']) }}",@if(\App\Support\Promo::active())
                    "priceValidUntil": "{{ \App\Support\Promo::endsAt()->toDateString() }}",@endif
                    "priceCurrency": "USD",
                    "availability": "https://schema.org/InStock",
                    "url": "{{ route('pricing') }}#packages"
                }{{ $loop->last ? '' : ',' }}
@endforeach
            ],
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "FAQPage",
            "mainEntity": [
@foreach ($faqs as $f)
                { "@@type": "Question", "name": @json($f[0]), "acceptedAnswer": { "@@type": "Answer", "text": @json($f[1]) } }{{ $loop->last ? '' : ',' }}
@endforeach
            ]
        }
    ]
}
</script>
@endpush

@section('no_footer_cta', '1')

@section('content')
@php
    $wa = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule%20pricing.%20Can%20I%20talk%20to%20an%20expert%3F';
    $icons = [
        'globe' => '<path d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/>',
        'chart' => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'user' => '<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0"/>',
        'car' => '<path d="M5 17h14M6 17v2M18 17v2M3 13l2-5a2 2 0 012-1.3h10A2 2 0 0119 8l2 5v4H3v-4z"/><circle cx="7.5" cy="14" r="1"/><circle cx="16.5" cy="14" r="1"/>',
    ];
    $yes = '<span class="pr-yes" aria-label="Included"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg></span>';
@endphp

{{-- ═════════ HERO ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400"><a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span> <span class="text-slate-200">Pricing</span></nav>
    </div>
    <div class="relative max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-40 lg:pt-14 text-center pop-in">
        <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">Pricing</p>
        <h1 class="mt-4 font-extrabold tracking-tight leading-[1.06]" style="font-size: clamp(2.3rem, 1.3rem + 3.6vw, 3.8rem);">
            Pay once. <span class="text-shine">$0 per ride. Forever.</span>
        </h1>
        <p class="mt-6 text-[17.5px] leading-relaxed text-slate-300 max-w-2xl mx-auto">
            Other limo platforms charge you every month &mdash; and many take a cut of every trip. LimoSchedule is a one-time payment from <strong class="text-white">@include('partials._price', ['amount' => 999])</strong>@if(\App\Support\Promo::active()) &mdash; {{ \App\Support\Promo::percent() }}% off every package until {{ \App\Support\Promo::endsAt()->format('j F') }}@endif. Start with your booking website and admin, or get the complete platform with customer and driver apps.
        </p>
        <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 justify-center text-[14.5px] text-slate-300">
            @foreach(['No subscription', '$0 per ride or booking', 'No per-driver fees', 'Unlimited bookings'] as $p)
            <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ═════════ PACKAGES ═════════ --}}
<section id="packages" class="relative bg-slate-50 pb-20 lg:pb-28 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 -mt-28 relative">
        <div class="pr-cards">
            @foreach($packages as $i => $pkg)
            <div class="pr-card {{ !empty($pkg['pick']) ? 'pr-card--pick' : '' }} pop-in" style="animation-delay: {{ .08 * $i }}s">
                @if(!empty($pkg['pick']))<span class="pr-badge">{{ $pkg['pick'] }}</span>@endif
                <p class="pr-name">{{ $pkg['name'] }}</p>
                <p class="pr-for">{{ $pkg['for'] }}</p>
                <p class="pr-price"><b>@include('partials._price', ['amount' => $pkg['price']])</b><span>one-time</span></p>
                <span class="pr-zero">$0 per ride &middot; $0 per month</span>
                @if($pkg['inherit'])<p class="pr-inherit">{{ $pkg['inherit'] }}</p>@endif
                <ul class="pr-list check-list">
                    @foreach($pkg['yes'] as $x)<li class="pr-plus">{{ $x }}</li>@endforeach
                    @foreach($pkg['no'] as $x)<li class="pr-off">{{ $x }}</li>@endforeach
                </ul>
                <p class="pr-after">{{ $pkg['after'] }}</p>
                <a href="{{ \App\Support\Promo::wa((\App\Support\Promo::active() ? 'Hi! I want to claim the '.\App\Support\Promo::percent().'% OFF offer on the ' : "Hi! I'm interested in the ").$pkg['name'].' package of LimoSchedule.') }}" target="_blank" rel="noopener" class="btn-cta {{ !empty($pkg['pick']) ? 'btn-primary' : 'btn-outline' }}" style="padding:15px 24px;" data-cta="pricing-page-{{ $pkg['key'] }}"><span>{{ \App\Support\Promo::active() ? 'Claim '.\App\Support\Promo::percent().'% off — '.$pkg['name'] : 'Choose '.$pkg['name'] }}</span></a>
                <a href="{{ route('contact') }}?package={{ $pkg['key'] }}" class="mt-3 text-center text-[13.5px] font-semibold text-blue-600 hover:underline">or request a quote by email &rarr;</a>
            </div>
            @endforeach
        </div>
        <p class="mt-10 text-center text-[14.5px] text-slate-500">Not sure yet? <a href="{{ route('demo') }}" class="font-semibold text-blue-600 hover:underline">See the live demo</a> or <a href="{{ $wa }}" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:underline">ask us on WhatsApp</a>.</p>
    </div>
</section>

{{-- ═════════ WHAT'S INSIDE ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">What&rsquo;s inside</p>
            <h2 class="section-title mt-3">Four apps. One platform. Your brand.</h2>
            <p class="section-lead mt-4">Everything a limo, chauffeur or taxi company needs &mdash; from the first click on your website to the driver&rsquo;s earnings.</p>
        </div>
        <div class="mt-14 pf-panels">
            @foreach($panels as $i => $pn)
            <div class="pf-panel section-fade" style="transition-delay: {{ $i * .08 }}s">
                <span class="pf-ico"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$pn[1]] !!}</svg></span>
                <span class="pf-tag {{ $pn[2] ? 'pf-tag--pro' : '' }}">{{ $pn[2] ? $pn[2].'+' : 'All packages' }}</span>
                <h3 class="mt-5 text-slate-900 text-[19px] font-bold">{{ $pn[0] }}</h3>
                <ul class="check-list">@foreach($pn[3] as $f)<li>{{ $f }}</li>@endforeach</ul>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ NUMBERS + LANGUAGES ═════════ --}}
<section class="hero-night relative overflow-hidden py-20 lg:py-24 text-white">
    <div class="relative max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="pf-stats">
            @foreach([[4, '', 'apps in one platform'], [30, '+', 'languages, incl. Arabic & Urdu'], [2, '', 'payment gateways built in'], [0, '', 'fee per ride, forever', '$']] as $i => $st)
            <div class="pf-stat section-fade" style="transition-delay: {{ $i * .08 }}s"><b>{{ $st[3] ?? '' }}<span data-count-to="{{ $st[0] }}">{{ $st[0] }}</span>{{ $st[1] }}</b><span>{{ $st[2] }}</span></div>
            @endforeach
        </div>
        <p class="mt-14 text-center text-[13px] font-bold uppercase tracking-[0.14em] text-blue-300 section-fade">Your website and apps in your customers&rsquo; language</p>
    </div>
    <div class="relative mt-6 marquee">
        <div class="marquee-track">@foreach(array_merge($languages, $languages) as $l)<span class="pf-lang"><img src="https://flagcdn.com/w40/{{ $l[1] }}.png" alt="" width="20" height="15" loading="lazy">{{ $l[0] }}</span>@endforeach</div>
    </div>
    <div class="relative mt-4 marquee">
        <div class="marquee-track rev">@foreach(array_merge(array_reverse($languages), array_reverse($languages)) as $l)<span class="pf-lang"><img src="https://flagcdn.com/w40/{{ $l[1] }}.png" alt="" width="20" height="15" loading="lazy">{{ $l[0] }}</span>@endforeach</div>
    </div>
    <p class="relative mt-6 text-center text-[13.5px] text-slate-400 px-5">Right-to-left layouts for Arabic, Urdu, Persian and Hebrew &middot; multi-currency pricing &middot; Professional and Complete</p>
</section>

{{-- ═════════ FLIGHT TRACKING ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
        <div class="section-fade">
            <p class="eyebrow">New &middot; Live flight tracking</p>
            <h2 class="section-title mt-3">Your chauffeur knows when the plane lands</h2>
            <p class="section-lead mt-4">Customers add their flight number when they book an airport pickup. LimoSchedule follows the flight and shows delays, the expected landing time, terminal, gate and baggage belt &mdash; to your dispatcher, the driver and the passenger.</p>
            <ul class="mt-6 grid gap-3 text-[15.5px] text-slate-700 check-list">
                <li>No more waiting at arrivals for a late flight</li>
                <li>Early landing? The driver sees it in time</li>
                <li>Powered by AeroDataBox &mdash; its free plan is enough to start</li>
            </ul>
        </div>
        <div class="section-fade float-card" style="transition-delay:.1s">
            <div class="pf-flight">
                <div class="pf-flight__row">
                    <div><p class="text-[13px] font-semibold text-slate-400">Flight EK201 &middot; Emirates</p></div>
                    <span class="pf-flight__status"><span class="live-dot inline-block w-2 h-2 rounded-full bg-blue-400"></span>In the air</span>
                </div>
                <div class="pf-flight__row mt-6">
                    <div><p class="pf-flight__code">DXB</p><p class="pf-flight__city">Dubai</p></div>
                    <div class="pf-flight__path" aria-hidden="true">
                        <svg class="pf-flight__plane" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" transform="rotate(90 12 12)"/></svg>
                    </div>
                    <div class="text-right"><p class="pf-flight__code">JFK</p><p class="pf-flight__city">New York</p></div>
                </div>
                <div class="pf-flight__grid">
                    <div><small>Scheduled</small><b>14:05</b></div>
                    <div><small>Expected</small><b class="ok">13:36</b></div>
                    <div><small>Delay</small><b class="ok">29 min early</b></div>
                    <div><small>Terminal / Gate</small><b>4 / B22</b></div>
                </div>
                <p class="mt-4 text-[12px] text-slate-500">Example of the flight card in the admin, driver and customer panels.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ PAYMENTS & INTEGRATIONS ═════════ --}}
<section class="py-20 lg:py-24 bg-slate-50 border-y border-slate-200 overflow-hidden">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 text-center section-fade">
        <p class="eyebrow">Payments &amp; integrations</p>
        <h2 class="section-title mt-3">Get paid online from day one</h2>
        <p class="section-lead mt-4">Stripe and PayPal checkout, Google Maps, flight data, WhatsApp, push and email &mdash; connected and ready in every package.</p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <span class="pf-gw"><img src="{{ url('public/assets/images/integrations/stripe.webp') }}" alt="" width="40" height="40">Stripe</span>
            <span class="pf-gw"><img src="{{ url('public/assets/images/integrations/paypal.webp') }}" alt="" width="40" height="40">PayPal</span>
        </div>
        <p class="mt-6 text-[13px] font-semibold uppercase tracking-[0.12em] text-slate-400">Your customers pay with</p>
        <img src="{{ url('public/assets/images/integrations/payments.webp') }}" alt="PayPal, Mastercard, Visa, American Express and Discover" width="228" height="38" class="mx-auto mt-3" loading="lazy">
    </div>
    <div class="mt-12 marquee">
        <div class="marquee-track">
            @foreach(array_merge($integrations, $integrations) as $it)
            @php $logo = collect(['webp', 'svg', 'png'])->map(fn ($ext) => 'assets/images/integrations/'.$it[1].'.'.$ext)->first(fn ($f) => file_exists(public_path($f))); @endphp
            <span class="pf-pill">
                @if($logo)<img src="{{ url('public/'.$logo) }}" alt="" width="26" height="26" loading="lazy">@else<i style="--dot: {{ $it[2] }}"></i>@endif
                {{ $it[0] }}
                <small>{{ $it[3] }}</small>
            </span>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ PACKAGE COMPARISON ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Compare packages</p>
            <h2 class="section-title mt-3">Pick what your business needs today</h2>
            <p class="section-lead mt-4">Every package is a one-time payment with $0 per ride. Start small and move up when you are ready.</p>
        </div>
        <div class="mt-12 overflow-x-auto rounded-2xl border border-slate-200 bg-white section-fade">
            <table class="cmp w-full min-w-[680px] text-[15px] text-slate-700">
                <thead>
                    <tr>
                        <th class="w-[34%]"></th>
                        @foreach($packages as $pkg)
                        <th class="c {{ !empty($pkg['pick']) ? 'us !text-blue-700' : '' }}">{{ $pkg['name'] }}<br><span class="text-[17px] normal-case tracking-normal font-extrabold text-slate-900">@include('partials._price', ['amount' => $pkg['price']])</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rows = [
                            'Fees' => [
                                ['Monthly fee', '$0', '$0', '$0'],
                                ['Per ride / per booking fee', '$0', '$0', '$0'],
                                ['Per driver / per vehicle fee', '$0', '$0', '$0'],
                            ],
                            'Booking website & admin' => [
                                ['Booking website with live fare quotes', 1, 1, 1],
                                ['Admin dashboard, dispatch & live fleet map', 1, 1, 1],
                                ['Dynamic pricing & distance charges', 1, 1, 1],
                                ['Stripe & PayPal payments, PDF invoices', 1, 1, 1],
                                ['Website pages, blog & SEO tools', 1, 1, 1],
                                ['White-label: your logo, colors & domain', 1, 1, 1],
                                ['Unlimited bookings, drivers & vehicles', 1, 1, 1],
                            ],
                            'Apps & extras' => [
                                ['Customer panel', 0, 1, 1],
                                ['Driver panel', 0, 1, 1],
                                ['Live flight tracking', 0, 1, 1],
                                ['30+ languages (incl. RTL) & multi-currency', 0, 1, 1],
                                ['Coupons, wallet & reviews', 0, 1, 1],
                                ['Push & WhatsApp notifications', 0, 1, 1],
                            ],
                            'Support & updates' => [
                                ['Support from our team', '1 year', '1 year', '<strong class="text-slate-900">2 years, priority</strong>'],
                                ['Updates & new features', '1 year', '1 year', '<strong class="text-slate-900">Lifetime</strong>'],
                                ['Support after it ends', '$149 / year', '$149 / year', '$149 / year (from year 3)'],
                                ['Lifetime updates later', '$149 once', '$149 once', 'Included'],
                            ],
                        ];
                        $no = '<span class="pr-no" aria-label="Not included">&mdash;</span>';
                    @endphp
                    @foreach($rows as $group => $list)
                    <tr class="grp"><th colspan="4">{{ $group }}</th></tr>
                    @foreach($list as $r)
                    <tr><th class="font-medium text-slate-700">{{ $r[0] }}</th>@foreach([1,2,3] as $c)<td class="c {{ $c === 2 ? 'us' : '' }}">{!! $r[$c] === 1 ? $yes : ($r[$c] === 0 ? $no : $r[$c]) !!}</td>@endforeach</tr>
                    @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- ═════════ AFTER YEAR ONE ═════════ --}}
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">After year one</p>
            <h2 class="section-title mt-3">Two optional add-ons. Nothing else, ever.</h2>
        </div>
        <div class="mt-12 pr-addons">
            <div class="pr-addon section-fade">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">Support</p>
                <b class="mt-2">$149 <small>/ year</small></b>
                <p class="mt-3 text-[15px] text-slate-600">Help from our team by WhatsApp and email &mdash; settings, questions and any problem in the software. From your second year.</p>
            </div>
            <div class="pr-addon section-fade" style="transition-delay:.08s">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">Lifetime updates</p>
                <b class="mt-2">$149 <small>once</small></b>
                <p class="mt-3 text-[15px] text-slate-600">Every future version of LimoSchedule &mdash; new features, improvements and fixes &mdash; for as long as you use it.</p>
            </div>
            <div class="pr-addon section-fade" style="transition-delay:.16s">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-green-600">Per ride</p>
                <b class="mt-2">$0 <small>forever</small></b>
                <p class="mt-3 text-[15px] text-slate-600">We never take a fee per ride, per booking or per driver. Every dollar your customers pay stays with you.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ VS SAAS ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Own vs. rent</p>
            <h2 class="section-title mt-3">What 3 years really cost</h2>
            <p class="section-lead mt-4">A small operator with about 150 rides a month, on each platform&rsquo;s entry plan.</p>
        </div>
        <div class="mt-12 overflow-x-auto rounded-2xl border border-slate-200 bg-white section-fade">
            <table class="cmp w-full min-w-[680px] text-[15px] text-slate-700">
                <thead><tr><th class="w-[28%]"></th><th class="us !text-blue-700">LimoSchedule</th><th>Limo Anywhere (Core)</th><th>Moovs (Standard)</th></tr></thead>
                <tbody>
                    @foreach([
                        ['Price', '<strong class="text-slate-900">$1,999 once</strong> <span class="text-[13px] text-slate-500">(Professional)</span>', '$99 / month', '$149 / month'],
                        ['Setup fee', 'Included', '$299', '$299'],
                        ['Per ride fee', '<strong class="text-green-700">$0</strong>', '+$0.25 per trip', '3.4% + $0.30 per card payment'],
                        ['Branded passenger experience', 'Included', 'Passenger app $199 + $99 / month', 'Branded app $499 / month + $1,000 setup'],
                        ['3-year cost (software only)', '<strong class="text-slate-900">$2,446</strong><br><span class="text-[13px] text-slate-500">Professional + lifetime updates + support yrs 2&ndash;3</span>', '<strong class="text-slate-900">$5,213</strong><br><span class="text-[13px] text-slate-500">$299 + 36 &times; ($99 + $37.50 trip fees)</span>', '<strong class="text-slate-900">$5,663</strong><br><span class="text-[13px] text-slate-500">$299 + 36 &times; $149, before card fees</span>'],
                    ] as $row)
                    <tr><th class="font-semibold text-slate-900">{{ $row[0] }}</th><td class="us">{!! $row[1] !!}</td><td>{!! $row[2] !!}</td><td>{!! $row[3] !!}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-center text-[13px] text-slate-400">Competitor prices from limoanywhere.com/pricing and moovsapp.com/pricing, checked December 2026. Hosting and payment-processor fees are not included for any platform. Prices change &mdash; check each vendor&rsquo;s page.</p>
    </div>
</section>

{{-- ═════════ CALCULATOR ═════════ --}}
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
        <div class="section-fade">
            <p class="eyebrow">Savings calculator</p>
            <h2 class="section-title mt-3">See how fast LimoSchedule pays for itself</h2>
            <p class="section-lead mt-4">Move the slider to what you pay (or would pay) for booking software each month. At $199/month, LimoSchedule pays for itself in about 10 months &mdash; and every month after that is money you keep.</p>
        </div>
        <div class="section-fade">@include('partials.brand._savings-calc')</div>
    </div>
</section>

{{-- ═════════ AFTER YOU BUY ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">What happens next</p>
            <h2 class="section-title mt-3">From demo to first booking</h2>
        </div>
        <ol class="mt-12 grid md:grid-cols-4 gap-5">
            @foreach([
                ['Free demo', 'See every panel and ask any question.'],
                ['Pick a package', 'Starter, Professional or Complete.'],
                ['We set it up', 'Your logo, colors, domain, currency and languages.'],
                ['Go live', 'Start taking online bookings and payments.'],
            ] as $i => $st)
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
<section class="py-20 lg:py-28 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.8fr] gap-10 lg:gap-16">
        <div class="section-fade lg:sticky lg:top-28 self-start">
            <p class="eyebrow">Pricing FAQ</p>
            <h2 class="section-title mt-3">Straight answers about the price</h2>
            <p class="section-lead mt-4">Still have a question? <a href="{{ $wa }}" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:underline">Ask on WhatsApp</a> or read the <a href="{{ route('faq') }}" class="font-semibold text-blue-600 hover:underline">full FAQ</a>.</p>
        </div>
        <div class="section-fade border-t border-slate-200">
            @foreach($faqs as $i => $f)
            <details class="faq-d" @if($i === 0) open @endif><summary>{{ $f[0] }}</summary><p class="faq-a">{{ $f[1] }}</p></details>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
// Count the headline numbers up when they scroll into view.
(function () {
    var els = document.querySelectorAll('[data-count-to]');
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (!e.isIntersecting) return;
            io.unobserve(e.target);
            var el = e.target, to = +el.dataset.countTo, t0 = null;
            if (!to) return;
            (function step(t) {
                t0 = t0 || t;
                var p = Math.min((t - t0) / 1200, 1);
                el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            })(performance.now());
        });
    }, { threshold: 0.4 });
    els.forEach(function (el) { if (+el.dataset.countTo) { el.textContent = '0'; } io.observe(el); });
})();
</script>
@endpush

@include('partials.brand._cta-band', ['ctaTitle' => 'Pay once from '.\App\Support\Promo::money(\App\Support\Promo::price(999)).'. <span class="text-shine">$0 per ride, forever.</span>'])
@include('partials._conversion-ctas')
@endsection
