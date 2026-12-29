{{-- Hero: real OpenStreetMap (Leaflet, self-hosted, lazy-loaded) with limo / taxi / sedan markers driving real NYC routes. --}}
<div class="live-map relative z-0 isolate rounded-[22px] overflow-hidden border border-white/10 shadow-2xl bg-slate-900">
    <div class="flex items-center justify-between px-4 sm:px-5 py-3 border-b border-white/10 bg-slate-950">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="live-dot text-green-400" aria-hidden="true"></span>
            <span class="text-[13px] sm:text-[14px] font-semibold text-white truncate">Live dispatch map</span>
            <span class="hidden sm:inline text-[12.5px] text-slate-400">&middot; New York &middot; 6 rides in progress</span>
        </div>
        <div class="flex items-center gap-2 text-[11.5px] font-semibold">
            <span class="rounded-md bg-slate-800 text-slate-100 px-2 py-1">Limo</span>
            <span class="rounded-md bg-yellow-400 text-slate-900 px-2 py-1">Taxi</span>
            <span class="rounded-md bg-white text-slate-900 px-2 py-1">Sedan</span>
        </div>
    </div>

    <div id="heroLiveMap" class="lm-map" role="img" aria-label="Live map of New York with limo, taxi and sedan rides moving between airports and Manhattan"
         data-css="{{ asset('public/assets/vendor/leaflet/leaflet.css') }}"
         data-js="{{ asset('public/assets/vendor/leaflet/leaflet.js') }}"></div>

    <div class="absolute left-3 right-3 bottom-7 sm:left-4 sm:right-auto flex items-center gap-3 rounded-xl bg-white text-slate-900 px-3.5 py-2.5 shadow-xl z-[1100]" aria-hidden="true">
        <span class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-[11px] font-bold">ETA</span>
        <div class="min-w-0">
            <p class="text-[12.5px] font-bold leading-tight">Stretch limo &middot; JFK &rarr; Times Square</p>
            <p class="text-[11.5px] text-slate-500 leading-tight">Driver Daniel &middot; arriving in <b class="text-green-600">12 min</b></p>
        </div>
    </div>
</div>
<script src="{{ asset('public/assets/js/live-map.js') }}" defer></script>
