{{-- Animated "live dispatch" map: limo, taxi and sedan icons driving along city routes. Pure SVG + SMIL, no JS. --}}
<div class="live-map relative rounded-[22px] overflow-hidden border border-white/10 shadow-2xl" style="background:#0B1220">
    <div class="flex items-center justify-between px-4 sm:px-5 py-3 border-b border-white/10 bg-white/[.03]">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="live-dot" aria-hidden="true"></span>
            <span class="text-[13px] sm:text-[14px] font-semibold text-white truncate">Live dispatch map</span>
            <span class="hidden sm:inline text-[12.5px] text-slate-400">&middot; 4 rides in progress</span>
        </div>
        <div class="flex items-center gap-2 text-[11.5px] font-semibold">
            <span class="rounded-md bg-slate-800 text-slate-200 px-2 py-1">Limo</span>
            <span class="rounded-md bg-yellow-400 text-slate-900 px-2 py-1">Taxi</span>
            <span class="rounded-md bg-blue-600 text-white px-2 py-1">Sedan</span>
        </div>
    </div>

    <svg viewBox="0 0 600 400" class="block w-full h-auto" role="img" aria-label="Animated map with limo, taxi and sedan cars moving between pickups and drop-offs">
        <defs>
            <filter id="lmGlow" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="3" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
            <path id="lmR1" d="M60 370 L200 370 L200 180 L440 180 L440 70 L560 70"/>
            <path id="lmR2" d="M560 360 L560 280 L320 280 L320 70 L110 70"/>
            <path id="lmR3" d="M80 40 L80 280 L200 280 L200 380"/>
            <path id="lmR4" d="M320 180 L440 180 L440 280 L320 280 Z"/>

            {{-- Car icons (top view), pointing right; rotate="auto" turns them along the road --}}
            <g id="lmLimo">
                <rect x="-21" y="-7.5" width="42" height="15" rx="5" fill="#0F172A" stroke="#60A5FA" stroke-width="1.6"/>
                <rect x="6" y="-5.5" width="9" height="11" rx="2.5" fill="#60A5FA" opacity=".9"/>
                <rect x="-16" y="-5.5" width="18" height="11" rx="2" fill="#1E293B"/>
                <rect x="19" y="-6" width="2.5" height="3" rx="1" fill="#FDE68A"/><rect x="19" y="3" width="2.5" height="3" rx="1" fill="#FDE68A"/>
            </g>
            <g id="lmTaxi">
                <rect x="-14" y="-7.5" width="28" height="15" rx="5" fill="#FACC15" stroke="#0F172A" stroke-width="1"/>
                <rect x="2" y="-5.5" width="7" height="11" rx="2" fill="#0F172A" opacity=".85"/>
                <rect x="-5" y="-3" width="6" height="6" rx="1.2" fill="#0F172A"/>
                <rect x="12" y="-6" width="2.2" height="3" rx="1" fill="#fff"/><rect x="12" y="3" width="2.2" height="3" rx="1" fill="#fff"/>
            </g>
            <g id="lmSedan">
                <rect x="-14" y="-7.5" width="28" height="15" rx="5" fill="#2563EB" stroke="#BFDBFE" stroke-width="1.2"/>
                <rect x="2" y="-5.5" width="7" height="11" rx="2" fill="#BFDBFE" opacity=".9"/>
                <rect x="-10" y="-5.5" width="6" height="11" rx="2" fill="#1E40AF"/>
                <rect x="12" y="-6" width="2.2" height="3" rx="1" fill="#fff"/><rect x="12" y="3" width="2.2" height="3" rx="1" fill="#fff"/>
            </g>
        </defs>

        {{-- City base --}}
        <rect width="600" height="400" fill="#0B1220"/>
        <path d="M0 330 C90 300 150 335 240 318 S420 260 600 300 L600 400 L0 400 Z" fill="#0C2744" opacity=".9"/>
        <rect x="350" y="200" width="70" height="60" rx="8" fill="#0F2E22"/>
        <g fill="#111B30">
            @foreach([[95,85,90,80],[215,85,90,80],[335,85,90,80],[455,85,90,80],[95,195,90,70],[215,195,90,70],[455,195,90,70],[95,15,90,40],[215,15,90,40],[335,15,90,40],[455,15,90,40]] as $b)
            <rect x="{{ $b[0] }}" y="{{ $b[1] }}" width="{{ $b[2] }}" height="{{ $b[3] }}" rx="6"/>
            @endforeach
        </g>
        {{-- Roads --}}
        <g stroke="#1E2A44" stroke-width="14" stroke-linecap="round" fill="none">
            <path d="M0 70 H600 M0 180 H600 M0 280 H600 M80 0 V400 M200 0 V400 M320 0 V300 M440 0 V300 M560 0 V400"/>
            <path d="M0 370 H600" stroke-width="10"/>
        </g>
        <g stroke="#2A3A5E" stroke-width="1" stroke-dasharray="6 8" fill="none" opacity=".8">
            <path d="M0 70 H600 M0 180 H600 M0 280 H600 M80 0 V400 M200 0 V400 M320 0 V300 M440 0 V300 M560 0 V400"/>
        </g>

        {{-- Active routes --}}
        <g fill="none" stroke-linecap="round" stroke-linejoin="round" filter="url(#lmGlow)">
            <use href="#lmR1" stroke="#3B82F6" stroke-width="3.5" class="lm-route"/>
            <use href="#lmR2" stroke="#22C55E" stroke-width="3.5" class="lm-route" style="animation-delay:-1s"/>
            <use href="#lmR3" stroke="#FACC15" stroke-width="3" class="lm-route" style="animation-delay:-2s" opacity=".85"/>
        </g>

        {{-- Places --}}
        <g font-family="Inter,system-ui,sans-serif" font-size="11" font-weight="700">
            <g transform="translate(60 370)"><circle r="14" fill="#22C55E" opacity=".25"><animate attributeName="r" values="8;18;8" dur="2.4s" repeatCount="indefinite"/></circle><circle r="6" fill="#22C55E"/></g>
            <g transform="translate(560 70)"><path d="M0 -20 C-9 -20 -13 -13 -13 -8 C-13 2 0 12 0 12 C0 12 13 2 13 -8 C13 -13 9 -20 0 -20 Z" fill="#3B82F6"/><circle cy="-8" r="4.5" fill="#fff"/></g>
            <g transform="translate(110 70)"><path d="M0 -20 C-9 -20 -13 -13 -13 -8 C-13 2 0 12 0 12 C0 12 13 2 13 -8 C13 -13 9 -20 0 -20 Z" fill="#22C55E"/><circle cy="-8" r="4.5" fill="#fff"/></g>
            <rect x="14" y="380" width="88" height="20" rx="6" fill="#0F172A" stroke="#334155"/><text x="58" y="394" text-anchor="middle" fill="#E2E8F0">JFK Airport</text>
            <rect x="500" y="22" width="86" height="20" rx="6" fill="#0F172A" stroke="#334155"/><text x="543" y="36" text-anchor="middle" fill="#E2E8F0">Manhattan</text>
            <rect x="120" y="22" width="76" height="20" rx="6" fill="#0F172A" stroke="#334155"/><text x="158" y="36" text-anchor="middle" fill="#E2E8F0">Grand Hotel</text>
            <rect x="352" y="210" width="66" height="18" rx="5" fill="#14532D" opacity=".9"/><text x="385" y="223" text-anchor="middle" fill="#BBF7D0" font-size="10">Central Park</text>
            <rect x="500" y="372" width="74" height="20" rx="6" fill="#0F172A" stroke="#334155"/><text x="537" y="386" text-anchor="middle" fill="#E2E8F0">Brooklyn</text>
        </g>

        {{-- Moving cars --}}
        <use href="#lmLimo"><animateMotion dur="11s" repeatCount="indefinite" rotate="auto"><mpath href="#lmR1"/></animateMotion></use>
        <use href="#lmSedan"><animateMotion dur="9s" begin="-3s" repeatCount="indefinite" rotate="auto"><mpath href="#lmR2"/></animateMotion></use>
        <use href="#lmTaxi"><animateMotion dur="8s" begin="-1s" repeatCount="indefinite" rotate="auto"><mpath href="#lmR3"/></animateMotion></use>
        <use href="#lmTaxi"><animateMotion dur="7s" repeatCount="indefinite" rotate="auto"><mpath href="#lmR4"/></animateMotion></use>
        <use href="#lmLimo"><animateMotion dur="11s" begin="-6s" repeatCount="indefinite" rotate="auto"><mpath href="#lmR1"/></animateMotion></use>
    </svg>

    <div class="absolute left-3 right-3 bottom-3 sm:left-4 sm:right-auto sm:bottom-4 flex items-center gap-3 rounded-xl bg-white/95 text-slate-900 px-3.5 py-2.5 shadow-xl" aria-hidden="true">
        <span class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-[11px] font-bold">ETA</span>
        <div class="min-w-0">
            <p class="text-[12.5px] font-bold leading-tight">Stretch limo &middot; JFK &rarr; Manhattan</p>
            <p class="text-[11.5px] text-slate-500 leading-tight">Driver Daniel &middot; arriving in <b class="text-green-600">12 min</b></p>
        </div>
    </div>
</div>
