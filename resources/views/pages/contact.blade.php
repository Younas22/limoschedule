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
            "logo": "{{ url('public/logo/logo-dark.png') }}",
            "contactPoint": {
                "@@type": "ContactPoint",
                "contactType": "customer service",
                "email": "support@limoschedule.com",
                "telephone": "+923460820722"
            }
        },
        {
            "@@type": "WebSite",
            "@@id": "{{ url('/') }}#website",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        }
    ]
}
</script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    html, body { overflow-x: hidden !important; }
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        background: rgba(15,23,42,0.054) !important;
        border: 1px solid rgba(15,23,42,0.135) !important;
        border-radius: 10px !important;
        height: 44px !important;
        outline: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: rgba(59,130,246,0.5) !important;
        border-radius: 10px !important;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.12) !important;
    }
    .select2-container--default.select2-container--open.select2-container--below .select2-selection--single,
    .select2-container--default.select2-container--open.select2-container--above .select2-selection--single {
        border-radius: 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color:#0F172A !important;
        font-size: 13.5px !important;
        line-height: 44px !important;
        padding: 0 36px 0 14px !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        display: block !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder { color:#64748B !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px !important; width: 34px !important; top: 0 !important; right: 4px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #6b7280 transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #6b7280 transparent !important;
        border-width: 0 4px 5px 4px !important;
    }
    .select2-dropdown {
        background: #FFFFFF !important;
        border: 1px solid rgba(59,130,246,0.25) !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 40px rgba(15,23,42,0.140) !important;
        overflow: hidden !important;
        animation: none !important;
        transition: none !important;
    }
    .select2-dropdown--below { margin-top: 6px !important; }
    .select2-dropdown--above { margin-bottom: 6px !important; }
    .select2-container--default .select2-search--dropdown { padding: 8px 10px 6px !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        background: rgba(15,23,42,0.081) !important;
        border: 1px solid rgba(15,23,42,0.135) !important;
        border-radius: 7px !important;
        color:#0F172A !important;
        font-size: 13px !important;
        padding: 7px 10px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        outline: none !important;
        -webkit-appearance: none !important;
        box-shadow: none !important;
        transition: border-color 0.15s ease !important;
        animation: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        outline: none !important; box-shadow: none !important; border-color: rgba(59,130,246,0.45) !important;
    }
    .select2-results__options { max-height: 220px !important; overflow-y: auto !important; padding: 4px 0 !important; }
    .select2-results__options::-webkit-scrollbar { width: 4px; }
    .select2-results__options::-webkit-scrollbar-track { background: transparent; }
    .select2-results__options::-webkit-scrollbar-thumb { background: rgba(15,23,42,0.16); border-radius: 4px; }
    .select2-container--default .select2-results__option {
        color:#0F172A !important; font-size: 13px !important; padding: 8px 14px !important; line-height: 1.4 !important; transition: none !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background: rgba(59,130,246,0.18) !important; color: #fff !important; }
    .select2-container--default .select2-results__option[aria-selected=true] { background: rgba(59,130,246,0.10) !important; color: #60a5fa !important; }
</style>
@endpush

@section('no_footer_cta', '1')

@section('content')

<!-- ═══════════════════════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════════════════════ -->
<section class="hero-night relative overflow-hidden text-white">
    @include('partials.brand._streaks')
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-slate-400"><a href="{{ url('/') }}" class="hover:text-white">Home</a> <span class="mx-1.5">/</span> <span class="text-slate-200">Contact</span></nav>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-20 lg:pt-12 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-10 lg:gap-14 xl:gap-20 items-start">

            <!-- LEFT: Heading + reassurance -->
            <div class="lg:pt-3 lg:sticky lg:top-28 pop-in">
                <p class="text-[12.5px] font-bold uppercase tracking-[0.14em] text-blue-400">Free, no-obligation demo</p>
                <h1 class="mt-4 font-extrabold tracking-tight leading-[1.07]" style="font-size: clamp(2.1rem, 1.3rem + 2.8vw, 3.4rem);">
                    Let&rsquo;s get your business <span class="text-shine">booking online.</span>
                </h1>
                <p class="mt-5 text-[17px] leading-relaxed text-slate-300 max-w-md">Tell us about your transportation business. We&rsquo;ll show you the website, customer, driver and admin panels &mdash; and answer every question before you pay anything.</p>
                <ul class="mt-8 space-y-3.5 text-[15.5px] text-slate-200">
                    @foreach([(\App\Support\Promo::active() ? \App\Support\Promo::percent().'% off until '.\App\Support\Promo::endsAt()->format('j M').' — from '.\App\Support\Promo::money(\App\Support\Promo::price(999)).' one-time' : 'From $999 one-time').' — $0 per ride, no monthly fee', 'We reply within 4 hours — usually faster', 'Setup done for you, live in about 30 minutes'] as $p)
                    <li class="flex gap-3"><svg class="mt-0.5 shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>{{ $p }}</li>
                    @endforeach
                </ul>
                <a href="https://wa.me/923460820722?text=Hi%2C%20I%27m%20interested%20in%20LimoSchedule.%20Can%20you%20show%20me%20a%20live%20demo%3F" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/5 px-5 py-3.5 text-[15px] font-semibold hover:bg-white/10 transition">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#22C55E" aria-hidden="true"><path d="M11.99 0C5.38 0 0 5.37 0 11.99c0 2.1.55 4.14 1.6 5.94L0 24l6.34-1.65A11.98 11.98 0 0011.99 24C18.6 24 24 18.63 24 12.01 24 5.37 18.6 0 11.99 0zm.01 21.82a9.89 9.89 0 01-5.03-1.37l-.36-.21-3.76.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.2c0-5.45 4.44-9.89 9.9-9.89 5.45 0 9.9 4.44 9.9 9.89 0 5.45-4.45 9.82-9.9 9.82z"/></svg>
                    Prefer WhatsApp? Chat with an expert now
                </a>
                <div class="mt-8 grid grid-cols-1 gap-3 max-w-md" aria-label="Contact details">
                    <a href="mailto:support@limoschedule.com" class="flex items-center gap-3.5 rounded-2xl border border-white/12 bg-white/5 px-4 py-4 hover:bg-white/10 transition" data-cta="contact-email">
                        <span class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center shrink-0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><path d="M22 6l-10 7L2 6"/></svg></span>
                        <span class="min-w-0"><span class="block text-[12px] font-bold uppercase tracking-wider text-slate-400">Email us</span><span class="block text-[16px] font-semibold text-white break-all">support@limoschedule.com</span></span>
                    </a>
                    <a href="tel:+923460820722" class="flex items-center gap-3.5 rounded-2xl border border-white/12 bg-white/5 px-4 py-4 hover:bg-white/10 transition" data-cta="contact-phone">
                        <span class="w-11 h-11 rounded-xl bg-green-600 flex items-center justify-center shrink-0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.8 19.8 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.8 19.8 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/></svg></span>
                        <span class="min-w-0"><span class="block text-[12px] font-bold uppercase tracking-wider text-slate-400">Call or WhatsApp</span><span class="block text-[16px] font-semibold text-white">+92 346 0820722</span></span>
                    </a>
                </div>
                <div class="mt-10 pt-8 border-t border-white/10 text-[14.5px] text-slate-400">
                    Looking for marketing help? We also offer <a href="{{ route('google-ads-management') }}" class="text-white font-semibold hover:underline">Google Ads</a> and <a href="{{ route('local-seo-services') }}" class="text-white font-semibold hover:underline">Local SEO</a> for transportation businesses.
                </div>
            </div><!-- /left -->

            <!-- RIGHT: Form (visible immediately, no scrolling required) -->
            <div>
                <div class="rounded-3xl p-6 sm:p-8 bg-white text-slate-900 shadow-2xl pop-in" style="animation-delay:.12s">

                    <div class="mb-6">
                        <h2 class="text-[21px] font-bold text-slate-900 mb-1.5">Request Your Private Demo</h2>
                        <p class="text-[13px] text-slate-600">Share a few details about your business and we&rsquo;ll walk you through how LimoSchedule can run it.</p>
                    </div>

                    <form id="contactForm" action="{{ route('demo.store') }}" method="POST" class="space-y-5">
                        @csrf
                @include('partials._antispam', ['hpId' => 'contact', 'tsTheme' => 'light'])

                        <!-- Contact Information -->
                        <fieldset class="contact-fieldset">
                            <legend class="contact-legend">Contact Information</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
                                <div>
                                    <label class="contact-label" for="cf_name">Full Name <span class="text-blue-500 ml-0.5">*</span></label>
                                    <input type="text" id="cf_name" name="name" value="{{ old('name') }}" class="contact-input" placeholder="John Smith" autocomplete="name" required>
                                </div>
                                <div>
                                    <label class="contact-label" for="cf_company">Company</label>
                                    <input type="text" id="cf_company" name="company" value="{{ old('company') }}" class="contact-input" placeholder="Acme Limo Co." autocomplete="organization">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="contact-label" for="cf_email">Email Address <span class="text-blue-500 ml-0.5">*</span></label>
                                    <input type="email" id="cf_email" name="email" value="{{ old('email') }}" class="contact-input" placeholder="john@example.com" autocomplete="email" required>
                                </div>
                                <div>
                                    <label class="contact-label" for="cf_whatsapp">WhatsApp</label>
                                    <input type="tel" id="cf_whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="contact-input" placeholder="+1 (555) 000-0000" autocomplete="tel">
                                </div>
                            </div>
                        </fieldset>

                        <!-- Business Details -->
                        <fieldset class="contact-fieldset">
                            <legend class="contact-legend">Business Details</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
                                <div>
                                    <label class="contact-label" for="cf_country">Country <span class="text-blue-500 ml-0.5">*</span></label>
                                    <select id="cf_country" name="country" required>
                                        <option value="">Select your country&hellip;</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->name }}" @selected(old('country') === $country->name)>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="contact-label" for="cf_employees">Total Employees <span class="text-blue-500 ml-0.5">*</span></label>
                                    <select id="cf_employees" name="total_employees" class="contact-input contact-select" required>
                                        <option value="" disabled @selected(!old('total_employees')) style="background:#FFFFFF;">Select range&hellip;</option>
                                        <option value="1-5" @selected(old('total_employees') === '1-5') style="background:#FFFFFF;">1 &ndash; 5</option>
                                        <option value="6-10" @selected(old('total_employees') === '6-10') style="background:#FFFFFF;">6 &ndash; 10</option>
                                        <option value="11-25" @selected(old('total_employees') === '11-25') style="background:#FFFFFF;">11 &ndash; 25</option>
                                        <option value="26-50" @selected(old('total_employees') === '26-50') style="background:#FFFFFF;">26 &ndash; 50</option>
                                        <option value="51-100" @selected(old('total_employees') === '51-100') style="background:#FFFFFF;">51 &ndash; 100</option>
                                        <option value="100+" @selected(old('total_employees') === '100+') style="background:#FFFFFF;">100+</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="contact-label" style="color:#0F172A; font-size: 13px; font-weight: 600; margin-bottom: 3px;">How Much Are You Planning to Invest? <span class="text-blue-500 ml-0.5">*</span></label>
                                <p class="text-slate-500 text-[11.5px] mb-3">Your budget helps us tailor the right solution for your business.</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5" role="radiogroup" aria-label="System setup budget">
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — Under 1000" class="sr-only" required @checked(old('budget') === 'USD — Under 1000')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; Under 1000</span>
                                    </label>
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — 1500 – 2000" class="sr-only" required @checked(old('budget') === 'USD — 1500 – 2000')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; 1500 &ndash; 2000</span>
                                    </label>
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — 2000 – 2500" class="sr-only" required @checked(old('budget') === 'USD — 2000 – 2500')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; 2000 &ndash; 2500</span>
                                    </label>
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — 2500 – 3000" class="sr-only" required @checked(old('budget') === 'USD — 2500 – 3000')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; 2500 &ndash; 3000</span>
                                    </label>
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — 3000 – 3500" class="sr-only" required @checked(old('budget') === 'USD — 3000 – 3500')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; 3000 &ndash; 3500</span>
                                    </label>
                                    <label class="budget-radio-card">
                                        <input type="radio" name="budget" value="USD — 5000+" class="sr-only" required @checked(old('budget') === 'USD — 5000+')>
                                        <span class="budget-radio-dot"></span>
                                        <span class="budget-radio-label">USD &mdash; 5000+</span>
                                    </label>
                                </div>
                            </div>
                        </fieldset>

                        <!-- Message -->
                        <fieldset class="contact-fieldset">
                            <legend class="contact-legend">Message</legend>
                            <div class="mt-3">
                                <label class="contact-label" for="cf_message">Tell us about your business</label>
                                <textarea id="cf_message" name="message" class="contact-input" rows="3" placeholder="Tell us about your transportation business and what you're looking to build&hellip;" style="resize: vertical; min-height: 90px;">{{ old('message') }}</textarea>
                            </div>
                        </fieldset>

                        <div class="pt-1">
                            <button type="submit" id="cfSubmitBtn" class="btn-cta w-full inline-flex items-center justify-center gap-2.5 bg-[#3B82F6] text-white font-bold px-7 py-4 rounded-xl text-[15.5px] border border-blue-500/30">
                                <span>Get Started</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </form>

                    <p class="text-center text-slate-500 text-[11.5px] mt-5">
                        Your information is private and never shared with third parties. See our <a href="{{ route('privacy-policy') }}" class="text-slate-500 hover:text-slate-900 transition-colors duration-200">Privacy Policy</a>.
                    </p>

                </div>
            </div><!-- /right -->

        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     MORE TO EXPLORE
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 overflow-hidden" style="background: #F8FAFC;">
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
        <p class="text-slate-500 text-[14px]">
            See the <a href="{{ route('platform') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">full platform</a>, check <a href="{{ route('pricing') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">pricing</a>, or <a href="{{ route('demo') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">explore a live demo</a>.
        </p>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    $('#cf_country').select2({
        placeholder: 'Select your country…',
        allowClear: false,
        dropdownCssClass: 'select2-dark',
        theme: 'default'
    });

    $('#contactForm').on('submit', function () {
        var btn = document.getElementById('cfSubmitBtn');
        if (btn) {
            btn.disabled = true;
            btn.querySelector('span').textContent = 'Sending…';
        }
    });
});
</script>
@endpush
