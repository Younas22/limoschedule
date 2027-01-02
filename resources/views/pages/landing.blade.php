@extends('layouts.public')

@php
    $p = $page;
    $labels = [
        'pricing' => 'LimoSchedule pricing', 'platform' => 'The LimoSchedule platform', 'ai-agent' => 'AI phone agent for limo companies',
        'google-ads-management' => 'Google Ads for limo companies', 'local-seo-services' => 'Local SEO for limo companies',
        'airport-transfers' => 'Airport transfer booking software', 'chauffeur-services' => 'Chauffeur booking software',
        'tour-travel-transportation' => 'Tour & travel booking software',
        'best-limo-software' => 'Best limo software: buyer’s guide', 'limo-anywhere-alternative' => 'Limo Anywhere alternative',
        'limo-software-usa' => 'Limo software for the USA', 'limo-software-uk' => 'Chauffeur software for the UK',
        'limo-software-canada' => 'Limo software for Canada', 'limo-software-australia' => 'Chauffeur software for Australia',
    ];
    $updated = \Illuminate\Support\Carbon::createFromTimestamp(filemtime(base_path('app/Support/landings.php')));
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
            "@@type": "WebPage",
            "@@id": "{{ $seo['canonical'] }}#webpage",
            "url": "{{ $seo['canonical'] }}",
            "name": {!! json_encode($p['h1']) !!},
            "description": {!! json_encode($p['meta']) !!},
            "inLanguage": "en",
            "dateModified": "{{ $updated->toIso8601String() }}",
            "isPartOf": { "@@id": "{{ url('/') }}#website" },
            "publisher": { "@@id": "{{ url('/') }}#organization" },
            "about": { "@@id": "{{ url('/') }}#software" },
            "speakable": { "@@type": "SpeakableSpecification", "cssSelector": ["#answer"] }
        },
        {
            "@@type": "BreadcrumbList",
            "itemListElement": [
                { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
                { "@@type": "ListItem", "position": 2, "name": {!! json_encode($labels[$p['slug']] ?? $p['h1']) !!}, "item": "{{ $seo['canonical'] }}" }
            ]
        },
        {
            "@@type": "FAQPage",
            "mainEntity": [
                @foreach($p['faqs'] as $f)
                { "@@type": "Question", "name": {!! json_encode($f[0]) !!}, "acceptedAnswer": { "@@type": "Answer", "text": {!! json_encode($f[1]) !!} } }@if(!$loop->last),@endif
                @endforeach
            ]
        }
    ]
}
</script>
@endpush

