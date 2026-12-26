{{--
    Scroll-triggered slide-in CTAs (left / right) + one exit-intent modal.
    Only one card is visible at a time; each card can be closed and stays closed for the visit.
    Include once per page:  @include('partials._conversion-ctas')
--}}
@php
    use App\Support\Promo;
    $on    = Promo::active();
    $pct   = Promo::percent();
    $end   = $on ? Promo::endsAt()->toIso8601String() : null;
    $s     = Promo::money(Promo::price(999));
    $p     = Promo::money(Promo::price(1999));
    $wa = fn ($m) => Promo::wa($m);

    $cards = [
        [
            'id' => 'offer', 'side' => 'left', 'after' => '#hero',
            'tag' => $on ? $pct.'% OFF · limited time' : 'Free live demo',
            'title' => $on ? "Get your booking platform at half price" : 'See your branded booking platform live',
            'text' => $on ? "Starter <s>$999</s> <b>{$s}</b> · Professional <s>$1,999</s> <b>{$p}</b>. One-time payment, \$0 per ride." : 'A 15-minute walkthrough on WhatsApp or video — no obligation.',
            'cta' => $on ? 'Claim '.$pct.'% off on WhatsApp' : 'Book my free demo',
            'href' => $wa($on ? "Hi! I'd like to claim the {$pct}% OFF offer on LimoSchedule. Can you tell me more?" : "Hi! I'd like a free demo of LimoSchedule."),
            'countdown' => $on,
        ],
        [
            'id' => 'renting', 'side' => 'right', 'after' => '#comparison',
            'tag' => 'Stop paying monthly',
            'title' => 'Own your software instead of renting it',
            'text' => "Monthly limo platforms keep charging forever. Pay once".($on ? " &mdash; now from <b>{$s}</b>" : '')." and keep every booking fee.",
            'cta' => 'Ask how much I would save',
            'href' => $wa("Hi! I'm paying monthly for limo software. How much would I save with LimoSchedule?"),
            'countdown' => false,
        ],
        [
            'id' => 'demo', 'side' => 'left', 'after' => '#launch-process',
            'tag' => 'Live in about 30 minutes',
            'title' => 'Want to see it with your logo?',
            'text' => 'Send us your company name &mdash; we&rsquo;ll show you the booking website, driver app and dashboard in a quick live demo.',
            'cta' => 'Show me a live demo',
            'href' => $wa("Hi! I'd like a live demo of LimoSchedule for my company."),
            'countdown' => false,
        ],
        [
            'id' => 'package', 'side' => 'right', 'after' => '#pricing',
            'tag' => $on ? 'Half price ends soon' : 'Need help choosing?',
            'title' => 'Not sure which package fits?',
            'text' => 'Tell us your fleet size and services &mdash; an expert replies on WhatsApp, usually within minutes.',
            'cta' => 'Help me choose a package',
            'href' => $wa("Hi! I run a limo/chauffeur business. Which LimoSchedule package is right for me?"),
            'countdown' => $on,
        ],
        [
            'id' => 'question', 'side' => 'left', 'after' => '#quick-faq',
            'tag' => 'Real people, fast replies',
            'title' => 'Still have a question?',
            'text' => 'Ask anything about features, setup or payments. No sales pressure &mdash; just answers.',
            'cta' => 'Ask on WhatsApp',
            'href' => $wa("Hi! I have a question about LimoSchedule."),
            'countdown' => false,
        ],
    ];
@endphp

<div id="cvCtas" aria-live="polite">
    @foreach ($cards as $c)
        <aside class="cv-card cv-card--{{ $c['side'] }}" data-cv="{{ $c['id'] }}" data-after="{{ $c['after'] }}" role="dialog" aria-label="{{ strip_tags($c['title']) }}" hidden>
            <button type="button" class="cv-close" aria-label="Close" data-cv-close>&times;</button>
            <p class="cv-tag">{{ $c['tag'] }}</p>
            <p class="cv-title">{!! $c['title'] !!}</p>
            <p class="cv-text">{!! $c['text'] !!}</p>
            @if ($c['countdown'] && $end)
                <div class="cv-cd promo-cd promo-cd--light" data-countdown="{{ $end }}">
                    <span><b data-d>00</b>d</span><span><b data-h>00</b>h</span><span><b data-m>00</b>m</span><span><b data-s>00</b>s</span>
                </div>
            @endif
            <a href="{{ $c['href'] }}" target="_blank" rel="noopener" class="cv-btn" data-cta="slide-{{ $c['id'] }}">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                {{ $c['cta'] }}
            </a>
        </aside>
    @endforeach
</div>

