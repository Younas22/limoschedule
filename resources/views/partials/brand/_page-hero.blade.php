{{--
    Brand page hero. Params:
    $crumbs (array of [label, url|null]), $eyebrow, $title, $shine (optional, animated part),
    $lead, $primary [label, url], $secondary [label, url] (optional), $proof (array),
    $image (asset path, optional), $imageAlt, $badge (optional floating card text)
--}}
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400">
            @foreach($crumbs as $i => $c)
                @if($c[1])<a href="{{ $c[1] }}" class="hover:text-white">{{ $c[0] }}</a>@else<span class="text-slate-200">{{ $c[0] }}</span>@endif
                @if(!$loop->last)<span class="mx-1.5">/</span>@endif
            @endforeach
        </nav>
    </div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-20 lg:pt-12 lg:pb-24 {{ !empty($image) ? 'grid lg:grid-cols-[1.1fr_1fr] gap-12 items-center' : 'text-center' }}">
        <div class="{{ !empty($image) ? 'text-center lg:text-left' : 'max-w-3xl mx-auto' }} pop-in">
            <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">{{ $eyebrow }}</p>
            <h1 class="mt-4 font-extrabold tracking-tight leading-[1.07]" style="font-size: clamp(2.1rem, 1.3rem + 3vw, 3.6rem);">
                {{ $title }}@if(!empty($shine)) <span class="text-shine">{{ $shine }}</span>@endif
            </h1>
            <p class="mt-6 text-[17.5px] leading-relaxed text-slate-300 max-w-xl {{ !empty($image) ? 'mx-auto lg:mx-0' : 'mx-auto' }}">{!! $lead !!}</p>
            <div class="mt-9 flex flex-col sm:flex-row gap-3 {{ !empty($image) ? 'justify-center lg:justify-start' : 'justify-center' }}">
                <a href="{{ $primary[1] }}" class="btn-cta btn-primary" style="padding:16px 30px; font-size:16.5px;"><span>{{ $primary[0] }}</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                @if(!empty($secondary))
                <a href="{{ $secondary[1] }}" @if(str_starts_with($secondary[1], 'http')) target="_blank" rel="noopener" @endif class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-white/20 bg-white/5 px-7 py-4 text-[16px] font-semibold text-white hover:bg-white/10 transition">{{ $secondary[0] }}</a>
                @endif
            </div>
            @if(!empty($proof))
            <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 text-[14.5px] text-slate-300 {{ !empty($image) ? 'justify-center lg:justify-start' : 'justify-center' }}">
                @foreach($proof as $p)
                <li class="inline-flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        @if(!empty($image))
        <div class="relative pop-in" style="animation-delay:.12s">
            <div class="absolute -inset-8 bg-blue-600/25 blur-3xl rounded-full" aria-hidden="true"></div>
            <img src="{{ asset($image) }}" alt="{{ $imageAlt ?? '' }}" width="1024" height="683" class="relative w-full h-auto drop-shadow-2xl" loading="eager" fetchpriority="high" decoding="async">
            @if(!empty($badge))
            <div class="float-card absolute left-2 -bottom-3 rounded-full bg-white text-slate-900 pl-2.5 pr-4 py-2 shadow-2xl hidden sm:flex items-center gap-2.5" aria-hidden="true">
                <span class="live-dot w-2.5 h-2.5 rounded-full bg-green-500 text-green-500"></span>
                <span class="text-[13.5px] font-semibold">{{ $badge }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>
</section>
