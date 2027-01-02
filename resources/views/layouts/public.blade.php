<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">
    @include('partials._seo')

    <!-- Fonts (only the weights the site uses) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

    <!-- Styles: legacy component CSS + compiled Tailwind/site theme (no runtime Tailwind CDN) -->
    <link rel="stylesheet" href="{{ url('public/assets/css/limoschedule.css') }}?v={{ filemtime(public_path('assets/css/limoschedule.css')) }}">
    <link rel="stylesheet" href="{{ url('public/assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">

    @stack('styles')
    <script>
    // Load the chat widget only after the visitor interacts (or after 6s), so it never delays first paint.
    (function(){var done=false;function load(){if(done)return;done=true;var s=document.createElement('script');s.src='https://chat.limoschedule.com/widget.js';s.defer=true;document.body.appendChild(s);}
    ['scroll','pointerdown','keydown','touchstart'].forEach(function(e){window.addEventListener(e,load,{once:true,passive:true});});
    window.addEventListener('load',function(){setTimeout(load,6000);});})();
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZMFKF24L1V"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-ZMFKF24L1V');
    </script>
</head>
<body class="site-light">

<a href="#main" class="skip-link">Skip to content</a>

@php
    $waLink = 'https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule.%20Can%20you%20show%20me%20a%20live%20demo%3F';
@endphp

