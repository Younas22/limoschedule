@extends('layouts.public')

@php
    // One platform, three ways to buy it. The software is identical in every
    // package — they differ only in how long support and updates are covered.
    $support = 149;   // support from year 2, per year
    $updates = 149;   // lifetime updates, once
    $packages = [
        [
            'key' => 'launch', 'name' => 'Launch', 'price' => 1999,
            'for' => 'Everything you need to go live, with a full year of support and updates.',
            'plus' => ['1 year of support', '1 year of updates'],
            'after' => 'After year 1 (optional): support $'.$support.'/year · lifetime updates $'.$updates.' once.',
        ],
        [
            'key' => 'growth', 'name' => 'Growth', 'price' => 1999 + $updates, 'pick' => 'Most popular',
            'for' => 'Launch plus every future version of LimoSchedule — never pay for an update again.',
            'plus' => ['1 year of support', 'Lifetime updates'],
            'after' => 'After year 1 (optional): support $'.$support.'/year. Updates stay free forever.',
        ],
        [
            'key' => 'complete', 'name' => 'Complete', 'price' => 1999 + $updates + $support,
            'for' => 'Lifetime updates and two full years of support — nothing to think about until year 3.',
            'plus' => ['2 years of support', 'Lifetime updates'],
            'after' => 'From year 3 (optional): support $'.$support.'/year. Updates stay free forever.',
        ],
    ];
    $platform = ['Booking website', 'Customer panel', 'Driver panel', 'Admin dashboard', 'Live flight tracking', 'Stripe & PayPal', 'Your brand & domain', 'Setup done for you'];

    $faqs = [
        ['Do you charge per ride or per booking?', 'No. LimoSchedule charges $0 per ride, $0 per booking and $0 per driver — on every package, forever. You pay once for the software and keep 100% of your fares.'],
        ['Is LimoSchedule a monthly subscription?', 'No. Every package is a one-time payment, from $1,999. The only recurring option is support from year 2 at $149 a year, and it is optional — your platform keeps working without it.'],
        ['What is the difference between the three packages?', 'The software is exactly the same in all three. Launch includes 1 year of support and updates. Growth adds lifetime updates ($149). Complete adds lifetime updates and a second year of support ($149 + $149).'],
        ['What happens after the first year?', 'Your platform keeps running and stays yours. If you want help from our team after year 1, support is $149 a year. If you want new versions and features after year 1, lifetime updates are $149 once. Both are optional.'],
        ['What is included in support and in updates?', 'Support is help from our team by WhatsApp and email with setup, settings and any problem in the software. Updates are new versions of LimoSchedule — new features (like live flight tracking), improvements and fixes — installed on your platform.'],
        ['Can I add lifetime updates or support later?', 'Yes. You can add lifetime updates ($149 once) or support ($149 a year) at any time, so you can start with Launch and upgrade when you need to.'],
        ['Do I pay more as my bookings grow?', "No. There are no limits on bookings, drivers or vehicles, and the price never changes as your business grows."],
        ['How quickly can I launch after payment?', 'Most businesses are configured and ready to launch in as little as 30 minutes once your branding and business settings are in place.'],
        ['Can I see the platform before I pay?', 'Yes. Book a free demo and we will walk you through the booking website, customer panel, driver panel and admin dashboard before you buy.'],
        ['What if my business has custom requirements?', "If you need custom integrations or a setup beyond the standard platform, our team can walk you through what's possible."],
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
                    "price": "{{ $pkg['price'] }}",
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
    $yes = '<span class="pr-yes" aria-label="Included"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg></span>';
@endphp

{{-- ═════════ HERO ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        @php $breadcrumbs = [['label' => 'Home', 'url' => url('/')], ['label' => 'Pricing', 'url' => null]]; @endphp
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400"><a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span> <span class="text-slate-200">Pricing</span></nav>
    </div>
    <div class="relative max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-40 lg:pt-14 text-center pop-in">
        <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">Pricing</p>
        <h1 class="mt-4 font-extrabold tracking-tight leading-[1.06]" style="font-size: clamp(2.3rem, 1.3rem + 3.6vw, 3.8rem);">
            Pay once. <span class="text-shine">$0 per ride. Forever.</span>
        </h1>
        <p class="mt-6 text-[17.5px] leading-relaxed text-slate-300 max-w-2xl mx-auto">
            Other limo platforms charge you every month &mdash; and many take a cut of every trip. LimoSchedule is a one-time payment from <strong class="text-white">$1,999</strong>. Same complete platform in every package; you only choose how long support and updates are covered.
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
                <p class="pr-price"><b>{{ $money($pkg['price']) }}</b><span>one-time</span></p>
                <span class="pr-zero">$0 per ride &middot; $0 per month</span>
                <ul class="pr-list check-list">
                    <li class="pr-plus">Complete platform &mdash; all features</li>
                    @foreach($pkg['plus'] as $x)<li class="pr-plus">{{ $x }}</li>@endforeach
                    <li>Unlimited bookings, drivers &amp; vehicles</li>
                    <li>White-label: your logo, colors &amp; domain</li>
                    <li>Setup done for you</li>
                </ul>
                <p class="pr-after">{{ $pkg['after'] }}</p>
                <a href="{{ route('contact') }}?package={{ $pkg['key'] }}" class="btn-cta {{ !empty($pkg['pick']) ? 'btn-primary' : 'btn-outline' }}" style="padding:15px 24px;"><span>Choose {{ $pkg['name'] }}</span></a>
            </div>
            @endforeach
        </div>
        <p class="mt-10 text-center text-[14.5px] text-slate-500">Not sure yet? <a href="{{ route('demo') }}" class="font-semibold text-blue-600 hover:underline">See the live demo</a> or <a href="{{ $wa }}" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:underline">ask us on WhatsApp</a>.</p>
    </div>
</section>

{{-- ═════════ PACKAGE COMPARISON ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Compare packages</p>
            <h2 class="section-title mt-3">Same software. You choose the cover.</h2>
            <p class="section-lead mt-4">No feature tiers and no &ldquo;upgrade to unlock.&rdquo; Every package gets every feature &mdash; only support and updates differ.</p>
        </div>
        <div class="mt-12 overflow-x-auto rounded-2xl border border-slate-200 bg-white section-fade">
            <table class="cmp w-full min-w-[680px] text-[15px] text-slate-700">
                <thead>
                    <tr>
                        <th class="w-[34%]"></th>
                        @foreach($packages as $pkg)
                        <th class="c {{ !empty($pkg['pick']) ? 'us !text-blue-700' : '' }}">{{ $pkg['name'] }}<br><span class="text-[17px] normal-case tracking-normal font-extrabold text-slate-900">{{ $money($pkg['price']) }}</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="grp"><th colspan="4">Fees</th></tr>
                    @foreach([['Payment', 'One-time', 'One-time', 'One-time'], ['Monthly fee', '$0', '$0', '$0'], ['Per ride / per booking fee', '$0', '$0', '$0'], ['Per driver / per vehicle fee', '$0', '$0', '$0']] as $r)
                    <tr><th class="font-semibold text-slate-900">{{ $r[0] }}</th>@foreach([1,2,3] as $c)<td class="c {{ $c === 2 ? 'us' : '' }}">{{ $r[$c] }}</td>@endforeach</tr>
                    @endforeach

                    <tr class="grp"><th colspan="4">Platform &mdash; included in every package</th></tr>
                    @foreach(['Booking website with live fare quotes', 'Customer panel', 'Driver panel', 'Admin dashboard & dispatch', 'Live flight tracking for airport pickups', 'Stripe & PayPal payments, coupons, PDF invoices', 'Multi-language & multi-currency', 'White-label branding & your domain', 'Unlimited bookings, drivers & vehicles', 'Done-for-you setup'] as $f)
                    <tr><th class="font-medium text-slate-700">{{ $f }}</th>@foreach([1,2,3] as $c)<td class="c {{ $c === 2 ? 'us' : '' }}">{!! $yes !!}</td>@endforeach</tr>
                    @endforeach

                    <tr class="grp"><th colspan="4">Support &amp; updates</th></tr>
                    <tr><th class="font-semibold text-slate-900">Support from our team</th><td class="c">1 year</td><td class="c us">1 year</td><td class="c"><strong class="text-slate-900">2 years</strong></td></tr>
                    <tr><th class="font-semibold text-slate-900">Updates &amp; new features</th><td class="c">1 year</td><td class="c us"><strong class="text-slate-900">Lifetime</strong></td><td class="c"><strong class="text-slate-900">Lifetime</strong></td></tr>
                    <tr><th class="font-semibold text-slate-900">Support after it ends</th><td class="c">$149 / year</td><td class="c us">$149 / year</td><td class="c">$149 / year (from year 3)</td></tr>
                    <tr><th class="font-semibold text-slate-900">Lifetime updates later</th><td class="c">$149 once</td><td class="c us">Included</td><td class="c">Included</td></tr>
                    <tr><th class="font-semibold text-slate-900">Total for 2 years, fully covered</th><td class="c">$2,297</td><td class="c us">$2,297</td><td class="c"><strong class="text-slate-900">$2,297</strong></td></tr>
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-center text-[13px] text-slate-400">&ldquo;Fully covered&rdquo; = support for 2 years plus lifetime updates. Support and updates are optional &mdash; your platform keeps working without them.</p>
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
            <div class="pr-addon section-fade">
                <p class="text-[13px] font-bold uppercase tracking-[0.1em] text-blue-600">Lifetime updates</p>
                <b class="mt-2">$149 <small>once</small></b>
                <p class="mt-3 text-[15px] text-slate-600">Every future version of LimoSchedule &mdash; new features, improvements and fixes &mdash; for as long as you use it.</p>
            </div>
            <div class="pr-addon section-fade">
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
                        ['Price', '<strong class="text-slate-900">$1,999 once</strong>', '$99 / month', '$149 / month'],
                        ['Setup fee', 'Included', '$299', '$299'],
                        ['Per ride fee', '<strong class="text-green-700">$0</strong>', '+$0.25 per trip', '3.4% + $0.30 per card payment'],
                        ['Branded passenger experience', 'Included', 'Passenger app $199 + $99 / month', 'Branded app $499 / month + $1,000 setup'],
                        ['3-year cost (software only)', '<strong class="text-slate-900">$2,446</strong><br><span class="text-[13px] text-slate-500">Launch + lifetime updates + support yrs 2&ndash;3</span>', '<strong class="text-slate-900">$5,213</strong><br><span class="text-[13px] text-slate-500">$299 + 36 &times; ($99 + $37.50 trip fees)</span>', '<strong class="text-slate-900">$5,663</strong><br><span class="text-[13px] text-slate-500">$299 + 36 &times; $149, before card fees</span>'],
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
                ['Pick a package', 'Launch, Growth or Complete — same platform.'],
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

@include('partials.brand._cta-band', ['ctaTitle' => 'Pay once. <span class="text-shine">$0 per ride, forever.</span>'])
@endsection
