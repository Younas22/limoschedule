@extends('layouts.public')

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
            "description": "White-label transportation booking platform with a booking website, customer panel, driver panel and admin dashboard, available for a one-time payment.",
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
                { "@@type": "Question", "name": "Is LimoSchedule a monthly subscription?", "acceptedAnswer": { "@@type": "Answer", "text": "No. LimoSchedule is a one-time payment of $1,999 — there are no recurring subscription fees to use the platform." } },
                { "@@type": "Question", "name": "What exactly is included in the $1,999 price?", "acceptedAnswer": { "@@type": "Answer", "text": "Your one-time payment includes the complete white-label platform — a branded booking website, Customer Panel, Driver Panel and Admin Dashboard — configured and ready to launch." } },
                { "@@type": "Question", "name": "Are there any hidden costs or add-on fees?", "acceptedAnswer": { "@@type": "Answer", "text": "No. The $1,999 price covers the complete platform — no hidden costs, no surprise add-on fees for standard use." } },
                { "@@type": "Question", "name": "Do I pay more as my bookings grow?", "acceptedAnswer": { "@@type": "Answer", "text": "No. There are no limits on bookings — you won't be charged more as your business grows." } },
                { "@@type": "Question", "name": "How quickly can I launch after payment?", "acceptedAnswer": { "@@type": "Answer", "text": "Most businesses are configured and ready to launch in as little as 30 minutes once your branding and business settings are in place." } },
                { "@@type": "Question", "name": "Can I see the platform before I pay?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Book a free demo and we will walk you through the booking website, customer panel, driver panel and admin dashboard before you buy." } },
                { "@@type": "Question", "name": "What if my business has custom requirements?", "acceptedAnswer": { "@@type": "Answer", "text": "If you need custom integrations or a setup beyond the standard platform, our team can walk you through what's possible." } }
            ]
        }
    ]
}
</script>
<style>
    .cmp th, .cmp td { padding: 14px 16px; border-bottom: 1px solid #E2E8F0; text-align: left; vertical-align: top; }
    .cmp thead th { font-size: 13px; text-transform: uppercase; letter-spacing: .06em; color: #64748B; }
    .cmp .us { background: #EFF6FF; }
</style>
@endpush

@section('no_footer_cta', '1')

@section('content')
@php
    $wa = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule%20pricing.%20Can%20I%20talk%20to%20an%20expert%3F';
    $faqs = [
        ['Is LimoSchedule a monthly subscription?', 'No. LimoSchedule is a one-time payment of $1,999 — there are no recurring subscription fees to use the platform.'],
        ['What exactly is included in the $1,999 price?', 'Your one-time payment includes the complete white-label platform — a branded booking website, Customer Panel, Driver Panel and Admin Dashboard — configured and ready to launch.'],
        ['Are there any hidden costs or add-on fees?', 'No. The $1,999 price covers the complete platform — no hidden costs, no surprise add-on fees for standard use.'],
        ['Do I pay more as my bookings grow?', "No. There are no limits on bookings — you won't be charged more as your business grows."],
        ['How quickly can I launch after payment?', 'Most businesses are configured and ready to launch in as little as 30 minutes once your branding and business settings are in place.'],
        ['What if my business has custom requirements?', "If you need custom integrations or a setup beyond the standard platform, our team can walk you through what's possible."],
        ['Can I see the platform before I pay?', 'Yes. Book a free demo and we will walk you through the booking website, customer panel, driver panel and admin dashboard before you buy.'],
    ];
@endphp

{{-- ═════════ HERO ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        @php $breadcrumbs = [['label' => 'Home', 'url' => url('/')], ['label' => 'Pricing', 'url' => null]]; @endphp
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400"><a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span> <span class="text-slate-200">Pricing</span></nav>
    </div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-20 lg:pt-14 lg:pb-24 grid lg:grid-cols-[1.1fr_1fr] gap-12 items-center">
        <div class="text-center lg:text-left pop-in">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">Pricing</p>
            <h1 class="mt-4 font-extrabold tracking-tight leading-[1.06]" style="font-size: clamp(2.3rem, 1.3rem + 3.6vw, 3.8rem);">
                One payment.<br><span class="text-shine">Zero monthly fees.</span>
            </h1>
            <p class="mt-6 text-[17.5px] leading-relaxed text-slate-300 max-w-xl mx-auto lg:mx-0">
                Other limo platforms charge you every month, forever. LimoSchedule gives you the complete white-label booking platform for <strong class="text-white">$1,999 once</strong> &mdash; and it&rsquo;s yours to keep.
            </p>
            <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 justify-center lg:justify-start text-[14.5px] text-slate-300">
                @foreach(['No subscription', 'No per-ride commission', 'No per-driver fees', 'Unlimited bookings'] as $p)
                <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Price card --}}
        <div class="relative pop-in" style="animation-delay:.12s">
            <div class="absolute -inset-6 bg-blue-600/30 blur-3xl rounded-full" aria-hidden="true"></div>
            <div class="relative rounded-3xl bg-white text-slate-900 p-8 sm:p-10 shadow-2xl">
                <div class="flex items-center justify-between gap-3">
                    <p class="font-bold text-lg">Complete Platform License</p>
                    <span class="rounded-full bg-green-50 border border-green-200 px-3 py-1 text-[12px] font-bold text-green-700 whitespace-nowrap">Pay once</span>
                </div>
                <p class="mt-6 flex items-end gap-2"><span class="text-6xl font-extrabold tracking-tight">$1,999</span><span class="pb-2 text-slate-500 font-medium whitespace-nowrap">one-time</span></p>
                <p class="mt-2 text-[14.5px] text-slate-500">vs. $99&ndash;$349 <em>per month</em> with typical SaaS platforms</p>
                <ul class="mt-7 grid sm:grid-cols-2 gap-x-5 gap-y-3 text-[15px] text-slate-700 check-list">
                    <li>Booking website</li><li>Customer panel</li><li>Driver panel</li><li>Admin dashboard</li>
                    <li>Fare calculator</li><li>Stripe &amp; PayPal</li><li>Your brand &amp; domain</li><li>Setup done for you</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn-cta btn-primary w-full mt-8" style="padding:16px 28px; font-size:16.5px;"><span>Get Started Today</span></a>
                <a href="{{ route('demo') }}" class="mt-3 block text-center text-[14.5px] font-semibold text-blue-600 hover:underline">Or see the live demo first &rarr;</a>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ EVERYTHING INCLUDED ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">What you get for $1,999</p>
            <h2 class="section-title mt-3">A complete transportation business platform &mdash; not a starter plan</h2>
            <p class="section-lead mt-4">No feature tiers. No &ldquo;upgrade to unlock.&rdquo; Every license gets everything.</p>
        </div>
        @php
            $groups = [
                ['Booking Website', 'website-features', ['One-way, round-trip, hourly & airport rides', 'Live fare quotes', 'Unlimited stops', 'Coupon codes', 'PDF invoices']],
                ['Customer Panel', 'customer-panel-features', ['Upcoming rides & history', 'Driver tracking', 'Payments & invoices', 'Mobile responsive']],
                ['Driver Panel', 'driver-panel-features', ['Assigned trips', 'Pickup & drop-off details', 'Status updates', 'Earnings overview']],
                ['Admin Dashboard', 'admin-panel-features', ['Bookings & dispatch', 'Fleet & drivers', 'Pricing & surge rules', 'Reports & team roles']],
            ];
        @endphp
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($groups as $i => $g)
            <div class="card card-hover p-7 section-fade" style="transition-delay: {{ $i * .06 }}s">
                <h3 class="text-slate-900 text-[19px] font-bold">{{ $g[0] }}</h3>
                <ul class="mt-5 space-y-3 text-[15px] text-slate-700 check-list">@foreach($g[2] as $f)<li>{{ $f }}</li>@endforeach</ul>
                <a href="{{ route($g[1]) }}" class="mt-6 inline-flex items-center gap-1.5 text-[14.5px] font-semibold text-blue-600 hover:gap-2.5 transition-all">Details &rarr;</a>
            </div>
            @endforeach
        </div>
        <div class="mt-8 rounded-2xl bg-slate-50 border border-slate-200 p-6 sm:p-8 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[15px] font-medium text-slate-700 section-fade">
            <span class="text-slate-400 font-bold uppercase text-[12.5px] tracking-[0.12em]">Also included</span>
            @foreach(['Stripe & PayPal', 'Google Maps', 'Push notifications', 'Multi-language', 'Multi-currency', 'White-label branding', 'Done-for-you setup'] as $x)
            <span class="inline-flex items-center gap-2"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $x }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ COMPARE ═════════ --}}
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">Compare</p>
            <h2 class="section-title mt-3">Own vs. rent: the real difference</h2>
        </div>
        <div class="mt-12 overflow-x-auto rounded-2xl border border-slate-200 bg-white section-fade">
            <table class="cmp w-full min-w-[620px] text-[15px] text-slate-700">
                <thead><tr><th class="w-[38%]"></th><th class="us !text-blue-700">LimoSchedule</th><th>Typical SaaS platform</th></tr></thead>
                <tbody>
                    @foreach([
                        ['Price', '<strong class="text-slate-900">$1,999 once</strong>', '$99–$349 every month'],
                        ['First-year cost', '<strong class="text-slate-900">$1,999</strong>', '$1,188–$4,188'],
                        ['Cost as you grow', 'Stays the same', 'Often rises with drivers or bookings'],
                        ['Branding', 'Fully white-label — your logo & domain', 'Often limited'],
                        ['Website + customer + driver + admin', 'All included', 'Varies by plan'],
                        ['Setup', 'Done for you, ~30 minutes', 'Usually self-service'],
                    ] as $row)
                    <tr><th class="font-semibold text-slate-900">{{ $row[0] }}</th><td class="us">{!! $row[1] !!}</td><td class="text-slate-500">{{ $row[2] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-center text-[13px] text-slate-400">SaaS range based on publicly listed prices of competing limo platforms.</p>
    </div>
</section>

{{-- ═════════ CALCULATOR ═════════ --}}
<section class="py-20 lg:py-28 bg-white">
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
<section class="py-20 lg:py-28 bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto section-fade">
            <p class="eyebrow">What happens next</p>
            <h2 class="section-title mt-3">From demo to first booking</h2>
        </div>
        <ol class="mt-12 grid md:grid-cols-4 gap-5">
            @foreach([
                ['Free demo', 'See every panel and ask any question.'],
                ['Send your brand', 'Logo, colors, domain, currency and languages.'],
                ['We set it up', 'We configure your whole platform for you.'],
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
<section class="py-20 lg:py-28 bg-white">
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

@include('partials.brand._cta-band', ['ctaTitle' => 'Pay once. <span class="text-shine">Keep it forever.</span>'])
@endsection