<!-- ─── Navbar ─── -->
<header id="navbar" class="fixed top-0 left-0 right-0 z-50" role="banner">
    @include('partials._promo-bar')
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[68px]">

            <a href="{{ url('/') }}" class="flex-shrink-0 block" aria-label="LimoSchedule — Home">
                <img src="{{ url('public/logo/dark-LimoSchedule.svg') }}" alt="LimoSchedule" width="230" height="40" class="h-[30px] w-auto block" loading="eager" decoding="async">
            </a>

            <!-- Desktop nav -->
            <nav class="hidden xl:flex items-center" aria-label="Primary navigation">
                <ul class="flex items-center gap-1 list-none m-0 p-0">

                    <li class="nav-dropdown-item">
                        <button type="button" class="nav-dropdown-trigger nav-link" aria-haspopup="true" aria-expanded="false" data-dropdown-trigger="platform">
                            <span>Platform</span>
                            <svg class="nav-dropdown-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel" data-dropdown-panel="platform" role="menu" aria-label="Platform">
                            <div class="nav-dropdown-links">
                                <a href="{{ route('platform') }}" class="nav-dropdown-link nav-dropdown-link-featured" role="menuitem">Platform Overview</a>
                                <div class="nav-dropdown-divider"></div>
                                <a href="{{ route('features') }}" class="nav-dropdown-link" role="menuitem">Features</a>
                                <a href="{{ route('website-features') }}" class="nav-dropdown-link" role="menuitem">Website Features</a>
                                <a href="{{ route('customer-panel-features') }}" class="nav-dropdown-link" role="menuitem">Customer Panel Features</a>
                                <a href="{{ route('driver-panel-features') }}" class="nav-dropdown-link" role="menuitem">Driver Panel Features</a>
                                <a href="{{ route('admin-panel-features') }}" class="nav-dropdown-link" role="menuitem">Admin Panel Features</a>
                                <a href="{{ route('technical-details') }}" class="nav-dropdown-link" role="menuitem">Technical Details</a>
                                <a href="{{ route('installation') }}" class="nav-dropdown-link" role="menuitem">Installation &amp; Docs</a>
                            </div>
                            <div class="nav-dropdown-visual">
                                <img src="{{ url('public/assets/images/nav/nav-family-limo.webp') }}" alt="Family being welcomed into a chauffeur limousine" width="760" height="507" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </li>

                    <li class="nav-dropdown-item">
                        <button type="button" class="nav-dropdown-trigger nav-link" aria-haspopup="true" aria-expanded="false" data-dropdown-trigger="solutions">
                            <span>Solutions</span>
                            <svg class="nav-dropdown-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel nav-dropdown-panel--wide" data-dropdown-panel="solutions" role="menu" aria-label="Solutions">
                            <div class="nav-dropdown-links nav-dropdown-links--wide">
                                <a href="{{ route('solutions') }}" class="nav-dropdown-link nav-dropdown-link-featured" role="menuitem">All Solutions</a>
                                <div class="nav-dropdown-divider"></div>
                                <div class="nav-dropdown-links-grid">
                                    <a href="{{ route('limo-services') }}" class="nav-dropdown-link" role="menuitem">Limo Services</a>
                                    <a href="{{ route('black-car-services') }}" class="nav-dropdown-link" role="menuitem">Black Car Services</a>
                                    <a href="{{ route('taxi-companies') }}" class="nav-dropdown-link" role="menuitem">Taxi Companies</a>
                                    <a href="{{ route('chauffeur-services') }}" class="nav-dropdown-link" role="menuitem">Chauffeur Services</a>
                                    <a href="{{ route('airport-transfers') }}" class="nav-dropdown-link" role="menuitem">Airport Transfers</a>
                                    <a href="{{ route('corporate-travel') }}" class="nav-dropdown-link" role="menuitem">Corporate Travel</a>
                                    <a href="{{ route('wedding-transportation') }}" class="nav-dropdown-link" role="menuitem">Wedding Transportation</a>
                                    <a href="{{ route('event-transportation') }}" class="nav-dropdown-link" role="menuitem">Event Transportation</a>
                                    <a href="{{ route('hotel-resort-transfers') }}" class="nav-dropdown-link" role="menuitem">Hotel &amp; Resort Transfers</a>
                                    <a href="{{ route('tour-travel-transportation') }}" class="nav-dropdown-link" role="menuitem">Tour &amp; Travel</a>
                                    <a href="{{ route('party-bus-services') }}" class="nav-dropdown-link" role="menuitem">Party Bus Services</a>
                                    <a href="{{ route('executive-transportation') }}" class="nav-dropdown-link" role="menuitem">Executive Transportation</a>
                                </div>
                            </div>
                            <div class="nav-dropdown-visual">
                                <img src="{{ url('public/assets/images/nav/nav-solutions-airport.webp') }}" alt="Chauffeur loading luggage for an airport transfer" width="760" height="507" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </li>

                    <li class="nav-dropdown-item">
                        <button type="button" class="nav-dropdown-trigger nav-link" aria-haspopup="true" aria-expanded="false" data-dropdown-trigger="growth">
                            <span>Marketing</span>
                            <svg class="nav-dropdown-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel" data-dropdown-panel="growth" role="menu" aria-label="Marketing services" style="width:360px">
                            <div class="nav-dropdown-links" style="flex:1 1 auto">
                                <a href="{{ route('google-ads-management') }}" class="nav-dropdown-link !whitespace-normal !items-start !flex-col !gap-0.5" role="menuitem"><span class="font-semibold text-slate-900">Google Ads Management</span><span class="text-[12.5px] text-slate-500">Campaigns that bring booked rides</span></a>
                                <a href="{{ route('local-seo-services') }}" class="nav-dropdown-link !whitespace-normal !items-start !flex-col !gap-0.5" role="menuitem"><span class="font-semibold text-slate-900">Local SEO</span><span class="text-[12.5px] text-slate-500">Rank on Google Maps in your city</span></a>
                            </div>
                        </div>
                    </li>

                    <li><a href="{{ route('pricing') }}" class="nav-link block whitespace-nowrap">Pricing</a></li>

                    <li class="nav-dropdown-item">
                        <button type="button" class="nav-dropdown-trigger nav-link" aria-haspopup="true" aria-expanded="false" data-dropdown-trigger="company">
                            <span>Company</span>
                            <svg class="nav-dropdown-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel" data-dropdown-panel="company" role="menu" aria-label="Company">
                            <div class="nav-dropdown-links">
                                <a href="{{ route('about') }}" class="nav-dropdown-link" role="menuitem">About</a>
                                <a href="{{ route('team') }}" class="nav-dropdown-link" role="menuitem">Team</a>
                                <a href="{{ route('careers') }}" class="nav-dropdown-link" role="menuitem"><span>Careers</span><span class="hiring-badge"><span class="hiring-badge-dot"></span>Hiring</span></a>
                                <a href="{{ route('contact') }}" class="nav-dropdown-link" role="menuitem">Contact</a>
                                <a href="{{ route('faq') }}" class="nav-dropdown-link" role="menuitem">FAQ</a>
                                <a href="{{ route('blogs.index') }}" class="nav-dropdown-link" role="menuitem">Blog</a>
                            </div>
                            <div class="nav-dropdown-visual">
                                <img src="{{ url('public/assets/images/nav/nav-company-team.webp') }}" alt="The LimoSchedule team reviewing a live dashboard" width="760" height="507" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </li>

                </ul>
            </nav>

            <!-- Desktop CTAs -->
            <div class="hidden xl:flex items-center gap-2.5 flex-shrink-0">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-ghost">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="#16a34a" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.27-.2-.57-.35z"/><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                    <span>Talk to an Expert</span>
                </a>
                <a href="{{ route('contact') }}" class="btn-ghost" data-cta="nav-contact">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><path d="M22 6l-10 7L2 6"/></svg>
                    <span>Contact</span>
                </a>
                <a href="{{ route('demo') }}" class="btn-cta btn-primary btn-sm">
                    <span>Book a Demo</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <!-- Mobile quick contact -->
            <a href="{{ route('contact') }}" class="xl:hidden ml-auto mr-2 inline-flex items-center gap-1.5 h-10 px-3.5 rounded-lg bg-blue-600 text-white text-[14px] font-semibold flex-shrink-0" data-cta="nav-contact-mobile">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.8 19.8 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.8 19.8 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/></svg>
                Contact
            </a>
            <!-- Mobile hamburger -->
            <button id="hamburger" type="button"
                class="xl:hidden flex flex-col justify-center items-center gap-[5.5px] w-10 h-10 rounded-lg border border-slate-200 hover:bg-slate-50 flex-shrink-0 transition-colors"
                aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu">
                <span class="hb-line hb-top block w-[18px] h-[1.5px] bg-slate-900 rounded-full"></span>
                <span class="hb-line hb-mid block w-[18px] h-[1.5px] bg-slate-900 rounded-full"></span>
                <span class="hb-line hb-bot block w-[13px] h-[1.5px] bg-slate-400 rounded-full"></span>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="mobile-menu xl:hidden" role="dialog" aria-label="Mobile navigation">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-3 pb-5 max-h-[calc(100vh-68px)] overflow-y-auto">
            <ul class="list-none m-0 p-0 flex flex-col gap-0.5">
                <li class="mob-accordion-item">
                    <button type="button" class="mob-nav-item" data-mob-accordion-trigger="platform" aria-expanded="false">
                        <span>Platform</span>
                        <svg class="mob-accordion-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mob-accordion-panel">
                        <a href="{{ route('platform') }}" class="mob-sub-link font-semibold !text-blue-600">Platform Overview &rarr;</a>
                        <a href="{{ route('features') }}" class="mob-sub-link">Features</a>
                        <a href="{{ route('website-features') }}" class="mob-sub-link">Website Features</a>
                        <a href="{{ route('customer-panel-features') }}" class="mob-sub-link">Customer Panel Features</a>
                        <a href="{{ route('driver-panel-features') }}" class="mob-sub-link">Driver Panel Features</a>
                        <a href="{{ route('admin-panel-features') }}" class="mob-sub-link">Admin Panel Features</a>
                        <a href="{{ route('technical-details') }}" class="mob-sub-link">Technical Details</a>
                        <a href="{{ route('installation') }}" class="mob-sub-link">Installation &amp; Docs</a>
                    </div>
                </li>
                <li class="mob-accordion-item">
                    <button type="button" class="mob-nav-item" data-mob-accordion-trigger="solutions" aria-expanded="false">
                        <span>Solutions</span>
                        <svg class="mob-accordion-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mob-accordion-panel">
                        <a href="{{ route('solutions') }}" class="mob-sub-link font-semibold !text-blue-600">All Solutions &rarr;</a>
                        <a href="{{ route('limo-services') }}" class="mob-sub-link">Limo Services</a>
                        <a href="{{ route('black-car-services') }}" class="mob-sub-link">Black Car Services</a>
                        <a href="{{ route('taxi-companies') }}" class="mob-sub-link">Taxi Companies</a>
                        <a href="{{ route('chauffeur-services') }}" class="mob-sub-link">Chauffeur Services</a>
                        <a href="{{ route('airport-transfers') }}" class="mob-sub-link">Airport Transfers</a>
                        <a href="{{ route('corporate-travel') }}" class="mob-sub-link">Corporate Travel</a>
                        <a href="{{ route('wedding-transportation') }}" class="mob-sub-link">Wedding Transportation</a>
                        <a href="{{ route('event-transportation') }}" class="mob-sub-link">Event Transportation</a>
                        <a href="{{ route('hotel-resort-transfers') }}" class="mob-sub-link">Hotel &amp; Resort Transfers</a>
                        <a href="{{ route('tour-travel-transportation') }}" class="mob-sub-link">Tour &amp; Travel Transportation</a>
                        <a href="{{ route('party-bus-services') }}" class="mob-sub-link">Party Bus Services</a>
                        <a href="{{ route('executive-transportation') }}" class="mob-sub-link">Executive Transportation</a>
                    </div>
                </li>
                <li class="mob-accordion-item">
                    <button type="button" class="mob-nav-item" data-mob-accordion-trigger="growth" aria-expanded="false">
                        <span>Marketing</span>
                        <svg class="mob-accordion-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mob-accordion-panel">
                        <a href="{{ route('google-ads-management') }}" class="mob-sub-link">Google Ads Management</a>
                        <a href="{{ route('local-seo-services') }}" class="mob-sub-link">Local SEO</a>
                    </div>
                </li>
                <li><a href="{{ route('pricing') }}" class="mob-nav-item">Pricing</a></li>
                <li class="mob-accordion-item">
                    <button type="button" class="mob-nav-item" data-mob-accordion-trigger="company" aria-expanded="false">
                        <span>Company</span>
                        <svg class="mob-accordion-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mob-accordion-panel">
                        <a href="{{ route('about') }}" class="mob-sub-link">About</a>
                        <a href="{{ route('team') }}" class="mob-sub-link">Team</a>
                        <a href="{{ route('careers') }}" class="mob-sub-link">Careers <span class="hiring-badge ml-1"><span class="hiring-badge-dot"></span>Hiring</span></a>
                        <a href="{{ route('contact') }}" class="mob-sub-link">Contact</a>
                        <a href="{{ route('faq') }}" class="mob-sub-link">FAQ</a>
                        <a href="{{ route('blogs.index') }}" class="mob-sub-link">Blog</a>
                    </div>
                </li>
            </ul>
            <div class="mt-4 pt-4 border-t border-slate-200 flex flex-col gap-2.5">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-ghost w-full justify-center">Talk to an Expert on WhatsApp</a>
                <a href="{{ route('contact') }}" class="btn-ghost w-full justify-center">Contact Us</a>
                <div class="text-center text-[13.5px] text-slate-600 leading-relaxed">
                    <a href="tel:+923460820722" class="font-semibold text-slate-900">+92 346 0820722</a> &middot;
                    <a href="mailto:support@limoschedule.com" class="font-semibold text-slate-900">support@limoschedule.com</a>
                </div>
                <a href="{{ route('demo') }}" class="btn-cta btn-primary w-full"><span>Book a Demo</span></a>
            </div>
        </div>
    </div>