{{-- Exit-intent modal (once per visit) --}}
<div id="cvModal" class="cv-modal" role="dialog" aria-modal="true" aria-labelledby="cvModalTitle" hidden>
    <div class="cv-modal__box">
        <button type="button" class="cv-close" aria-label="Close" data-cv-modal-close>&times;</button>
        @if ($on)
            <p class="cv-tag">{{ $pct }}% OFF &middot; {{ config('promo.name') }}</p>
            <p id="cvModalTitle" class="cv-modal__title">Wait &mdash; don&rsquo;t miss half price</p>
            <p class="cv-modal__text">Every LimoSchedule package is {{ $pct }}% off until {{ Promo::endsAt()->format('j F') }}. Starter <s>$999</s> <b>{{ $s }}</b>, Professional <s>$1,999</s> <b>{{ $p }}</b> &mdash; one-time, $0 per ride.</p>
            <div class="promo-cd promo-cd--big" data-countdown="{{ $end }}">
                <span><b data-d>00</b>days</span><span><b data-h>00</b>hrs</span><span><b data-m>00</b>min</span><span><b data-s>00</b>sec</span>
            </div>
            <a href="{{ $wa("Hi! I'd like to claim the {$pct}% OFF offer on LimoSchedule before it ends.") }}" target="_blank" rel="noopener" class="cv-btn cv-btn--lg" data-cta="exit-modal-wa">Claim {{ $pct }}% off on WhatsApp</a>
        @else
            <p class="cv-tag">Free live demo</p>
            <p id="cvModalTitle" class="cv-modal__title">Before you go &mdash; see it live?</p>
            <p class="cv-modal__text">A quick walkthrough of the booking website, driver app and dashboard. No obligation.</p>
            <a href="{{ $wa("Hi! I'd like a free demo of LimoSchedule.") }}" target="_blank" rel="noopener" class="cv-btn cv-btn--lg" data-cta="exit-modal-wa">Book a free demo on WhatsApp</a>
        @endif
        <a href="{{ url('/#contact') }}" class="cv-modal__alt" data-cta="exit-modal-form" data-cv-modal-close>or request a demo by email</a>
    </div>
</div>

@once
<script>
(function () {
    'use strict';
    var store = window.sessionStorage, KEY = 'cvClosed';
    function get(k){ try { return JSON.parse(store.getItem(k) || 'null'); } catch (e) { return null; } }
    function set(k,v){ try { store.setItem(k, JSON.stringify(v)); } catch (e) {} }

    var cards = [].slice.call(document.querySelectorAll('.cv-card'));
    if (!cards.length) return;
    var closed = get(KEY) || [];
    var current = null, closedCount = closed.length;
    var contact = document.getElementById('contact');

    function hide(card) {
        if (!card) return;
        card.classList.remove('is-open');
        setTimeout(function(){ if (!card.classList.contains('is-open')) card.hidden = true; }, 350);
    }
    function show(card) {
        if (current === card) return;
        hide(current);
        current = card;
        card.hidden = false;
        requestAnimationFrame(function(){ requestAnimationFrame(function(){ card.classList.add('is-open'); }); });
        if (window.gtag) gtag('event', 'cta_view', { cta_name: 'slide-' + card.dataset.cv });
    }

    function pick() {
        if (closedCount >= 3) { hide(current); current = null; return; }
        // Hide everything while the contact form is on screen
        if (contact) {
            var r = contact.getBoundingClientRect();
            if (r.top < window.innerHeight * 0.8 && r.bottom > 0) { hide(current); current = null; return; }
        }
        var best = null;
        cards.forEach(function (c) {
            if (closed.indexOf(c.dataset.cv) !== -1) return;
            var t = document.querySelector(c.dataset.after);
            if (!t) return;
            var tr = t.getBoundingClientRect();
            // A card becomes eligible once its section is reached (top above 55% of the viewport)
            if (tr.top < window.innerHeight * 0.55) best = c;
        });
        if (best) show(best); else { hide(current); current = null; }
    }

    var ticking = false;
    window.addEventListener('scroll', function () {
        if (ticking) return; ticking = true;
        requestAnimationFrame(function(){ ticking = false; pick(); });
    }, { passive: true });

    document.addEventListener('click', function (e) {
        var x = e.target.closest('[data-cv-close]');
        if (!x) return;
        var card = x.closest('.cv-card');
        closed.push(card.dataset.cv); closedCount++; set(KEY, closed);
        hide(card); if (current === card) current = null;
        if (window.gtag) gtag('event', 'cta_close', { cta_name: 'slide-' + card.dataset.cv });
    });

    // Exit intent modal: desktop = mouse leaves through the top; mobile = quick scroll back up after reading a while
    var modal = document.getElementById('cvModal');
    if (modal && !get('cvModalShown')) {
        var start = Date.now(), armed = false;
        setTimeout(function(){ armed = true; }, 12000);
        function openModal() {
            if (!armed || get('cvModalShown')) return;
            set('cvModalShown', true);
            hide(current);
            modal.hidden = false;
            requestAnimationFrame(function(){ modal.classList.add('is-open'); });
            if (window.gtag) gtag('event', 'cta_view', { cta_name: 'exit-modal' });
        }
        function closeModal() { modal.classList.remove('is-open'); setTimeout(function(){ modal.hidden = true; }, 250); }
        document.addEventListener('mouseout', function (e) {
            if (!e.relatedTarget && e.clientY <= 8 && window.innerWidth >= 1024) openModal();
        });
        var lastY = window.scrollY, lastT = Date.now();
        window.addEventListener('scroll', function () {
            var y = window.scrollY, t = Date.now();
            if (window.innerWidth < 1024 && t - start > 25000 && lastY - y > 400 && t - lastT < 400 && y > 600) openModal();
            if (t - lastT > 120) { lastY = y; lastT = t; }
        }, { passive: true });
        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target.closest('[data-cv-modal-close]')) closeModal();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) closeModal(); });
    }
})();
</script>
@endonce
