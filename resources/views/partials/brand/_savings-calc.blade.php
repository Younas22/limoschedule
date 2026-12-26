{{-- Interactive "rent vs own" calculator card --}}
<div class="card p-7 sm:p-9 shadow-[0_30px_60px_-30px_rgba(37,99,235,.4)]" data-savings-calc>
    <label class="flex items-baseline justify-between gap-4">
        <span class="text-slate-900 font-bold text-[17px]">Your monthly software fee</span>
        <span class="text-blue-600 font-extrabold text-2xl">$<span data-fee-out>199</span><span class="text-[14px] font-semibold text-slate-500">/mo</span></span>
    </label>
    <input type="range" min="49" max="499" step="10" value="199" class="calc mt-5" aria-label="Monthly software fee in US dollars" data-fee>
    <div class="mt-2 flex justify-between text-[12.5px] text-slate-500"><span>$49</span><span>$499</span></div>
    <div class="mt-7 grid grid-cols-3 gap-3 text-center" aria-live="polite">
        @foreach([1, 3, 5] as $y)
        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3"><p class="text-[12.5px] text-slate-500">{{ $y }} year{{ $y > 1 ? 's' : '' }}</p><p class="text-[17px] font-bold text-slate-900">$<span data-years="{{ $y }}"></span></p></div>
        @endforeach
    </div>
    <div class="mt-5 rounded-2xl bg-green-50 border border-green-200 p-5 text-center">
        <p class="text-[14px] font-semibold text-green-700">You keep with LimoSchedule over 5 years</p>
        <p class="mt-1 text-4xl font-extrabold tracking-tight text-green-700">$<span data-save5>0</span></p>
    </div>
    <a href="{{ route('contact') }}" class="btn-cta btn-primary w-full mt-6"><span>Stop renting &mdash; get my demo</span></a>
    <p class="mt-3 text-center text-[12.5px] text-slate-500">Estimate: monthly fee &times; months, minus {{ \App\Support\Promo::money(\App\Support\Promo::price(1999)) }} (Professional{{ \App\Support\Promo::active() ? ', offer price' : '' }}). Hosting and payment-processor fees not included.</p>
</div>
@once
@push('scripts')
<script>
document.querySelectorAll('[data-savings-calc]').forEach(function (box) {
    var fee = box.querySelector('[data-fee]');
    function fmt(n) { return Math.max(0, Math.round(n)).toLocaleString('en-US'); }
    function calc() {
        var v = +fee.value;
        box.querySelector('[data-fee-out]').textContent = v;
        fee.style.setProperty('--p', ((v - fee.min) / (fee.max - fee.min) * 100) + '%');
        box.querySelectorAll('[data-years]').forEach(function (el) { el.textContent = fmt(v * 12 * +el.dataset.years); });
        box.querySelector('[data-save5]').textContent = fmt(v * 60 - {{ \App\Support\Promo::price(1999) }});
    }
    fee.addEventListener('input', calc); calc();
});
</script>
@endpush
@endonce