@section('content')
{{-- ═════════ HERO + DIRECT ANSWER ═════════ --}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400">
            <a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span>
            <span class="text-slate-200">{{ $labels[$p['slug']] ?? $p['h1'] }}</span>
        </nav>
    </div>
    <div class="relative max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-16 lg:pt-12 lg:pb-20">
        <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">{{ $p['eyebrow'] }}</p>
        <h1 class="mt-4 font-extrabold tracking-tight leading-[1.1] max-w-4xl" style="font-size: clamp(2rem, 1.3rem + 2.4vw, 3.1rem);">{{ $p['h1'] }}</h1>
        <div id="answer" class="mt-7 rounded-2xl border border-white/12 bg-white/[.06] p-6 sm:p-7 max-w-4xl">
            <p class="text-[12px] font-bold uppercase tracking-[0.12em] text-green-400">Short answer</p>
            <p class="mt-2 text-[17px] sm:text-[18px] leading-relaxed text-slate-100">{{ $p['answer'] }}</p>
        </div>
        <div class="mt-8 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('contact') }}" class="btn-cta btn-primary" style="padding:15px 26px; font-size:16px;"><span>Book a Free Demo</span></a>
            <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-[10px] border border-white/20 bg-white/5 px-6 py-[15px] text-[16px] font-semibold text-white hover:bg-white/10 transition">See pricing</a>
        </div>
        <p class="mt-6 text-[13px] text-slate-400">Updated {{ $updated->format('j F Y') }} &middot; By the LimoSchedule team</p>
    </div>
</section>

{{-- ═════════ KEY FACTS ═════════ --}}
<section class="py-14 lg:py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <h2 class="text-slate-900 text-2xl font-bold">Key facts</h2>
        <dl class="mt-6 grid sm:grid-cols-2 gap-4">
            @foreach($p['facts'] as $f)
            <div class="card p-5">
                <dt class="text-[12.5px] font-bold uppercase tracking-[0.08em] text-slate-400">{{ $f[0] }}</dt>
                <dd class="mt-1.5 text-[16px] font-semibold text-slate-900 leading-snug">{{ $f[1] }}</dd>
            </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- ═════════ BODY ═════════ --}}
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 space-y-14">
        @foreach($p['sections'] as $sec)
        <article>
            <h2 class="text-slate-900 font-bold tracking-tight" style="font-size: clamp(1.5rem, 1.2rem + 1vw, 2rem);">{{ $sec['h2'] }}</h2>
            @foreach($sec['p'] as $para)
            <p class="mt-4 text-[17px] leading-[1.75] text-slate-600">{{ $para }}</p>
            @endforeach
            @if(!empty($sec['bullets']))
            <ul class="mt-5 space-y-2.5 text-[16.5px] text-slate-700 check-list">
                @foreach($sec['bullets'] as $b)<li>{{ $b }}</li>@endforeach
            </ul>
            @endif
        </article>
        @endforeach

        @if(!empty($p['table']))
        <article>
            <h2 class="text-slate-900 font-bold tracking-tight" style="font-size: clamp(1.5rem, 1.2rem + 1vw, 2rem);">Comparison at a glance</h2>
            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left text-[15px]">
                    <caption class="sr-only">{{ $p['table']['caption'] }}</caption>
                    <thead class="bg-slate-900 text-white">
                        <tr>@foreach($p['table']['head'] as $h)<th scope="col" class="px-4 py-3 font-semibold">{{ $h }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($p['table']['rows'] as $row)
                        <tr class="{{ $loop->odd ? 'bg-white' : 'bg-slate-50' }}">
                            @foreach($row as $i => $cell)
                                @if($i === 0)<th scope="row" class="px-4 py-3 font-semibold text-slate-900">{{ $cell }}</th>
                                @else<td class="px-4 py-3 text-slate-600 {{ $loop->last ? 'font-semibold text-slate-900' : '' }}">{{ $cell }}</td>@endif
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-[13px] text-slate-500">{{ $p['table']['caption'] }}. Always check each vendor’s current plans.</p>
        </article>
        @endif

        {{-- FAQ --}}
        <article>
            <h2 class="text-slate-900 font-bold tracking-tight" style="font-size: clamp(1.5rem, 1.2rem + 1vw, 2rem);">Frequently asked questions</h2>
            <div class="mt-5 divide-y divide-slate-200 rounded-2xl border border-slate-200">
                @foreach($p['faqs'] as $f)
                <details class="group px-5 py-4" @if($loop->first) open @endif>
                    <summary class="cursor-pointer list-none flex items-start justify-between gap-4 text-[16.5px] font-semibold text-slate-900">
                        <h3 class="text-[16.5px] font-semibold">{{ $f[0] }}</h3>
                        <span class="text-slate-400 group-open:rotate-45 transition text-xl leading-none" aria-hidden="true">+</span>
                    </summary>
                    <p class="mt-3 text-[16px] leading-relaxed text-slate-600">{{ $f[1] }}</p>
                </details>
                @endforeach
            </div>
        </article>

        {{-- Related --}}
        <nav aria-label="Related pages">
            <h2 class="text-slate-900 text-xl font-bold">Related</h2>
            <ul class="mt-4 grid sm:grid-cols-2 gap-3">
                @foreach($p['related'] as $r)
                <li><a href="{{ url('/' . $r) }}" class="card flex items-center justify-between px-5 py-4 text-[15.5px] font-semibold text-slate-900 hover:text-blue-600">{{ $labels[$r] ?? ucwords(str_replace('-', ' ', $r)) }} <span aria-hidden="true">&rarr;</span></a></li>
                @endforeach
            </ul>
        </nav>
    </div>
</section>

@include('partials.brand._cta-band')
@endsection
