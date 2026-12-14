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
            "@@type": "FAQPage",
            "mainEntity": [
                { "@@type": "Question", "name": "Is LimoSchedule available for industries not listed here?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. The platform — a booking website, customer panel, driver panel and admin dashboard — is built to work for any passenger transportation business, not only the twelve industries listed here. If you don't see your exact category, the same platform still applies." } },
                { "@@type": "Question", "name": "Does each industry get different features, or is it the same platform?", "acceptedAnswer": { "@@type": "Answer", "text": "It's the same complete platform for every industry. Each solution page highlights the features most relevant to that type of business, but nothing is removed or restricted by industry." } }
            ]
        }
    ]
}
</script>
{{-- Per-solution Service schema now lives on each dedicated solution page. --}}
@endpush

@section('no_footer_cta', '1')

@section('content')

@include('partials.brand._page-hero', [
    'crumbs' => [['Home', url('/')], ['Solutions', null]],
    'eyebrow' => 'Solutions by industry',
    'title' => 'Booking software built for',
    'shine' => 'the way you move people.',
    'lead' => 'Limo, black car, taxi, chauffeur, airport transfers, weddings, events, hotels, tours, party buses and executive travel &mdash; one platform, shaped around your type of business.',
    'primary' => ['Find My Solution', '#solutions-grid'],
    'secondary' => ['Book a free demo', route('contact')],
    'proof' => ['12 industries', '$1,999 one-time', 'Setup done for you'],
    'image' => 'public/assets/images/home-showcase/showcase-driver.webp',
    'imageAlt' => 'LimoSchedule driver panel',
    'badge' => 'Driver on the way',
])


<!-- ═══════════════════════════════════════════════════════════════
     INTRO
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 lg:py-20 overflow-hidden" style="background: #F8FAFC;">
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-[1.15] mb-5 text-slate-900">
            One Platform. Twelve Ways to Use It.
        </h2>
        <p class="text-slate-600 text-[16px] leading-relaxed">
            LimoSchedule is built on the same complete <a href="{{ route('platform') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">booking platform</a> &mdash; a booking website, customer panel, driver panel and admin dashboard &mdash; adapted to how each type of transportation business actually operates. Find your industry below.
        </p>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SOLUTIONS GRID — short index cards, each linking to its own page
═══════════════════════════════════════════════════════════════ -->
<section id="solutions-grid" class="relative py-16 lg:py-20 overflow-hidden" style="background: #FFFFFF;">
    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @foreach($solutions as $slug => $solution)
                <a href="{{ route($slug) }}" class="feature-card section-fade block" style="transition-delay: {{ $loop->index * 0.03 }}s;">
                    @if($solution['image'])
                        <div style="margin: -28px -28px 20px -28px; border-bottom: 1px solid rgba(15,23,42,0.108);">
                            <img src="{{ asset($solution['image']) }}" alt="{{ $solution['image_alt'] }}" class="w-full aspect-[16/10] object-cover block" loading="lazy" decoding="async">
                        </div>
                    @else
                        <div class="feat-icon-wrap">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">{!! $solution['icon_svg'] !!}</svg>
                        </div>
                    @endif
                    <h3 class="text-slate-900 text-[17px] font-bold mb-1.5 leading-snug">{{ $solution['name'] }}</h3>
                    <p class="text-slate-600 text-[13px] leading-relaxed mb-4">{{ $solution['challenge'] }}</p>
                    <span class="inline-flex items-center gap-1.5 text-[13px] font-bold text-blue-600">
                        Learn more
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SOLUTIONS FAQ
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 lg:py-20 overflow-hidden" style="background: #F8FAFC;">
    <div class="relative z-10 max-w-2xl mx-auto px-5 sm:px-6 lg:px-8">
        <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-[1.1] mb-8 text-slate-900 text-center">
            Solutions Questions
        </h2>
        <div class="flex flex-col gap-3">
            <div class="rounded-2xl p-5" style="background: rgba(15,23,42,0.041); border: 1px solid rgba(15,23,42,0.095);">
                <h3 class="text-slate-900 font-semibold text-[15px] mb-1.5">Is LimoSchedule available for industries not listed here?</h3>
                <p class="text-slate-600 text-[14px] leading-relaxed">Yes. The platform &mdash; a booking website, customer panel, driver panel and admin dashboard &mdash; is built to work for any passenger transportation business, not only the twelve industries listed here. If you don't see your exact category, the same platform still applies.</p>
            </div>
            <div class="rounded-2xl p-5" style="background: rgba(15,23,42,0.041); border: 1px solid rgba(15,23,42,0.095);">
                <h3 class="text-slate-900 font-semibold text-[15px] mb-1.5">Does each industry get different features, or is it the same platform?</h3>
                <p class="text-slate-600 text-[14px] leading-relaxed">It's the same complete platform for every industry. Each solution page highlights the features most relevant to that type of business, but nothing is removed or restricted by industry.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     MORE TO EXPLORE
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 overflow-hidden" style="background: #FFFFFF;">
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
        <p class="text-slate-500 text-[14px]">
            Not sure your business fits one of these categories? <a href="{{ route('features') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">Browse all features</a> or see <a href="{{ route('how-it-works') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">how LimoSchedule works</a> from setup to your first booking.
        </p>
    </div>
</section>

@include('partials.brand._cta-band')


@endsection
