@if (\App\Support\Promo::active())
@php
    $pEnd = \App\Support\Promo::endsAt();
    $pWa  = \App\Support\Promo::wa("Hi! I want to claim the " . \App\Support\Promo::percent() . "% OFF offer on LimoSchedule. Which package is right for my business?");
@endphp
<div id="promoBar" class="promo-bar" role="region" aria-label="Limited-time offer" data-ends="{{ $pEnd->toIso8601String() }}">
    <div class="promo-bar__inner">
        <span class="promo-bar__tag">{{ \App\Support\Promo::percent() }}% OFF</span>
        <span class="promo-bar__short">from <strong>{{ \App\Support\Promo::money(\App\Support\Promo::price(999)) }}</strong></span>
        <span class="promo-bar__text"><strong>{{ config('promo.name') }}:</strong> every package half price &mdash; Starter now <strong>{{ \App\Support\Promo::money(\App\Support\Promo::price(999)) }}</strong>. Ends in</span>
        <span class="promo-cd" data-countdown="{{ $pEnd->toIso8601String() }}" aria-live="off">
            <span><b data-d>00</b>d</span><span><b data-h>00</b>h</span><span><b data-m>00</b>m</span><span><b data-s>00</b>s</span>
        </span>
        <a href="{{ $pWa }}" target="_blank" rel="noopener" class="promo-bar__cta" data-cta="promo-bar"><span class="promo-bar__cta-long">Claim on WhatsApp &rarr;</span><span class="promo-bar__cta-short">Claim &rarr;</span></a>
    </div>
    <button type="button" class="promo-bar__close" aria-label="Hide offer bar" data-promo-close>&times;</button>
</div>
@endif