</header>

<main id="main" style="padding-top: 68px;">
    @yield('content')
</main>

<!-- Floating WhatsApp (desktop only; chat widget sits bottom-right) -->
<a href="{{ $waLink }}" target="_blank" rel="noopener" id="float-wa-btn" aria-label="Chat with us on WhatsApp">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="white" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.27-.2-.57-.35z"/><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
    <span id="float-wa-tooltip">Talk to us — instant reply</span>
</a>

<!-- ─── Footer ─── -->
<footer id="footer" class="bg-slate-950 text-slate-400">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">

        @if(!View::hasSection('no_footer_cta'))
        <!-- CTA band -->
        <div class="py-12 lg:py-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 border-b border-white/10">
            <div>
                <p class="text-white text-2xl sm:text-3xl font-extrabold tracking-tight">Launch your branded booking platform.</p>
                <p class="mt-2 text-slate-400 text-[15px]">@if(\App\Support\Promo::active())<span class="text-orange-300 font-semibold">{{ \App\Support\Promo::percent() }}% off until {{ \App\Support\Promo::endsAt()->format('j M') }}</span> &middot; from {{ \App\Support\Promo::money(\App\Support\Promo::price(999)) }} one-time @else From $999 one-time @endif &middot; $0 per ride &middot; No monthly fees</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <a href="{{ route('demo') }}" class="btn-cta btn-primary"><span>Book a Demo</span></a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-outline">Talk to an Expert</a>
            </div>
        </div>

        @endif

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-[1.4fr_1fr_1fr_1fr] gap-10 py-14">
            <div class="col-span-2 sm:col-span-3 lg:col-span-1 flex flex-col gap-4">
                <a href="{{ url('/') }}" class="inline-block" aria-label="LimoSchedule — Home">
                    <img src="{{ url('public/logo/white-LimoSchedule.svg') }}" alt="LimoSchedule" width="230" height="40" class="h-[30px] w-auto" loading="lazy" decoding="async">
                </a>
                <p class="text-[14px] leading-relaxed max-w-xs">White-label booking software for limo, black car, taxi and chauffeur businesses &mdash; website, customer, driver and admin panels in one.</p>
                <a href="mailto:support@limoschedule.com" class="text-[14px] text-slate-300 hover:text-white">support@limoschedule.com</a>
                <a href="tel:+923460820722" class="text-[14px] text-slate-300 hover:text-white">+92 346 0820722 (Phone &amp; WhatsApp)</a>
            </div>

            <div>
                <p class="footer-heading">Platform</p>
                <ul class="footer-list">
                    <li><a href="{{ route('platform') }}">Platform Overview</a></li>
                    <li><a href="{{ route('features') }}">Features</a></li>
                    <li><a href="{{ route('website-features') }}">Website Features</a></li>
                    <li><a href="{{ route('customer-panel-features') }}">Customer Panel</a></li>
                    <li><a href="{{ route('driver-panel-features') }}">Driver Panel</a></li>
                    <li><a href="{{ route('admin-panel-features') }}">Admin Panel</a></li>
                    <li><a href="{{ route('how-it-works') }}">How It Works</a></li>
                    <li><a href="{{ route('ai-agent') }}">AI Booking Agent</a></li>
                    <li><a href="{{ route('voice-search') }}">Voice Search Booking</a></li>
                    <li><a href="{{ route('technical-details') }}">Technical Details</a></li>
                    <li><a href="{{ route('installation') }}">Installation &amp; Docs</a></li>
                </ul>
            </div>

            <div>
                <p class="footer-heading">Solutions</p>
                <ul class="footer-list">
                    <li><a href="{{ route('limo-services') }}">Limo Services</a></li>
                    <li><a href="{{ route('black-car-services') }}">Black Car Services</a></li>
                    <li><a href="{{ route('taxi-companies') }}">Taxi Companies</a></li>
                    <li><a href="{{ route('chauffeur-services') }}">Chauffeur Services</a></li>
                    <li><a href="{{ route('airport-transfers') }}">Airport Transfers</a></li>
                    <li><a href="{{ route('corporate-travel') }}">Corporate Travel</a></li>
                    <li><a href="{{ route('wedding-transportation') }}">Wedding Transportation</a></li>
                    <li><a href="{{ route('event-transportation') }}">Event Transportation</a></li>
                    <li><a href="{{ route('hotel-resort-transfers') }}">Hotel &amp; Resort Transfers</a></li>
                    <li><a href="{{ route('tour-travel-transportation') }}">Tour &amp; Travel</a></li>
                    <li><a href="{{ route('party-bus-services') }}">Party Bus Services</a></li>
                    <li><a href="{{ route('executive-transportation') }}">Executive Transportation</a></li>
                    <li><a href="{{ route('solutions') }}" class="!text-blue-400 font-semibold">All Solutions &rarr;</a></li>
                </ul>
            </div>

            <div>
                <p class="footer-heading">Marketing</p>
                <ul class="footer-list mb-8">
                    <li><a href="{{ route('google-ads-management') }}">Google Ads Management</a></li>
                    <li><a href="{{ route('local-seo-services') }}">Local SEO</a></li>
                </ul>
                <p class="footer-heading">Guides &amp; Regions</p>
                <ul class="footer-list mb-8">
                    <li><a href="{{ url('/best-limo-software') }}">Best Limo Software Guide</a></li>
                    <li><a href="{{ url('/limo-anywhere-alternative') }}">Limo Anywhere Alternative</a></li>
                    <li><a href="{{ url('/limo-software-usa') }}">USA</a> &middot; <a href="{{ url('/limo-software-uk') }}">UK</a> &middot; <a href="{{ url('/limo-software-canada') }}">Canada</a> &middot; <a href="{{ url('/limo-software-australia') }}">Australia</a></li>
                </ul>
                <p class="footer-heading">Company</p>
                <ul class="footer-list">
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('demo') }}">Live Demo</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('team') }}">Team</a></li>
                    <li><a href="{{ route('careers') }}">Careers <span class="hiring-badge ml-1"><span class="hiring-badge-dot"></span>Hiring</span></a></li>
                    <li><a href="{{ route('blogs.index') }}">Blog</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>

        <div class="py-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-[13px]">
            <p>&copy; {{ date('Y') }} LimoSchedule. All rights reserved.</p>
            <div class="footer-pay">
                <span class="text-slate-500">We accept</span>
                <img src="{{ url('public/assets/images/integrations/payments.webp') }}" alt="PayPal, Mastercard, Visa, American Express and Discover" width="228" height="38" loading="lazy" decoding="async">
            </div>
            <a href="{{ route('privacy-policy') }}" class="hover:text-white">Privacy Policy</a>
        </div>
    </div>
</footer>

<script src="{{ url('public/assets/js/limoschedule.js') }}?v={{ filemtime(public_path('assets/js/limoschedule.js')) }}"></script>
<script>
/* Offer bar, countdowns and CTA click tracking */
(function () {
    'use strict';
    var root = document.documentElement, bar = document.getElementById('promoBar');
    function setH() { root.style.setProperty('--promo-h', bar && !bar.hidden ? bar.offsetHeight + 'px' : '0px'); }
    if (bar) {
        var hiddenUntil = 0;
        try { hiddenUntil = +localStorage.getItem('promoBarHidden') || 0; } catch (e) {}
        if (hiddenUntil > Date.now()) bar.hidden = true;
        bar.querySelector('[data-promo-close]').addEventListener('click', function () {
            bar.hidden = true; setH();
            try { localStorage.setItem('promoBarHidden', Date.now() + 864e5); } catch (e) {}
        });
        setH(); window.addEventListener('resize', setH);
    }
    var cds = [].slice.call(document.querySelectorAll('[data-countdown]'));
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function tick() {
        var now = Date.now();
        cds.forEach(function (el) {
            var left = Math.max(0, new Date(el.getAttribute('data-countdown')).getTime() - now);
            if (left === 0 && el.closest('#promoBar')) { bar.hidden = true; setH(); }
            var s = Math.floor(left / 1000);
            el.querySelector('[data-d]').textContent = pad(Math.floor(s / 86400));
            el.querySelector('[data-h]').textContent = pad(Math.floor(s % 86400 / 3600));
            el.querySelector('[data-m]').textContent = pad(Math.floor(s % 3600 / 60));
            el.querySelector('[data-s]').textContent = pad(s % 60);
        });
    }
    if (cds.length) { tick(); setInterval(tick, 1000); }
    document.addEventListener('click', function (e) {
        var a = e.target.closest('[data-cta], a[href*="wa.me"]');
        if (a && window.gtag) gtag('event', a.href && a.href.indexOf('wa.me') > -1 ? 'whatsapp_click' : 'cta_click', { cta_name: a.getAttribute('data-cta') || 'whatsapp', page: location.pathname });
    });
})();
</script>
@stack('scripts')
</body>
</html>
